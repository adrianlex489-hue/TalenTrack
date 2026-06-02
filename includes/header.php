<?php
if (!isset($ruta_base)) {
    $ruta_base = '../';
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TECNO SUR S.A. - Empleabilidad y Desarrollo Profesional</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="/TalentTrack/public/css/theme.css">
    <?php if (!empty($extra_css)): ?>
    <?= $extra_css ?>
    <?php endif; ?>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .main-sidebar, .main-sidebar .sidebar { transition: width .3s ease-in-out, margin-left .3s ease-in-out !important; }
        .content-wrapper, .main-footer { transition: margin-left .3s ease-in-out !important; }
        .sidebar-collapse .main-sidebar { width: 4.6rem !important; }
        .sidebar-collapse .main-sidebar .brand-text,
        .sidebar-collapse .main-sidebar .nav-sidebar .nav-link p,
        .sidebar-collapse .main-sidebar .user-panel .info,
        .sidebar-collapse .main-sidebar .nav-sidebar .nav-link .right { display: none !important; opacity: 0 !important; width: 0 !important; overflow: hidden !important; }
        .sidebar-collapse .main-sidebar .nav-sidebar .nav-link { padding: 8px !important; display: flex !important; justify-content: center !important; }
        .sidebar-collapse .main-sidebar .nav-icon { margin-right: 0 !important; }
        .sidebar-collapse .main-sidebar .brand-link { justify-content: center !important; padding: 10px !important; }
        .sidebar-collapse .main-sidebar .user-panel { justify-content: center !important; }
        .sidebar-collapse .content-wrapper, .sidebar-collapse .main-footer { margin-left: 4.6rem !important; }
        /* ── Modal fix: evitar stacking context de AdminLTE ── */
        .modal { overflow-y: auto !important; z-index: 2010 !important; }
        .modal-dialog { margin: 1.75rem auto !important; }
        .modal-backdrop { z-index: 2000 !important; background: #000 !important; }
        .modal-backdrop.show { opacity: .75 !important; }
        html { overflow-y: scroll !important; }
        body.modal-open { overflow: hidden !important; padding-right: 0 !important; }
        /* Romper stacking contexts de AdminLTE que atrapan el backdrop */
        .content-wrapper { overflow: visible !important; height: auto !important; min-height: 0 !important; transform: none !important; filter: none !important; }
        .wrapper { overflow: visible !important; transform: none !important; filter: none !important; }
        .main-sidebar { z-index: 1038 !important; }
        .main-header { border-bottom: 3px solid #0c4a6e; z-index: 1039 !important; }
        .wrapper { display: flex; flex-direction: column; min-height: 100vh; }
        .main-footer { position: relative !important; bottom: auto !important; z-index: 100; }
        .main-header .nav-link[data-widget="pushmenu"] { font-size: 1.1rem; color: #495057; transition: color .2s; }
        .main-header .nav-link[data-widget="pushmenu"]:hover { color: #0ea5e9; }
        .bg-success, .badge-success { background-color: #0c4a6e !important; }
        .btn-success { background-color: #0c4a6e !important; border-color: #0c4a6e !important; }
        .btn-success:hover { background-color: #0ea5e9 !important; border-color: #0ea5e9 !important; }
        a { color: #0c4a6e; } a:hover { color: #0ea5e9; }
    </style>
    <script>(function(){var t=localStorage.getItem('tec_sur_theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>
</head>
<body class="hold-transition sidebar-mini layout-fixed skin-blue-light">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
    </nav>
    <?php include __DIR__ . '/sidebar.php'; ?>
