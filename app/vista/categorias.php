<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/CategoriaModelo.php';

verificarSesion();

$modelo     = new CategoriaModelo($pdo);
$categorias = $modelo->listar();

$tituloPagina = 'Categorías';
$paginaActiva = 'categorias';
require_once __DIR__ . '/includes/layout_top.php';
?>

<h2 class="h3 fw-bold mb-4">CRUD de Categorías</h2>

<?php if (isset($_GET['ok'])): ?>
  <div class="alert alert-success py-2 small">Categoría actualizada correctamente.</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Agregar categoría</h4>
    <form action="app/controladores/CategoriaControlador.php" method="POST" class="row g-3 align-items-end">
      <input type="hidden" name="accion" value="crear">
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Nombre</label>
        <input name="nombre" required placeholder="Ej. Empaque" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Descripción</label>
        <input name="descripcion" placeholder="Cajas, bolsas y cintas" class="form-control">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">Agregar</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Listado de categorías</h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Categoría</th><th>Descripción</th><th>Productos</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
          <?php if (empty($categorias)): ?>
            <tr><td colspan="4" class="text-center text-body-secondary py-3">Aún no hay categorías registradas.</td></tr>
          <?php endif; ?>
          <?php foreach ($categorias as $c): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($c['nombre']) ?></td>
              <td><?= htmlspecialchars($c['descripcion']) ?></td>
              <td><span class="badge text-bg-secondary"><?= (int) $c['total_productos'] ?></span></td>
              <td class="text-end">
                <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editCat<?= $c['id_categoria'] ?>">Editar</button>
                <form action="app/controladores/CategoriaControlador.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar categoría?');">
                  <input type="hidden" name="accion" value="eliminar">
                  <input type="hidden" name="id_categoria" value="<?= $c['id_categoria'] ?>">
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

<!-- Modales de edición de categorías (fuera de la tabla) -->
<?php foreach ($categorias as $c): ?>
  <div class="modal fade" id="editCat<?= $c['id_categoria'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <form action="app/controladores/CategoriaControlador.php" method="POST" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Editar categoría</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body d-grid gap-2">
          <input type="hidden" name="accion" value="editar">
          <input type="hidden" name="id_categoria" value="<?= $c['id_categoria'] ?>">
          <div>
            <label class="form-label small">Nombre</label>
            <input name="nombre" value="<?= htmlspecialchars($c['nombre']) ?>" required class="form-control">
          </div>
          <div>
            <label class="form-label small">Descripción</label>
            <input name="descripcion" value="<?= htmlspecialchars($c['descripcion']) ?>" class="form-control">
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
