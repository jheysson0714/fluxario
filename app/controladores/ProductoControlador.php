<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/ProductoModelo.php';

verificarSesion();

$modelo = new ProductoModelo($pdo);
$accion = $_POST['accion'] ?? '';

try {
    if ($accion === 'crear') {
        $modelo->crear($_POST);
        header('Location: /fluxario/app/vista/productos.php?ok=creado');
    } elseif ($accion === 'editar') {
        $modelo->actualizar($_POST);
        header('Location: /fluxario/app/vista/productos.php?ok=editado');
    } elseif ($accion === 'eliminar') {
        $modelo->eliminar((int) ($_POST['id_producto'] ?? 0));
        header('Location: /fluxario/app/vista/productos.php?ok=eliminado');
    } else {
        header('Location: /fluxario/app/vista/productos.php');
    }
} catch (PDOException $e) {
    header('Location: /fluxario/app/vista/productos.php?error=bd');
}
exit;
