<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use PDO;

class Comment extends Model
{
    private static bool $replySchemaChecked = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureReplySchema();
    }

    public function forPost(int $postId): array
    {
        $statement = $this->db->prepare(
            'SELECT comments.*, users.username
             FROM comments
             INNER JOIN users ON users.id = comments.user_id
             WHERE comments.post_id = :post_id
             ORDER BY comments.created_at ASC, comments.id ASC'
        );
        $statement->execute(['post_id' => $postId]);
        $rows = $statement->fetchAll();

        $indexed = [];
        foreach ($rows as $row) {
            $row['children'] = [];
            $indexed[(int) $row['id']] = $row;
        }

        $tree = [];
        foreach (array_keys($indexed) as $commentId) {
            $parentId = (int) ($indexed[$commentId]['parent_id'] ?? 0);
            if ($parentId > 0 && isset($indexed[$parentId])) {
                $indexed[$parentId]['children'][] = &$indexed[$commentId];
                continue;
            }

            $tree[] = &$indexed[$commentId];
        }

        return $tree;
    }

    public function recent(int $limit = 5): array
    {
        $statement = $this->db->prepare(
            'SELECT comments.id, comments.body, comments.created_at, users.username,
                    posts.title AS post_title, posts.slug AS post_slug
             FROM comments
             INNER JOIN users ON users.id = comments.user_id
             INNER JOIN posts ON posts.id = comments.post_id
             ORDER BY comments.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM comments WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $statement = $this->db->prepare(
            'INSERT INTO comments (post_id, user_id, parent_id, body, created_at, updated_at)
             VALUES (:post_id, :user_id, :parent_id, :body, NOW(), NOW())'
        );

        return $statement->execute([
            'post_id' => $data['post_id'],
            'user_id' => $data['user_id'],
            'parent_id' => $data['parent_id'],
            'body' => $data['body'],
        ]);
    }

    public function delete(int $id): bool
    {
        $ids = $this->descendantIds($id);
        $placeholders = implode(', ', array_fill(0, count($ids), '?'));
        $statement = $this->db->prepare("DELETE FROM comments WHERE id IN ({$placeholders})");
        return $statement->execute($ids);
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM comments')->fetchColumn();
    }

    public function countForPost(int $postId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM comments WHERE post_id = :post_id');
        $statement->execute(['post_id' => $postId]);
        return (int) $statement->fetchColumn();
    }

    private function descendantIds(int $id): array
    {
        $ids = [$id];

        $statement = $this->db->prepare('SELECT id FROM comments WHERE parent_id = :parent_id');
        $statement->execute(['parent_id' => $id]);

        foreach ($statement->fetchAll() as $row) {
            $ids = [...$ids, ...$this->descendantIds((int) $row['id'])];
        }

        return $ids;
    }

    private function ensureReplySchema(): void
    {
        if (self::$replySchemaChecked) {
            return;
        }

        $columnExists = (bool) $this->db
            ->query("SHOW COLUMNS FROM comments LIKE 'parent_id'")
            ->fetch();

        if (! $columnExists) {
            $this->db->exec(
                'ALTER TABLE comments
                 ADD COLUMN parent_id INT UNSIGNED NULL AFTER user_id,
                 ADD INDEX idx_comments_parent_id (parent_id),
                 ADD CONSTRAINT fk_comments_parent
                     FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE'
            );
        }

        self::$replySchemaChecked = true;
    }
}
