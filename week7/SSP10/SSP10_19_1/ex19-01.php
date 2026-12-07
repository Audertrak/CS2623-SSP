<?php
declare(strict_types=1);

$username_input = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
$email_input = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone_input = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
$zip_input = filter_input(INPUT_POST, 'zip', FILTER_SANITIZE_SPECIAL_CHARS);
$url_input = filter_input(INPUT_POST, 'url', FILTER_SANITIZE_URL);

$username = is_string($username_input) ? $username_input : '';
$email = is_string($email_input) ? $email_input : '';
$phone = is_string($phone_input) ? $phone_input : '';
$zip = is_string($zip_input) ? $zip_input : '';
$url = is_string($url_input) ? $url_input : '';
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
      <form method="post">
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
