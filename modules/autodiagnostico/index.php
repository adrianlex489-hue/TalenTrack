<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();

$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$modulo_actual = 'autodiagnostico';
$mensaje = '';
$error = '';
$pg_array = preguntasGuia();
$pg = $pg_array[$modulo_actual] ?? null;

$st = $conexion->prepare("SELECT especialidad FROM usuarios WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$usuario = $st->fetch();
$especialidad = $usuario['especialidad'] ?? '';

$st = $conexion->prepare("SELECT * FROM preguntas_autodiagnostico WHERE carrera = ? ORDER BY orden, id_pregunta");
$st->execute([$especialidad]);
$preguntas = $st->fetchAll();

$st = $conexion->prepare("SELECT id_pregunta, respuesta FROM respuestas_autodiagnostico WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$respuestas_existentes = [];
while ($r = $st->fetch()) {
    $respuestas_existentes[$r['id_pregunta']] = $r['respuesta'];
}

$st = $conexion->prepare("SELECT * FROM autodiagnostico WHERE id_usuario = ? ORDER BY version DESC LIMIT 1");
$st->execute([$id_usuario]);
$autodiag = $st->fetch();
$modulo_completado = $autodiag && $autodiag['completado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_autodiag'])) {
    try {
        $conexion->beginTransaction();
        foreach ($preguntas as $p) {
            $preg_id = $p['id_pregunta'];
            $respuesta = $_POST["pregunta_$preg_id"] ?? '';
            $st = $conexion->prepare("INSERT INTO respuestas_autodiagnostico (id_usuario, id_pregunta, respuesta) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE respuesta = VALUES(respuesta), fecha = NOW()");
            $st->execute([$id_usuario, $preg_id, $respuesta]);
        }
        $completado = isset($_POST['completado']) ? 1 : 0;
        if (!$completado && $autodiag && $autodiag['completado']) $completado = 1;
        if ($autodiag) {
            $conexion->prepare("UPDATE autodiagnostico SET completado = ? WHERE id_autodiagnostico = ?")->execute([$completado, $autodiag['id_autodiagnostico']]);
        } else {
            $conexion->prepare("INSERT INTO autodiagnostico (id_usuario, completado, fecha) VALUES (?, ?, NOW())")->execute([$id_usuario, $completado]);
        }
        if ($completado) marcarCompletado($pdo, $id_usuario, 'autodiagnostico');
        $conexion->commit();
        $mensaje = "Autodiagnóstico guardado correctamente.";
        $st = $conexion->prepare("SELECT * FROM autodiagnostico WHERE id_usuario = ? ORDER BY version DESC LIMIT 1");
        $st->execute([$id_usuario]);
        $autodiag = $st->fetch();
        $modulo_completado = $autodiag && $autodiag['completado'];
    } catch (PDOException $e) {
        $conexion->rollBack();
        $error = "Error al guardar: " . $e->getMessage();
    }
}

$total_preguntas = count($preguntas);
$respondidas = count($respuestas_existentes);
$avance = $total_preguntas > 0 ? round(($respondidas / $total_preguntas) * 100) : 0;

$cat_labels = ['competencias_tecnicas' => 'Competencias Técnicas', 'habilidades_blandas' => 'Habilidades Blandas', 'ingles' => 'Inglés Técnico', 'valores' => 'Valores Profesionales'];
$cat_colors = ['competencias_tecnicas' => '#3b82f6', 'habilidades_blandas' => '#8b5cf6', 'ingles' => '#f59e0b', 'valores' => '#10b981'];

$ruta_base = '../../';
include_once '../../includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="content-wrapper">
<div class="module-container">
<div class="hero-card">
    <h3><i class="fas fa-clipboard-list mr-2"></i>Autodiagnóstico de Competencias</h3>
    <p>Evalúa tus conocimientos y habilidades técnicas según tu especialidad. El sistema te hará preguntas específicas para medir tu nivel.</p>
    <span class="badge-especialidad"><i class="fas fa-microchip"></i> <?= htmlspecialchars($especialidad) ?></span>
    <?php if ($pg): ?><div class="pregunta-guia"><strong>Pregunta guía <?= $pg['num'] ?>:</strong> <?= htmlspecialchars($pg['texto']) ?></div><?php endif; ?>
