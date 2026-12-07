<?php
/*
 * ex19-01.php - CS2623 SSP10
 * Validates five form fields before printing their values.
 */
declare(strict_types=1);

$request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$submitted = $request_method === 'POST';

// raw inputs avoid double encoding before the output escape.
$username_input = filter_input(INPUT_POST, 'username', FILTER_UNSAFE_RAW);
$email_input = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone_input = filter_input(INPUT_POST, 'phone', FILTER_UNSAFE_RAW);
$zip_input = filter_input(INPUT_POST, 'zip', FILTER_UNSAFE_RAW);
$url_input = filter_input(INPUT_POST, 'url', FILTER_SANITIZE_URL);

$username = is_string($username_input) ? $username_input : '';
$email = is_string($email_input) ? $email_input : '';
$phone = is_string($phone_input) ? $phone_input : '';
$zip = is_string($zip_input) ? $zip_input : '';
$url = is_string($url_input) ? $url_input : '';
$errors = [];

if ($submitted) {
    if (strlen($username) > 20 || preg_match('/^[A-Za-z0-9]{3,20}$/D', $username) !== 1) {
        $errors['username'] = 'Username: 3-20 letters and digits only.';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'A valid email address is required.';
    }

    if (strlen($phone) > 20 || preg_match('/^(?:\(\d{3}\)|\d{3})[-.\s]?\d{3}[-.\s]?\d{4}$/D', $phone) !== 1) {
        $errors['phone'] = 'Enter a valid US phone number.';
    }

    if (strlen($zip) > 10 || preg_match('/^\d{5}(?:-\d{4})?$/D', $zip) !== 1) {
        $errors['zip'] = 'Enter a 5-digit or ZIP+4 code.';
    }

    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        $errors['url'] = 'Enter a valid URL (include https://).';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Cunkle, Timothy">
    <meta name="description" content="CS2623 Server-Side Programming">
    <title>CS2623 - Exercise 19-01 Regular Expressions</title>
  </head>

  <body>
    <header>
      <h1>CS2623 Server-Side Programming</h1>
    </header>

    <main>
      <h2>Regular Expressions and Validation</h2>
<?php
if ($errors !== []) {
    foreach ($errors as $error) {
        echo '<p class="error">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
    }
}

if ($submitted && $errors === []) {
    echo '<table>';
    echo '<caption>Validated form values</caption>';
    echo '<thead>';
    echo '<tr>';
    echo '<th scope="col">Field</th>';
    echo '<th scope="col">Value</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    echo '<tr><th scope="row">Username</th><td>';
    echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    echo '</td></tr>';
    echo '<tr><th scope="row">Email</th><td>';
    echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    echo '</td></tr>';
    echo '<tr><th scope="row">Phone</th><td>';
    echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    echo '</td></tr>';
    echo '<tr><th scope="row">ZIP</th><td>';
    echo htmlspecialchars($zip, ENT_QUOTES, 'UTF-8');
    echo '</td></tr>';
    echo '<tr><th scope="row">URL</th><td>';
    echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    echo '</td></tr>';
    echo '</tbody>';
    echo '</table>';
}
?>
      <form method="post" novalidate>
        <label>
          Username:
          <input type="text" name="username" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">
        </label>
        <label>
          Email:
          <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        </label>
        <label>
          US phone:
          <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>">
        </label>
        <label>
          ZIP code:
          <input type="text" name="zip" value="<?php echo htmlspecialchars($zip, ENT_QUOTES, 'UTF-8'); ?>">
        </label>
        <label>
          URL:
          <input type="url" name="url" value="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>">
        </label>
        <button type="submit">Validate</button>
      </form>
    </main>

    <footer>
      <p>Disclaimer: Oklahoma City Community College does not necessarily endorse the content or the respective links of this web page.</p>
    </footer>

  </body>

</html>
