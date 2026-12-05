<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/MovimientoModelo.php';

verificarSesion();

$movModelo = new MovimientoModelo($pdo);
$resumen   = $movModelo->resumenDashboard();
$ventas    = array_slice($movModelo->listarVentas(), 0, 5);
$compras   = array_slice($movModelo->listarCompras(), 0, 5);

$tituloPagina = 'Panel de información';
$paginaActiva = 'dashboard';
require_once __DIR__ . '/includes/layout_top.php';
?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'sin_permiso'): ?>
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
    No tienes permisos de Administrador para acceder a esa sección.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
  <div>
    <h2 class="h3 fw-bold mb-0">
      Hola, <?= htmlspecialchars($nombreUsr) ?>
      <span class="badge text-bg-success fs-6 align-middle ms-2">● en vivo</span>
    </h2>
    <p class="text-body-secondary small mb-0">
      Vista de <?= $esAdmin ? 'Administración total del sistema' : 'Operación diaria de inventario, compras y ventas' ?>.
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="app/vista/ventas.php" class="btn btn-primary btn-sm">+ Registrar venta</a>
    <a href="app/vista/compras.php" class="btn btn-outline-secondary btn-sm">+ Registrar compra</a>
    <?php if ($esAdmin): ?>
      <a href="app/vista/usuarios.php" class="btn btn-warning btn-sm">Gestionar usuarios</a>
    <?php endif; ?>
  </div>
</div>

<!-- Tarjetas KPI -->
<div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-4 mb-4">
  <div class="col">
    <div class="card border-start border-primary border-4 shadow-sm h-100">
      <div class="card-body">
        <div class="fs-3 fw-bold text-primary"><?= $resumen['productos'] ?></div>
        <div class="text-body-secondary small">Productos activos (<?= $resumen['stock'] ?> uds.)</div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card border-start border-warning border-4 shadow-sm h-100">
      <div class="card-body">
        <div class="fs-3 fw-bold text-warning-emphasis"><?= $resumen['compras'] ?></div>
        <div class="text-body-secondary small">Compras registradas</div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card border-start border-success border-4 shadow-sm h-100">
      <div class="card-body">
        <div class="fs-3 fw-bold text-success"><?= $resumen['ventas'] ?></div>
        <div class="text-body-secondary small">Ventas registradas</div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card border-start border-danger border-4 shadow-sm h-100">
      <div class="card-body">
        <div class="fs-3 fw-bold text-danger"><?= $resumen['alertas'] ?></div>
        <div class="text-body-secondary small">Alertas de stock activas</div>
      </div>
    </div>
  </div>
</div>

<!-- Accesos rápidos según rol -->
<div class="row g-3 mb-4">
  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Estado del inventario</h4>
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between px-0">
            <span>Unidades totales en bodega</span><b><?= $resumen['stock'] ?> uds.</b>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span>Productos con stock bajo</span><b class="text-warning-emphasis"><?= $resumen['bajo'] ?></b>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span>Productos agotados</span><b class="text-danger"><?= $resumen['agotados'] ?></b>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Permisos de tu rol (<?= htmlspecialchars($rolUsr) ?>)</h4>
        <?php if ($esAdmin): ?>
          <ul class="list-unstyled d-grid gap-2 mb-0 small">
            <li>✅ CRUD completo de <strong>Usuarios</strong> y asignación de roles (Administrador / Empleado).</li>
            <li>✅ CRUD completo de <strong>Proveedores</strong>, <strong>Productos</strong> y <strong>Categorías</strong>.</li>
            <li>✅ Registro de <strong>Compras</strong>, <strong>Ventas</strong>, anulación y gestión de <strong>Alertas</strong>.</li>
          </ul>
        <?php else: ?>
          <ul class="list-unstyled d-grid gap-2 mb-0 small">
            <li>✅ Gestión de <strong>Productos</strong> y <strong>Categorías</strong> del catálogo.</li>
            <li>✅ Registro de <strong>Compras</strong> (entradas) y <strong>Ventas</strong> (salidas de stock).</li>
            <li>✅ Consulta de <strong>Alertas</strong> de inventario.</li>
            <li>🔒 Gestión de <strong>Usuarios</strong> y <strong>Proveedores</strong> reservada para Administrador.</li>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Últimas compras y ventas -->
<div class="row g-3">
  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Últimas compras</h4>
        <?php if (empty($compras)): ?>
          <p class="text-body-secondary small mb-0">Aún no hay compras registradas.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light"><tr><th>Producto</th><th>Proveedor</th><th>Cant.</th><th>Total</th></tr></thead>
              <tbody>
                <?php foreach ($compras as $c): ?>
                  <tr>
                    <td><?= htmlspecialchars($c['producto']) ?></td>
                    <td><?= htmlspecialchars($c['proveedor']) ?></td>
                    <td><?= (int) $c['cantidad'] ?></td>
                    <td>$<?= number_format((int) $c['monto_final'], 0, ',', '.') ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Últimas ventas</h4>
        <?php if (empty($ventas)): ?>
          <p class="text-body-secondary small mb-0">Aún no hay ventas registradas.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light"><tr><th>Producto</th><th>Cant.</th><th>Total</th><th>Estado</th></tr></thead>
              <tbody>
                <?php foreach ($ventas as $v): ?>
                  <tr>
                    <td><?= htmlspecialchars($v['producto']) ?></td>
                    <td><?= (int) $v['cantidad'] ?></td>
                    <td>$<?= number_format((int) $v['monto_final'], 0, ',', '.') ?></td>
                    <td>
                      <?= $v['estado_venta'] ? '<span class="badge text-bg-success">Activa</span>' : '<span class="badge text-bg-danger">Anulada</span>' ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
