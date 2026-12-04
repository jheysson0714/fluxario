<?php
// Incluye la conexión a la base de datos subiendo dos niveles desde app/vistas/
require_once __DIR__ . '/../../config/conexion.php';
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="/fluxario/">
  <title>Fluxario — Software de inventario para mipymes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/fluxario-theme.css" rel="stylesheet">
  
</head>
<body class="bg-body">

<header class="navbar navbar-expand-lg bg-body border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
      <img src="img/Logo de carrito con crecimiento y analítica-2.png" alt="Logo FLUXARIO" class="flx-logo-img">
      <span>Fluxario</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Alternar navegación">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="landingNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
        <li class="nav-item"><a class="nav-link" href="#modulos">Módulos</a></li>
        <li class="nav-item"><a class="nav-link" href="#como-funciona">Cómo funciona</a></li>
        <li class="nav-item"><a class="nav-link" href="#casos-de-uso">Casos de uso</a></li>
      </ul>
      <div class="d-flex gap-2">
        <a href="app/vista/login.php" class="btn btn-outline-secondary">Ingresar</a>
        <a href="app/vista/registro.php" class="btn btn-primary">Registrar</a>
      </div>

    </div>
  </div>
</header>

<main>
  <!-- Hero -->
  <section class="py-5 bg-body-tertiary border-bottom">
    <div class="container py-lg-4">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6">
          <span class="badge text-bg-warning mb-3">Software para mipymes en Bogotá</span>
          <h1 class="display-5 fw-bold mb-3">El inventario de tu negocio, en un solo lugar</h1>
          <p class="lead text-body-secondary mb-4">Fluxario reúne productos, compras, ventas y reportes en una sola plataforma pensada para mipymes de Bogotá.</p>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary btn-lg" onclick="window.location.href='app/vista/login.php'">Prueba gratis</button>
            <a href="#modulos" class="btn btn-outline-secondary btn-lg">Ver módulos</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card shadow-sm border">
            <div class="card-header bg-body-secondary d-flex align-items-center gap-2 py-2">
              <span class="badge rounded-pill text-bg-danger p-1"> </span>
              <span class="badge rounded-pill text-bg-warning p-1"> </span>
              <span class="badge rounded-pill text-bg-success p-1"> </span>
              <small class="text-body-secondary ms-2">Panel en vivo — Fluxario</small>
            </div>
            <div class="card-body">
              <div class="row g-2 text-center mb-3">
                <div class="col-4">
                  <div class="p-2 rounded bg-primary-subtle text-primary-emphasis">
                    <div class="fs-4 fw-bold">312</div>
                    <div class="small">Productos activos</div>
                  </div>
                </div>
                <div class="col-4">
                  <div class="p-2 rounded bg-success-subtle text-success-emphasis">
                    <div class="fs-4 fw-bold">$4.2M</div>
                    <div class="small">Ventas del mes</div>
                  </div>
                </div>
                <div class="col-4">
                  <div class="p-2 rounded bg-warning-subtle text-warning-emphasis">
                    <div class="fs-4 fw-bold">6</div>
                    <div class="small">Por reabastecer</div>
                  </div>
                </div>
              </div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                  <span>Filamento PLA 1kg</span>
                  <span class="badge text-bg-success rounded-pill">42 uds.</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                  <span>Tornillería M4</span>
                  <span class="badge text-bg-warning rounded-pill">6 uds.</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                  <span>Kit de empaque</span>
                  <span class="badge text-bg-success rounded-pill">118 uds.</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Módulos -->
  <section class="py-5" id="modulos">
    <div class="container">
      <div class="mb-4 text-center">
        <h2 class="fw-bold">Un módulo para cada parte de tu operación</h2>
        <p class="text-body-secondary">Cada módulo de Fluxario se conecta con los demás, así que el stock se actualiza solo cuando compras o vendes.</p>
      </div>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">📦</div>
            <h3 class="h5 fw-bold">Productos</h3>
            <p class="text-body-secondary mb-0">Catálogo y referencias</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">🏷️</div>
            <h3 class="h5 fw-bold">Categorías</h3>
            <p class="text-body-secondary mb-0">Organización por tipo</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">🚚</div>
            <h3 class="h5 fw-bold">Proveedores</h3>
            <p class="text-body-secondary mb-0">Contactos y pedidos</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">🛒</div>
            <h3 class="h5 fw-bold">Compras</h3>
            <p class="text-body-secondary mb-0">Entradas de stock</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">💳</div>
            <h3 class="h5 fw-bold">Ventas</h3>
            <p class="text-body-secondary mb-0">Salidas y descuentos</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">📊</div>
            <h3 class="h5 fw-bold">Reportes</h3>
            <p class="text-body-secondary mb-0">Historial e indicadores</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">👤</div>
            <h3 class="h5 fw-bold">Usuarios</h3>
            <p class="text-body-secondary mb-0">Empleados y roles</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <div class="fs-2 mb-2">⚠️</div>
            <h3 class="h5 fw-bold">Alertas</h3>
            <p class="text-body-secondary mb-0">Avisos por categoría</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Cómo funciona -->
  <section class="py-5 bg-body-tertiary border-top border-bottom" id="como-funciona">
    <div class="container">
      <div class="row align-items-center g-4 mb-5">
        <div class="col-md-6">
          <span class="text-uppercase small fw-bold text-primary">Productos y categorías</span>
          <h3 class="fw-bold mt-1">Un catálogo ordenado, no una libreta</h3>
          <ul class="list-unstyled mt-3 d-grid gap-2">
            <li>✓ Cada producto con referencia, ubicación y cantidad</li>
            <li>✓ Categorías para filtrar y generar alertas</li>
            <li>✓ Visible para todo el equipo en tiempo real</li>
          </ul>
        </div>
        <div class="col-md-6">
          <div class="card p-5 text-center bg-body border shadow-sm text-body-secondary fw-semibold">
            📦 Vista de catálogo en tiempo real
          </div>
        </div>
      </div>

      <div class="row align-items-center g-4 mb-5 flex-md-row-reverse">
        <div class="col-md-6">
          <span class="text-uppercase small fw-bold text-primary">Compras y proveedores</span>
          <h3 class="fw-bold mt-1">Entradas de stock sin reprocesos</h3>
          <ul class="list-unstyled mt-3 d-grid gap-2">
            <li>✓ Registra compras y el stock se actualiza solo</li>
            <li>✓ Historial de proveedores y pedidos</li>
            <li>✓ Evita quedarte sin producto clave</li>
          </ul>
        </div>
        <div class="col-md-6">
          <div class="card p-5 text-center bg-body border shadow-sm text-body-secondary fw-semibold">
            🛒 Vista de compras y recepción
          </div>
        </div>
      </div>

      <div class="row align-items-center g-4">
        <div class="col-md-6">
          <span class="text-uppercase small fw-bold text-primary">Ventas y reportes</span>
          <h3 class="fw-bold mt-1">Cada venta, reflejada al instante</h3>
          <ul class="list-unstyled mt-3 d-grid gap-2">
            <li>✓ Valida existencias antes de vender</li>
            <li>✓ Aplica descuentos cuando lo necesites</li>
            <li>✓ Reportes de ventas, compras e inventario</li>
          </ul>
        </div>
        <div class="col-md-6">
          <div class="card p-5 text-center bg-body border shadow-sm text-body-secondary fw-semibold">
            💳 Vista de ventas e indicadores
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Casos de uso -->
  <section class="py-5" id="casos-de-uso">
    <div class="container">
      <div class="mb-4 text-center">
        <h2 class="fw-bold">Casos de uso</h2>
        <p class="text-body-secondary">Así se reparte el trabajo dentro de Fluxario, según el diagrama del sistema.</p>
      </div>
      <div class="row g-3 row-cols-1 row-cols-md-3">
        <div class="col">
          <div class="card h-100 p-4 shadow-sm">
            <h3 class="h5 fw-bold">Empleado</h3>
            <p class="text-body-secondary mb-0">Iniciar sesión, gestionar productos, consultar stock, registrar compra y venta.</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-4 shadow-sm">
            <h3 class="h5 fw-bold">Administrador</h3>
            <p class="text-body-secondary mb-0">Generar reportes, administrar usuarios, gestionar categorías y proveedores, consultar historial.</p>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 p-4 shadow-sm">
            <h3 class="h5 fw-bold">Sistema</h3>
            <p class="text-body-secondary mb-0">Descuenta stock tras cada venta, genera advertencias por categoría y reportes automáticos.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Band -->
  <section class="py-5 bg-dark text-white text-center">
    <div class="container py-2">
      <h2 class="fw-bold mb-2">Empieza a controlar tu inventario hoy</h2>
      <p class="text-white-50 mb-4">Sin hojas de cálculo, sin sorpresas de stock.</p>
      <button class="btn btn-warning btn-lg fw-semibold" onclick="window.location.href='app/vista/login.php'">Probar Fluxario</button>
    </div>
  </section>
