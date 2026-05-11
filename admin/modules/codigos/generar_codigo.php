<?php
session_start();
if ($_SESSION['idRol'] == null) {
    header('Content-Type: application/json');
    echo json_encode(['ok'=>false,'error'=>'No autorizado']);
    exit;
}

require_once '../../class/Conexion.php';
require_once '../../vendor/autoload.php';

$con = new Conexion();

// ─────────────────────────────────────────────────────────────────────────────
// PREVIEW / DESCARGA INDIVIDUAL (PNG)
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_GET['nc'])) {
    $nc = trim($_GET['nc']);

    $q = $con->prepare("SELECT numero_control, nombre, apellidos FROM alumnos WHERE numero_control = :nc LIMIT 1");
    $q->execute([':nc' => $nc]);
    $alumno = $q->fetch(PDO::FETCH_ASSOC);
    $con = null;

    if (!$alumno) {
        header('Content-Type: application/json');
        echo json_encode(['ok'=>false,'error'=>'Alumno no encontrado']);
        exit;
    }

    $generator  = new \Picqer\Barcode\BarcodeGeneratorPNG();
    $barcodeRaw = $generator->getBarcode($alumno['numero_control'], $generator::TYPE_CODE_128, 2, 80);

    $barcode = imagecreatefromstring($barcodeRaw);
    $bw = imagesx($barcode);
    $bh = imagesy($barcode);

    $canvas = imagecreatetruecolor($bw + 20, $bh + 50);
    $white  = imagecolorallocate($canvas, 255, 255, 255);
    $black  = imagecolorallocate($canvas, 0, 0, 0);
    imagefill($canvas, 0, 0, $white);

    $nombre     = $alumno['nombre'] . ' ' . ($alumno['apellidos'] ?? '');
    $text_width = imagefontwidth(4) * strlen($nombre);
    $x          = max(10, (($bw + 20) - $text_width) / 2);
    imagestring($canvas, 4, $x, 8, $nombre, $black);
    imagecopy($canvas, $barcode, 10, 30, 0, 0, $bw, $bh);

    $nc_width = imagefontwidth(3) * strlen($alumno['numero_control']);
    $x2       = max(10, (($bw + 20) - $nc_width) / 2);
    imagestring($canvas, 3, $x2, 30 + $bh + 5, $alumno['numero_control'], $black);

    if (isset($_GET['download'])) {
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="' . $alumno['numero_control'] . '.png"');
        imagepng($canvas);
    } else {
        ob_start();
        imagepng($canvas);
        $imgData = ob_get_clean();
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true, 'img'=>'data:image/png;base64,' . base64_encode($imgData)]);
    }

    imagedestroy($canvas);
    imagedestroy($barcode);
    exit;
}

// ─────────────────────────────────────────────────────────────────────────────
// PDF MASIVO - genera PNG por cada alumno y lo incrusta en base64
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_GET['pdf'])) {
    $grupo_id = isset($_GET['grupo_id']) ? (int)$_GET['grupo_id'] : 0;

    if ($grupo_id) {
        $q = $con->prepare("
            SELECT a.numero_control, a.nombre, a.apellidos,
                   g.nombre AS grupo, g.semestre
            FROM alumnos a
            JOIN grupos g ON g.id = a.grupo_id
            WHERE a.grupo_id = :gid
            ORDER BY a.nombre, a.apellidos
        ");
        $q->execute([':gid' => $grupo_id]);
    } else {
        $q = $con->prepare("
            SELECT a.numero_control, a.nombre, a.apellidos,
                   g.nombre AS grupo, g.semestre
            FROM alumnos a
            JOIN grupos g ON g.id = a.grupo_id
            ORDER BY g.semestre, g.nombre, a.nombre, a.apellidos
        ");
        $q->execute();
    }
    $alumnos = $q->fetchAll(PDO::FETCH_ASSOC);
    $con = null;

    // Agrupar por grupo
    $por_grupo = [];
    foreach ($alumnos as $a) {
        $key = $a['semestre'] . ' - ' . $a['grupo'];
        $por_grupo[$key][] = $a;
    }

    $mpdf = new \Mpdf\Mpdf([
        'margin_left'   => 12,
        'margin_right'  => 12,
        'margin_top'    => 14,
        'margin_bottom' => 14,
        'format'        => 'A4',
    ]);

    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
    $first = true;

    foreach ($por_grupo as $grupo_nombre => $lista) {

        if (!$first) $mpdf->AddPage();
        $first = false;

        $html = "
        <style>
            body  { font-family: Arial, sans-serif; font-size: 11px; }
            h2    { font-size: 13px; font-weight: bold; margin: 0 0 14px 0; }
            table { width: 100%; border-collapse: collapse; }
            td    { width: 50%; padding: 8px 12px 14px 12px; vertical-align: top; }
            .nombre { font-size: 11px; font-weight: bold; margin-bottom: 5px; }
            .nc     { font-size: 10px; text-align: center; margin-top: 3px; color: #222; }
            .bc     { text-align: center; }
            .bc img { width: 200px; height: 60px; }
        </style>
        <h2>Alumnos $grupo_nombre</h2>
        <table>";

        $col = 0;
        foreach ($lista as $a) {
            $nombre  = htmlspecialchars($a['nombre'] . ' ' . ($a['apellidos'] ?? ''));
            $nc      = htmlspecialchars($a['numero_control']);

            // Generar PNG del código y convertir a base64
            $barcodeRaw = $generator->getBarcode($a['numero_control'], $generator::TYPE_CODE_128, 2, 60);
            $b64        = base64_encode($barcodeRaw);
            $imgSrc     = 'data:image/png;base64,' . $b64;

            if ($col % 2 === 0) $html .= '<tr>';

            $html .= "
            <td>
                <div class='nombre'>{$nombre}</div>
                <div class='bc'><img src='{$imgSrc}'></div>
                <div class='nc'>{$nc}</div>
            </td>";

            if ($col % 2 === 1) $html .= '</tr>';
            $col++;
        }

        if ($col % 2 === 1) $html .= '<td></td></tr>';
        $html .= '</table>';

        $mpdf->WriteHTML($html);
    }

    $filename = $grupo_id ? "codigos_grupo_{$grupo_id}.pdf" : "codigos_todos.pdf";
    $mpdf->Output($filename, 'D');
    exit;
}

header('Location: index.php');
exit;
?>
