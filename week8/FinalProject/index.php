<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$target = isset($_SESSION['user_id']) ? 'dashboard.php' : 'login.php';
header('Location: ' . $target);
exit;