</div>

<?php if ($mensaje): ?>
<div style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#6ee7b7;font-size:.85rem;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-check-circle" style="font-size:1rem;"></i> <?= htmlspecialchars($mensaje) ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);border-radius:12px;padding:14px 18px;margin-bottom:16px;color:#fca5a5;font-size:.85rem;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-exclamation-circle" style="font-size:1rem;"></i> <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:24px;">
    <div class="stat-card">
        <div style="width:44px;height:44px;border-radius:12px;background:rgba(59,130,246,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#60a5fa;"><i class="fas fa-question-circle" style="font-size:1.2rem;"></i></div>
        <div><div class="num"><?= $total_preguntas ?></div><div class="label">Preguntas</div></div>
    </div>
    <div class="stat-card">
        <div style="width:44px;height:44px;border-radius:12px;background:rgba(16,185,129,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#34d399;"><i class="fas fa-check-double" style="font-size:1.2rem;"></i></div>
        <div><div class="num"><?= $respondidas ?></div><div class="label">Respondidas</div></div>
    </div>
    <div class="stat-card">
        <div style="width:44px;height:44px;border-radius:12px;background:rgba(245,158,11,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fbbf24;"><i class="fas fa-chart-line" style="font-size:1.2rem;"></i></div>
        <div><div class="num"><?= $avance ?>%</div><div class="label">Completado</div></div>
    </div>
</div>

<?php if ($total_preguntas === 0): ?>
<div style="text-align:center;padding:40px 20px;color:var(--text2);background:var(--card);border:1px solid var(--border);border-radius:16px;">
    <i class="fas fa-exclamation-triangle" style="font-size:2rem;opacity:.4;margin-bottom:12px;display:block;"></i>
    <p>No hay preguntas configuradas para tu especialidad.</p>
</div>
<?php else: ?>
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px;">
    <button type="button" class="quiz-btn" data-toggle="modal" data-target="#quizModal">
        <i class="fas fa-<?= $respondidas > 0 ? 'edit' : 'play' ?>"></i> <?= $respondidas > 0 ? 'Continuar Autodiagnóstico' : 'Comenzar Autodiagnóstico' ?>
    </button>
    <?php if ($autodiag && !$modulo_completado): ?>
    <form method="POST" id="formCompletar" style="display:inline;">
        <?php foreach ($respuestas_existentes as $pid => $r): ?>
        <input type="hidden" name="pregunta_<?= $pid ?>" value="<?= htmlspecialchars($r) ?>">
        <?php endforeach; ?>
        <input type="hidden" name="guardar_autodiag" value="1">
        <input type="hidden" name="completado" value="1">
        <button type="button" class="quiz-btn quiz-btn-success" style="font-size:.85rem;padding:10px 22px;" onclick="confirmarCompletar()"><i class="fas fa-check-circle"></i> Marcar Completado</button>
    </form>
    <?php endif; ?>
</div>

