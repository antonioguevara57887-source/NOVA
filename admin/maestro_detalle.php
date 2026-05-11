<?php
session_start();
if (!isset($_SESSION['maestro_id'])) {
    header('Location: maestro.php');
    exit;
}

require_once 'class/Conexion.php';

$sesion_id  = (int)($_GET['sesion'] ?? 0);
$maestro_id = $_SESSION['maestro_id'];

if (!$sesion_id) { header('Location: maestro.php'); exit; }

$con = new Conexion();

// Verificar que la sesión pertenece al maestro
$q = $con->prepare("SELECT s.id, s.inicio, s.fin, s.estado, g.nombre AS grupo, g.semestre
                    FROM sesiones_asistencia s JOIN grupos g ON g.id=s.grupo_id
                    WHERE s.id=:sid AND s.maestro_id=:mid");
$q->execute([':sid'=>$sesion_id, ':mid'=>$maestro_id]);
$info = $q->fetch(PDO::FETCH_ASSOC);
if (!$info) { header('Location: maestro.php'); exit; }

// Justificar
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['asistencia_id'])) {
    $aid = (int)$_POST['asistencia_id'];
    $con->prepare("UPDATE asistencias SET estado='justificado' WHERE id=:id AND estado='ausente'")->execute([':id'=>$aid]);
    header("Location: maestro_detalle.php?sesion=$sesion_id");
    exit;
}

// Detalle
$q2 = $con->prepare("
    SELECT a.id AS asistencia_id, al.numero_control, al.nombre AS alumno, a.estado, a.hora_registro
    FROM asistencias a JOIN alumnos al ON al.id=a.alumno_id
    WHERE a.sesion_id=:sid ORDER BY al.nombre
");
$q2->execute([':sid'=>$sesion_id]);
$detalles = $q2->fetchAll(PDO::FETCH_ASSOC);
$con = null;

$presentes    = count(array_filter($detalles, fn($d)=>strtolower($d['estado'])==='presente'));
$ausentes     = count(array_filter($detalles, fn($d)=>strtolower($d['estado'])==='ausente'));
$justificados = count(array_filter($detalles, fn($d)=>strtolower($d['estado'])==='justificado'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Detalle Sesión – SIAA</title>
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="assets/css/adminlte.css">
</head>
<body class="hold-transition" style="background:#f4f6f9; padding:20px">

  <a href="maestro.php" class="btn btn-warning mb-3">← Regresar</a>

  <h3 class="text-center">
    Detalle de Sesión — Grupo <?php echo htmlspecialchars($info['grupo']); ?>
    (<?php echo $info['semestre']; ?>° Semestre)
  </h3>

  <!-- Info sesión -->
  <div class="card mb-3">
    <div class="card-body">
      <div class="row">
        <div class="col-md-3"><strong>Inicio:</strong> <?php echo $info['inicio'] ?? '—'; ?></div>
        <div class="col-md-3"><strong>Fin:</strong> <?php echo $info['fin'] ?? '—'; ?></div>
        <div class="col-md-3">
          <strong>Estado:</strong>
          <?php echo $info['estado']==='finalizada'
            ? '<span class="badge badge-success">Finalizada</span>'
            : '<span class="badge badge-warning">Abierta</span>'; ?>
        </div>
      </div>
      <hr>
      <div class="row text-center">
        <div class="col-md-4"><span class="badge badge-success" style="font-size:14px">Presentes: <?php echo $presentes; ?></span></div>
        <div class="col-md-4"><span class="badge badge-danger"  style="font-size:14px">Ausentes: <?php echo $ausentes; ?></span></div>
        <div class="col-md-4"><span class="badge badge-warning" style="font-size:14px">Justificados: <?php echo $justificados; ?></span></div>
      </div>
    </div>
  </div>

  <!-- Tabla -->
  <table class="table table-bordered">
    <thead class="thead-dark">
      <tr>
        <th>No. Control</th>
        <th>Alumno</th>
        <th>Estado</th>
        <th>Hora Registro</th>
        <th>Justificar</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($detalles as $d): ?>
        <tr>
          <td><?php echo htmlspecialchars($d['numero_control']); ?></td>
          <td><?php echo htmlspecialchars($d['alumno']); ?></td>
          <td>
            <?php
              $e = strtolower($d['estado']);
              if ($e==='presente')         echo '<span class="badge badge-success">Presente</span>';
              elseif ($e==='ausente')      echo '<span class="badge badge-danger">Ausente</span>';
              else                         echo '<span class="badge badge-warning">Justificado</span>';
            ?>
          </td>
          <td><?php echo $d['hora_registro'] ?? '—'; ?></td>
          <td class="text-center">
            <?php if (strtolower($d['estado'])==='ausente'): ?>
              <form method="POST" onsubmit="return swalConfirmForm(event, 'Justificar falta', 'Se marcara como justificada la falta de <?php echo htmlspecialchars($d['alumno']); ?>')">
                <input type="hidden" name="asistencia_id" value="<?php echo $d['asistencia_id']; ?>">
                <button type="submit" class="btn btn-warning btn-sm">Justificar</button>
              </form>
            <?php else: ?>
              <span class="text-muted">—</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

<script src="assets/plugins/sweetAlert2/sweetalert2.all.min.js"></script>
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
function swalConfirmForm(event, titulo, texto) {
    event.preventDefault();
    var form = event.currentTarget;
    Swal.fire({
        type: 'warning',
        title: titulo || '¿Estas seguro?',
        text: texto || '',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Si, justificar',
        cancelButtonText: 'Cancelar'
    }).then(function(result) {
        if (result.isConfirmed || result.value) {
            form.submit();
        }
    });
    return false;
}
</script>
</body>
</html>
