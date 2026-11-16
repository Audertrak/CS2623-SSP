<?php
declare(strict_types=1);
/*
 * Exercise 16-1 File Input - CS2623
 * Reads and writes a local log file in the data folder.
 */

$dataDir = __DIR__ . '/data/';
$logFile = $dataDir . 'log.txt';
$message = '';
$fileContent = '';

if (!is_dir($dataDir) && !mkdir($dataDir, 0755, true)) {
    throw new RuntimeException('The data directory could not be created.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = filter_input(INPUT_POST, 'action', FILTER_UNSAFE_RAW);
    $entry = filter_input(INPUT_POST, 'entry', FILTER_UNSAFE_RAW);
    $entry = is_string($entry) ? trim($entry) : '';
    // a log line must stay on one line, so newlines become spaces
    $entry = str_replace(["\r", "\n"], ' ', $entry);

    if ($action === 'clear') {
        file_put_contents($logFile, '');
        chmod($logFile, 0644);
        $message = 'Log cleared.';
    } elseif ($entry === '') {
        $message = 'Entry cannot be empty.';
    } elseif (strlen($entry) > 200) {
        // the form limit is only a browser hint, so check the length here too
        $message = 'Entry must be 200 characters or fewer.';
    } else {
        $timestamp = (new DateTime('now', new DateTimeZone('America/Chicago')))->format('Y-m-d H:i:s');
        file_put_contents($logFile, $timestamp . ' - ' . $entry . PHP_EOL, FILE_APPEND | LOCK_EX);
        chmod($logFile, 0644);
        $message = 'Entry saved.';
    }
}

$download = $_GET['download'] ?? null;
if ($download !== null) {
    if (!file_exists($logFile)) {
        http_response_code(404);
        exit('Log file not found.');
    }

    header('Content-Type: text/plain; charset=UTF-8');
    header('Content-Disposition: attachment; filename="log.txt"');
    readfile($logFile);
    exit;
}

if (file_exists($logFile)) {
    $fileContent = file_get_contents($logFile);
    if ($fileContent === false) {
        $fileContent = '';
        $message = 'The log file could not be read.';
    }
}

$files = array_filter(
    scandir($dataDir),
    fn(string $file): bool => is_file($dataDir . $file)
);
$fileSize = file_exists($logFile) ? filesize($logFile) : 0;
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Cunkle, Timothy">
    <meta name="description" content="CS2623 Server-Side Programming">
    <title>CS2623 - Exercise 16-1 File Input</title>
  </head>

  <body>
    <header>
      <h1>CS2623 Server-Side Programming</h1>
    </header>

    <main>
      <h1>File Log Demo</h1>
      <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>

      <form method="post">
        <label>
          New log entry:
          <input type="text" name="entry" maxlength="200">
        </label>
        <button type="submit" name="action" value="save">Save Entry</button>
        <button type="submit" name="action" value="clear">Clear Log</button>
      </form>

      <p><a href="?download=1">Download Log</a></p>

      <h2>Log Contents</h2>
      <?php if ($fileContent !== ''): ?>
        <pre><?= htmlspecialchars($fileContent, ENT_QUOTES, 'UTF-8') ?></pre>
      <?php else: ?>
        <p>No entries yet.</p>
      <?php endif; ?>

      <p>File size: <?= htmlspecialchars((string) (number_format((int) $fileSize)), ENT_QUOTES, 'UTF-8') ?> bytes</p>

      <h2>Files in /data/</h2>
      <ul>
        <?php foreach ($files as $file): ?>
          <li><?= htmlspecialchars(basename($file), ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </main>

    <footer>
      <p>Disclaimer: Oklahoma City Community College does not necessarily endorse the content or the respective links of this web page.</p>
    </footer>

  </body>

</html>
