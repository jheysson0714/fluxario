<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarSesion(): void {
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: /fluxario/app/vista/login.php');
        exit;
    }
}

function soloAdministrador(): void {
    verificarSesion();
    if (($_SESSION['rol'] ?? '') !== 'Administrador') {
        header('Location: /fluxario/app/vista/dashboard.php?error=sin_permiso');
        exit;
    }
}

function esAdmin(): bool {
    return ($_SESSION['rol'] ?? '') === 'Administrador';
}
