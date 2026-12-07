<?php
declare(strict_types=1);
/*
 * Exercise 17-1 Strings and Dates - CS2623
 * Demonstrates string, number, and date functions.
 */

$timezone = new DateTimeZone('America/Chicago');
$inputText = filter_input(INPUT_POST, 'text', FILTER_UNSAFE_RAW);
$searchFor = filter_input(INPUT_POST, 'search', FILTER_UNSAFE_RAW);
$inputNum = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
$inputText = is_string($inputText) ? trim($inputText) : '';
$searchFor = is_string($searchFor) ? trim($searchFor) : '';
$inputNum = $inputNum === false || $inputNum === null ? 0.0 : $inputNum;
$trimmed = trim($inputText);
$lower = strtolower($inputText);
$upper = strtoupper($inputText);
$length = strlen($trimmed);
$contains = $searchFor !== '' && str_contains($lower, strtolower($searchFor));
$startsWith = $searchFor !== '' && str_starts_with($lower, strtolower($searchFor));
$endsWith = $searchFor !== '' && str_ends_with($lower, strtolower($searchFor));
$vowelsReplaced = str_replace(
    ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'],
    '*',
    $inputText
);
$firstTen = substr($inputText, 0, 10);
$formatted = number_format($inputNum, 2);
$currency = $inputNum < 0 ? '-$' . number_format(abs($inputNum), 2) : '$' . $formatted;
$paddedAmount = sprintf('%10.2f', $inputNum);
$randomNumber = random_int(1, 100);
$rounded = round($inputNum);
$ceiling = (int) ceil($inputNum);
$now = new DateTimeImmutable('now', $timezone);
// count calendar days, so the time of day does not change the result
$today = new DateTimeImmutable($now->format('Y-m-d'), $timezone);
$yearStart = new DateTimeImmutable($today->format('Y') . '-01-01', $timezone);
$formattedDate = $now->format('l, F j, Y');
$formattedTime = $now->format('g:i:s A T');
$tomorrow = $now->modify('+1 day')->format('Y-m-d');
$daysSinceYearStart = date_diff($yearStart, $today)->days;
$christmas = new DateTimeImmutable($today->format('Y') . '-12-25', $timezone);
if ($christmas < $today) {
    $christmas = $christmas->modify('+1 year');
}
$daysUntilChristmas = date_diff($today, $christmas)->days;
$wordCount = $trimmed === '' ? 0 : count(preg_split('/\s+/', $trimmed));
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Cunkle, Timothy">
    <meta name="description" content="CS2623 Server-Side Programming">
    <title>CS2623 - Exercise 17-1 Strings and Dates</title>
  </head>

  <body>
    <header>
      <h1>CS2623 Server-Side Programming</h1>
    </header>

    <main>
      <h1>String, Number and Date Functions</h1>
      <form method="post">
        <label>
          Enter text:<br>
          <input type="text" name="text" size="40" value="<?= htmlspecialchars($inputText, ENT_QUOTES, 'UTF-8') ?>">
        </label><br>
        <label>
          Search within text:
          <input type="text" name="search" size="20" value="<?= htmlspecialchars($searchFor, ENT_QUOTES, 'UTF-8') ?>">
        </label><br>
        <label>
          Dollar amount:
          <input type="number" step="0.01" name="amount" value="<?= htmlspecialchars((string) $inputNum, ENT_QUOTES, 'UTF-8') ?>">
        </label><br>
        <button type="submit">Analyze</button>
      </form>

      <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <h2>String Results</h2>
        <ul>
          <li>Original: <?= htmlspecialchars($inputText, ENT_QUOTES, 'UTF-8') ?></li>
          <li>Lowercase: <?= htmlspecialchars($lower, ENT_QUOTES, 'UTF-8') ?></li>
          <li>Uppercase: <?= htmlspecialchars($upper, ENT_QUOTES, 'UTF-8') ?></li>
          <li>Trimmed length: <?= htmlspecialchars((string) ($length), ENT_QUOTES, 'UTF-8') ?> characters</li>
          <li>Vowels replaced: <?= htmlspecialchars($vowelsReplaced, ENT_QUOTES, 'UTF-8') ?></li>
          <li>First 10 characters: <?= htmlspecialchars($firstTen, ENT_QUOTES, 'UTF-8') ?></li>
          <li>Word count: <?= htmlspecialchars((string) ($wordCount), ENT_QUOTES, 'UTF-8') ?></li>
          <?php if ($searchFor !== ''): ?>
            <li>Contains search: <?= $contains ? 'Yes' : 'No' ?></li>
            <li>Starts with search: <?= $startsWith ? 'Yes' : 'No' ?></li>
            <li>Ends with search: <?= $endsWith ? 'Yes' : 'No' ?></li>
          <?php endif; ?>
        </ul>

        <h2>Number Results</h2>
        <ul>
          <li>Formatted: <?= htmlspecialchars($currency, ENT_QUOTES, 'UTF-8') ?></li>
          <li>Padded: <?= htmlspecialchars($paddedAmount, ENT_QUOTES, 'UTF-8') ?></li>
          <li>Rounded: <?= htmlspecialchars((string) (number_format($rounded, 0)), ENT_QUOTES, 'UTF-8') ?></li>
          <li>Ceiling: <?= htmlspecialchars((string) ($ceiling), ENT_QUOTES, 'UTF-8') ?></li>
          <li>Random (1-100): <?= htmlspecialchars((string) ($randomNumber), ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
      <?php endif; ?>

      <h2>Date and Time (US Central / Apollo-safe)</h2>
      <ul>
        <li>Today: <?= htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8') ?></li>
        <li>Time: <?= htmlspecialchars($formattedTime, ENT_QUOTES, 'UTF-8') ?></li>
        <li>Tomorrow: <?= htmlspecialchars($tomorrow, ENT_QUOTES, 'UTF-8') ?></li>
        <li>Days since January 1: <?= htmlspecialchars((string) ($daysSinceYearStart), ENT_QUOTES, 'UTF-8') ?></li>
        <li>Days until Christmas: <?= htmlspecialchars((string) ($daysUntilChristmas), ENT_QUOTES, 'UTF-8') ?></li>
      </ul>
    </main>

    <footer>
      <p>Disclaimer: Oklahoma City Community College does not necessarily endorse the content or the respective links of this web page.</p>
    </footer>

  </body>

</html>
