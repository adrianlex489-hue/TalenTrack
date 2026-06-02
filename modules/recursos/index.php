<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();
$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$modulo_actual = 'recursos';
verificarModuloAcceso($conexion, $id_usuario, $modulo_actual);
$pg_arr = preguntasGuia(); $pg = $pg_arr[$modulo_actual] ?? null;
$mensaje = ''; $error = '';

$completado_recursos = checkProgreso($conexion, $id_usuario, 'recursos');
if (!$completado_recursos) {
    marcarCompletado($pdo, $id_usuario, 'recursos');
}

// Datos del usuario
$st = $conexion->prepare("SELECT especialidad FROM usuarios WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$usuario = $st->fetch();
$especialidad = $usuario['especialidad'] ?? '';

// Verificar si completó el autodiagnóstico
$st = $conexion->prepare("SELECT completado FROM autodiagnostico WHERE id_usuario = ? ORDER BY version DESC LIMIT 1");
$st->execute([$id_usuario]);
$autodiag = $st->fetch();
$autodiag_completado = $autodiag && $autodiag['completado'];

// Obtener respuestas del autodiagnóstico para recomendaciones
$respuestas_diag = [];
if ($autodiag_completado) {
    $st = $conexion->prepare("
        SELECT p.categoria, AVG(CAST(r.respuesta AS UNSIGNED)) as promedio
        FROM respuestas_autodiagnostico r
        JOIN preguntas_autodiagnostico p ON r.id_pregunta = p.id_pregunta
        WHERE r.id_usuario = ? AND p.tipo_respuesta = 'escala_1_5'
        GROUP BY p.categoria
    ");
    $st->execute([$id_usuario]);
    while ($row = $st->fetch()) {
        $respuestas_diag[$row['categoria']] = round($row['promedio'], 1);
    }
}

// Mapeo categoría diagnóstico → categoría recurso
$diag_to_recurso = [
    'competencias_tecnicas' => ['reskilling', 'upskilling', 'certificacion'],
    'habilidades_blandas'   => ['habilidades_blandas'],
    'ingles'                => ['ingles'],
    'valores'               => ['marca_personal'],
];

// Categorías con puntaje bajo (≤ 2.5) → recomendadas
$categorias_recomendadas = [];
foreach ($respuestas_diag as $cat => $prom) {
    if ($prom <= 2.5 && isset($diag_to_recurso[$cat])) {
        foreach ($diag_to_recurso[$cat] as $rc) {
            $categorias_recomendadas[] = $rc;
        }
    }
}
$categorias_recomendadas = array_unique($categorias_recomendadas);

$categoria_filtro = $_GET['categoria'] ?? '';
$solo_recomendados = isset($_GET['recomendados']) && $_GET['recomendados'] == '1';

// Verificar y migrar columna carrera si no existe
$tiene_col_carrera = false;
try {
    $check = $conexion->query("SHOW COLUMNS FROM recursos_aprendizaje LIKE 'carrera'");
    $tiene_col_carrera = $check->rowCount() > 0;
    if (!$tiene_col_carrera) {
        $conexion->exec("ALTER TABLE recursos_aprendizaje ADD COLUMN carrera VARCHAR(100) DEFAULT NULL");
        $tiene_col_carrera = true;
    }
} catch (Exception $e) {}

// Construir query de recursos filtrados por carrera del usuario
try {
    if ($tiene_col_carrera) {
        $where = "(carrera IS NULL OR carrera = ?)";
        $params = [$especialidad];
        if ($categoria_filtro) {
            $where .= " AND categoria = ?";
            $params[] = $categoria_filtro;
        }
        if ($solo_recomendados && !empty($categorias_recomendadas)) {
            $placeholders = implode(',', array_fill(0, count($categorias_recomendadas), '?'));
            $where .= " AND categoria IN ($placeholders)";
            $params = array_merge($params, $categorias_recomendadas);
        }
        $st = $conexion->prepare("SELECT * FROM recursos_aprendizaje WHERE $where ORDER BY carrera DESC, fecha_registro DESC");
        $st->execute($params);
    } else {
        // Fallback sin columna carrera
        if ($categoria_filtro) {
            $st = $conexion->prepare("SELECT * FROM recursos_aprendizaje WHERE categoria = ? ORDER BY fecha_registro DESC");
            $st->execute([$categoria_filtro]);
        } else {
            $st = $conexion->prepare("SELECT * FROM recursos_aprendizaje ORDER BY fecha_registro DESC");
            $st->execute();
        }
    }
    $recursos = $st->fetchAll();
} catch (PDOException $e) { $recursos = []; $error = "Error: ".$e->getMessage(); }

// Manejar completar/revertir recurso
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_recurso = (int)($_POST['id_recurso'] ?? 0);
    if (isset($_POST['completar_recurso']) && $id_recurso) {
        try {
            $conexion->prepare("UPDATE recursos_aprendizaje SET completado = 1 WHERE id_recurso = ?")->execute([$id_recurso]);
            $mensaje = "¡Recurso marcado como completado!";
        } catch (PDOException $e) { $error = "Error: ".$e->getMessage(); }
    }
    if (isset($_POST['revertir_recurso']) && $id_recurso) {
        try {
            $conexion->prepare("UPDATE recursos_aprendizaje SET completado = 0 WHERE id_recurso = ?")->execute([$id_recurso]);
            $mensaje = "Progreso revertido.";
        } catch (PDOException $e) { $error = "Error: ".$e->getMessage(); }
    }
    if ($mensaje || $error) {
        // Recargar recursos tras POST
        header("Location: ?".http_build_query(array_filter(['categoria'=>$categoria_filtro,'recomendados'=>$solo_recomendados?'1':''])));
        exit;
    }
}

$categorias = ['reskilling','upskilling','habilidades_blandas','ingles','certificacion','marca_personal'];
$cat_labels = ['reskilling'=>'Reskilling','upskilling'=>'Upskilling','habilidades_blandas'=>'Habilidades Blandas','ingles'=>'Inglés','certificacion'=>'Certificación','marca_personal'=>'Marca Personal'];
$cat_icons  = ['reskilling'=>'fa-sync-alt','upskilling'=>'fa-arrow-up','habilidades_blandas'=>'fa-users','ingles'=>'fa-language','certificacion'=>'fa-certificate','marca_personal'=>'fa-user-tag'];
$cat_bg     = ['reskilling'=>'#3b82f6','upskilling'=>'#10b981','habilidades_blandas'=>'#8b5cf6','ingles'=>'#f59e0b','certificacion'=>'#06b6d4','marca_personal'=>'#ec4899'];

$diag_labels = ['competencias_tecnicas'=>'Competencias Técnicas','habilidades_blandas'=>'Habilidades Blandas','ingles'=>'Inglés Técnico','valores'=>'Valores Profesionales'];
$diag_colors = ['competencias_tecnicas'=>'#3b82f6','habilidades_blandas'=>'#8b5cf6','ingles'=>'#f59e0b','valores'=>'#10b981'];

$ruta_base = '../../';
include_once '../../includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="content-wrapper">
<div class="module-container">

    <div class="hero-card">
        <h3><i class="fas fa-graduation-cap mr-2"></i>Recursos de Aprendizaje</h3>
        <p>Accede a cursos, herramientas y materiales recomendados para fortalecer tus competencias profesionales.</p>
        <?php if ($pg): ?><div class="pregunta-guia"><strong>Apoyo:</strong> <?= htmlspecialchars($pg['texto']) ?></div><?php endif; ?>
    </div>

<?php if ($mensaje): ?>
<div style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#6ee7b7;font-size:.85rem;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#fca5a5;font-size:.85rem;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<?php if (!$autodiag_completado): ?>
<!-- Módulo bloqueado hasta completar autodiagnóstico -->
<div class="locked-card">
    <i class="fas fa-lock"></i>
    <h5>Completa tu Autodiagnóstico primero</h5>
    <p>Los recursos de aprendizaje se desbloquean una vez que termines el autodiagnóstico. Así podremos recomendarte cursos y materiales específicos según tus resultados y tu carrera.</p>
    <a href="../autodiagnostico/" class="quiz-btn" style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);color:#fff;border:none;padding:12px 28px;border-radius:12px;font-weight:700;font-size:.9rem;text-decoration:none;">
        <i class="fas fa-clipboard-list"></i> Ir al Autodiagnóstico
    </a>
