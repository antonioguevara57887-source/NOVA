<?php
$pageTitle = 'Detalle de Sesión';
$base = '../../';
require_once $base . 'assets/template/header.php';
require_once $base . 'class/Conexion.php';
$db = new Conexion();

$sesion_id = intval($_GET['id'] ?? 0);

$info = $db->prepare("
    SELECT s.id, s.inicio, s.fin, s.estado, m.nombre AS maestro, g.nombre AS grupo, g.semestre
    FROM sesiones_asistencia s
    JOIN maestros m ON m.id = s.maestro_id
    JOIN grupos g ON g.id = s.grupo_id
    WHERE s.id = ?
");
$info->execute([$sesion_id]);
$sesion = $info->fetch(PDO::FETCH_ASSOC);

if (!$sesion) { echo '<p class="alert alert-danger">Sesión no encontrada.</p>'; require_once $base . 'assets/template/footer.php'; exit; }

// Seguridad: maestro solo ve sus sesiones
if ($role === 'maestro') {
    $check = $db->prepare("SELECT maestro_id FROM sesiones_asistencia WHERE id=?");
    $check->execute([$sesion_id]);
    $row = $check->fetch();
    if ($row['maestro_id'] != $_SESSION['maestro_id']) {
        header('Location: mi_historial.php'); exit;
    }
}

$stmt = $db->prepare("
    SELECT a.id AS asistencia_id, al.numero_control, al.nombre AS alumno, a.estado, a.hora_registro
    FROM asistencias a
    JOIN alumnos al ON al.id = a.alumno_id
    WHERE a.sesion_id = ?
    ORDER BY al.nombre
");
$stmt->execute([$sesion_id]);
$detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$presente    = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'presente'));
$ausente     = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'ausente'));
$justificado = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'justificado'));
$total       = count($detalles);
?>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h4>Sesión #<?= $sesion_id ?> — <?= htmlspecialchars($sesion['grupo']) ?> (<?= $sesion['semestre'] ?>°)</h4>
        <a href="javascript:history.back()" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-3"><strong>Maestro:</strong> <?= htmlspecialchars($sesion['maestro']) ?></div>
          <div class="col-md-3"><strong>Inicio:</strong> <?= $sesion['inicio'] ?></div>
          <div class="col-md-3"><strong>Fin:</strong> <?= $sesion['fin'] ?? 'En curso' ?></div>
          <div class="col-md-3"><strong>Estado:</strong>
            <span class="badge badge-<?= $sesion['estado'] === 'finalizada' ? 'success' : 'warning' ?>">
              <?= $sesion['estado'] ?>
            </span>
          </div>
        </div>

        <!-- Resumen -->
        <div class="row mb-3">
          <div class="col-md-3"><div class="info-box bg-success"><span class="info-box-icon"><i class="fas fa-check"></i></span><div class="info-box-content"><span class="info-box-text">Presentes</span><span class="info-box-number"><?= $presente ?></span></div></div></div>
          <div class="col-md-3"><div class="info-box bg-danger"><span class="info-box-icon"><i class="fas fa-times"></i></span><div class="info-box-content"><span class="info-box-text">Ausentes</span><span class="info-box-number"><?= $ausente ?></span></div></div></div>
          <div class="col-md-3"><div class="info-box bg-warning"><span class="info-box-icon"><i class="fas fa-exclamation"></i></span><div class="info-box-content"><span class="info-box-text">Justificados</span><span class="info-box-number"><?= $justificado ?></span></div></div></div>
          <div class="col-md-3"><div class="info-box bg-info"><span class="info-box-icon"><i class="fas fa-users"></i></span><div class="info-box-content"><span class="info-box-text">Total</span><span class="info-box-number"><?= $total ?></span></div></div></div>
        </div>

        <table class="table table-bordered table-hover">
          <thead class="thead-dark">
            <tr><th>No. Control</th><th>Alumno</th><th>Estado</th><th>Hora registro</th><th>Acción</th></tr>
          </thead>
          <tbody>
            <?php foreach ($detalles as $d): ?>
            <tr>
              <td><?= htmlspecialchars($d['numero_control']) ?></td>
              <td><?= htmlspecialchars($d['alumno']) ?></td>
              <td>
                <span class="badge badge-<?= $d['estado'] === 'Presente' ? 'success' : ($d['estado'] === 'justificado' ? 'warning' : 'danger') ?>">
                  <?= $d['estado'] ?>
                </span>
              </td>
              <td><?= $d['hora_registro'] ?? '—' ?></td>
              <td>
                <?php if (strtolower($d['estado']) === 'ausente'): ?>
                <button class="btn btn-warning btn-xs" onclick="justificar(<?= $d['asistencia_id'] ?>)">
                  <i class="fas fa-check-circle"></i> Justificar
                </button>
                <?php else: ?>—<?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
function justificar(asistencia_id) {
  Swal.fire({ title: '¿Justificar falta?', icon: 'question', showCancelButton: true, confirmButtonText: 'Sí' })
    .then(r => {
      if (r.isConfirmed) {
        const fd = new FormData(); fd.append('asistencia_id', asistencia_id);
        fetch('justificar.php', { method: 'POST', body: fd })
          .then(r => r.json()).then(res => {
            if (res.ok) Swal.fire('¡Justificado!', '', 'success').then(() => location.reload());
            else Swal.fire('Error', res.msg, 'error');
          });
      }
    });
}
</script>

<?php require_once $base . 'assets/template/footer.php'; ?>
