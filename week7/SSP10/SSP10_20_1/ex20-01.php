<?php
declare(strict_types=1);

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

$db_dsn = getenv('SSP10_DB_DSN');
$db_user = getenv('SSP10_DB_USER');
$db_password = getenv('SSP10_DB_PASSWORD');
$pdo = null;
$database_error = '';

try {
    try {
        if (!is_string($db_dsn) || $db_dsn === '') {
            throw new PDOException('Database configuration is missing.');
        }

        $pdo = new PDO(
            $db_dsn,
            is_string($db_user) ? $db_user : '',
            is_string($db_password) ? $db_password : ''
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $exception) {
        throw new DatabaseException('Database unavailable.', 503, $exception);
    }
} catch (RuntimeException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    $previous = $exception->getPrevious();
    if ($previous !== null) {
        error_log('Database cause: ' . $previous->getMessage());
    }
    $database_error = 'A database error occurred. Please try again.';
}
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
    echo '<p>Database connection succeeded.</p>';
}
?>
    </main>

    <footer>
      <p>Disclaimer: Oklahoma City Community College does not necessarily endorse the content or the respective links of this web page.</p>
    </footer>

  </body>

</html>
