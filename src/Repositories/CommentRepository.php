<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class CommentRepository
{
    public function findByPostId(int $postId): array
    {
        $sql = "SELECT comments.*, users.name AS user_name, users.id AS user_id
                FROM comments
                INNER JOIN users ON comments.user_id = users.id
                WHERE comments.post_id = :post_id
                ORDER BY comments.id DESC";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll();
    }

    public function create(int $postId, int $userId, string $content): int
    {
        $stmt = Database::pdo()->prepare(
            "INSERT INTO comments (post_id, user_id, content) VALUES (:post_id, :user_id, :content)"
        );
        $stmt->execute([
            'post_id' => $postId,
            'user_id' => $userId,
            'content' => $content,
        ]);
        return (int)Database::pdo()->lastInsertId();
    }
}
