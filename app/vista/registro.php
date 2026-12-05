<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="/">
  <title>FLUXARIO — Registro</title>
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

  <main class="container my-auto py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="card shadow-sm p-4">
          <div class="text-center mb-3">
            <img src="img/logo-fluxario.png" alt="Logo FLUXARIO" class="flx-logo-login mb-2">
            <h3 class="h4 fw-bold mb-1">Crear cuenta</h3>
            <p class="text-body-secondary small mb-0">Regístrate como empleado en FLUXARIO</p>
          </div>

          <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2 small">
              No se pudo registrar. Verifica que el documento o correo no estén repetidos.
            </div>
          <?php endif; ?>

          <form action="app/controladores/registrocontrolador.php" method="POST" class="d-grid gap-3">
            <div>
              <label for="nombre" class="form-label small fw-semibold">Nombre completo</label>
              <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="row g-2">
              <div class="col-md-6">
                <label for="documento" class="form-label small fw-semibold">Documento</label>
                <input type="number" class="form-control" id="documento" name="documento" required>
              </div>
              <div class="col-md-6">
                <label for="telefono" class="form-label small fw-semibold">Teléfono</label>
                <input type="text" class="form-control" id="telefono" name="telefono" required>
              </div>
            </div>
            <div>
              <label for="direccion" class="form-label small fw-semibold">Dirección</label>
              <input type="text" class="form-control" id="direccion" name="direccion" required>
            </div>
            <div>
              <label for="correo" class="form-label small fw-semibold">Correo electrónico</label>
              <input type="email" class="form-control" id="correo" name="correo" required>
            </div>
            <div>
              <label for="clave" class="form-label small fw-semibold">Contraseña</label>
              <input type="password" class="form-control" id="clave" name="contrasena" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Registrarme</button>
          </form>

          <!-- Separador visual entre el registro con formulario y el registro con Google -->
          <div class="d-flex align-items-center my-3">
            <hr class="flex-grow-1">                                   <!-- Línea izquierda -->
            <span class="px-2 small text-body-secondary">o</span>      <!-- Texto "o" en el centro -->
            <hr class="flex-grow-1">                                   <!-- Línea derecha -->
          </div>

          <!-- Registro con Google: el mismo controlador crea la cuenta si el correo aún no existe -->
          <a href="app/controladores/GoogleControlador.php" class="btn btn-outline-secondary w-100 fw-semibold">
            Registrarme con Google
          </a>

          <div class="text-center mt-3">
            <span class="small text-body-secondary">¿Ya tienes cuenta?</span>
            <a href="app/vista/login.php" class="small text-decoration-none fw-semibold">Ingresar</a>
          </div>
        </div>
      </div>
    </div>
  </main>

</body>
</html>
