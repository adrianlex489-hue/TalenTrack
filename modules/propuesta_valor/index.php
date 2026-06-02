<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();
$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$modulo_actual = 'propuesta_valor';
verificarModuloAcceso($conexion, $id_usuario, $modulo_actual);
$mensaje = ''; $error = '';
$pg_arr = preguntasGuia(); $pg = $pg_arr[$modulo_actual] ?? null;
$st = $conexion->prepare("SELECT especialidad FROM usuarios WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$usuario = $st->fetch();
$especialidad = $usuario['especialidad'] ?? '';
$st = $conexion->prepare("SELECT * FROM propuesta_valor WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st->execute([$id_usuario]);
$propuesta = $st->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_propuesta'])) {
    $data = [
        'proposito_profesional' => $_POST['proposito_profesional'] ?? null,
        'vision_desarrollo' => $_POST['vision_desarrollo'] ?? null,
        'ventaja_competitiva_1' => $_POST['ventaja_competitiva_1'] ?? null,
        'ventaja_competitiva_2' => $_POST['ventaja_competitiva_2'] ?? null,
        'ventaja_competitiva_3' => $_POST['ventaja_competitiva_3'] ?? null,
        'propuesta_valor_resumen' => $_POST['propuesta_valor_resumen'] ?? null,
        'publico_objetivo' => $_POST['publico_objetivo'] ?? null,
        'completado' => isset($_POST['completado']) ? 1 : 0,
    ];
    try {
        if ($propuesta) {
            $st = $conexion->prepare("UPDATE propuesta_valor SET proposito_profesional=:proposito_profesional, vision_desarrollo=:vision_desarrollo, ventaja_competitiva_1=:ventaja_competitiva_1, ventaja_competitiva_2=:ventaja_competitiva_2, ventaja_competitiva_3=:ventaja_competitiva_3, propuesta_valor_resumen=:propuesta_valor_resumen, publico_objetivo=:publico_objetivo, completado=:completado WHERE id_propuesta=:id");
            $data[':id'] = $propuesta['id_propuesta'];
        } else {
            $st = $conexion->prepare("INSERT INTO propuesta_valor (id_usuario, proposito_profesional, vision_desarrollo, ventaja_competitiva_1, ventaja_competitiva_2, ventaja_competitiva_3, propuesta_valor_resumen, publico_objetivo, completado) VALUES (:id_usuario, :proposito_profesional, :vision_desarrollo, :ventaja_competitiva_1, :ventaja_competitiva_2, :ventaja_competitiva_3, :propuesta_valor_resumen, :publico_objetivo, :completado)");
            $data[':id_usuario'] = $id_usuario;
        }
        $st->execute($data);
        if ($data['completado']) marcarCompletado($pdo, $id_usuario, 'propuesta_valor');
        $mensaje = "Propuesta de valor guardada.";
        $st = $conexion->prepare("SELECT * FROM propuesta_valor WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
        $st->execute([$id_usuario]);
        $propuesta = $st->fetch();
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}

$secciones = [
    'proposito' => ['icon' => 'fa-compass', 'color' => '#3b82f6', 'title' => 'Propósito y Visión', 'desc' => 'Define tu propósito profesional como especialista en ' . $especialidad],
    'ventajas' => ['icon' => 'fa-star', 'color' => '#10b981', 'title' => 'Ventajas Competitivas', 'desc' => '¿Qué te hace único en tu campo?'],
    'resumen' => ['icon' => 'fa-file-signature', 'color' => '#f59e0b', 'title' => 'Resumen de Valor', 'desc' => 'Redacta tu propuesta de valor profesional'],
];
$ruta_base = '../../';
include_once '../../includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="content-wrapper">
<div class="module-container">
<div class="hero-card">
    <h3><i class="fas fa-bullseye mr-2"></i>Propuesta de Valor Profesional</h3>
    <p>Define tu propósito, ventajas competitivas y crea un resumen impactante de tu perfil profesional en <?= htmlspecialchars($especialidad) ?>.</p>
    <?php if ($pg): ?><div class="pregunta-guia"><strong>Pregunta guía <?= $pg['num'] ?>:</strong> <?= htmlspecialchars($pg['texto']) ?></div><?php endif; ?>
</div>
<?php if ($mensaje): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php
$st_aut = $conexion->prepare("SELECT r.id_pregunta, r.respuesta, p.pregunta, p.categoria FROM respuestas_autodiagnostico r JOIN preguntas_autodiagnostico p ON r.id_pregunta = p.id_pregunta WHERE r.id_usuario = ? AND p.carrera = ?");
$st_aut->execute([$id_usuario, $especialidad]);
$auto_resp = $st_aut->fetchAll();
$fortalezas = []; $debilidades = [];
foreach ($auto_resp as $ar) {
    if ($ar['respuesta'] >= 4) $fortalezas[] = $ar['pregunta'];
    elseif ($ar['respuesta'] <= 2) $debilidades[] = $ar['pregunta'];
}
?>
<?php if (count($fortalezas) > 0 || count($debilidades) > 0): ?>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px;">
    <?php if (count($fortalezas) > 0): ?>
    <div style="background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.2);border-radius:12px;padding:14px;">
        <div style="font-size:.78rem;font-weight:700;color:#6ee7b7;margin-bottom:8px;display:flex;align-items:center;gap:6px;"><i class="fas fa-star"></i> Tus fortalezas según autodiagnóstico</div>
        <ul style="margin:0;padding-left:16px;font-size:.75rem;color:var(--text2);line-height:1.7;">
            <?php foreach (array_slice($fortalezas, 0, 4) as $f): ?><li><?= htmlspecialchars(mb_substr($f, 0, 80)) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    <?php if (count($debilidades) > 0): ?>
    <div style="background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.2);border-radius:12px;padding:14px;">
        <div style="font-size:.78rem;font-weight:700;color:#fcd34d;margin-bottom:8px;display:flex;align-items:center;gap:6px;"><i class="fas fa-lightbulb"></i> Áreas de mejora</div>
        <ul style="margin:0;padding-left:16px;font-size:.75rem;color:var(--text2);line-height:1.7;">
            <?php foreach (array_slice($debilidades, 0, 4) as $d): ?><li><?= htmlspecialchars(mb_substr($d, 0, 80)) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
<button type="button" class="quiz-btn" data-toggle="modal" data-target="#propuestaModal"><i class="fas fa-<?= $propuesta ? 'edit' : 'plus' ?>"></i> <?= $propuesta ? 'Editar Propuesta' : 'Crear Propuesta' ?></button>
<?php if ($propuesta && !$propuesta['completado']): ?>
<form method="POST" id="formCompletarPV" style="display:inline;">
    <input type="hidden" name="completado" value="1">
    <?php foreach (['proposito_profesional','vision_desarrollo','ventaja_competitiva_1','ventaja_competitiva_2','ventaja_competitiva_3','publico_objetivo','propuesta_valor_resumen'] as $f): ?>
    <input type="hidden" name="<?= $f ?>" value="<?= htmlspecialchars($propuesta[$f] ?? '') ?>">
    <?php endforeach; ?>
    <input type="hidden" name="guardar_propuesta" value="1">
    <button type="button" class="quiz-btn quiz-btn-success" onclick="confirmarCompletarPV()"><i class="fas fa-check-circle"></i> Marcar Completado</button>
</form>
<?php endif; ?>
</div>

<div id="propuestaModal" class="modal fade" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:20px;overflow:hidden;background:var(--bg2);">
            <div class="modal-header" style="border:none;padding:20px 24px 0;">
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <h5 class="font-weight-bold" style="color:var(--text1);font-size:1rem;"><i class="fas fa-bullseye mr-2" style="color:#3b82f6;"></i>Propuesta de Valor</h5>
                        <span id="pvCounter" style="font-size:.78rem;font-weight:600;color:var(--text2);background:var(--bg3);padding:4px 12px;border-radius:6px;">1 / 3</span>
                    </div>
                    <div style="width:100%;height:6px;background:var(--bg3);border-radius:3px;overflow:hidden;">
                        <div id="pvProgress" style="width:0%;height:100%;background:linear-gradient(90deg,#3b82f6,#60a5fa);border-radius:3px;transition:width .4s ease;"></div>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" style="margin-left:12px;font-size:1.5rem;color:var(--text2);opacity:1;text-shadow:none;float:none;font-weight:400;line-height:1;">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body" style="padding:20px 24px 8px;max-height:60vh;overflow-y:auto;">
                    <div class="pv-step" data-step="1">
                        <p style="font-size:.9rem;font-weight:600;color:var(--text1);margin:0 0 16px;">¿Cuál es tu propósito como profesional en <strong><?= htmlspecialchars($especialidad) ?></strong> y cómo te ves en el futuro?</p>
                        <div class="modal-field"><label><i class="fas fa-compass mr-1" style="color:#3b82f6;"></i> Propósito Profesional</label><textarea name="proposito_profesional" rows="3" placeholder="Ej: Mi propósito es aplicar mis conocimientos en <?= htmlspecialchars(strtolower($especialidad)) ?> para optimizar procesos industriales..."><?= htmlspecialchars($propuesta['proposito_profesional'] ?? '') ?></textarea></div>
                        <div class="modal-field"><label><i class="fas fa-eye mr-1" style="color:#3b82f6;"></i> Visión de Desarrollo</label><textarea name="vision_desarrollo" rows="3" placeholder="¿Cómo te ves profesionalmente en 3 años?"><?= htmlspecialchars($propuesta['vision_desarrollo'] ?? '') ?></textarea></div>
                    </div>
                    <div class="pv-step" data-step="2" style="display:none;">
                        <p style="font-size:.9rem;font-weight:600;color:var(--text1);margin:0 0 16px;">Identifica qué te hace único como profesional de <strong><?= htmlspecialchars($especialidad) ?></strong>.</p>
                        <div class="modal-field"><label><i class="fas fa-star mr-1" style="color:#10b981;"></i> Ventaja competitiva #1</label><input type="text" name="ventaja_competitiva_1" value="<?= htmlspecialchars($propuesta['ventaja_competitiva_1'] ?? '') ?>" placeholder="Ej: Certificación en normas eléctricas internacionales"></div>
                        <div class="modal-field"><label><i class="fas fa-star mr-1" style="color:#10b981;"></i> Ventaja competitiva #2</label><input type="text" name="ventaja_competitiva_2" value="<?= htmlspecialchars($propuesta['ventaja_competitiva_2'] ?? '') ?>" placeholder="Ej: 5 años de experiencia en mantenimiento industrial"></div>
                        <div class="modal-field"><label><i class="fas fa-star mr-1" style="color:#10b981;"></i> Ventaja competitiva #3</label><input type="text" name="ventaja_competitiva_3" value="<?= htmlspecialchars($propuesta['ventaja_competitiva_3'] ?? '') ?>" placeholder="Ej: Inglés técnico especializado"></div>
                        <div class="modal-field"><label><i class="fas fa-users mr-1" style="color:#10b981;"></i> Público objetivo / Empresas target</label><input type="text" name="publico_objetivo" value="<?= htmlspecialchars($propuesta['publico_objetivo'] ?? '') ?>" placeholder="Ej: Empresas de fabricación eléctrica, minería, construcción"></div>
                    </div>
                    <div class="pv-step" data-step="3" style="display:none;">
                        <p style="font-size:.9rem;font-weight:600;color:var(--text1);margin:0 0 16px;">Redacta un resumen ejecutivo de tu propuesta de valor profesional en <strong><?= htmlspecialchars($especialidad) ?></strong>.</p>
                        <div class="modal-field"><label><i class="fas fa-file-signature mr-1" style="color:#f59e0b;"></i> Resumen de Propuesta de Valor</label><textarea name="propuesta_valor_resumen" rows="6" placeholder="Ej: Técnico en <?= htmlspecialchars(strtolower($especialidad)) ?> con experiencia en..."><?= htmlspecialchars($propuesta['propuesta_valor_resumen'] ?? '') ?></textarea></div>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:12px 24px 20px;display:flex;justify-content:space-between;">
                    <button type="button" id="pvAnterior" class="quiz-btn quiz-btn-sm quiz-btn-secondary" style="display:none;" onclick="pvNavigate(-1)"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <div style="display:flex;gap:8px;margin-left:auto;">
                        <button type="button" id="pvSiguiente" class="quiz-btn quiz-btn-sm" onclick="pvNavigate(1)">Siguiente <i class="fas fa-chevron-right"></i></button>
                        <button type="submit" id="pvGuardar" name="guardar_propuesta" class="quiz-btn quiz-btn-sm quiz-btn-success" style="display:none;"><i class="fas fa-save"></i> Guardar</button>
                    </div>
                </div>
                <input type="hidden" name="completado" value="<?= $propuesta && $propuesta['completado'] ? 1 : 0 ?>">
            </form>
        </div>
    </div>
</div>
</div>
</div>
<script src="js/script.js"></script>
<script>
function confirmarCompletarPV() {
    Swal.fire({
        title: '¿Marcar como completado?',
        text: 'Se guardará tu propuesta de valor actual.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-circle"></i> Sí, completar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        background: 'var(--bg2)', color: 'var(--text1)',
    }).then(function(r) { if (r.isConfirmed) document.getElementById('formCompletarPV').submit(); });
}
</script>
<?php if ($mensaje): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'success',title:'Propuesta de Valor guardada',text:'Tu propuesta ha sido registrada correctamente.',timer:4000,timerProgressBar:true,showConfirmButton:true,confirmButtonColor:'#0ea5e9',background:'var(--bg2)',color:'var(--text1)'})});</script>
<?php endif; ?>
<?php include_once '../../includes/footer.php'; ?>
