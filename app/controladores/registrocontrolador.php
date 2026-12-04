<?php
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /fluxario/app/vista/registro.php');
    exit;
}

$modelo = new UsuarioModelo($pdo);

try {
    $modelo->crear([
        'num_documento' => trim($_POST['documento'] ?? ''),
        'nombre'        => trim($_POST['nombre'] ?? ''),
        'telefono'      => trim($_POST['telefono'] ?? 'Sin teléfono'),
        'correo'        => trim($_POST['correo'] ?? ''),
        'direccion'     => trim($_POST['direccion'] ?? 'Bogotá'),
        'contrasena'    => trim($_POST['contrasena'] ?? ''),
        'rol'           => 'Empleado',
    ]);

    header('Location: /fluxario/app/vista/login.php?registro=exitoso');
    exit;
} catch (PDOException $e) {
    header('Location: /fluxario/app/vista/registro.php?error=duplicado');
    exit;
}
