# Estado del proyecto

Ãšltima actualizaciÃ³n: 2026-12-02

## Etapa actual

**E0 y E1 implementadas.** No se ha iniciado E2. El portal pÃºblico funciona con contenido de estructura y estados vacÃ­os explÃ­citos; no se publican datos profesionales, proyectos ni mÃ©tricas ficticias.

## Entorno verificado (E0)

| Elemento | VersiÃ³n / estado |
|---|---|
| Sistema | Windows 11 Pro |
| PHP | 8.4.28, extensiones requeridas activas (`fileinfo`, `gd`, `intl`, `pdo_mysql`, `pdo_sqlite`, `sodium`, `sqlite3`, `zip`, `exif`) |
| Composer | 2.11.3 |
| Laravel | 12.75.0 |
| Node / npm | 26.14.0 / 11.21.3 |
| Git | 2.56.1.windows.1 |
| Filament | 5.12.4 |
| Base de datos local | SQLite (`database/database.sqlite`) |
| Base de datos producciÃ³n | MySQL/MariaDB, **no instalado en el equipo local** |
| Repositorio | `https://github.com/multifinalidad-cmd/portal-profesional-laravel.git` |
| Ruta local | `C:\Users\PC\portal-profesional-laravel` |
| Rama | `main` |

## Completado en E1

- Proyecto Laravel 12 con dependencias bloqueadas (`composer.lock`, `package.json`).
- Panel Filament en `/admin` con login, recuperaciÃ³n de contraseÃ±a, perfil y **MFA** (aplicaciÃ³n autenticadora con cÃ³digos de recuperaciÃ³n). Obligatorio fuera de `local`/`testing`; **desactivado temporalmente en local** a peticiÃ³n del usuario.
- Roles `admin` y `editor` mediante enum y campo `users.role`; policies/gates base (`manageSettings`, `manageUsers`, `manageContent`).
- Sin registro pÃºblico. No existen cuentas ni contraseÃ±as por defecto.
- Comando `php artisan app:create-admin` para crear la primera cuenta administradora.
- MigraciÃ³n de `role`, `app_authentication_secret` y `app_authentication_recovery_codes`.
- Layout pÃºblico Clean Design: encabezado, navegaciÃ³n mÃ³vil, pie, inicio, pÃ¡ginas de secciÃ³n con estado "en preparaciÃ³n", 404 y 500 personalizados.
- Identidad pÃºblica centralizada en `config/site.php`, marcada como placeholder y con `noindex, nofollow` mientras no haya datos reales.
- Cabeceras de seguridad (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`; HSTS sobre HTTPS).
- Icono propio renombrado a `x-ui.icon` para evitar la colisiÃ³n con el componente `x-icon` de Blade Icons/Filament.
- Pruebas: **17 pruebas, 29 aserciones, todas pasando**.

## Pruebas ejecutadas

```powershell
php artisan test
```

Resultado real: `Tests: 17 passed (29 assertions)`.

Cobertura actual: rutas pÃºblicas, 404 personalizado, `noindex` del sitio placeholder, cabeceras de seguridad, ausencia de registro pÃºblico, redirecciÃ³n de invitados al login, login de Filament, acceso de administrador/editor y detecciÃ³n de rol.

## Bloqueos y limitaciones

- **MySQL no estÃ¡ instalado** en el equipo local. Todo el desarrollo local usa SQLite; MySQL queda documentado como destino de producciÃ³n.
- **No hay datos profesionales reales** todavÃ­a. El sitio es un placeholder identificado y no indexable. No se inventan clientes, proyectos, certificaciones ni mÃ©tricas.
- **Cuenta administradora local creada** (`admin@portal.test`) solo para pruebas. La contraseÃ±a no se versiona y debe cambiarse; el MFA es opcional en local y se configurarÃ¡ al reactivar la exigencia.
- **Assets del frontend compilados** con `npm run build`. `public/build` estÃ¡ excluido del repositorio; para desarrollo usar `npm run dev`.
- **Servidor local verificado** en `http://127.0.0.1:8000` (inicio y `/admin/login` responden 200).
- **MFA desactivado temporalmente en local** por peticiÃ³n del usuario. En producciÃ³n/staging sigue siendo obligatorio; debe validarse el flujo y reactivarse antes de desplegar.
- **CSP** aÃºn no se aplica: debe diseÃ±arse con las integraciones permitidas (Filament, analÃ­tica y AdSense futuro) para no romper el panel.
- El correo usa `MAIL_MAILER=log`; no hay SMTP configurado.

## PrÃ³ximos pasos (no iniciados)

1. E2: identidad administrable, inicio configurable, perfil, multimedia y navegaciÃ³n.
2. Validar el flujo MFA en navegador y reactivar su obligatoriedad antes de producciÃ³n.
3. Compilar assets y revisar responsive/accesibilidad en el navegador.
4. Definir la polÃ­tica CSP antes de producciÃ³n.

