<?php
/*
 * ex20-01.php - CS2623 SSP10
 * Prints active database rows, file contents, and page time.
 */
declare(strict_types=1);

// wrap connection failures without exposing their details.
class DatabaseException extends RuntimeException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

$db_host = getenv('CS2623_DB_HOST');
$db_port = getenv('CS2623_DB_PORT');
$db_user = getenv('CS2623_DB_USER');
$db_password = getenv('CS2623_DB_PASSWORD');
$db_host = is_string($db_host) && $db_host !== '' ? $db_host : 'localhost';
$db_port = is_string($db_port) && $db_port !== '' ? $db_port : '3306';
$db_user = is_string($db_user) ? $db_user : '';
$db_password = is_string($db_password) ? $db_password : '';
$db_dsn = 'mysql:host=' . $db_host . ';port=' . $db_port . ';dbname=testdb;charset=utf8mb4';
$pdo = null;
$statement = null;
$result = null;
$record_count = 0;
$rows = [];
$database_error = '';

// keep database details on the server log.
try {
    try {
        $pdo = new PDO($db_dsn, $db_user, $db_password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    } catch (PDOException $exception) {
        throw new DatabaseException('Database unavailable.', 503, $exception);
    }

    $statement = $pdo->prepare('SELECT id, name FROM users WHERE active = :active');
    $statement->execute(['active' => 1]);
    $rows = $statement->fetchAll();
    // skip optional queries when the connection is unavailable.
    $result = $pdo?->query('SELECT COUNT(*) FROM users WHERE active = 1');
    $record_count = $result?->fetchColumn() ?? 0;
} catch (PDOException | RuntimeException $exception) {
    error_log('Database operation failed: ' . $exception->getMessage());
    $previous = $exception->getPrevious();
    if ($previous !== null) {
        error_log('Database cause: ' . $previous->getMessage());
    }
    $database_error = 'A database error occurred. Please try again.';
    $rows = [];
} finally {
    $statement = null;
}

$file_path = __DIR__ . '/data.txt';
$file_handle = false;
$file_data = '';
$file_error = '';

try {
    // avoid opening a path PHP cannot read.
    if (!is_readable($file_path)) {
        throw new RuntimeException('The requested file cannot be read.');
    }

    $file_handle = @fopen($file_path, 'rb');
    if ($file_handle === false) {
        throw new RuntimeException('The requested file cannot be opened.');
    }

    $file_data = fread($file_handle, 4096);
    if ($file_data === false) {
        throw new RuntimeException('The requested file cannot be read.');
    }
} catch (RuntimeException $exception) {
    error_log('File read failed: ' . $exception->getMessage());
    $file_error = 'The requested resource is temporarily unavailable.';
} finally {
    if (is_resource($file_handle) && !fclose($file_handle)) {
        error_log('File handle cleanup failed.');
    }
}

// match the assignment's local timezone.
$now = new DateTime('now', new DateTimeZone('America/Chicago'));
$formatted_time = $now->format('Y-m-d H:i:s T');
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Cunkle, Timothy">
    <meta name="description" content="CS2623 Server-Side Programming">
    <title>CS2623 - Exercise 20-01 Error Handling</title>
  </head>

  <body>
    <header>
      <h1>CS2623 Server-Side Programming</h1>
    </header>

    <main>
      <h2>Error Handling and Exceptions</h2>
<?php
if ($database_error !== '') {
    echo '<p>' . htmlspecialchars($database_error, ENT_QUOTES, 'UTF-8') . '</p>';
} else {
    echo '<p>Active user count: ' . htmlspecialchars((string) $record_count, ENT_QUOTES, 'UTF-8') . '</p>';
    foreach ($rows as $row) {
        echo '<p>' . htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') . ': ';
        echo htmlspecialchars((string) $row['name'], ENT_QUOTES, 'UTF-8') . '</p>';
    }
}

if ($file_error !== '') {
    echo '<p>' . htmlspecialchars($file_error, ENT_QUOTES, 'UTF-8') . '</p>';
} else {
    echo '<pre>' . htmlspecialchars($file_data, ENT_QUOTES, 'UTF-8') . '</pre>';
}

echo '<p>Page time: ' . htmlspecialchars($formatted_time, ENT_QUOTES, 'UTF-8') . '</p>';
?>
    </main>

    <footer>
      <p>Disclaimer: Oklahoma City Community College does not necessarily endorse the content or the respective links of this web page.</p>
    </footer>

  </body>

</html>
