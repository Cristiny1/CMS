<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use PDO;

class Post extends Model
{
    private static bool $engagementSchemaChecked = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureEngagementSchema();
    }

    public function paginatePublic(int $page, int $perPage, ?int $categoryId = null, string $search = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $conditions = ['1=1'];
        $params = [];

        if ($categoryId !== null) {
            $conditions[] = 'posts.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($search !== '') {
            $conditions[] = '(posts.title LIKE :search OR posts.content LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $where = implode(' AND ', $conditions);

        $countStatement = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE {$where}");
        $countStatement->execute($params);
        $total = (int) $countStatement->fetchColumn();

        $sql = "SELECT posts.*, categories.name AS category_name, categories.slug AS category_slug, users.username AS author_name
                FROM posts
                INNER JOIN categories ON categories.id = posts.category_id
                INNER JOIN users ON users.id = posts.user_id
                WHERE {$where}
                ORDER BY posts.created_at DESC
                LIMIT :limit OFFSET :offset";

        $statement = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $statement->bindValue(':' . $key, $value);
        }
        $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return [
            'data' => $statement->fetchAll(),
            'total' => $total,
        ];
    }

    public function paginateForUser(int $userId, bool $admin, int $page, int $perPage, string $search = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $conditions = [];
        $params = [];

        if (! $admin) {
            $conditions[] = 'posts.user_id = :user_id';
            $params['user_id'] = $userId;
        }

        if ($search !== '') {
            $conditions[] = '(posts.title LIKE :search OR posts.content LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $where = $conditions === [] ? '1=1' : implode(' AND ', $conditions);

        $countStatement = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE {$where}");
        $countStatement->execute($params);
        $total = (int) $countStatement->fetchColumn();

        $sql = "SELECT posts.*, categories.name AS category_name, users.username AS author_name
                FROM posts
                INNER JOIN categories ON categories.id = posts.category_id
                INNER JOIN users ON users.id = posts.user_id
                WHERE {$where}
                ORDER BY posts.created_at DESC
                LIMIT :limit OFFSET :offset";

        $statement = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $statement->bindValue(':' . $key, $value);
        }
        $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return [
            'data' => $statement->fetchAll(),
            'total' => $total,
        ];
    }

    public function updateImage(int $id, ?string $image): bool
    {
        $statement = $this->db->prepare(
            'UPDATE posts SET image = :image, updated_at = NOW() WHERE id = :id'
        );
        return $statement->execute(['id' => $id, 'image' => $image]);
    }
    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT posts.*, categories.name AS category_name, users.username AS author_name
             FROM posts
             INNER JOIN categories ON categories.id = posts.category_id
             INNER JOIN users ON users.id = posts.user_id
             WHERE posts.id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->db->prepare(
            'SELECT posts.*, categories.name AS category_name, categories.slug AS category_slug, users.username AS author_name
             FROM posts
             INNER JOIN categories ON categories.id = posts.category_id
             INNER JOIN users ON users.id = posts.user_id
             WHERE posts.slug = :slug
             LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $statement = $this->db->prepare(
            'INSERT INTO posts (user_id, category_id, title, slug, content, image, created_at, updated_at)
             VALUES (:user_id, :category_id, :title, :slug, :content, :image, NOW(), NOW())'
        );

        return $statement->execute([
            'user_id' => $data['user_id'],
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $data['slug'],
            'content' => $data['content'],
            'image' => $data['image'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            'UPDATE posts
             SET category_id = :category_id, title = :title, slug = :slug, content = :content, image = :image, updated_at = NOW()
             WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $data['slug'],
            'content' => $data['content'],
            'image' => $data['image'],
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM posts WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM posts WHERE slug = :slug';
        $params = ['slug' => $slug];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $ignoreId;
        }

        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM posts')->fetchColumn();
    }

    public function recent(int $limit = 5): array
    {
        $statement = $this->db->prepare(
            'SELECT posts.id, posts.title, posts.slug, posts.created_at, users.username AS author_name
             FROM posts
             INNER JOIN users ON users.id = posts.user_id
             ORDER BY posts.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function countByCategory(int $categoryId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM posts WHERE category_id = :category_id');
        $statement->execute(['category_id' => $categoryId]);
        return (int) $statement->fetchColumn();
    }

    public function reassignCategory(int $fromCategoryId, int $toCategoryId): bool
    {
        $statement = $this->db->prepare(
            'UPDATE posts
             SET category_id = :to_category_id, updated_at = NOW()
             WHERE category_id = :from_category_id'
        );

        return $statement->execute([
            'from_category_id' => $fromCategoryId,
            'to_category_id' => $toCategoryId,
        ]);
    }

    public function hasLiked(int $postId, int $userId): bool
    {
        $statement = $this->db->prepare(
            'SELECT COUNT(*) FROM post_likes WHERE post_id = :post_id AND user_id = :user_id'
        );
        $statement->execute([
            'post_id' => $postId,
            'user_id' => $userId,
        ]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function toggleLike(int $postId, int $userId): array
    {
        if ($this->hasLiked($postId, $userId)) {
            $statement = $this->db->prepare(
                'DELETE FROM post_likes WHERE post_id = :post_id AND user_id = :user_id'
            );
            $statement->execute([
                'post_id' => $postId,
                'user_id' => $userId,
            ]);

            return [
                'liked' => false,
                'likes_count' => $this->syncLikesCount($postId),
            ];
        }

        $statement = $this->db->prepare(
            'INSERT INTO post_likes (post_id, user_id, created_at) VALUES (:post_id, :user_id, NOW())'
        );
        $statement->execute([
            'post_id' => $postId,
            'user_id' => $userId,
        ]);

        return [
            'liked' => true,
            'likes_count' => $this->syncLikesCount($postId),
        ];
    }

    public function incrementShareCount(int $postId): int
    {
        $statement = $this->db->prepare(
            'UPDATE posts SET shares_count = shares_count + 1 WHERE id = :id'
        );
        $statement->execute(['id' => $postId]);

        $statement = $this->db->prepare('SELECT shares_count FROM posts WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $postId]);

        return (int) $statement->fetchColumn();
    }

    private function syncLikesCount(int $postId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM post_likes WHERE post_id = :post_id');
        $statement->execute(['post_id' => $postId]);
        $likesCount = (int) $statement->fetchColumn();

        $statement = $this->db->prepare(
            'UPDATE posts SET likes_count = :likes_count WHERE id = :id'
        );
        $statement->execute([
            'likes_count' => $likesCount,
            'id' => $postId,
        ]);

        return $likesCount;
    }

    private function ensureEngagementSchema(): void
    {
        if (self::$engagementSchemaChecked) {
            return;
        }

        $likesCountExists = (bool) $this->db
            ->query("SHOW COLUMNS FROM posts LIKE 'likes_count'")
            ->fetch();
        if (! $likesCountExists) {
            $this->db->exec(
                'ALTER TABLE posts
                 ADD COLUMN likes_count INT UNSIGNED NOT NULL DEFAULT 0 AFTER image'
            );
        }

        $sharesCountExists = (bool) $this->db
            ->query("SHOW COLUMNS FROM posts LIKE 'shares_count'")
            ->fetch();
        if (! $sharesCountExists) {
            $this->db->exec(
                'ALTER TABLE posts
                 ADD COLUMN shares_count INT UNSIGNED NOT NULL DEFAULT 0 AFTER likes_count'
            );
        }

        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS post_likes (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                post_id INT UNSIGNED NOT NULL,
                user_id INT UNSIGNED NOT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_post_likes (post_id, user_id),
                CONSTRAINT fk_post_likes_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
                CONSTRAINT fk_post_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )'
        );

        self::$engagementSchemaChecked = true;
    }
}
