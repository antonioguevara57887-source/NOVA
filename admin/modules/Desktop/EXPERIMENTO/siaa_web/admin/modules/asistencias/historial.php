<?php
$pageTitle = 'Historial de Asistencias';
$base = '../../';
require_once $base . 'assets/template/header.php';
if ($role !== 'admin') { header('Location: ' . $base . 'index.php'); exit; }
require_once $base . 'class/Conexion.php';
$db = new Conexion();

$sesiones = $db->query("
    SELECT s.id AS sesion_id, g.semestre, g.nombre AS grupo, m.nombre AS maestro,
           s.inicio, s.fin, s.estado
    FROM sesiones_asistencia s
    JOIN grupos g ON g.id = s.grupo_id
    JOIN maestros m ON m.id = s.maestro_id
    ORDER BY g.semestre, g.nombre, s.inicio DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
  <div class="card-header"><h3 class="card-title">Historial General de Sesiones</h3></div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="thead-dark">
        <tr><th>Semestre</th><th>Grupo</th><th>Maestro</th><th>Inicio</th><th>Estado</th><th>Ver</th></tr>
      </thead>
      <tbody>
        <?php foreach ($sesiones as $s): ?>
        <tr>
          <td><?= $s['semestre'] ?>°</td>
          <td><?= htmlspecialchars($s['grupo']) ?></td>
          <td><?= htmlspecialchars($s['maestro']) ?></td>
          <td><?= $s['inicio'] ?></td>
          <td>
            <span class="badge badge-<?= $s['estado'] === 'finalizada' ? 'success' : 'warning' ?>">
              <?= $s['estado'] ?>
            </span>
          </td>
          <td>
            <a href="detalle.php?id=<?= $s['sesion_id'] ?>" class="btn btn-info btn-xs">
              <i class="fas fa-eye"></i> Detalle
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once $base . 'assets/template/footer.php'; ?>
