<?php
declare(strict_types=1);

namespace App\Controllers;


use App\Helpers\Flash;
use Core\ServicesContainer;

class BaseController
{

    /* ------------------------------------------------------------------
 | VISTAS
 ------------------------------------------------------------------ */

    /**
     * Renderiza una plantilla Twig y retorna el HTML como string.
     *
     * @param string $template  Ruta relativa desde /app/Views  (ej: 'dashboard/index.twig')
     * @param array  $data      Variables disponibles en la plantilla
     */
    protected function render(string $template, array $data = []): string
    {
        return ServicesContainer::twig()->render($template, $data);
    }

    /**
     * Renderiza e imprime directamente (para casos donde echo no está en el dispatch).
     */
    protected function view(string $template, array $data = []): void
    {
        echo $this->render($template, $data);
    }

    /* ------------------------------------------------------------------
     | RESPUESTAS JSON
     ------------------------------------------------------------------ */

    /**
     * Retorna una respuesta JSON con el código HTTP indicado.
     * Siempre termina la ejecución.
     */
    protected function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Respuesta JSON de éxito estandarizada.
     */
    protected function jsonOk(mixed $data = null, string $message = 'OK', int $status = 200): never
    {
        $this->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    /**
     * Respuesta JSON de error estandarizada.
     */
    protected function jsonError(string $message, int $status = 400, mixed $errors = null): never
    {
        $this->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    /* ------------------------------------------------------------------
     | REDIRECCIONES
     ------------------------------------------------------------------ */

    /**
     * Redirige a una URL y termina la ejecución.
     */
    protected function redirect(string $url, int $status = 302): never
    {
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    /**
     * Redirige con un mensaje flash.
     */
    protected function redirectWith(string $url, string $type, string $message): never
    {
        Flash::set($type, $message);
        $this->redirect($url);
    }

    /**
     * Regresa a la página anterior (Referer) o a un fallback.
     */
    protected function back(string $fallback = '/'): never
    {
        $this->redirect($_SERVER['HTTP_REFERER'] ?? $fallback);
    }

    /* ------------------------------------------------------------------
     | SESIÓN / USUARIO AUTENTICADO
     ------------------------------------------------------------------ */

    /**
     * Retorna el ID del usuario en sesión o null si no hay sesión.
     */
    protected function authId(): ?int
    {
        return isset($_SESSION['user_id'])
            ? (int) $_SESSION['user_id']
            : null;
    }

    /**
     * Retorna el rol del usuario en sesión.
     */
    protected function authRole(): string
    {
        return $_SESSION['user_role'] ?? 'guest';
    }

    /**
     * Verifica si el usuario tiene un rol específico.
     */
    protected function hasRole(string $role): bool
    {
        return $this->authRole() === $role;
    }

    /**
     * Retorna todos los datos del usuario en sesión como array.
     */
    protected function authUser(): array
    {
        return $_SESSION['user'] ?? [];
    }

    /* ------------------------------------------------------------------
     | REQUEST HELPERS
     ------------------------------------------------------------------ */

    /**
     * Obtiene un valor del POST con valor por defecto.
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $default;
    }

    /**
     * Obtiene y sanitiza un string del POST.
     */
    protected function inputString(string $key, string $default = ''): string
    {
        return trim((string) ($_POST[$key] ?? $default));
    }

    /**
     * Obtiene un entero del POST.
     */
    protected function inputInt(string $key, int $default = 0): int
    {
        return (int) ($_POST[$key] ?? $default);
    }

    /**
     * Verifica si la petición es AJAX.
     */
    protected function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    /**
     * Verifica si la petición es POST.
     */
    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    }

    /**
     * Valida el token CSRF. Lanza excepción si es inválido.
     *
     * @throws \RuntimeException
     */
    protected function validateCsrf(): void
    {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (!\Core\Security\CsrfToken::validate($token)) {
            http_response_code(419);
            throw new \RuntimeException('Token CSRF inválido o expirado.');
        }
    }

}