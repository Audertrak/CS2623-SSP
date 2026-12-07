<?php
declare(strict_types=1);

final class TaskRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function categories(): array
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'SELECT id, name FROM categories ORDER BY name'
            );
            $statement->execute([]);
            return $statement->fetchAll();
        } finally {
            $statement = null;
        }
    }

    public function listForUser(
        int $user_id,
        ?string $status,
        ?string $priority,
        ?string $keyword
    ): array {
        $statement = null;
        $keyword_pattern = $keyword === null ? null : $this->likePattern($keyword);

        try {
            $statement = $this->pdo->prepare(
                'SELECT t.id, t.title, t.description, t.category_id,
                        t.priority, t.status, t.due_date, c.name AS category_name
                 FROM tasks AS t
                 LEFT JOIN categories AS c ON c.id = t.category_id
                 WHERE t.user_id = :user_id
                   AND (:status_filter IS NULL OR t.status = :status_value)
                   AND (:priority_filter IS NULL OR t.priority = :priority_value)
                   AND (:keyword_filter IS NULL OR t.title LIKE :keyword_value)
                 ORDER BY t.due_date IS NULL, t.due_date, t.id'
            );
            $statement->execute([
                'user_id' => $user_id,
                'status_filter' => $status,
                'status_value' => $status,
                'priority_filter' => $priority,
                'priority_value' => $priority,
                'keyword_filter' => $keyword,
                'keyword_value' => $keyword_pattern,
            ]);
            return $statement->fetchAll();
        } finally {
            $statement = null;
        }
    }

    public function findForUser(int $task_id, int $user_id): ?array
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'SELECT id, title, description, category_id, priority, status, due_date
                 FROM tasks
                 WHERE id = :task_id AND user_id = :user_id
                 LIMIT 1'
            );
            $statement->execute([
                'task_id' => $task_id,
                'user_id' => $user_id,
            ]);
            $task = $statement->fetch();
            return $task === false ? null : $task;
        } finally {
            $statement = null;
        }
    }

    public function createForUser(int $user_id, array $task): void
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO tasks (
                    user_id, category_id, title, description, priority, status,
                    due_date, created_at, updated_at
                 ) VALUES (
                    :user_id, :category_id, :title, :description, :priority, :status,
                    :due_date, NOW(), NOW()
                 )'
            );
            $statement->execute([
                'user_id' => $user_id,
                'category_id' => $task['category_id'],
                'title' => $task['title'],
                'description' => $task['description'],
                'priority' => $task['priority'],
                'status' => $task['status'],
                'due_date' => $task['due_date'],
            ]);
        } finally {
            $statement = null;
        }
    }

    public function updateForUser(int $task_id, int $user_id, array $task): int
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'UPDATE tasks
                 SET category_id = :category_id, title = :title,
                     description = :description, priority = :priority,
                     status = :status, due_date = :due_date, updated_at = NOW()
                 WHERE id = :task_id AND user_id = :user_id'
            );
            $statement->execute([
                'category_id' => $task['category_id'],
                'title' => $task['title'],
                'description' => $task['description'],
                'priority' => $task['priority'],
                'status' => $task['status'],
                'due_date' => $task['due_date'],
                'task_id' => $task_id,
                'user_id' => $user_id,
            ]);
            return $statement?->rowCount() ?? 0;
        } finally {
            $statement = null;
        }
    }

    public function deleteForUser(int $task_id, int $user_id): int
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'DELETE FROM tasks WHERE id = :task_id AND user_id = :user_id'
            );
            $statement->execute([
                'task_id' => $task_id,
                'user_id' => $user_id,
            ]);
            return $statement->rowCount();
        } finally {
            $statement = null;
        }
    }

    private function likePattern(string $keyword): string
    {
        if (
            str_contains($keyword, '%')
            || str_contains($keyword, '_')
            || str_contains($keyword, '\\')
        ) {
            $keyword = addcslashes($keyword, '%_\\');
        }
        return '%' . $keyword . '%';
    }
}
