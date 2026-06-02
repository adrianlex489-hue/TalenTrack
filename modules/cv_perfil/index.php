<?php
require_once '../../conf/verificar_acceso.php';
require_once '../../conf/database.php';
verificar_acceso();
$conexion = $pdo;
$id_usuario = (int)($_SESSION['id_usuario'] ?? 0);
$modulo_actual = 'cv_perfil';
verificarModuloAcceso($conexion, $id_usuario, $modulo_actual);
$mensaje = ''; $error = '';
$pg_arr = preguntasGuia(); $pg = $pg_arr[$modulo_actual] ?? null;
$st = $conexion->prepare("SELECT especialidad FROM usuarios WHERE id_usuario = ?");
$st->execute([$id_usuario]);
$usuario = $st->fetch();
$especialidad = $usuario['especialidad'] ?? '';
$st = $conexion->prepare("SELECT * FROM cv_perfil WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st->execute([$id_usuario]);
$cv = $st->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_cv'])) {
    $data = [
        'titulo_profesional' => $_POST['titulo_profesional'] ?? null,
        'resumen_profesional' => $_POST['resumen_profesional'] ?? null,
        'experiencia_1_puesto' => $_POST['experiencia_1_puesto'] ?? null,
        'experiencia_1_empresa' => $_POST['experiencia_1_empresa'] ?? null,
        'experiencia_1_inicio' => $_POST['experiencia_1_inicio'] ?: null,
        'experiencia_1_fin' => $_POST['experiencia_1_fin'] ?: null,
        'experiencia_1_logros' => $_POST['experiencia_1_logros'] ?? null,
        'experiencia_2_puesto' => $_POST['experiencia_2_puesto'] ?? null,
        'experiencia_2_empresa' => $_POST['experiencia_2_empresa'] ?? null,
        'experiencia_2_inicio' => $_POST['experiencia_2_inicio'] ?: null,
        'experiencia_2_fin' => $_POST['experiencia_2_fin'] ?: null,
        'experiencia_2_logros' => $_POST['experiencia_2_logros'] ?? null,
        'educacion_1_titulo' => $_POST['educacion_1_titulo'] ?? null,
        'educacion_1_institucion' => $_POST['educacion_1_institucion'] ?? null,
        'educacion_1_anio' => $_POST['educacion_1_anio'] ?? null,
        'educacion_2_titulo' => $_POST['educacion_2_titulo'] ?? null,
        'educacion_2_institucion' => $_POST['educacion_2_institucion'] ?? null,
        'educacion_2_anio' => $_POST['educacion_2_anio'] ?? null,
        'certificaciones' => $_POST['certificaciones'] ?? null,
        'habilidades_tecnicas' => $_POST['habilidades_tecnicas'] ?? null,
        'idiomas' => $_POST['idiomas'] ?? null,
        'linkedin_url' => $_POST['linkedin_url'] ?? null,
        'completado' => isset($_POST['completado']) ? 1 : 0,
    ];
    try {
        if ($cv) {
            $st = $conexion->prepare("UPDATE cv_perfil SET titulo_profesional=:titulo_profesional, resumen_profesional=:resumen_profesional, experiencia_1_puesto=:experiencia_1_puesto, experiencia_1_empresa=:experiencia_1_empresa, experiencia_1_inicio=:experiencia_1_inicio, experiencia_1_fin=:experiencia_1_fin, experiencia_1_logros=:experiencia_1_logros, experiencia_2_puesto=:experiencia_2_puesto, experiencia_2_empresa=:experiencia_2_empresa, experiencia_2_inicio=:experiencia_2_inicio, experiencia_2_fin=:experiencia_2_fin, experiencia_2_logros=:experiencia_2_logros, educacion_1_titulo=:educacion_1_titulo, educacion_1_institucion=:educacion_1_institucion, educacion_1_anio=:educacion_1_anio, educacion_2_titulo=:educacion_2_titulo, educacion_2_institucion=:educacion_2_institucion, educacion_2_anio=:educacion_2_anio, certificaciones=:certificaciones, habilidades_tecnicas=:habilidades_tecnicas, idiomas=:idiomas, linkedin_url=:linkedin_url, completado=:completado WHERE id_cv=:id");
            $data[':id'] = $cv['id_cv'];
        } else {
            $st = $conexion->prepare("INSERT INTO cv_perfil (id_usuario, titulo_profesional, resumen_profesional, experiencia_1_puesto, experiencia_1_empresa, experiencia_1_inicio, experiencia_1_fin, experiencia_1_logros, experiencia_2_puesto, experiencia_2_empresa, experiencia_2_inicio, experiencia_2_fin, experiencia_2_logros, educacion_1_titulo, educacion_1_institucion, educacion_1_anio, educacion_2_titulo, educacion_2_institucion, educacion_2_anio, certificaciones, habilidades_tecnicas, idiomas, linkedin_url, completado) VALUES (:id_usuario, :titulo_profesional, :resumen_profesional, :experiencia_1_puesto, :experiencia_1_empresa, :experiencia_1_inicio, :experiencia_1_fin, :experiencia_1_logros, :experiencia_2_puesto, :experiencia_2_empresa, :experiencia_2_inicio, :experiencia_2_fin, :experiencia_2_logros, :educacion_1_titulo, :educacion_1_institucion, :educacion_1_anio, :educacion_2_titulo, :educacion_2_institucion, :educacion_2_anio, :certificaciones, :habilidades_tecnicas, :idiomas, :linkedin_url, :completado)");
            $data[':id_usuario'] = $id_usuario;
        }
        $st->execute($data);
        if ($data['completado']) marcarCompletado($pdo, $id_usuario, 'cv_perfil');
        $mensaje = "CV guardado.";
        $st = $conexion->prepare("SELECT * FROM cv_perfil WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
        $st->execute([$id_usuario]);
        $cv = $st->fetch();
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
$ruta_base = '../../';
include_once '../../includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="content-wrapper">
<div class="module-container">
<div class="hero-card">
    <h3><i class="fas fa-file-alt mr-2"></i>CV Profesional y LinkedIn</h3>
    <p>Crea tu CV optimizado para el mercado técnico en <?= htmlspecialchars($especialidad) ?>.</p>
    <?php if ($pg): ?><div class="pregunta-guia"><strong>Pregunta guía <?= $pg['num'] ?>:</strong> <?= htmlspecialchars($pg['texto']) ?></div><?php endif; ?>
</div>
<?php if ($mensaje): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php
$st_pv = $conexion->prepare("SELECT propuesta_valor_resumen, proposito_profesional FROM propuesta_valor WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$st_pv->execute([$id_usuario]);
$pv_data = $st_pv->fetch();
?>
<?php if ($pv_data && $pv_data['propuesta_valor_resumen']): ?>
<div style="background:rgba(139,92,246,.06);border:1px solid rgba(139,92,246,.2);border-radius:12px;padding:14px;margin-bottom:18px;">
    <div style="font-size:.78rem;font-weight:700;color:#a5b4fc;margin-bottom:6px;display:flex;align-items:center;gap:6px;"><i class="fas fa-bullseye"></i> Tu propuesta de valor</div>
    <p style="font-size:.78rem;color:var(--text2);margin:0;line-height:1.5;"><?= htmlspecialchars(mb_substr($pv_data['propuesta_valor_resumen'], 0, 200)) ?></p>
    <div style="font-size:.7rem;color:var(--text3);margin-top:6px;"><i class="fas fa-info-circle"></i> Usa este resumen como base para tu perfil de CV y LinkedIn</div>
</div>
<?php endif; ?>

<div style="background:rgba(10,102,194,.06);border:1px solid rgba(10,102,194,.2);border-radius:12px;padding:14px;margin-bottom:18px;">
    <div style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;" onclick="toggleLinkedinGuide()">
        <div style="font-size:.78rem;font-weight:700;color:#0a66c2;display:flex;align-items:center;gap:6px;"><i class="fab fa-linkedin"></i> Guía de optimización de perfil LinkedIn</div>
        <i class="fas fa-chevron-down" id="linkedinChevron" style="color:#0a66c2;font-size:.7rem;transition:transform .3s;"></i>
    </div>
    <div id="linkedinGuide" style="display:none;margin-top:12px;border-top:1px solid rgba(10,102,194,.15);padding-top:10px;">
        <div style="font-size:.72rem;color:var(--text2);line-height:1.6;">
            <p style="margin:0 0 8px;"><strong style="color:#0a66c2;">1. Foto profesional</strong> — Usa una foto nítida con fondo neutro, vestimenta formal o semiformal. Los perfiles con foto reciben 21x más visitas.</p>
            <p style="margin:0 0 8px;"><strong style="color:#0a66c2;">2. Titular (Headline)</strong> — No pongas solo "Estudiante" o "Técnico". Sé específico: <em>"Técnico en Automatización Industrial | PLC, SCADA y Robótica | Buscando oportunidades en mantenimiento industrial"</em>.</p>
            <p style="margin:0 0 8px;"><strong style="color:#0a66c2;">3. Acerca de (About)</strong> — Usa tu resumen profesional del CV. Incluye: especialidad, años de experiencia, logros concretos y objetivo profesional. Máximo 3-4 párrafos.</p>
            <p style="margin:0 0 8px;"><strong style="color:#0a66c2;">4. Experiencia</strong> — Describe logros con métricas: "Reduje tiempos de mantenimiento en un 20%", "Coordiné equipo de 5 técnicos". Usa verbos de acción.</p>
            <p style="margin:0 0 8px;"><strong style="color:#0a66c2;">5. Educación y Certificaciones</strong> — Agrega todos tus cursos técnicos, certificaciones SENATI/TECSUP y cursos adicionales. LinkedIn prioriza perfiles completos.</p>
            <p style="margin:0 0 8px;"><strong style="color:#0a66c2;">6. Habilidades (Skills)</strong> — Agrega al menos 10 habilidades relevantes a tu especialidad. Pide recomendaciones de habilidades a compañeros y docentes.</p>
            <p style="margin:0 0 8px;"><strong style="color:#0a66c2;">7. Personaliza tu URL</strong> — Ej: <em>linkedin.com/in/tunombre-apellido</em>. Se ve más profesional y es fácil de compartir.</p>
            <p style="margin:0 0 4px;"><strong style="color:#0a66c2;">8. Modo #OpenToWork</strong> — Activa el banner "Abierto a oportunidades" para que reclutadores te encuentren más fácilmente. Especifica los cargos que buscas.</p>
        </div>
    </div>
</div>

<script>
function toggleLinkedinGuide() {
    var guide = document.getElementById('linkedinGuide');
    var chevron = document.getElementById('linkedinChevron');
    if (guide.style.display === 'none') {
        guide.style.display = 'block';
        chevron.style.transform = 'rotate(180deg)';
    } else {
        guide.style.display = 'none';
        chevron.style.transform = 'rotate(0deg)';
    }
}
</script>

<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
<button type="button" class="quiz-btn" data-toggle="modal" data-target="#cvModal"><i class="fas fa-<?= $cv ? 'edit' : 'plus' ?>"></i> <?= $cv ? 'Editar CV' : 'Crear CV' ?></button>
<?php if ($cv): ?>
<a href="generar_pdf.php" class="quiz-btn quiz-btn-success" style="text-decoration:none;" target="_blank"><i class="fas fa-file-pdf"></i> Descargar CV en PDF</a>
<?php endif; ?>
<?php if ($cv && !$cv['completado']): ?>
<form method="POST" id="formCompletarCV" style="display:inline;">
    <?php $cv_fields = ['titulo_profesional','resumen_profesional','experiencia_1_puesto','experiencia_1_empresa','experiencia_1_inicio','experiencia_1_fin','experiencia_1_logros','experiencia_2_puesto','experiencia_2_empresa','experiencia_2_inicio','experiencia_2_fin','experiencia_2_logros','educacion_1_titulo','educacion_1_institucion','educacion_1_anio','educacion_2_titulo','educacion_2_institucion','educacion_2_anio','certificaciones','habilidades_tecnicas','idiomas','linkedin_url']; ?>
    <?php foreach ($cv_fields as $f): ?>
    <input type="hidden" name="<?= $f ?>" value="<?= htmlspecialchars($cv[$f] ?? '') ?>">
    <?php endforeach; ?>
    <input type="hidden" name="guardar_cv" value="1">
    <input type="hidden" name="completado" value="1">
    <button type="button" class="quiz-btn quiz-btn-success" onclick="confirmarCompletarCV()"><i class="fas fa-check-circle"></i> Marcar Completado</button>
</form>
<?php endif; ?>
</div>
<div id="cvModal" class="modal fade" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:20px;overflow:hidden;background:var(--bg2);">
            <div class="modal-header" style="border:none;padding:16px 20px 0;">
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <h5 class="font-weight-bold" style="color:var(--text1);font-size:.95rem;"><i class="fas fa-file-alt mr-2" style="color:#a78bfa;"></i>Mi CV Profesional</h5>
                        <span id="cvCounter" style="font-size:.75rem;font-weight:600;color:var(--text2);background:var(--bg3);padding:3px 10px;border-radius:6px;">1 / 5</span>
                    </div>
                    <div style="width:100%;height:5px;background:var(--bg3);border-radius:3px;overflow:hidden;">
                        <div id="cvProgress" style="width:0%;height:100%;background:linear-gradient(90deg,#7c3aed,#a78bfa);border-radius:3px;transition:width .4s ease;"></div>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" style="margin-left:12px;font-size:1.5rem;color:var(--text2);opacity:1;text-shadow:none;float:none;font-weight:400;line-height:1;">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body" style="padding:16px 20px 4px;max-height:55vh;overflow-y:auto;">
                    <div class="cv-step" data-step="1">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 12px;"><i class="fas fa-user-circle mr-1" style="color:#a78bfa;"></i> Información Principal</p>
                        <div class="modal-field"><label>Título Profesional</label><input type="text" name="titulo_profesional" value="<?= htmlspecialchars($cv['titulo_profesional'] ?? '') ?>" placeholder="Ej: Técnico en <?= htmlspecialchars($especialidad) ?>"></div>
                        <div class="modal-field"><label>Resumen Profesional</label><textarea name="resumen_profesional" rows="3" placeholder="Escribe un resumen atractivo de tu perfil..."><?= htmlspecialchars($cv['resumen_profesional'] ?? '') ?></textarea></div>
                    </div>
                    <div class="cv-step" data-step="2" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 12px;"><i class="fas fa-briefcase mr-1" style="color:#a78bfa;"></i> Experiencia Laboral</p>
                        <div style="background:rgba(167,139,250,.06);border-radius:8px;padding:12px;margin-bottom:12px;">
                            <div style="font-size:.75rem;font-weight:600;color:var(--text2);margin-bottom:8px;">Experiencia más reciente</div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                                <div class="modal-field"><label>Puesto</label><input type="text" name="experiencia_1_puesto" value="<?= htmlspecialchars($cv['experiencia_1_puesto'] ?? '') ?>" placeholder="Ej: Técnico de Mantenimiento"></div>
                                <div class="modal-field"><label>Empresa</label><input type="text" name="experiencia_1_empresa" value="<?= htmlspecialchars($cv['experiencia_1_empresa'] ?? '') ?>" placeholder="Ej: TECNO SUR S.A."></div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:6px;">
                                <div class="modal-field"><label>Inicio</label><input type="date" name="experiencia_1_inicio" value="<?= htmlspecialchars($cv['experiencia_1_inicio'] ?? '') ?>"></div>
                                <div class="modal-field"><label>Fin</label><input type="date" name="experiencia_1_fin" value="<?= htmlspecialchars($cv['experiencia_1_fin'] ?? '') ?>"></div>
                            </div>
                            <div class="modal-field"><label>Logros</label><textarea name="experiencia_1_logros" rows="2" placeholder="Ej: Reduje paradas en 30%..."><?= htmlspecialchars($cv['experiencia_1_logros'] ?? '') ?></textarea></div>
                        </div>
                        <div style="background:var(--bg3);border-radius:8px;padding:12px;">
                            <div style="font-size:.75rem;font-weight:600;color:var(--text2);margin-bottom:8px;">Experiencia anterior</div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                                <div class="modal-field"><label>Puesto</label><input type="text" name="experiencia_2_puesto" value="<?= htmlspecialchars($cv['experiencia_2_puesto'] ?? '') ?>" placeholder="Ej: Asistente Técnico"></div>
                                <div class="modal-field"><label>Empresa</label><input type="text" name="experiencia_2_empresa" value="<?= htmlspecialchars($cv['experiencia_2_empresa'] ?? '') ?>" placeholder="Ej: Electro Industrial Perú"></div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:6px;">
                                <div class="modal-field"><label>Inicio</label><input type="date" name="experiencia_2_inicio" value="<?= htmlspecialchars($cv['experiencia_2_inicio'] ?? '') ?>"></div>
                                <div class="modal-field"><label>Fin</label><input type="date" name="experiencia_2_fin" value="<?= htmlspecialchars($cv['experiencia_2_fin'] ?? '') ?>"></div>
                            </div>
                            <div class="modal-field"><label>Logros</label><textarea name="experiencia_2_logros" rows="2" placeholder="Describe tus logros..."><?= htmlspecialchars($cv['experiencia_2_logros'] ?? '') ?></textarea></div>
                        </div>
                    </div>
                    <div class="cv-step" data-step="3" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 12px;"><i class="fas fa-graduation-cap mr-1" style="color:#a78bfa;"></i> Educación</p>
                        <div style="background:rgba(167,139,250,.06);border-radius:8px;padding:12px;margin-bottom:12px;">
                            <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:8px;">
                                <div class="modal-field"><label>Título / Carrera</label><input type="text" name="educacion_1_titulo" value="<?= htmlspecialchars($cv['educacion_1_titulo'] ?? '') ?>" placeholder="Ej: <?= htmlspecialchars($especialidad) ?>"></div>
                                <div class="modal-field"><label>Institución</label><input type="text" name="educacion_1_institucion" value="<?= htmlspecialchars($cv['educacion_1_institucion'] ?? '') ?>" placeholder="Ej: SENATI"></div>
                                <div class="modal-field"><label>Año</label><input type="text" name="educacion_1_anio" value="<?= htmlspecialchars($cv['educacion_1_anio'] ?? '') ?>" placeholder="2025"></div>
                            </div>
                        </div>
                        <div style="background:var(--bg3);border-radius:8px;padding:12px;">
                            <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:8px;">
                                <div class="modal-field"><label>Curso / Especialización</label><input type="text" name="educacion_2_titulo" value="<?= htmlspecialchars($cv['educacion_2_titulo'] ?? '') ?>" placeholder="Ej: Curso de PLC"></div>
                                <div class="modal-field"><label>Institución</label><input type="text" name="educacion_2_institucion" value="<?= htmlspecialchars($cv['educacion_2_institucion'] ?? '') ?>" placeholder="Ej: TECSUP"></div>
                                <div class="modal-field"><label>Año</label><input type="text" name="educacion_2_anio" value="<?= htmlspecialchars($cv['educacion_2_anio'] ?? '') ?>" placeholder="2024"></div>
                            </div>
                        </div>
                    </div>
                    <div class="cv-step" data-step="4" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 12px;"><i class="fas fa-certificate mr-1" style="color:#a78bfa;"></i> Certificaciones y Habilidades</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div class="modal-field"><label>Certificaciones</label><textarea name="certificaciones" rows="4" placeholder="Ej:&#10;- ISO 45001&#10;- Curso PLC Siemens"><?= htmlspecialchars($cv['certificaciones'] ?? '') ?></textarea></div>
                            <div class="modal-field"><label>Habilidades Técnicas</label><textarea name="habilidades_tecnicas" rows="4" placeholder="Ej:&#10;- Mantenimiento eléctrico&#10;- Lectura de planos"><?= htmlspecialchars($cv['habilidades_tecnicas'] ?? '') ?></textarea></div>
                        </div>
                    </div>
                    <div class="cv-step" data-step="5" style="display:none;">
                        <p style="font-size:.85rem;font-weight:600;color:var(--text1);margin:0 0 12px;"><i class="fas fa-link mr-1" style="color:#a78bfa;"></i> LinkedIn e Idiomas</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div class="modal-field"><label>Idiomas</label><input type="text" name="idiomas" value="<?= htmlspecialchars($cv['idiomas'] ?? '') ?>" placeholder="Ej: Inglés técnico intermedio, Español nativo"></div>
                            <div class="modal-field"><label>URL de LinkedIn</label><input type="text" name="linkedin_url" value="<?= htmlspecialchars($cv['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/in/tu-perfil"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:12px 20px 16px;display:flex;justify-content:space-between;">
                    <button type="button" id="cvAnterior" class="quiz-btn quiz-btn-sm quiz-btn-secondary" style="display:none;" onclick="cvNavigate(-1)"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <div style="display:flex;gap:8px;margin-left:auto;">
                        <button type="button" id="cvSiguiente" class="quiz-btn quiz-btn-sm" onclick="cvNavigate(1)">Siguiente <i class="fas fa-chevron-right"></i></button>
                        <button type="submit" id="cvGuardar" name="guardar_cv" class="quiz-btn quiz-btn-sm quiz-btn-success" style="display:none;"><i class="fas fa-save"></i> Guardar CV</button>
                    </div>
                </div>
                <input type="hidden" name="completado" value="<?= $cv && $cv['completado'] ? 1 : 0 ?>">
            </form>
        </div>
    </div>
</div>
</div>
</div>
<script src="js/script.js"></script>
<script>
function confirmarCompletarCV() {
    Swal.fire({
        title: '¿Marcar como completado?',
        text: 'Se guardará tu CV actual.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-circle"></i> Sí, completar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981', cancelButtonColor: '#6b7280',
        background: 'var(--bg2)', color: 'var(--text1)',
    }).then(function(r) { if (r.isConfirmed) document.getElementById('formCompletarCV').submit(); });
}
</script>
<?php if ($mensaje): ?>
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'success',title:'CV guardado',text:'Tu CV y perfil han sido registrados correctamente.',timer:4000,timerProgressBar:true,showConfirmButton:true,confirmButtonColor:'#0ea5e9',background:'var(--bg2)',color:'var(--text1)'})});</script>
<?php endif; ?>
<?php include_once '../../includes/footer.php'; ?>
