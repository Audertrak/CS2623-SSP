<?php
declare(strict_types=1);
/*
 * Exercise 03-1 Control Structures - CS2623
 * Demonstrates loops and branches.
 */

function fn_fizzbuzz(int $number): string
{
    if ($number % 15 === 0) {
        return 'FizzBuzz';
    }
    if ($number % 3 === 0) {
        return 'Fizz';
    }
    if ($number % 5 === 0) {
        return 'Buzz';
    }

    return (string) $number;
}

function fn_dayOfWeek(int $day): string
{
    if ($day === 0) {
        return 'Sunday';
    } elseif ($day === 1) {
        return 'Monday';
    } elseif ($day === 2) {
        return 'Tuesday';
    } elseif ($day === 3) {
        return 'Wednesday';
    } elseif ($day === 4) {
        return 'Thursday';
    } elseif ($day === 5) {
        return 'Friday';
    }

    return 'Saturday';
}

function fn_gradeLabel(int $score): string
{
    switch (true) {
        case $score >= 90:
            return 'A';
        case $score >= 80:
            return 'B';
        case $score >= 70:
            return 'C';
        case $score >= 60:
            return 'D';
        default:
            return 'F';
    }
}

$start = filter_input(INPUT_POST, 'start', FILTER_VALIDATE_INT);
$end = filter_input(INPUT_POST, 'end', FILTER_VALIDATE_INT);
$score = filter_input(INPUT_POST, 'score', FILTER_VALIDATE_INT);
$repeatWord = filter_input(INPUT_POST, 'repeat_word', FILTER_UNSAFE_RAW);
$repeatCount = filter_input(INPUT_POST, 'repeat_count', FILTER_VALIDATE_INT);
$start = $start === false || $start === null ? 1 : $start;
$end = $end === false || $end === null ? 20 : $end;
// compare the values before the clamp, so an out-of-range pair still shows the error
$rangeError = $_SERVER['REQUEST_METHOD'] === 'POST' && $start > $end;
// keep the loop range inside the form limits, so a large value cannot run long
$start = max(1, min(100, $start));
$end = max(1, min(100, $end));
// a score counts only when the form sends a number. -1 means no score.
$scoreSent = $score !== false && $score !== null;
$scoreError = $_SERVER['REQUEST_METHOD'] === 'POST' && $scoreSent && ($score < 0 || $score > 100);
$score = $scoreSent ? $score : -1;
$repeatWord = is_string($repeatWord) ? trim($repeatWord) : '';
$repeatCount = $repeatCount === false || $repeatCount === null ? 0 : $repeatCount;
$repeatCount = max(0, min(20, $repeatCount));
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Cunkle, Timothy">
    <meta name="description" content="CS2623 Server-Side Programming">
    <title>CS2623 - Exercise 03-1 Control Structures</title>
  </head>

  <body>
    <header>
      <h1>CS2623 Server-Side Programming</h1>
    </header>

    <main>
      <h1>Control Structures Demo</h1>
      <form method="post">
        <label>
          Start:
          <input type="number" name="start" min="1" max="100" value="<?= htmlspecialchars((string) ($start), ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>
          End:
          <input type="number" name="end" min="1" max="100" value="<?= htmlspecialchars((string) ($end), ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>
          Score:
          <input type="number" name="score" min="0" max="100" value="<?= $scoreSent ? htmlspecialchars((string) ($score), ENT_QUOTES, 'UTF-8') : '' ?>">
        </label>
        <label>
          Repeat word:
          <input type="text" name="repeat_word" value="<?= htmlspecialchars($repeatWord, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>
          Repeat count:
          <input type="number" name="repeat_count" min="0" max="20" value="<?= htmlspecialchars((string) ($repeatCount), ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <button type="submit">Run</button>
      </form>

      <?php if ($rangeError): ?>
        <p>Start must not be greater than end.</p>
      <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <h2>FizzBuzz (for loop, <?= htmlspecialchars((string) ($start), ENT_QUOTES, 'UTF-8') ?>-<?= htmlspecialchars((string) ($end), ENT_QUOTES, 'UTF-8') ?>)</h2>
        <ul>
          <?php for ($number = $start; $number <= $end; $number++): ?>
            <li><?= htmlspecialchars(fn_fizzbuzz($number), ENT_QUOTES, 'UTF-8') ?></li>
          <?php endfor; ?>
        </ul>

        <h2>Day Names (while loop)</h2>
        <ul>
          <?php $day = 0; while ($day <= 6): ?>
            <li><?= htmlspecialchars(fn_dayOfWeek($day), ENT_QUOTES, 'UTF-8') ?></li>
            <?php $day++; ?>
          <?php endwhile; ?>
        </ul>

        <h2>Grade Lookup (switch)</h2>
        <?php if ($scoreError): ?>
          <p>Score must be from 0 to 100.</p>
        <?php elseif ($score >= 0): ?>
          <p>Score <?= htmlspecialchars((string) ($score), ENT_QUOTES, 'UTF-8') ?>: <?= htmlspecialchars(fn_gradeLabel($score), ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <h2>Multiplication Table (do-while)</h2>
        <table>
          <?php $row = 1; do { ?>
            <tr>
              <?php $column = 1; do { ?>
                <td><?= htmlspecialchars((string) ($row * $column), ENT_QUOTES, 'UTF-8') ?></td>
                <?php $column++; } while ($column <= 5); ?>
            </tr>
            <?php $row++; } while ($row <= 5); ?>
        </table>

        <h2>Count Down (do-while)</h2>
        <ul>
          <?php $count = $end; do { ?>
            <li><?= htmlspecialchars((string) ($count), ENT_QUOTES, 'UTF-8') ?></li>
            <?php $count--; } while ($count >= $start); ?>
        </ul>

        <h2>Repeated Word (while loop)</h2>
        <?php if ($repeatWord !== '' && $repeatCount > 0): ?>
          <ul>
            <?php $repetition = 0; while ($repetition < $repeatCount): ?>
              <li><?= htmlspecialchars($repeatWord, ENT_QUOTES, 'UTF-8') ?></li>
              <?php $repetition++; ?>
            <?php endwhile; ?>
          </ul>
        <?php else: ?>
          <p>Enter a word and a repeat count from 1 to 20.</p>
        <?php endif; ?>
      <?php endif; ?>
    </main>

    <footer>
      <p>Disclaimer: Oklahoma City Community College does not necessarily endorse the content or the respective links of this web page.</p>
    </footer>

  </body>

</html>
