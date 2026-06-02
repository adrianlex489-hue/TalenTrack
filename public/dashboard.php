<?php
require_once '../conf/verificar_acceso.php';
require_once '../conf/database.php';
verificar_acceso();

$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$nombre = $_SESSION['nombre_completo'] ?? '';
$especialidad = $_SESSION['especialidad'] ?? '';

$orden = ordenModulos();
$modulos_base = modulosLista();
$modulos = [];
foreach ($orden as $key => $pos) {
    $m = $modulos_base[$key];
    $m['url'] = moduloUrl($key);
    $modulos[$key] = $m;
}
$pg = preguntasGuia();

$progresos = [];
try {
    $st = $conexion->prepare("SELECT modulo, completado, fecha_completado FROM progreso_modulo WHERE id_usuario = ?");
    $st->execute([$id_usuario]);
    while ($r = $st->fetch()) {
        $progresos[$r['modulo']] = $r;
    }
} catch (PDOException $e) {}

$completados = 0;
foreach ($modulos as $key => $m) {
    if (isset($progresos[$key]) && $progresos[$key]['completado']) $completados++;
}
$total_modulos = count($modulos);
$porcentaje = $total_modulos > 0 ? round(($completados / $total_modulos) * 100) : 0;

$dias_es = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
$meses_es = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$fecha_es = $dias_es[date('w')].', '.date('d').' de '.$meses_es[(int)date('n')].' de '.date('Y');
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard | TECNO SUR S.A.</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
<link rel="stylesheet" href="/TalentTrack/public/css/theme.css">
<style>
:root,[data-theme="dark"]{
  --bg:#0b0f1a;--bg2:#111827;--bg3:#1a2235;--bg4:#1e2a3a;
  --card:#111827;--card2:#1a2235;
  --border:rgba(255,255,255,.07);--border2:rgba(255,255,255,.13);
  --text1:#f1f5f9;--text2:#94a3b8;--text3:#64748b;--text4:#475569;
  --shadow:0 4px 24px rgba(0,0,0,.5);--shadow2:0 12px 48px rgba(0,0,0,.6);
  --accent:#0ea5e9;--accent-g:linear-gradient(135deg,#0c4a6e,#0ea5e9);
  --hero-bg:linear-gradient(135deg,#0b0f1a 0%,#111827 100%);
}
[data-theme="light"]{
  --bg:#f0f4f8;--bg2:#ffffff;--bg3:#f8fafc;--bg4:#f1f5f9;
  --card:#ffffff;--card2:#f8fafc;
  --border:rgba(0,0,0,.08);--border2:rgba(0,0,0,.14);
  --text1:#0f172a;--text2:#475569;--text3:#94a3b8;--text4:#cbd5e1;
  --shadow:0 2px 12px rgba(0,0,0,.08);--shadow2:0 8px 32px rgba(0,0,0,.12);
  --accent:#0ea5e9;--accent-g:linear-gradient(135deg,#0c4a6e,#0ea5e9);
  --hero-bg:linear-gradient(135deg,#f0f4f8 0%,#e2e8f0 100%);
}
*{box-sizing:border-box;transition:background-color .25s,border-color .25s,color .15s;}
.main-sidebar,.main-sidebar .sidebar{transition:width .3s ease-in-out,margin-left .3s ease-in-out!important}
.content-wrapper,.main-footer{transition:margin-left .3s ease-in-out!important}
.sidebar-collapse .main-sidebar{width:4.6rem!important}
.sidebar-collapse .main-sidebar .brand-text,.sidebar-collapse .main-sidebar .nav-sidebar .nav-link p,.sidebar-collapse .main-sidebar .user-panel .info,.sidebar-collapse .main-sidebar .nav-sidebar .nav-link .right{display:none!important;opacity:0!important;width:0!important;overflow:hidden!important}
.sidebar-collapse .main-sidebar .nav-sidebar .nav-link{padding:8px!important;display:flex!important;justify-content:center!important}
.sidebar-collapse .main-sidebar .nav-icon{margin-right:0!important}
.sidebar-collapse .main-sidebar .brand-link{justify-content:center!important;padding:10px!important}
.sidebar-collapse .main-sidebar .user-panel{justify-content:center!important}
.sidebar-collapse .content-wrapper,.sidebar-collapse .main-footer{margin-left:4.6rem!important}
.main-sidebar{z-index:1038!important}
.main-header{z-index:1039!important}
.wrapper{display:flex;flex-direction:column;min-height:100vh}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text1);min-height:100vh;}
.content-wrapper{background:var(--bg)!important;}
.main-footer{background:var(--bg2)!important;border-top:1px solid var(--border)!important;color:var(--text3)!important;}
.main-header{background:var(--bg2)!important;border-bottom:1px solid var(--border)!important;box-shadow:var(--shadow)!important;}
.main-header .nav-link{color:var(--text2)!important;}
.theme-btn{width:36px;height:36px;border-radius:10px;border:1px solid var(--border2);background:var(--bg3);color:var(--text2);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.9rem;transition:all .2s;}
.theme-btn:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
.page-hdr{background:var(--bg2);border-bottom:1px solid var(--border);padding:16px 28px;position:relative;overflow:hidden;}

