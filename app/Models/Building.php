<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Building
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT * FROM buildings';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE name LIKE ? OR address LIKE ?';
            $params = ["%{$search}%", "%{$search}%"];
        }
        $sql .= ' ORDER BY created_at DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM buildings WHERE id = ?');
        $stmt->execute([$id]);
        $building = $stmt->fetch();
        return $building ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare('INSERT INTO buildings (name, address, notes, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$data['name'], $data['address'], $data['notes']]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE buildings SET name = ?, address = ?, notes = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$data['name'], $data['address'], $data['notes'], $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM buildings WHERE id = ?');
        $stmt->execute([$id]);
    }
}
