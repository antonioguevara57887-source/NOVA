<?php
require_once '../../class/Conexion.php';

$accion    = isset($_POST['accion'])    ? $_POST['accion']      : null;
$idMaestro = isset($_POST['idMaestro']) ? (int)$_POST['idMaestro'] : null;
$idMateria = isset($_POST['idMateria']) ? (int)$_POST['idMateria'] : null;

if (!$idMaestro || !$idMateria) {
    header('Location: index.php?cleared=1');
    exit;
}

$conexion = new Conexion();

switch ($accion) {

    case 'asignar':
        $consulta = $conexion->prepare(
            'INSERT IGNORE INTO maestros_materias (maestro_id, materia_id)
             VALUES (:idMaestro, :idMateria)'
        );
        $consulta->bindParam(':idMaestro', $idMaestro);
        $consulta->bindParam(':idMateria', $idMateria);
        $consulta->execute();
        break;

    case 'quitar':
        $consulta = $conexion->prepare(
            'DELETE FROM maestros_materias
             WHERE maestro_id = :idMaestro AND materia_id = :idMateria'
        );
        $consulta->bindParam(':idMaestro', $idMaestro);
        $consulta->bindParam(':idMateria', $idMateria);
        $consulta->execute();
        break;
}

$conexion = null;
header('Location: index.php?cleared=1');
exit;
?>
