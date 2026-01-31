<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Charge
{
    public static function all(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM charges ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM charges WHERE id = ?');
        $stmt->execute([$id]);
        $charge = $stmt->fetch();
        return $charge ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare('INSERT INTO charges (name, amount, is_fixed, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$data['name'], $data['amount'], $data['is_fixed']]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE charges SET name = ?, amount = ?, is_fixed = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$data['name'], $data['amount'], $data['is_fixed'], $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM charges WHERE id = ?');
        $stmt->execute([$id]);
    }
}
