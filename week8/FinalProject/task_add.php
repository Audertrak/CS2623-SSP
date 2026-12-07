<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/TaskException.php';
require_once __DIR__ . '/includes/TaskRepository.php';
require_once __DIR__ . '/includes/task_helpers.php';

$timezone = new DateTimeZone('America/Chicago');
$task_repository = new TaskRepository($pdo);
$errors = [];
$categories = [];
$category_load_failed = false;

try {
    $categories = $task_repository->categories();
} catch (PDOException | RuntimeException $exception) {
    error_log('Category list failed: ' . $exception->getMessage());
    $errors[] = 'Categories could not load. Please try again.';
    $category_load_failed = true;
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
$request_method = filter_input(INPUT_SERVER, 'REQUEST_METHOD');

if ($request_method === 'POST' && !$category_load_failed) {
    $form = read_task_form($category_ids, $timezone);
    $values = $form['values'];
    $errors = array_merge($errors, $form['errors']);

    if ($errors === []) {
        try {
            try {
                $task_repository->createForUser(
                    (int) $_SESSION['user_id'],
                    $form['clean']
                );
            } catch (PDOException | RuntimeException $exception) {
                error_log('Task insert failed: ' . $exception->getMessage());
                throw new TaskException(
                    'Could not save task. Please try again.',
                    500,
                    $exception
                );
            }
            header('Location: dashboard.php');
            exit;
        } catch (TaskException $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$page_title = 'New task';
require __DIR__ . '/includes/header.php';
?>
    <h2>New task</h2>
<?php foreach ($errors as $error) { ?>
    <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php } ?>
<?php if (!$category_load_failed) { ?>
    <form method="post" action="task_add.php">
<?php require __DIR__ . '/includes/task_form_fields.php'; ?>
      <p>
        <button type="submit">Save task</button>
      </p>
    </form>
<?php } ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
