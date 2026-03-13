<?php


declare(strict_types=1);

namespace App\Repositories\Auth;

use App\Models\User;

/**
 * EloquentUserRepository
 *
 * Implementación de UserRepositoryInterface usando Eloquent ORM.
 */
final class EloquentUserRepository implements UserRepositoryInterface
{
    /** Máximo de intentos fallidos antes de bloquear */
    private const MAX_ATTEMPTS = 5;

    /** Minutos de bloqueo tras superar el máximo */
    private const LOCK_MINUTES = 15;

    public function findById(int $id): ?User
    {
        return User::with('role.permissions')->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return User::with('role.permissions')
            ->where('email', strtolower(trim($email)))
            ->first();
    }

    public function findByResetToken(string $token): ?User
    {
        return User::where('reset_token', $token)
            ->where('reset_token_expires', '>', now())
            ->first();
    }

    public function create(array $data): User
    {
        return User::create([
            'role_id'  => $data['role_id'] ?? 2, // user por defecto
            'name'     => trim($data['name']),
            'email'    => strtolower(trim($data['email'])),
            'password' => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
            'active'   => true,
        ]);
    }

    public function update(User $user, array $data): bool
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        }

        return $user->update($data);
    }

    public function incrementFailedAttempts(User $user): void
    {
        $user->increment('failed_attempts');

        // Bloquear si superó el máximo
        if ($user->fresh()->failed_attempts >= self::MAX_ATTEMPTS) {
            $this->lockUntil(
                $user,
                (new \DateTime())->modify('+' . self::LOCK_MINUTES . ' minutes')
            );
        }
    }

    public function resetFailedAttempts(User $user): void
    {
        $user->update([
            'failed_attempts' => 0,
            'locked_until'    => null,
        ]);
    }

    public function lockUntil(User $user, \DateTimeInterface $until): void
    {
        $user->update(['locked_until' => $until]);
    }

    public function setResetToken(User $user, string $token, \DateTimeInterface $expires): void
    {
        $user->update([
            'reset_token'         => $token,
            'reset_token_expires' => $expires,
        ]);
    }

    public function clearResetToken(User $user): void
    {
        $user->update([
            'reset_token'         => null,
            'reset_token_expires' => null,
        ]);
    }

    public function updateLastLogin(User $user, string $ip): void
    {
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);
    }
}