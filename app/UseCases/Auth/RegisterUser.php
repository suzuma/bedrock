<?php

declare(strict_types=1);

namespace App\UseCases\Auth;

use App\Models\User;
use App\Repositories\Auth\UserRepositoryInterface;
use Core\Auth\Auth;

/**
 * RegisterUser — registra un nuevo usuario en el sistema.
 */
final class RegisterUser
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    /**
     * @param array{name: string, email: string, password: string, password_confirm: string} $data
     */
    public function execute(array $data): RegisterResult
    {
        // Validaciones básicas
        if (empty(trim($data['name'] ?? ''))) {
            return RegisterResult::fail('El nombre es obligatorio.');
        }

        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            return RegisterResult::fail('El email no es válido.');
        }

        if (strlen($data['password'] ?? '') < 8) {
            return RegisterResult::fail('La contraseña debe tener al menos 8 caracteres.');
        }

        if (($data['password'] ?? '') !== ($data['password_confirm'] ?? '')) {
            return RegisterResult::fail('Las contraseñas no coinciden.');
        }

        // Email duplicado
        if ($this->users->findByEmail($data['email']) !== null) {
            return RegisterResult::fail('Este email ya está registrado.');
        }

        $user = $this->users->create($data);

        return RegisterResult::ok($user);
    }
}