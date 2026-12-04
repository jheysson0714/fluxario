<?php
// Configuración de la base de datos en Docker
$host = '127.0.0.1';      // Se usa 127.0.0.1 en lugar de 'localhost' para forzar conexión TCP/IP al contenedor
$port = '3306';           // Puerto mapeado en el comando docker run
$db   = 'fluxario';       // Nombre de tu base de datos
$user = 'root';           // Usuario por defecto de MySQL
$pass = 'Jisson12';  // Reemplaza esto por la clave que pusiste en MYSQL_ROOT_PASSWORD
$charset = 'utf8mb4';     // Soporte completo para tildes, eñes y caracteres especiales

// Cadena de conexión (DSN)
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

// Opciones de seguridad y manejo de errores de PDO
$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza excepciones si hay errores SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve los resultados como arreglos asociativos
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa consultas preparadas reales del motor MySQL
];

try {
    // Crear la instancia de conexión
    $pdo = new PDO($dsn, $user, $pass, $opciones);
    
    // Descomenta la siguiente línea solo para probar que conecta, luego vuélvela a comentar:
    // echo "¡Conexión exitosa a la base de datos fluxario en Docker!";
    
} catch (PDOException $e) {
    // Si falla la conexión, detiene la ejecución y muestra el error
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