</div>

<?php else: ?>

<?php if (!empty($respuestas_diag)): ?>
<!-- Panel de resultados del autodiagnóstico -->
<div class="diag-score-card">
    <h6><i class="fas fa-chart-bar mr-1"></i> Tus resultados del autodiagnóstico</h6>
    <?php foreach ($respuestas_diag as $cat => $prom): 
        $pct = ($prom / 5) * 100;
        $color = $prom >= 4 ? '#10b981' : ($prom >= 3 ? '#f59e0b' : '#ef4444');
    ?>
    <div class="score-bar-row">
        <div class="score-bar-label"><?= $diag_labels[$cat] ?? $cat ?></div>
        <div class="score-bar-track">
            <div class="score-bar-fill" style="width:<?= $pct ?>%;background:<?= $color ?>;"></div>
        </div>
        <div class="score-val" style="color:<?= $color ?>;"><?= $prom ?></div>
    </div>
    <?php endforeach; ?>
    <?php if (!empty($categorias_recomendadas)): ?>
    <div style="margin-top:10px;padding-top:10px;border-top:1px solid var(--border);font-size:.75rem;color:var(--text2);">
        <i class="fas fa-lightbulb" style="color:#f59e0b;"></i>
        Tienes áreas con puntaje bajo — te recomendamos los recursos marcados con <span class="badge-recomendado"><i class="fas fa-star"></i> Recomendado</span>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Filtros -->