.progress-ring{width:120px;height:120px;position:relative;margin:0 auto;}
.progress-ring svg{transform:rotate(-90deg);}
.progress-ring .bg{fill:none;stroke:var(--border2);stroke-width:8;}
.progress-ring .fg{fill:none;stroke:var(--accent);stroke-width:8;stroke-linecap:round;stroke-dasharray:339.292;stroke-dashoffset:339.292;transition:stroke-dashoffset 1s ease;}
.progress-ring .pct{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;}
.progress-ring .pct .num{font-size:2rem;font-weight:900;color:var(--accent);line-height:1;}
.progress-ring .pct .lbl{font-size:.65rem;color:var(--text3);font-weight:600;text-transform:uppercase;letter-spacing:.5px;}
.welcome-banner{background:linear-gradient(135deg,#0c4a6e,#0ea5e9);border-radius:16px;padding:28px 32px;color:#fff;position:relative;overflow:hidden;margin-bottom:24px;}
.welcome-banner::before{content:'';position:absolute;top:-60px;right:-60px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.06);}
.welcome-banner h3{font-size:1.5rem;font-weight:800;margin:0 0 4px;}
.welcome-banner p{margin:0;opacity:.85;font-size:.9rem;}
.stats-row{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin-bottom:24px;}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:16px 18px;display:flex;align-items:center;gap:14px;}
.stat-card .sc-icon{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1rem;}
.stat-card .sc-val{font-size:1.5rem;font-weight:800;line-height:1;color:var(--text1);}
.stat-card .sc-lbl{font-size:.7rem;color:var(--text2);margin-top:2px;}
.sec-lbl{font-size:.63rem;font-weight:700;text-transform:uppercase;letter-spacing:1.6px;color:var(--text3);margin-bottom:14px;display:flex;align-items:center;gap:10px;}
.sec-lbl::after{content:'';flex:1;height:1px;background:var(--border);}
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed skin-blue-light">
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-dark">
  <ul class="navbar-nav">
    <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
  </ul>
  <ul class="navbar-nav ml-auto align-items-center" style="gap:8px;padding-right:8px;">
    <li class="nav-item">
      <button class="theme-btn" id="themeToggle" title="Cambiar tema"><i class="fas fa-moon" id="themeIcon"></i></button>
    </li>
    <li class="nav-item dropdown">
      <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#" style="gap:8px;">
        <div style="width:34px;height:34px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 10px rgba(14,165,233,.4);">
          <i class="fas fa-user" style="color:#fff;font-size:.72rem;"></i>
        </div>
        <div class="d-none d-lg-block" style="line-height:1.25;max-width:220px;">
          <div style="font-size:.78rem;font-weight:700;color:var(--text1);word-break:break-word;"><?= htmlspecialchars($nombre) ?></div>
          <div style="font-size:.65rem;color:var(--text3);">Participante</div>
        </div>
      </a>
      <div class="dropdown-menu dropdown-menu-right" style="background:var(--bg2);border:1px solid var(--border2);border-radius:12px;box-shadow:var(--shadow2);min-width:240px;padding:8px;">
        <div style="padding:8px 12px 10px;border-bottom:1px solid var(--border);margin-bottom:6px;">
          <div style="font-size:.82rem;font-weight:700;color:var(--text1);"><?= htmlspecialchars($nombre) ?></div>
          <div style="font-size:.7rem;color:var(--text3);"><?= htmlspecialchars($especialidad ?: 'Participante') ?></div>
        </div>
        <a href="logout.php" class="dropdown-item" style="color:#f87171;font-size:.82rem;border-radius:8px;padding:8px 12px;"><i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión</a>
      </div>
    </li>
  </ul>
