# Mini CRM PHP & MySQL

Sistema de gestion de relaciones con clientes (CRM) ligero desarrollado en PHP 8 (MVC puro sin frameworks externos) y MySQL 8, con hardening de seguridad web, pruebas automatizadas PHPUnit, entorno reproducible con Docker y pipeline de CI en GitHub Actions.

## Caracteristicas
- **Arquitectura MVC pura** (`app/core`, `app/models`, `app/controllers`, `app/views`, `public/index.php`).
- **Base de datos PDO segura:** sentencias preparadas (`PDO::ATTR_EMULATE_PREPARES => false`), validacion de estados por lista blanca y credenciales externalizadas por variables de entorno (`.env.example`).
- **Hardening de seguridad web:**
  - Proteccion **CSRF** con tokens criptograficos (`random_bytes` + `hash_equals`) en todos los formularios `POST`.
  - Acciones mutables (`logout`, `clientes/eliminar`) restringidas a `POST` (devuelve `405 Method Not Allowed` en `GET`).
  - Sesiones seguras (`HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS, `session.use_strict_mode=1`, `session_regenerate_id(true)` al autenticar y limpieza completa al cerrar sesion).
  - Escape consistente contra **XSS** mediante `Security::e()` (`ENT_QUOTES | ENT_SUBSTITUTE`, `UTF-8`).
  - Cabeceras de seguridad HTTP (`X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy` y `Content-Security-Policy`).
- **Interfaz clasica** con Bootstrap 4 y validaciones/confirmaciones con jQuery sin handlers inline.

## Ejecucion Rapida con Docker (1 comando)

1. (Opcional) Copia `.env.example` a `.env` y ajusta las credenciales locales:
   ```bash
   cp .env.example .env
   ```
2. Levanta PHP 8.3 (Apache) + MySQL 8 con carga automatica de `sql/schema.sql` y `sql/seed.sql`:
   ```bash
   docker compose up --build
   ```
3. Abre `http://localhost:8080/index.php?ruta=login`
   - **Usuario demo local:** `admin@crm.local`
   - **Contrasena demo local:** `admin123`

## Pruebas Automatizadas y Lint

Requiere PHP 8.1+ y Composer:

```bash
composer install
composer lint
composer test:unit
```

Para ejecutar tambien las pruebas de integracion contra una instancia MySQL local:

```bash
RUN_DB_TESTS=1 DB_HOST=127.0.0.1 DB_NAME=mini_crm DB_USER=crm_user DB_PASS=crm_secret_local composer test:integration
```
