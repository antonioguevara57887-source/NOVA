<?php
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../class/Conexion.php';

$sesion_id = isset($_GET['sesion']) ? (int)$_GET['sesion'] : 0;
$tipo      = isset($_GET['tipo'])   ? $_GET['tipo']         : 'excel';

if (!$sesion_id) { header('Location: index.php'); exit; }

$con = new Conexion();

// Info sesion
$q = $con->prepare("
    SELECT s.inicio, s.fin, s.estado,
           m.nombre AS maestro, g.nombre AS grupo, g.semestre
    FROM sesiones_asistencia s
    JOIN maestros m ON s.maestro_id = m.id
    JOIN grupos g ON s.grupo_id = g.id
    WHERE s.id = :sid
");
$q->execute([':sid' => $sesion_id]);
$info = $q->fetch(PDO::FETCH_ASSOC);

// Detalle asistencias
$q2 = $con->prepare("
    SELECT al.numero_control, al.nombre AS alumno, a.estado, a.hora_registro
    FROM asistencias a
    JOIN alumnos al ON al.id = a.alumno_id
    WHERE a.sesion_id = :sid ORDER BY al.nombre
");
$q2->execute([':sid' => $sesion_id]);
$detalles = $q2->fetchAll(PDO::FETCH_ASSOC);
$con = null;

// Conteos
$presentes    = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'presente'));
$ausentes     = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'ausente'));
$justificados = count(array_filter($detalles, fn($d) => strtolower($d['estado']) === 'justificado'));
$total        = max($presentes + $ausentes + $justificados, 1);

