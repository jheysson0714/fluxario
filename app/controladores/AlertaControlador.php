<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/MovimientoModelo.php';

verificarSesion();

$modelo = new MovimientoModelo($pdo);
if (($_POST['accion'] ?? '') === 'cerrar') {
    $modelo->cerrarAlerta((int) ($_POST['id_advertencia'] ?? 0));
}
header('Location: /fluxario/app/vista/alertas.php?ok=cerrada');
exit;
