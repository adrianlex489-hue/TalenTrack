<?php
$id_usuario_actual = $_SESSION['id_usuario'] ?? 0;
$nombre_completo   = $_SESSION['nombre_completo'] ?? 'Usuario';
$url_actual = $_SERVER['REQUEST_URI'] ?? '';

if (!function_exists('esActivo')) {
    function esActivo(string $ruta, string $url): string {
        $url_limpia = strtok($url, '?');
        return (substr($url_limpia, -strlen($ruta)) === $ruta || strpos($url_limpia, $ruta) !== false) ? 'active' : '';
    }
}
if (!function_exists('menuAbierto')) {
    function menuAbierto(array $rutas, string $url): string {
        $url_limpia = strtok($url, '?');
        foreach ($rutas as $ruta) {
            if (strpos($url_limpia, $ruta) !== false) return 'menu-open';
        }
        return '';
    }
}
if (!function_exists('padreActivo')) {
    function padreActivo(array $rutas, string $url): string {
        $url_limpia = strtok($url, '?');
        foreach ($rutas as $ruta) {
            if (strpos($url_limpia, $ruta) !== false) return 'active';
        }
        return '';
    }
}
require_once __DIR__ . '/../conf/database.php';
?>
<aside class="main-sidebar elevation-4">
    <a href="/TalentTrack/public/dashboard.php" class="brand-link" style="display:flex;align-items:center;padding:8px 14px;gap:10px;">
        <img src="/TalentTrack/logo.png" alt="TECNO SUR" style="width:48px;height:48px;border-radius:10px;flex-shrink:0;object-fit:contain;">
        <span class="brand-text font-weight-bold" style="color:#fff;font-size:.88rem;letter-spacing:.3px;line-height:1.3;">
            TECNO SUR<br><span style="font-weight:300;font-size:.75rem;opacity:.8;letter-spacing:.5px;">Empleabilidad Profesional</span>
        </span>
    </a>
    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image" style="flex-shrink:0;">
                <div style="width:32px;height:32px;background:#0ea5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-user text-white" style="font-size:.8rem;"></i>
                </div>
            </div>
            <div class="info" style="min-width:0;overflow:hidden;padding-left:8px;">
                <a href="#" class="d-block font-weight-bold" title="<?= htmlspecialchars($nombre_completo) ?>" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:.78rem;line-height:1.3;color:#e0f2fe!important;">
                    <?= htmlspecialchars($nombre_completo) ?>
                </a>
                <small style="color:#7dd3fc;font-size:.72rem;">Participante</small>
            </div>
        </div>
        <nav class="mt-1">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="/TalentTrack/public/dashboard.php" class="nav-link <?= esActivo('dashboard.php', $url_actual) ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <?php
                $orden = ordenModulos();
                $modos = modulosLista();
                try {
                    $st = $pdo->prepare("SELECT modulo, completado FROM progreso_modulo WHERE id_usuario = ?");
                    $st->execute([$id_usuario_actual]);
                    $prog_side = [];
                    while ($r = $st->fetch()) $prog_side[$r['modulo']] = $r['completado'];
                } catch (PDOException $e) { $prog_side = []; }
                foreach ($orden as $key => $pos):
                    $m = $modos[$key];
                    $completado = isset($prog_side[$key]) && $prog_side[$key];
                    $bloqueado = moduloBloqueado($pdo, $id_usuario_actual, $key);
                    $ant_key = $bloqueado ? moduloAnterior($key) : null;
                    $ant_label = $ant_key ? ($modos[$ant_key]['label'] ?? $ant_key) : '';
                ?>
                <li class="nav-item">
                    <a href="<?= $bloqueado ? 'javascript:void(0)' : moduloUrl($key) ?>" class="nav-link <?= esActivo('/'.$key.'/', $url_actual) ?> <?= $bloqueado ? 'disabled-link' : '' ?>" title="<?= $bloqueado ? 'Completa «'.htmlspecialchars($ant_label).'» primero' : $m['label'] ?>" <?php if ($bloqueado): ?>onclick="showBlockedModal('<?= htmlspecialchars($ant_label, ENT_QUOTES) ?>','<?= htmlspecialchars($m['label'], ENT_QUOTES) ?>')"<?php endif; ?>>
                        <i class="nav-icon <?= $m['icon'] ?>"></i>
                        <p><?= $m['label'] ?> <?php if ($completado): ?><i class="fas fa-check-circle ml-1" style="color:#6ee7b7;font-size:.7rem;"></i><?php elseif ($bloqueado): ?><i class="fas fa-lock ml-1" style="color:#94a3b8;font-size:.65rem;"></i><?php endif; ?></p>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</aside>

<style>
    .main-sidebar, .main-sidebar .sidebar { background: linear-gradient(180deg, #0b1a2e 0%, #0c4a6e 100%) !important; }
    .main-sidebar { position: fixed !important; top: 0; left: 0; bottom: 0; width: 250px !important; height: 100vh !important; overflow-y: auto; overflow-x: hidden; z-index: 1035; scrollbar-width: none; -ms-overflow-style: none; transition: width .3s ease-in-out, margin-left .3s ease-in-out !important; }
    .main-sidebar::-webkit-scrollbar { display: none; }
    .brand-link { background: rgba(0,0,0,0.3) !important; border-bottom: 1px solid rgba(255,255,255,0.08) !important; }
    .user-panel { border-bottom: 1px solid rgba(255,255,255,0.08) !important; }
    .user-panel .info { min-width: 0; overflow: hidden; }
    .user-panel .info a { color: #e0f2fe !important; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; }
    .main-sidebar .nav-sidebar .nav-link { color: #bae6fd !important; border-radius: 6px; margin: 2px 8px; transition: all .2s; padding: 8px 10px; }
    .main-sidebar .nav-sidebar .nav-link:hover, .main-sidebar .nav-sidebar .nav-link.active { background: #0ea5e9 !important; color: #fff !important; }
    .main-sidebar .nav-sidebar .nav-icon { width: 20px; color: #7dd3fc !important; margin-right: 8px; }
    .main-sidebar .nav-link:hover .nav-icon, .main-sidebar .nav-link.active .nav-icon { color: #fff !important; }
    .main-sidebar .nav-sidebar .nav-link p { color: inherit; font-weight: 600; font-size: .9rem; }
    .sidebar-collapse .main-sidebar .nav-sidebar .nav-link p,
    .sidebar-collapse .main-sidebar .nav-sidebar .nav-link .right,
    .sidebar-collapse .main-sidebar .user-panel .info,
    .sidebar-collapse .main-sidebar .brand-text { display: none !important; }
    .sidebar-collapse .main-sidebar .nav-sidebar .nav-link { padding: 8px !important; display: flex !important; justify-content: center !important; }
    .sidebar-collapse .main-sidebar .nav-icon { margin-right: 0 !important; }
    .nav-sidebar .nav-link.disabled-link { opacity: .5; cursor: pointer; }
    .nav-sidebar .nav-link.disabled-link:hover { background: rgba(14,165,233,.15) !important; color: #bae6fd !important; }
</style>
