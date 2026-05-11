<?php
require_once '../../class/Maestro.php';

$idMaestro = isset($_GET['idMaestro']) ? $_GET['idMaestro'] : null;

if ($idMaestro) {
    $maestro = Maestro::buscarPorId($idMaestro);
    if ($maestro) {
        $maestro->eliminar();
    }
}

header('Location: index.php');
exit;
?>
