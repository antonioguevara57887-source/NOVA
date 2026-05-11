<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['ok' => false, 'msg' => 'Sin autorización']);
    exit;
}
require_once '../../class/Conexion.php';
$db = new Conexion();

$action = $_POST['action'] ?? 'save';
$id     = $_POST['id'] ?? '';
$nombre = trim($_POST['nombre'] ?? '');
$semestre = intval($_POST['semestre'] ?? 0);

if ($action === 'delete') {
    $stmt = $db->prepare("DELETE FROM grupos WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['ok' => true, 'msg' => 'Grupo eliminado']);
    exit;
}

try {
    if ($id) {
        $stmt = $db->prepare("UPDATE grupos SET nombre=?, semestre=? WHERE id=?");
        $stmt->execute([$nombre, $semestre, $id]);
        echo json_encode(['ok' => true, 'msg' => 'Grupo actualizado']);
    } else {
        $stmt = $db->prepare("INSERT INTO grupos (nombre, semestre) VALUES (?, ?)");
        $stmt->execute([$nombre, $semestre]);
        echo json_encode(['ok' => true, 'msg' => 'Grupo agregado']);
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['ok' => false, 'msg' => 'Ya existe un grupo con ese nombre y semestre']);
    } else {
        echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
    }
}
