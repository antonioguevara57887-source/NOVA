<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'maestro') {
    echo json_encode(['ok' => false, 'msg' => 'Sin autorización']); exit;
}
require_once '../../class/Conexion.php';
$db = new Conexion();

$action     = $_POST['action'] ?? $_GET['action'] ?? '';
$maestro_id = $_SESSION['maestro_id'];

switch ($action) {

    case 'alumnos':
        $grupo_id = intval($_GET['grupo_id']);
        $stmt = $db->prepare("SELECT numero_control, nombre FROM alumnos WHERE grupo_id=? ORDER BY nombre");
        $stmt->execute([$grupo_id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'iniciar':
        $grupo_id = intval($_POST['grupo_id']);
        // Verificar no hay sesión abierta
        $chk = $db->prepare("SELECT id FROM sesiones_asistencia WHERE maestro_id=? AND estado='abierta'");
        $chk->execute([$maestro_id]);
        if ($chk->fetch()) { echo json_encode(['ok' => false, 'msg' => 'Ya hay un pase activo']); break; }

        $db->prepare("INSERT INTO sesiones_asistencia (maestro_id, grupo_id, inicio) VALUES (?,?,NOW())")->execute([$maestro_id, $grupo_id]);
        $sesion_id = $db->lastInsertId();

        // Registrar todos como Ausente
        $alumnos = $db->prepare("SELECT id FROM alumnos WHERE grupo_id=?");
        $alumnos->execute([$grupo_id]);
        $ins = $db->prepare("INSERT INTO asistencias (sesion_id, alumno_id, estado) VALUES (?,?,'Ausente')");
        foreach ($alumnos->fetchAll() as $al) { $ins->execute([$sesion_id, $al['id']]); }

        echo json_encode(['ok' => true, 'sesion_id' => $sesion_id]);
        break;

    case 'marcar':
        $sesion_id     = intval($_POST['sesion_id']);
        $numero_control = trim($_POST['numero_control']);

        $alumno = $db->prepare("SELECT id FROM alumnos WHERE numero_control=?");
        $alumno->execute([$numero_control]);
        $al = $alumno->fetch();
        if (!$al) { echo json_encode(['ok' => false, 'msg' => 'No existe alumno con ese número de control']); break; }

        $db->prepare("UPDATE asistencias SET estado='Presente', hora_registro=NOW() WHERE sesion_id=? AND alumno_id=?")
           ->execute([$sesion_id, $al['id']]);
        echo json_encode(['ok' => true]);
        break;

    case 'estado':
        $sesion_id = intval($_GET['sesion_id']);
        $stmt = $db->prepare("
            SELECT al.numero_control, al.nombre, a.estado, a.hora_registro
            FROM asistencias a
            JOIN alumnos al ON al.id = a.alumno_id
            WHERE a.sesion_id = ?
            ORDER BY al.nombre
        ");
        $stmt->execute([$sesion_id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'finalizar':
        $sesion_id = intval($_POST['sesion_id']);
        $db->prepare("UPDATE sesiones_asistencia SET fin=NOW(), estado='finalizada' WHERE id=?")->execute([$sesion_id]);
        echo json_encode(['ok' => true, 'msg' => 'Pase finalizado']);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Acción no válida']);
}
