<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

class Category extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM categories ORDER BY id ASC')->fetchAll();
    }

    public function allWithPostCounts(): array
    {
        $sql = 'SELECT categories.*,
                       COUNT(posts.id) AS post_count
                FROM categories
                LEFT JOIN posts ON posts.category_id = categories.id
                GROUP BY categories.id, categories.name, categories.slug, categories.created_at, categories.updated_at
                ORDER BY categories.id ASC';

        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $statement->execute(['slug' => $slug]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $statement = $this->db->prepare(
            'INSERT INTO categories (name, slug, created_at, updated_at)
             VALUES (:name, :slug, NOW(), NOW())'
        );

        return $statement->execute([
            'name' => $data['name'],
            'slug' => $data['slug'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            'UPDATE categories SET name = :name, slug = :slug, updated_at = NOW() WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }

    public function recentWithPostCounts(int $limit = 5): array
    {
        $statement = $this->db->prepare(
            'SELECT categories.*,
                    COUNT(posts.id) AS post_count
             FROM categories
             LEFT JOIN posts ON posts.category_id = categories.id
             GROUP BY categories.id, categories.name, categories.slug, categories.created_at, categories.updated_at
             ORDER BY categories.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function nameExists(string $name, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM categories WHERE name = :name';
        $params = ['name' => $name];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $ignoreId;
        }

        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM categories WHERE slug = :slug';
        $params = ['slug' => $slug];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $ignoreId;
        }

        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    public function otherCategories(int $excludeId): array
    {
        $statement = $this->db->prepare('SELECT * FROM categories WHERE id != :id ORDER BY name ASC');
        $statement->execute(['id' => $excludeId]);
        return $statement->fetchAll();
    }
}
