<?php
$pageTitle = 'Pase de Lista';
$base = '../../';
require_once $base . 'assets/template/header.php';
if ($role !== 'maestro') { header('Location: ' . $base . 'index.php'); exit; }
require_once $base . 'class/Conexion.php';
$db = new Conexion();

$maestro_id = $_SESSION['maestro_id'];

$grupos = $db->prepare("
    SELECT g.id, g.nombre, g.semestre
    FROM grupos g
    JOIN maestros_grupos mg ON mg.grupo_id = g.id
    WHERE mg.maestro_id = ?
    ORDER BY g.semestre, g.nombre
");
$grupos->execute([$maestro_id]);
$grupos = $grupos->fetchAll(PDO::FETCH_ASSOC);

// Sesión activa de este maestro
$sesionActiva = $db->prepare("SELECT id, grupo_id FROM sesiones_asistencia WHERE maestro_id=? AND estado='abierta' ORDER BY inicio DESC LIMIT 1");
$sesionActiva->execute([$maestro_id]);
$sesionActiva = $sesionActiva->fetch(PDO::FETCH_ASSOC);
?>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <h3 class="card-title"><i class="fas fa-clipboard-list"></i> Pase de Lista</h3>
      </div>
      <div class="card-body">

        <!-- Selector de grupo -->
        <div class="row mb-3">
          <div class="col-md-4">
            <label><strong>Grupo:</strong></label>
            <select class="form-control" id="sel_grupo">
              <option value="">-- Selecciona grupo --</option>
              <?php foreach ($grupos as $g): ?>
              <option value="<?= $g['id'] ?>" <?= ($sesionActiva && $sesionActiva['grupo_id'] == $g['id']) ? 'selected' : '' ?>>
                <?= $g['semestre'] ?>° - <?= htmlspecialchars($g['nombre']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-8 d-flex align-items-end gap-2">
            <?php if ($sesionActiva): ?>
              <div class="alert alert-warning mb-0 mr-2">
                <i class="fas fa-exclamation-triangle"></i> Hay un pase activo (Sesión #<?= $sesionActiva['id'] ?>)
              </div>
              <button class="btn btn-danger" id="btnFinalizar" onclick="finalizarPase(<?= $sesionActiva['id'] ?>)">
                <i class="fas fa-stop-circle"></i> Finalizar Pase
              </button>
            <?php else: ?>
              <button class="btn btn-success" id="btnIniciar" onclick="iniciarPase()">
                <i class="fas fa-play-circle"></i> Iniciar Pase
              </button>
            <?php endif; ?>
          </div>
        </div>

        <!-- Campo escanear -->
        <div class="row mb-3" id="zonaEscaneo" style="<?= $sesionActiva ? '' : 'display:none' ?>">
          <div class="col-md-5">
            <div class="input-group">
              <input type="text" class="form-control form-control-lg" id="inputCodigo"
                     placeholder="Escanear / escribir No. Control + Enter"
                     autofocus>
              <div class="input-group-append">
                <button class="btn btn-primary" onclick="marcarAsistencia()"><i class="fas fa-check"></i></button>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabla alumnos -->
        <table class="table table-bordered table-hover" id="tablaAlumnos">
          <thead class="thead-dark">
            <tr><th>No. Control</th><th>Alumno</th><th>Estado</th><th>Hora</th></tr>
          </thead>
          <tbody id="tbodyAlumnos">
            <tr><td colspan="4" class="text-center text-muted">Selecciona un grupo para comenzar</td></tr>
          </tbody>
        </table>

      </div>
    </div>
  </div>
</div>

<script>
let sesionId = <?= $sesionActiva ? $sesionActiva['id'] : 'null' ?>;

// Cargar alumnos al cambiar grupo o si ya hay sesión activa
document.getElementById('sel_grupo').addEventListener('change', function() {
  if (!sesionId) cargarAlumnosGrupo(this.value);
});

<?php if ($sesionActiva): ?>
actualizarTabla();
<?php endif; ?>

function cargarAlumnosGrupo(grupo_id) {
  if (!grupo_id) return;
  fetch('pase_api.php?action=alumnos&grupo_id=' + grupo_id)
    .then(r => r.json())
    .then(data => renderTabla(data, false));
}

function iniciarPase() {
  const grupo_id = document.getElementById('sel_grupo').value;
  if (!grupo_id) { Swal.fire('Aviso', 'Selecciona un grupo primero', 'warning'); return; }
  const fd = new FormData(); fd.append('action', 'iniciar'); fd.append('grupo_id', grupo_id);
  fetch('pase_api.php', { method: 'POST', body: fd })
    .then(r => r.json()).then(res => {
      if (res.ok) { sesionId = res.sesion_id; location.reload(); }
      else Swal.fire('Error', res.msg, 'error');
    });
}

function finalizarPase(id) {
  Swal.fire({ title: '¿Finalizar pase?', icon: 'question', showCancelButton: true, confirmButtonText: 'Sí, finalizar' })
    .then(r => {
      if (r.isConfirmed) {
        const fd = new FormData(); fd.append('action', 'finalizar'); fd.append('sesion_id', id);
        fetch('pase_api.php', { method: 'POST', body: fd })
          .then(r => r.json()).then(res => {
            if (res.ok) { Swal.fire('Pase finalizado', '', 'success').then(() => location.reload()); }
            else Swal.fire('Error', res.msg, 'error');
          });
      }
    });
}

function marcarAsistencia() {
  if (!sesionId) { Swal.fire('Aviso', 'Inicia un pase primero', 'warning'); return; }
  const codigo = document.getElementById('inputCodigo').value.trim();
  if (!codigo) return;
  const fd = new FormData(); fd.append('action', 'marcar'); fd.append('sesion_id', sesionId); fd.append('numero_control', codigo);
  fetch('pase_api.php', { method: 'POST', body: fd })
    .then(r => r.json()).then(res => {
      document.getElementById('inputCodigo').value = '';
      document.getElementById('inputCodigo').focus();
      if (!res.ok) Swal.fire('No encontrado', res.msg, 'warning');
      else actualizarTabla();
    });
}

document.getElementById('inputCodigo').addEventListener('keydown', function(e) {
  if (e.key === 'Enter') marcarAsistencia();
});

function actualizarTabla() {
  if (!sesionId) return;
  fetch('pase_api.php?action=estado&sesion_id=' + sesionId)
    .then(r => r.json()).then(data => renderTabla(data, true));
}

function renderTabla(data, conEstado) {
  const tbody = document.getElementById('tbodyAlumnos');
  tbody.innerHTML = '';
  if (!data.length) { tbody.innerHTML = '<tr><td colspan="4" class="text-center">Sin alumnos</td></tr>'; return; }
  data.forEach(a => {
    const estado = a.estado || 'Pendiente';
    const color  = estado === 'Presente' ? 'success' : (estado === 'justificado' ? 'warning' : 'danger');
    tbody.innerHTML += `<tr>
      <td>${a.numero_control}</td>
      <td>${a.nombre}</td>
      <td><span class="badge badge-${color}">${estado}</span></td>
      <td>${a.hora_registro || '—'}</td>
    </tr>`;
  });
}

// Refrescar tabla cada 10 segundos si hay sesión activa
<?php if ($sesionActiva): ?>
setInterval(actualizarTabla, 10000);
<?php endif; ?>
</script>

<?php require_once $base . 'assets/template/footer.php'; ?>
