<?php
session_start();
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /fluxario/app/vista/login.php');
    exit;
}

$correo     = trim($_POST['correo'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

if ($correo === '' || $contrasena === '') {
    header('Location: /fluxario/app/vista/login.php?error=campos');
    exit;
}

$modelo  = new UsuarioModelo($pdo);
$usuario = $modelo->buscarPorCorreo($correo);

if (!$usuario) {
    header('Location: /fluxario/app/vista/login.php?error=credenciales');
    exit;
}

if ((int) $usuario['estado'] !== 1) {
    header('Location: /fluxario/app/vista/login.php?error=inactivo');
    exit;
}

$claveValida = password_verify($contrasena, $usuario['contrasena'])
            || hash_equals((string) $usuario['contrasena'], $contrasena);

if (!$claveValida) {
    header('Location: /fluxario/app/vista/login.php?error=credenciales');
    exit;
}

session_regenerate_id(true);
$_SESSION['id_usuario'] = $usuario['id_usuario'];
$_SESSION['nombre']     = $usuario['nombre'];
$_SESSION['correo']     = $usuario['correo'];
$_SESSION['rol']        = $usuario['rol'];

header('Location: /fluxario/app/vista/dashboard.php');
exit;
