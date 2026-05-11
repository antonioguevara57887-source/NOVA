<?php
$pageTitle = 'Maestros';
$base = '../../';
require_once $base . 'assets/template/header.php';
if ($role !== 'admin') { header('Location: ' . $base . 'index.php'); exit; }
require_once $base . 'class/Conexion.php';
$db = new Conexion();
$maestros = $db->query("SELECT m.id, m.nombre, u.username FROM maestros m JOIN usuarios u ON u.id = m.usuario_id ORDER BY m.nombre")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">Listado de Maestros</h3>
    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalMaestro" onclick="limpiarModal()">
      <i class="fas fa-plus"></i> Agregar
    </button>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-hover">
      <thead class="thead-dark">
        <tr><th>ID</th><th>Nombre</th><th>Usuario</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($maestros as $m): ?>
        <tr>
          <td><?= $m['id'] ?></td>
          <td><?= htmlspecialchars($m['nombre']) ?></td>
          <td><?= htmlspecialchars($m['username']) ?></td>
          <td>
            <button class="btn btn-info btn-xs" onclick='editarMaestro(<?= json_encode($m) ?>)'>
              <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-danger btn-xs" onclick="eliminarMaestro(<?= $m['id'] ?>)">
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
<div class="modal fade" id="modalMaestro" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitulo">Maestro</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="formMaestro">
        <div class="modal-body">
          <input type="hidden" id="maestro_id" name="id">
          <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" class="form-control" id="maestro_nombre" name="nombre" required>
          </div>
          <div class="form-group">
            <label>Usuario (login)</label>
            <input type="text" class="form-control" id="maestro_username" name="username" required>
          </div>
          <div class="form-group">
            <label>Contraseña <small class="text-muted">(dejar vacío para no cambiar)</small></label>
            <input type="password" class="form-control" id="maestro_password" name="password">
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
  ['maestro_id','maestro_nombre','maestro_username','maestro_password'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('modalTitulo').innerText = 'Agregar Maestro';
}
function editarMaestro(m) {
  document.getElementById('maestro_id').value = m.id;
  document.getElementById('maestro_nombre').value = m.nombre;
  document.getElementById('maestro_username').value = m.username;
  document.getElementById('maestro_password').value = '';
  document.getElementById('modalTitulo').innerText = 'Editar Maestro';
  $('#modalMaestro').modal('show');
}
document.getElementById('formMaestro').addEventListener('submit', function(e) {
  e.preventDefault();
  fetch('save.php', { method: 'POST', body: new FormData(this) })
    .then(r => r.json())
    .then(res => {
      if (res.ok) Swal.fire('¡Éxito!', res.msg, 'success').then(() => location.reload());
      else Swal.fire('Error', res.msg, 'error');
    });
});
function eliminarMaestro(id) {
  Swal.fire({ title: '¿Eliminar maestro?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí' })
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
