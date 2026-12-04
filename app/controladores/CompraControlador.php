<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/MovimientoModelo.php';

verificarSesion();

$modelo = new MovimientoModelo($pdo);
$accion = $_POST['accion'] ?? '';

try {
    if ($accion === 'crear') {
        $modelo->registrarCompra(
            (int) $_SESSION['id_usuario'],
            (int) $_POST['id_proveedor'],
            (int) $_POST['id_producto'],
            (int) $_POST['cantidad'],
            (int) $_POST['costo_unitario']
        );
        header('Location: /fluxario/app/vista/compras.php?ok=creado');
    } else {
        header('Location: /fluxario/app/vista/compras.php');
    }
} catch (Throwable $e) {
    header('Location: /fluxario/app/vista/compras.php?error=bd');
}
exit;
