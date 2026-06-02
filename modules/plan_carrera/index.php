<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();
$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$modulo_actual = 'plan_carrera';
verificarModuloAcceso($conexion, $id_usuario, $modulo_actual);
$mensaje = ''; $error = '';
$pg_arr = preguntasGuia(); $pg = $pg_arr[$modulo_actual] ?? null;
$st = $conexion->prepare("SELECT especialidad FROM usuarios WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$usuario = $st->fetch();
$especialidad = $usuario['especialidad'] ?? '';
$st = $conexion->prepare("SELECT * FROM plan_carrera WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st->execute([$id_usuario]);
$plan = $st->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_plan'])) {
    $data = [
        'puesto_actual' => $_POST['puesto_actual'] ?? null,
        'puesto_deseado_3_anios' => $_POST['puesto_deseado_3_anios'] ?? null,
        'puesto_deseado_5_anios' => $_POST['puesto_deseado_5_anios'] ?? null,
        'completado' => isset($_POST['completado']) ? 1 : 0,
    ];
    for ($a = 1; $a <= 3; $a++) {
        foreach (['acciones','reskilling','upskilling','certificaciones'] as $f) {
            $data["anio_{$a}_$f"] = $_POST["anio_{$a}_$f"] ?? null;
        }
    }
    $data['estrategias_internacionales'] = $_POST['estrategias_internacionales'] ?? null;
    $data['estrategias_nacionales'] = $_POST['estrategias_nacionales'] ?? null;
    $data['mentoria_deseada'] = $_POST['mentoria_deseada'] ?? null;
    try {
        if ($plan) {
            $sets=[];$p=[];
            foreach(['puesto_actual','puesto_deseado_3_anios','puesto_deseado_5_anios'] as $f){$sets[]="$f=:$f";$p[":$f"]=$data[$f];}
            for($a=1;$a<=3;$a++){foreach(['acciones','reskilling','upskilling','certificaciones'] as $f){$col="anio_{$a}_$f";$sets[]="$col=:$col";$p[":$col"]=$data[$col];}}
            foreach(['estrategias_internacionales','estrategias_nacionales','mentoria_deseada'] as $f){$sets[]="$f=:$f";$p[":$f"]=$data[$f];}
            $sets[]="completado=:completado";$p[':completado']=$data['completado'];$p[':id']=$plan['id_plan'];
            $conexion->prepare("UPDATE plan_carrera SET ".implode(', ',$sets)." WHERE id_plan=:id")->execute($p);
        } else {
            $cols=['puesto_actual','puesto_deseado_3_anios','puesto_deseado_5_anios'];$vals=[':pa',':pd3',':pd5'];$p=[':pa'=>$data['puesto_actual'],':pd3'=>$data['puesto_deseado_3_anios'],':pd5'=>$data['puesto_deseado_5_anios']];
            for($a=1;$a<=3;$a++){foreach(['acciones','reskilling','upskilling','certificaciones'] as $f){$col="anio_{$a}_$f";$cols[]=$col;$vals[]=":$col";$p[":$col"]=$data[$col];}}
            foreach(['estrategias_internacionales','estrategias_nacionales','mentoria_deseada'] as $f){$cols[]=$f;$vals[]=":$f";$p[":$f"]=$data[$f];}
            $p[':idu']=$id_usuario;$p[':c']=$data['completado'];
            $conexion->prepare("INSERT INTO plan_carrera (id_usuario, ".implode(', ',$cols).", completado) VALUES (:idu, ".implode(', ',$vals).", :c)")->execute($p);
        }
        if ($data['completado']) marcarCompletado($pdo, $id_usuario, 'plan_carrera');
        $mensaje = "Plan guardado.";
        $st = $conexion->prepare("SELECT * FROM plan_carrera WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
        $st->execute([$id_usuario]);
        $plan = $st->fetch();
    } catch (PDOException $e) { $error = "Error: ".$e->getMessage(); }
}
$ruta_base = '../../';
include_once '../../includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="content-wrapper">
<div class="module-container">
<div class="hero-card">
    <h3><i class="fas fa-road mr-2"></i>Plan de Carrera</h3>
    <p>Diseña tu ruta de crecimiento profesional en <?= htmlspecialchars($especialidad) ?> a 3 años con reskilling, upskilling y certificaciones.</p>
    <?php if ($pg): ?><div class="pregunta-guia"><strong>Pregunta guía integradora:</strong> <?= htmlspecialchars($pg['texto']) ?></div><?php endif; ?>
</div>
<?php if ($mensaje): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php
$st_metas = $conexion->prepare("SELECT meta_1_descripcion, meta_2_descripcion, meta_3_descripcion FROM metas_smart WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st_metas->execute([$id_usuario]);
$metas_ref = $st_metas->fetch();
?>
<?php if ($metas_ref): ?>
<div style="background:rgba(45,212,191,.06);border:1px solid rgba(45,212,191,.2);border-radius:12px;padding:14px;margin-bottom:18px;">
    <div style="font-size:.78rem;font-weight:700;color:#2dd4bf;margin-bottom:6px;display:flex;align-items:center;gap:6px;"><i class="fas fa-check-double"></i> Tus metas SMART definidas</div>
    <ul style="margin:0;padding-left:16px;font-size:.75rem;color:var(--text2);line-height:1.7;">
        <?php for ($mi = 1; $mi <= 3; $mi++): $meta_key = "meta_{$mi}_descripcion"; if (!empty($metas_ref[$meta_key])): ?><li><?= htmlspecialchars($metas_ref[$meta_key]) ?></li><?php endif; endfor; ?>
    </ul>
    <div style="font-size:.7rem;color:var(--text3);margin-top:6px;"><i class="fas fa-info-circle"></i> Alinea tu plan de carrera con estas metas</div>
</div>
<?php endif; ?>

<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
<button type="button" class="quiz-btn" data-toggle="modal" data-target="#planModal"><i class="fas fa-<?= $plan ? 'edit' : 'plus' ?>"></i> <?= $plan ? 'Editar Plan' : 'Crear Plan' ?></button>
<?php if ($plan && !$plan['completado']): ?>
<form method="POST" id="formCompletarC" style="display:inline;">
    <?php $plan_fields = ['puesto_actual','puesto_deseado_3_anios','puesto_deseado_5_anios']; ?>
    <?php for ($ai = 1; $ai <= 3; $ai++): ?>
    <?php foreach (['acciones','reskilling','upskilling','certificaciones'] as $ff): ?>
    <?php $plan_fields[] = "anio_{$ai}_{$ff}"; ?>
    <?php endforeach; ?>
    <?php endfor; ?>
    <?php $plan_fields[] = 'estrategias_nacionales'; $plan_fields[] = 'estrategias_internacionales'; $plan_fields[] = 'mentoria_deseada'; ?>
    <?php foreach ($plan_fields as $f): ?>
    <input type="hidden" name="<?= $f ?>" value="<?= htmlspecialchars($plan[$f] ?? '') ?>">
    <?php endforeach; ?>
    <input type="hidden" name="guardar_plan" value="1">
    <input type="hidden" name="completado" value="1">
    <button type="button" class="quiz-btn quiz-btn-success" onclick="confirmarCompletarC()"><i class="fas fa-check-circle"></i> Marcar Completado</button>
</form>
<?php endif; ?>
</div>
<div id="planModal" class="modal fade" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:20px;overflow:hidden;background:var(--bg2);">
            <div class="modal-header" style="border:none;padding:16px 20px 0;">
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <h5 class="font-weight-bold" style="color:var(--text1);font-size:.95rem;"><i class="fas fa-road mr-2" style="color:#2dd4bf;"></i>Plan de Carrera 3 Años</h5>
                        <span id="cCounter" style="font-size:.75rem;font-weight:600;color:var(--text2);background:var(--bg3);padding:3px 10px;border-radius:6px;">1 / 5</span>
                    </div>
                    <div style="width:100%;height:5px;background:var(--bg3);border-radius:3px;overflow:hidden;">
                        <div id="cProgress" style="width:0%;height:100%;background:linear-gradient(90deg,#0d9488,#2dd4bf);border-radius:3px;transition:width .4s ease;"></div>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" style="margin-left:12px;font-size:1.5rem;color:var(--text2);opacity:1;text-shadow:none;float:none;font-weight:400;line-height:1;">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body" style="padding:16px 20px 4px;max-height:55vh;overflow-y:auto;">
                    <div class="c-step" data-step="1">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 10px;"><i class="fas fa-crosshairs mr-1" style="color:#2dd4bf;"></i> Posición Actual y Objetivo</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="modal-field"><label>Puesto actual</label><input type="text" name="puesto_actual" value="<?= htmlspecialchars($plan['puesto_actual'] ?? '') ?>" placeholder="Ej: Técnico de Mantenimiento"></div>
                            <div class="modal-field"><label>Puesto deseado en 3 años</label><input type="text" name="puesto_deseado_3_anios" value="<?= htmlspecialchars($plan['puesto_deseado_3_anios'] ?? '') ?>" placeholder="Ej: Supervisor de Mantenimiento"></div>
                        </div>
                        <div class="modal-field"><label>Puesto deseado en 5 años</label><input type="text" name="puesto_deseado_5_anios" value="<?= htmlspecialchars($plan['puesto_deseado_5_anios'] ?? '') ?>" placeholder="Ej: Jefe de Ingeniería de Mantenimiento"></div>
                    </div>
<?php
$anios_info = [
    1 => ['label' => 'Año 1', 'color' => '#3b82f6'],
    2 => ['label' => 'Año 2', 'color' => '#10b981'],
    3 => ['label' => 'Año 3', 'color' => '#f59e0b'],
];
foreach ($anios_info as $a => $info):
?>
                    <div class="c-step" data-step="<?= $a+1 ?>" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 10px;"><span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:6px;background:<?= $info['color'] ?>15;color:<?= $info['color'] ?>;font-size:.7rem;margin-right:6px;"><i class="fas fa-<?= $a ?>"></i></span> <?= $info['label'] ?> — Acciones y Capacitación</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="modal-field"><label style="color:#60a5fa;font-weight:700;">Acciones concretas</label><textarea name="anio_<?= $a ?>_acciones" rows="2" placeholder="Ej: Participar en proyecto de mejora continua"><?= htmlspecialchars($plan["anio_{$a}_acciones"] ?? '') ?></textarea></div>
                            <div class="modal-field"><label style="color:#34d399;font-weight:700;">Reskilling (nuevas habilidades)</label><textarea name="anio_<?= $a ?>_reskilling" rows="2" placeholder="Ej: Curso de PLC básico"><?= htmlspecialchars($plan["anio_{$a}_reskilling"] ?? '') ?></textarea></div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="modal-field"><label style="color:#fbbf24;font-weight:700;">Upskilling (profundizar)</label><textarea name="anio_<?= $a ?>_upskilling" rows="2" placeholder="Ej: Diagnóstico avanzado de fallas"><?= htmlspecialchars($plan["anio_{$a}_upskilling"] ?? '') ?></textarea></div>
                            <div class="modal-field"><label style="color:#a5b4fc;font-weight:700;">Certificaciones</label><textarea name="anio_<?= $a ?>_certificaciones" rows="2" placeholder="Ej: ISO 50001"><?= htmlspecialchars($plan["anio_{$a}_certificaciones"] ?? '') ?></textarea></div>
                        </div>
                    </div>
<?php endforeach; ?>
                    <div class="c-step" data-step="5" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 10px;"><i class="fas fa-globe-americas mr-1" style="color:#2dd4bf;"></i> Estrategias y Mentoría</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="modal-field"><label>Estrategias mercado nacional</label><textarea name="estrategias_nacionales" rows="3" placeholder="Ej: Networking en eventos del sector eléctrico peruano"><?= htmlspecialchars($plan['estrategias_nacionales'] ?? '') ?></textarea></div>
                            <div class="modal-field"><label>Estrategias mercado internacional</label><textarea name="estrategias_internacionales" rows="3" placeholder="Ej: Certificaciones internacionales, mejora de inglés"><?= htmlspecialchars($plan['estrategias_internacionales'] ?? '') ?></textarea></div>
                        </div>
                        <div class="modal-field"><label>Mentoría deseada</label><textarea name="mentoria_deseada" rows="2" placeholder="¿Qué tipo de mentor te gustaría tener?"><?= htmlspecialchars($plan['mentoria_deseada'] ?? '') ?></textarea></div>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:12px 20px 16px;display:flex;justify-content:space-between;">
                    <button type="button" id="cAnterior" class="quiz-btn quiz-btn-sm quiz-btn-secondary" style="display:none;" onclick="cNavigate(-1)"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <div style="display:flex;gap:8px;margin-left:auto;">
                        <button type="button" id="cSiguiente" class="quiz-btn quiz-btn-sm" onclick="cNavigate(1)">Siguiente <i class="fas fa-chevron-right"></i></button>
                        <button type="submit" id="cGuardar" name="guardar_plan" class="quiz-btn quiz-btn-sm quiz-btn-success" style="display:none;"><i class="fas fa-save"></i> Guardar Plan</button>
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
function confirmarCompletarC() {
    Swal.fire({
        title: '¿Marcar como completado?', text: 'Se guardará tu plan de carrera actual.',
        icon: 'question', showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-circle"></i> Sí, completar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981', cancelButtonColor: '#6b7280',
        background: 'var(--bg2)', color: 'var(--text1)',
    }).then(function(r) { if (r.isConfirmed) document.getElementById('formCompletarC').submit(); });
}
</script>
<?php if ($mensaje): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'success',title:'Plan de Carrera guardado',text:'Tu plan ha sido registrado correctamente.',timer:4000,timerProgressBar:true,showConfirmButton:true,confirmButtonColor:'#0ea5e9',background:'var(--bg2)',color:'var(--text1)'})});</script>
<?php endif; ?>
<?php include_once '../../includes/footer.php'; ?>
