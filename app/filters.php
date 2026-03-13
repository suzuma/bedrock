<?php

declare(strict_types=1);


/* ================================================================
 | BEFORE: auth — verifica que el usuario tenga sesión activa
 ================================================================ */
$router->filter('auth', function (): ?string {

    if (!empty($_SESSION['user_id'])) {
        return null; // OK — continúa al controlador
    }

    // Guarda la URL que intentaba visitar para redirigir después del login
    $_SESSION['intended'] = $_SERVER['REQUEST_URI'] ?? '/dashboard';

    Flash::set('warning', 'Debes iniciar sesión para continuar.');

    header('Location: /login');
    exit;
});

/* ================================================================
 | BEFORE: admin — verifica que el usuario tenga rol de administrador
 | (se encadena después de 'auth', separado por pipe: 'auth|admin')
 ================================================================ */
$router->filter('admin', function (): ?string {

    if (($_SESSION['user_role'] ?? '') === 'admin') {
        return null; // OK — continúa al controlador
    }

    Flash::set('error', 'No tienes permiso para acceder a esta sección.');

    header('Location: /dashboard');
    exit;
});

/* ================================================================
 | BEFORE: guest — solo para usuarios NO autenticados (ej. /login)
 | Redirige al dashboard si ya tiene sesión
 ================================================================ */
$router->filter('guest', function (): ?string {

    if (empty($_SESSION['user_id'])) {
        return null; // OK — no tiene sesión, puede ver la página
    }

    header('Location: /dashboard');
    exit;
});
