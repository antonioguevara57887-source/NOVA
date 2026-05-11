<?php
$pageTitle = 'Dashboard';
$base = '';
require_once 'assets/template/header.php';
require_once 'class/Conexion.php';
$db = new Conexion();

$totalAlumnos   = $db->query("SELECT COUNT(*) FROM alumnos")->fetchColumn();
$totalGrupos    = $db->query("SELECT COUNT(*) FROM grupos")->fetchColumn();
$totalMaestros  = $db->query("SELECT COUNT(*) FROM maestros")->fetchColumn();
$totalSesiones  = $db->query("SELECT COUNT(*) FROM sesiones_asistencia WHERE DATE(inicio) = CURDATE()")->fetchColumn();
?>

<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner"><h3><?= $totalAlumnos ?></h3><p>Alumnos</p></div>
      <div class="icon"><i class="fas fa-user-graduate"></i></div>
      <a href="modules/alumnos/index.php" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner"><h3><?= $totalGrupos ?></h3><p>Grupos</p></div>
      <div class="icon"><i class="fas fa-users"></i></div>
      <a href="modules/grupos/index.php" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner"><h3><?= $totalMaestros ?></h3><p>Maestros</p></div>
      <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
      <a href="modules/maestros/index.php" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner"><h3><?= $totalSesiones ?></h3><p>Sesiones hoy</p></div>
      <div class="icon"><i class="fas fa-clipboard-check"></i></div>
      <a href="modules/asistencias/historial.php" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<?php require_once 'assets/template/footer.php'; ?>
