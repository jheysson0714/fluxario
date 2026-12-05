<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/MovimientoModelo.php';
require_once __DIR__ . '/../modelos/ProductoModelo.php';

verificarSesion();

$movModelo  = new MovimientoModelo($pdo);
$prodModelo = new ProductoModelo($pdo);

$ventas    = $movModelo->listarVentas();
$productos = $prodModelo->listar();

$tituloPagina = 'Ventas';
$paginaActiva = 'ventas';
require_once __DIR__ . '/includes/layout_top.php';
?>

<h2 class="h3 fw-bold mb-4">Registro de Ventas</h2>

<?php if (isset($_GET['ok']) && $_GET['ok'] === 'creado'): ?>
  <div class="alert alert-success py-2 small">Venta registrada y stock descontado automáticamente.</div>
<?php elseif (isset($_GET['ok']) && $_GET['ok'] === 'anulado'): ?>
  <div class="alert alert-info py-2 small">Venta anulada y stock devuelto a bodega.</div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert alert-danger py-2 small">Stock insuficiente para realizar esa venta.</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Registrar venta <small class="text-body-secondary fw-normal fs-6">(valida existencias y descuenta stock)</small></h4>
    <form action="app/controladores/VentaControlador.php" method="POST" class="row g-3 align-items-end">
      <input type="hidden" name="accion" value="crear">
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Producto</label>
        <select name="id_producto" required class="form-select">
          <?php foreach ($productos as $p): ?>
            <option value="<?= $p['id_producto'] ?>">
              <?= htmlspecialchars($p['nombre']) ?> (Disp: <?= $p['stock'] ?> | $<?= number_format($p['precio_venta'], 0, ',', '.') ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Cantidad</label>
        <input name="cantidad" type="number" min="1" required class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Precio unitario</label>
        <input name="precio_unitario" type="number" min="1" required placeholder="COP" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Método pago</label>
        <select name="metodo_pago" class="form-select">
          <option value="Efectivo">Efectivo</option>
          <option value="Tarjeta">Tarjeta</option>
          <option value="Transferencia">Transferencia</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary" <?= empty($productos) ? 'disabled' : '' ?>>Vender</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Historial de ventas</h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>N° Venta</th><th>Producto</th><th>Cant.</th><th>Precio</th><th>Total (+IVA)</th><th>Pago</th><th>Estado</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
          <?php if (empty($ventas)): ?>
            <tr><td colspan="8" class="text-center text-body-secondary py-3">Aún no hay ventas registradas.</td></tr>
          <?php endif; ?>
          <?php foreach ($ventas as $v): ?>
            <tr>
              <td><code><?= htmlspecialchars($v['num_venta']) ?></code></td>
              <td class="fw-semibold"><?= htmlspecialchars($v['producto']) ?></td>
              <td><?= (int) $v['cantidad'] ?></td>
              <td>$<?= number_format($v['precio_unitario'], 0, ',', '.') ?></td>
              <td><strong>$<?= number_format($v['monto_final'], 0, ',', '.') ?></strong></td>
              <td><?= htmlspecialchars($v['metodo_pago']) ?></td>
              <td>
                <?= $v['estado_venta'] ? '<span class="badge text-bg-success">Activa</span>' : '<span class="badge text-bg-danger">Anulada</span>' ?>
              </td>
              <td class="text-end">
                <?php if ($v['estado_venta']): ?>
                  <form action="app/controladores/VentaControlador.php" method="POST" class="d-inline" onsubmit="return confirm('¿Anular esta venta y devolver el stock?');">
                    <input type="hidden" name="accion" value="anular">
                    <input type="hidden" name="id_venta" value="<?= $v['id_venta'] ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Anular</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
