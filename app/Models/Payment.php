<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Payment
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT payments.*, tenants.first_name, tenants.last_name, apartments.number AS apartment_number FROM payments JOIN leases ON payments.lease_id = leases.id JOIN tenants ON leases.tenant_id = tenants.id JOIN apartments ON leases.apartment_id = apartments.id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE tenants.last_name LIKE ? OR payments.period LIKE ?';
            $params = ["%{$search}%", "%{$search}%"];
        }
        $sql .= ' ORDER BY payments.payment_date DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM payments WHERE id = ?');
        $stmt->execute([$id]);
        $payment = $stmt->fetch();
        return $payment ?: null;
    }

    public static function findWithDetails(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT payments.*, tenants.first_name, tenants.last_name, tenants.email, tenants.phone, apartments.number AS apartment_number, buildings.name AS building_name FROM payments JOIN leases ON payments.lease_id = leases.id JOIN tenants ON leases.tenant_id = tenants.id JOIN apartments ON leases.apartment_id = apartments.id JOIN buildings ON apartments.building_id = buildings.id WHERE payments.id = ?');
        $stmt->execute([$id]);
        $payment = $stmt->fetch();
        return $payment ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare('INSERT INTO payments (lease_id, period, rent_amount, charge_amount, total_amount, payment_date, payment_method, reference, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $data['lease_id'],
            $data['period'],
            $data['rent_amount'],
            $data['charge_amount'],
            $data['total_amount'],
            $data['payment_date'],
            $data['payment_method'],
            $data['reference'],
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE payments SET lease_id = ?, period = ?, rent_amount = ?, charge_amount = ?, total_amount = ?, payment_date = ?, payment_method = ?, reference = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([
            $data['lease_id'],
            $data['period'],
            $data['rent_amount'],
            $data['charge_amount'],
            $data['total_amount'],
            $data['payment_date'],
            $data['payment_method'],
            $data['reference'],
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM payments WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function forLeasePeriod(int $leaseId, string $period): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM payments WHERE lease_id = ? AND period = ?');
        $stmt->execute([$leaseId, $period]);
        $payment = $stmt->fetch();
        return $payment ?: null;
    }
}
