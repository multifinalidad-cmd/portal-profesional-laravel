# Decisiones técnicas

## Plataforma

- **Laravel 12.75.0 / PHP 8.4.28**: versión con soporte de seguridad y compatible con las dependencias elegidas. Dependencias fijadas con `composer.lock`.
- **Filament 5.12.4** para el CMS en `/admin`. Se descartó fijar `5.0.0` porque Composer lo bloqueó por avisos de seguridad; se instaló la versión estable actual. Se verificó compatibilidad con Laravel 12 y PHP 8.4.
- **Tailwind CSS 4 + Vite 7 + Alpine.js 3** para el frontend público. Alpine se usa solo para el menú móvil; no se añade JavaScript innecesario.
- **SQLite en local** porque no hay servicio MySQL instalado. **MySQL/MariaDB es el destino de producción**; no se sustituye el requisito de forma silenciosa. La configuración de ejemplo incluye el bloque MySQL comentado.
- **Livewire** se usa a través de Filament. No se añaden componentes Livewire propios mientras Blade + Alpine resuelvan la necesidad.

## Seguridad y roles

- Campo `users.role` con enum `App\Enums\UserRole` (`admin`, `editor`) en lugar de instalar un paquete de roles en E1. Los permisos se gestionan con gates/policies; se migrará a permisos granulares si la matriz lo exige.
- `admin` y `editor` acceden al panel; solo `admin` puede gestionar usuarios y configuración sensible (`manageUsers`, `manageSettings`).
- **MFA** con `Filament\Auth\MultiFactor\App\AppAuthentication` y códigos de recuperación. Los secretos se cifran con el cast `encrypted` de Filament. Es **obligatorio fuera de `local`/`testing`**; en local se desactivó temporalmente la exigencia por petición del usuario, manteniéndolo disponible como opción. Debe reactivarse antes de cualquier despliegue.
- **Sin registro público** ni cuentas demo. La primera cuenta se crea con `php artisan app:create-admin`.
- Contraseñas mínimas de 12 caracteres al crear administradores.
- Sesiones con `HttpOnly`, `SameSite=Lax`, cifrado de sesión en producción y `Secure` obligatorio bajo HTTPS.
- Cabeceras de seguridad globales mediante `App\Http\Middleware\SecurityHeaders`. La CSP se pospone hasta conocer las integraciones permitidas.
- El sitio público permanece en `noindex, nofollow` mientras `config('site.is_placeholder')` sea verdadero.

## Contenido y diseño

- `config/site.php` contiene solo identidad de estructura y marcadores explícitos. **No se publican datos profesionales inventados.** En E2 se sustituirá por configuración administrable.
- Diseño Clean Design de la matriz: blanco, gris claro, azul pizarra y acento azul; tarjetas discretas, sin animaciones excesivas ni sliders.
- **Tipografía Nunito**: autoalojada en el portal con `@fontsource-variable/nunito` (variable, vía Vite, sin CDN externa). El panel de Filament la carga con `->font('Nunito')` mediante Bunny Fonts.
- El componente de iconos propio se movió a `resources/views/components/ui/icon.blade.php` (`x-ui.icon`) porque Filament registra `x-icon` mediante Blade Icons y producía un error 500.

## Git y despliegue

- Repositorio remoto de GitHub, rama `main`.
- Autenticación con Git Credential Manager y cuenta con permiso de escritura; no se almacenan tokens en el repositorio ni en el chat.
- `.env`, `vendor`, `node_modules`, `public/build` y las bases SQLite están excluidos por `.gitignore`.
- Identidad local de commits: `multifinalidad-cmd <364043379+multifinalidad-cmd@users.noreply.github.com>` (GitHub no expone nombre/correo públicos).

## Zona horaria

- Las fechas se almacenan en **UTC** (`config/app.php`).
- La presentación al usuario se hará en **America/Bogota** mediante formateo en vistas/servicios, sin alterar el almacenamiento.
