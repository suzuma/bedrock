<?php

declare(strict_types=1);

namespace App\UseCases\Auth;

use App\Repositories\Auth\UserRepositoryInterface;
use App\Models\User;
use Core\Auth\Auth;

/**
 * LoginUser
 *
 * Caso de uso: autenticar un usuario con email y password.
 *
 * Valida:
 *  - Que el usuario exista
 *  - Que la cuenta esté activa
 *  - Que no esté bloqueada por intentos fallidos
 *  - Que el password sea correcto
 *
 * Retorna un DTO con el resultado de la operación.
 */
final class LoginUser
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    /**
     * @param  string $email
     * @param  string $password
     * @param  string $ip        IP del cliente (para auditoría)
     * @return LoginResult
     */
    public function execute(string $email, string $password, string $ip = ''): LoginResult
    {
        $user = $this->users->findByEmail($email);

        // Usuario no existe
        if ($user === null) {
            return LoginResult::fail('Credenciales incorrectas.');
        }

        // Cuenta inactiva
        if (!$user->active) {
            return LoginResult::fail('Tu cuenta está desactivada. Contacta al administrador.');
        }

        // Cuenta bloqueada por intentos fallidos
        if ($user->isLocked()) {
            $minutes = (int) now()->diffInMinutes($user->locked_until) + 1;
            return LoginResult::fail("Cuenta bloqueada. Intenta nuevamente en {$minutes} minuto(s).");
        }

        // Password incorrecto
        if (!$user->verifyPassword($password)) {
            $this->users->incrementFailedAttempts($user);
            return LoginResult::fail('Credenciales incorrectas.');
        }

        // Login exitoso
        $this->users->resetFailedAttempts($user);
        $this->users->updateLastLogin($user, $ip);
        Auth::login($user);

        return LoginResult::ok($user);
    }
}