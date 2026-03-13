<?php

declare(strict_types=1);

namespace App\UseCases\Auth;

use App\Repositories\Auth\UserRepositoryInterface;

/**
 * ResetPassword — restablece la contraseña con un token válido.
 */
final class ResetPassword
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function execute(string $token, string $password, string $passwordConfirm): ResetResult
    {
        if (strlen($password) < 8) {
            return ResetResult::fail('La contraseña debe tener al menos 8 caracteres.');
        }

        if ($password !== $passwordConfirm) {
            return ResetResult::fail('Las contraseñas no coinciden.');
        }

        $user = $this->users->findByResetToken($token);

        if ($user === null) {
            return ResetResult::fail('El enlace de recuperación es inválido o ha expirado.');
        }

        $this->users->update($user, ['password' => $password]);
        $this->users->clearResetToken($user);
        $this->users->resetFailedAttempts($user);

        return ResetResult::ok();
    }
}