<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();
$conexion = $pdo;

$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);

$st = $conexion->prepare("SELECT * FROM cv_perfil WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st->execute([$id_usuario]);
$cv = $st->fetch();

if (!$cv) {
    $_SESSION['error_cv'] = "Completa tu perfil profesional antes de generar el CV.";
    header("Location: index.php");
    exit;
}

require '../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);

$nombre = htmlspecialchars($_SESSION['nombre_completo'] ?? '');
$titulo = htmlspecialchars($cv['titulo_profesional'] ?? '');
$resumen = nl2br(htmlspecialchars($cv['resumen_profesional'] ?? ''));

$exp1_puesto = htmlspecialchars($cv['experiencia_1_puesto'] ?? '');
$exp1_empresa = htmlspecialchars($cv['experiencia_1_empresa'] ?? '');
$exp1_inicio = $cv['experiencia_1_inicio'] ? date('M Y', strtotime($cv['experiencia_1_inicio'])) : '';
$exp1_fin = $cv['experiencia_1_fin'] ? date('M Y', strtotime($cv['experiencia_1_fin'])) : 'Presente';
$exp1_logros = nl2br(htmlspecialchars($cv['experiencia_1_logros'] ?? ''));

$exp2_puesto = htmlspecialchars($cv['experiencia_2_puesto'] ?? '');
$exp2_empresa = htmlspecialchars($cv['experiencia_2_empresa'] ?? '');
$exp2_inicio = $cv['experiencia_2_inicio'] ? date('M Y', strtotime($cv['experiencia_2_inicio'])) : '';
$exp2_fin = $cv['experiencia_2_fin'] ? date('M Y', strtotime($cv['experiencia_2_fin'])) : 'Presente';
$exp2_logros = nl2br(htmlspecialchars($cv['experiencia_2_logros'] ?? ''));

$edu1_titulo = htmlspecialchars($cv['educacion_1_titulo'] ?? '');
$edu1_institucion = htmlspecialchars($cv['educacion_1_institucion'] ?? '');
$edu1_anio = htmlspecialchars($cv['educacion_1_anio'] ?? '');

$edu2_titulo = htmlspecialchars($cv['educacion_2_titulo'] ?? '');
$edu2_institucion = htmlspecialchars($cv['educacion_2_institucion'] ?? '');
$edu2_anio = htmlspecialchars($cv['educacion_2_anio'] ?? '');

$certificaciones = nl2br(htmlspecialchars($cv['certificaciones'] ?? ''));
$habilidades = nl2br(htmlspecialchars($cv['habilidades_tecnicas'] ?? ''));
$idiomas = htmlspecialchars($cv['idiomas'] ?? '');
$linkedin = htmlspecialchars($cv['linkedin_url'] ?? '');

$especialidad = htmlspecialchars($_SESSION['especialidad'] ?? '');
$email = htmlspecialchars($_SESSION['email'] ?? '');

$habilidades_limpias = array_filter(array_map('trim', explode("\n", strip_tags(str_replace(["<br />","<br>"], "\n", $habilidades)))));
$cert_limpias = array_filter(array_map('trim', explode("\n", strip_tags(str_replace(["<br />","<br>"], "\n", $certificaciones)))));

function formatearLogros($texto) {
    $limpio = strip_tags(str_replace(["<br />","<br>"], "\n", $texto));
    $lineas = array_filter(array_map('trim', explode("\n", $limpio)));
    $r = '';
    foreach ($lineas as $l) {
        if ($l) $r .= '<tr><td style="padding:0 0 1px 0;font-size:8pt;color:#374151;line-height:1.5;">&bull; ' . htmlspecialchars($l) . '</td></tr>';
    }
    return $r;
}

$html = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0; }
    * { margin: 0; padding: 0; }
    body {
        font-family: "DejaVu Sans", sans-serif;
        font-size: 9pt;
        line-height: 1.3;
        color: #1e293b;
    }
    table.layout { width: 100%; border-collapse: collapse; }
    td.sidebar {
        width: 210px;
        background-color: #0c4a6e;
        color: #fff;
        padding: 32px 18px 24px;
        vertical-align: top;
    }
    td.main {
        padding: 32px 28px 24px 24px;
        vertical-align: top;
    }
    .side-name {
        font-size: 16pt;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 2px;
    }
    .side-title {
        font-size: 7.5pt;
        font-weight: 600;
        color: #93c5fd;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1.5px solid rgba(255,255,255,.15);
    }
    .side-head {
        font-size: 7pt;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        color: #93c5fd;
        margin-bottom: 6px;
        padding-bottom: 3px;
        border-bottom: 1px solid rgba(255,255,255,.12);
    }
    .side-section {
        margin-bottom: 16px;
    }
    .side-text {
        font-size: 7.5pt;
        color: rgba(255,255,255,.85);
        line-height: 1.55;
    }
    .side-text .ci {
        margin-bottom: 5px;
    }
    .side-text .ci .cl {
        font-weight: 700;
        color: #93c5fd;
        font-size: 6.5pt;
        text-transform: uppercase;
    }
    .side-skill {
        display: inline-block;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 2px;
        padding: 1px 6px;
        font-size: 6.5pt;
        margin: 1px 1px;
        color: #fff;
    }
    .main-title {
        font-size: 20pt;
        font-weight: 900;
        color: #0b1a2e;
        letter-spacing: -0.5px;
        line-height: 1.1;
        margin-bottom: 2px;
    }
    .main-subtitle {
        font-size: 8pt;
        font-weight: 600;
        color: #0ea5e9;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }
    .accent-bar {
        height: 3px;
        background: linear-gradient(90deg, #0c4a6e, #0ea5e9);
        margin-bottom: 14px;
        width: 100%;
    }
    .sec {
        margin-bottom: 14px;
        page-break-inside: avoid;
    }
    .sec-title {
        font-size: 9.5pt;
        font-weight: 800;
        color: #0c4a6e;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        padding-bottom: 3px;
        border-bottom: 1.8px solid #cbd5e1;
        margin-bottom: 6px;
    }
    .sec-body {
        font-size: 8.5pt;
        color: #374151;
        line-height: 1.55;
        text-align: justify;
    }
    .exp-title {
        font-size: 9pt;
        font-weight: 800;
        color: #1e293b;
    }
    .exp-empresa {
        font-weight: 700;
        color: #0c4a6e;
        font-size: 8.5pt;
    }
    .exp-fecha {
        font-size: 7.5pt;
        color: #64748b;
        white-space: nowrap;
        text-align: right;
    }
    .edu-line {
        font-size: 8.5pt;
        color: #374151;
        margin-bottom: 4px;
    }
    .edu-line b {
        color: #1e293b;
    }
    .edu-line .inst {
        color: #0c4a6e;
        font-weight: 600;
    }
    .edu-line .anio {
        color: #64748b;
        font-size: 7.5pt;
    }
    .cert-line {
        font-size: 8pt;
        color: #374151;
        margin-bottom: 2px;
    }
    .cert-line td {
        padding: 0 0 2px 0;
    }
    .cert-line .b {
        color: #1e293b; font-weight: 700;
    }
    .footer-note {
        text-align: center;
        font-size: 6.5pt;
        color: #94a3b8;
        padding-top: 8px;
        border-top: 1px solid #e2e8f0;
        margin-top: 10px;
    }
</style>
</head>
<body>
<table class="layout" cellpadding="0" cellspacing="0">
<tr>

<!-- SIDEBAR -->
<td class="sidebar">
    <div class="side-name">' . $nombre . '</div>
    <div class="side-title">' . $titulo . '</div>

    <div class="side-section">
        <div class="side-head">Contacto</div>
        <div class="side-text">
            <div class="ci"><span class="cl">Email</span><br>' . $email . '</div>
            <div class="ci"><span class="cl">Especialidad</span><br>' . $especialidad . '</div>
            ' . ($idiomas ? '<div class="ci"><span class="cl">Idiomas</span><br>' . $idiomas . '</div>' : '') . '
            ' . ($linkedin ? '<div class="ci"><span class="cl">LinkedIn</span><br><span style="font-size:6.5pt;word-break:break-all;">' . $linkedin . '</span></div>' : '') . '
        </div>
    </div>

    ' . (!empty($habilidades_limpias) ? '
    <div class="side-section">
        <div class="side-head">Habilidades T&#233;cnicas</div>
        <div class="side-text">' . implode('', array_map(function($s) {
            $s = trim(htmlspecialchars($s));
            return $s ? '<span class="side-skill">' . $s . '</span> ' : '';
        }, $habilidades_limpias)) . '</div>
    </div>' : '') . '

    ' . ($idiomas ? '
    <div class="side-section">
        <div class="side-head">Idiomas</div>
        <div class="side-text">' . $idiomas . '</div>
    </div>' : '') . '

    <div style="margin-top:20px;font-size:6pt;color:rgba(255,255,255,.3);text-align:center;border-top:1px solid rgba(255,255,255,.08);padding-top:10px;">
        Generado por TalentTrack<br>TECNO SUR S.A.
    </div>
