<?php
declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\UseCases\Auth\LoginUser;
use App\UseCases\Auth\LogoutUser;
use App\UseCases\Auth\RegisterUser;
use App\UseCases\Auth\ForgotPassword;
use App\UseCases\Auth\ResetPassword;
use App\Helpers\Flash;
use Core\Auth\Auth;

/**
 * AuthController
 *
 * Maneja login, logout, registro y recuperación de contraseña.
 * No contiene lógica de negocio — delega todo a los Use Cases.
 */
final class AuthController extends BaseController
{
    public function __construct(
        private readonly LoginUser      $loginUser,
        private readonly LogoutUser     $logoutUser,
        private readonly RegisterUser   $registerUser,
        private readonly ForgotPassword $forgotPassword,
        private readonly ResetPassword  $resetPassword,
    ) {}

    /* ------------------------------------------------------------------
     | Login
     ------------------------------------------------------------------ */

    public function loginForm(): string
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }

        return $this->render('auth/login.twig');
    }

    public function login(): string
    {
        $this->validateCsrf();

        $result = $this->loginUser->execute(
            email:    $this->inputString('email'),
            password: $this->inputString('password'),
            ip:       $_SERVER['REMOTE_ADDR'] ?? '',
        );

        if (!$result->success) {
            Flash::set('error', $result->message);
            return $this->render('auth/login.twig');
        }

        $intended = $_SESSION['intended'] ?? '/dashboard';
        unset($_SESSION['intended']);

        $this->redirect($intended);
    }

    /* ------------------------------------------------------------------
     | Logout
     ------------------------------------------------------------------ */

    public function logout(): never
    {
        $this->logoutUser->execute();
        $this->redirect('/login');
    }

    /* ------------------------------------------------------------------
     | Registro
     ------------------------------------------------------------------ */

    public function registerForm(): string
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }

        return $this->render('auth/register.twig');
    }

    public function register(): string
    {
        $this->validateCsrf();

        $result = $this->registerUser->execute([
            'name'             => $this->inputString('name'),
            'email'            => $this->inputString('email'),
            'password'         => $this->inputString('password'),
            'password_confirm' => $this->inputString('password_confirm'),
        ]);

        if (!$result->success) {
            Flash::set('error', $result->message);
            return $this->render('auth/register.twig');
        }

        Flash::set('success', 'Cuenta creada. Inicia sesión.');
        $this->redirect('/login');
    }

    /* ------------------------------------------------------------------
     | Recuperar contraseña
     ------------------------------------------------------------------ */

    public function forgotForm(): string
    {
        return $this->render('auth/forgot.twig');
    }

    public function forgot(): string
    {
        $this->validateCsrf();

        $result = $this->forgotPassword->execute(
            $this->inputString('email')
        );

        // Siempre mostramos el mismo mensaje (no revelar si el email existe)
        Flash::set('success', 'Si el email existe recibirás un enlace para restablecer tu contraseña.');

        // TODO: enviar email con el token si $result['found'] === true
        // Mailer::send($result['email'], 'reset-password', ['token' => $result['token']]);

        return $this->render('auth/forgot.twig');
    }

    /* ------------------------------------------------------------------
     | Restablecer contraseña
     ------------------------------------------------------------------ */

    public function resetForm(string $token): string
    {
        return $this->render('auth/reset.twig', ['token' => $token]);
    }

    public function reset(string $token): string
    {
        $this->validateCsrf();

        $result = $this->resetPassword->execute(
            token:           $token,
            password:        $this->inputString('password'),
            passwordConfirm: $this->inputString('password_confirm'),
        );

        if (!$result->success) {
            Flash::set('error', $result->message);
            return $this->render('auth/reset.twig', ['token' => $token]);
        }

        Flash::set('success', $result->message);
        $this->redirect('/login');
    }
}