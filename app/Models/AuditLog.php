<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class AuditLog
{
    public static function create(int $userId, string $action, string $entity, int $entityId, array $data = []): void
    {
        $stmt = Database::connection()->prepare('INSERT INTO audit_logs (user_id, action, entity, entity_id, data_json, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $userId,
            $action,
            $entity,
            $entityId,
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
    }

    public static function all(): array
    {
        $stmt = Database::connection()->query('SELECT audit_logs.*, users.name AS user_name FROM audit_logs JOIN users ON audit_logs.user_id = users.id ORDER BY audit_logs.created_at DESC');
        return $stmt->fetchAll();
    }
}
