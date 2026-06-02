<?php
session_start();
if (isset($_SESSION['id_usuario'])) { header("Location: dashboard.php"); exit; }
require_once '../conf/database.php';
$mensaje = ''; $error = ''; $exito = false;
$email = trim($_GET['email'] ?? $_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resetear'])) {
    $codigo = trim($_POST['codigo'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';
    if ($email === '') { $error = 'Falta el correo. Vuelve a iniciar el proceso.'; }
    elseif ($codigo === '') { $error = 'Ingresa el código de verificación.'; }
    elseif (strlen($password) < 6) { $error = 'La contraseña debe tener al menos 6 caracteres.'; }
    elseif ($password !== $confirmar) { $error = 'Las contraseñas no coinciden.'; }
    else {
        $st = $pdo->prepare("SELECT id FROM password_reset_codes WHERE email = :e AND codigo = :c AND usado = 0 AND expira > NOW() ORDER BY id DESC LIMIT 1");
        $st->execute([':e' => $email, ':c' => $codigo]);
        $row = $st->fetch();
        if (!$row) {
            $error = 'Código inválido o expirado. Solicita uno nuevo.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE usuarios SET clave = :c WHERE email = :e");
            $upd->execute([':c' => $hash, ':e' => $email]);
            $pdo->prepare("UPDATE password_reset_codes SET usado = 1 WHERE id = :id")->execute([':id' => $row['id']]);
            $exito = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Nueva Contraseña | TECNO SUR S.A.</title>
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
.field-wrap label{display:block;font-size:.76rem;font-weight:600;color:#374151;margin-bottom:6px;}
.field-wrap input{width:100%;padding:12px 16px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.9rem;font-family:'Inter',sans-serif;color:#111827;background:#f8fafc;transition:border-color .25s,box-shadow .25s;outline:none;}
.field-wrap input:focus{border-color:#0ea5e9;background:#fff;box-shadow:0 0 0 3px rgba(14,165,233,.12);}
.btn{width:100%;padding:13px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);color:#fff;border:none;border-radius:10px;font-size:.92rem;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;box-shadow:0 4px 18px rgba(14,165,233,.35);transition:transform .2s,box-shadow .2s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(14,165,233,.45);}
.alert{padding:12px 16px;border-radius:10px;font-size:.84rem;margin-bottom:16px;display:flex;align-items:flex-start;gap:10px;}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;border-left:4px solid #22c55e;color:#14532d;}
.alert-error{background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #ef4444;color:#7f1d1d;}
.alert i{margin-top:2px;flex-shrink:0;}
.success-icon{width:64px;height:64px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.success-icon i{color:#22c55e;font-size:1.6rem;}
</style>
</head>
<body>
<div class="wrapper">
<div class="card">
<?php if ($exito): ?>
<div class="success-icon"><i class="fas fa-check-circle"></i></div>
<h2 style="text-align:center;">Contraseña actualizada</h2>
<p style="text-align:center;">Tu contraseña se ha restablecido correctamente. Ahora puedes iniciar sesión con tu nueva contraseña.</p>
<a href="login.php" class="btn" style="text-decoration:none;text-align:center;display:block;"><i class="fas fa-sign-in-alt"></i> Iniciar sesión</a>
<?php else: ?>
<h2><i class="fas fa-lock" style="color:#0ea5e9;margin-right:8px;"></i>Nueva contraseña</h2>
<p>Ingresa el código de verificación que recibiste y tu nueva contraseña.</p>
<?php if ($mensaje): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST">
<input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
<div class="field-wrap">
<label><i class="fas fa-qrcode" style="margin-right:5px;"></i>Código de verificación</label>
<input type="text" name="codigo" placeholder="000000" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" value="<?= htmlspecialchars($_POST['codigo'] ?? '') ?>" required autofocus style="text-align:center;font-size:1.5rem;font-weight:800;letter-spacing:8px;font-family:monospace;">
</div>
<div class="field-wrap">
<label><i class="fas fa-key" style="margin-right:5px;"></i>Nueva contraseña</label>
<input type="password" name="password" placeholder="Mínimo 6 caracteres" minlength="6" required>
</div>
<div class="field-wrap">
<label><i class="fas fa-check-circle" style="margin-right:5px;"></i>Confirmar contraseña</label>
<input type="password" name="confirmar" placeholder="Repite la contraseña" minlength="6" required>
</div>
<button type="submit" name="resetear" class="btn"><i class="fas fa-save"></i> Cambiar contraseña</button>
</form>
<a href="forgot_password.php" style="display:block;text-align:center;margin-top:12px;color:#6b7280;font-size:.82rem;text-decoration:none;"><i class="fas fa-arrow-left"></i> Solicitar nuevo código</a>
<a href="login.php" style="display:block;text-align:center;margin-top:6px;color:#6b7280;font-size:.82rem;text-decoration:none;">Volver al inicio de sesión</a>
<?php endif; ?>
</div>
</div>
</body>
</html>
