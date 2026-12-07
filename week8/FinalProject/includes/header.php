<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($page_title) || !is_string($page_title)) {
    $page_title = 'Personal Task Tracker';
}
$document_title = 'CS2623 Final Project: ' . $page_title;
$logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="Cunkle, Timothy">
  <meta name="description" content="CS2623 Server-Side Programming">
  <meta name="keywords" content="PHP, server-side, CS2623, OCCC">
  <title><?php echo htmlspecialchars($document_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="site-branding">
      <img class="site-logo" src="assets/images/logo.svg" alt="" width="90" height="90">
      <div class="site-title-group">
        <h1>Personal Task and Project Tracker</h1>
      </div>
    </div>
    <nav aria-label="Primary">
      <ul class="nav-list">
<?php if ($logged_in) { ?>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="task_add.php">New task</a></li>
        <li class="nav-user"><span>Signed in as <?php echo htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span></li>
        <li><a href="logout.php">Log out</a></li>
<?php } else { ?>
        <li><a href="login.php">Log in</a></li>
        <li><a href="register.php">Register</a></li>
<?php } ?>
      </ul>
    </nav>
  </header>
  <main>
