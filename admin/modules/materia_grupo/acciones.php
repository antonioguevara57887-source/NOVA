<?php
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../class/Conexion.php';

$accion    = isset($_POST['accion'])    ? $_POST['accion']         : null;
$idMaestro = isset($_POST['idMaestro']) ? (int)$_POST['idMaestro'] : null;
$idMateria = isset($_POST['idMateria']) ? (int)$_POST['idMateria'] : null;
$idGrupo   = isset($_POST['idGrupo'])   ? (int)$_POST['idGrupo']   : null;

if (!$idMaestro || !$idMateria || !$idGrupo) {
    header('Location: index.php?cleared=1'); exit;
}

$con = new Conexion();

switch ($accion) {
    case 'asignar':
        $q = $con->prepare("
            INSERT IGNORE INTO maestro_materia_grupo (maestro_id, materia_id, grupo_id)
            VALUES (:m, :mt, :g)
        ");
        $q->execute([':m'=>$idMaestro, ':mt'=>$idMateria, ':g'=>$idGrupo]);
        break;

    case 'quitar':
        $q = $con->prepare("
            DELETE FROM maestro_materia_grupo
            WHERE maestro_id=:m AND materia_id=:mt AND grupo_id=:g
        ");
        $q->execute([':m'=>$idMaestro, ':mt'=>$idMateria, ':g'=>$idGrupo]);
        break;
}

$con = null;
header('Location: index.php?cleared=1');
exit;
?>
