<?php
session_start();
if (isset($_SESSION['id_usuario'])) {
    header('Location: /app/vista/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="/">
  <title>Ingresar — Fluxario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/fluxario-theme.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">

  <header class="navbar bg-body border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
        <img src="img/logo-fluxario.png" alt="Logo FLUXARIO" class="flx-logo-img">
        <span>Fluxario</span>
      </a>
      <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver al inicio</a>
    </div>
  </header>

  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
        <div class="card shadow-sm border">
          <div class="card-body p-4">

            <div class="text-center mb-4">
              <div class="mb-2">
                <img src="img/logo-fluxario.png" alt="Logo FLUXARIO" class="flx-logo-login">
              </div>
              <h1 class="h4 fw-bold mb-1">Ingresar a Fluxario</h1>
              <p class="text-body-secondary small mb-0">Accede al panel de inventario de tu negocio</p>
            </div>

            <?php if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso'): ?>
              <div class="alert alert-success py-2 small" role="alert">
                Cuenta creada correctamente. Ya puedes iniciar sesión.
              </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
              <div class="alert alert-danger py-2 small" role="alert">
                <?php
                  if ($_GET['error'] === 'credenciales') {
                    echo 'Correo o contraseña incorrectos.';
                  } elseif ($_GET['error'] === 'inactivo') {
                    echo 'Tu usuario se encuentra inactivo.';
                  } elseif ($_GET['error'] === 'usa_google') {
                    // El usuario se registró con Google y no tiene contraseña en el sistema
                    echo 'Esta cuenta se creó con Google. Usa el botón "Continuar con Google".';
                  } elseif ($_GET['error'] === 'google_cancelado') {
                    // El usuario pulsó "Cancelar" en la pantalla de Google
                    echo 'Cancelaste el inicio de sesión con Google.';
                  } elseif ($_GET['error'] === 'google_no_verificado') {
                    // Google indica que el correo de esa cuenta no está verificado
                    echo 'Tu correo de Google no está verificado.';
                  } elseif ($_GET['error'] === 'google_config') {
                    // Faltan GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET o GOOGLE_REDIRECT_URI en el archivo .env
                    echo 'El inicio de sesión con Google aún no está configurado.';
                  } elseif ($_GET['error'] === 'google') {
                    // Cualquier otra falla en la comunicación con Google
                    echo 'No se pudo iniciar sesión con Google. Inténtalo de nuevo.';
                  } else {
                    echo 'Por favor, completa todos los campos.';
                  }
                ?>
              </div>
            <?php endif; ?>

            <form action="app/controladores/logincontrolador.php" method="POST" class="d-grid gap-3">
              <div>
                <label for="correo" class="form-label fw-semibold small">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="usuario@fluxario.com" class="form-control">
              </div>

              <div>
                <label for="contrasena" class="form-label fw-semibold small">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" required placeholder="••••••••" class="form-control">
              </div>

              <div class="d-grid mt-2">
                <button type="submit" class="btn btn-primary fw-semibold">
                  Iniciar sesión
                </button>
              </div>
            </form>

            <!-- Separador visual entre el login con contraseña y el login con Google -->
            <div class="d-flex align-items-center my-3">
              <hr class="flex-grow-1">                                   <!-- Línea izquierda -->
              <span class="px-2 small text-body-secondary">o</span>      <!-- Texto "o" en el centro -->
              <hr class="flex-grow-1">                                   <!-- Línea derecha -->
            </div>

            <!-- Botón que inicia el proceso con Google: lleva al controlador, que redirige a la página de Google -->
            <a href="app/controladores/GoogleControlador.php" class="btn btn-outline-secondary w-100 fw-semibold">
              Continuar con Google
            </a>

            <div class="text-center mt-3">
              <span class="small text-body-secondary">¿No tienes cuenta?</span>
              <a href="app/vista/registro.php" class="small text-decoration-none fw-semibold">Registrarme</a>
            </div>

          </div>
        </div>
        <p class="text-center text-body-secondary small mt-3 mb-0">© 2026 Fluxario — Bogotá, Colombia</p>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
