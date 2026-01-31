<?php

declare(strict_types=1);

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function required(string $field, ?string $value, string $label): void
    {
        if (trim((string) $value) === '') {
            $this->errors[$field] = $label . ' est requis.';
        }
    }

    public function numeric(string $field, ?string $value, string $label): void
    {
        if ($value !== null && $value !== '' && !is_numeric($value)) {
            $this->errors[$field] = $label . ' doit être numérique.';
        }
    }

    public function date(string $field, ?string $value, string $label): void
    {
        if ($value && !strtotime($value)) {
            $this->errors[$field] = $label . ' est invalide.';
        }
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }
}
