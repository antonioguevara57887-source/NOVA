<?php
require_once '../../class/Grupo.php';

$idGrupo = isset($_GET['idGrupo']) ? $_GET['idGrupo'] : null;

if ($idGrupo) {
    $grupo = Grupo::buscarPorId($idGrupo);
    if ($grupo) {
        $grupo->eliminar();
    }
}

header('Location: index.php?cleared=1');
exit;
?>
