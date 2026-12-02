# Estado del proyecto

Última actualización: 2026-12-02

## Etapa actual

**E0 y E1 implementadas.** No se ha iniciado E2. El portal público funciona con contenido de estructura y estados vacíos explícitos; no se publican datos profesionales, proyectos ni métricas ficticias.

## Entorno verificado (E0)

| Elemento | Versión / estado |
|---|---|
| Sistema | Windows 11 Pro |
| PHP | 8.4.28, extensiones requeridas activas (`fileinfo`, `gd`, `intl`, `pdo_mysql`, `pdo_sqlite`, `sodium`, `sqlite3`, `zip`, `exif`) |
| Composer | 2.11.3 |
| Laravel | 12.75.0 |
| Node / npm | 26.14.0 / 11.21.3 |
| Git | 2.56.1.windows.1 |
| Filament | 5.12.4 |
| Base de datos local | SQLite (`database/database.sqlite`) |
| Base de datos producción | MySQL/MariaDB, **no instalado en el equipo local** |
| Repositorio | `https://github.com/multifinalidad-cmd/portal-profesional-laravel.git` |
| Ruta local | `C:\Users\PC\portal-profesional-laravel` |
| Rama | `main` |

## Completado en E1

- Proyecto Laravel 12 con dependencias bloqueadas (`composer.lock`, `package.json`).
- Panel Filament en `/admin` con login, recuperación de contraseña, perfil y **MFA** (aplicación autenticadora con códigos de recuperación). Obligatorio fuera de `local`/`testing`; **desactivado temporalmente en local** a petición del usuario.
- Roles `admin` y `editor` mediante enum y campo `users.role`; policies/gates base (`manageSettings`, `manageUsers`, `manageContent`).
- Sin registro público. No existen cuentas ni contraseñas por defecto.
- Comando `php artisan app:create-admin` para crear la primera cuenta administradora.
- Migración de `role`, `app_authentication_secret` y `app_authentication_recovery_codes`.
- Layout público Clean Design con tipografía **Nunito**: encabezado, navegación móvil, pie, inicio, páginas de sección con estado "en preparación", 404 y 500 personalizados.
- Identidad pública centralizada en `config/site.php`, marcada como placeholder y con `noindex, nofollow` mientras no haya datos reales.
- Cabeceras de seguridad (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`; HSTS sobre HTTPS).
- Icono propio renombrado a `x-ui.icon` para evitar la colisión con el componente `x-icon` de Blade Icons/Filament.
- Pruebas: **17 pruebas, 29 aserciones, todas pasando**.

## Pruebas ejecutadas

```powershell
php artisan test
```

Resultado real: `Tests: 17 passed (29 assertions)`.

Cobertura actual: rutas públicas, 404 personalizado, `noindex` del sitio placeholder, cabeceras de seguridad, ausencia de registro público, redirección de invitados al login, login de Filament, acceso de administrador/editor y detección de rol.

## Bloqueos y limitaciones

- **MySQL no está instalado** en el equipo local. Todo el desarrollo local usa SQLite; MySQL queda documentado como destino de producción.
- **No hay datos profesionales reales** todavía. El sitio es un placeholder identificado y no indexable. No se inventan clientes, proyectos, certificaciones ni métricas.
- **Cuenta administradora local creada** (`admin@portal.test`) solo para pruebas. La contraseña no se versiona y debe cambiarse; el MFA es opcional en local y se configurará al reactivar la exigencia.
- **Assets del frontend compilados** con `npm run build`. `public/build` está excluido del repositorio; para desarrollo usar `npm run dev`.
- **Servidor local verificado** en `http://127.0.0.1:8000` (inicio y `/admin/login` responden 200).
- **MFA desactivado temporalmente en local** por petición del usuario. En producción/staging sigue siendo obligatorio; debe validarse el flujo y reactivarse antes de desplegar.
- **CSP** aún no se aplica: debe diseñarse con las integraciones permitidas (Filament, analítica y AdSense futuro) para no romper el panel.
- El correo usa `MAIL_MAILER=log`; no hay SMTP configurado.

## Próximos pasos (no iniciados)

1. E2: identidad administrable, inicio configurable, perfil, multimedia y navegación.
2. Validar el flujo MFA en navegador y reactivar su obligatoriedad antes de producción.
3. Compilar assets y revisar responsive/accesibilidad en el navegador.
4. Definir la política CSP antes de producción.

