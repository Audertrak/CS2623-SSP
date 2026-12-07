<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/functions/functions_SSP09.php';

// a new game clears the session. The redirect stops a refresh from starting another game.
if (filter_input(INPUT_GET, 'new') === 'yes') {
  session_unset();
  header('Location: SSP09.php');
  exit;
}

// the session holds the game. A new session picks a word and sets every value.
if (!isset($_SESSION['secretWord'])) {
  // every word here has at least seven letters.
  $words = [
    ['BLIZZARD', 'Winter storm with heavy wind and snow'],
    ['SNOWFLAKE', 'Single ice crystal that falls from clouds'],
    ['FROSTBITE', 'Injury from extreme cold'],
    ['AVALANCHE', 'Mass of snow that slides down a mountain'],
    ['SNOWDRIFT', 'Pile of snow that the wind pushes'],
  ];
  // random_int avoids the predictable rand() values.
  $pick = $words[random_int(0, count($words) - 1)];

  $_SESSION['secretWord'] = $pick[0];
  $_SESSION['secretWord_hint'] = $pick[1];
  $_SESSION['secretWord_array'] = str_split(strtoupper($_SESSION['secretWord']));
  $_SESSION['secretWord_len'] = strlen($_SESSION['secretWord']);
  $_SESSION['guess_secretWord'] = str_repeat('_', $_SESSION['secretWord_len']);
  $_SESSION['guess_count'] = 0;
  $_SESSION['guess_count_wrong'] = 0;
  $_SESSION['guess_tracked'] = '';
  $_SESSION['guess_image'] = 0;
  $_SESSION['guess_letter'] = '';

  // the Apollo server runs in UTC, so the time comes from America/Chicago.
  $now = new DateTime('now', new DateTimeZone('America/Chicago'));
  $_SESSION['game_lastGuess'] = $now->format('Y-m-d H:i:s');
  $_SESSION['game_started'] = $now->format('Y-m-d H:i:s');
}

// load the session values into local variables for this request.
$secretWord = $_SESSION['secretWord'] ?? 'BLIZZARD';
$secretWord_hint = $_SESSION['secretWord_hint'] ?? '';
$secretWord_array = $_SESSION['secretWord_array'] ?? [];
$secretWord_len = $_SESSION['secretWord_len'] ?? 0;
$guess_secretWord = $_SESSION['guess_secretWord'] ?? str_repeat('_', $secretWord_len);
$guess_count = $_SESSION['guess_count'] ?? 0;
$guess_count_wrong = $_SESSION['guess_count_wrong'] ?? 0;
$guess_tracked = $_SESSION['guess_tracked'] ?? '';
$guess_image = $_SESSION['guess_image'] ?? 0;
$guess_letter = $_SESSION['guess_letter'] ?? '';
$game_lastGuess = $_SESSION['game_lastGuess'] ?? '';
$game_started = $_SESSION['game_started'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Cunkle, Timothy">
    <meta name="description" content="CS2623 Server-Side Programming">
    <title>CS2623 - SSP09 Frosty Word Game</title>
  </head>

  <body>
    <header>
      <h1>CS2623 Server-Side Programming</h1>
    </header>

    <main>
      <h2>Frosty Word Game</h2>
<?php
// a POST with one valid letter plays a turn. Any other request shows the state only.
$guess_error = '';
$guess_handled = false;

if (filter_input(INPUT_SERVER, 'REQUEST_METHOD') === 'POST') {
  $raw = filter_input(INPUT_POST, 'frosty_letter_guess', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
  $guess_letter = strtoupper(trim($raw));

  // only one letter from A to Z counts as a guess.
  if (ctype_alpha($guess_letter) && strlen($guess_letter) === 1) {
    frosty_guessing(
      $secretWord, $secretWord_hint, $guess_secretWord,
      $guess_letter, $guess_tracked, $guess_count,
      $guess_count_wrong, $game_started, $game_lastGuess,
      $secretWord_len, $secretWord_array, $guess_image
    );
    $guess_handled = true;
  } else {
    $guess_error = 'Enter one letter from A to Z.';
  }
}

if (!$guess_handled) {
  if ($guess_error !== '') {
    echo '<p class="error">' . htmlspecialchars($guess_error, ENT_QUOTES, 'UTF-8') . '</p>';
  }
  echo frosty_status_message($secretWord, $guess_secretWord, $guess_image);
  frosty_round(
    $game_started, $game_lastGuess, $secretWord_len,
    $secretWord_hint, $guess_count, $guess_count_wrong,
    $guess_tracked, $guess_image, $guess_secretWord
  );
}

// the form shows only while the game runs. Read the session after any turn.
$is_playing = frosty_status(
  $secretWord,
  (string) $_SESSION['guess_secretWord'],
  (int) $_SESSION['guess_image']
) === 'playing';
?>
<?php if ($is_playing) : ?>
      <form method="post" action="SSP09.php">
        <label for="frosty_letter_guess">Guess a letter:</label>
        <input type="text" id="frosty_letter_guess" name="frosty_letter_guess" maxlength="1" required autocomplete="off">
        <button type="submit">Guess</button>
      </form>
<?php endif; ?>
      <p><a href="SSP09.php?new=yes">Start a new game</a></p>
    </main>

    <footer>
      <p>Disclaimer: Oklahoma City Community College does not necessarily endorse the content or the respective links of this web page.</p>
    </footer>

  </body>

</html>
