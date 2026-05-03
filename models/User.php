<?php

declare(strict_types=1);

namespace Models;

use Core\Model;

class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        return $statement->fetch() ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $statement->execute(['username' => $username]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): int|false
    {
        $statement = $this->db->prepare(
            'INSERT INTO users (username, email, password, role, created_at, updated_at)
             VALUES (:username, :email, :password, :role, :created_at, NOW())'
        );

        $created = $statement->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'] ?? 'user',
            'created_at' => $data['created_at'] ?? date('Y-m-d H:i:s'),
        ]);

        return $created ? (int) $this->db->lastInsertId() : false;
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
    public function update(int $id, array $data): bool
{
    $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'name' => $data['name'],
        'email' => $data['email'],
        'id' => $id
    ]);
}
}
