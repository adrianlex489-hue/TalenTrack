<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();
$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$modulo_actual = 'elevator_pitch';
verificarModuloAcceso($conexion, $id_usuario, $modulo_actual);
$mensaje = ''; $error = '';
$pg_arr = preguntasGuia(); $pg = $pg_arr[$modulo_actual] ?? null;
$st = $conexion->prepare("SELECT especialidad FROM usuarios WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$usuario = $st->fetch();
$especialidad = $usuario['especialidad'] ?? '';
$st = $conexion->prepare("SELECT * FROM elevator_pitch WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st->execute([$id_usuario]);
$pitch = $st->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_pitch'])) {
    $data = [
        'guion_pitch' => $_POST['guion_pitch'] ?? null,
        'duracion_segundos' => $_POST['duracion_segundos'] ? (int)$_POST['duracion_segundos'] : null,
        'url_video' => $_POST['url_video'] ?? null,
        'feedback_texto' => $_POST['feedback_texto'] ?? null,
        'completado' => isset($_POST['completado']) ? 1 : 0,
    ];
    try {
        if ($pitch) {
            $st = $conexion->prepare("UPDATE elevator_pitch SET guion_pitch=:guion_pitch, duracion_segundos=:duracion_segundos, url_video=:url_video, feedback_texto=:feedback_texto, completado=:completado WHERE id_pitch=:id");
            $data[':id'] = $pitch['id_pitch'];
        } else {
            $st = $conexion->prepare("INSERT INTO elevator_pitch (id_usuario, guion_pitch, duracion_segundos, url_video, feedback_texto, completado) VALUES (:id_usuario, :guion_pitch, :duracion_segundos, :url_video, :feedback_texto, :completado)");
            $data[':id_usuario'] = $id_usuario;
        }
        $st->execute($data);
        if ($data['completado']) marcarCompletado($pdo, $id_usuario, 'elevator_pitch');
        $mensaje = "Pitch guardado.";
        $st = $conexion->prepare("SELECT * FROM elevator_pitch WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
        $st->execute([$id_usuario]);
        $pitch = $st->fetch();
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
$ruta_base = '../../';
include_once '../../includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="content-wrapper">
<div class="module-container">
<div class="hero-card">
    <h3><i class="fas fa-microphone mr-2"></i>Elevator Pitch Profesional</h3>
    <p>Prepara tu presentación personal de 30-60 segundos para causar una excelente impresión como profesional en <?= htmlspecialchars($especialidad) ?>.</p>
    <?php if ($pg): ?><div class="pregunta-guia"><strong>Pregunta guía <?= $pg['num'] ?>:</strong> <?= htmlspecialchars($pg['texto']) ?></div><?php endif; ?>
</div>
<?php if ($mensaje): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php
$st_cv = $conexion->prepare("SELECT titulo_profesional, resumen_profesional FROM cv_perfil WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st_cv->execute([$id_usuario]);
$cv_ref = $st_cv->fetch();
$st_pv2 = $conexion->prepare("SELECT propuesta_valor_resumen FROM propuesta_valor WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st_pv2->execute([$id_usuario]);
$pv_ref = $st_pv2->fetch();
?>
<?php if ($cv_ref && $cv_ref['resumen_profesional']): ?>
<div style="background:rgba(192,132,252,.06);border:1px solid rgba(192,132,252,.2);border-radius:12px;padding:14px;margin-bottom:18px;">
    <div style="font-size:.78rem;font-weight:700;color:#c084fc;margin-bottom:6px;display:flex;align-items:center;gap:6px;"><i class="fas fa-file-alt"></i> Tu perfil profesional</div>
    <p style="font-size:.78rem;color:var(--text2);margin:0;line-height:1.5;"><?= htmlspecialchars(mb_substr($cv_ref['resumen_profesional'] ?? ($pv_ref['propuesta_valor_resumen'] ?? ''), 0, 200)) ?></p>
    <div style="font-size:.7rem;color:var(--text3);margin-top:6px;"><i class="fas fa-info-circle"></i> Usa este perfil como base para tu elevator pitch</div>
</div>
<?php endif; ?>

<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
<button type="button" class="quiz-btn" data-toggle="modal" data-target="#pitchModal"><i class="fas fa-<?= $pitch ? 'edit' : 'plus' ?>"></i> <?= $pitch ? 'Editar Pitch' : 'Crear Pitch' ?></button>
<?php if ($pitch && !$pitch['completado']): ?>
<form method="POST" id="formCompletarP" style="display:inline;">
    <?php foreach (['guion_pitch','duracion_segundos','url_video','feedback_texto'] as $f): ?>
    <input type="hidden" name="<?= $f ?>" value="<?= htmlspecialchars($pitch[$f] ?? '') ?>">
    <?php endforeach; ?>
    <input type="hidden" name="guardar_pitch" value="1">
    <input type="hidden" name="completado" value="1">
    <button type="button" class="quiz-btn quiz-btn-success" onclick="confirmarCompletarP()"><i class="fas fa-check-circle"></i> Marcar Completado</button>
</form>
<?php endif; ?>
</div>
<div id="pitchModal" class="modal fade" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:20px;overflow:hidden;background:var(--bg2);">
            <div class="modal-header" style="border:none;padding:16px 20px 0;">
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <h5 class="font-weight-bold" style="color:var(--text1);font-size:.95rem;"><i class="fas fa-microphone mr-2" style="color:#c084fc;"></i>Mi Elevator Pitch</h5>
                        <span id="pCounter" style="font-size:.75rem;font-weight:600;color:var(--text2);background:var(--bg3);padding:3px 10px;border-radius:6px;">1 / 3</span>
                    </div>
                    <div style="width:100%;height:5px;background:var(--bg3);border-radius:3px;overflow:hidden;">
                        <div id="pProgress" style="width:0%;height:100%;background:linear-gradient(90deg,#9333ea,#c084fc);border-radius:3px;transition:width .4s ease;"></div>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" style="margin-left:12px;font-size:1.5rem;color:var(--text2);opacity:1;text-shadow:none;float:none;font-weight:400;line-height:1;">&times;</button>
            </div>
            <form method="POST" novalidate>
                <div class="modal-body" style="padding:16px 20px 4px;max-height:55vh;overflow-y:auto;">
                    <div class="p-step" data-step="1">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 6px;"><i class="fas fa-pen-fancy mr-1" style="color:#c084fc;"></i> Guion del Elevator Pitch</p>
                        <p style="font-size:.75rem;color:var(--text2);margin:0 0 12px;">Redacta tu guion de 30-60 segundos. Preséntate, destaca tu especialidad en <strong><?= htmlspecialchars($especialidad) ?></strong>, menciona un logro y expresa tu objetivo.</p>
                        <div class="modal-field"><textarea name="guion_pitch" rows="8" placeholder="Ej:&#10;Hola, soy [Nombre], técnico en <?= htmlspecialchars(strtolower($especialidad)) ?> con 3 años de experiencia..."><?= htmlspecialchars($pitch['guion_pitch'] ?? '') ?></textarea></div>
                    </div>
                    <div class="p-step" data-step="2" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 12px;"><i class="fas fa-video mr-1" style="color:#c084fc;"></i> Duración y Grabación</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div class="modal-field"><label>Duración (segundos)</label><input type="number" name="duracion_segundos" value="<?= htmlspecialchars($pitch['duracion_segundos'] ?? '') ?>" placeholder="Ej: 45"></div>
                            <div class="modal-field"><label>URL del video (opcional)</label><input type="text" name="url_video" value="<?= htmlspecialchars($pitch['url_video'] ?? '') ?>" placeholder="https://youtube.com/watch?v=..."></div>
                        </div>
                    </div>
                    <div class="p-step" data-step="3" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 12px;"><i class="fas fa-comment-dots mr-1" style="color:#c084fc;"></i> Feedback y Autoevaluación</p>
                        <div class="modal-field"><textarea name="feedback_texto" rows="5" placeholder="Ej:&#10;- Debo reducir la velocidad al hablar&#10;- Incluir más logros concretos&#10;- Mejorar el contacto visual"><?= htmlspecialchars($pitch['feedback_texto'] ?? '') ?></textarea></div>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:12px 20px 16px;display:flex;justify-content:space-between;">
                    <button type="button" id="pAnterior" class="quiz-btn quiz-btn-sm quiz-btn-secondary" style="display:none;" onclick="pNavigate(-1)"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <div style="display:flex;gap:8px;margin-left:auto;">
                        <button type="button" id="pSiguiente" class="quiz-btn quiz-btn-sm" onclick="pNavigate(1)">Siguiente <i class="fas fa-chevron-right"></i></button>
                        <input type="hidden" name="completado" value="<?= $pitch && $pitch['completado'] ? 1 : 0 ?>">
                        <button type="submit" id="pGuardar" name="guardar_pitch" class="quiz-btn quiz-btn-sm quiz-btn-success" style="display:none;"><i class="fas fa-save"></i> Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
<script src="js/script.js"></script>
<script>
function confirmarCompletarP() {
    Swal.fire({
        title: '¿Marcar como completado?', text: 'Se guardará tu pitch actual.',
        icon: 'question', showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-circle"></i> Sí, completar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981', cancelButtonColor: '#6b7280',
        background: 'var(--bg2)', color: 'var(--text1)',
    }).then(function(r) { if (r.isConfirmed) document.getElementById('formCompletarP').submit(); });
}
</script>
<?php if ($mensaje): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'success',title:'Elevator Pitch guardado',text:'Tu pitch ha sido registrado correctamente.',timer:4000,timerProgressBar:true,showConfirmButton:true,confirmButtonColor:'#0ea5e9',background:'var(--bg2)',color:'var(--text1)'})});</script>
<?php endif; ?>
<?php include_once '../../includes/footer.php'; ?>
