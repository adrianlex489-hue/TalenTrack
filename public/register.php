<?php
session_start();
require_once '../conf/database.php';
$conexion = $pdo;
$error_message = '';
$success_message = '';

$es_google = isset($_GET['google']) && $_GET['google'] === '1';
$es_complete = isset($_GET['complete']) && $_GET['complete'] === '1';

if ($es_google) {
    $nombre_google = $_SESSION['google_temp_name'] ?? '';
    $email_google = $_SESSION['google_temp_email'] ?? '';
    if (empty($nombre_google) || empty($email_google)) {
        header("Location: login.php"); exit;
    }
}

if ($es_complete) {
    $id_complete = $_SESSION['id_usuario'] ?? 0;
    if (!$id_complete) { header("Location: login.php"); exit; }
    $st = $pdo->prepare("SELECT nombre_completo, email, especialidad FROM usuarios WHERE id_usuario = ?");
    $st->execute([$id_complete]);
    $user_complete = $st->fetch();
    if (!$user_complete) { header("Location: login.php"); exit; }
}

if (!$es_google && !$es_complete) {
    if (isset($_SESSION['id_usuario'])) { header("Location: dashboard.php"); exit; }
}

$carreras = [
    'Electricidad Industrial',
    'Automatización Industrial',
    'Electrónica',
    'Mecánica de Mantenimiento',
    'Electromecánica',
    'Instrumentación Industrial',
    'Energías Renovables',
    'Soldadura Industrial',
    'Refrigeración y Climatización',
    'Redes y Telecomunicaciones',
    'Ingeniería de Software',
];

