<?php
/*
 * GoogleControlador.php
 * Inicia sesión o registra usuarios con su cuenta de Google (OAuth 2.0 / OpenID Connect).
 *
 * Este archivo se visita DOS veces durante el proceso:
 *   1) Cuando el usuario pulsa "Continuar con Google": lo enviamos a la página de Google.
 *   2) Cuando Google lo devuelve aquí con un "code": cambiamos ese código por sus datos,
 *      lo buscamos (o lo creamos) en la tabla usuario y le abrimos la sesión.
 */

// Inicia (o retoma) la sesión de PHP; la necesitamos para guardar el "state" y luego los datos del usuario
session_start();

// Carga la conexión PDO a MySQL; deja disponible la variable $pdo
require_once __DIR__ . '/../../config/conexion.php';

// Carga el modelo de usuarios, que tiene las consultas a la tabla usuario
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

// Ruta del archivo con las credenciales de Google (no se sube a GitHub)
$rutaConfig = __DIR__ . '/../../config/google.php';

// Si el archivo de credenciales no existe, no podemos hablar con Google
if (!file_exists($rutaConfig)) {
    // Regresa al login mostrando que falta configurar Google
    header('Location: /app/vista/login.php?error=google_config');
    // Detiene el script para que no siga ejecutándose
    exit;
}

// Lee el archivo de configuración; devuelve el arreglo con client_id, client_secret y redirect_uri
$cfg = require $rutaConfig;

// Si todavía tiene los valores de ejemplo, las credenciales no se han configurado
if (str_starts_with($cfg['client_id'], 'TU_CLIENT_ID')) {
    // Regresa al login avisando que falta poner las credenciales reales
    header('Location: /app/vista/login.php?error=google_config');
    // Detiene el script
    exit;
}

/**
 * Envía al usuario de vuelta al login con un código de error y termina el script.
 * Se usa en todos los puntos donde algo sale mal, para no repetir las mismas dos líneas.
 */
function volverAlLogin(string $error): never {
    // Redirige a la vista de login con el error en la URL (login.php decide qué mensaje mostrar)
    header('Location: /app/vista/login.php?error=' . urlencode($error));
    // Termina la ejecución
    exit;
}

/**
 * Hace una petición HTTP con cURL y devuelve la respuesta ya convertida de JSON a arreglo.
 * Devuelve null si la conexión falla o si Google responde con un error.
 *
 * @param string     $url        Dirección del servicio de Google
 * @param array|null $postCampos Si se envía, la petición es POST con estos campos; si es null, es GET
 * @param array      $cabeceras  Cabeceras HTTP adicionales (por ejemplo, el token de acceso)
 */
function peticionGoogle(string $url, ?array $postCampos = null, array $cabeceras = []): ?array {
    // Prepara una nueva petición cURL hacia la URL indicada
    $ch = curl_init($url);

    // Opciones comunes para todas las peticiones
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,        // Devuelve la respuesta como texto en vez de imprimirla
        CURLOPT_TIMEOUT        => 15,          // Máximo 15 segundos esperando a Google
        CURLOPT_HTTPHEADER     => $cabeceras,  // Agrega las cabeceras que se hayan pasado
    ]);

    // Si nos pasaron campos, la petición se convierte en POST
    if ($postCampos !== null) {
        // Indica que el método es POST
        curl_setopt($ch, CURLOPT_POST, true);
        // Envía los campos codificados como formulario (clave=valor&clave2=valor2)
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postCampos));
    }

    // Ejecuta la petición y guarda la respuesta (o false si falló la conexión)
    $respuesta = curl_exec($ch);
    // Obtiene el código HTTP que respondió Google (200 = todo bien)
    $codigoHttp = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);

    // Si no hubo respuesta o Google respondió con un código distinto de 200, se considera error
    if ($respuesta === false || $codigoHttp !== 200) {
        // Devuelve null para que quien llamó sepa que falló
        return null;
    }

    // Convierte el texto JSON en un arreglo asociativo de PHP
    $datos = json_decode($respuesta, true);
    // Si el JSON era válido devuelve el arreglo; si no, devuelve null
    return is_array($datos) ? $datos : null;
}

/* =====================================================================
 * PARTE 1: el usuario acaba de pulsar "Continuar con Google"
 * ===================================================================== */

// Si Google devolvió un error (por ejemplo, el usuario pulsó "Cancelar"), volvemos al login
if (isset($_GET['error'])) {
    // "google_cancelado" muestra un mensaje amable en el login
    volverAlLogin('google_cancelado');
}

// Si en la URL NO viene "code", es la primera visita: hay que mandar al usuario a Google
if (!isset($_GET['code'])) {
    // Genera un valor aleatorio ("state") para protegernos de ataques CSRF.
    // Lo guardamos en la sesión y luego comprobamos que Google nos devuelva exactamente el mismo
    $_SESSION['oauth_state'] = bin2hex(random_bytes(16));

    // Arma los parámetros que Google necesita para mostrar su pantalla de inicio de sesión
    $parametros = http_build_query([
        'client_id'     => $cfg['client_id'],          // Qué aplicación está pidiendo el acceso
        'redirect_uri'  => $cfg['redirect_uri'],       // A dónde debe regresar Google al usuario
        'response_type' => 'code',                     // Pedimos un código temporal (flujo "authorization code")
        'scope'         => 'openid email profile',     // Datos que pedimos: identidad, correo y nombre/foto
        'state'         => $_SESSION['oauth_state'],   // El valor aleatorio anti-CSRF
        'prompt'        => 'select_account',           // Obliga a Google a mostrar el selector de cuentas
    ]);

    // Redirige el navegador a la página de inicio de sesión de Google con esos parámetros
    header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $parametros);
    // Termina; el usuario ahora está en la página de Google
    exit;
}

