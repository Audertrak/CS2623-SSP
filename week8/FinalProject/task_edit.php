<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/TaskRepository.php';
require_once __DIR__ . '/includes/task_helpers.php';

$request_method = filter_input(INPUT_SERVER, 'REQUEST_METHOD');
$task_id = $request_method === 'POST'
    ? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)
    : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!is_int($task_id) || $task_id < 1) {
    header('Location: dashboard.php');
    exit;
}

$task_repository = new TaskRepository($pdo);
$timezone = new DateTimeZone('America/Chicago');
$existing = null;
$categories = [];
$errors = [];
$load_failed = false;

try {
    $existing = $task_repository->findForUser($task_id, (int) $_SESSION['user_id']);
    if ($existing === null) {
        header('Location: dashboard.php');
        exit;
    }
    $categories = $task_repository->categories();
} catch (PDOException | RuntimeException $exception) {
    error_log('Task edit load failed: ' . $exception->getMessage());
    $errors[] = 'The task could not load. Please try again.';
    $load_failed = true;
}

$category_ids = array_map(
    fn(array $category): int => (int) $category['id'],
    $categories
);
$values = [
    'title' => '',
    'description' => '',
    'category_id' => '',
    'priority' => 'medium',
    'status' => 'pending',
    'due_date' => '',
];
if ($existing !== null) {
    $values = [
        'title' => (string) $existing['title'],
        'description' => (string) ($existing['description'] ?? ''),
        'category_id' => (string) ($existing['category_id'] ?? ''),
        'priority' => (string) $existing['priority'],
        'status' => (string) $existing['status'],
        'due_date' => (string) ($existing['due_date'] ?? ''),
    ];
}

if ($request_method === 'POST' && !$load_failed) {
    $form = read_task_form($category_ids, $timezone);
    $values = $form['values'];
    $errors = array_merge($errors, $form['errors']);

    if ($errors === []) {
        try {
            $task_repository->updateForUser(
                $task_id,
                (int) $_SESSION['user_id'],
                $form['clean']
            );
            header('Location: dashboard.php');
            exit;
        } catch (PDOException | RuntimeException $exception) {
            error_log('Task update failed: ' . $exception->getMessage());
            $errors[] = 'Could not save task. Please try again.';
        }
    }
}

$page_title = 'Edit task';
require __DIR__ . '/includes/header.php';
?>
    <h2>Edit task</h2>
<?php foreach ($errors as $error) { ?>
    <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php } ?>
<?php if (!$load_failed) { ?>
    <form method="post" action="task_edit.php">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $task_id, ENT_QUOTES, 'UTF-8'); ?>">
<?php require __DIR__ . '/includes/task_form_fields.php'; ?>
      <p>
        <button type="submit">Save changes</button>
      </p>
    </form>
<?php } ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
