<?php
declare(strict_types=1);

$database_host = getenv('CS2623_DB_HOST');
$database_name = getenv('CS2623_DB_NAME');
$database_user = getenv('CS2623_DB_USER');
$database_password = getenv('CS2623_DB_PASSWORD');
$database_port = getenv('CS2623_DB_PORT');

if (
    !is_string($database_user)
    || $database_user === ''
    || !is_string($database_password)
) {
    http_response_code(500);
    die('Database connection is not configured.');
}

$database_host = is_string($database_host) && $database_host !== ''
    ? $database_host
    : 'localhost';
$database_name = is_string($database_name) && $database_name !== ''
    ? $database_name
    : 'cs2623_final';

if (preg_match('/^[A-Za-z0-9_]+$/', $database_name) !== 1) {
    http_response_code(500);
    die('Database connection is not configured.');
}

$port_clause = '';
if (is_string($database_port) && $database_port !== '') {
    $valid_port = filter_var(
        $database_port,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 65535]]
    );
    if ($valid_port === false) {
        http_response_code(500);
        die('Database connection is not configured.');
    }
    $port_clause = ';port=' . $valid_port;
}

$dsn = 'mysql:host=' . $database_host . $port_clause
    . ';dbname=' . $database_name . ';charset=utf8mb4';

try {
    $pdo = new PDO(
        $dsn,
        $database_user,
        $database_password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    die('Database unavailable. Please try again later.');
}