</nav>

<?php include '../includes/sidebar.php'; ?>
<div class="content-wrapper">
  <div class="page-hdr">
    <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:12px;position:relative;z-index:1;">
      <div class="d-flex align-items-center" style="gap:14px;">
        <div style="width:48px;height:48px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);border-radius:13px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(14,165,233,.35);flex-shrink:0;">
          <i class="fas fa-tachometer-alt" style="color:#fff;font-size:1.15rem;"></i>
        </div>
        <div>
          <h5 style="margin:0;font-weight:800;font-size:1.05rem;color:var(--text1);letter-spacing:-.3px;">Panel de Progreso</h5>
          <div style="font-size:.72rem;color:var(--text2);margin-top:3px;display:flex;align-items:center;gap:7px;">
            <span style="width:7px;height:7px;background:#0ea5e9;border-radius:50%;display:inline-block;box-shadow:0 0 6px #0ea5e9;flex-shrink:0;"></span>
            <?= htmlspecialchars($nombre) ?> &mdash; <?= $fecha_es ?>
          </div>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:8px;">
        <div style="font-size:.8rem;color:var(--text2);display:flex;align-items:center;gap:6px;background:var(--bg3);padding:6px 14px;border-radius:20px;border:1px solid var(--border);">
          <i class="fas fa-clock" style="color:var(--accent);"></i>
          <span id="reloj-header" style="font-family:monospace;font-weight:700;color:var(--text1);"><?= date('H:i:s') ?></span>
        </div>
      </div>
    </div>
  </div>

  <div style="padding:24px 28px;">
    <div class="welcome-banner">
      <h3><i class="fas fa-hand-wave mr-2"></i>¡Bienvenido(a), <?= htmlspecialchars(explode(' ', $nombre)[0]) ?>!</h3>
      <p>Completa los 7 módulos del programa para fortalecer tu empleabilidad y construir tu marca profesional en TECNO SUR S.A.</p>
    </div>

    <div class="stats-row">
      <div class="stat-card">
        <div class="sc-icon" style="background:rgba(14,165,233,.12);color:#38bdf8;"><i class="fas fa-clipboard-check"></i></div>
        <div><div class="sc-val"><?= $completados ?>/<?= $total_modulos ?></div><div class="sc-lbl">Módulos completados</div></div>
      </div>
      <div class="stat-card">
        <div class="sc-icon" style="background:rgba(16,185,129,.12);color:#6ee7b7;"><i class="fas fa-percentage"></i></div>
        <div><div class="sc-val"><?= $porcentaje ?>%</div><div class="sc-lbl">Progreso total</div></div>
      </div>
      <div class="stat-card">
        <div class="sc-icon" style="background:rgba(245,158,11,.12);color:#fcd34d;"><i class="fas fa-clock"></i></div>
        <div><div class="sc-val"><?= $total_modulos - $completados ?></div><div class="sc-lbl">Pendientes</div></div>
      </div>
      <div class="stat-card">
        <div class="sc-icon" style="background:rgba(139,92,246,.12);color:#a5b4fc;"><i class="fas fa-road"></i></div>
        <div><div class="sc-val">3</div><div class="sc-lbl">Años de proyección</div></div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-lg-4 mb-3">
        <div class="card" style="background:var(--card);border:1px solid var(--border);border-radius:16px;height:100%;">
          <div class="card-body d-flex flex-column align-items-center justify-content-center" style="padding:24px;">
            <div class="progress-ring">
              <svg width="120" height="120" viewBox="0 0 120 120">
                <circle class="bg" cx="60" cy="60" r="54"/>
                <circle class="fg" id="progressCircle" cx="60" cy="60" r="54" style="stroke-dashoffset:<?= 339.292 - ($porcentaje / 100) * 339.292 ?>;"/>
              </svg>
              <div class="pct">
                <div class="num"><?= $porcentaje ?>%</div>
                <div class="lbl">Completado</div>
              </div>
            </div>
            <h6 style="margin:14px 0 0;font-weight:700;color:var(--text1);font-size:.9rem;">Programa de Empleabilidad</h6>
            <p style="font-size:.75rem;color:var(--text2);text-align:center;margin:4px 0 0;">Fortalecimiento de marca profesional y plan de carrera</p>
          </div>
        </div>
      </div>
      <div class="col-lg-8 mb-3">
        <div class="card" style="background:var(--card);border:1px solid var(--border);border-radius:16px;height:100%;">
          <div class="card-header" style="background:transparent;border-bottom:1px solid var(--border);padding:14px 18px;">
            <h6 style="margin:0;font-size:.83rem;font-weight:700;color:var(--text1);display:flex;align-items:center;gap:8px;"><span style="width:26px;height:26px;border-radius:7px;background:rgba(14,165,233,.12);display:flex;align-items:center;justify-content:center;font-size:.75rem;color:#38bdf8;"><i class="fas fa-tasks"></i></span>Ruta de Aprendizaje</h6>
          </div>
          <div style="padding:16px 18px;">
            <div style="display:flex;flex-direction:column;gap:10px;">
              <?php $stepNum = 1; foreach ($modulos as $key => $m):
                $completado = isset($progresos[$key]) && $progresos[$key]['completado'];
                $bloqueado = moduloBloqueado($conexion, $id_usuario, $key);
                $ant_key = $bloqueado ? moduloAnterior($key) : null;
                $ant_label = $ant_key ? ($modulos[$ant_key]['label'] ?? $ant_key) : '';
              ?>
              <a href="<?= $bloqueado ? 'javascript:void(0)' : $m['url'] ?>" style="display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:10px;background:var(--bg3);border:1px solid var(--border);text-decoration:none;transition:background .2s,border-color .2s;<?= $bloqueado ? 'opacity:.5;cursor:pointer;' : '' ?>" <?= !$bloqueado ? 'onmouseover="this.style.borderColor=\'var(--accent)\'" onmouseout="this.style.borderColor=\'\'"' : '' ?> <?php if ($bloqueado): ?>onclick="showBlockedModal('<?= htmlspecialchars($ant_label, ENT_QUOTES) ?>','<?= htmlspecialchars($m['label'], ENT_QUOTES) ?>')"<?php endif; ?>>
                <div style="width:28px;height:28px;border-radius:50%;background:<?= $bloqueado ? 'rgba(100,116,139,.15)' : ($completado ? 'rgba(16,185,129,.2)' : 'rgba(245,158,11,.2)') ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.7rem;font-weight:800;color:<?= $bloqueado ? '#94a3b8' : ($completado ? '#6ee7b7' : '#fcd34d') ?>;"><?= $bloqueado ? '<i class="fas fa-lock"></i>' : ($completado ? '<i class="fas fa-check"></i>' : $stepNum) ?></div>
                <div style="flex:1;min-width:0;">
                  <div style="font-size:.82rem;font-weight:700;color:var(--text1);"><?= $m['label'] ?></div>
                  <div style="font-size:.7rem;color:var(--text2);"><?= $m['desc'] ?></div>
                </div>
                <div style="font-size:.7rem;font-weight:600;color:<?= $bloqueado ? '#94a3b8' : ($completado ? '#6ee7b7' : '#fcd34d') ?>;flex-shrink:0;"><?= $bloqueado ? 'Bloqueado' : ($completado ? 'Completado' : 'Pendiente') ?></div>
                <i class="fas fa-<?= $bloqueado ? 'lock' : 'chevron-right' ?>" style="color:var(--text3);font-size:.7rem;"></i>
              </a>
              <?php $stepNum++; endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sec-lbl"><span class="sec-dot" style="background:#0ea5e9;width:6px;height:6px;border-radius:50%;flex-shrink:0;"></span>Resumen del Programa</div>

    <?php
    $proximo_key = null; $proximo_label = '¡Todos completados!';
    foreach ($modulos as $k => $m) {
      if (!isset($progresos[$k]) || !$progresos[$k]['completado']) { $proximo_key = $k; $proximo_label = $m['label']; break; }
    }
    $recientes = [];
    foreach ($progresos as $k => $p) {
      if (!empty($p['completado']) && !empty($p['fecha_completado'])) {
        $mx = $modulos[$k] ?? [];
        $recientes[] = ['key'=>$k,'label'=>($mx['label']??$k),'icon'=>($mx['icon']??'fas fa-circle'),'color'=>($mx['color']??'blue'),'fecha'=>$p['fecha_completado']];
      }
    }
    usort($recientes, function($a,$b){return strtotime($b['fecha'])-strtotime($a['fecha']);});
    $recientes = array_slice($recientes, 0, 4);
    $mc = ['teal'=>'#14b8a6','blue'=>'#0ea5e9','purple'=>'#a855f7','cyan'=>'#06b6d4','green'=>'#10b981','orange'=>'#f97316','indigo'=>'#6366f1'];
    ?>

    <div class="row mb-4">
      <div class="col-lg-7 mb-3">
        <div class="card" style="background:var(--card);border:1px solid var(--border);border-radius:16px;height:100%;">
          <div class="card-header" style="background:transparent;border-bottom:1px solid var(--border);padding:14px 18px;">
            <h6 style="margin:0;font-size:.83rem;font-weight:700;color:var(--text1);display:flex;align-items:center;gap:8px;">
              <span style="width:26px;height:26px;border-radius:7px;background:rgba(16,185,129,.12);display:flex;align-items:center;justify-content:center;font-size:.75rem;color:#34d399;"><i class="fas fa-chart-line"></i></span>
              Progreso por Módulo
            </h6>
          </div>
          <div style="padding:12px 18px 18px;">
            <?php foreach ($modulos as $key => $m):
              $comp = isset($progresos[$key]) && $progresos[$key]['completado'];
              $bloq = moduloBloqueado($conexion, $id_usuario, $key);
              $fecha = $comp && !empty($progresos[$key]['fecha_completado']) ? date('d/m/Y', strtotime($progresos[$key]['fecha_completado'])) : '';
              $c = $mc[$m['color']] ?? '#0ea5e9';
            ?>
            <div style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid var(--border);">
              <div style="width:8px;height:8px;border-radius:50%;flex-shrink:0;background:<?= $comp ? '#10b981' : ($bloq ? '#64748b' : '#f59e0b') ?>;box-shadow:<?= $comp ? '0 0 6px rgba(16,185,129,.5)' : 'none' ?>;"></div>
              <i class="<?= $m['icon'] ?>" style="width:16px;font-size:.8rem;color:<?= $c ?>;flex-shrink:0;text-align:center;"></i>
              <span style="flex:1;font-size:.78rem;font-weight:500;color:var(--text1);"><?= $m['label'] ?></span>
              <span style="font-size:.65rem;font-weight:600;padding:2px 10px;border-radius:99px;background:<?= $comp ? 'rgba(16,185,129,.12)' : ($bloq ? 'rgba(100,116,139,.1)' : 'rgba(245,158,11,.12)') ?>;color:<?= $comp ? '#34d399' : ($bloq ? '#94a3b8' : '#fcd34d') ?>;">
                <?= $comp ? ($fecha ?: 'Completado') : ($bloq ? 'Bloqueado' : 'Pendiente') ?>
              </span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-5 mb-3">
        <div class="card" style="background:var(--card);border:1px solid var(--border);border-radius:16px;height:100%;">
          <div class="card-header" style="background:transparent;border-bottom:1px solid var(--border);padding:14px 18px;">
            <h6 style="margin:0;font-size:.83rem;font-weight:700;color:var(--text1);display:flex;align-items:center;gap:8px;">
              <span style="width:26px;height:26px;border-radius:7px;background:rgba(245,158,11,.12);display:flex;align-items:center;justify-content:center;font-size:.75rem;color:#fcd34d;"><i class="fas fa-bolt"></i></span>
              Actividad Reciente
            </h6>
          </div>
          <div style="padding:12px 18px 18px;">
            <?php if (empty($recientes)): ?>
            <div style="text-align:center;padding:20px 0;color:var(--text3);">
              <div style="font-size:2rem;margin-bottom:8px;opacity:.5;"><i class="fas fa-inbox"></i></div>
              <div style="font-size:.78rem;">Aún no hay actividad reciente</div>
              <div style="font-size:.7rem;margin-top:4px;">Completa tu primer módulo para verlo aquí</div>
            </div>
            <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:12px;">
              <?php foreach ($recientes as $r):
                $c = $mc[$r['color']] ?? '#0ea5e9';
                $dias = floor((time() - strtotime($r['fecha'])) / 86400);
                $hace = $dias === 0 ? 'Hoy' : ($dias === 1 ? 'Ayer' : "Hace $dias días");
              ?>
              <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:32px;height:32px;border-radius:10px;background:<?= $c ?>18;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="<?= $r['icon'] ?>" style="font-size:.75rem;color:<?= $c ?>;"></i></div>
                <div style="flex:1;min-width:0;">
                  <div style="font-size:.78rem;font-weight:600;color:var(--text1);"><?= $r['label'] ?></div>
                  <div style="font-size:.65rem;color:var(--text3);">Completado — <?= $hace ?></div>
                </div>
                <div style="width:8px;height:8px;border-radius:50%;background:#10b981;flex-shrink:0;box-shadow:0 0 6px rgba(16,185,129,.5);"></div>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <hr style="border-color:var(--border);margin:16px 0 12px;">
            <div style="display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:12px;background:linear-gradient(135deg,rgba(14,165,233,.06),rgba(37,99,235,.04));border:1px solid rgba(14,165,233,.15);">
              <div style="width:36px;height:36px;border-radius:10px;background:rgba(14,165,233,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-arrow-right" style="color:#38bdf8;font-size:.8rem;"></i></div>
              <div style="flex:1;">
                <div style="font-size:.7rem;color:var(--text3);font-weight:500;">PRÓXIMO PASO</div>
                <div style="font-size:.8rem;font-weight:700;color:var(--text1);"><?= $proximo_label ?></div>
              </div>
              <?php if ($proximo_key): ?>
              <a href="<?= $modulos[$proximo_key]['url'] ?? '#' ?>" style="font-size:.65rem;font-weight:700;color:var(--accent);text-decoration:none;padding:6px 14px;border-radius:99px;background:rgba(14,165,233,.1);white-space:nowrap;">Ir <i class="fas fa-chevron-right" style="font-size:.55rem;"></i></a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php if (isset($progresos['plan_carrera']) && $progresos['plan_carrera']['completado']): ?>
    <div class="sec-lbl"><span class="sec-dot" style="background:#10b981;"></span>¡Felicidades!</div>
    <div style="background:linear-gradient(135deg,rgba(16,185,129,.08),rgba(16,185,129,.02));border:1px solid rgba(16,185,129,.25);border-radius:14px;padding:20px 24px;display:flex;align-items:center;gap:16px;">
      <div style="width:50px;height:50px;border-radius:14px;background:rgba(16,185,129,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-trophy" style="color:#34d399;font-size:1.3rem;"></i></div>
      <div>
        <div style="font-weight:700;font-size:.95rem;color:#6ee7b7;">Has completado todos los módulos del programa</div>
        <div style="font-size:.82rem;color:var(--text2);margin-top:3px;">Tu marca profesional y plan de carrera están listos para impulsar tu empleabilidad en TECNO SUR S.A. y el mercado laboral.</div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var themeToggle = document.getElementById('themeToggle');
  var themeIcon = document.getElementById('themeIcon');
  var html = document.documentElement;
  var current = localStorage.getItem('tec_sur_theme') || 'dark';
  function applyTheme(t){html.setAttribute('data-theme',t);themeIcon.className=t==='dark'?'fas fa-moon':'fas fa-sun';localStorage.setItem('tec_sur_theme',t);}
  applyTheme(current);
  themeToggle.addEventListener('click',function(){applyTheme(current==='dark'?'light':'dark');current=current==='dark'?'light':'dark';});
  setInterval(function(){var d=new Date();document.getElementById('reloj-header').textContent=String(d.getHours()).padStart(2,'0')+':'+String(d.getMinutes()).padStart(2,'0')+':'+String(d.getSeconds()).padStart(2,'0');},1000);
  <?php if (isset($_SESSION['swal_login'])): ?>
  (function(){
    var nombre = '<?= addslashes($_SESSION['swal_login']['nombre'] ?? '') ?>';
    Swal.fire({icon:'success',title:'¡Bienvenido(a), '+nombre+'!',text:'Has iniciado sesión correctamente en TECNO SUR S.A.',timer:3000,timerProgressBar:true,showConfirmButton:false,background:'var(--bg2)',color:'var(--text1)',customClass:{popup:'swal-popup-themed'}});
  })();
  <?php unset($_SESSION['swal_login']); endif; ?>
  <?php if (isset($_GET['error'])): ?>
  Swal.fire({icon:'error',title:'Acceso denegado',text:'No tienes permiso para acceder a esta sección.',background:'var(--bg2)',color:'var(--text1)'});
  <?php endif; ?>
  <?php if (isset($_SESSION['error_modulo'])): ?>
  (function(){
    var msg = '<?= addslashes($_SESSION['error_modulo']) ?>';
    Swal.fire({icon:'warning',title:'Módulo bloqueado',text:msg,confirmButtonColor:'#0ea5e9',background:'var(--bg2)',color:'var(--text1)'});
  })();
  <?php unset($_SESSION['error_modulo']); endif; ?>
});
</script>
</body>
</html>
