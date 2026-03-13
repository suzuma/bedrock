<?php

declare(strict_types=1);

namespace App\Repositories\Auth;

use App\Models\User;

/**
 * UserRepositoryInterface
 *
 * Define el contrato de acceso a datos para User.
 * Los Use Cases dependen de esta interfaz, no de la implementación.
 */
interface UserRepositoryInterface
{
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function findByResetToken(string $token): ?User;
    public function create(array $data): User;
    public function update(User $user, array $data): bool;
    public function incrementFailedAttempts(User $user): void;
    public function resetFailedAttempts(User $user): void;
    public function lockUntil(User $user, \DateTimeInterface $until): void;
    public function setResetToken(User $user, string $token, \DateTimeInterface $expires): void;
    public function clearResetToken(User $user): void;
    public function updateLastLogin(User $user, string $ip): void;
}
