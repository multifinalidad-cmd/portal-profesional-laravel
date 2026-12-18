# Despliegue

## Requisitos

- PHP 8.4 con `fileinfo`, `gd` (con soporte WebP), `intl`, `pdo_mysql`, `sodium`, `zip`, `mbstring`, `openssl`, `curl`.
- Composer 2.
- Node.js 20+ y npm (solo para compilar assets).
- MySQL 8 / MariaDB 10.6+ en producción.
- Servidor web con HTTPS y directorio público apuntando a `public/`.
- Almacenamiento escribible en `storage/app/private` para la biblioteca multimedia.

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

Las migraciones de E2 crean los menús de encabezado y pie y las nueve secciones del inicio; la migración `000007` añade los bloques editables de ventajas, proceso y preguntas frecuentes. La migración `000010` crea `project_categories` y `projects`, `000011` ajusta el copy inicial de proyectos, `000012` crea `service_categories` y `services` y `000013` ajusta el copy inicial de servicios. El logotipo debe subirse desde `Identidad → Apariencia` o desde `Multimedia`; no se versiona contenido binario de marca.

Para cargar el portafolio y el catálogo de servicios iniciales (idempotente, no sobrescribe contenido editado):

```powershell
php artisan db:seed --class=ProjectSeeder
php artisan db:seed --class=ServiceSeeder
php artisan db:seed --class=BlogSeeder
```

Las capturas del portafolio se importan a `storage/app/private/media` desde `database/seeders/assets/projects/`; el seeder no enlaza archivos de `public/`. Las portadas del blog se importan igual desde `database/seeders/assets/blog/` y `BlogSeeder` no sobrescribe artículos editados en el panel.

En producción/staging, el primer acceso a `/admin` exige configurar la aplicación autenticadora (MFA). En local la exigencia está desactivada temporalmente y MFA queda como opción.

### Desarrollo de estilos

```powershell
npm run dev
```

## Multimedia en producción

- Mantener el disco `local` apuntando a `storage/app/private` (valor por defecto de Laravel). **No** crear un enlace simbólico público hacia esa carpeta: los archivos se sirven mediante `MediaController`.
- Asegurar permisos de escritura para el usuario del servidor web en `storage/` y `storage/app/private/`.
- Verificar que PHP tenga GD con WebP (`php -m` y `gd_info()`); sin WebP se guardan solo los originales.
- Los archivos se sirven con caché inmutable; si se reemplaza un archivo, se crea un nuevo registro `media` con otro UUID (no se reutiliza la misma URL).
- Respaldar `storage/app/private/media` junto con la base de datos. El respaldo debe conservar la relación entre `media.uuid` y los archivos.

## Producción (MySQL)

1. Crear base de datos y usuario con permisos mínimos.
2. Configurar `.env` de producción:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://dominio.example`
   - `DB_CONNECTION=mysql` y credenciales
   - `SESSION_DRIVER=database`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`
   - `MAIL_*` con SMTP real
   - `QUOTE_NOTIFICATION_EMAIL=correo-interno@dominio.example` para recibir el aviso de cotizaciones (si se deja vacío, no se envía correo)
   - `ADSENSE_ENABLED=false`, `ADSENSE_CLIENT=` y `ADSENSE_AUTO_ADS=false` hasta tener aprobación y contenido publicable
   - `ANALYTICS_ENABLED=false` y `ANALYTICS_GA4_ID=` salvo que se active GA4 con consentimiento
   - `CSP_ENABLED=true`, `CSP_REPORT_ONLY=false` y `CSP_REPORT_URI=` (usar report-only para observar bloqueos antes de aplicar)
3. Ejecutar:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan filament:assets
php artisan optimize
```

`php artisan optimize` agrupa caché de configuración, rutas y vistas. Si se prefiere ejecutar por separado:

