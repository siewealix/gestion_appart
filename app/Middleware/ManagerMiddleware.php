<?php

declare(strict_types=1);

namespace App\Middleware;

class ManagerMiddleware extends RoleMiddleware
{
    public function __construct()
    {
        parent::__construct('manager');
    }
}
