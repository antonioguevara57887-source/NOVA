<?php
$pageTitle = 'Mi Historial';
$base = '../../';
require_once $base . 'assets/template/header.php';
if ($role !== 'maestro') { header('Location: ' . $base . 'index.php'); exit; }
require_once $base . 'class/Conexion.php';
$db = new Conexion();

$maestro_id = $_SESSION['maestro_id'];
$grupos = $db->prepare("
    SELECT g.id, g.nombre, g.semestre FROM grupos g
    JOIN maestros_grupos mg ON mg.grupo_id = g.id
    WHERE mg.maestro_id = ? ORDER BY g.semestre, g.nombre
");
$grupos->execute([$maestro_id]);
$grupos = $grupos->fetchAll(PDO::FETCH_ASSOC);

$grupo_sel = intval($_GET['grupo_id'] ?? 0);
$sesiones  = [];
if ($grupo_sel) {
    $stmt = $db->prepare("
        SELECT id, inicio, fin, estado FROM sesiones_asistencia
        WHERE maestro_id=? AND grupo_id=? ORDER BY inicio DESC
    ");
    $stmt->execute([$maestro_id, $grupo_sel]);
    $sesiones = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="card">
  <div class="card-header bg-primary text-white"><h4>Mi Historial de Asistencias</h4></div>
  <div class="card-body">
    <form method="GET" class="form-inline mb-3">
      <label class="mr-2"><strong>Grupo:</strong></label>
      <select name="grupo_id" class="form-control mr-2" onchange="this.form.submit()">
        <option value="">-- Selecciona --</option>
        <?php foreach ($grupos as $g): ?>
        <option value="<?= $g['id'] ?>" <?= $grupo_sel == $g['id'] ? 'selected' : '' ?>>
          <?= $g['semestre'] ?>° - <?= htmlspecialchars($g['nombre']) ?>
        </option>
        <?php endforeach; ?>
      </select>
    </form>

    <?php if ($grupo_sel): ?>
    <table class="table table-bordered table-hover">
      <thead class="thead-dark">
        <tr><th>ID Sesión</th><th>Inicio</th><th>Fin</th><th>Estado</th><th>Ver</th></tr>
      </thead>
      <tbody>
        <?php if ($sesiones): foreach ($sesiones as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td>
          <td><?= $s['inicio'] ?></td>
          <td><?= $s['fin'] ?? '—' ?></td>
          <td><span class="badge badge-<?= $s['estado'] === 'finalizada' ? 'success' : 'warning' ?>"><?= $s['estado'] ?></span></td>
          <td><a href="detalle.php?id=<?= $s['id'] ?>" class="btn btn-info btn-xs"><i class="fas fa-eye"></i> Ver</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5" class="text-center text-muted">Sin sesiones para este grupo</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?php require_once $base . 'assets/template/footer.php'; ?>
