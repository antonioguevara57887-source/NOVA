<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
require_once '../../class/Maestro.php';

$accion    = isset($_POST['accion'])    ? $_POST['accion']    : null;
$idMaestro = isset($_POST['idMaestro']) ? $_POST['idMaestro'] : null;
$nombre    = isset($_POST['nombre'])    ? $_POST['nombre']    : null;
$apellidos = isset($_POST['apellidos']) ? $_POST['apellidos'] : null;
$email     = isset($_POST['email'])     ? $_POST['email']     : null;
$usuario   = isset($_POST['usuario'])   ? $_POST['usuario']   : null;
$password  = isset($_POST['password'])  ? $_POST['password']  : null;

switch ($accion) {

    case 'agregar':
        $maestro = new Maestro();
        $maestro->setNombre($nombre);
        $maestro->setApellidos($apellidos);
        $maestro->setEmail($email);
        $maestro->setUsuario($usuario);
        $maestro->setPassword($password);
        $maestro->guardar();
        break;

    case 'actualizar':
        if ($idMaestro) {
            $maestro = Maestro::buscarPorId($idMaestro);
            if ($maestro) {
                $maestro->setNombre($nombre);
                $maestro->setApellidos($apellidos);
                $maestro->setEmail($email);
                $maestro->setUsuario($usuario);
                if ($password) $maestro->setPassword($password); // solo actualiza si ingresó nueva
                $maestro->guardar();
            }
        }
        break;

    case 'eliminar':
        if ($idMaestro) {
            $maestro = Maestro::buscarPorId($idMaestro);
            if ($maestro) {
                $maestro->eliminar();
            }
        }
        break;
}

header('Location: index.php?cleared=1');
exit;
?>
