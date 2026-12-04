<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . '/../../config/conexion.php';

// Verifica si los datos llegaron mediante el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibe y limpia los datos del formulario
    $nombre = trim($_POST['nombre']);
    $documento = trim($_POST['documento']);
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    try {
        // Encripta la contraseña para protegerla
        $passwordHash = password_hash($contrasena, PASSWORD_BCRYPT);

        // Prepara la consulta para insertar el nuevo usuario usando 'contrasena'
        $sql = "INSERT INTO usuario (NUM_DOCUMENTO, NOMBRE, CORREO, CONTRASENA, ROL, ESTADO) 
                VALUES (:documento, :nombre, :correo, :contrasena, 'Empleado', 1)";
        $stmt = $pdo->prepare($sql);

        // Asocia los valores y ejecuta la inserción
        $stmt->execute([
            ':documento' => $documento,
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':contrasena' => $passwordHash
        ]);

        // Redirige al login tras un registro exitoso
        header("Location: ../vista/login.php?registro=exitoso");
        exit();

    } catch (PDOException $e) {
        // Si hay un error, redirige de vuelta con el aviso
        header("Location: ../vista/registro.php?error=duplicado");
        exit();
    }
}
?>