<?php if ($total_preguntas > 0): ?>
<div style="background:var(--card);border:1px solid var(--border);border-radius:16px;padding:20px;margin-bottom:16px;">
    <div style="font-size:.82rem;font-weight:600;color:var(--text2);margin-bottom:10px;">Resumen por categoría</div>
    <?php foreach ($cat_labels as $key => $label): 
        $total_cat = 0; $res_cat = 0;
        foreach ($preguntas as $p) { if ($p['categoria'] === $key) { $total_cat++; if (isset($respuestas_existentes[$p['id_pregunta']]) && $respuestas_existentes[$p['id_pregunta']] !== '') $res_cat++; } }
        $pct = $total_cat > 0 ? round(($res_cat / $total_cat) * 100) : 0;
    ?>
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
        <div style="width:12px;height:12px;border-radius:4px;background:<?= $cat_colors[$key] ?>;flex-shrink:0;"></div>
        <div style="flex:1;font-size:.82rem;color:var(--text1);font-weight:500;"><?= $label ?></div>
        <div style="font-size:.72rem;color:var(--text2);flex-shrink:0;"><?= $res_cat ?>/<?= $total_cat ?></div>
        <div style="width:120px;height:6px;background:var(--bg3);border-radius:3px;overflow:hidden;flex-shrink:0;">
            <div style="width:<?= $pct ?>%;height:100%;background:<?= $cat_colors[$key] ?>;border-radius:3px;transition:width .5s;"></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div id="quizModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="quizModalLabel" aria-hidden="true" data-backdrop="false" data-keyboard="false" style="z-index:2010!important;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border:none;padding:20px 24px 0;">
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <h5 class="font-weight-bold" style="color:var(--text1);font-size:1rem;" id="quizModalLabel">
                            <i class="fas fa-clipboard-list mr-2" style="color:var(--accent);"></i>Autodiagnóstico
                        </h5>
                        <span id="quizCounter" style="font-size:.78rem;font-weight:600;color:var(--text2);background:var(--bg3);padding:4px 12px;border-radius:6px;">1 / <?= $total_preguntas ?></span>
                    </div>
                    <div style="width:100%;height:6px;background:var(--bg3);border-radius:3px;overflow:hidden;">
                        <div id="quizProgress" style="width:<?= $respondidas > 0 ? $avance : 0 ?>%;height:100%;background:linear-gradient(90deg,#0ea5e9,#38bdf8);border-radius:3px;transition:width .4s ease;"></div>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left:12px;font-size:1.5rem;color:var(--text2);opacity:1;text-shadow:none;float:none;font-weight:400;line-height:1;">&times;</button>
            </div>
            <form method="POST" id="quizForm">
                <div class="modal-body">
                    <?php $idx = 0; foreach ($preguntas as $p): $idx++; ?>
                    <div class="quiz-step" data-step="<?= $idx ?>" style="display:<?= $idx === 1 ? 'block' : 'none' ?>;">
                        <div class="quiz-q-header">
                            <span class="quiz-q-badge" style="background:<?= $cat_colors[$p['categoria']] ?>18;color:<?= $cat_colors[$p['categoria']] ?>;"><i class="fas fa-tag"></i> <?= $cat_labels[$p['categoria']] ?? $p['categoria'] ?></span>
                            <span class="quiz-q-number"><?= $idx ?></span>
                        </div>
                        <div class="quiz-q-card" style="border-left-color:<?= $cat_colors[$p['categoria']] ?>;">
                            <p><?= htmlspecialchars($p['pregunta']) ?></p>
                        </div>
                        <?php if ($p['tipo_respuesta'] === 'escala_1_5'): ?>
                        <div class="quiz-opt-grid">
                            <?php $val = $respuestas_existentes[$p['id_pregunta']] ?? ''; ?>
                            <?php $escalas = [1 => 'Muy Bajo', 2 => 'Bajo', 3 => 'Regular', 4 => 'Bueno', 5 => 'Excelente']; ?>
                            <?php $escala_icons = [1 => 'fa-thermometer-empty', 2 => 'fa-thermometer-quarter', 3 => 'fa-thermometer-half', 4 => 'fa-thermometer-three-quarters', 5 => 'fa-thermometer-full']; ?>
                            <?php $escala_colors = [1 => '#ef4444', 2 => '#f97316', 3 => '#eab308', 4 => '#22c55e', 5 => '#06b6d4']; ?>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <label class="quiz-opt-item <?= $val == $i ? 'selected' : '' ?>" data-step="<?= $idx ?>" data-color="<?= $escala_colors[$i] ?>" onclick="selectEscala(this, <?= $i ?>, '<?= $escala_colors[$i] ?>')">
                                <input type="radio" name="pregunta_<?= $p['id_pregunta'] ?>" value="<?= $i ?>" <?= $val == $i ? 'checked' : '' ?> style="display:none;" required>
                                <i class="fas <?= $escala_icons[$i] ?>" style="color:<?= $val == $i ? $escala_colors[$i] : '' ?>;"></i>
                                <span style="color:<?= $val == $i ? $escala_colors[$i] : '' ?>;"><?= $escalas[$i] ?></span>
                            </label>
                            <?php endfor; ?>
                        </div>
                        <?php elseif ($p['tipo_respuesta'] === 'opcion_unica'): ?>
                        <div class="quiz-opt-grid-2">
                            <?php $opciones = json_decode($p['opciones'], true) ?? []; ?>
                            <?php $val = $respuestas_existentes[$p['id_pregunta']] ?? ''; ?>
                            <?php foreach ($opciones as $op): ?>
                            <label class="quiz-opt-label <?= $val === $op ? 'selected' : '' ?>" data-step="<?= $idx ?>" onclick="selectOpcion(this)">
                                <input type="radio" name="pregunta_<?= $p['id_pregunta'] ?>" value="<?= htmlspecialchars($op) ?>" <?= $val === $op ? 'checked' : '' ?> style="display:none;" required>
                                <span><?= htmlspecialchars($op) ?></span>
                                <i class="fas fa-check-circle"></i>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <textarea name="pregunta_<?= $p['id_pregunta'] ?>" class="quiz-textarea <?= !empty($respuestas_existentes[$p['id_pregunta']]) ? 'has-value' : '' ?>" rows="4" placeholder="Escribe tu respuesta aquí..." required><?= htmlspecialchars($respuestas_existentes[$p['id_pregunta']] ?? '') ?></textarea>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnAnterior" class="quiz-btn quiz-btn-sm" style="background:var(--bg3);color:var(--text1);box-shadow:none;visibility:hidden;" onclick="navigateQuiz(-1)"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <div style="display:flex;gap:8px;">
                        <button type="button" id="btnSiguiente" class="quiz-btn quiz-btn-sm">Siguiente <i class="fas fa-chevron-right"></i></button>
                        <button type="submit" id="btnGuardar" name="guardar_autodiag" value="1" class="quiz-btn quiz-btn-sm quiz-btn-success" style="display:none;"><i class="fas fa-save"></i> Guardar Respuestas</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
