<?php

declare(strict_types=1);
return [

    /* ============================================================
     | APLICACIÓN
     ============================================================ */
    'app' => [
        'name'        => $_ENV['APP_NAME']     ?? 'Pagina Web Basica SuZuMa',
        'environment' => $_ENV['APP_ENV']      ?? 'prod',   // dev | prod | stop
        'debug'       => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'timezone'    => $_ENV['APP_TIMEZONE'] ?? 'America/Hermosillo',
        'url'         => $_ENV['APP_URL']      ?? 'http://localhost',
        'secret'      => $_ENV['APP_SECRET']   ?? '',       // requerido en prod
    ],

    /* Alias de retrocompatibilidad con tu código actual */
    'environment' => $_ENV['APP_ENV']      ?? 'prod',
    'timezone'    => $_ENV['APP_TIMEZONE'] ?? 'America/Hermosillo',
    'empresa'     => $_ENV['EMPRESA_NOMBRE'] ?? 'SPAA-UTES',

    /* ============================================================
     | BASE DE DATOS
     ============================================================ */
    'database' => [
        'driver'    => $_ENV['DB_DRIVER']    ?? 'mysql',
        'host'      => $_ENV['DB_HOST']      ?? '127.0.0.1',
        'port'      => (int) ($_ENV['DB_PORT'] ?? 3306),
        'database'  => $_ENV['DB_NAME']      ?? '',   // ← Illuminate espera 'database'
        'username'  => $_ENV['DB_USER']      ?? '',   // ← Illuminate espera 'username'
        'password'  => $_ENV['DB_PASS']      ?? '',   // ← Illuminate espera 'password'
        'charset'   => $_ENV['DB_CHARSET']   ?? 'utf8mb4',
        'collation' => $_ENV['DB_COLLATION'] ?? 'utf8mb4_unicode_ci',
        'prefix'    => $_ENV['DB_PREFIX']    ?? '',   // prefijo de tablas (opcional)
        'strict'    => true,                          // MySQL strict mode
        'engine'    => 'InnoDB',
    ],

    /* ============================================================
     | SESIONES
     ============================================================ */
    'session' => [
        'name'     => $_ENV['SESSION_NAME']     ?? 'SPAA_SESSION',
        'lifetime' => (int) ($_ENV['SESSION_LIFETIME'] ?? 120),  // minutos
        'secure'   => filter_var($_ENV['SESSION_SECURE'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'domain'   => $_ENV['SESSION_DOMAIN']   ?? '',
        'samesite' => 'Lax',
    ],

    /* ============================================================
     | SEGURIDAD / WAF
     ============================================================ */
    'security' => [
        'waf_enabled'              => filter_var($_ENV['WAF_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
        'waf_max_requests_per_min' => (int) ($_ENV['WAF_MAX_REQUESTS_PER_MINUTE'] ?? 60),
        'waf_bypass_token'         => $_ENV['WAF_BYPASS_TOKEN'] ?? '',
        'csrf_enabled'             => true,
    ],

    /* ============================================================
     | CORREO
     ============================================================ */
    'mail' => [
        'driver'       => $_ENV['MAIL_DRIVER']       ?? 'log',   // 'log' es seguro por defecto
        'host'         => $_ENV['MAIL_HOST']          ?? '',
        'port'         => (int) ($_ENV['MAIL_PORT']   ?? 587),
        'encryption'   => $_ENV['MAIL_ENCRYPTION']    ?? 'tls',
        'username'     => $_ENV['MAIL_USERNAME']      ?? '',
        'password'     => $_ENV['MAIL_PASSWORD']      ?? '',
        'from_address' => $_ENV['MAIL_FROM_ADDRESS']  ?? '',
        'from_name'    => $_ENV['MAIL_FROM_NAME']     ?? 'SPAA-UTES',
    ],

    /* ============================================================
     | LOGS (Monolog)
     ============================================================ */
    'logging' => [
        'channel' => $_ENV['LOG_CHANNEL'] ?? 'daily',   // single | daily | stderr
        'level'   => $_ENV['LOG_LEVEL']   ?? 'debug',
        'path' => __DIR__ . '/storage/logs',
    ],

    /* ============================================================
     | CACHÉ
     ============================================================ */
    'cache' => [
        'driver' => $_ENV['CACHE_DRIVER'] ?? 'file',
        'ttl'    => (int) ($_ENV['CACHE_TTL'] ?? 3600),
        'path' => __DIR__ . '/storage/cache',
    ],

    /* ============================================================
     | REDIS
     ============================================================ */
    'redis' => [
        'host'     => $_ENV['REDIS_HOST']     ?? '127.0.0.1',
        'port'     => (int) ($_ENV['REDIS_PORT'] ?? 6379),
        'password' => $_ENV['REDIS_PASSWORD'] ?? null,
        'database' => (int) ($_ENV['REDIS_DB'] ?? 0),
    ],

    /* ============================================================
     | ALMACENAMIENTO DE ARCHIVOS
     ============================================================ */
    'storage' => [
        'driver'        => $_ENV['STORAGE_DRIVER'] ?? 'local',
        'path' => __DIR__ . ($_ENV['STORAGE_PATH'] ?? '/storage/uploads'),
        'max_size_kb'   => (int) ($_ENV['STORAGE_MAX_SIZE'] ?? 10240),
        'allowed_types' => explode(',', $_ENV['STORAGE_ALLOWED_TYPES'] ?? 'pdf,doc,docx,jpg,png'),
    ],

    /* ============================================================
     | EMPRESA / SINDICATO
     ============================================================ */
    'empresa' => [
        'nombre'    => $_ENV['EMPRESA_NOMBRE']    ?? 'SPAA-UTES',
        'siglas'    => $_ENV['EMPRESA_SIGLAS']    ?? 'SPAAUTES',
        'rfc'       => $_ENV['EMPRESA_RFC']       ?? '',
        'telefono'  => $_ENV['EMPRESA_TELEFONO']  ?? '',
        'email'     => $_ENV['EMPRESA_EMAIL']     ?? '',
        'direccion' => $_ENV['EMPRESA_DIRECCION'] ?? '',
    ],

];