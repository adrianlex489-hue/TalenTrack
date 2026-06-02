<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();
$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$modulo_actual = 'metas_smart';
verificarModuloAcceso($conexion, $id_usuario, $modulo_actual);
$mensaje = ''; $error = '';
$pg_arr = preguntasGuia(); $pg = $pg_arr[$modulo_actual] ?? null;
$st = $conexion->prepare("SELECT especialidad FROM usuarios WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$usuario = $st->fetch();
$especialidad = $usuario['especialidad'] ?? '';
$st = $conexion->prepare("SELECT * FROM metas_smart WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st->execute([$id_usuario]);
$metas = $st->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_metas'])) {
    $data = [];
    for ($i = 1; $i <= 3; $i++) {
        foreach (['descripcion','especifico','medible','alcanzable','relevante','temporal'] as $f) {
            $data["meta_{$i}_$f"] = $_POST["meta_{$i}_$f"] ?? null;
        }
        $data["meta_{$i}_cumplida"] = isset($_POST["meta_{$i}_cumplida"]) ? 1 : 0;
    }
    $data['completado'] = isset($_POST['completado']) ? 1 : 0;
    try {
        if ($metas) {
            $sets = []; $params = [];
            for ($i = 1; $i <= 3; $i++) {
                foreach (['descripcion','especifico','medible','alcanzable','relevante','temporal'] as $f) {
                    $col = "meta_{$i}_$f";
                    $sets[] = "$col = :$col"; $params[":$col"] = $data[$col];
                }
                $col = "meta_{$i}_cumplida"; $sets[] = "$col = :$col"; $params[":$col"] = $data[$col];
            }
            $sets[] = "completado = :completado"; $params[':completado'] = $data['completado']; $params[':id'] = $metas['id_meta'];
            $conexion->prepare("UPDATE metas_smart SET ".implode(', ',$sets)." WHERE id_meta = :id")->execute($params);
        } else {
            $cols=[]; $vals=[]; $params=[];
            for ($i=1; $i<=3; $i++) {
                foreach (['descripcion','especifico','medible','alcanzable','relevante','temporal'] as $f) {
                    $col="meta_{$i}_$f"; $cols[]=$col; $vals[]=":$col"; $params[":$col"]=$data[$col];
                }
                $col="meta_{$i}_cumplida"; $cols[]=$col; $vals[]=":$col"; $params[":$col"]=$data[$col];
            }
            $params[':id_usuario']=$id_usuario; $params[':completado']=$data['completado'];
            $conexion->prepare("INSERT INTO metas_smart (id_usuario, ".implode(', ',$cols).", completado) VALUES (:id_usuario, ".implode(', ',$vals).", :completado)")->execute($params);
        }
        if ($data['completado']) marcarCompletado($pdo, $id_usuario, 'metas_smart');
        $mensaje = "Metas guardadas.";
        $st = $conexion->prepare("SELECT * FROM metas_smart WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
        $st->execute([$id_usuario]);
        $metas = $st->fetch();
    } catch (PDOException $e) { $error = "Error: ".$e->getMessage(); }
}
$ruta_base = '../../';
include_once '../../includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="content-wrapper">
<div class="module-container">
<div class="hero-card">
    <h3><i class="fas fa-check-double mr-2"></i>Metas SMART</h3>
    <p>Define 3 metas profesionales usando la metodología SMART. Cada meta debe ser Específica, Medible, Alcanzable, Relevante y con Tiempo definido.</p>
    <?php if ($pg): ?><div class="pregunta-guia"><strong>Pregunta guía <?= $pg['num'] ?>:</strong> <?= htmlspecialchars($pg['texto']) ?></div><?php endif; ?>
</div>
<?php if ($mensaje): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php
$st_deb = $conexion->prepare("SELECT r.respuesta, p.pregunta FROM respuestas_autodiagnostico r JOIN preguntas_autodiagnostico p ON r.id_pregunta = p.id_pregunta WHERE r.id_usuario = ? AND p.carrera = ? AND p.categoria = 'habilidades_blandas' ORDER BY r.respuesta ASC LIMIT 3");
$st_deb->execute([$id_usuario, $especialidad]);
$areas_mejora = $st_deb->fetchAll();
?>
<?php if (count($areas_mejora) > 0): ?>
<div style="background:rgba(234,179,8,.06);border:1px solid rgba(234,179,8,.2);border-radius:12px;padding:14px;margin-bottom:18px;">
    <div style="font-size:.78rem;font-weight:700;color:#fcd34d;margin-bottom:6px;display:flex;align-items:center;gap:6px;"><i class="fas fa-clipboard-list"></i> Basado en tu autodiagnóstico — áreas a mejorar</div>
    <ul style="margin:0;padding-left:16px;font-size:.75rem;color:var(--text2);line-height:1.7;">
        <?php foreach ($areas_mejora as $am): ?><li><?= htmlspecialchars(mb_substr($am['pregunta'], 0, 100)) ?></li><?php endforeach; ?>
    </ul>
    <div style="font-size:.7rem;color:var(--text3);margin-top:6px;"><i class="fas fa-info-circle"></i> Define metas SMART que aborden estas áreas de mejora</div>
</div>
<?php endif; ?>

<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
<button type="button" class="quiz-btn" data-toggle="modal" data-target="#metasModal"><i class="fas fa-<?= $metas ? 'edit' : 'plus' ?>"></i> <?= $metas ? 'Editar Metas' : 'Crear Metas' ?></button>
<?php if ($metas && !$metas['completado']): ?>
<form method="POST" id="formCompletarM" style="display:inline;">
    <?php for ($mi = 1; $mi <= 3; $mi++): ?>
    <?php foreach (['descripcion','especifico','medible','alcanzable','relevante','temporal'] as $ff): ?>
    <input type="hidden" name="meta_<?= $mi ?>_<?= $ff ?>" value="<?= htmlspecialchars($metas["meta_{$mi}_{$ff}"] ?? '') ?>">
    <?php endforeach; ?>
    <?php endfor; ?>
    <input type="hidden" name="guardar_metas" value="1">
    <input type="hidden" name="completado" value="1">
    <button type="button" class="quiz-btn quiz-btn-success" onclick="confirmarCompletarM()"><i class="fas fa-check-circle"></i> Marcar Completado</button>
</form>
<?php endif; ?>
</div>
<div id="metasModal" class="modal fade" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:20px;overflow:hidden;background:var(--bg2);">
            <div class="modal-header" style="border:none;padding:16px 20px 0;">
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <h5 class="font-weight-bold" style="color:var(--text1);font-size:.95rem;"><i class="fas fa-check-double mr-2" style="color:#eab308;"></i>Mis Metas SMART</h5>
                        <span id="mCounter" style="font-size:.75rem;font-weight:600;color:var(--text2);background:var(--bg3);padding:3px 10px;border-radius:6px;">1 / 3</span>
                    </div>
                    <div style="width:100%;height:5px;background:var(--bg3);border-radius:3px;overflow:hidden;">
                        <div id="mProgress" style="width:0%;height:100%;background:linear-gradient(90deg,#ca8a04,#eab308);border-radius:3px;transition:width .4s ease;"></div>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" style="margin-left:12px;font-size:1.5rem;color:var(--text2);opacity:1;text-shadow:none;float:none;font-weight:400;line-height:1;">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body" style="padding:16px 20px 4px;max-height:55vh;overflow-y:auto;">
<?php for ($i = 1; $i <= 3; $i++): 
$icons = ['fa-star','fa-bullseye','fa-flag'];
$colors = ['#3b82f6','#10b981','#f59e0b'];
$bgcolors = ['rgba(59,130,246,.12)','rgba(16,185,129,.12)','rgba(245,158,11,.12)'];
$txtcolors = ['#60a5fa','#34d399','#fbbf24'];
$labels = ['Primera','Segunda','Tercera'];
$ejemplos = [
    "Obtener certificación internacional en gestión energética ISO 50001",
    "Completar curso avanzado de automatización con PLC",
    "Mejorar mi nivel de inglés técnico de básico a intermedio"
];
?>
                    <div class="m-step" data-step="<?= $i ?>" style="display:<?= $i===1?'block':'none'?>;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 10px;"><span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:6px;background:<?= $bgcolors[$i-1] ?>;color:<?= $txtcolors[$i-1] ?>;font-size:.7rem;margin-right:6px;"><i class="fas <?= $icons[$i-1] ?>"></i></span> <?= $labels[$i-1] ?> Meta SMART</p>
                        <div class="modal-field"><label>Resumen de la meta</label>                            <input type="text" name="meta_<?= $i ?>_descripcion" value="<?= htmlspecialchars($metas["meta_{$i}_descripcion"] ?? '') ?>" placeholder="<?= $ejemplos[$i-1] ?>"></div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="modal-field"><label><span class="s-badge s">S</span> Específico</label><textarea name="meta_<?= $i ?>_especifico" rows="2" placeholder="¿Qué quieres lograr exactamente?"><?= htmlspecialchars($metas["meta_{$i}_especifico"] ?? '') ?></textarea></div>
                            <div class="modal-field"><label><span class="s-badge m">M</span> Medible</label><textarea name="meta_<?= $i ?>_medible" rows="2" placeholder="¿Cómo medirás el éxito?"><?= htmlspecialchars($metas["meta_{$i}_medible"] ?? '') ?></textarea></div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="modal-field"><label><span class="s-badge a">A</span> Alcanzable</label><textarea name="meta_<?= $i ?>_alcanzable" rows="2" placeholder="¿Qué recursos tienes?"><?= htmlspecialchars($metas["meta_{$i}_alcanzable"] ?? '') ?></textarea></div>
                            <div class="modal-field"><label><span class="s-badge r">R</span> Relevante</label><textarea name="meta_<?= $i ?>_relevante" rows="2" placeholder="¿Por qué es importante?"><?= htmlspecialchars($metas["meta_{$i}_relevante"] ?? '') ?></textarea></div>
                        </div>
                        <div style="display:flex;gap:10px;align-items:center;">
                            <div class="modal-field" style="flex:1;"><label><span class="s-badge t">T</span> Temporal</label><input type="text" name="meta_<?= $i ?>_temporal" value="<?= htmlspecialchars($metas["meta_{$i}_temporal"] ?? '') ?>" placeholder="Ej: 6 meses, fecha: diciembre 2026"></div>
                            <div class="modal-field" style="flex-shrink:0;padding-top:18px;">
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:.78rem;">
                                    <input type="checkbox" name="meta_<?= $i ?>_cumplida" value="1" style="width:16px;height:16px;accent-color:#10b981;" <?= ($metas["meta_{$i}_cumplida"]??0)?'checked':''?>>
                                    Cumplida
                                </label>
                            </div>
                        </div>
                    </div>
<?php endfor; ?>
                </div>
                <div class="modal-footer" style="border:none;padding:12px 20px 16px;display:flex;justify-content:space-between;">
                    <button type="button" id="mAnterior" class="quiz-btn quiz-btn-sm quiz-btn-secondary" style="display:none;" onclick="mNavigate(-1)"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <div style="display:flex;gap:8px;margin-left:auto;">
                        <button type="button" id="mSiguiente" class="quiz-btn quiz-btn-sm" onclick="mNavigate(1)">Siguiente <i class="fas fa-chevron-right"></i></button>
                        <button type="submit" id="mGuardar" name="guardar_metas" class="quiz-btn quiz-btn-sm quiz-btn-success" style="display:none;"><i class="fas fa-save"></i> Guardar Metas</button>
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
function confirmarCompletarM() {
    Swal.fire({
        title: '¿Marcar como completado?', text: 'Se guardarán tus metas actuales.',
        icon: 'question', showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-circle"></i> Sí, completar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981', cancelButtonColor: '#6b7280',
        background: 'var(--bg2)', color: 'var(--text1)',
    }).then(function(r) { if (r.isConfirmed) document.getElementById('formCompletarM').submit(); });
}
</script>
<?php if ($mensaje): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'success',title:'Metas SMART guardadas',text:'Tus metas han sido registradas correctamente.',timer:4000,timerProgressBar:true,showConfirmButton:true,confirmButtonColor:'#0ea5e9',background:'var(--bg2)',color:'var(--text1)'})});</script>
<?php endif; ?>
<?php include_once '../../includes/footer.php'; ?>
