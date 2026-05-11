<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['id'])) { echo json_encode(['ok' => false, 'msg' => 'Sin autorización']); exit; }
require_once '../../class/Conexion.php';
$db = new Conexion();
$id = intval($_POST['asistencia_id'] ?? 0);
try {
    $db->prepare("UPDATE asistencias SET estado='justificado' WHERE id=?")->execute([$id]);
    echo json_encode(['ok' => true, 'msg' => 'Falta justificada']);
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
}
