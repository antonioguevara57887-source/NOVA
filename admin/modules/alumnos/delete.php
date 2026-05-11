<?php
require_once '../../class/Alumno.php';

$idAlumno = isset($_GET['idAlumno']) ? $_GET['idAlumno'] : null;

if ($idAlumno) {
    $alumno = Alumno::buscarPorId($idAlumno);
    if ($alumno) {
        $alumno->eliminar();
    }
}

header('Location: index.php?cleared=1');
exit;
?>
