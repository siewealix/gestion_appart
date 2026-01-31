<?php

declare(strict_types=1);

namespace App\Core;

class Response
{
    public static function view(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        View::render($view, $data);
    }
}
