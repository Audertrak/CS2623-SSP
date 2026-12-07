<?php
declare(strict_types=1);

// the last image stage. A guess that reaches this stage ends the game.
const FROSTY_LAST_IMAGE = 5;

// returns won, lost, or playing for the current game state.
function frosty_status(string $secretWord, string $guess_secretWord, int $guess_image): string
{
  // no underscore left means every letter of the word is revealed.
  if (str_replace('_', '', $guess_secretWord) === $secretWord) {
    return 'won';
  }

  if ($guess_image >= FROSTY_LAST_IMAGE) {
    return 'lost';
  }

  return 'playing';
}

// builds the end-of-game message. The word is escaped because it came from the session.
function frosty_status_message(string $secretWord, string $guess_secretWord, int $guess_image): string
{
  $status = frosty_status($secretWord, $guess_secretWord, $guess_image);
  $word = htmlspecialchars($secretWord, ENT_QUOTES, 'UTF-8');

  if ($status === 'won') {
    return '<p><strong>You won! The word was: ' . $word . '</strong></p>';
  }

  if ($status === 'lost') {
    return '<p><strong>Frosty is complete. You lost. The word was: ' . $word . '</strong></p>';
  }

  return '';
}

function frosty_guessing(
  string $secretWord,
  string $secretWord_hint,
  string $guess_secretWord,
  string $guess_letter,
  string $guess_tracked,
  int $guess_count,
  int $guess_count_wrong,
  string $game_started,
  string $game_lastGuess,
  int $secretWord_len,
  array $secretWord_array,
  int $guess_image
): void {
  // a finished game takes no more guesses. Show the result again.
  if (frosty_status($secretWord, $guess_secretWord, $guess_image) !== 'playing') {
    echo frosty_status_message($secretWord, $guess_secretWord, $guess_image);
    frosty_round(
      $game_started, $game_lastGuess, $secretWord_len,
      $secretWord_hint, $guess_count, $guess_count_wrong,
      $guess_tracked, $guess_image, $guess_secretWord
    );
    return;
  }

  $guess_found = 'N';
  $now = new DateTime('now', new DateTimeZone('America/Chicago'));
  $game_lastGuess = $now->format('Y-m-d H:i:s');

  // a repeat of any letter already tried counts as a wrong guess.
  if (str_contains($guess_tracked, $guess_letter)) {
    $guess_count_wrong++;
    $guess_image++;
  // a letter that is not in the word counts as a wrong guess.
  } elseif (!str_contains($secretWord, $guess_letter)) {
    $guess_tracked .= $guess_letter;
    $guess_count_wrong++;
    $guess_image++;
  // a new letter in the word reveals each matching position.
  } else {
    $guess_tracked .= $guess_letter;
    for ($i = 0; $i < $secretWord_len; $i++) {
      if ($secretWord_array[$i] === $guess_letter) {
        $guess_found = 'Y';

        if ($i === 0) {
          // position 0 has no left part, so only the rest is kept.
          $guess_secretWord = $guess_letter . substr($guess_secretWord, 1);
        } else {
          // a middle position keeps the text on both sides.
          $guess_secretWord = substr($guess_secretWord, 0, $i)
            . $guess_letter
            . substr($guess_secretWord, $i + 1);
        }
      }
    }
  }

  $guess_count++;

  // every value goes back to the session, so the next request sees it.
  $_SESSION['guess_secretWord'] = $guess_secretWord;
  $_SESSION['guess_count'] = $guess_count;
  $_SESSION['guess_count_wrong'] = $guess_count_wrong;
  $_SESSION['guess_tracked'] = $guess_tracked;
  $_SESSION['guess_image'] = $guess_image;
  $_SESSION['guess_letter'] = $guess_letter;
  $_SESSION['game_lastGuess'] = $game_lastGuess;

  echo frosty_status_message($secretWord, $guess_secretWord, $guess_image);

  frosty_round(
    $game_started, $game_lastGuess, $secretWord_len,
    $secretWord_hint, $guess_count, $guess_count_wrong,
    $guess_tracked, $guess_image, $guess_secretWord
  );
}

function frosty_round(
  string $game_started,
  string $game_lastGuess,
  int $secretWord_len,
  string $secretWord_hint,
  int $guess_count,
  int $guess_count_wrong,
  string $guess_tracked,
  int $guess_image,
  string $guess_secretWord
): void {
  // the right count is every letter that is not an underscore.
  $right_count = strlen(str_replace('_', '', $guess_secretWord));

  echo "<div class='game-status'>";
  echo '<p>Game started: ' . htmlspecialchars($game_started, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<p>Last guess: ' . htmlspecialchars($game_lastGuess, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<hr>';
  echo '<p><strong>Secret word hint:</strong> '
    . htmlspecialchars($secretWord_hint, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<p><strong>Secret word length:</strong> '
    . htmlspecialchars((string) $secretWord_len, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<p><strong>Current word:</strong> '
    . htmlspecialchars($guess_secretWord, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<p><strong>Total guesses:</strong> '
    . htmlspecialchars((string) $guess_count, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<p><strong>Wrong guesses:</strong> '
    . htmlspecialchars((string) $guess_count_wrong, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<p><strong>Right answers:</strong> '
    . htmlspecialchars((string) $right_count, ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<p><strong>Guessed letters:</strong> '
    . htmlspecialchars($guess_tracked, ENT_QUOTES, 'UTF-8') . '</p>';

  // the image stage comes from the wrong-guess count, so the file name is built from it.
  $img = 'images/frosty' . $guess_image . '.png';
  echo '<p><strong>Frosty is currently at:</strong></p>';
  echo "<img src='" . htmlspecialchars($img, ENT_QUOTES, 'UTF-8')
    . "' alt='Frosty stage " . htmlspecialchars((string) $guess_image, ENT_QUOTES, 'UTF-8') . "'>";
  echo '</div>';
}
