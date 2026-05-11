<?php
$pageTitle = 'Grupos';
$base = '../../';
require_once $base . 'assets/template/header.php';
if ($role !== 'admin') { header('Location: ' . $base . 'index.php'); exit; }
require_once $base . 'class/Conexion.php';
$db = new Conexion();
$grupos = $db->query("SELECT g.id, g.nombre, g.semestre, COUNT(a.id) AS total_alumnos FROM grupos g LEFT JOIN alumnos a ON a.grupo_id = g.id GROUP BY g.id ORDER BY g.semestre, g.nombre")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">Listado de Grupos</h3>
    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalGrupo" onclick="limpiarModal()">
      <i class="fas fa-plus"></i> Agregar
    </button>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-hover">
      <thead class="thead-dark">
        <tr><th>ID</th><th>Semestre</th><th>Grupo</th><th>Alumnos</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($grupos as $g): ?>
        <tr>
          <td><?= $g['id'] ?></td>
          <td><?= $g['semestre'] ?>°</td>
          <td><?= htmlspecialchars($g['nombre']) ?></td>
          <td><?= $g['total_alumnos'] ?></td>
          <td>
            <button class="btn btn-info btn-xs" onclick="editarGrupo(<?= $g['id'] ?>, '<?= htmlspecialchars($g['nombre'], ENT_QUOTES) ?>', <?= $g['semestre'] ?>)">
              <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-danger btn-xs" onclick="eliminarGrupo(<?= $g['id'] ?>)">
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
<div class="modal fade" id="modalGrupo" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitulo">Grupo</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="formGrupo">
        <div class="modal-body">
          <input type="hidden" id="grupo_id" name="id">
          <div class="form-group">
            <label>Nombre del grupo</label>
            <input type="text" class="form-control" id="grupo_nombre" name="nombre" required>
          </div>
          <div class="form-group">
            <label>Semestre</label>
            <input type="number" class="form-control" id="grupo_semestre" name="semestre" min="1" max="6" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function limpiarModal() {
  document.getElementById('grupo_id').value = '';
  document.getElementById('grupo_nombre').value = '';
  document.getElementById('grupo_semestre').value = '';
  document.getElementById('modalTitulo').innerText = 'Agregar Grupo';
}

function editarGrupo(id, nombre, semestre) {
  document.getElementById('grupo_id').value = id;
  document.getElementById('grupo_nombre').value = nombre;
  document.getElementById('grupo_semestre').value = semestre;
  document.getElementById('modalTitulo').innerText = 'Editar Grupo';
  $('#modalGrupo').modal('show');
}

document.getElementById('formGrupo').addEventListener('submit', function(e) {
  e.preventDefault();
  const data = new FormData(this);
  fetch('save.php', { method: 'POST', body: data })
    .then(r => r.json())
    .then(res => {
      if (res.ok) {
        Swal.fire('¡Éxito!', res.msg, 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', res.msg, 'error');
      }
    });
});

function eliminarGrupo(id) {
  Swal.fire({ title: '¿Eliminar grupo?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí, eliminar' })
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
