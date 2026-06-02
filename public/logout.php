<?php
session_start();
$nombre = $_SESSION['nombre_completo'] ?? '';
if ($nombre) {
    $data = json_encode(['nombre' => $nombre]);
    setcookie('swal_logout', $data, time() + 30, '/', '', false, true);
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
header('Location: login.php');
exit;
