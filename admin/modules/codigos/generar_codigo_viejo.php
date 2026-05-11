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

    // Generar código de barras con BaconQrCode / picqer/php-barcode-generator
    $generator  = new \Picqer\Barcode\BarcodeGeneratorPNG();
    $barcodeRaw = $generator->getBarcode($alumno['numero_control'], $generator::TYPE_CODE_128);

    // Crear imagen con GD, añadir nombre arriba
    $barcode = imagecreatefromstring($barcodeRaw);
    $bw      = imagesx($barcode);
    $bh      = imagesy($barcode);

    $padding = 40;
    $canvas  = imagecreatetruecolor($bw, $bh + $padding);
    $white   = imagecolorallocate($canvas, 255, 255, 255);
    $black   = imagecolorallocate($canvas, 0, 0, 0);
    imagefill($canvas, 0, 0, $white);

    // Nombre del alumno centrado arriba
    $nombre = $alumno['nombre'] . ' ' . ($alumno['apellidos'] ?? '');
    $font_size = 4;
    $text_width = imagefontwidth($font_size) * strlen($nombre);
    $x = max(0, ($bw - $text_width) / 2);
    imagestring($canvas, $font_size, $x, 10, $nombre, $black);

    // No. control debajo del nombre
    $nc_width = imagefontwidth(3) * strlen($alumno['numero_control']);
    $x2 = max(0, ($bw - $nc_width) / 2);
    imagestring($canvas, 3, $x2, 26, $alumno['numero_control'], $black);

    // Pegar código de barras
    imagecopy($canvas, $barcode, 0, $padding, 0, 0, $bw, $bh);

    if (isset($_GET['download'])) {
        // Descarga directa
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="' . $alumno['numero_control'] . '.png"');
        imagepng($canvas);
    } else {
        // Preview en base64
        ob_start();
        imagepng($canvas);
        $imgData = ob_get_clean();
        $base64  = base64_encode($imgData);
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true, 'img'=>'data:image/png;base64,' . $base64]);
    }

    imagedestroy($canvas);
    imagedestroy($barcode);
    exit;
}

// ─────────────────────────────────────────────────────────────────────────────
// PDF MASIVO (todos los alumnos o por grupo)
// ─────────────────────────────────────────────────────────────────────────────
if (isset($_GET['pdf'])) {
    $grupo_id = isset($_GET['grupo_id']) ? (int)$_GET['grupo_id'] : 0;

    // Obtener alumnos agrupados
    if ($grupo_id) {
        $q = $con->prepare("
            SELECT a.numero_control, a.nombre, a.apellidos,
                   g.nombre AS grupo, g.semestre
            FROM alumnos a
            JOIN grupos g ON g.id = a.grupo_id
            WHERE a.grupo_id = :gid
            ORDER BY g.semestre, g.nombre, a.nombre
        ");
        $q->execute([':gid' => $grupo_id]);
    } else {
        $q = $con->prepare("
            SELECT a.numero_control, a.nombre, a.apellidos,
                   g.nombre AS grupo, g.semestre
            FROM alumnos a
            JOIN grupos g ON g.id = a.grupo_id
            ORDER BY g.semestre, g.nombre, a.nombre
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
        'margin_left'  => 10,
        'margin_right' => 10,
        'margin_top'   => 15,
        'margin_bottom'=> 15,
    ]);

    $generator = new \Picqer\Barcode\BarcodeGeneratorHTML();

    foreach ($por_grupo as $grupo_nombre => $lista) {
        $html = "<h3 style='text-align:center'>Codigos de Barras — Grupo $grupo_nombre</h3>";
        $html .= "<table width='100%' style='border-collapse:collapse'>";

        $col = 0;
        foreach ($lista as $a) {
            $nombre  = $a['nombre'] . ' ' . ($a['apellidos'] ?? '');
            $barcode = $generator->getBarcode($a['numero_control'], $generator::TYPE_CODE_128, 2, 60);

            if ($col % 2 === 0) $html .= '<tr>';

            $html .= "
              <td style='width:50%;padding:10px;text-align:center;vertical-align:top;border:1px solid #eee'>
                <p style='margin:0 0 4px;font-size:11px;font-weight:bold'>{$nombre}</p>
                <p style='margin:0 0 6px;font-size:10px;color:#555'>{$a['numero_control']}</p>
                {$barcode}
              </td>";

            if ($col % 2 === 1) $html .= '</tr>';
            $col++;
        }
        if ($col % 2 === 1) $html .= '<td></td></tr>';
        $html .= '</table>';

        $mpdf->AddPage();
        $mpdf->WriteHTML($html);
    }

    $filename = $grupo_id ? "codigos_grupo_{$grupo_id}.pdf" : "codigos_todos.pdf";
    $mpdf->Output($filename, 'D');
    exit;
}

header('Location: index.php');
exit;
?>