</main>

<footer class="py-5 bg-body-tertiary border-top">
  <div class="container">
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="fw-bold fs-5 mb-2">Fluxario</div>
        <p class="text-body-secondary small mb-0">Gestión de inventario para mipymes de Bogotá.</p>
      </div>
      <div class="col-6 col-md-3">
        <h4 class="h6 fw-bold">Producto</h4>
        <ul class="list-unstyled d-grid gap-1 small">
          <li><a href="#modulos" class="link-secondary text-decoration-none">Módulos</a></li>
          <li><a href="#como-funciona" class="link-secondary text-decoration-none">Cómo funciona</a></li>
          <li><a href="#casos-de-uso" class="link-secondary text-decoration-none">Casos de uso</a></li>
        </ul>
      </div>
      <div class="col-6 col-md-3">
        <h4 class="h6 fw-bold">Empresa</h4>
        <ul class="list-unstyled d-grid gap-1 small">
          <li><a href="#" class="link-secondary text-decoration-none">Sobre Fluxario</a></li>
          <li><a href="#" class="link-secondary text-decoration-none">Contacto</a></li>
        </ul>
      </div>
      <div class="col-md-2">
        <h4 class="h6 fw-bold">Cuenta</h4>
        <ul class="list-unstyled d-grid gap-1 small">
          <li><a href="#" class="link-secondary text-decoration-none" onclick="window.location.href='app/vista/login.php'">Ingresar</a></li>
          <li><a href="#" class="link-secondary text-decoration-none" onclick="window.location.href='app/vista/login.php'">Registrar</a></li>
        </ul>
      </div>
    </div>
    <div class="d-flex justify-content-between pt-3 border-top small text-body-secondary">
      <span>© 2026 Fluxario</span>
      <span>Bogotá, Colombia</span>
    </div>
  </div>
