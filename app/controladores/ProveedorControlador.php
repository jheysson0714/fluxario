<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/ProveedorModelo.php';

soloAdministrador();

$modelo = new ProveedorModelo($pdo);
$accion = $_POST['accion'] ?? '';

try {
    if ($accion === 'crear') {
        $modelo->crear($_POST);
        header('Location: /fluxario/app/vista/proveedores.php?ok=creado');
    } elseif ($accion === 'editar') {
        $modelo->actualizar($_POST);
        header('Location: /fluxario/app/vista/proveedores.php?ok=editado');
    } elseif ($accion === 'eliminar') {
        $modelo->eliminar((int) ($_POST['id_proveedor'] ?? 0));
        header('Location: /fluxario/app/vista/proveedores.php?ok=eliminado');
    } else {
        header('Location: /fluxario/app/vista/proveedores.php');
    }
} catch (PDOException $e) {
    header('Location: /fluxario/app/vista/proveedores.php?error=bd');
}
exit;
