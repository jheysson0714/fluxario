<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/MovimientoModelo.php';
require_once __DIR__ . '/../modelos/ProductoModelo.php';
require_once __DIR__ . '/../modelos/ProveedorModelo.php';

verificarSesion();

$movModelo   = new MovimientoModelo($pdo);
$prodModelo  = new ProductoModelo($pdo);
$provModelo  = new ProveedorModelo($pdo);

$compras     = $movModelo->listarCompras();
$productos   = $prodModelo->listar();
$proveedores = $provModelo->listar();

$tituloPagina = 'Compras';
$paginaActiva = 'compras';
require_once __DIR__ . '/includes/layout_top.php';
?>

<h2 class="h3 fw-bold mb-4">Registro de Compras</h2>

<?php if (isset($_GET['ok'])): ?>
  <div class="alert alert-success py-2 small">Compra registrada. El stock del producto se actualizó automáticamente.</div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert alert-danger py-2 small">No se pudo registrar la compra. Verifica que existan productos y proveedores.</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Registrar compra <small class="text-body-secondary fw-normal fs-6">(suma automáticamente al stock)</small></h4>
    <form action="app/controladores/CompraControlador.php" method="POST" class="row g-3 align-items-end">
      <input type="hidden" name="accion" value="crear">
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Producto</label>
        <select name="id_producto" required class="form-select">
          <?php foreach ($productos as $p): ?>
            <option value="<?= $p['id_producto'] ?>"><?= htmlspecialchars($p['nombre']) ?> (Stock: <?= $p['stock'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Proveedor</label>
        <select name="id_proveedor" required class="form-select">
          <?php foreach ($proveedores as $pr): ?>
            <option value="<?= $pr['id_proveedor'] ?>"><?= htmlspecialchars($pr['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Cantidad</label>
        <input name="cantidad" type="number" min="1" required class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Costo unitario</label>
        <input name="costo_unitario" type="number" min="1" required placeholder="COP" class="form-control">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary" <?= (empty($productos) || empty($proveedores)) ? 'disabled' : '' ?>>Registrar</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Historial de compras</h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Factura</th><th>Producto</th><th>Proveedor</th><th>Cant.</th><th>Costo unit.</th><th>Total (+IVA)</th><th>Fecha</th></tr>
        </thead>
        <tbody>
          <?php if (empty($compras)): ?>
            <tr><td colspan="7" class="text-center text-body-secondary py-3">Aún no hay compras registradas.</td></tr>
          <?php endif; ?>
          <?php foreach ($compras as $c): ?>
            <tr>
              <td><code><?= htmlspecialchars($c['num_factura']) ?></code></td>
              <td class="fw-semibold"><?= htmlspecialchars($c['producto']) ?></td>
              <td><?= htmlspecialchars($c['proveedor']) ?></td>
              <td><?= (int) $c['cantidad'] ?></td>
              <td>$<?= number_format($c['costo_unitario'], 0, ',', '.') ?></td>
              <td><strong>$<?= number_format($c['monto_final'], 0, ',', '.') ?></strong></td>
              <td><?= htmlspecialchars($c['fecha']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