$carreras_data = [
    'Electricidad Industrial'     => ['icon' => 'fa-bolt', 'desc' => 'Instalaciones, mantenimiento y proyectos eléctricos industriales'],
    'Automatización Industrial'   => ['icon' => 'fa-robot', 'desc' => 'PLC, SCADA, robótica y control de procesos'],
    'Electrónica'                 => ['icon' => 'fa-microchip', 'desc' => 'Circuitos, microcontroladores y equipos electrónicos'],
    'Mecánica de Mantenimiento'   => ['icon' => 'fa-cogs', 'desc' => 'Mantenimiento predictivo, preventivo y correctivo'],
    'Electromecánica'             => ['icon' => 'fa-industry', 'desc' => 'Sistemas eléctricos y mecánicos integrados'],
    'Instrumentación Industrial'  => ['icon' => 'fa-sliders-h', 'desc' => 'Medición, control y calibración de instrumentos'],
    'Energías Renovables'         => ['icon' => 'fa-solar-panel', 'desc' => 'Energía solar, eólica y eficiencia energética'],
    'Soldadura Industrial'        => ['icon' => 'fa-fire', 'desc' => 'Procesos de soldadura y certificación AWS'],
    'Refrigeración y Climatización' => ['icon' => 'fa-snowflake', 'desc' => 'Sistemas HVAC, refrigeración comercial e industrial'],
    'Redes y Telecomunicaciones'  => ['icon' => 'fa-network-wired', 'desc' => 'Redes, fibra óptica y comunicaciones'],
    'Ingeniería de Software'      => ['icon' => 'fa-code', 'desc' => 'Desarrollo, cloud, bases de datos y metodologías ágiles'],
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($es_google) {
        $nombre   = $_SESSION['google_temp_name'] ?? '';
        $email    = $_SESSION['google_temp_email'] ?? '';
        $telefono = trim($_POST['telefono'] ?? '');
        $especialidad = trim($_POST['especialidad'] ?? '');
        $institucion = trim($_POST['institucion'] ?? '');
        $password   = $_POST['password'] ?? '';
        $confirmar  = $_POST['confirmar_password'] ?? '';

        if ($especialidad === '') {
            $error_message = "Selecciona tu especialidad.";
        } elseif (!in_array($especialidad, $carreras)) {
            $error_message = "Seleccione una especialidad válida.";
        } elseif ($password !== '' && strlen($password) < 6) {
            $error_message = "La contraseña debe tener al menos 6 caracteres.";
        } elseif ($password !== '' && $password !== $confirmar) {
            $error_message = "Las contraseñas no coinciden.";
        } else {
            try {
                $hash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : '';
                $check = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE email = :e LIMIT 1");
                $check->execute([':e' => $email]);
                $existing = $check->fetch();
                if ($existing) {
                    $sql = "UPDATE usuarios SET especialidad = :es, telefono = :t, institucion = :ins" . ($hash !== '' ? ", clave = :c" : "") . " WHERE id_usuario = :id";
                    $params = [':es' => $especialidad, ':t' => $telefono ?: null, ':ins' => $institucion ?: null, ':id' => $existing['id_usuario']];
                    if ($hash !== '') $params[':c'] = $hash;
                    $upd = $conexion->prepare($sql);
                    $upd->execute($params);
                    session_regenerate_id(false);
                    $_SESSION['id_usuario'] = (int)$existing['id_usuario'];
                    $_SESSION['nombre_completo'] = $nombre;
                    $_SESSION['email'] = $email;
                    $_SESSION['especialidad'] = $especialidad;
                    unset($_SESSION['google_temp_name'], $_SESSION['google_temp_email']);
                    $_SESSION['swal_login'] = ['nombre' => $nombre];
                    session_write_close();
                    header("Location: dashboard.php"); exit;
                } else {
                    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, email, clave, telefono, especialidad, institucion, estado, fecha_registro) VALUES (:n, :e, :c, :t, :es, :ins, 1, NOW())");
                    $stmt->execute([':n' => $nombre, ':e' => $email, ':c' => $hash, ':t' => $telefono ?: null, ':es' => $especialidad, ':ins' => $institucion ?: null]);
                    $id = $pdo->lastInsertId();
                    session_regenerate_id(false);
                    $_SESSION['id_usuario'] = (int)$id;
                    $_SESSION['nombre_completo'] = $nombre;
                    $_SESSION['email'] = $email;
                    $_SESSION['especialidad'] = $especialidad;
                    unset($_SESSION['google_temp_name'], $_SESSION['google_temp_email']);
                    $_SESSION['swal_login'] = ['nombre' => $nombre];
                    session_write_close();
                    header("Location: dashboard.php"); exit;
                }
            } catch (PDOException $e) {
                error_log("Error BD registro: " . $e->getMessage());
                $error_message = "Error interno del servidor. Intente más tarde.";
            }
        }
    } elseif ($es_complete) {
        $telefono = trim($_POST['telefono'] ?? '');
        $especialidad = trim($_POST['especialidad'] ?? '');
        $institucion = trim($_POST['institucion'] ?? '');
        $password   = $_POST['password'] ?? '';
        $confirmar  = $_POST['confirmar_password'] ?? '';

        if (!in_array($especialidad, $carreras)) {
            $error_message = "Seleccione una especialidad válida.";
        } elseif ($password !== '' && strlen($password) < 6) {
            $error_message = "La contraseña debe tener al menos 6 caracteres.";
        } elseif ($password !== '' && $password !== $confirmar) {
            $error_message = "Las contraseñas no coinciden.";
        } else {
            $hash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : '';
            $sql = "UPDATE usuarios SET especialidad = :es, telefono = :t, institucion = :ins" . ($hash !== '' ? ", clave = :c" : "") . " WHERE id_usuario = :id";
            $params = [':es' => $especialidad, ':t' => $telefono ?: null, ':ins' => $institucion ?: null, ':id' => $id_complete];
            if ($hash !== '') $params[':c'] = $hash;
            $upd = $pdo->prepare($sql);
            $upd->execute($params);
            $_SESSION['especialidad'] = $especialidad;
            $_SESSION['swal_login'] = ['nombre' => $_SESSION['nombre_completo'] ?? 'Usuario'];
            header("Location: dashboard.php"); exit;
        }
    } else {
        $nombre     = trim($_POST['nombre_completo'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $password   = $_POST['password'] ?? '';
        $confirmar  = $_POST['confirmar_password'] ?? '';
        $telefono   = trim($_POST['telefono'] ?? '');
        $especialidad = trim($_POST['especialidad'] ?? '');
        $institucion = trim($_POST['institucion'] ?? '');

        if ($nombre === '' || $email === '' || $password === '' || $especialidad === '') {
            $error_message = "Todos los campos obligatorios deben estar llenos.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Ingrese un correo electrónico válido.";
        } elseif (strlen($password) < 6) {
            $error_message = "La contraseña debe tener al menos 6 caracteres.";
        } elseif ($password !== $confirmar) {
            $error_message = "Las contraseñas no coinciden.";
        } elseif (!in_array($especialidad, $carreras)) {
            $error_message = "Seleccione una especialidad válida.";
        } else {
            try {
                $check = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE email = :e LIMIT 1");
                $check->execute([':e' => $email]);
                if ($check->fetch()) {
                    $error_message = "El correo electrónico ya está registrado.";
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, email, clave, telefono, especialidad, institucion, estado, fecha_registro) VALUES (:n, :e, :c, :t, :es, :ins, 1, NOW())");
                    $stmt->execute([
                        ':n'   => $nombre,
                        ':e'   => $email,
                        ':c'   => $hash,
                        ':t'   => $telefono ?: null,
                        ':es'  => $especialidad,
                        ':ins' => $institucion ?: null,
                    ]);
                    $success_message = "Registro exitoso. Ahora puedes iniciar sesión.";
                    $_POST = [];
                }
            } catch (PDOException $e) {
                error_log("Error BD registro: " . $e->getMessage());
                $error_message = "Error interno del servidor. Intente más tarde.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TECNO SUR S.A. - Registro</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--tec:#0c4a6e;--tec-claro:#0ea5e9;--tec-med:#0369a1;--celeste:#38bdf8;--oscuro:#0b1a2e;--blanco:#ffffff;}
html,body{height:100%;font-family:'Inter',sans-serif;overflow:hidden;background:linear-gradient(160deg,#0b1a2e 0%,#0c4a6e 45%,#0369a1 80%,#0ea5e9 100%);}
.register-wrapper{display:flex;height:100vh;width:100vw;align-items:center;justify-content:center;padding:20px;overflow-y:auto;}
.register-card{width:600px;max-width:100%;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 40px 100px rgba(0,0,0,.5);position:relative;animation:cardSlide .6s cubic-bezier(.22,1,.36,1) both;}
@keyframes cardSlide{from{opacity:0;transform:translateY(40px) scale(.95);}to{opacity:1;transform:translateY(0) scale(1);}}
.register-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#0b1a2e,#0c4a6e,#0ea5e9,#38bdf8);background-size:300% 100%;animation:gradientSlide 4s ease infinite;}
@keyframes gradientSlide{0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;}}
.register-header{padding:24px 32px 16px;text-align:center;}
.register-header .avatar{width:68px;height:68px;margin:0 auto 12px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);border-radius:18px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(14,165,233,.35);}
.register-header .avatar i{color:#fff;font-size:1.7rem;}
.register-header h2{font-size:1.4rem;font-weight:700;color:#111827;margin-bottom:4px;}
.register-header p{color:#6b7280;font-size:.82rem;}
.register-body{padding:0 32px 24px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media(max-width:600px){.form-row{grid-template-columns:1fr;}}
.field-group{margin-bottom:12px;animation:fadeUp .5s ease both;}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
.field-group label{display:block;font-size:.72rem;font-weight:600;color:#374151;margin-bottom:4px;text-transform:uppercase;letter-spacing:.5px;}
.field-wrap{position:relative;}
.field-wrap input,.field-wrap select{width:100%;padding:10px 14px 10px 38px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.85rem;font-family:'Inter',sans-serif;color:#111827;background:#f8fafc;transition:border-color .25s,box-shadow .25s,background .25s;outline:none;-webkit-appearance:none;}
.field-wrap select{padding-left:14px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%239ca3af' d='M6 8L1 3h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;cursor:pointer;}
.field-wrap input:focus,.field-wrap select:focus{border-color:#0ea5e9;background:#fff;box-shadow:0 0 0 3px rgba(14,165,233,.12);}
.field-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:.82rem;pointer-events:none;transition:color .25s;}
.field-wrap:focus-within .field-icon{color:#0ea5e9;}
.field-wrap select + .field-icon{display:none;}
.info-badge{background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:10px 14px;margin-bottom:12px;display:flex;align-items:flex-start;gap:10px;font-size:.78rem;color:#1e40af;line-height:1.4;}
.info-badge i{color:#3b82f6;font-size:.9rem;margin-top:1px;}
.alert{margin-bottom:12px;padding:10px 14px;border-radius:10px;display:flex;align-items:flex-start;gap:10px;font-size:.82rem;animation:shakeIn .5s ease both;}
@keyframes shakeIn{0%{transform:translateX(-8px);opacity:0;}20%{transform:translateX(8px);}40%{transform:translateX(-5px);}60%{transform:translateX(5px);}80%{transform:translateX(-2px);}100%{opacity:1;transform:translateX(0);}}
.alert-error{background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #e74c3c;color:#7f1d1d;}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;border-left:4px solid #22c55e;color:#166534;}
.btn-register{width:100%;padding:13px;background:linear-gradient(135deg,#0c4a6e 0%,#0ea5e9 100%);color:#fff;border:none;border-radius:10px;font-size:.9rem;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 18px rgba(14,165,233,.35);transition:transform .2s,box-shadow .2s;}
.btn-register:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(14,165,233,.45);}
.btn-register:active{transform:translateY(0);}
.divider{display:flex;align-items:center;gap:12px;margin:10px 0;color:#d1d5db;font-size:.72rem;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:#e5e7eb;}
.form-footer{text-align:center;color:#9ca3af;font-size:.78rem;margin-top:10px;}
.form-footer a{color:#0c4a6e;font-weight:600;text-decoration:none;}
.form-footer a:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="register-wrapper">
<div class="register-card">
<div class="register-header">
<div class="avatar"><i class="fas fa-user-plus"></i></div>
<h2>Crear tu Cuenta</h2>
<p>Regístrate en el programa de empleabilidad de TECNO SUR S.A.</p>
</div>
<div class="register-body">
<?php if (!empty($error_message)): ?>
<div class="alert alert-error"><i class="fas fa-exclamation-circle" style="margin-top:2px;"></i><span><?= htmlspecialchars($error_message) ?></span></div>
<?php endif; ?>
<?php if (!empty($success_message)): ?>
<div class="alert alert-success"><i class="fas fa-check-circle" style="margin-top:2px;"></i><span><?= htmlspecialchars($success_message) ?></span></div>
<?php endif; ?>
<?php if ($es_google || $es_complete): ?>
<div class="info-badge" style="background:#f0f9ff;border-color:#bae6fd;"><i class="fab fa-google" style="color:#ea4335;"></i><span>Registrado con Google. Solo falta completar tu perfil para acceder al programa.</span></div>
<form action="register.php<?= $es_google ? '?google=1' : '?complete=1' ?>" method="POST" autocomplete="off">
<div class="form-row">
<div class="field-group">
<label><i class="fas fa-user" style="margin-right:4px;"></i>Nombre Completo</label>
<div class="field-wrap">
<i class="fas fa-user field-icon"></i>
<input type="text" value="<?= htmlspecialchars($es_google ? $nombre_google : $user_complete['nombre_completo']) ?>" disabled style="opacity:.7;">
</div>
</div>
<div class="field-group">
<label><i class="fas fa-envelope" style="margin-right:4px;"></i>Correo Electrónico</label>
<div class="field-wrap">
<i class="fas fa-envelope field-icon"></i>
<input type="email" value="<?= htmlspecialchars($es_google ? $email_google : $user_complete['email']) ?>" disabled style="opacity:.7;">
</div>
</div>
</div>
<?php else: ?>
<div class="info-badge"><i class="fas fa-industry"></i><span>Ingresa tus datos para acceder a las herramientas de desarrollo profesional. Selecciona la <strong>carrera técnica</strong> que estudiaste o ejerces.</span></div>
<form action="register.php" method="POST" autocomplete="off">
<div class="form-row">
<div class="field-group">
<label><i class="fas fa-user" style="margin-right:4px;"></i>Nombre Completo *</label>
<div class="field-wrap">
<i class="fas fa-user field-icon"></i>
<input type="text" name="nombre_completo" placeholder="Ej: Juan Pérez López" value="<?= htmlspecialchars($_POST['nombre_completo'] ?? '') ?>" required>
</div>
</div>
<div class="field-group">
<label><i class="fas fa-envelope" style="margin-right:4px;"></i>Correo Electrónico *</label>
<div class="field-wrap">
<i class="fas fa-envelope field-icon"></i>
<input type="email" name="email" placeholder="correo@ejemplo.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
</div>
</div>
</div>
<?php endif; ?>
<div class="field-group">
<label><i class="fas fa-phone" style="margin-right:4px;"></i>Teléfono</label>
<div class="field-wrap">
<i class="fas fa-phone field-icon"></i>
<input type="text" name="telefono" placeholder="Ej: 987654321" value="<?= htmlspecialchars($_POST['telefono'] ?? ($es_complete ? ($user_complete['telefono'] ?? '') : '')) ?>">
</div>
</div>
<div class="form-row">
<div class="field-group">
<label><i class="fas fa-microchip" style="margin-right:4px;"></i>Carrera / Especialidad *</label>
<div>
    <input type="hidden" name="especialidad" id="especialidad_input" value="<?= htmlspecialchars($_POST['especialidad'] ?? ($es_complete ? ($user_complete['especialidad'] ?? '') : '')) ?>" required>
    <button type="button" id="btnSeleccionarCarrera" class="btn-carrera-select" onclick="$('#modalCarreras').modal('show');" style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.85rem;font-family:'Inter',sans-serif;color:#9ca3af;background:#f8fafc;cursor:pointer;display:flex;align-items:center;gap:10px;text-align:left;transition:border-color .25s,box-shadow .25s,background .25s;outline:none;">
        <i class="fas fa-microchip" style="color:#9ca3af;font-size:.9rem;"></i>
        <span id="carreraSelectedText">Selecciona tu especialidad...</span>
        <i class="fas fa-chevron-down ml-auto" style="color:#9ca3af;font-size:.7rem;"></i>
    </button>
    <div id="carreraError" style="display:none;color:#e74c3c;font-size:.72rem;margin-top:4px;">Debes seleccionar una especialidad.</div>
</div>
</div>
<div class="field-group">
<label><i class="fas fa-graduation-cap" style="margin-right:4px;"></i>Institución</label>
<div class="field-wrap">
<i class="fas fa-graduation-cap field-icon"></i>
<input type="text" name="institucion" placeholder="Ej: SENATI, TECSUP, SENCICO" value="<?= htmlspecialchars($_POST['institucion'] ?? ($es_complete ? ($user_complete['institucion'] ?? '') : '')) ?>">
</div>
</div>
</div>
<div class="form-row">
<div class="field-group">
<label><i class="fas fa-lock" style="margin-right:4px;"></i>Contraseña<?= !$es_google && !$es_complete ? ' *' : '' ?></label>
<div class="field-wrap">
<i class="fas fa-lock field-icon"></i>
<input type="password" name="password" placeholder="Mínimo 6 caracteres" <?= !$es_google && !$es_complete ? 'required' : '' ?>>
</div>
</div>
<div class="field-group">
<label><i class="fas fa-check-circle" style="margin-right:4px;"></i>Confirmar<?= !$es_google && !$es_complete ? ' *' : '' ?></label>
<div class="field-wrap">
<i class="fas fa-check-circle field-icon"></i>
<input type="password" name="confirmar_password" placeholder="Repite la contraseña" <?= !$es_google && !$es_complete ? 'required' : '' ?>>
</div>
</div>
</div>
<button type="submit" class="btn-register <?= $es_google || $es_complete ? '' : '' ?>"><i class="fas <?= $es_google || $es_complete ? 'fa-check' : 'fa-user-plus' ?>"></i> <?= $es_google || $es_complete ? 'Guardar y Acceder' : 'Crear Cuenta' ?></button>
</form>
<div class="divider"><?= $es_google || $es_complete ? '¿No eres tú?' : '¿Ya tienes cuenta?' ?></div>
<div class="form-footer">
<?php if ($es_google || $es_complete): ?>
<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión y crear otra cuenta</a>
<?php else: ?>
<a href="login.php"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a>
<?php endif; ?>
</div>
</div>
</div>
</div>
</div>

<!-- Modal Carreras (compacto + animación) -->
<div class="modal fade" id="modalCarreras" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content modal-carreras-content">
      <div class="modal-header modal-carreras-header">
        <div>
          <h5 class="font-weight-bold" style="font-size:1rem;color:#111827;"><i class="fas fa-th-large mr-2" style="color:#0ea5e9;"></i>Selecciona tu Carrera</h5>
          <p style="font-size:.75rem;color:#6b7280;margin:2px 0 0;">Elige la especialidad que estudiaste o ejerces</p>
        </div>
        <button type="button" class="close" data-dismiss="modal" style="font-size:1.4rem;color:#6b7280;">&times;</button>
      </div>
      <div class="modal-body modal-carreras-body">
        <div class="carreras-grid">
          <?php $chunks = array_chunk($carreras_data, ceil(count($carreras_data) / 2), true); ?>
          <?php foreach ($chunks as $col): ?>
          <div class="carreras-col">
            <?php foreach ($col as $carrera => $data): ?>
            <button type="button" class="carrera-option" data-value="<?= htmlspecialchars($carrera) ?>" onclick="seleccionarCarrera('<?= htmlspecialchars($carrera, ENT_QUOTES) ?>', this)">
              <div class="co-icon"><i class="fas <?= $data['icon'] ?>"></i></div>
              <div class="co-text">
                <div class="co-title"><?= htmlspecialchars($carrera) ?></div>
                <div class="co-desc"><?= htmlspecialchars($data['desc']) ?></div>
              </div>
              <i class="fas fa-check-circle co-check"></i>
            </button>
            <?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="modal-footer modal-carreras-footer">
        <button type="button" class="btn-cancelar" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn-confirmar" id="btnConfirmarCarrera"><i class="fas fa-check mr-1"></i> Confirmar</button>
      </div>
    </div>
  </div>
</div>

<style>
/* Botón selector */
.btn-carrera-select:hover{border-color:#0ea5e9 !important;background:#fff !important;}
.btn-carrera-select:focus,.btn-carrera-select:active{border-color:#0ea5e9 !important;box-shadow:0 0 0 3px rgba(14,165,233,.12)!important;background:#fff!important;}
#carreraSelectedText{flex:1;text-align:left;}

/* Modal compacto */
.modal-carreras-content{border:none;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 25px 60px rgba(0,0,0,.15);}
.modal-carreras-header{border:none;padding:18px 20px 0;background:#fff;}
.modal-carreras-body{padding:12px 16px 8px;max-height:60vh;overflow-y:auto;background:#fff;}
.modal-carreras-footer{border:none;padding:4px 16px 14px;background:#fff;display:flex;gap:8px;justify-content:flex-end;}

/* Grid de 2 columnas */
.carreras-grid{display:flex;gap:8px;}
.carreras-col{flex:1;display:flex;flex-direction:column;gap:6px;}

/* Opciones compactas */
.carrera-option{display:flex;align-items:center;gap:10px;padding:10px 12px;border:1.5px solid #e5e7eb;border-radius:10px;background:#fff;cursor:pointer;text-align:left;transition:all .2s;font-family:'Inter',sans-serif;width:100%;}
.carrera-option:hover{border-color:#0ea5e9!important;background:#f0f9ff!important;}
.carrera-option.selected{border-color:#0ea5e9!important;background:#f0f9ff!important;}
.carrera-option.selected .co-check{opacity:1!important;}
.carrera-option .co-icon{width:34px;height:34px;border-radius:8px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.carrera-option .co-icon i{color:#fff;font-size:.78rem;}
.carrera-option .co-text{flex:1;min-width:0;}
.carrera-option .co-title{font-size:.78rem;font-weight:700;color:#111827;margin-bottom:1px;}
.carrera-option .co-desc{font-size:.64rem;color:#6b7280;line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.carrera-option .co-check{color:#0ea5e9;font-size:.9rem;opacity:0;transition:opacity .2s;flex-shrink:0;}

/* Botones footer */
.btn-cancelar{background:transparent;border:none;color:#6b7280;font-size:.82rem;font-weight:600;cursor:pointer;padding:8px 16px;border-radius:8px;transition:background .2s;font-family:'Inter',sans-serif;}
.btn-cancelar:hover{background:#f3f4f6;}
.btn-confirmar{background:linear-gradient(135deg,#0c4a6e,#0ea5e9);color:#fff;border:none;font-weight:600;font-size:.82rem;border-radius:8px;padding:8px 20px;cursor:pointer;transition:opacity .2s;font-family:'Inter',sans-serif;}
.btn-confirmar:hover{opacity:.9;}

/* Animación de entrada */
.modal.modal-carreras .modal-dialog{transform:scale(.85);transition:transform .3s cubic-bezier(.34,1.56,.64,1),opacity .25s;opacity:0;}
.modal.modal-carreras.show .modal-dialog{transform:scale(1);opacity:1;}
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
var carreraSeleccionada = '<?= htmlspecialchars(addslashes($_POST['especialidad'] ?? ''), ENT_QUOTES) ?>';

function seleccionarCarrera(valor, btn) {
    document.querySelectorAll('.carrera-option').forEach(function(el) {
        el.classList.remove('selected');
    });
    btn.classList.add('selected');
    carreraSeleccionada = valor;
}

function actualizarInputCarrera() {
    var input = document.getElementById('especialidad_input');
    var text  = document.getElementById('carreraSelectedText');
    var err   = document.getElementById('carreraError');
    if (carreraSeleccionada) {
        input.value = carreraSeleccionada;
        text.textContent = carreraSeleccionada;
        text.style.color = '#111827';
        err.style.display = 'none';
    } else {
        input.value = '';
        text.textContent = 'Selecciona tu especialidad...';
        text.style.color = '#9ca3af';
    }
}

document.getElementById('btnConfirmarCarrera').addEventListener('click', function() {
    actualizarInputCarrera();
    $('#modalCarreras').modal('hide');
});

// Animación del modal
$('#modalCarreras').on('show.bs.modal', function(){$(this).addClass('modal-carreras');});
$('#modalCarreras').on('hide.bs.modal', function(){$(this).removeClass('modal-carreras');});

document.querySelector('form').addEventListener('submit', function(e) {
    if (!carreraSeleccionada) {
        e.preventDefault();
        document.getElementById('carreraError').style.display = 'block';
        document.getElementById('btnSeleccionarCarrera').style.borderColor = '#e74c3c';
    }
});

// Preselect on page load
window.addEventListener('DOMContentLoaded', function() {
    if (carreraSeleccionada) {
        actualizarInputCarrera();
        document.querySelectorAll('.carrera-option').forEach(function(el) {
            if (el.getAttribute('data-value') === carreraSeleccionada) {
                el.classList.add('selected');
            }
        });
    }
});
</script>
</body>
</html>
