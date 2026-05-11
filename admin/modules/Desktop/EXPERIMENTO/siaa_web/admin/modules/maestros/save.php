<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['ok' => false, 'msg' => 'Sin autorización']); exit;
}
require_once '../../class/Conexion.php';
$db = new Conexion();

$action   = $_POST['action'] ?? 'save';
$id       = $_POST['id'] ?? '';
$nombre   = trim($_POST['nombre'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($action === 'delete') {
    // Eliminar usuario (cascade eliminará maestro)
    $stmt = $db->prepare("SELECT usuario_id FROM maestros WHERE id = ?");
    $stmt->execute([$id]);
    $m = $stmt->fetch();
    if ($m) $db->prepare("DELETE FROM usuarios WHERE id = ?")->execute([$m['usuario_id']]);
    echo json_encode(['ok' => true, 'msg' => 'Maestro eliminado']); exit;
}

try {
    if ($id) {
        // Actualizar
        $stmt = $db->prepare("SELECT usuario_id FROM maestros WHERE id = ?");
        $stmt->execute([$id]);
        $m = $stmt->fetch();
        $uid = $m['usuario_id'];

        $db->prepare("UPDATE maestros SET nombre=? WHERE id=?")->execute([$nombre, $id]);
        $db->prepare("UPDATE usuarios SET username=? WHERE id=?")->execute([$username, $uid]);
        if ($password) {
            $db->prepare("UPDATE usuarios SET password=? WHERE id=?")->execute([password_hash($password, PASSWORD_DEFAULT), $uid]);
        }
        echo json_encode(['ok' => true, 'msg' => 'Maestro actualizado']);
    } else {
        if (!$password) { echo json_encode(['ok' => false, 'msg' => 'La contraseña es obligatoria']); exit; }
        $db->prepare("INSERT INTO usuarios (username, password, role) VALUES (?,?,?)")
           ->execute([$username, password_hash($password, PASSWORD_DEFAULT), 'maestro']);
        $uid = $db->lastInsertId();
        $db->prepare("INSERT INTO maestros (nombre, usuario_id) VALUES (?,?)")->execute([$nombre, $uid]);
        echo json_encode(['ok' => true, 'msg' => 'Maestro agregado']);
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) echo json_encode(['ok' => false, 'msg' => 'El usuario ya existe']);
    else echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
}