</td>

<!-- MAIN CONTENT -->
<td class="main">
    <div class="main-title">' . $nombre . '</div>
    <div class="main-subtitle">' . $titulo . '</div>
    <div class="accent-bar"></div>';

if ($resumen) {
    $html .= '
    <div class="sec">
        <div class="sec-title">Resumen Profesional</div>
        <div class="sec-body">' . $resumen . '</div>
    </div>';
}

$has_exp = $exp1_puesto || $exp2_puesto;
if ($has_exp) {
    $html .= '
    <div class="sec">
        <div class="sec-title">Experiencia Laboral</div>
        <table cellpadding="0" cellspacing="0" style="width:100%;">';

    if ($exp1_puesto) {
        $html .= '
        <tr>
            <td style="padding:0 0 2px 0;"><span class="exp-title">' . $exp1_puesto . '</span> <span class="exp-empresa">| ' . $exp1_empresa . '</span></td>
            <td class="exp-fecha">' . $exp1_inicio . ' &ndash; ' . $exp1_fin . '</td>
        </tr>';
        if ($exp1_logros) {
            $html .= '<tr><td colspan="2" style="padding:2px 0 8px 0;"><table>' . formatearLogros($exp1_logros) . '</table></td></tr>';
        }
    }

    if ($exp2_puesto) {
        $html .= '
        <tr>
            <td style="padding:0 0 2px 0;"><span class="exp-title">' . $exp2_puesto . '</span> <span class="exp-empresa">| ' . $exp2_empresa . '</span></td>
            <td class="exp-fecha">' . $exp2_inicio . ' &ndash; ' . $exp2_fin . '</td>
        </tr>';
        if ($exp2_logros) {
            $html .= '<tr><td colspan="2" style="padding:2px 0 8px 0;"><table>' . formatearLogros($exp2_logros) . '</table></td></tr>';
        }
    }

    $html .= '</table></div>';
}

