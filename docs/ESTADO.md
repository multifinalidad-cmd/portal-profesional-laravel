# Estado del proyecto

Última actualización: 2026-12-02

## Etapa actual

**E0, E1 y E2 implementadas.** El portal público ya consume identidad, navegación, inicio y perfil desde el CMS; la biblioteca multimedia es reutilizable y el sitio sigue en modo placeholder cuando no existe contenido real verificado.

No se ha iniciado E3 (servicios, proyectos, páginas y contacto). Las rutas `/servicios`, `/proyectos`, `/blog` y `/contacto` siguen mostrando páginas de "en preparación" y no publican datos ficticios.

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
- Roles `admin` y `editor` mediante enum y campo `users.role`; gates base (`manageSettings`, `manageUsers`, `manageContent`).
- Sin registro público. No existen cuentas ni contraseñas por defecto en el repositorio.
- Comando `php artisan app:create-admin` para crear la primera cuenta administradora.
- Layout público Clean Design con tipografía **Nunito**: encabezado, navegación móvil, pie, inicio, páginas de sección con estado "en preparación", 404 y 500 personalizados.
- Cabeceras de seguridad (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`; HSTS sobre HTTPS).
- Icono propio renombrado a `x-ui.icon` para evitar la colisión con el componente `x-icon` de Blade Icons/Filament.

## Completado en E2

### Identidad y configuración (solo administradores)

- Página `Identidad y configuración del sitio` (`/admin/identidad`) con pestañas: Identidad, Inicio, Apariencia y SEO.
- Persistencia en `site_settings` (clave/valor JSON) con lista blanca de claves en `App\Support\SiteSettings`.
- Cache `site.settings` invalidada al guardar. Sin acceso directo a claves arbitrarias desde el CMS.
- Identidad: marca, nombre profesional, especialidad, descripción, ubicación, horario, correo, teléfono, WhatsApp y mensaje inicial.
- Inicio: portada, botones y destinos limitados a rutas internas permitidas, CTA final.
- Apariencia: color de acento (`teal`, `blue`, `indigo`, `slate`, `rose`) y selección de logotipo claro/oscuro, favicon e imagen Open Graph desde la biblioteca multimedia.
- SEO: título y descripción por defecto, interruptor de indexación global.
- Acceso directo **“Ver sitio”** a la parte pública en tres puntos del panel: menú lateral, menú de usuario y cabecera de `Identidad`. Abre el inicio en una pestaña nueva, sin cerrar la sesión de administración. No ejecuta comandos ni despliega archivos: solo enlaza al sitio publicado.

### Navegación y redes

- Menús de encabezado y pie con dos niveles máximo (`menus`, `menu_items`).
- Elementos de tipo ruta interna o URL externa; las URL externas solo se aceptan con HTTPS.
- Orden, visibilidad y destino externo (`_blank` con `rel="noopener noreferrer"`).
- Redes sociales administrables (`social_links`) con iconos controlados por enum y validación HTTPS.
- Menús por defecto creados en la migración para encabezado y pie.

### Perfil profesional

- Perfil único (singleton) con fotografía y CV desde multimedia.
- Secciones separadas: experiencia, formación, certificaciones y habilidades/tecnologías, cada una con orden y visibilidad.
- Fechas almacenadas en UTC; presentación en `America/Bogota`.
- Perfil público `/perfil` con estado vacío explícito mientras no esté publicado o falte nombre/titular/biografía.
- El perfil oculto no aparece en el inicio; el perfil publicado se resume en la portada.
- Enlaces de credenciales y CV restringidos a HTTPS/descarga controlada.
- `education.started_on` es opcional: la hoja de vida solo aporta el año de grado, así que la formación puede registrarse con la fecha de finalización únicamente.
- Datos reales de la hoja de vida cargados como **borrador sin publicar**: nombre, titular, resumen, tres experiencias, dos formaciones, cinco estudios complementarios y siete habilidades. Pendiente de confirmar el reparto de funciones entre los dos empleos y el emisor de cada diplomado.

### Inicio administrable

- Nueve secciones (`hero`, `profile`, `benefits`, `process`, `services`, `projects`, `faq`, `blog`, `contact`) con visibilidad y orden.
- Las secciones sin contenido se ocultan automáticamente (incluido el perfil no publicado).
- Portada con logotipo real de G.A. WEB LAB, mensaje de sitio en construcción y metadatos desde el CMS.

### Bloques de contenido del inicio

- Tres secciones nuevas, editables y reordenables: `benefits` (“Por qué trabajar conmigo”), `process` (“Cómo trabajamos”) y `faq` (“Preguntas frecuentes”).
- Cada elemento vive en `home_blocks` (sección, título, descripción, orden y visibilidad) con recurso propio **Bloques del inicio** en el CMS, filtro por sección y orden por arrastre.
- Una sección sin bloques visibles no se renderiza; si se desactiva en **Secciones del inicio**, tampoco aparecen sus bloques.
- El acordeón de preguntas usa `<details>` nativo, sin JavaScript adicional, y el texto se escapa como el resto del CMS.
- Contenido inicial sembrado como borrador editable: 5 ventajas, 5 etapas y 6 preguntas. No incluye métricas, clientes ni testimonios.
- Títulos y subtítulos de cada sección se cambian en **Secciones del inicio**; los elementos, en **Bloques del inicio**. Nada requiere tocar código.

### Multimedia

- Biblioteca reutilizable (`media`) con UUID como clave pública, original + variantes WebP (320/640/960) generadas con GD.
- Formatos permitidos: JPG, PNG, WebP y PDF; validación de MIME real con `fileinfo`, no solo extensión.
- Límites: imágenes hasta 5 MB; documentos PDF hasta 10 MB. Se rechazan SVG y contenido ejecutable camuflado.
- Servicio de archivos mediante `MediaController` en `/media/{uuid}/{variant?}`: los archivos privados no se exponen directamente desde `public/`.
- Imágenes con caché `public, max-age=31536000, immutable`, `nosniff` y disposición inline.
- PDFs servidos como `attachment` con `X-Robots-Tag: noindex, nofollow`.
- Eliminación bloqueada cuando el archivo está referenciado por configuración o perfil.
- Logotipo de marca importado y asignado a los fondos claro y oscuro.

### Accesibilidad, SEO y pruebas

- Lighthouse sobre el inicio público (navegador real, build de producción): **Accesibilidad 100, Buenas prácticas 100, SEO 100**.
- Panel de administración: **Accesibilidad 100** tras ajustar el tono 600 del color primario para contraste AA.
- `noindex, nofollow` global mientras `indexable` esté desactivado; `noindex, follow` en el perfil no publicado.
- Pruebas automatizadas: **46 pruebas, 142 aserciones, todas pasando**.

## Pruebas ejecutadas

```powershell
php artisan test
```

Resultado real: `Tests: 46 passed (142 assertions)`.

Cobertura actual:

- Rutas públicas, 404 personalizado, cabeceras de seguridad y ausencia de registro público.
- Redirección de invitados, login Filament, acceso admin/editor y detección de rol.
- Apertura de recursos del CMS por editores y restricción de configuración a administradores.
- Guardado de identidad desde Livewire y persistencia en `site_settings`.
- Inicio y perfil alimentados por el CMS, escape de XSS, visibilidad de secciones y cambio de `robots`.
- Bloques del inicio: render por sección, visibilidad individual, ocultamiento de secciones sin bloques y escape de XSS en preguntas y respuestas.
- Validación de MIME/tamaño, variantes WebP, cabeceras de imágenes y PDFs, acceso a multimedia privada y bloqueo de borrado en uso.
- Publicación condicionada del perfil y ocultamiento de datos no públicos.

## Bloqueos y limitaciones

- **MySQL no está instalado** en el equipo local. Todo el desarrollo local usa SQLite; MySQL queda documentado como destino de producción.
- **Contenido real solo del perfil**: la hoja de vida del titular está cargada como borrador no publicado. Servicios, proyectos, blog, clientes y métricas siguen sin contenido; no se inventan.
- **Datos de contacto de ejemplo** (`contacto@ejemplo.com`, `+57 300 000 0000`, WhatsApp `573000000000`): son marcadores visibles en el pie hasta que se reemplacen por los datos reales desde `Identidad`.
- **Cuenta administradora local creada** (`admin@portal.test`) solo para pruebas. La contraseña no se versiona y debe cambiarse; el MFA es opcional en local y se configurará al reactivar la exigencia.
- **Assets del frontend compilados** con `npm run build`. `public/build` está excluido del repositorio; para desarrollo usar `npm run dev`.
- **Servidor local verificado** en `http://127.0.0.1:8000`.
- **MFA desactivado temporalmente en local** por petición del usuario. En producción/staging sigue siendo obligatorio; debe validarse el flujo y reactivarse antes de desplegar.
- **CSP** aún no se aplica: debe diseñarse con las integraciones permitidas (Filament, analítica y AdSense futuro) para no romper el panel.
- El correo usa `MAIL_MAILER=log`; no hay SMTP configurado.
- Los módulos de servicios, proyectos y blog no existen aún; el inicio los oculta hasta que E3/E4 los implementen.

## Próximos pasos (no iniciados)

1. E3: servicios, proyectos, páginas dinámicas y formulario de contacto con antispam y correo real.
2. E4: blog, SEO completo, `robots.txt`, sitemap y redirecciones.
3. Validar el flujo MFA en navegador y reactivar su obligatoriedad antes de producción.
4. Definir la política CSP antes de producción.
5. Revisar el contenido real con el usuario antes de activar la indexación.
