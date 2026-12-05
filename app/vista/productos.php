<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/ProductoModelo.php';
require_once __DIR__ . '/../modelos/CategoriaModelo.php';

verificarSesion();

$prodModelo = new ProductoModelo($pdo);
$catModelo  = new CategoriaModelo($pdo);
$productos  = $prodModelo->listar();
$categorias = $catModelo->listar();

$tituloPagina = 'Productos';
$paginaActiva = 'productos';
require_once __DIR__ . '/includes/layout_top.php';
?>

<h2 class="h3 fw-bold mb-4">CRUD de Productos</h2>

<?php if (isset($_GET['ok'])): ?>
  <div class="alert alert-success py-2 small">Producto actualizado correctamente.</div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert alert-danger py-2 small">Error al guardar (verifica que el código SKU no esté repetido y exista al menos una categoría).</div>
<?php endif; ?>

<?php if (empty($categorias)): ?>
  <div class="alert alert-warning small">
    Primero crea al menos una categoría en <a href="app/vista/categorias.php" class="fw-bold">Categorías</a> para poder registrar productos.
  </div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Agregar producto</h4>
    <form action="app/controladores/ProductoControlador.php" method="POST" class="row g-3 align-items-end">
      <input type="hidden" name="accion" value="crear">
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Código SKU</label>
        <input name="codigo_sku" required placeholder="SKU-001" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Nombre</label>
        <input name="nombre" required placeholder="Ej. Caja cartón M" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Categoría</label>
        <select name="id_categoria" required class="form-select">
          <?php foreach ($categorias as $cat): ?>
            <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Precio costo</label>
        <input name="precio_costo" type="number" min="0" required placeholder="10000" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Precio venta</label>
        <input name="precio_venta" type="number" min="0" required placeholder="15000" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Stock inicial</label>
        <input name="stock" type="number" min="0" required value="0" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Stock mínimo</label>
        <input name="stock_minimo" type="number" min="1" required value="5" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Stock máximo</label>
        <input name="stock_maximo" type="number" min="1" required value="100" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Ubicación en bodega</label>
        <input name="ubicacion_stock" required value="Estante A1" class="form-control">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary" <?= empty($categorias) ? 'disabled' : '' ?>>Agregar</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Catálogo de productos <span class="badge text-bg-secondary ms-1"><?= count($productos) ?></span></h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>SKU</th>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Costo / Venta</th>
            <th>Stock</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($productos)): ?>
            <tr><td colspan="6" class="text-center text-body-secondary py-3">No hay productos registrados todavía.</td></tr>
          <?php endif; ?>
          <?php foreach ($productos as $p): ?>
            <tr>
              <td><code><?= htmlspecialchars($p['codigo_sku']) ?></code></td>
              <td class="fw-semibold"><?= htmlspecialchars($p['nombre']) ?></td>
              <td><?= htmlspecialchars($p['categoria_nombre']) ?></td>
              <td>$<?= number_format($p['precio_costo'], 0, ',', '.') ?> / <strong>$<?= number_format($p['precio_venta'], 0, ',', '.') ?></strong></td>
              <td>
                <?php if ($p['stock'] <= $p['stock_minimo']): ?>
                  <span class="badge text-bg-warning"><?= (int) $p['stock'] ?> uds. (Bajo)</span>
                <?php else: ?>
                  <span class="badge text-bg-success"><?= (int) $p['stock'] ?> uds.</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editProd<?= $p['id_producto'] ?>">Editar</button>
                <form action="app/controladores/ProductoControlador.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este producto?');">
                  <input type="hidden" name="accion" value="eliminar">
                  <input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
                  <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                </form>
              </td>
            </tr>

            
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modales de edición de productos (fuera de la tabla) -->
<?php foreach ($productos as $p): ?>
  <div class="modal fade" id="editProd<?= $p['id_producto'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <form action="app/controladores/ProductoControlador.php" method="POST" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Editar producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body d-grid gap-2">
          <input type="hidden" name="accion" value="editar">
          <input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
          <div class="row g-2">
            <div class="col-4">
              <label class="form-label small">SKU</label>
              <input name="codigo_sku" value="<?= htmlspecialchars($p['codigo_sku']) ?>" required class="form-control">
            </div>
            <div class="col-8">
              <label class="form-label small">Nombre</label>
              <input name="nombre" value="<?= htmlspecialchars($p['nombre']) ?>" required class="form-control">
            </div>
          </div>
          <div>
            <label class="form-label small">Categoría</label>
            <select name="id_categoria" class="form-select">
              <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['id_categoria'] ?>" <?= $cat['id_categoria'] == $p['id_categoria'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['nombre']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small">Precio costo</label>
              <input name="precio_costo" type="number" value="<?= (int) $p['precio_costo'] ?>" required class="form-control">
            </div>
            <div class="col-6">
              <label class="form-label small">Precio venta</label>
              <input name="precio_venta" type="number" value="<?= (int) $p['precio_venta'] ?>" required class="form-control">
            </div>
          </div>
          <div class="row g-2">
            <div class="col-4">
              <label class="form-label small">Stock</label>
              <input name="stock" type="number" value="<?= (int) $p['stock'] ?>" required class="form-control">
            </div>
            <div class="col-4">
              <label class="form-label small">Stock mín.</label>
              <input name="stock_minimo" type="number" value="<?= (int) $p['stock_minimo'] ?>" required class="form-control">
            </div>
            <div class="col-4">
              <label class="form-label small">Ubicación</label>
              <input name="ubicacion_stock" value="<?= htmlspecialchars($p['ubicacion_stock']) ?>" required class="form-control">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