```bash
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

7. Tras el primer despliegue, entrar a `/admin/identidad` y:
   - Completar la identidad real.
   - Subir logotipo claro/oscuro, favicon e imagen Open Graph.
   - Revisar menús, redes y secciones del inicio.
   - Mantener `indexable` desactivado hasta que el contenido esté verificado.
8. Cargar y revisar las páginas legales (quedan en borrador):

```bash
php artisan db:seed --class=LegalPageSeeder
```

Revisar privacidad, cookies y términos en el panel, confirmar el responsable del tratamiento y publicarlas. El pie las enlaza solo cuando están publicadas.

## Checklist de seguridad antes de publicar

- [ ] HTTPS activo y forzado; HSTS verificado.
- [ ] `APP_DEBUG=false` y `APP_ENV=production`.
- [ ] `.env` fuera del repositorio y con permisos restringidos.
- [ ] Primera cuenta administradora creada y MFA configurado.
- [ ] Sin cuentas demo ni contraseñas por defecto.
- [ ] `storage/app/private` fuera del alcance público y con permisos correctos.
- [ ] Copias de seguridad de base de datos y de `storage/app/private/media`, fuera de `public/`.
- [ ] Restauración de respaldo probada.
- [ ] Dependencias revisadas (`composer audit`, `npm audit`).
- [ ] CSP revisada en un navegador real en las páginas públicas y en el panel; sin errores en consola. Si se activan GA4/AdSense, validar que cargan solo tras el consentimiento. Cualquier `<script>` en línea nuevo en una vista pública debe llevar `nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}"`.
- [ ] Contenido real verificado (perfil, portafolio, servicios y textos); solo entonces activar `indexable`.
- [ ] Sitemap y `robots.txt` revisados: `/robots.txt` responde `Disallow: /` mientras `indexable` esté apagado y, al activarlo, declara `Sitemap: https://dominio/sitemap.xml`; `/sitemap.xml` devuelve XML válido con solo URLs publicadas y sin `127.0.0.1`.
- [ ] Sitemap declarado en Search Console después de activar la indexación.
- [ ] Redirecciones revisadas en **Configuración → Redirecciones** (sin bucles, sin cadenas y sin rutas que hoy existan).
- [ ] Páginas de privacidad, cookies y términos revisadas y publicadas desde el CMS; enlazadas en el pie y en el cotizador.
- [ ] `cookie_consent` funciona: aceptar, rechazar y cambiar preferencias; GA4/AdSense no se cargan antes del consentimiento.
- [ ] `ADSENSE_ENABLED` desactivado o, si se va a activar, ID de editor aprobado, `ads.txt` público y CSP/consentimiento revisados.
- [ ] Buzón o proceso definido para responder las solicitudes de `/cotizar`; SMTP y `QUOTE_NOTIFICATION_EMAIL` configurados en el hosting, con un envío de prueba verificado. Si el correo falla, la solicitud debe seguir guardada.

## Git

```powershell
git clone https://github.com/multifinalidad-cmd/portal-profesional-laravel.git
```

La autenticación se gestiona con Git Credential Manager. No se deben incluir tokens ni `.env` en el repositorio.

## Limitaciones actuales

- No hay MySQL instalado en el equipo de desarrollo; las pruebas locales se ejecutan con SQLite.
- No se ha desplegado en ningún servidor ni contratado servicio alguno.
- El correo local usa el log (`storage/logs/laravel.log`). El SMTP, el remitente y `QUOTE_NOTIFICATION_EMAIL` se configuran en el hosting después de subir el proyecto.
- Las páginas legales quedan en borrador hasta su revisión; el consentimiento de cookies ya está operativo aunque no haya servicios opcionales activos.
- La CSP puede bloquear el servidor de desarrollo de Vite (`npm run dev`), que sirve los assets desde otro origen. El flujo documentado usa `npm run build`; para desarrollo con HMR, definir `CSP_ENABLED=false` en `.env`.
- La CSP pública mantiene `'unsafe-eval'` porque Alpine lo necesita para evaluar sus expresiones; retirarlo exige migrar Alpine al build CSP.
- La biblioteca multimedia usa el disco local; un despliegue multi-servidor requerirá un disco compartido (S3 u otro) y ajustar `MediaController`.
