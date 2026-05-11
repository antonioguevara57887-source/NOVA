<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['maestro_id'])) {
    echo json_encode(['ok' => false, 'error' => 'No autorizado']);
    exit;
}

require_once 'class/Conexion.php';

$maestro_id = $_SESSION['maestro_id'];
$accion     = $_REQUEST['accion'] ?? '';
$con        = new Conexion();

switch ($accion) {

    // ── Materias que da el maestro en un grupo ────────────────────────────────
    case 'materias':
        $grupo_id = (int)($_GET['grupo_id'] ?? 0);
        if (!$grupo_id) { echo json_encode([]); exit; }

        $q = $con->prepare("
            SELECT mt.id, mt.nombre
            FROM maestro_materia_grupo mmg
            JOIN materias mt ON mt.id = mmg.materia_id
            WHERE mmg.maestro_id = :m AND mmg.grupo_id = :g
            ORDER BY mt.nombre
        ");
        $q->execute([':m' => $maestro_id, ':g' => $grupo_id]);
        echo json_encode($q->fetchAll(PDO::FETCH_ASSOC));
        break;

    // ── Iniciar pase ──────────────────────────────────────────────────────────
    case 'iniciar':
        $grupo_id   = (int)($_POST['grupo_id']   ?? 0);
        $materia_id = (int)($_POST['materia_id'] ?? 0);
        if (!$grupo_id || !$materia_id) {
            echo json_encode(['ok'=>false,'error'=>'Grupo o materia invalidos']); exit;
        }

        // Verificar que el maestro tiene esa materia en ese grupo
        $q = $con->prepare("
            SELECT 1 FROM maestro_materia_grupo
            WHERE maestro_id=:m AND grupo_id=:g AND materia_id=:mt
        ");
        $q->execute([':m'=>$maestro_id, ':g'=>$grupo_id, ':mt'=>$materia_id]);
        if (!$q->fetch()) {
            echo json_encode(['ok'=>false,'error'=>'No tienes acceso a esa combinacion']); exit;
        }

        // Crear sesion con materia_id
        $q = $con->prepare("
            INSERT INTO sesiones_asistencia (grupo_id, maestro_id, materia_id, inicio, estado)
            VALUES (:g, :m, :mt, NOW(), 'abierta')
        ");
        $q->execute([':g'=>$grupo_id, ':m'=>$maestro_id, ':mt'=>$materia_id]);
        $sesion_id = $con->lastInsertId();

        // Crear registros ausente para todos los alumnos del grupo
        $q = $con->prepare("SELECT id FROM alumnos WHERE grupo_id=:g");
        $q->execute([':g'=>$grupo_id]);
        $alumnos = $q->fetchAll(PDO::FETCH_COLUMN);

        $ins = $con->prepare("INSERT INTO asistencias (sesion_id, alumno_id, estado) VALUES (:s,:a,'ausente')");
        foreach ($alumnos as $alumno_id) {
            $ins->execute([':s'=>$sesion_id, ':a'=>$alumno_id]);
        }

        echo json_encode(['ok'=>true, 'sesion_id'=>$sesion_id]);
        break;

    // ── Marcar asistencia por numero de control ───────────────────────────────
    case 'marcar':
        $sesion_id      = (int)($_POST['sesion_id'] ?? 0);
        $numero_control = trim($_POST['numero_control'] ?? '');
        if (!$sesion_id || !$numero_control) { echo json_encode(['ok'=>false]); exit; }

        $q = $con->prepare("SELECT id FROM alumnos WHERE numero_control=:nc LIMIT 1");
        $q->execute([':nc'=>$numero_control]);
        $alumno = $q->fetch(PDO::FETCH_ASSOC);
        if (!$alumno) { echo json_encode(['ok'=>false,'error'=>'Alumno no encontrado']); exit; }

        $q = $con->prepare("UPDATE asistencias SET estado='presente', hora_registro=NOW() WHERE sesion_id=:s AND alumno_id=:a");
        $q->execute([':s'=>$sesion_id, ':a'=>$alumno['id']]);

        echo json_encode(['ok'=>true]);
        break;

    // ── Estado actual de la sesion ────────────────────────────────────────────
    case 'estado':
        $sesion_id = (int)($_GET['sesion_id'] ?? 0);
        if (!$sesion_id) { echo json_encode([]); exit; }

        $q = $con->prepare("
            SELECT al.numero_control, al.nombre,
                   COALESCE(a.estado,'ausente') AS estado,
                   a.hora_registro
            FROM alumnos al
            JOIN sesiones_asistencia s ON s.id = :sid
            LEFT JOIN asistencias a ON a.alumno_id = al.id AND a.sesion_id = :sid2
            WHERE al.grupo_id = s.grupo_id
            ORDER BY al.nombre
        ");
        $q->execute([':sid'=>$sesion_id, ':sid2'=>$sesion_id]);
        echo json_encode($q->fetchAll(PDO::FETCH_ASSOC));
        break;

    // ── Finalizar pase ────────────────────────────────────────────────────────
    case 'finalizar':
        $sesion_id = (int)($_POST['sesion_id'] ?? 0);
        if (!$sesion_id) { echo json_encode(['ok'=>false]); exit; }

        $q = $con->prepare("UPDATE sesiones_asistencia SET fin=NOW(), estado='finalizada' WHERE id=:s AND maestro_id=:m");
        $q->execute([':s'=>$sesion_id, ':m'=>$maestro_id]);
        echo json_encode(['ok'=>true]);
        break;

    // ── Historial de sesiones por grupo ──────────────────────────────────────
    case 'historial':
        $grupo_id = (int)($_GET['grupo_id'] ?? 0);
        if (!$grupo_id) { echo json_encode([]); exit; }

        $q = $con->prepare("
            SELECT s.id, s.inicio, s.fin, s.estado,
                   mt.nombre AS materia
            FROM sesiones_asistencia s
            LEFT JOIN materias mt ON mt.id = s.materia_id
            WHERE s.grupo_id=:g AND s.maestro_id=:m
            ORDER BY s.inicio DESC
        ");
        $q->execute([':g'=>$grupo_id, ':m'=>$maestro_id]);
        echo json_encode($q->fetchAll(PDO::FETCH_ASSOC));
        break;

    // Verificar si el maestro tiene una sesion abierta
    case 'sesion_abierta':
        $q = $con->prepare("
            SELECT id AS sesion_id, grupo_id, materia_id
            FROM sesiones_asistencia
            WHERE maestro_id = :m AND estado = 'abierta'
            ORDER BY inicio DESC LIMIT 1
        ");
        $q->execute([':m' => $maestro_id]);
        $sesion = $q->fetch(PDO::FETCH_ASSOC);
        echo json_encode($sesion ?: ['sesion_id' => null]);
        break;

    default:
        echo json_encode(['ok'=>false,'error'=>'Accion desconocida']);
}

$con = null;
?>
