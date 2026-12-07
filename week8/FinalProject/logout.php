<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];
$cookie_parameters = session_get_cookie_params();
session_destroy();
setcookie(session_name(), '', [
    'expires' => time() - 42000,
    'path' => $cookie_parameters['path'],
    'domain' => $cookie_parameters['domain'],
    'secure' => $cookie_parameters['secure'],
    'httponly' => $cookie_parameters['httponly'],
    'samesite' => $cookie_parameters['samesite'],
]);

header('Location: login.php');
exit;
