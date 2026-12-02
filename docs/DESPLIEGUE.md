# Despliegue

## Requisitos

- PHP 8.4 con `fileinfo`, `gd`, `intl`, `pdo_mysql`, `sodium`, `zip`, `mbstring`, `openssl`, `curl`.
- Composer 2.
- Node.js 20+ y npm (solo para compilar assets).
- MySQL 8 / MariaDB 10.6+ en producción.
- Servidor web con HTTPS y directorio público apuntando a `public/`.

## Instalación local (Windows, SQLite)

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite -Force
php artisan migrate
npm install
npm run build
php artisan serve
```

Crear la primera cuenta administradora (sin credenciales por defecto):

```powershell
php artisan app:create-admin
```

En producción/staging, el primer acceso a `/admin` exige configurar la aplicación autenticadora (MFA). En local la exigencia está desactivada temporalmente y MFA queda como opción.

### Desarrollo de estilos

```powershell
npm run dev
```

## Producción (MySQL)

1. Crear base de datos y usuario con permisos mínimos.
2. Configurar `.env` de producción:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://dominio.example`
   - `DB_CONNECTION=mysql` y credenciales
   - `SESSION_DRIVER=database`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`
   - `MAIL_*` con SMTP real
3. Ejecutar:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan filament:assets
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

4. Configurar el servidor web para servir solo `public/`. Bloquear acceso a `.env`, `storage/`, `vendor/` y archivos del proyecto.
5. Programar el scheduler si se añaden tareas:

```cron
* * * * * cd /ruta/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

6. Si `QUEUE_CONNECTION=database`, mantener un worker supervisado (`php artisan queue:work`).

## Checklist de seguridad antes de publicar

- [ ] HTTPS activo y forzado; HSTS verificado.
- [ ] `APP_DEBUG=false` y `APP_ENV=production`.
- [ ] `.env` fuera del repositorio y con permisos restringidos.
- [ ] Primera cuenta administradora creada y MFA configurado.
- [ ] Sin cuentas demo ni contraseñas por defecto.
- [ ] Copias de seguridad de base de datos y archivos, fuera de `public/`.
- [ ] Restauración de respaldo probada.
- [ ] Dependencias revisadas (`composer audit`, `npm audit`).
- [ ] CSP definida y probada con Filament y las integraciones permitidas.
- [ ] `config('site.is_placeholder')` desactivado solo cuando exista contenido real y autorizado.
- [ ] Sitemap, `robots.txt` y metadatos revisados (E4).
- [ ] Aviso de privacidad y cookies revisados legalmente (E5).

## Git

```powershell
git clone https://github.com/multifinalidad-cmd/portal-profesional-laravel.git
```

La autenticación se gestiona con Git Credential Manager. No se deben incluir tokens ni `.env` en el repositorio.

## Limitaciones actuales

- No hay MySQL instalado en el equipo de desarrollo; las pruebas locales se ejecutan con SQLite.
- No se ha desplegado en ningún servidor ni contratado servicio alguno.
- El correo local usa el log (`storage/logs/laravel.log`).