/* =====================================================================
 * PARTE 2: Google devolvió al usuario con un "code"
 * ===================================================================== */

// Toma el "state" que guardamos en la sesión (o vacío si no existe)
$stateGuardado = $_SESSION['oauth_state'] ?? '';
// Toma el "state" que Google nos devolvió en la URL (o vacío si no viene)
$stateRecibido = $_GET['state'] ?? '';
// Borra el state de la sesión: solo se puede usar una vez
unset($_SESSION['oauth_state']);

// Compara ambos valores de forma segura; si no coinciden, la petición no la inició este navegador
if ($stateGuardado === '' || !hash_equals($stateGuardado, $stateRecibido)) {
    // Rechaza el intento por seguridad
    volverAlLogin('google');
}

// Cambia el código temporal por un token de acceso, llamando al servidor de tokens de Google
$token = peticionGoogle('https://oauth2.googleapis.com/token', [
    'code'          => $_GET['code'],             // El código que Google nos dio en la URL
    'client_id'     => $cfg['client_id'],         // Identifica a nuestra app
    'client_secret' => $cfg['client_secret'],     // Demuestra que somos realmente nuestra app
    'redirect_uri'  => $cfg['redirect_uri'],      // Debe ser la misma URI usada en la Parte 1
    'grant_type'    => 'authorization_code',      // Tipo de intercambio: código → token
]);

// Si Google no devolvió un token de acceso, algo falló (código vencido, credenciales malas, etc.)
if (empty($token['access_token'])) {
    // Vuelve al login con error
    volverAlLogin('google');
}

// Con el token de acceso pedimos los datos del perfil del usuario
$perfil = peticionGoogle(
    'https://openidconnect.googleapis.com/v1/userinfo',              // Servicio de Google con los datos del usuario
    null,                                                            // null = petición GET
    ['Authorization: Bearer ' . $token['access_token']]              // Enviamos el token para identificarnos
);
// $perfil trae: sub (ID único de Google), email, email_verified, name, picture

// Si no llegaron los datos mínimos (ID de Google y correo), no podemos continuar
if (empty($perfil['sub']) || empty($perfil['email'])) {
    // Vuelve al login con error
    volverAlLogin('google');
}

// Solo aceptamos correos que Google ya verificó que pertenecen al usuario
if (empty($perfil['email_verified'])) {
    // Vuelve al login avisando que el correo no está verificado
    volverAlLogin('google_no_verificado');
}

// Guarda en variables los datos que usaremos
$googleId = $perfil['sub'];                                  // ID único y permanente de la cuenta de Google
$correo   = strtolower(trim($perfil['email']));              // Correo en minúsculas y sin espacios
$nombre   = trim($perfil['name'] ?? '') ?: $correo;          // Nombre; si Google no lo envía, usamos el correo

/* =====================================================================
 * PARTE 3: buscar al usuario en nuestra base de datos (o registrarlo)
 * ===================================================================== */

// Crea el modelo de usuarios usando la conexión $pdo
$modelo = new UsuarioModelo($pdo);

// Primero lo busca por su ID de Google (el dato más confiable, porque el correo puede cambiar)
$usuario = $modelo->buscarPorGoogleId($googleId);

// Si no se encontró por ID de Google, lo busca por correo
if (!$usuario) {
    // Busca un usuario existente con ese correo (por ejemplo, alguien que se registró con contraseña)
    $usuario = $modelo->buscarPorCorreo($correo);

    // Si existe pero ya está vinculado a OTRA cuenta de Google, no lo dejamos entrar
    if ($usuario && !empty($usuario['google_id']) && $usuario['google_id'] !== $googleId) {
        // Vuelve al login con error
        volverAlLogin('google');
    }

    try {
        if ($usuario) {
            // El usuario ya existía con contraseña: le vinculamos su cuenta de Google
            $modelo->vincularGoogle((int) $usuario['id_usuario'], $googleId);
        } else {
            // No existe: lo registramos como Empleado con los datos que nos dio Google
            $modelo->crearDesdeGoogle($googleId, $correo, $nombre);
        }
    } catch (PDOException $e) {
        // Si la base de datos falla (por ejemplo, un dato duplicado), volvemos al login
        volverAlLogin('google');
    }

    // Vuelve a leer al usuario para tener todos sus datos actualizados (id, rol, estado...)
    $usuario = $modelo->buscarPorGoogleId($googleId);
}

// Si por alguna razón seguimos sin usuario, no podemos iniciar sesión
if (!$usuario) {
    // Vuelve al login con error
    volverAlLogin('google');
}

// Si un administrador desactivó a este usuario, no lo dejamos entrar
if ((int) $usuario['estado'] !== 1) {
    // Usa el mismo mensaje que el login normal para usuarios inactivos
    volverAlLogin('inactivo');
}

/* =====================================================================
 * PARTE 4: iniciar la sesión (igual que en logincontrolador.php)
 * ===================================================================== */

// Genera un nuevo ID de sesión para evitar ataques de fijación de sesión
session_regenerate_id(true);

// Guarda en la sesión los datos que usa el resto del sistema
$_SESSION['id_usuario'] = $usuario['id_usuario'];   // Lo usa verificarSesion() para saber que hay sesión
$_SESSION['nombre']     = $usuario['nombre'];       // Se muestra en el menú lateral
$_SESSION['correo']     = $usuario['correo'];       // Correo del usuario
$_SESSION['rol']        = $usuario['rol'];          // 'Administrador' o 'Empleado'; controla los permisos

// Lleva al usuario al panel principal
header('Location: /app/vista/dashboard.php');
// Termina el script
exit;
