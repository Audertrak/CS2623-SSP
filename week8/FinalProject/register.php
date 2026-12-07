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
$errors = [];
$username = '';
$email = '';

if ($is_post) {
    $username = trim(post_value('username'));
    $email = trim(post_value('email'));
    $password = post_value('password');

    if (strlen($username) > 20 || preg_match('/^[A-Za-z0-9_]{3,20}$/', $username) !== 1) {
        $errors[] = 'Username must have 3 to 20 letters, digits, or underscores.';
    }
    if (strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Enter a valid email address.';
    }
    if (
        strlen($password) > 72
        || preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password) !== 1
    ) {
        $errors[] = 'Password must have at least 8 characters, one letter, and one digit.';
    }

    if ($errors === []) {
        try {
            $users = new UserRepository($pdo);
            if ($users->hasUsernameOrEmail($username, $email)) {
                $errors[] = 'That username or email is already registered.';
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $user_id = $users->create($username, $email, $password_hash);
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException | RuntimeException $exception) {
            error_log('Registration failed: ' . $exception->getMessage());
            if ($exception instanceof PDOException && $exception->getCode() === '23000') {
                $errors[] = 'That username or email is already registered.';
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

$page_title = 'Register';
require __DIR__ . '/includes/header.php';
?>
    <h2>Create an account</h2>
<?php if ($errors !== []) { ?>
    <ul class="error">
<?php foreach ($errors as $error) { ?>
      <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
<?php } ?>
    </ul>
<?php } ?>
    <form method="post" action="register.php">
      <p>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="20" required value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">
      </p>
      <p>
        <label for="email">Email</label>
        <input type="text" id="email" name="email" maxlength="150" required value="<?php echo htmlspecialchars(string: $email, flags: ENT_QUOTES, encoding: 'UTF-8'); ?>">
      </p>
      <p>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="72" required>
      </p>
      <p>
        <button type="submit">Register</button>
      </p>
    </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