</footer>

<!-- Modal Nativo Bootstrap -->
<div class="modal fade" id="login-modal" tabindex="-1" aria-labelledby="loginModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <h3 class="modal-title h5 fw-bold" id="loginModalTitle">Ingresar a Fluxario</h3>
          <p class="text-body-secondary small mb-0" id="login-sub">Accede al panel de tu negocio según tu rol.</p>
        </div>
        <button type="button" class="btn-close" id="close-login" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <ul class="nav nav-pills nav-fill mb-3 bg-body-tertiary p-1 rounded" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active role-tab" data-role="empleado" role="tab" aria-selected="true" type="button">Empleado</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link role-tab" data-role="admin" role="tab" aria-selected="false" type="button">Administrador</button>
          </li>
        </ul>

        <form id="login-form" class="d-grid gap-3">
          <div>
            <label for="login-email" id="login-email-label" class="form-label">Correo</label>
            <input type="email" id="login-email" required placeholder="tucorreo@negocio.com" class="form-control">
          </div>
          <div>
            <label for="login-pass" class="form-label">Contraseña</label>
            <input type="password" id="login-pass" required placeholder="••••••••" class="form-control">
          </div>
          <div id="admin-code-field" hidden>
            <label for="login-code" class="form-label">Código de administrador</label>
            <input type="text" id="login-code" placeholder="Código de acceso interno" class="form-control">
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-primary" id="login-submit">Ingresar como empleado</button>
            <p id="login-msg" class="small text-danger mt-2 mb-0"></p>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/auth.js"></script>
</body>
</html>
