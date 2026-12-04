<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/MovimientoModelo.php';

verificarSesion();

$modelo = new MovimientoModelo($pdo);
$accion = $_POST['accion'] ?? '';

try {
    if ($accion === 'crear') {
        $modelo->registrarVenta(
            (int) $_SESSION['id_usuario'],
            (int) $_POST['id_producto'],
            (int) $_POST['cantidad'],
            (int) $_POST['precio_unitario'],
            $_POST['metodo_pago'] ?? 'Efectivo'
        );
        header('Location: /fluxario/app/vista/ventas.php?ok=creado');
    } elseif ($accion === 'anular') {
        $modelo->anularVenta((int) $_POST['id_venta']);
        header('Location: /fluxario/app/vista/ventas.php?ok=anulado');
    } else {
        header('Location: /fluxario/app/vista/ventas.php');
    }
} catch (Throwable $e) {
    // Si el trigger trg_detalle_venta_ai lanza 'Stock insuficiente para la venta'
    header('Location: /fluxario/app/vista/ventas.php?error=stock');
}
exit;
