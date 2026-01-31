<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Lease
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT leases.*, apartments.number AS apartment_number, buildings.name AS building_name, tenants.first_name, tenants.last_name FROM leases JOIN apartments ON leases.apartment_id = apartments.id JOIN buildings ON apartments.building_id = buildings.id JOIN tenants ON leases.tenant_id = tenants.id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE tenants.last_name LIKE ? OR apartments.number LIKE ?';
            $params = ["%{$search}%", "%{$search}%"];
        }
        $sql .= ' ORDER BY leases.start_date DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM leases WHERE id = ?');
        $stmt->execute([$id]);
        $lease = $stmt->fetch();
        return $lease ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare('INSERT INTO leases (apartment_id, tenant_id, start_date, end_date, rent, deposit, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $data['apartment_id'],
            $data['tenant_id'],
            $data['start_date'],
            $data['end_date'],
            $data['rent'],
            $data['deposit'],
            $data['status'],
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE leases SET apartment_id = ?, tenant_id = ?, start_date = ?, end_date = ?, rent = ?, deposit = ?, status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([
            $data['apartment_id'],
            $data['tenant_id'],
            $data['start_date'],
            $data['end_date'],
            $data['rent'],
            $data['deposit'],
            $data['status'],
            $id,
        ]);
    }

    public static function closeOtherActive(int $apartmentId): void
    {
        $stmt = Database::connection()->prepare('UPDATE leases SET status = "terminated", end_date = IFNULL(end_date, CURDATE()) WHERE apartment_id = ? AND status = "active"');
        $stmt->execute([$apartmentId]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM leases WHERE id = ?');
        $stmt->execute([$id]);
    }
}
