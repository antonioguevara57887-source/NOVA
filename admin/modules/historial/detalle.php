<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Conexion.php');

$sesion_id = isset($_GET['sesion']) ? (int)$_GET['sesion'] : 0;
if (!$sesion_id) { header('Location: index.php'); exit; }

$conexion = new Conexion();
$q = $conexion->prepare("
    SELECT s.id AS sesion_id, s.inicio, s.fin, s.estado,
           m.nombre AS maestro, g.nombre AS grupo, g.semestre
    FROM sesiones_asistencia s
    JOIN maestros m ON s.maestro_id = m.id
    JOIN grupos g ON s.grupo_id = g.id
    WHERE s.id = :sid
");
$q->bindParam(':sid', $sesion_id);
$q->execute();
$info = $q->fetch(PDO::FETCH_ASSOC);
if (!$info) { header('Location: index.php'); exit; }

$q2 = $conexion->prepare("
    SELECT a.id AS asistencia_id, al.numero_control,
           al.nombre AS alumno, a.estado, a.hora_registro
    FROM asistencias a
    JOIN alumnos al ON al.id = a.alumno_id
    WHERE a.sesion_id = :sid ORDER BY al.nombre
");
$q2->bindParam(':sid', $sesion_id);
$q2->execute();
$detalles = $q2->fetchAll(PDO::FETCH_ASSOC);
$conexion = null;

if (isset($_POST['justificar'], $_POST['asistencia_id'])) {
    $aid = (int)$_POST['asistencia_id'];
    $con = new Conexion();
    $con->prepare("UPDATE asistencias SET estado='justificado' WHERE id=:id AND estado='ausente'")->execute([':id'=>$aid]);
    $con = null;
    header("Location: detalle.php?sesion=$sesion_id"); exit;
}

$presentes    = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'presente'));
$ausentes     = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'ausente'));
$justificados = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'justificado'));
$total        = max($presentes + $ausentes + $justificados, 1);
?>

<div class="content" id="content">
  <div class="container-fluid">
    <div class="row"><div class="col">

      <div class="mb-3">
        <a href="index.php" class="btn btn-warning">Regresar</a>
        <a href="exportar.php?sesion=<?php echo $sesion_id; ?>&tipo=excel" class="btn btn-success">
          <i class="fas fa-file-excel"></i> Exportar Excel
        </a>
        <a href="exportar.php?sesion=<?php echo $sesion_id; ?>&tipo=pdf" class="btn btn-danger">
          <i class="fas fa-file-pdf"></i> Exportar PDF
        </a>
      </div>

      <h3 class="text-center">
        Detalle — Grupo <?php echo htmlspecialchars($info['grupo']); ?> (<?php echo $info['semestre']; ?> Semestre)
      </h3>

      <div class="card mb-3">
        <div class="card-body">
          <div class="row">
            <div class="col-md-3"><strong>Maestro:</strong> <?php echo htmlspecialchars($info['maestro']); ?></div>
            <div class="col-md-3"><strong>Inicio:</strong> <?php echo $info['inicio'] ?? '—'; ?></div>
            <div class="col-md-3"><strong>Fin:</strong> <?php echo $info['fin'] ?? '—'; ?></div>
            <div class="col-md-3"><strong>Estado:</strong>
              <?php echo $info['estado']==='finalizada' ? '<span class="badge badge-success">Finalizada</span>' : '<span class="badge badge-warning">Abierta</span>'; ?>
            </div>
          </div>
          <hr>
          <div class="progress mb-2" style="height:24px">
            <div class="progress-bar bg-success" style="width:<?php echo round(($presentes/$total)*100); ?>%">Presentes: <?php echo $presentes; ?></div>
            <div class="progress-bar bg-danger"  style="width:<?php echo round(($ausentes/$total)*100); ?>%">Ausentes: <?php echo $ausentes; ?></div>
            <div class="progress-bar bg-warning text-dark" style="width:<?php echo round(($justificados/$total)*100); ?>%">Justificados: <?php echo $justificados; ?></div>
          </div>
        </div>
      </div>

      <table class="table table-bordered" id="table-data">
        <thead class="thead-dark">
          <tr><th>No. Control</th><th>Alumno</th><th>Estado</th><th>Hora Registro</th><th>Justificar</th></tr>
        </thead>
        <tbody>
          <?php foreach ($detalles as $d): ?>
            <tr>
              <td><?php echo htmlspecialchars($d['numero_control']); ?></td>
              <td><?php echo htmlspecialchars($d['alumno']); ?></td>
              <td>
                <?php
                  $e = strtolower($d['estado']);
                  if ($e==='presente')     echo '<span class="badge badge-success">Presente</span>';
                  elseif ($e==='ausente')  echo '<span class="badge badge-danger">Ausente</span>';
                  else                     echo '<span class="badge badge-warning">Justificado</span>';
                ?>
              </td>
              <td><?php echo $d['hora_registro'] ?? '—'; ?></td>
              <td class="text-center">
                <?php if ($e==='ausente'): ?>
                  <form method="POST" style="display:inline" onsubmit="return swalConfirmForm(event, 'Justificar falta', 'Se marcara como justificada')">
                    <input type="hidden" name="asistencia_id" value="<?php echo $d['asistencia_id']; ?>">
                    <input type="hidden" name="justificar" value="1">
                    <button class="btn btn-warning btn-sm">Justificar</button>
                  </form>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </div></div>
  </div>
</div>
</div>
<?php include_once '../../assets/template/footer.php'; ?>
