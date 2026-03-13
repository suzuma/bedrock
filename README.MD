# Bedrock

> mini framework PHP propio con Clean Architecture, MVC

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php)
![Composer](https://img.shields.io/badge/Composer-2.x-885630?style=flat-square&logo=composer)
![Twig](https://img.shields.io/badge/Twig-3.x-bacf29?style=flat-square)
![Eloquent](https://img.shields.io/badge/Eloquent-12.x-FF2D20?style=flat-square&logo=laravel)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## Tabla de Contenidos

- [Descripción](#descripción)
- [Arquitectura](#arquitectura)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Capas de la Aplicación](#capas-de-la-aplicación)
- [Rutas](#rutas)
- [Seguridad](#seguridad)
- [Logs](#logs)
- [Base de Datos](#base-de-datos)
- [Desarrollo](#desarrollo)

---

## Descripción

Portal web para la gestión interna del sindicato SPAA-UTES. Construido sobre un **mini framework propio** con PHP 8.1+ siguiendo los principios de **Clean Architecture** y **MVC**.

Módulos principales:
- Gestión de socios y afiliados
- Comunicados y noticias sindicales
- Trámites y solicitudes
- Documentos y contratos
- Panel de administración

---

## Arquitectura

El proyecto sigue **Clean Architecture + MVC** con separación estricta de capas:

```
HTTP Request
     │
     ▼
 index.php          ← Entry point (3 líneas de lógica)
     │
     ▼
 Application        ← Bootstrap y orquestación
     │
     ├── ExceptionHandler   ← Errores globales
     ├── ServicesContainer  ← DI Container
     ├── DbContext          ← Eloquent ORM
     ├── Session / CSRF     ← Seguridad
     ├── WAF                ← Firewall
     └── Router (Phroute)   ← Despacho HTTP
              │
              ▼
         Controller         ← Recibe y delega
              │
              ▼
          Use Case          ← Lógica de negocio
              │
              ▼
         Repository         ← Acceso a datos
              │
              ▼
           Model            ← Eloquent ORM
```

**Principios aplicados:**
- Single Responsibility — cada clase tiene una sola razón para cambiar
- Dependency Inversion — los controladores dependen de interfaces, no implementaciones
- Fail-fast — errores detectados lo antes posible en el bootstrap
- Dot-notation — acceso a configuración anidada: `getConfig('database.host')`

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
git clone https://github.com/suzuma/portal-sindical.git
cd portal-sindical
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

Edita `.env` con tus valores:

```env
APP_ENV=dev
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_NAME=portal_sindical
DB_USER=root
DB_PASS=tu_password
```

### 4. Crear la base de datos

```sql
CREATE DATABASE portal_sindical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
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

### Variables de entorno principales

| Variable | Descripción | Ejemplo |
|----------|-------------|---------|
| `APP_ENV` | Entorno: `dev`, `prod`, `stop` | `dev` |
| `APP_DEBUG` | Mostrar errores | `true` |
| `APP_URL` | URL base de la aplicación | `http://localhost:8000` |
| `APP_SECRET` | Clave secreta (mín. 32 chars) | `php -r "echo bin2hex(random_bytes(32));"` |
| `DB_HOST` | Host de MySQL | `127.0.0.1` |
| `DB_NAME` | Nombre de la base de datos | `portal_sindical` |
| `DB_USER` | Usuario de MySQL | `root` |
| `DB_PASS` | Contraseña de MySQL | — |
| `LOG_LEVEL` | Nivel de log: `debug`, `info`, `error` | `debug` |
| `SESSION_LIFETIME` | Duración de sesión en minutos | `120` |

### Acceso a la configuración

```php
// Array completo
ServicesContainer::getConfig();

// Clave simple
ServicesContainer::getConfig('app');

// Dot-notation (anidado)
ServicesContainer::getConfig('app.environment');   // 'dev'
ServicesContainer::getConfig('database.host');     // '127.0.0.1'
ServicesContainer::getConfig('mail.from_name');    // 'SPAA-UTES'

// Con valor por defecto
ServicesContainer::getConfig('app.url', 'http://localhost');
```

---

## Estructura del Proyecto

```
portal-sindical/
│
├── index.php                   # Entry point
├── config_.php                 # Configuración central
├── .env                        # Variables de entorno (no versionar)
├── .env.example                # Plantilla de variables
├── composer.json               # Dependencias PHP
│
├── app/                        # Capa de aplicación
│   ├── Controllers/            # Controladores MVC
│   │   ├── BaseController.php  # Clase base (render, json, redirect)
│   │   ├── Auth/
│   │   ├── Dashboard/
│   │   ├── Socios/
│   │   ├── Comunicados/
│   │   ├── Tramites/
│   │   ├── Documentos/
│   │   └── Admin/
│   ├── Models/                 # Modelos Eloquent
│   │   ├── BaseModel.php
│   │   └── Socio.php
│   ├── UseCases/               # Casos de uso (lógica de negocio)
│   │   ├── Dashboard/
│   │   ├── Socios/
│   │   ├── Comunicados/
│   │   └── Tramites/
│   ├── Repositories/           # Acceso a datos
│   ├── Helpers/                # Utilidades
│   ├── Views/                  # Plantillas Twig
│   ├── routes/
│   │   └── web.php             # Definición de rutas
│   └── filters.php             # Filtros before/after (auth, admin)
│
├── core/                       # Framework interno
│   ├── Bootstrap/
│   │   ├── Application.php     # Orquestador del bootstrap
│   │   └── ExceptionHandler.php
│   ├── Database/
│   │   └── DbContext.php       # Eloquent + Query Builder
│   ├── Http/
│   │   └── StaticFileHandler.php
│   ├── Security/
│   │   ├── Session.php
│   │   ├── CsrfToken.php
│   │   └── Waf/                # Web Application Firewall
│   ├── View/
│   │   └── TwigFactory.php
│   ├── Log.php                 # Fachada Monolog
│   ├── ServicesContainer.php   # DI Container
│   └── PhrouteResolver.php     # Resolver de controladores
│
├── patches/
│   └── phroute-php81-nullable.patch
│
└── storage/                    # No versionar
    ├── logs/
    ├── cache/
    └── uploads/
```

---

## Capas de la Aplicación

### Controladores

Reciben la petición HTTP, delegan a Use Cases y retornan la vista.

```php
final class SociosController extends BaseController
{
    public function __construct(
        private readonly GetSocios $getSocios,
    ) {}

    public function index(): string
    {
        return $this->render('socios/index.twig', [
            'socios' => $this->getSocios->execute(),
        ]);
    }
}
```

### Use Cases

Contienen la lógica de negocio. Un Use Case = una acción del sistema.

```php
final class GetSocios
{
    public function __construct(
        private readonly SociosRepositoryInterface $repository
    ) {}

    public function execute(): Collection
    {
        return $this->repository->findAllActive();
    }
}
```

### Modelos Eloquent

```php
// Eloquent ORM
Socio::activos()->get();
Socio::search('Juan', ['nombre', 'email'])->paginate(20);

// Query Builder
DbContext::table('socios')->where('activo', 1)->orderBy('nombre')->get();

// Transacciones
DbContext::transaction(function () use ($data) {
    $socio = Socio::create($data);
    Afiliacion::create(['socio_id' => $socio->id]);
});
```

---

## Rutas

Las rutas se definen en `app/routes/web.php`:

```php
// Pública
$router->get('/login', [AuthController::class, 'loginForm']);

// Protegida con autenticación
$router->group(['before' => 'auth'], function ($router) {
    $router->get('/dashboard', [DashboardController::class, 'index']);
    $router->get('/socios',    [SociosController::class, 'index']);
});

// Solo administradores
$router->group(['before' => 'auth|admin'], function ($router) {
    $router->get('/admin', [AdminController::class, 'index']);
});
```

**Filtros disponibles:**

| Filtro | Descripción |
|--------|-------------|
| `auth` | Requiere sesión activa, redirige a `/login` |
| `admin` | Requiere rol `admin`, redirige a `/dashboard` |
| `guest` | Solo para no autenticados, redirige a `/dashboard` |

---

## Seguridad

### Sesiones

```php
Session::start();                    // inicio seguro con cookie httponly + SameSite
Session::put(['user_id' => $id]);    // guardar datos tras login
Session::regenerate();               // previene session fixation
Session::destroy();                  // logout completo
```

### CSRF

Todos los formularios deben incluir el token:

```html
<input type="hidden" name="_token" value="{{ csrf_token }}">
```

Validación en el controlador:

```php
$this->validateCsrf(); // lanza excepción 419 si es inválido
```

### WAF

Configurado en `.env`:

```env
WAF_ENABLED=true
WAF_MAX_REQUESTS_PER_MINUTE=60
```

---

## Logs

Los logs se almacenan en `storage/logs/` con rotación diaria.

```
storage/logs/
├── app-2026-03-12.log      # Canal general
├── access-2026-03-12.log   # Peticiones HTTP
├── error-2026-03-12.log    # Errores y excepciones
└── query-2026-03-12.log    # Queries SQL (solo dev)
```

```php
// Uso en código
Log::info('Socio registrado', ['id' => $socio->id]);
Log::error('Fallo al enviar correo', ['msg' => $e->getMessage()]);
Log::channel('access')->info('Login exitoso', ['user_id' => $id]);
```

Nivel de log controlado desde `.env`:

```env
LOG_CHANNEL=daily    # single | daily | stderr
LOG_LEVEL=debug      # debug | info | warning | error
```

---

## Base de Datos

### Conexión

Gestionada por `DbContext` con Eloquent/Illuminate Database.

```env
DB_DRIVER=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=portal_sindical
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4
```

### Debug de queries (solo dev)

```php
DbContext::dumpQueryLog();
```

---

## Desarrollo

### Comandos útiles

```bash
# Levantar servidor
php -S localhost:8000

# Regenerar autoload
composer dump-autoload

# Verificar JSON del composer
php -r "json_decode(file_get_contents('composer.json')); echo json_last_error() === JSON_ERROR_NONE ? 'OK' : json_last_error_msg();"

# Ver logs en tiempo real
tail -f storage/logs/error-$(date +%Y-%m-%d).log
```

### .gitignore recomendado

```gitignore
/vendor/
/.env
/storage/logs/
/storage/cache/
/storage/uploads/
.DS_Store
*.log
```

---

## Autor

**Noe Cazarez Camargo** — [suzuma@gmail.com](mailto:suzuma@gmail.com)

---

## Licencia

MIT © 2026 SuZuMa