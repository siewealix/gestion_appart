<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Setting
{
    public static function get(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM settings LIMIT 1');
        $data = $stmt->fetch();
        return $data ?: [
            'name' => 'Agence Demo',
            'address' => 'Adresse',
            'phone' => '0000000000',
            'email' => 'demo@example.com',
            'logo' => null,
        ];
    }

    public static function update(array $data): void
    {
        $stmt = Database::connection()->prepare('UPDATE settings SET name = ?, address = ?, phone = ?, email = ?, logo = ?, updated_at = NOW() WHERE id = 1');
        $stmt->execute([
            $data['name'],
            $data['address'],
            $data['phone'],
            $data['email'],
            $data['logo'],
        ]);
    }
}
