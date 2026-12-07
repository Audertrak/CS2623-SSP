<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/TaskRepository.php';

$request_method = filter_input(INPUT_SERVER, 'REQUEST_METHOD');
$is_post = $request_method === 'POST';
$task_id = $is_post
    ? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)
    : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!is_int($task_id) || $task_id < 1) {
    header('Location: dashboard.php');
    exit;
}

$task_repository = new TaskRepository($pdo);
$error = '';
$task = null;

try {
    if ($is_post) {
        $deleted = $task_repository->deleteForUser(
            $task_id,
            (int) $_SESSION['user_id']
        );
        if ($deleted === 0) {
            error_log('Unauthorized delete attempt by user_id ' . $_SESSION['user_id']);
        }
        header('Location: dashboard.php');
        exit;
    }

    $task = $task_repository->findForUser(
        $task_id,
        (int) $_SESSION['user_id']
    );
    if ($task === null) {
        header('Location: dashboard.php');
        exit;
    }
} catch (PDOException | RuntimeException $exception) {
    error_log('Task delete failed: ' . $exception->getMessage());
    $error = 'The task could not be deleted. Please try again.';
}

$page_title = 'Delete task';
require __DIR__ . '/includes/header.php';
?>
    <h2>Delete task</h2>
<?php if ($error !== '') { ?>
    <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <p><a href="dashboard.php">Return to dashboard</a></p>
<?php } elseif ($task !== null) { ?>
    <p>Are you sure you want to delete <strong><?php echo htmlspecialchars((string) $task['title'], ENT_QUOTES, 'UTF-8'); ?></strong>?</p>
    <form method="post" action="task_delete.php">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $task['id'], ENT_QUOTES, 'UTF-8'); ?>">
      <p>
        <button type="submit">Delete</button>
        <a href="dashboard.php">Cancel</a>
      </p>
    </form>
<?php } ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
