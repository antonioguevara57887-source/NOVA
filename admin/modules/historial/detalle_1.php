<?php
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Conexion.php');

$sesion_id = isset($_GET['sesion']) ? (int)$_GET['sesion'] : 0;
if (!$sesion_id) {
    header('Location: index.php');
    exit;
}

$conexion = new Conexion();

// Info de la sesión
$q = $conexion->prepare("
    SELECT s.id AS sesion_id, s.inicio, s.fin, s.estado,
           m.nombre AS maestro,
           g.nombre AS grupo, g.semestre
    FROM sesiones_asistencia s
    JOIN maestros m ON s.maestro_id = m.id
    JOIN grupos   g ON s.grupo_id   = g.id
    WHERE s.id = :sesion_id
");
$q->bindParam(':sesion_id', $sesion_id);
$q->execute();
$info = $q->fetch(PDO::FETCH_ASSOC);

if (!$info) {
    header('Location: index.php');
    exit;
}

// Detalle de asistencias
$q2 = $conexion->prepare("
    SELECT
        a.id        AS asistencia_id,
        al.numero_control,
        al.nombre   AS alumno,
        a.estado,
        a.hora_registro
    FROM asistencias a
    JOIN alumnos al ON al.id = a.alumno_id
    WHERE a.sesion_id = :sesion_id
    ORDER BY al.nombre ASC
");
$q2->bindParam(':sesion_id', $sesion_id);
$q2->execute();
$detalles = $q2->fetchAll(PDO::FETCH_ASSOC);
$conexion = null;

// Justificar asistencia
if (isset($_POST['justificar']) && isset($_POST['asistencia_id'])) {
    $asistencia_id = (int)$_POST['asistencia_id'];
    $con = new Conexion();
    $upd = $con->prepare("UPDATE asistencias SET estado = 'justificado' WHERE id = :id AND estado = 'ausente'");
    $upd->bindParam(':id', $asistencia_id);
    $upd->execute();
    $con = null;
    header("Location: detalle.php?sesion=$sesion_id");
    exit;
}

// Conteos
$presentes    = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'presente'));
$ausentes     = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'ausente'));
$justificados = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'justificado'));
?>

<!-- Main content -->
<div class="content" id="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col">

        <a href="index.php" class="btn btn-warning mb-3">← Regresar</a>

        <h3 class="text-center">
          Detalle de Sesión — Grupo <?php echo htmlspecialchars($info['grupo']); ?>
          (<?php echo $info['semestre']; ?>° Semestre)
        </h3>

        <!-- ── Info de la sesión ───────────────────────────────────────────── -->
        <div class="card mb-3">
          <div class="card-body">
            <div class="row">
              <div class="col-md-3"><strong>Maestro:</strong> <?php echo htmlspecialchars($info['maestro']); ?></div>
              <div class="col-md-3"><strong>Inicio:</strong> <?php echo htmlspecialchars($info['inicio'] ?? '—'); ?></div>
              <div class="col-md-3"><strong>Fin:</strong> <?php echo htmlspecialchars($info['fin'] ?? '—'); ?></div>
              <div class="col-md-3">
                <strong>Estado:</strong>
                <?php if ($info['estado'] === 'finalizada'): ?>
                  <span class="badge badge-success">Finalizada</span>
                <?php else: ?>
                  <span class="badge badge-warning">Abierta</span>
                <?php endif; ?>
              </div>
            </div>
            <hr>
            <div class="row text-center">
              <div class="col-md-4">
                <span class="badge badge-success" style="font-size:14px">
                  Presentes: <?php echo $presentes; ?>
                </span>
              </div>
              <div class="col-md-4">
                <span class="badge badge-danger" style="font-size:14px">
                  Ausentes: <?php echo $ausentes; ?>
                </span>
              </div>
              <div class="col-md-4">
                <span class="badge badge-warning" style="font-size:14px">
                  Justificados: <?php echo $justificados; ?>
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- ── Tabla de asistencias ────────────────────────────────────────── -->
        <table class="table table-bordered" id="table-data">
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
            <?php if (count($detalles) > 0): ?>
              <?php foreach ($detalles as $d): ?>
                <tr>
                  <td><?php echo htmlspecialchars($d['numero_control']); ?></td>
                  <td><?php echo htmlspecialchars($d['alumno']); ?></td>
                  <td>
                    <?php
                      $estado = strtolower($d['estado']);
                      if ($estado === 'presente') {
                          echo '<span class="badge badge-success">Presente</span>';
                      } elseif ($estado === 'ausente') {
                          echo '<span class="badge badge-danger">Ausente</span>';
                      } else {
                          echo '<span class="badge badge-warning">Justificado</span>';
                      }
                    ?>
                  </td>
                  <td><?php echo htmlspecialchars($d['hora_registro'] ?? '—'); ?></td>
                  <td class="text-center">
                    <?php if (strtolower($d['estado']) === 'ausente'): ?>
                      <form method="POST" style="display:inline"
                            onsubmit="return confirm('¿Justificar la falta de <?php echo htmlspecialchars($d['alumno']); ?>?')">
                        <input type="hidden" name="asistencia_id" value="<?php echo $d['asistencia_id']; ?>">
                        <input type="hidden" name="justificar" value="1">
                        <button type="submit" class="btn btn-warning btn-sm">Justificar</button>
                      </form>
                    <?php else: ?>
                      <span class="text-muted">—</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center">No hay registros de asistencia en esta sesión</td></tr>
            <?php endif; ?>
          </tbody>
        </table>

      </div>
    </div>
  </div>
</div>
</div>

<?php include_once '../../assets/template/footer.php'; ?>
