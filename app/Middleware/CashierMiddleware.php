<?php

declare(strict_types=1);

namespace App\Middleware;

class CashierMiddleware extends RoleMiddleware
{
    public function __construct()
    {
        parent::__construct('cashier');
    }
}
