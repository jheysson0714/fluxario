<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/CategoriaModelo.php';

verificarSesion();

$modelo = new CategoriaModelo($pdo);
$accion = $_POST['accion'] ?? '';

try {
    if ($accion === 'crear') {
        $modelo->crear(trim($_POST['nombre'] ?? ''), trim($_POST['descripcion'] ?? ''));
        header('Location: /fluxario/app/vista/categorias.php?ok=creado');
    } elseif ($accion === 'editar') {
        $modelo->actualizar((int) $_POST['id_categoria'], trim($_POST['nombre'] ?? ''), trim($_POST['descripcion'] ?? ''));
        header('Location: /fluxario/app/vista/categorias.php?ok=editado');
    } elseif ($accion === 'eliminar') {
        $modelo->eliminar((int) ($_POST['id_categoria'] ?? 0));
        header('Location: /fluxario/app/vista/categorias.php?ok=eliminado');
    } else {
        header('Location: /fluxario/app/vista/categorias.php');
    }
} catch (PDOException $e) {
    header('Location: /fluxario/app/vista/categorias.php?error=bd');
}
exit;
