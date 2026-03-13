<?php

declare(strict_types=1);

namespace App\UseCases\Auth;

final class ResetResult
{
    private function __construct(
        public readonly bool   $success,
        public readonly string $message,
    ) {}

    public static function ok(): self
    {
        return new self(true, 'Contraseña restablecida correctamente.');
    }

    public static function fail(string $message): self
    {
        return new self(false, $message);
    }
}
