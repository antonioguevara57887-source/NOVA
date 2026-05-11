<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
require_once '../../class/Materia.php';

$accion    = isset($_POST['accion'])    ? $_POST['accion']    : null;
$idMateria = isset($_POST['idMateria']) ? $_POST['idMateria'] : null;
$nombre    = isset($_POST['nombre'])    ? $_POST['nombre']    : null;

switch ($accion) {

    case 'agregar':
        $materia = new Materia();
        $materia->setNombre($nombre);
        $materia->guardar();
        break;

    case 'actualizar':
        if ($idMateria) {
            $materia = Materia::buscarPorId($idMateria);
            if ($materia) {
                $materia->setNombre($nombre);
                $materia->guardar();
            }
        }
        break;

    case 'eliminar':
        if ($idMateria) {
            $materia = Materia::buscarPorId($idMateria);
            if ($materia) {
                $materia->eliminar();
            }
        }
        break;
}

header('Location: index.php?cleared=1');
exit;
?>
