<?php

declare(strict_types=1);

namespace App\UseCases\Auth;

use App\Repositories\Auth\UserRepositoryInterface;

/**
 * ForgotPassword
 *
 * Genera un token de restablecimiento y lo almacena en el usuario.
 * La responsabilidad de ENVIAR el email corresponde a un Mailer separado
 * (no mezclamos lógica de dominio con infraestructura de email).
 */
final class ForgotPassword
{
    /** Minutos de validez del token */
    private const TOKEN_TTL_MINUTES = 60;

    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    /**
     * @return array{found: bool, token: string, email: string}
     */
    public function execute(string $email): array
    {
        $user = $this->users->findByEmail($email);

        // Siempre retornamos true para no revelar si el email existe
        if ($user === null || !$user->active) {
            return ['found' => false, 'token' => '', 'email' => $email];
        }

        $token   = bin2hex(random_bytes(32));
        $expires = (new \DateTime())->modify('+' . self::TOKEN_TTL_MINUTES . ' minutes');

        $this->users->setResetToken($user, $token, $expires);

        return ['found' => true, 'token' => $token, 'email' => $email];
    }
}