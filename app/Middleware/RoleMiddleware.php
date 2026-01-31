<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

class RoleMiddleware
{
    private string $role;

    public function __construct(string $role = 'admin')
    {
        $this->role = $role;
    }

    public function handle(): void
    {
        if (!Auth::check() || (Auth::user()['role'] ?? '') !== $this->role) {
            http_response_code(403);
            echo 'Accès refusé.';
            exit;
        }
    }
}
