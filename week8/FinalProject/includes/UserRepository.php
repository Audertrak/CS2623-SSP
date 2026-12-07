<?php
declare(strict_types=1);

final class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function hasUsernameOrEmail(string $username, string $email): bool
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'SELECT id FROM users
                 WHERE username = :username OR email = :email
                 LIMIT 1'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
            ]);
            return $statement->fetch() !== false;
        } finally {
            $statement = null;
        }
    }

    public function findByUsername(string $username): ?array
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'SELECT id, username, password_hash
                 FROM users
                 WHERE username = :username
                 LIMIT 1'
            );
            $statement->execute(['username' => $username]);
            $user = $statement->fetch();
            return $user === false ? null : $user;
        } finally {
            $statement = null;
        }
    }

    public function create(string $username, string $email, string $password_hash): int
    {
        $statement = null;
        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO users (username, email, password_hash, created_at)
                 VALUES (:username, :email, :password_hash, NOW())'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
                'password_hash' => $password_hash,
            ]);
            return (int) $this->pdo->lastInsertId();
        } finally {
            $statement = null;
        }
    }
}
