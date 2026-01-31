<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Tenant
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT * FROM tenants';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ?';
            $params = ["%{$search}%", "%{$search}%", "%{$search}%"];
        }
        $sql .= ' ORDER BY created_at DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM tenants WHERE id = ?');
        $stmt->execute([$id]);
        $tenant = $stmt->fetch();
        return $tenant ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare('INSERT INTO tenants (first_name, last_name, email, phone, id_number, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['id_number'],
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE tenants SET first_name = ?, last_name = ?, email = ?, phone = ?, id_number = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['id_number'],
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM tenants WHERE id = ?');
        $stmt->execute([$id]);
    }
}
