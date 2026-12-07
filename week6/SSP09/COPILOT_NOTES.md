# COPILOT_NOTES.md — Week 6 / SSP09 Frosty Game

## ACCEPTED

- I accepted `str_split(strtoupper($secretWord))` to build `$secretWord_array`. The function splits the word into single characters, so the code does not build the array by hand.
- I accepted `str_repeat('_', $secretWord_len)` for the hidden word at the start of a game.
- I accepted `str_contains()` for the repeat check and the in-word check in `frosty_guessing()`. It returns a plain boolean, so the result does not need a `!== false` test.
- I accepted `str_replace('_', '', $guess_secretWord)` to count the right answers in `frosty_round()`. It also tests for a won game in `frosty_status()`.
- I accepted `filter_input(INPUT_POST, 'frosty_letter_guess', FILTER_SANITIZE_SPECIAL_CHARS)` for the letter. The code does not read `$_POST` directly.

## IMPROVED

- Before: `date('Y-m-d H:i:s')`. After: `new DateTime('now', new DateTimeZone('America/Chicago'))` in the session setup and in `frosty_guessing()`. The Apollo server runs in UTC, so the time zone must be set in the code.
- Before: `echo $secretWord_len;`. After: `htmlspecialchars((string) $secretWord_len, ENT_QUOTES, 'UTF-8')`. Every echoed value passes through the escape function, including the counts.
- Before: `$guess_letter = strtoupper($raw);`. After: `strtoupper(trim($raw))`, then `ctype_alpha()` and `strlen() === 1`. Only one letter from A to Z counts as a guess.
- Before: the win check ran before the reveal, so the last letter did not end the game until the next guess. After: `frosty_status()` checks the word after the reveal, so the final letter ends the game at once.
- Before: a repeat of a correct letter was not counted, and only wrong letters went into `$guess_tracked`. After: every tried letter goes into `$guess_tracked`, and a repeat of any tried letter counts as a wrong guess. The page shows all tried letters, as the rubric asks.
- Before: no end of game. After: five wrong guesses reach `images/frosty5.png`, which ends the game and shows the word. The form then hides. A new-game link starts a new word.
- Before: the functions loaded only on a POST, and a GET showed no game state. After: the page loads them on every request, so a GET shows the current game state. The game output prints inside the page body. A new-game request redirects, so a refresh does not start another game.

## REJECTED

- Rejected: `$_SESSION['guess_letter'] = $_POST['frosty_letter_guess'];`. The reason is that it reads `$_POST` directly. I used `filter_input()` and then `strtoupper()` and `ctype_alpha()`.
- Rejected: `strpos()` without `!== false`. The reason is that `strpos()` returns 0 for a match at position 0, and 0 is falsy in a test. I used `str_contains()`.
- Rejected: `rand()` for the word pick. The reason is that `rand()` is not the modern PHP choice. I used `random_int()`.
- Rejected: a `match` expression for the case logic. The reason is that the assignment requires an `if`, `elseif`, and `else` chain.
