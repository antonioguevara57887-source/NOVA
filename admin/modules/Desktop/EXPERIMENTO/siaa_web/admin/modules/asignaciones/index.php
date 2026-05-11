<?php
$pageTitle = 'Asignar Maestro ↔ Grupo';
$base = '../../';
require_once $base . 'assets/template/header.php';
if ($role !== 'admin') { header('Location: ' . $base . 'index.php'); exit; }
require_once $base . 'class/Conexion.php';
$db = new Conexion();

$maestros = $db->query("SELECT m.id, m.nombre FROM maestros m ORDER BY m.nombre")->fetchAll(PDO::FETCH_ASSOC);
$grupos   = $db->query("SELECT id, nombre, semestre FROM grupos ORDER BY semestre, nombre")->fetchAll(PDO::FETCH_ASSOC);
$asignaciones = $db->query("
    SELECT m.nombre AS maestro, g.nombre AS grupo, g.semestre, mg.maestro_id, mg.grupo_id
    FROM maestros_grupos mg
    JOIN maestros m ON m.id = mg.maestro_id
    JOIN grupos g ON g.id = mg.grupo_id
    ORDER BY m.nombre, g.semestre
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header bg-primary text-white"><h5>Nueva Asignación</h5></div>
      <div class="card-body">
        <form id="formAsignacion">
          <div class="form-group">
            <label>Maestro</label>
            <select class="form-control" name="maestro_id" required>
              <option value="">-- Selecciona --</option>
              <?php foreach ($maestros as $m): ?>
              <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Grupo</label>
            <select class="form-control" name="grupo_id" required>
              <option value="">-- Selecciona --</option>
              <?php foreach ($grupos as $g): ?>
              <option value="<?= $g['id'] ?>"><?= $g['semestre'] ?>° - <?= htmlspecialchars($g['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-success btn-block"><i class="fas fa-link"></i> Asignar</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><h5>Asignaciones actuales</h5></div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-dark">
            <tr><th>Maestro</th><th>Grupo</th><th>Semestre</th><th>Acción</th></tr>
          </thead>
          <tbody id="tablaAsignaciones">
            <?php foreach ($asignaciones as $a): ?>
            <tr>
              <td><?= htmlspecialchars($a['maestro']) ?></td>
              <td><?= htmlspecialchars($a['grupo']) ?></td>
              <td><?= $a['semestre'] ?>°</td>
              <td>
                <button class="btn btn-danger btn-xs" onclick="quitarAsignacion(<?= $a['maestro_id'] ?>, <?= $a['grupo_id'] ?>)">
                  <i class="fas fa-unlink"></i> Quitar
                </button>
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
document.getElementById('formAsignacion').addEventListener('submit', function(e) {
  e.preventDefault();
  fetch('save.php', { method: 'POST', body: new FormData(this) })
    .then(r => r.json())
    .then(res => {
      if (res.ok) Swal.fire('¡Asignado!', res.msg, 'success').then(() => location.reload());
      else Swal.fire('Error', res.msg, 'error');
    });
});

function quitarAsignacion(maestro_id, grupo_id) {
  Swal.fire({ title: '¿Quitar asignación?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí' })
    .then(r => {
      if (r.isConfirmed) {
        const fd = new FormData();
        fd.append('action', 'delete');
        fd.append('maestro_id', maestro_id);
        fd.append('grupo_id', grupo_id);
        fetch('save.php', { method: 'POST', body: fd })
          .then(r => r.json()).then(res => {
            if (res.ok) Swal.fire('Quitado', res.msg, 'success').then(() => location.reload());
            else Swal.fire('Error', res.msg, 'error');
          });
      }
    });
}
</script>
<?php require_once $base . 'assets/template/footer.php'; ?>