</div>
</div>

<script>var totalSteps = <?= $total_preguntas ?>;</script>
<script src="js/script.js"></script>
<script>
<?php if ($mensaje): ?>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Autodiagnóstico guardado',
        text: 'Tus respuestas han sido registradas correctamente.',
        timer: 4000,
        timerProgressBar: true,
        showConfirmButton: true,
        confirmButtonText: '<i class="fas fa-check"></i> Continuar',
        confirmButtonColor: '#0ea5e9',
        background: 'var(--bg2)',
        color: 'var(--text1)',
    });
});
<?php endif; ?>
document.getElementById('btnCerrarModal').addEventListener('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    Swal.fire({
        title: '¿Salir del cuestionario?',
        text: 'Se perderán los cambios no guardados.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Sí, salir',
        cancelButtonText: '<i class="fas fa-arrow-left"></i> Continuar',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#0ea5e9',
        background: 'var(--bg2)',
        color: 'var(--text1)',
        customClass: { popup: 'swal-custom-popup', title: 'swal-custom-title' }
    }).then(function(result) {
        if (result.isConfirmed) {
            var m = document.getElementById('quizModal');
            $(m).off('hide.bs.modal').modal('hide');
        }
    });
});
function confirmarCompletar() {
    Swal.fire({
        title: '¿Marcar como completado?',
        text: 'Se guardarán todas las respuestas actuales.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-circle"></i> Sí, completar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        background: 'var(--bg2)',
        color: 'var(--text1)',
    }).then(function(result) {
        if (result.isConfirmed) { document.getElementById('formCompletar').submit(); }
    });
}
</script>

<?php include_once '../../includes/footer.php'; ?>