// ─────────────────────────────────────────────────────────────────────────────
// EXPORTAR EXCEL
// ─────────────────────────────────────────────────────────────────────────────
if ($tipo === 'excel') {
    require_once '../../vendor/autoload.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

    // ── Hoja 1: Asistencias ───────────────────────────────────────────────────
    $ws = $spreadsheet->getActiveSheet();
    $ws->setTitle('Asistencias');

    // Título
    $ws->mergeCells('A1:D1');
    $ws->setCellValue('A1', "Reporte de Asistencia - Sesion $sesion_id");
    $ws->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $ws->getStyle('A1')->getAlignment()->setHorizontal('center');

    // Info sesion
    $ws->setCellValue('A3', 'Grupo:');    $ws->setCellValue('B3', $info['grupo'] . ' - Semestre ' . $info['semestre']);
    $ws->setCellValue('A4', 'Maestro:'); $ws->setCellValue('B4', $info['maestro']);
    $ws->setCellValue('A5', 'Inicio:');  $ws->setCellValue('B5', $info['inicio'] ?? '—');
    $ws->setCellValue('A6', 'Fin:');     $ws->setCellValue('B6', $info['fin'] ?? '—');
    $ws->setCellValue('A7', 'Estado:');  $ws->setCellValue('B7', $info['estado']);

    foreach (['A3','A4','A5','A6','A7'] as $cell) {
        $ws->getStyle($cell)->getFont()->setBold(true);
    }

    // Encabezados tabla
    $headers = ['No. Control', 'Alumno', 'Estado', 'Hora Registro'];
    foreach ($headers as $i => $h) {
        $col = chr(65 + $i);
        $ws->setCellValue($col . '9', $h);
        $ws->getStyle($col . '9')->getFont()->setBold(true);
        $ws->getStyle($col . '9')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('DCE6F1');
        $ws->getStyle($col . '9')->getAlignment()->setHorizontal('center');
    }

    // Filas
    $row = 10;
    foreach ($detalles as $d) {
        $ws->setCellValue('A' . $row, $d['numero_control']);
        $ws->setCellValue('B' . $row, $d['alumno']);
        $ws->setCellValue('C' . $row, $d['estado']);
        $ws->setCellValue('D' . $row, $d['hora_registro'] ?? '');

        // Color por estado
        $color = match(strtolower($d['estado'])) {
            'presente'    => 'C6EFCE',
            'ausente'     => 'FFC7CE',
            'justificado' => 'FFEB9C',
            default       => 'FFFFFF'
        };
        $ws->getStyle("A{$row}:D{$row}")->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB($color);
        $row++;
    }

    // Autowidth
    foreach (range('A','D') as $col) {
        $ws->getColumnDimension($col)->setAutoSize(true);
    }

    // ── Hoja 2: Resumen ───────────────────────────────────────────────────────
    $ws2 = $spreadsheet->createSheet();
    $ws2->setTitle('Resumen');
    $ws2->setCellValue('A1', 'Estado');       $ws2->setCellValue('B1', 'Cantidad');  $ws2->setCellValue('C1', 'Porcentaje');
    $ws2->setCellValue('A2', 'Presentes');    $ws2->setCellValue('B2', $presentes);  $ws2->setCellValue('C2', round(($presentes/$total)*100, 1) . '%');
    $ws2->setCellValue('A3', 'Ausentes');     $ws2->setCellValue('B3', $ausentes);   $ws2->setCellValue('C3', round(($ausentes/$total)*100, 1) . '%');
    $ws2->setCellValue('A4', 'Justificados'); $ws2->setCellValue('B4', $justificados); $ws2->setCellValue('C4', round(($justificados/$total)*100, 1) . '%');
    $ws2->setCellValue('A5', 'Total');        $ws2->setCellValue('B5', $total);

    foreach (['A1','B1','C1','A5','B5'] as $cell) {
        $ws2->getStyle($cell)->getFont()->setBold(true);
    }

    $ws2->getStyle('A1:C1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('DCE6F1');

    foreach (range('A','C') as $col) {
        $ws2->getColumnDimension($col)->setAutoSize(true);
    }

    $spreadsheet->setActiveSheetIndex(0);

    // Descargar
    $filename = "asistencias_sesion_{$sesion_id}.xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

// ─────────────────────────────────────────────────────────────────────────────
// EXPORTAR PDF
// ─────────────────────────────────────────────────────────────────────────────
if ($tipo === 'pdf') {
    require_once '../../vendor/autoload.php';

    $mpdf = new \Mpdf\Mpdf(['margin_left'=>10,'margin_right'=>10,'margin_top'=>15,'margin_bottom'=>15]);

    $pct_p = round(($presentes/$total)*100);
    $pct_a = round(($ausentes/$total)*100);
    $pct_j = 100 - $pct_p - $pct_a;

    $html = "
    <h2 style='text-align:center'>Reporte de Asistencia - Sesion $sesion_id</h2>
    <p style='text-align:center;color:#666'>Generado: " . date('Y-m-d H:i:s') . "</p>
    <hr>
    <table width='100%' style='margin-bottom:10px'>
      <tr>
        <td><strong>Grupo:</strong> {$info['grupo']} - Semestre {$info['semestre']}</td>
        <td><strong>Maestro:</strong> {$info['maestro']}</td>
      </tr>
      <tr>
        <td><strong>Inicio:</strong> " . ($info['inicio'] ?? '—') . "</td>
        <td><strong>Fin:</strong> " . ($info['fin'] ?? '—') . "</td>
      </tr>
      <tr>
        <td colspan='2'><strong>Estado:</strong> {$info['estado']}</td>
      </tr>
    </table>

    <!-- Barra visual -->
    <table width='100%' style='margin-bottom:5px;border-collapse:collapse;height:24px'>
      <tr>
        <td width='{$pct_p}%' style='background:#4caf50;color:#fff;text-align:center;font-size:11px'>Presentes: $presentes</td>
        <td width='{$pct_a}%' style='background:#f44336;color:#fff;text-align:center;font-size:11px'>Ausentes: $ausentes</td>
        <td width='{$pct_j}%' style='background:#ffeb3b;color:#000;text-align:center;font-size:11px'>Justificados: $justificados</td>
      </tr>
    </table>
    <br>

    <!-- Tabla asistencias -->
    <table width='100%' border='1' style='border-collapse:collapse;font-size:11px'>
      <thead>
        <tr style='background:#DCE6F1'>
          <th style='padding:5px'>No. Control</th>
          <th style='padding:5px'>Alumno</th>
          <th style='padding:5px'>Estado</th>
          <th style='padding:5px'>Hora Registro</th>
        </tr>
      </thead>
      <tbody>";

    foreach ($detalles as $d) {
        $bg = match(strtolower($d['estado'])) {
            'presente'    => '#C6EFCE',
            'ausente'     => '#FFC7CE',
            'justificado' => '#FFEB9C',
            default       => '#FFFFFF'
        };
        $html .= "<tr style='background:{$bg}'>
            <td style='padding:4px'>{$d['numero_control']}</td>
            <td style='padding:4px'>{$d['alumno']}</td>
            <td style='padding:4px;text-align:center'>{$d['estado']}</td>
            <td style='padding:4px'>" . ($d['hora_registro'] ?? '—') . "</td>
          </tr>";
    }

    $html .= "</tbody></table>";

    $mpdf->WriteHTML($html);

    $filename = "asistencias_sesion_{$sesion_id}.pdf";
    $mpdf->Output($filename, 'D');
    exit;
}

header('Location: index.php');
exit;
?>
