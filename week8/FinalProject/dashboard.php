<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/TaskRepository.php';

$timezone = new DateTimeZone('America/Chicago');
$today = new DateTimeImmutable('today', $timezone);
$status_options = [
    'pending' => 'Pending',
    'in_progress' => 'In progress',
    'done' => 'Done',
];
$priority_options = [
    'low' => 'Low',
    'medium' => 'Medium',
    'high' => 'High',
];
$errors = [];
$status_filter = get_value('status');
$priority_filter = get_value('priority');
$keyword = trim(get_value('q'));

if ($status_filter !== '' && !in_array($status_filter, array_keys($status_options), true)) {
    $errors[] = 'Choose a valid status filter.';
    $status_filter = '';
}
if ($priority_filter !== '' && !in_array($priority_filter, array_keys($priority_options), true)) {
    $errors[] = 'Choose a valid priority filter.';
    $priority_filter = '';
}
if (strlen($keyword) > 100) {
    $errors[] = 'Search text must be 100 characters or fewer.';
    $keyword = '';
}
if ($keyword !== '' && preg_match('/^[^\p{Cc}]+$/u', $keyword) !== 1) {
    $errors[] = 'Search text must contain printable characters only.';
    $keyword = '';
}
$has_wildcards = str_contains($keyword, '%')
    || str_contains($keyword, '_')
    || str_contains($keyword, '\\');

$tasks = [];
try {
    $task_repository = new TaskRepository($pdo);
    $tasks = $task_repository->listForUser(
        (int) $_SESSION['user_id'],
        $status_filter !== '' ? $status_filter : null,
        $priority_filter !== '' ? $priority_filter : null,
        $keyword !== '' ? $keyword : null
    );
} catch (PDOException | RuntimeException $exception) {
    error_log('Dashboard query failed: ' . $exception->getMessage());
    $errors[] = 'Tasks could not load. Please try again.';
}

$page_title = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
    <h2>Welcome, <?php echo htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>!</h2>
<?php foreach ($errors as $error) { ?>
    <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php } ?>
    <form method="get" action="dashboard.php">
      <p>
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="">All</option>
<?php foreach ($status_options as $value => $label) { ?>
          <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $status_filter === $value ? ' selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
<?php } ?>
        </select>
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
          <option value="">All</option>
<?php foreach ($priority_options as $value => $label) { ?>
          <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $priority_filter === $value ? ' selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
<?php } ?>
        </select>
        <label for="q">Title contains</label>
        <input type="text" id="q" name="q" maxlength="100" value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit">Apply</button>
      </p>
    </form>
<?php if ($has_wildcards) { ?>
    <p class="notice">Wildcard characters in this search match as plain text.</p>
<?php } ?>
    <p>Tasks in this view: <?php echo htmlspecialchars((string) count($tasks), ENT_QUOTES, 'UTF-8'); ?></p>
    <table>
      <caption>Your tasks</caption>
      <thead>
        <tr>
          <th scope="col">Title</th>
          <th scope="col">Task reference</th>
          <th scope="col">Category</th>
          <th scope="col">Priority</th>
          <th scope="col">Status</th>
          <th scope="col">Due (Chicago)</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
<?php if ($tasks === []) { ?>
        <tr>
          <td colspan="7">No tasks match this view.</td>
        </tr>
<?php } ?>
<?php foreach ($tasks as $task) {
    $overdue = false;
    $due_text = 'No due date';
    if ($task['due_date'] !== null) {
        $due_date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            (string) $task['due_date'],
            $timezone
        );
        $date_errors = DateTimeImmutable::getLastErrors();
        if (
            $due_date === false
            || $date_errors !== false
                && ($date_errors['warning_count'] > 0 || $date_errors['error_count'] > 0)
        ) {
            $due_text = 'Invalid date';
        } else {
            $difference = $today->diff($due_date);
            $overdue = $difference->invert === 1 && $task['status'] !== 'done';
            $days = $difference->days ?? 0;
            $unit = $days === 1 ? 'day' : 'days';
            $due_note = match (true) {
                $task['status'] === 'done' => 'done',
                $days === 0 => 'due today',
                $difference->invert === 1 => $days . ' ' . $unit . ' overdue',
                default => $days . ' ' . $unit . ' left',
            };
            $due_text = $due_date->format('M j, Y') . ' (' . $due_note . ')';
        }
    }

    $priority_class = match ($task['priority']) {
        'high' => 'priority-high',
        'medium' => 'priority-medium',
        default => 'priority-low',
    };
    $status_label = match ($task['status']) {
        'done' => 'Done',
        'in_progress' => 'In progress',
        default => 'Pending',
    };
    $category_label = (string) ($task['category_name'] ?? 'None');
    $task_id = htmlspecialchars((string) $task['id'], ENT_QUOTES, 'UTF-8');
    $task_reference = 'T-' . str_pad((string) $task['id'], 4, '0', STR_PAD_LEFT);
?>
        <tr<?php echo $overdue ? ' class="overdue"' : ''; ?>>
          <td><?php echo htmlspecialchars(string: (string) $task['title'], flags: ENT_QUOTES, encoding: 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($task_reference, ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($category_label, ENT_QUOTES, 'UTF-8'); ?></td>
          <td class="<?php echo htmlspecialchars($priority_class, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(strtoupper((string) $task['priority']), ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($status_label, ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($due_text, ENT_QUOTES, 'UTF-8'); ?></td>
          <td><a href="task_edit.php?id=<?php echo $task_id; ?>">Edit</a> <a href="task_delete.php?id=<?php echo $task_id; ?>">Delete</a></td>
        </tr>
<?php } ?>
      </tbody>
    </table>
<?php require __DIR__ . '/includes/footer.php'; ?>
