<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/ProveedorModelo.php';

soloAdministrador();

$modelo      = new ProveedorModelo($pdo);
$proveedores = $modelo->listar();

$tituloPagina = 'Proveedores';
$paginaActiva = 'proveedores';
require_once __DIR__ . '/includes/layout_top.php';
?>

<h2 class="h3 fw-bold mb-4">CRUD de Proveedores</h2>

<?php if (isset($_GET['ok'])): ?>
  <div class="alert alert-success py-2 small">Proveedor actualizado correctamente.</div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert alert-danger py-2 small">Error al guardar proveedor (verifica que el NIT no esté repetido).</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Agregar proveedor</h4>
    <form action="app/controladores/ProveedorControlador.php" method="POST" class="row g-3 align-items-end">
      <input type="hidden" name="accion" value="crear">
      <div class="col-md-2">
        <label class="form-label small fw-semibold">NIT</label>
        <input name="nit" required placeholder="900123456-1" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Razón social</label>
        <input name="nombre" required placeholder="Suministros Bogotá" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Teléfono</label>
        <input name="telefono" required placeholder="3001234567" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Correo</label>
        <input name="correo" type="email" required placeholder="ventas@proveedor.com" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Día entrega</label>
        <input name="dia_entrega" type="date" value="<?= date('Y-m-d') ?>" required class="form-control">
      </div>
      <div class="col-md-10">
        <label class="form-label small fw-semibold">Dirección</label>
        <input name="direccion" required placeholder="Cra 15 # 80-20, Bogotá" class="form-control">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">Agregar</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Listado de proveedores</h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>NIT</th><th>Proveedor</th><th>Teléfono</th><th>Correo</th><th>Dirección</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
          <?php if (empty($proveedores)): ?>
            <tr><td colspan="6" class="text-center text-body-secondary py-3">Aún no hay proveedores registrados.</td></tr>
          <?php endif; ?>
          <?php foreach ($proveedores as $pr): ?>
            <tr>
              <td><code><?= htmlspecialchars($pr['nit']) ?></code></td>
              <td class="fw-semibold"><?= htmlspecialchars($pr['nombre']) ?></td>
              <td><?= htmlspecialchars($pr['telefono']) ?></td>
              <td><?= htmlspecialchars($pr['correo']) ?></td>
              <td><?= htmlspecialchars($pr['direccion']) ?></td>
              <td class="text-end">
                <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editProv<?= $pr['id_proveedor'] ?>">Editar</button>
                <form action="app/controladores/ProveedorControlador.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar proveedor?');">
                  <input type="hidden" name="accion" value="eliminar">
                  <input type="hidden" name="id_proveedor" value="<?= $pr['id_proveedor'] ?>">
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

<!-- Modales de edición de proveedores (fuera de la tabla) -->
<?php foreach ($proveedores as $pr): ?>
  <div class="modal fade" id="editProv<?= $pr['id_proveedor'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <form action="app/controladores/ProveedorControlador.php" method="POST" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Editar proveedor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body d-grid gap-2">
          <input type="hidden" name="accion" value="editar">
          <input type="hidden" name="id_proveedor" value="<?= $pr['id_proveedor'] ?>">
          <div>
            <label class="form-label small">NIT</label>
            <input name="nit" value="<?= htmlspecialchars($pr['nit']) ?>" required class="form-control">
          </div>
          <div>
            <label class="form-label small">Nombre</label>
            <input name="nombre" value="<?= htmlspecialchars($pr['nombre']) ?>" required class="form-control">
          </div>
          <div>
            <label class="form-label small">Teléfono</label>
            <input name="telefono" value="<?= htmlspecialchars($pr['telefono']) ?>" required class="form-control">
          </div>
          <div>
            <label class="form-label small">Correo</label>
            <input name="correo" type="email" value="<?= htmlspecialchars($pr['correo']) ?>" required class="form-control">
          </div>
          <div>
            <label class="form-label small">Dirección</label>
            <input name="direccion" value="<?= htmlspecialchars($pr['direccion']) ?>" required class="form-control">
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
