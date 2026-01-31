<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Apartment
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT apartments.*, buildings.name AS building_name FROM apartments JOIN buildings ON apartments.building_id = buildings.id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE apartments.number LIKE ? OR buildings.name LIKE ?';
            $params = ["%{$search}%", "%{$search}%"];
        }
        $sql .= ' ORDER BY apartments.created_at DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT apartments.*, buildings.name AS building_name FROM apartments JOIN buildings ON apartments.building_id = buildings.id WHERE apartments.id = ?');
        $stmt->execute([$id]);
        $apartment = $stmt->fetch();
        return $apartment ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare('INSERT INTO apartments (building_id, number, floor, type, surface, base_rent, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $data['building_id'],
            $data['number'],
            $data['floor'],
            $data['type'],
            $data['surface'],
            $data['base_rent'],
            $data['status'],
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE apartments SET building_id = ?, number = ?, floor = ?, type = ?, surface = ?, base_rent = ?, status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([
            $data['building_id'],
            $data['number'],
            $data['floor'],
            $data['type'],
            $data['surface'],
            $data['base_rent'],
            $data['status'],
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM apartments WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function updateStatus(int $id, string $status): void
    {
        $stmt = Database::connection()->prepare('UPDATE apartments SET status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public static function activeLease(int $apartmentId): ?array
    {
        $stmt = Database::connection()->prepare('SELECT leases.*, tenants.first_name, tenants.last_name FROM leases JOIN tenants ON leases.tenant_id = tenants.id WHERE leases.apartment_id = ? AND leases.status = "active" LIMIT 1');
        $stmt->execute([$apartmentId]);
        $lease = $stmt->fetch();
        return $lease ?: null;
    }

    public static function history(int $apartmentId): array
    {
        $stmt = Database::connection()->prepare('SELECT leases.*, tenants.first_name, tenants.last_name FROM leases JOIN tenants ON leases.tenant_id = tenants.id WHERE leases.apartment_id = ? ORDER BY leases.start_date DESC');
        $stmt->execute([$apartmentId]);
        return $stmt->fetchAll();
    }
}
