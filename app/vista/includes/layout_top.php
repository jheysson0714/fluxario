<?php
// Requiere que $tituloPagina y $paginaActiva estén definidos antes de incluir este archivo
$nombreUsr = $_SESSION['nombre'] ?? 'Usuario';
$rolUsr    = $_SESSION['rol'] ?? 'Empleado';
$esAdmin   = ($rolUsr === 'Administrador');
$logoUrl   = 'img/Logo de carrito con crecimiento y analítica-2.png';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="/fluxario/">
  <title><?= htmlspecialchars($tituloPagina ?? 'Fluxario') ?> — Fluxario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/fluxario-theme.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<div class="d-flex min-vh-100">
  <!-- Sidebar Desktop -->
  <aside class="d-none d-lg-flex flex-column flex-shrink-0 p-3 bg-body border-end" style="width: 260px;">
    <a href="index.php" class="d-flex align-items-center gap-2 mb-3 text-decoration-none text-body fw-bold fs-4">
      <img src="<?= $logoUrl ?>" alt="Logo FLUXARIO" class="flx-logo-img">
      <span>Fluxario</span>
    </a>

    <nav class="nav nav-pills flex-column gap-1 mb-auto">
      <a href="app/vista/dashboard.php" class="nav-link <?= ($paginaActiva === 'dashboard') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
        <span>◧</span><span>Panel de información</span>
      </a>
      <a href="app/vista/productos.php" class="nav-link <?= ($paginaActiva === 'productos') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
        <span>📦</span><span>Productos</span>
      </a>
      <a href="app/vista/categorias.php" class="nav-link <?= ($paginaActiva === 'categorias') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
        <span>🏷️</span><span>Categorías</span>
      </a>
      <a href="app/vista/compras.php" class="nav-link <?= ($paginaActiva === 'compras') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
        <span>🛒</span><span>Compras</span>
      </a>
      <a href="app/vista/ventas.php" class="nav-link <?= ($paginaActiva === 'ventas') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
        <span>💳</span><span>Ventas</span>
      </a>
      <a href="app/vista/alertas.php" class="nav-link <?= ($paginaActiva === 'alertas') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
        <span>⚠️</span><span>Alertas</span>
      </a>

      <?php if ($esAdmin): ?>
        <hr class="my-2">
        <div class="px-3 small text-uppercase opacity-75 fw-semibold">Administración</div>
        <a href="app/vista/proveedores.php" class="nav-link <?= ($paginaActiva === 'proveedores') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
          <span>🚚</span><span>Proveedores</span>
        </a>
        <a href="app/vista/usuarios.php" class="nav-link <?= ($paginaActiva === 'usuarios') ? 'active fw-semibold' : 'link-body-emphasis' ?> d-flex align-items-center gap-2 rounded-2 px-3 py-2">
          <span>👤</span><span>Usuarios y Roles</span>
        </a>
      <?php endif; ?>
    </nav>

    <div class="border-top pt-3 mt-3 small text-body-secondary">
      <div class="text-truncate mb-1">Sesión: <strong class="text-body"><?= htmlspecialchars($nombreUsr) ?></strong></div>
      <a href="app/controladores/logoutcontrolador.php" class="link-danger text-decoration-none fw-medium">Cerrar sesión</a>
    </div>
  </aside>

  <!-- Offcanvas Sidebar Mobile -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom">
      <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none text-body fw-bold fs-4" id="mobileSidebarLabel">
        <img src="<?= $logoUrl ?>" alt="Logo FLUXARIO" class="flx-logo-img">
        <span>Fluxario</span>
      </a>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <nav class="nav nav-pills flex-column gap-1 mb-auto">
        <a href="app/vista/dashboard.php" class="nav-link <?= ($paginaActiva === 'dashboard') ? 'active fw-semibold' : '' ?> px-3 py-2">◧ Panel de información</a>
        <a href="app/vista/productos.php" class="nav-link <?= ($paginaActiva === 'productos') ? 'active fw-semibold' : '' ?> px-3 py-2">📦 Productos</a>
        <a href="app/vista/categorias.php" class="nav-link <?= ($paginaActiva === 'categorias') ? 'active fw-semibold' : '' ?> px-3 py-2">🏷️ Categorías</a>
        <a href="app/vista/compras.php" class="nav-link <?= ($paginaActiva === 'compras') ? 'active fw-semibold' : '' ?> px-3 py-2">🛒 Compras</a>
        <a href="app/vista/ventas.php" class="nav-link <?= ($paginaActiva === 'ventas') ? 'active fw-semibold' : '' ?> px-3 py-2">💳 Ventas</a>
        <a href="app/vista/alertas.php" class="nav-link <?= ($paginaActiva === 'alertas') ? 'active fw-semibold' : '' ?> px-3 py-2">⚠️ Alertas</a>
        <?php if ($esAdmin): ?>
          <hr class="my-2">
          <a href="app/vista/proveedores.php" class="nav-link <?= ($paginaActiva === 'proveedores') ? 'active fw-semibold' : '' ?> px-3 py-2">🚚 Proveedores</a>
          <a href="app/vista/usuarios.php" class="nav-link <?= ($paginaActiva === 'usuarios') ? 'active fw-semibold' : '' ?> px-3 py-2">👤 Usuarios y Roles</a>
        <?php endif; ?>
      </nav>
      <div class="border-top pt-3 mt-3 small">
        <a href="app/controladores/logoutcontrolador.php" class="link-danger text-decoration-none fw-medium">Cerrar sesión</a>
      </div>
    </div>
  </div>

  <!-- Contenido principal -->
  <div class="flex-grow-1 d-flex flex-column min-w-0">
    <header class="navbar bg-body border-bottom px-3 px-md-4 py-2 sticky-top">
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Menú">☰</button>
        <span class="fw-semibold d-none d-sm-inline text-body-secondary">Sistema de Inventario FLUXARIO</span>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span class="badge <?= $esAdmin ? 'text-bg-primary' : 'text-bg-success' ?> px-3 py-2">
          <?= htmlspecialchars($rolUsr) ?>
        </span>
        <a href="app/vista/alertas.php" class="text-decoration-none fs-5" title="Alertas">🔔</a>
        <?php if ($esAdmin): ?>
          <a href="app/vista/usuarios.php" class="text-decoration-none fs-5" title="Gestión de Usuarios">⚙️</a>
        <?php endif; ?>
      </div>
    </header>

    <main class="p-3 p-md-4 container-fluid flex-grow-1">
