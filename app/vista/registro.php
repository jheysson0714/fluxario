<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLUXARIO - Registro</title>
    <!-- Cargamos Bootstrap 5 para mantener el diseño minimalista -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <!-- Tarjeta centrada con sombra suave -->
    <div class="card shadow-sm p-4" style="max-width: 420px; width: 100%;">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Crear cuenta</h3>
            <p class="text-muted small">Regístrate en FLUXARIO</p>
        </div>

        <!-- El atributo action envía los datos al controlador correspondiente -->
        <!-- El método POST envía la información oculta en la petición (seguro para contraseñas) -->
        <form action="../controladores/RegistroControlador.php" method="POST">
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre completo</label>
                <!-- El atributo 'name' es la clave con la que PHP recibirá este dato en $_POST['nombre'] -->
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>

            <div class="mb-3">
                <label for="documento" class="form-label">Número de documento</label>
                <input type="text" class="form-control" id="documento" name="documento" required>
            </div>

            <div class="mb-3">
                <label for="correo" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="correo" name="correo" required>
            </div>

            <div class="mb-3">
                <label for="clave" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="clave" name="contrasena" required>
            </div>

            <!-- Botón de envío que dispara el formulario -->
            <button type="submit" class="btn btn-dark w-100">Registrarme</button>
        </form>

        <!-- Enlace de navegación para volver al login si ya tiene cuenta -->
        <div class="text-center mt-3">
            <span class="small text-muted">¿Ya tienes cuenta?</span>
            <a href="login.php" class="small text-decoration-none">Ingresar</a>
        </div>
    </div>

</body>
</html>
