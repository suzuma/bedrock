# Bedrock

> PHP 8.1 micro-framework · Clean Architecture · MVC · Eloquent · Twig · Phroute · Monolog

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php)
![Composer](https://img.shields.io/badge/Composer-2.x-885630?style=flat-square&logo=composer)
![Twig](https://img.shields.io/badge/Twig-3.x-bacf29?style=flat-square)
![Eloquent](https://img.shields.io/badge/Eloquent-12.x-FF2D20?style=flat-square&logo=laravel)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## ¿Qué es Bedrock?

**Bedrock** es un micro-framework PHP construido desde cero para servir como base sólida en el desarrollo de cualquier portal, sistema o aplicación web. Está diseñado para proyectos que necesitan estructura y buenas prácticas sin la complejidad de un framework grande como Laravel o Symfony.

Construido sobre **Clean Architecture + MVC**, separa claramente las responsabilidades en capas: controladores, casos de uso, repositorios y modelos — lo que facilita escalar, mantener y reutilizar el código entre proyectos.

---

## Tabla de Contenidos

- [Características](#características)
- [Arquitectura](#arquitectura)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Capas de la Aplicación](#capas-de-la-aplicación)
- [Autenticación](#autenticación)
- [Auth Facade](#auth-facade)
- [Rutas](#rutas)
- [Seguridad](#seguridad)
- [Logs](#logs)
- [Base de Datos](#base-de-datos)
- [Desarrollo](#desarrollo)

---

## Características

- **Autenticación completa** — login, registro, recuperación de contraseña y bloqueo por intentos fallidos
- **Roles y permisos** — sistema `users + roles + permissions` con facade `Auth::can()`
- **Bootstrap por capas** — cada responsabilidad en su propia clase
- **DI Container** — `ServicesContainer` con lazy loading y dot-notation
- **Eloquent ORM** — modelos, Query Builder y transacciones fuera de Laravel
- **Motor de vistas** — Twig 3 con filtros y funciones personalizables
- **Router** — Phroute con soporte de grupos, filtros before/after y parámetros
- **Sesiones seguras** — cookies `httponly`, `SameSite`, regeneración de ID
- **Protección CSRF** — token en sesión con validación timing-safe
- **WAF integrado** — firewall de aplicación web con rate limiting
- **Logs estructurados** — Monolog con canales nombrados y rotación diaria
- **Manejo de errores** — captura de excepciones, errores fatales y shutdown
- **Assets estáticos** — servicio directo de CSS, JS, imágenes y fuentes con MIME types correctos

---

## Arquitectura

```
HTTP Request
     │
     ▼
 index.php              ← Entry point (bootstrap + dispatch)
     │
     ▼
 Application            ← Orquesta el arranque en orden estricto
     │
     ├── ExceptionHandler    ← Errores globales antes del bootstrap
     ├── ServicesContainer   ← DI Container + configuración
     ├── DbContext           ← Eloquent ORM + Query Builder
     ├── Session / CSRF      ← Seguridad de sesión
     ├── WAF                 ← Firewall de aplicación
     └── Router (Phroute)    ← Despacho HTTP
              │
              ▼
         Controller          ← Recibe petición, delega, retorna vista
              │
              ▼
          Use Case           ← Lógica de negocio (una acción = un Use Case)
              │
              ▼
         Repository          ← Acceso a datos (interfaz + implementación)
              │
              ▼
           Model             ← Eloquent ORM
```

**Principios aplicados:**
- **Single Responsibility** — cada clase tiene una sola razón para cambiar
- **Dependency Inversion** — los controladores dependen de interfaces
- **Fail-fast** — errores detectados lo antes posible en el bootstrap
- **Inmutabilidad** — propiedades `readonly` donde aplica
- **Dot-notation** — acceso limpio a configuración anidada

---

## Requisitos

| Requisito | Versión mínima |
|-----------|---------------|
| PHP | 8.1+ |
| MySQL | 5.7+ / 8.0+ |
| Composer | 2.x |
| Extensiones PHP | PDO, PDO_MySQL, mbstring, openssl |

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/suzuma/bedrock.git mi-proyecto
cd mi-proyecto
```

### 2. Instalar dependencias

```bash
composer install
```

> El patch de compatibilidad con PHP 8.1 para `phroute/phroute` se aplica automáticamente.

### 3. Configurar variables de entorno

```bash
cp .env.example .env
```

Edita `.env` con los valores de tu proyecto:

```env
APP_NAME="Mi Proyecto"
APP_ENV=dev
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_NAME=mi_base_de_datos
DB_USER=root
DB_PASS=
```

### 4. Crear la base de datos

```sql
CREATE DATABASE mi_base_de_datos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Crear carpetas de almacenamiento

```bash
mkdir -p storage/logs storage/cache storage/uploads
chmod -R 775 storage/
```

### 6. Levantar el servidor de desarrollo

```bash
php -S localhost:8000
```

Abre [http://localhost:8000](http://localhost:8000) en tu navegador.

---

## Configuración

Toda la configuración vive en `config_.php` y lee sus valores desde `.env`.

### Variables de entorno

| Variable | Descripción | Por defecto |
|----------|-------------|-------------|
| `APP_NAME` | Nombre de la aplicación | `Bedrock App` |
| `APP_ENV` | Entorno: `dev`, `prod`, `stop` | `prod` |
| `APP_DEBUG` | Mostrar errores detallados | `false` |
| `APP_URL` | URL base | `http://localhost` |
| `APP_SECRET` | Clave secreta (mín. 32 chars) | — |
| `DB_DRIVER` | Driver: `mysql`, `pgsql`, `sqlite` | `mysql` |
| `DB_HOST` | Host de la base de datos | `127.0.0.1` |
| `DB_NAME` | Nombre de la base de datos | — |
| `DB_USER` | Usuario | — |
| `DB_PASS` | Contraseña | — |
| `LOG_CHANNEL` | `single`, `daily`, `stderr` | `daily` |
| `LOG_LEVEL` | `debug`, `info`, `warning`, `error` | `debug` |
| `SESSION_LIFETIME` | Duración en minutos | `120` |
| `WAF_ENABLED` | Activar WAF | `true` |
| `MAIL_DRIVER` | `smtp`, `log` | `log` |

Genera `APP_SECRET` con:
```bash
php -r "echo bin2hex(random_bytes(32));"
```

### Acceso a la configuración

```php
// Array completo
ServicesContainer::getConfig();

// Clave simple
ServicesContainer::getConfig('app');

// Dot-notation
ServicesContainer::getConfig('app.environment');  // 'dev'
ServicesContainer::getConfig('database.host');    // '127.0.0.1'

// Con valor por defecto
ServicesContainer::getConfig('app.url', 'http://localhost');
```

---

## Estructura del Proyecto

```
bedrock/
│
├── index.php                   # Entry point
├── config_.php                 # Configuración central
├── .env                        # Variables de entorno (no versionar)
├── .env.example                # Plantilla de variables
├── composer.json               # Dependencias
│
├── app/                        # Capa de aplicación
│   ├── Controllers/
│   │   ├── BaseController.php          # Clase base (render, json, redirect)
│   │   └── Auth/
│   │       └── AuthController.php      # Login, logout, registro, recuperación
│   ├── Models/
│   │   ├── BaseModel.php               # Modelo base con scopes reutilizables
│   │   ├── User.php                    # Usuario autenticable
│   │   ├── Role.php                    # Rol (admin, user)
│   │   └── Permission.php             # Permiso granular
│   ├── UseCases/
│   │   └── Auth/
│   │       ├── LoginUser.php           # Autenticar usuario + bloqueo
│   │       ├── LoginResult.php         # DTO resultado de login
│   │       ├── LogoutUser.php          # Cerrar sesión
│   │       ├── RegisterUser.php        # Registrar nuevo usuario
│   │       ├── RegisterResult.php      # DTO resultado de registro
│   │       ├── ForgotPassword.php      # Generar token de recuperación
│   │       ├── ResetPassword.php       # Restablecer contraseña
│   │       └── ResetResult.php         # DTO resultado de reset
│   ├── Repositories/
│   │   └── Auth/
│   │       ├── UserRepositoryInterface.php     # Contrato de acceso a datos
│   │       └── EloquentUserRepository.php      # Implementación Eloquent
│   ├── Helpers/                        # Utilidades de la aplicación
│   ├── Views/                          # Plantillas Twig
│   ├── routes/
│   │   └── web.php                     # Definición de rutas HTTP
│   └── filters.php                     # Filtros before/after (auth, admin, guest)
│
├── core/                       # Framework interno — no modificar por proyecto
│   ├── Auth/
│   │   └── Auth.php                    # Fachada estática de autenticación
│   ├── Bootstrap/
│   │   ├── Application.php             # Orquestador del bootstrap
│   │   └── ExceptionHandler.php
│   ├── Database/
│   │   ├── DbContext.php               # Eloquent + Query Builder
│   │   └── migrations/
│   │       └── create_auth_tables.sql  # Tablas users, roles, permissions
│   ├── Http/
│   │   └── StaticFileHandler.php
│   ├── Security/
│   │   ├── Session.php
│   │   ├── CsrfToken.php
│   │   └── Waf/
│   ├── View/
│   │   └── TwigFactory.php
│   ├── Log.php                         # Fachada Monolog con canales
│   ├── ServicesContainer.php           # DI Container
│   └── PhrouteResolver.php             # Resolver de controladores
│
├── patches/
│   └── phroute-php81-nullable.patch    # Fix compatibilidad PHP 8.1
│
└── storage/                    # Generado en runtime — no versionar
    ├── logs/
    ├── cache/
    └── uploads/
```

---

## Capas de la Aplicación

### Controladores

Reciben la petición HTTP, delegan a Use Cases y retornan la respuesta.

```php
final class ProductosController extends BaseController
{
    public function __construct(
        private readonly GetProductos $getProductos,
    ) {}

    public function index(): string
    {
        return $this->render('productos/index.twig', [
            'productos' => $this->getProductos->execute(),
        ]);
    }
}
```

### Use Cases

Un Use Case = una acción del sistema. Contienen la lógica de negocio.

```php
final class GetProductos
{
    public function __construct(
        private readonly ProductosRepositoryInterface $repository
    ) {}

    public function execute(): array
    {
        return $this->repository->findAllActive();
    }
}
```

### Modelos Eloquent

```php
// Eloquent ORM
Producto::activos()->get();
Producto::search('laptop', ['nombre', 'descripcion'])->paginate(20);

// Query Builder
DbContext::table('productos')->where('activo', 1)->orderBy('nombre')->get();

// Transacciones
DbContext::transaction(function () use ($data) {
    $producto = Producto::create($data);
    Inventario::create(['producto_id' => $producto->id]);
});
```

### BaseController — helpers disponibles

```php
// Vistas
$this->render('carpeta/plantilla.twig', $data);

// JSON
$this->jsonOk($data, 'Operación exitosa');
$this->jsonError('Datos inválidos', 422, $errores);

// Redirecciones
$this->redirect('/ruta');
$this->redirectWith('/ruta', 'success', 'Guardado correctamente');
$this->back();

// Sesión
$this->authId();
$this->authRole();
$this->authUser();

// Request
$this->input('campo', 'default');
$this->inputString('nombre');
$this->inputInt('cantidad');
$this->validateCsrf();
$this->isAjax();
```

---

## Autenticación

Bedrock incluye un módulo de autenticación completo listo para usar en cualquier proyecto.

### Funcionalidades

| Función | Descripción |
|---------|-------------|
| Login | Email + password con validación segura |
| Registro | Nuevo usuario con confirmación de contraseña |
| Recuperación | Token de reset enviado por email (60 min de validez) |
| Bloqueo | Cuenta bloqueada 15 min tras 5 intentos fallidos |
| Roles | `admin` y `user` con permisos granulares |
| Auditoría | Registro de último login e IP |

### Estructura de base de datos

```
szm_roles              → roles del sistema
szm_permissions        → permisos granulares
szm_role_permissions   → pivot roles ↔ permisos
szm_users              → usuarios autenticables
```

> El prefijo `szm_` se configura en `.env` con `DB_PREFIX=szm_` y Eloquent lo aplica automáticamente.

### Ejecutar migración

```bash
mysql -u root -p mi_base < core/Database/migrations/create_auth_tables.sql
```

### Usuario administrador por defecto

| Campo | Valor |
|-------|-------|
| Email | `admin@example.com` |
| Password | `Admin1234!` |

> Cambia estas credenciales inmediatamente en producción.

### Registrar el controlador en el contenedor

```php
// En bootstrap o providers
ServicesContainer::bind(AuthController::class, fn() =>
    new AuthController(
        new LoginUser(new EloquentUserRepository()),
        new LogoutUser(),
        new RegisterUser(new EloquentUserRepository()),
        new ForgotPassword(new EloquentUserRepository()),
        new ResetPassword(new EloquentUserRepository()),
    )
);
```

### Rutas de autenticación

```php
// app/routes/web.php
$router->get('/login',              [AuthController::class, 'loginForm']);
$router->post('/login',             [AuthController::class, 'login']);
$router->get('/logout',             [AuthController::class, 'logout']);
$router->get('/registro',           [AuthController::class, 'registerForm']);
$router->post('/registro',          [AuthController::class, 'register']);
$router->get('/recuperar',          [AuthController::class, 'forgotForm']);
$router->post('/recuperar',         [AuthController::class, 'forgot']);
$router->get('/restablecer/{token}', [AuthController::class, 'resetForm']);
$router->post('/restablecer/{token}',[AuthController::class, 'reset']);
```

---

## Auth Facade

`Core\Auth\Auth` es la fachada estática para acceder al usuario autenticado desde cualquier parte de la aplicación — controladores, Use Cases, vistas o filtros.

```php
use Core\Auth\Auth;
```

### Estado de sesión

```php
Auth::check()    // → bool — ¿hay sesión activa?
Auth::guest()    // → bool — ¿usuario no autenticado?
```

### Datos del usuario

```php
Auth::user()     // → User|null — modelo completo con rol y permisos
Auth::id()       // → int|null  — ID del usuario autenticado
Auth::role()     // → string    — nombre del rol ('admin', 'user', 'guest')
```

### Permisos

```php
Auth::can('users.edit')     // → bool — ¿tiene el permiso?
Auth::cannot('users.delete')// → bool — ¿no tiene el permiso?
```

Los administradores tienen todos los permisos automáticamente. Para roles `user`, los permisos se verifican contra la tabla `szm_role_permissions`.

```php
// Ejemplo en un controlador
if (Auth::cannot('users.edit')) {
    return $this->redirect('/403');
}
```

### Login y logout

```php
Auth::login($user)  // inicia sesión, regenera ID de sesión
Auth::logout()      // destruye sesión y limpia cache
```

### Permisos disponibles por defecto

| Permiso | Descripción |
|---------|-------------|
| `users.view` | Ver listado de usuarios |
| `users.create` | Crear nuevos usuarios |
| `users.edit` | Editar usuarios existentes |
| `users.delete` | Eliminar usuarios |

Agrega más permisos directamente en la tabla `szm_permissions` y asígnalos a roles en `szm_role_permissions`.

---

## Rutas

Las rutas se definen en `app/routes/web.php`:

```php
// Pública
$router->get('/',       [HomeController::class, 'index']);
$router->get('/login',  [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);

// Protegida con autenticación
$router->group(['before' => 'auth'], function ($router) {
    $router->get('/dashboard',     [DashboardController::class, 'index']);
    $router->get('/productos',     [ProductosController::class, 'index']);
    $router->get('/productos/{id}',[ProductosController::class, 'show']);
    $router->post('/productos',    [ProductosController::class, 'store']);
});

// Solo administradores
$router->group(['before' => 'auth|admin'], function ($router) {
    $router->get('/admin', [AdminController::class, 'index']);
});
```

**Filtros disponibles en `app/filters.php`:**

| Filtro | Descripción |
|--------|-------------|
| `auth` | Requiere sesión activa — redirige a `/login` |
| `admin` | Requiere rol `admin` — redirige a `/dashboard` |
| `guest` | Solo usuarios no autenticados — redirige a `/dashboard` |

---

## Seguridad

### Sesiones

```php
Session::start();                        // inicio seguro
Session::put(['user_id' => $id]);        // guardar múltiples valores
Session::get('user_id');                 // leer
Session::regenerate();                   // previene session fixation (usar tras login)
Session::destroy();                      // logout completo
```

### CSRF

En las vistas Twig:
```html
<input type="hidden" name="_token" value="{{ csrf_token }}">
```

En el controlador:
```php
$this->validateCsrf(); // HTTP 419 si el token es inválido
```

### WAF

```env
WAF_ENABLED=true
WAF_MAX_REQUESTS_PER_MINUTE=60
```

---

## Logs

```
storage/logs/
├── app-YYYY-MM-DD.log      # Canal general
├── access-YYYY-MM-DD.log   # Peticiones HTTP
├── error-YYYY-MM-DD.log    # Errores y excepciones
└── query-YYYY-MM-DD.log    # Queries SQL (solo dev)
```

```php
Log::info('Usuario registrado', ['id' => $id]);
Log::warning('Intento fallido', ['ip' => $ip]);
Log::error('Excepción capturada', ['msg' => $e->getMessage()]);
Log::channel('access')->info('Login', ['user_id' => $id]);
```

```env
LOG_CHANNEL=daily   # single | daily | stderr
LOG_LEVEL=debug     # debug | info | warning | error
```

---

## Base de Datos

```env
DB_DRIVER=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=mi_base
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4
```

Debug de queries en desarrollo:
```php
DbContext::dumpQueryLog();
```

---

## Desarrollo

```bash
# Servidor de desarrollo
php -S localhost:8000

# Regenerar autoload tras agregar clases
composer dump-autoload

# Validar composer.json
php -r "json_decode(file_get_contents('composer.json')); echo json_last_error() === JSON_ERROR_NONE ? 'JSON válido' : json_last_error_msg();"

# Ver logs en tiempo real
tail -f storage/logs/error-$(date +%Y-%m-%d).log
```

---

## Autor

**Noe Cazarez Camargo** — [suzuma@gmail.com](mailto:suzuma@gmail.com)

---

## Licencia

MIT © 2026