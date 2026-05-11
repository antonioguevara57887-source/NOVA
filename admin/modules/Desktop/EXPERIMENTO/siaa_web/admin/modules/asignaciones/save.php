<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['ok' => false, 'msg' => 'Sin autorización']); exit;
}
require_once '../../class/Conexion.php';
$db = new Conexion();

$action     = $_POST['action'] ?? 'save';
$maestro_id = $_POST['maestro_id'] ?? '';
$grupo_id   = $_POST['grupo_id'] ?? '';

if ($action === 'delete') {
    $db->prepare("DELETE FROM maestros_grupos WHERE maestro_id=? AND grupo_id=?")->execute([$maestro_id, $grupo_id]);
    echo json_encode(['ok' => true, 'msg' => 'Asignación eliminada']); exit;
}

try {
    $db->prepare("INSERT INTO maestros_grupos (maestro_id, grupo_id) VALUES (?,?)")->execute([$maestro_id, $grupo_id]);
    echo json_encode(['ok' => true, 'msg' => 'Asignación realizada']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) echo json_encode(['ok' => false, 'msg' => 'Ya existe esa asignación']);
    else echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
}
