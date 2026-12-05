<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

soloAdministrador();

$modelo   = new UsuarioModelo($pdo);
$usuarios = $modelo->listar();

$tituloPagina = 'Usuarios y Roles';
$paginaActiva = 'usuarios';
require_once __DIR__ . '/includes/layout_top.php';
?>

<h2 class="h3 fw-bold mb-4">CRUD de Usuarios y Roles</h2>

<?php if (isset($_GET['ok'])): ?>
  <div class="alert alert-success py-2 small">Operación realizada correctamente.</div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert alert-danger py-2 small">Error al guardar usuario (verifica que correo y documento no estén repetidos).</div>
<?php endif; ?>

<!-- Crear usuario -->
<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Registrar nuevo usuario</h4>
    <form action="app/controladores/UsuarioControlador.php" method="POST" class="row g-3 align-items-end">
      <input type="hidden" name="accion" value="crear">
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Nombre completo</label>
        <input name="nombre" required class="form-control" placeholder="Ej. Laura Gómez">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Documento</label>
        <input name="num_documento" type="number" required class="form-control" placeholder="10203040">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Correo</label>
        <input name="correo" type="email" required class="form-control" placeholder="laura@fluxario.com">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Contraseña</label>
        <input name="contrasena" type="password" required class="form-control" placeholder="••••••">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Rol</label>
        <select name="rol" class="form-select">
          <option value="Empleado">Empleado</option>
          <option value="Administrador">Administrador</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Teléfono</label>
        <input name="telefono" class="form-control" placeholder="3001234567">
      </div>
      <div class="col-md-7">
        <label class="form-label small fw-semibold">Dirección</label>
        <input name="direccion" class="form-control" placeholder="Bogotá">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </div>
</div>

<!-- Listado y edición -->
<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Usuarios registrados</h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Nombre</th>
            <th>Documento</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Estado</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usuarios as $u): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($u['nombre']) ?></td>
              <td><?= htmlspecialchars((string) ($u['num_documento'] ?? '—')) ?></td> <!-- '—' si no tiene documento (registrado con Google) -->
              <td><?= htmlspecialchars($u['correo']) ?></td>
              <td>
                <span class="badge <?= $u['rol'] === 'Administrador' ? 'text-bg-primary' : 'text-bg-secondary' ?>">
                  <?= htmlspecialchars($u['rol']) ?>
                </span>
              </td>
              <td>
                <?= $u['estado'] ? '<span class="badge text-bg-success">Activo</span>' : '<span class="badge text-bg-danger">Inactivo</span>' ?>
              </td>
              <td class="text-end">
                <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editUsr<?= $u['id_usuario'] ?>">Editar</button>
                <?php if ((int) $u['id_usuario'] !== (int) $_SESSION['id_usuario']): ?>
                  <form action="app/controladores/UsuarioControlador.php" method="POST" class="d-inline" onsubmit="return confirm('¿Inactivar este usuario?');">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Inactivar</button>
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

<!-- Modales de edición de usuarios (fuera de la tabla) -->
<?php foreach ($usuarios as $u): ?>
  <div class="modal fade" id="editUsr<?= $u['id_usuario'] ?>" tabindex="-1">
    <div class="modal-dialog">
      <form action="app/controladores/UsuarioControlador.php" method="POST" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Editar usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body d-grid gap-2">
          <input type="hidden" name="accion" value="editar">
          <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
          <div>
            <label class="form-label small">Nombre</label>
            <input name="nombre" value="<?= htmlspecialchars($u['nombre']) ?>" required class="form-control">
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small">Documento</label>
              <input name="num_documento" type="number" value="<?= htmlspecialchars((string) ($u['num_documento'] ?? '')) ?>" required class="form-control">
            </div>
            <div class="col-6">
              <label class="form-label small">Teléfono</label>
              <input name="telefono" value="<?= htmlspecialchars($u['telefono'] ?? '') ?>" class="form-control">
            </div>
          </div>
          <div>
            <label class="form-label small">Correo</label>
            <input name="correo" type="email" value="<?= htmlspecialchars($u['correo']) ?>" required class="form-control">
          </div>
          <div>
            <label class="form-label small">Dirección</label>
            <input name="direccion" value="<?= htmlspecialchars($u['direccion'] ?? '') ?>" class="form-control">
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small">Rol</label>
              <select name="rol" class="form-select">
                <option value="Empleado" <?= $u['rol'] === 'Empleado' ? 'selected' : '' ?>>Empleado</option>
                <option value="Administrador" <?= $u['rol'] === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small">Estado</label>
              <select name="estado" class="form-select">
                <option value="1" <?= $u['estado'] ? 'selected' : '' ?>>Activo</option>
                <option value="0" <?= !$u['estado'] ? 'selected' : '' ?>>Inactivo</option>
              </select>
            </div>
          </div>
          <div>
            <label class="form-label small">Nueva contraseña (dejar vacío para no cambiar)</label>
            <input name="contrasena" type="password" class="form-control" placeholder="••••••••">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
