<?php
$pageTitle = 'Alumnos';
$base = '../../';
require_once $base . 'assets/template/header.php';
if ($role !== 'admin') { header('Location: ' . $base . 'index.php'); exit; }
require_once $base . 'class/Conexion.php';
$db = new Conexion();

$alumnos = $db->query("
    SELECT a.id, a.numero_control, a.nombre, g.nombre AS grupo, g.semestre, a.celular
    FROM alumnos a
    LEFT JOIN grupos g ON g.id = a.grupo_id
    ORDER BY g.semestre, g.nombre, a.nombre
")->fetchAll(PDO::FETCH_ASSOC);

$grupos = $db->query("SELECT id, nombre, semestre FROM grupos ORDER BY semestre, nombre")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">Listado de Alumnos</h3>
    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalAlumno" onclick="limpiarModal()">
      <i class="fas fa-plus"></i> Agregar
    </button>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="thead-dark">
        <tr><th>No. Control</th><th>Nombre</th><th>Grupo</th><th>Semestre</th><th>Celular</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($alumnos as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['numero_control']) ?></td>
          <td><?= htmlspecialchars($a['nombre']) ?></td>
          <td><?= htmlspecialchars($a['grupo'] ?? '-') ?></td>
          <td><?= $a['semestre'] ? $a['semestre'] . '°' : '-' ?></td>
          <td><?= htmlspecialchars($a['celular'] ?? '') ?></td>
          <td>
            <button class="btn btn-info btn-xs" onclick='editarAlumno(<?= json_encode($a) ?>)'>
              <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-danger btn-xs" onclick="eliminarAlumno(<?= $a['id'] ?>)">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalAlumno" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitulo">Alumno</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="formAlumno">
        <div class="modal-body">
          <input type="hidden" id="alumno_id" name="id">
          <div class="form-group">
            <label>Número de Control</label>
            <input type="text" class="form-control" id="alumno_control" name="numero_control" required>
          </div>
          <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" class="form-control" id="alumno_nombre" name="nombre" required>
          </div>
          <div class="form-group">
            <label>Grupo</label>
            <select class="form-control" id="alumno_grupo" name="grupo_id" required>
              <option value="">-- Selecciona --</option>
              <?php foreach ($grupos as $g): ?>
              <option value="<?= $g['id'] ?>"><?= $g['semestre'] ?>° - <?= htmlspecialchars($g['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Celular</label>
            <input type="text" class="form-control" id="alumno_celular" name="celular">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function limpiarModal() {
  document.getElementById('alumno_id').value = '';
  document.getElementById('alumno_control').value = '';
  document.getElementById('alumno_nombre').value = '';
  document.getElementById('alumno_grupo').value = '';
  document.getElementById('alumno_celular').value = '';
  document.getElementById('modalTitulo').innerText = 'Agregar Alumno';
}

function editarAlumno(a) {
  document.getElementById('alumno_id').value = a.id;
  document.getElementById('alumno_control').value = a.numero_control;
  document.getElementById('alumno_nombre').value = a.nombre;
  document.getElementById('alumno_celular').value = a.celular || '';
  document.getElementById('modalTitulo').innerText = 'Editar Alumno';
  $('#modalAlumno').modal('show');
}

document.getElementById('formAlumno').addEventListener('submit', function(e) {
  e.preventDefault();
  fetch('save.php', { method: 'POST', body: new FormData(this) })
    .then(r => r.json())
    .then(res => {
      if (res.ok) Swal.fire('¡Éxito!', res.msg, 'success').then(() => location.reload());
      else Swal.fire('Error', res.msg, 'error');
    });
});

function eliminarAlumno(id) {
  Swal.fire({ title: '¿Eliminar alumno?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí, eliminar' })
    .then(r => {
      if (r.isConfirmed) {
        const fd = new FormData(); fd.append('id', id); fd.append('action', 'delete');
        fetch('save.php', { method: 'POST', body: fd })
          .then(r => r.json()).then(res => {
            if (res.ok) Swal.fire('Eliminado', res.msg, 'success').then(() => location.reload());
            else Swal.fire('Error', res.msg, 'error');
          });
      }
    });
}
</script>

<?php require_once $base . 'assets/template/footer.php'; ?>
