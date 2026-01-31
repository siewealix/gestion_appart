<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class MaintenanceTicket
{
    public static function all(string $status = ''): array
    {
        $sql = 'SELECT maintenance_tickets.*, apartments.number AS apartment_number FROM maintenance_tickets JOIN apartments ON maintenance_tickets.apartment_id = apartments.id';
        $params = [];
        if ($status !== '') {
            $sql .= ' WHERE maintenance_tickets.status = ?';
            $params = [$status];
        }
        $sql .= ' ORDER BY maintenance_tickets.created_at DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM maintenance_tickets WHERE id = ?');
        $stmt->execute([$id]);
        $ticket = $stmt->fetch();
        return $ticket ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare('INSERT INTO maintenance_tickets (apartment_id, description, priority, status, opened_at, cost, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $data['apartment_id'],
            $data['description'],
            $data['priority'],
            $data['status'],
            $data['opened_at'],
            $data['cost'],
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE maintenance_tickets SET apartment_id = ?, description = ?, priority = ?, status = ?, opened_at = ?, closed_at = ?, cost = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([
            $data['apartment_id'],
            $data['description'],
            $data['priority'],
            $data['status'],
            $data['opened_at'],
            $data['closed_at'],
            $data['cost'],
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM maintenance_tickets WHERE id = ?');
        $stmt->execute([$id]);
    }
}