<div class="cat-filter">
    <a href="?" class="<?= !$categoria_filtro && !$solo_recomendados ? 'active' : '' ?>"><i class="fas fa-th-list"></i> Todos</a>
    <?php if (!empty($categorias_recomendadas)): ?>
    <a href="?recomendados=1" class="recomendado-btn <?= $solo_recomendados ? 'active' : '' ?>"><i class="fas fa-star"></i> Recomendados para ti</a>
    <?php endif; ?>
    <?php foreach ($categorias as $cat): ?>
    <a href="?categoria=<?= $cat ?>" class="<?= $categoria_filtro===$cat?'active':''?>"><i class="fas <?= $cat_icons[$cat] ?>"></i> <?= $cat_labels[$cat] ?></a>
    <?php endforeach; ?>
</div>

<?php if (count($recursos) === 0): ?>
<div style="text-align:center;padding:40px;color:var(--text2);background:var(--card);border:1px solid var(--border);border-radius:16px;">
    <i class="fas fa-search" style="font-size:2rem;opacity:.4;margin-bottom:10px;display:block;"></i>
    <p style="font-size:.9rem;">No hay recursos en esta categoría para tu carrera.</p>
</div>
<?php else: ?>
<?php foreach ($recursos as $r): 
    $es_recomendado = in_array($r['categoria'], $categorias_recomendadas);
?>
<div class="resource-card <?= $r['completado']?'completed':'' ?> <?= $es_recomendado?'recomendado':'' ?>">
    <div class="r-icon" style="background:<?= ($cat_bg[$r['categoria']]??'#6b7280') ?>15;color:<?= $cat_bg[$r['categoria']]??'#6b7280' ?>;"><i class="fas <?= $cat_icons[$r['categoria']]??'fa-book' ?>"></i></div>
    <div class="r-body">
        <div class="r-title"><?= htmlspecialchars($r['titulo']) ?></div>
        <div class="r-desc"><?= htmlspecialchars($r['descripcion']??'') ?></div>
        <div class="r-meta">
            <?php if ($r['tipo']): ?><span class="badge badge-secondary" style="font-size:.65rem;"><?= ucfirst($r['tipo']) ?></span><?php endif; ?>
            <span style="font-size:.68rem;color:var(--text2);text-transform:capitalize;"><?= $cat_labels[$r['categoria']]??$r['categoria'] ?></span>
            <?php if ($es_recomendado && !$r['completado']): ?>
            <span class="badge-recomendado"><i class="fas fa-star"></i> Recomendado</span>
            <?php endif; ?>
            <?php if ($r['url']): ?>
            <a href="<?= htmlspecialchars($r['url']) ?>" target="_blank" class="btn-sm-link"><i class="fas fa-external-link-alt"></i> Abrir</a>
            <?php endif; ?>
            <?php if (!$r['completado']): ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id_recurso" value="<?= $r['id_recurso'] ?>">
                <button type="submit" name="completar_recurso" class="btn-sm-link" style="border-color:rgba(16,185,129,.3);color:#10b981;"><i class="fas fa-check"></i> Completar</button>
            </form>
            <?php else: ?>
            <span style="font-size:.7rem;color:#10b981;font-weight:600;"><i class="fas fa-check-circle"></i> Completado</span>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id_recurso" value="<?= $r['id_recurso'] ?>">
                <button type="submit" name="revertir_recurso" class="btn-sm-link"><i class="fas fa-undo"></i> Revertir</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php endif; // fin autodiag_completado ?>

</div>
</div>
<?php if ($mensaje): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'success',title:'Guardado',text:'Los cambios se han registrado correctamente.',timer:4000,timerProgressBar:true,showConfirmButton:true,confirmButtonColor:'#0ea5e9',background:'var(--bg2)',color:'var(--text1)'})});</script>
<?php endif; ?>
<?php include_once '../../includes/footer.php'; ?>
