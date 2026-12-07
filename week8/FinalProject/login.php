<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/UserRepository.php';

$request_method = filter_input(INPUT_SERVER, 'REQUEST_METHOD');
$is_post = is_string($request_method) && $request_method === 'POST';
$username = '';
$error = '';

if ($is_post) {
    $username = trim(post_value('username'));
    $password = post_value('password');

    try {
        $users = new UserRepository($pdo);
        $user = $users->findByUsername($username);
        // the week 8 reference's fixed hash keeps unknown names on the verification path.
        $dummy_hash = '$2y$10$E37trhPd6kd1mhqSDcqLZ..cgl6YJOKq94.dZQ7HxRx8JogE1AeYO';
        $password_hash = $user === null ? $dummy_hash : (string) $user['password_hash'];
        $password_valid = password_verify($password, $password_hash);

        if ($user !== null && $password_valid) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = (string) $user['username'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Invalid credentials.';
    } catch (PDOException | RuntimeException $exception) {
        error_log('Login failed: ' . $exception->getMessage());
        $error = 'Login is unavailable. Please try again.';
    }
}

$page_title = 'Log in';
require __DIR__ . '/includes/header.php';
?>
    <h2>Log in</h2>
<?php if ($error !== '') { ?>
    <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php } ?>
    <form method="post" action="login.php">
      <p>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="20" required value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">
      </p>
      <p>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="72" required>
      </p>
      <p>
        <button type="submit">Log in</button>
      </p>
    </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