$has_edu = $edu1_titulo || $edu2_titulo;
if ($has_edu) {
    $html .= '
    <div class="sec">
        <div class="sec-title">Formaci&#243;n Acad&#233;mica</div>';

    if ($edu1_titulo) {
        $html .= '
        <div class="edu-line"><b>' . $edu1_titulo . '</b> <span class="inst">' . ($edu1_institucion ? '&mdash; ' . $edu1_institucion : '') . '</span> <span class="anio">' . ($edu1_anio ? '(' . $edu1_anio . ')' : '') . '</span></div>';
    }

    if ($edu2_titulo) {
        $html .= '
        <div class="edu-line"><b>' . $edu2_titulo . '</b> <span class="inst">' . ($edu2_institucion ? '&mdash; ' . $edu2_institucion : '') . '</span> <span class="anio">' . ($edu2_anio ? '(' . $edu2_anio . ')' : '') . '</span></div>';
    }

    $html .= '</div>';
}

if (!empty($cert_limpias)) {
    $html .= '
    <div class="sec">
        <div class="sec-title">Certificaciones</div>
        <table cellpadding="0" cellspacing="0">';
    foreach ($cert_limpias as $c) {
        $c = htmlspecialchars($c);
        if ($c) $html .= '<tr class="cert-line"><td>&bull; ' . $c . '</td></tr>';
    }
    $html .= '</table></div>';
}

$html .= '
    <div class="footer-note">CV generado por TalentTrack &mdash; TECNO SUR S.A. &mdash; Sistema de Empleabilidad y Desarrollo Profesional</div>
</td>

</tr>
</table>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$filename = 'CV_' . str_replace(' ', '_', $nombre) . '_TECNO_SUR.pdf';

$dompdf->stream($filename, ['Attachment' => true]);
exit;
