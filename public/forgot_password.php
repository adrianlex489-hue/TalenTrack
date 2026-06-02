<?php
session_start();
if (isset($_SESSION['id_usuario'])) { header("Location: dashboard.php"); exit; }
require_once '../conf/database.php';
require_once '../conf/mail.php';
$mensaje = ''; $error = ''; $email_enviado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $error = 'Ingresa tu correo electrónico.';
    } else {
        $st = $pdo->prepare("SELECT id_usuario, nombre_completo, email FROM usuarios WHERE email = :e LIMIT 1");
        $st->execute([':e' => $email]);
        $user = $st->fetch();
        if (!$user) {
            $error = 'El correo ingresado no está registrado en el sistema.';
        } else {
            $st = $pdo->prepare("DELETE FROM password_reset_codes WHERE email = :e AND expira < NOW()");
            $st->execute([':e' => $email]);
            $st = $pdo->prepare("SELECT COUNT(*) FROM password_reset_codes WHERE email = :e AND usado = 0 AND expira > NOW()");
            $st->execute([':e' => $email]);
            $activos = (int)$st->fetchColumn();
            if ($activos >= 3) {
                $error = 'Ya tienes 3 códigos activos. Espera a que expiren o úsalos antes de solicitar otro.';
            } else {
                $codigo = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $expira = date('Y-m-d H:i:s', strtotime('+20 minutes'));
                $st = $pdo->prepare("INSERT INTO password_reset_codes (email, codigo, expira) VALUES (:e, :c, :ex)");
                $st->execute([':e' => $email, ':c' => $codigo, ':ex' => $expira]);
                $html = '
                <div style="font-family:Inter,sans-serif;max-width:520px;margin:0 auto;">
                    <div style="text-align:center;padding:24px 0;background:linear-gradient(135deg,#0b1a2e,#0c4a6e,#0ea5e9);border-radius:16px 16px 0 0;">
                        <div style="width:80px;height:80px;margin:0 auto;background:rgba(255,255,255,.12);border-radius:50%;display:flex;align-items:center;justify-content:center;border:3px solid rgba(255,255,255,.3);">
                            <span style="color:#fff;font-size:2rem;font-weight:900;">TS</span>
                        </div>
                        <h2 style="color:#fff;margin:12px 0 0;font-size:1.3rem;">Restablecer Contraseña</h2>
                    </div>
                    <div style="padding:28px 24px;background:#fff;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 16px 16px;">
                        <p style="color:#374151;font-size:.92rem;margin:0 0 16px;">Hola <strong>'.htmlspecialchars($user['nombre_completo']).'</strong>,</p>
                        <p style="color:#6b7280;font-size:.84rem;margin:0 0 20px;">Recibimos una solicitud para restablecer tu contraseña en <strong>TECNO SUR S.A.</strong> Usa el siguiente código de verificación:</p>
                        <div style="text-align:center;padding:18px;background:#f0f9ff;border:1px solid #bae6fd;border-radius:12px;margin-bottom:20px;">
                            <span style="font-size:2rem;font-weight:800;letter-spacing:8px;color:#0c4a6e;font-family:monospace;">'.$codigo.'</span>
                        </div>
                        <p style="color:#6b7280;font-size:.78rem;margin:0 0 20px;">Este código expira en <strong>20 minutos</strong>. Si no solicitaste este cambio, ignora este mensaje.</p>
                        <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0;">
                        <p style="color:#9ca3af;font-size:.72rem;margin:0;text-align:center;">&copy; '.date('Y').' TECNO SUR S.A. &mdash; Empleabilidad Profesional</p>
                    </div>
                </div>';
                if (enviarCorreo($email, $user['nombre_completo'], 'Código de verificación - TECNO SUR S.A.', $html)) {
                    $email_enviado = $email;
                    $mensaje = 'Hemos enviado un código de verificación a tu correo.';
                } else {
                    $error = 'Error al enviar el correo. Intenta de nuevo.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Recuperar Contraseña | TECNO SUR S.A.</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--tec:#0c4a6e;--tec-claro:#0ea5e9;}
html,body{height:100%;font-family:'Inter',sans-serif;background:linear-gradient(160deg,#0b1a2e 0%,#0c4a6e 45%,#0369a1 80%,#0ea5e9 100%);}
.wrapper{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;}
.card{background:#fff;border-radius:20px;padding:40px 36px;max-width:440px;width:100%;box-shadow:0 24px 80px rgba(0,0,0,.35);}
.card h2{font-size:1.3rem;font-weight:800;color:#111827;margin-bottom:4px;}
.card p{color:#6b7280;font-size:.84rem;margin-bottom:20px;line-height:1.5;}
.field-wrap{position:relative;margin-bottom:16px;}
.field-wrap input{width:100%;padding:12px 16px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.9rem;font-family:'Inter',sans-serif;color:#111827;background:#f8fafc;transition:border-color .25s,box-shadow .25s;outline:none;}
.field-wrap input:focus{border-color:#0ea5e9;background:#fff;box-shadow:0 0 0 3px rgba(14,165,233,.12);}
.btn{width:100%;padding:13px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);color:#fff;border:none;border-radius:10px;font-size:.92rem;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;box-shadow:0 4px 18px rgba(14,165,233,.35);transition:transform .2s,box-shadow .2s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(14,165,233,.45);}
.btn:disabled{opacity:.6;cursor:not-allowed;transform:none!important;}
.alert{padding:12px 16px;border-radius:10px;font-size:.84rem;margin-bottom:16px;display:flex;align-items:flex-start;gap:10px;}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;border-left:4px solid #22c55e;color:#14532d;}
.alert-error{background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #ef4444;color:#7f1d1d;}
.alert i{margin-top:2px;flex-shrink:0;}
.back-link{display:block;text-align:center;margin-top:16px;color:#6b7280;font-size:.82rem;text-decoration:none;}
.back-link:hover{color:#0ea5e9;}
.success-icon{width:64px;height:64px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.success-icon i{color:#22c55e;font-size:1.6rem;}
</style>
</head>
<body>
<div class="wrapper">
<div class="card">
<?php if ($email_enviado): ?>
<div class="success-icon"><i class="fas fa-envelope-open-text"></i></div>
<h2 style="text-align:center;">Revisa tu correo</h2>
<p style="text-align:center;">Hemos enviado un código de 6 dígitos a <strong><?= htmlspecialchars($email_enviado) ?></strong>. Ingresa el código en la siguiente pantalla.</p>
<div style="margin-bottom:16px;text-align:center;">
    <div style="font-size:.72rem;color:#9ca3af;margin-bottom:4px;">¿No recibiste el correo?</div>
    <a href="forgot_password.php" style="color:#0ea5e9;font-size:.82rem;font-weight:600;">Reenviar código</a>
</div>
<a href="reset_password.php?email=<?= urlencode($email_enviado) ?>" class="btn" style="text-decoration:none;text-align:center;">Ingresar código</a>
<a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Volver al inicio de sesión</a>
<?php else: ?>
<h2><i class="fas fa-key" style="color:#0ea5e9;margin-right:8px;"></i>Recuperar contraseña</h2>
<p>Ingresa tu correo electrónico registrado y te enviaremos un código de verificación para restablecer tu contraseña.</p>
<?php if ($mensaje): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST">
<div class="field-wrap">
<label style="display:block;font-size:.76rem;font-weight:600;color:#374151;margin-bottom:6px;"><i class="fas fa-envelope" style="margin-right:5px;"></i>Correo electrónico</label>
<input type="email" name="email" placeholder="tu@correo.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
</div>
<button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Enviar código</button>
</form>
<a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Volver al inicio de sesión</a>
<?php endif; ?>
</div>
</div>
</body>
</html>
