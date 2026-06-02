<?php
session_start();
if (isset($_SESSION['id_usuario'])) { header("Location: dashboard.php"); exit; }
require_once '../conf/database.php';
require_once '../conf/google_config.php';

$error_msg = '';

if (GOOGLE_CLIENT_ID === '') {
    $error_msg = 'El inicio de sesión con Google no está configurado. Contacta al administrador.';
} elseif (!isset($_GET['code'])) {
    $error_msg = 'No se recibió el código de autorización.';
} else {
    $token_url = 'https://oauth2.googleapis.com/token';
    $post_data = [
        'code'          => $_GET['code'],
        'client_id'     => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'grant_type'    => 'authorization_code',
    ];
    $ch = curl_init($token_url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($post_data),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 15,
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($http_code !== 200) {
        $error_msg = 'Error al obtener el token de Google.';
    } else {
        $token_data = json_decode($response, true);
        $access_token = $token_data['access_token'] ?? '';
        if ($access_token === '') {
            $error_msg = 'No se pudo obtener el token de acceso.';
        } else {
            $ch2 = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
            curl_setopt_array($ch2, [
                CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $access_token],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_TIMEOUT => 15,
            ]);
            $user_info = curl_exec($ch2);
            curl_close($ch2);
            $google_user = json_decode($user_info, true);
            $email = $google_user['email'] ?? '';
            $nombre = $google_user['name'] ?? $google_user['given_name'] ?? '';
            if ($email === '') {
                $error_msg = 'No se pudo obtener la información del usuario.';
            } else {
                $st = $pdo->prepare("SELECT id_usuario, nombre_completo, email, especialidad, estado FROM usuarios WHERE email = :e LIMIT 1");
                $st->execute([':e' => $email]);
                $user = $st->fetch();
                if ($user) {
                    if (!$user['estado']) {
                        $error_msg = 'Tu cuenta está desactivada. Contacta al administrador.';
                    } else {
                        session_regenerate_id(false);
                        $_SESSION['id_usuario'] = $user['id_usuario'];
                        $_SESSION['nombre_completo'] = $user['nombre_completo'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['especialidad'] = $user['especialidad'] ?? '';
                        $pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = ?")->execute([$user['id_usuario']]);
                        session_write_close();
                        $dest = empty($user['especialidad']) ? 'register.php?complete=1' : 'dashboard.php';
                        header("Location: $dest"); exit;
                    }
                } else {
                    $_SESSION['google_temp_name'] = $nombre;
                    $_SESSION['google_temp_email'] = $email;
                    session_write_close();
                    header("Location: register.php?google=1"); exit;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Google Login | TECNO SUR</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:linear-gradient(160deg,#0b1a2e,#0c4a6e,#0369a1);min-height:100vh;display:flex;align-items:center;justify-content:center;}
.card{background:#fff;border-radius:20px;padding:40px;max-width:400px;width:90%;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,.3);}
.card .icon{width:56px;height:56px;border-radius:50%;background:#fef2f2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.card .icon i{color:#ef4444;font-size:1.5rem;}
.card h2{font-size:1.2rem;font-weight:700;color:#111827;margin-bottom:6px;}
.card p{color:#6b7280;font-size:.85rem;margin-bottom:20px;}
.btn{display:inline-block;padding:12px 32px;border-radius:10px;background:linear-gradient(135deg,#0c4a6e,#0ea5e9);color:#fff;font-weight:700;font-size:.9rem;text-decoration:none;}
</style>
</head>
<body>
<div class="card">
<div class="icon"><i class="fas fa-exclamation-circle"></i></div>
<h2>Error de autenticación</h2>
<p><?= htmlspecialchars($error_msg ?: 'Error desconocido.') ?></p>
<a href="login.php" class="btn"><i class="fas fa-arrow-left"></i> Volver al login</a>
</div>
</body>
</html>
