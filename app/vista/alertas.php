<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../modelos/MovimientoModelo.php';

verificarSesion();

$movModelo = new MovimientoModelo($pdo);
$alertas   = $movModelo->listarAlertas();

$tituloPagina = 'Alertas';
$paginaActiva = 'alertas';
require_once __DIR__ . '/includes/layout_top.php';
?>

<h2 class="h3 fw-bold mb-2">Alertas automáticas de inventario</h2>
<p class="text-body-secondary mb-4">Generadas por los disparadores de MySQL cuando el stock baja del mínimo o supera el máximo permitido.</p>

<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="h5 fw-bold mb-3">Alertas activas <span class="badge text-bg-danger ms-1"><?= count($alertas) ?></span></h4>
    <?php if (empty($alertas)): ?>
      <p class="text-body-secondary small mb-0">Sin alertas activas por ahora.</p>
    <?php else: ?>
      <div class="d-grid gap-3">
        <?php foreach ($alertas as $a): ?>
          <div class="p-3 rounded border d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
              <span class="badge <?= $a['tipo'] === 'Stock bajo' ? 'text-bg-warning' : 'text-bg-primary' ?> me-2">
                <?= htmlspecialchars($a['tipo']) ?>
              </span>
              <strong><?= htmlspecialchars($a['producto']) ?></strong> (<code><?= htmlspecialchars($a['codigo_sku']) ?></code>)
              <div class="small text-body-secondary mt-1">
                Stock actual: <b><?= (int) $a['stock'] ?></b> uds. | Mínimo: <?= (int) $a['stock_minimo'] ?> | Fecha: <?= htmlspecialchars($a['fecha_creacion']) ?>
              </div>
            </div>
            <form action="app/controladores/AlertaControlador.php" method="POST">
              <input type="hidden" name="accion" value="cerrar">
              <input type="hidden" name="id_advertencia" value="<?= $a['id_advertencia'] ?>">
              <button type="submit" class="btn btn-outline-secondary btn-sm">Marcar revisada</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
