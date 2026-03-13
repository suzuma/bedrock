<?php


declare(strict_types=1);

namespace App\UseCases\Auth;

use Core\Auth\Auth;

/**
 * LogoutUser — cierra la sesión del usuario actual.
 */
final class LogoutUser
{
    public function execute(): void
    {
        Auth::logout();
    }
}
