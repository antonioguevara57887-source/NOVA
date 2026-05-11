<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['ok' => false, 'msg' => 'Sin autorización']); exit;
}
require_once '../../class/Conexion.php';
$db = new Conexion();

$action        = $_POST['action'] ?? 'save';
$id            = $_POST['id'] ?? '';
$numero_control= trim($_POST['numero_control'] ?? '');
$nombre        = trim($_POST['nombre'] ?? '');
$grupo_id      = $_POST['grupo_id'] ?? null;
$celular       = trim($_POST['celular'] ?? '');

if ($action === 'delete') {
    $db->prepare("DELETE FROM alumnos WHERE id = ?")->execute([$id]);
    echo json_encode(['ok' => true, 'msg' => 'Alumno eliminado']); exit;
}

try {
    if ($id) {
        $stmt = $db->prepare("UPDATE alumnos SET numero_control=?, nombre=?, grupo_id=?, celular=? WHERE id=?");
        $stmt->execute([$numero_control, $nombre, $grupo_id ?: null, $celular, $id]);
        echo json_encode(['ok' => true, 'msg' => 'Alumno actualizado']);
    } else {
        $stmt = $db->prepare("INSERT INTO alumnos (numero_control, nombre, grupo_id, celular) VALUES (?,?,?,?)");
        $stmt->execute([$numero_control, $nombre, $grupo_id ?: null, $celular]);
        echo json_encode(['ok' => true, 'msg' => 'Alumno agregado']);
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) echo json_encode(['ok' => false, 'msg' => 'El número de control ya existe']);
    else echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
}
