<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class BlogRepository
{
    public function findAll(): array
    {
        $sql = "SELECT posts.*, users.name AS author_name, users.id AS user_id
                FROM posts
                INNER JOIN users ON posts.user_id = users.id
                ORDER BY posts.id DESC";
        return Database::pdo()->query($sql)->fetchAll();
    }

    public function findOne(int $id): ?array
    {
        $sql = "SELECT posts.*, users.name AS author_name, users.id AS user_id
                FROM posts
                INNER JOIN users ON posts.user_id = users.id
                WHERE posts.id = :id";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $userId, string $title, string $content): int
    {
        $stmt = Database::pdo()->prepare(
            "INSERT INTO posts (user_id, title, content) VALUES (:user_id, :title, :content)"
        );
        $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'content' => $content,
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public function findByUserId(int $userId): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT posts.*, users.name AS author_name, users.id AS user_id
             FROM posts
             INNER JOIN users ON posts.user_id = users.id
             WHERE posts.user_id = :uid
             ORDER BY posts.id DESC"
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }
}
