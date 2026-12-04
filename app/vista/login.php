<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ingresar — Fluxario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">

  <!-- Barra superior minimalista -->
  <header class="navbar bg-body border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
        <svg width="24" height="24" viewBox="0 0 26 26">
          <rect width="26" height="26" rx="6" fill="#122437"/>
          <path d="M6 18V9l7-3.5L20 9v9l-7 3.5-7-3.5Z" stroke="#E3A33D" stroke-width="1.6" fill="none"/>
          <path d="M6 9l7 3.5L20 9M13 12.5V20" stroke="#E3A33D" stroke-width="1.6"/>
        </svg>
        <span>Fluxario</span>
      </a>
      <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver al inicio</a>
    </div>
  </header>

  <!-- Contenedor centrado del formulario -->
  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
        <div class="card shadow-sm border">
          <div class="card-body p-4">
            
            <!-- Encabezado de la tarjeta -->
            <div class="text-center mb-4">
              <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width: 48px; height: 48px; background-color: #122437;">
                <svg width="26" height="26" viewBox="0 0 26 26">
                  <path d="M6 18V9l7-3.5L20 9v9l-7 3.5-7-3.5Z" stroke="#E3A33D" stroke-width="1.8" fill="none"/>
                  <path d="M6 9l7 3.5L20 9M13 12.5V20" stroke="#E3A33D" stroke-width="1.8"/>
                </svg>
              </div>
              <h1 class="h4 fw-bold mb-1">Ingresar a Fluxario</h1>
              <p class="text-body-secondary small mb-0">Accede al panel de inventario de tu negocio</p>
            </div>

            <!-- Alerta dinámica si el controlador devuelve un error por URL (?error=...) -->
            <?php if (isset($_GET['error'])): ?>
              <div class="alert alert-danger py-2 small" role="alert">
                <?php 
                  if ($_GET['error'] === 'credenciales') {
                    echo 'Correo o contraseña incorrectos.';
                  } elseif ($_GET['error'] === 'inactivo') {
                    echo 'Tu usuario se encuentra inactivo.';
                  } else {
                    echo 'Por favor, completa todos los campos.';
                  }
                ?>
              </div>
            <?php endif; ?>

            <!-- Formulario conectado al controlador PHP -->
            <form action="../controladores/logincontrolador.php" method="POST" class="d-grid gap-3">
              <div>
                <label for="correo" class="form-label fw-semibold small">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="example@gmail.com" class="form-control">
              </div>

              <div>
                <label for="contrasena" class="form-label fw-semibold small">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" required placeholder="••••••••" class="form-control">
              </div>

              <div class="d-grid mt-2">
                <button type="submit" name="btn_ingresar" class="btn fw-semibold text-white" style="background-color: #122437;">
                  Iniciar sesión
                </button>
              </div>
            </form>

          </div>
        </div>
        <p class="text-center text-body-secondary small mt-3 mb-0">© 2026 Fluxario — Bogotá, Colombia</p>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
