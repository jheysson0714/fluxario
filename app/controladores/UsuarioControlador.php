<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

soloAdministrador();

$modelo = new UsuarioModelo($pdo);
$accion = $_POST['accion'] ?? '';

try {
    if ($accion === 'crear') {
        $modelo->crear($_POST);
        header('Location: /fluxario/app/vista/usuarios.php?ok=creado');
    } elseif ($accion === 'editar') {
        $modelo->actualizar($_POST);
        header('Location: /fluxario/app/vista/usuarios.php?ok=editado');
    } elseif ($accion === 'eliminar') {
        $id = (int) ($_POST['id_usuario'] ?? 0);
        if ($id !== (int) $_SESSION['id_usuario']) {
            $modelo->eliminar($id);
        }
        header('Location: /fluxario/app/vista/usuarios.php?ok=eliminado');
    } else {
        header('Location: /fluxario/app/vista/usuarios.php');
    }
} catch (PDOException $e) {
    header('Location: /fluxario/app/vista/usuarios.php?error=bd');
}
exit;
