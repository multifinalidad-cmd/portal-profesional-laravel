# Estado del proyecto

Última actualización: 2026-12-18

## Etapa actual

**E0, E1, E2 y E3 implementadas; E4 completa con blog, sitemap, robots y redirecciones; E5 implementada a nivel técnico con consentimiento de cookies, páginas legales en borrador y CSP con nonces, pendiente de revisión legal y de datos reales.** El portal público ya consume identidad, navegación, inicio, perfil, portafolio, catálogo de servicios, páginas dinámicas y blog desde el CMS; la biblioteca multimedia es reutilizable y el sitio sigue en modo placeholder cuando no existe contenido real verificado.

El portafolio `/proyectos` y su detalle están implementados con 11 proyectos reales revisados. El catálogo `/servicios` y su detalle están implementados con 6 servicios y 3 categorías, editables desde el CMS. El módulo de páginas dinámicas ya está operativo para crear contenido desde el CMS en rutas propias, con bloques de texto, listas, imágenes, columnas, destacados, llamadas a la acción, preguntas frecuentes y galerías. El blog `/blog` y el detalle `/blog/{slug}` ya están implementados con categorías, etiquetas, portada, extracto, editor enriquecido saneado, relacionados, búsqueda, fechas y programación. El blog publica tres artículos de actualidad sobre IA adaptados de reportajes verificados de BBC News y WIRED, con enlace a la fuente y portadas ilustradas originales. La capa SEO de E4 está cerrada: `robots.txt` dinámico según `indexable`, sitemap XML con solo URLs publicadas y redirecciones administrables desde el panel. La notificación de cotizaciones está implementada y se activará al configurar SMTP y `QUOTE_NOTIFICATION_EMAIL` en el hosting.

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
- Perfil **publicado** con información profesional verificada de la hoja de vida y sus anexos: resumen, cinco experiencias (Aguas de Sucre S.A. E.S.P. 2020–2023, Creativos Tecnológicos IT 2016–2019, Universidad de Córdoba 2021–2023, Hotel y Centro de Eventos Malibú 2014 e I.E. Víctor Zubiría 2017), dos formaciones, ocho cursos y certificaciones con emisor, fecha y horas, y trece habilidades.
- La página `/perfil` muestra solo los estudios marcados como **destacados** (los relacionados con el desarrollo de aplicaciones: Ingeniería de Sistemas, Diseño web, Dispositivos móviles y Ruta Formativa TIC). Los demás quedan en `/perfil/estudios`, accesible desde «Ver todos los estudios».
- Si ninguna formación o certificación está marcada como destacada, el perfil muestra todas para no quedar vacío. `is_featured` se edita en el CMS con una casilla independiente de la visibilidad.
- Del CV se excluyen documento, fecha y lugar de nacimiento, dirección, teléfonos, correo personal, estado civil y cualquier dato personal. Tampoco se publican los empleos sin relación con los servicios (gestor cultural, auxiliar administrativo, docencia escolar).

### Inicio administrable

- Nueve secciones (`hero`, `profile`, `benefits`, `process`, `services`, `projects`, `faq`, `blog`, `contact`) con visibilidad y orden.
- Las secciones sin contenido se ocultan automáticamente (incluido el perfil no publicado).
- Portada con logotipo real de G.A. WEB LAB, copy editable desde el CMS y aviso de entorno mientras el sitio no sea indexable.
- Las secciones del inicio alternan fondo blanco con un tinte suave derivado del color de acento (`--accent-50` y `--accent-100`). La alternancia se calcula con las secciones que realmente se renderizan, así que se mantiene al ocultar o reordenar secciones desde el CMS; el bloque final de contacto conserva el fondo oscuro.
- La sección de preguntas frecuentes usa una banda de acento más marcada (`accent-100`) para separarla del resto y conserva el acordeón blanco legible.
- El contenido de las secciones bajo la portada aparece con una transición suave de opacidad y desplazamiento al entrar en pantalla (`IntersectionObserver`). Se desactiva con `prefers-reduced-motion`; sin JavaScript el contenido se muestra de inmediato y no se añaden librerías de animación.

### Bloques de contenido del inicio

- Tres secciones nuevas, editables y reordenables: `benefits` (“Diseño y desarrollo web con trato directo”), `process` (“Cómo desarrollamos tu proyecto web”) y `faq` (“Preguntas frecuentes sobre diseño y desarrollo web”).
- Cada elemento vive en `home_blocks` (sección, título, descripción, icono, orden y visibilidad) con recurso propio **Bloques del inicio** en el CMS, filtro por sección y orden por arrastre.
- Las ventajas permiten elegir un icono distinto por tarjeta desde el CMS (conversación, código, estructura, etapas, seguridad, etc.). Las tarjetas usan fondo degradado del color de acento, borde e icono sólido para separarse del fondo de la sección.
- Una sección sin bloques visibles no se renderiza; si se desactiva en **Secciones del inicio**, tampoco aparecen sus bloques.
- El acordeón de preguntas usa `<details>` nativo, sin JavaScript adicional, y el texto se escapa como el resto del CMS.
- Contenido inicial sembrado como borrador editable: 5 ventajas (con iconos propios), 5 etapas y 6 preguntas. No incluye métricas, clientes ni testimonios.
- Títulos y subtítulos de cada sección se cambian en **Secciones del inicio**; los elementos, en **Bloques del inicio**. Nada requiere tocar código.

### Cotizador

- Formulario público en `/cotizar`; `/contacto` redirige al cotizador para no duplicar contenido.
- Campos: nombre, correo, teléfono/WhatsApp, empresa, tipo de proyecto, presupuesto estimado, descripción y consentimiento de datos.
- Validación en servidor, protección CSRF, honeypot y límite de 10 envíos por minuto por IP. No se usa CAPTCHA de terceros.
- Cada solicitud se guarda en `quote_requests` y se consulta en **Solicitudes → Cotizaciones** del panel. Allí se ve el mensaje completo, se cambia el estado (nueva, contactada, cerrada) y se añaden notas internas; los datos originales no se editan.
- Si `QUOTE_NOTIFICATION_EMAIL` está definido, se envía un aviso interno con los datos de la solicitud y un enlace al panel. El correo se intenta **después** de guardar: si falla, la solicitud permanece, se registra el error y la persona recibe igualmente la confirmación. En local no hay SMTP (`MAIL_MAILER=log`); el SMTP y el destinatario se configuran en el hosting.
- Textos de la página (título, introducción, nota lateral y confirmación) se editan en **Identidad y sitio → Inicio → Cotizador**.

### Proyectos (portafolio)

- Listado público en `/proyectos` con filtro por categoría (`?categoria=slug`), paginación de 9 elementos y estado vacío explícito.
- Detalle en `/proyectos/{slug}` con captura, categoría, resumen, descripción tomada del sitio, ficha rápida, enlace externo y proyectos relacionados.
- Los proyectos solo se publican cuando `status = published` y `published_at` no es futuro; los borradores devuelven 404.
- El inicio muestra hasta ocho proyectos publicados en un carrusel horizontal con desplazamiento suave, botones anterior/siguiente, ajuste por tarjeta y autoplay de 5 segundos con botón de pausa/reanudar. El avance se detiene al pasar el cursor, al enfocar un control, al ocultarse la pestaña y cuando el sistema pide movimiento reducido. Los tres primeros destacados alimentan el JSON-LD; el resto queda disponible al desplazar y en el portafolio completo.
- Categorías y proyectos editables en **Contenido → Categorías de proyectos** y **Contenido → Proyectos**: título, slug, categoría, resumen, descripción, captura desde multimedia, sitio web, estado, fecha, destacado, orden, cliente con permiso explícito y SEO.
- `problem`, `solution`, `scope`, `results` y `technologies` son opcionales y quedan vacíos: no hay información verificada para completarlos.
- Contenido inicial sembrado con 11 sitios revisados y activos: Hotel Malibú, Festy, CODECTI Córdoba, VisitsSucre, CODECTI Sucre, Jahir Pérez, Congresos Edutlán, ANEICCUS, Bachué, Festival Porro Jazz e I.E. Técnico Agropecuario La Gallera. Las descripciones se tomaron del propio sitio; no se afirman tecnologías, clientes, métricas ni resultados. Los 11 enlaces respondieron 200 en la verificación del 2026-12-17.
- Las capturas se importaron a la biblioteca multimedia (`media`) como archivos privados con variantes WebP; no se enlazan desde `public/`.
- Los sitios inactivos no se incluyen en el portafolio. `aportapaz.com` queda fuera mientras no esté activo y no se considera un pendiente de incorporación.

### Servicios

- Catálogo público en `/servicios` con filtro por categoría (`?categoria=slug`), paginación de 9 elementos y estado vacío explícito.
- Detalle en `/servicios/{slug}` con resumen, descripción, beneficios, alcance, tecnologías, ficha rápida y servicios relacionados.
- Los servicios solo se publican cuando `status = published` y `published_at` no es futuro; los borradores devuelven 404.
- El inicio muestra hasta tres servicios destacados (`is_featured`) y enlaza al catálogo completo.
- Categorías y servicios editables en **Contenido → Categorías de servicios** y **Contenido → Servicios**: título, slug, categoría, resumen, descripción, beneficios, alcance, tecnologías, imagen opcional, CTA externo opcional, estado, fecha, destacado, orden y SEO.
- Contenido inicial sembrado con 6 servicios y 3 categorías coherentes con lo que el sitio ya declara: sitios web corporativos, tiendas en línea, aplicaciones a medida, rediseño, mantenimiento y optimización técnica. No incluye precios, clientes, métricas ni resultados.
- El botón principal de cada servicio lleva al cotizador. El enlace externo (`cta_url`) es opcional y solo se muestra si está configurado.
- Los servicios sin imagen usan un encabezado compacto con icono y categoría; no se reservan bloques de imagen vacíos.
- Las tarjetas de servicio del inicio y del catálogo alternan fondo sólido del color de acento (texto blanco) y fondo blanco (texto oscuro). La tarjeta sólida usa `accent-600` y mantiene contraste AA; el patrón se repite por índice, así que siempre alterna sin depender de las imágenes.

### Páginas dinámicas

- Páginas propias editables en **Contenido → Páginas**: título, slug, resumen, estado, fecha de publicación y SEO.
- Los bloques de contenido se gestionan dentro de cada página en **Bloques de contenido** y se ordenan por arrastre.
- Tipos de bloque disponibles: texto, lista, imagen, columnas, destacado, llamada a la acción, preguntas frecuentes y galería. El contenido se guarda como texto plano; no se permite HTML arbitrario desde el CMS.
- Los bloques de imagen y las galerías usan la biblioteca multimedia y su borrado queda bloqueado mientras estén en uso. Los bloques CTA solo renderizan el botón si el destino es una ruta interna (`/...`) o una URL HTTPS; se descartan destinos inseguros como `javascript:`. Las FAQ se renderizan con `details`/`summary` nativos, sin JavaScript adicional.
- Las páginas se publican con `status = published` y `published_at` nulo o pasado. Los borradores y las fechas futuras devuelven 404.
- La ruta pública usa el fallback de Laravel: solo resuelve URL que ninguna otra ruta reconoce. Así no puede tapar `/admin`, `/perfil`, `/servicios`, `/proyectos`, `/blog`, `/cotizar` ni `/media`.
- Los slugs reservados (`admin`, `perfil`, `servicios`, `proyectos`, `blog`, `cotizar`, `contacto`, `media`, entre otros) se rechazan tanto en el formulario como en el modelo.
- El detalle emite `WebPage` + `BreadcrumbList` en JSON-LD y respeta el `noindex` global mientras el sitio no sea indexable.
- No se sembraron páginas legales ni textos de relleno: el módulo queda listo para que el contenido real se cree y publique desde el CMS.

### Blog (E4)

- Listado público en `/blog` con paginación de 9 artículos, búsqueda por título/extracto/contenido, filtro por categoría (`?categoria=slug`) y por etiqueta (`?etiqueta=slug`). La búsqueda aplica `noindex, follow` para no indexar resultados internos.
- Detalle en `/blog/{slug}` con portada, categoría, autor, fecha, tiempo de lectura, etiquetas y hasta tres artículos relacionados (primero de la misma categoría y luego del resto).
- Los artículos solo se publican cuando `status = published` y `published_at` es nulo o pasado. Los borradores y las publicaciones programadas devuelven 404 y no aparecen en listados, búsqueda, relacionados ni inicio hasta que vence la fecha.
- El inicio muestra hasta tres artículos publicados en la sección `blog`; la sección se oculta si no hay artículos o si se desactiva en **Secciones del inicio**.
- Contenido editable en **Contenido → Artículos**, **Categorías del blog** y **Etiquetas**: título, slug, categoría, etiquetas, autor, extracto, cuerpo con editor enriquecido, portada desde multimedia, estado, fecha, destacado y SEO.
- El cuerpo del artículo pasa por una lista blanca de HTML al guardar y otra vez al renderizar (`App\Support\ContentSanitizer`, basado en `symfony/html-sanitizer`): se permiten párrafos, títulos, listas, citas, código, tablas y enlaces http/https/mailto; se eliminan scripts, iframes, formularios, imágenes embebidas, SVG y esquemas como `javascript:`. Los enlaces externos se fuerzan a HTTPS y reciben `rel="noopener noreferrer"`.
- Las imágenes dentro del cuerpo no se permiten: la portada se gestiona como `cover_media_id` y su borrado queda bloqueado mientras el artículo la use.
- El slug se normaliza con `Str::slug` y se rechazan slugs reservados (`admin`, `api`, `media`, `sitemap`, entre otros).
- El detalle emite `WebPage` + `BlogPosting` + `BreadcrumbList` en JSON-LD, con autor (`Person` o la marca), fechas, sección, palabras clave, imagen y tiempo de lectura. El listado emite `CollectionPage` + `ItemList` + `BreadcrumbList`.
- Contenido inicial: tres artículos publicados sobre IA, adaptados y contextualizados en español a partir de reportajes de BBC News (9 y 10 de diciembre de 2026) y WIRED (9 de diciembre de 2026). Cada texto enlaza a su fuente, identifica las citas traducidas y aclara que no reproduce el artículo original. No se inventaron autores: los artículos no tienen `author_id` y el JSON-LD usa la marca del sitio como `Organization`.
- Las portadas son ilustraciones editoriales originales (SVG rasterizado a JPG), no fotografías de prensa. Se guardan en `database/seeders/assets/blog/` y `BlogSeeder` las importa a la biblioteca multimedia con sus variantes WebP y créditos.
- `BlogSeeder` es idempotente: crea la categoría **Inteligencia artificial**, nueve etiquetas y los tres artículos solo si no existen por slug; no sobrescribe ediciones hechas en el panel. Se ejecuta con `php artisan db:seed --class=BlogSeeder`.

### SEO y datos estructurados

- Título, descripción, canonical, Open Graph, Twitter Card y `hreflang` `es-CO`/`x-default` en el layout público.
- Copy por defecto orientado a intención de búsqueda real: “Diseño y desarrollo web a medida”, Laravel/Tailwind/Filament, accesibilidad y administración de contenido. No incluye métricas, clientes ni resultados inventados.
- JSON-LD generado solo con datos del CMS: `ProfessionalService` + `WebSite` + `FAQPage` + `ItemList` de servicios y proyectos destacados en el inicio; `ContactPage` + `BreadcrumbList` en el cotizador; `Person` + `ProfilePage` en el perfil publicado; `CollectionPage` + `ItemList` + `BreadcrumbList` en los listados de proyectos, servicios y blog; `WebPage` + `CreativeWork` + `BreadcrumbList` en el detalle de proyecto, `WebPage` + `Service` + `BreadcrumbList` en el detalle de servicio, `WebPage` + `BlogPosting` + `BreadcrumbList` en el detalle de artículo y `WebPage` + `BreadcrumbList` en las páginas dinámicas.
- La búsqueda del blog se marca `noindex, follow` porque los resultados internos no aportan valor de indexación y pueden duplicar el listado principal.
- El FAQPage se emite únicamente cuando la sección FAQ está visible y tiene preguntas con respuesta.
- `noindex, nofollow` global mientras `indexable` esté desactivado; el perfil no publicado usa `noindex, follow`. La optimización está lista, pero la indexación sigue apagada hasta revisar el contenido real.
- `/robots.txt` se genera desde la aplicación según `indexable`. Con la indexación apagada responde `Disallow: /`; al activarla permite el rastreo, bloquea `/admin`, `/login`, `/livewire` y las búsquedas/filtros (`?buscar=`, `?categoria=`, `?etiqueta=`) y declara el sitemap. El `robots.txt` estático de `public/` se eliminó para que la regla sea siempre la del CMS.
- `/sitemap.xml` incluye solo URLs canónicas publicadas: inicio, perfil y estudios cuando el perfil es visible, listados y detalles de servicios, proyectos y blog, páginas dinámicas publicadas y el cotizador. Excluye borradores, programados, búsquedas, filtros y el panel. Cada URL lleva `lastmod` real tomado de `updated_at`.
- Las redirecciones viven en la tabla `redirects` y se administran en **Configuración → Redirecciones** (solo administradores). Se aplican únicamente cuando la URL responde 404, de modo que nunca tapan una ruta activa; solo aceptan destinos internos, descartan cadenas y rechazan bucles. Al cambiar el slug de contenido publicado se crea automáticamente un 301 desde la URL anterior.
- Todo contenido nuevo se redacta con SEO desde el origen: `seo_title` de 50–60 caracteres (palabra clave al inicio) y `seo_description` de 140–160 caracteres que resuma el valor sin repetir el título. Los campos muestran esa recomendación en el panel; los artículos y el proyecto nuevos ya cumplen esas medidas.
- Cada artículo mantiene un solo `h1` (el título), secciones `h2` cada dos o cuatro párrafos, enlaces internos o fuentes autorizadas, un `alt` descriptivo en la portada y un slug corto con la keyword. Los datos estructurados, canonical y Open Graph se generan desde el CMS.
- Todo lo visible en el front se edita y se despublica desde Filament: artículos y proyectos con estado borrador/publicado, servicios y páginas con estado, perfil con `is_published`, y secciones, bloques, menús y categorías con visibilidad. No se añade contenido editorial nuevo directamente en Blade.
- Lighthouse del inicio, `/cotizar`, `/proyectos`, `/servicios` y sus detalles: **Accesibilidad 100, Buenas prácticas 100, SEO 100**.

### Privacidad, cookies y CSP (E5)

- Aviso de consentimiento común a todo el sitio (`x-site.cookie-banner`): aceptar todas, solo necesarias o preferencias por categoría. La decisión se guarda 180 días en la cookie `cookie_consent` y puede cambiarse desde «Preferencias de cookies» en el pie. Al abrirlo desde el pie se muestran las preferencias y el foco pasa al primer control disponible.
- La analítica GA4 (`config/analytics.php`) y AdSense se cargan **solo después** del consentimiento correspondiente. Mientras no haya servicios opcionales configurados, el aviso no aparece y solo se usan cookies necesarias.
- La retirada del consentimiento de analítica activa `ga-disable-*` en la misma página; en la siguiente visita los scripts opcionales ya no se solicitan.
- Páginas legales creadas como **borrador** mediante `LegalPageSeeder` (idempotente): privacidad, cookies y términos, con bloques editables y SEO de 50-60/140-160 caracteres. Se enlazan desde el pie solo al publicarlas; el formulario de cotización enlaza la política de privacidad cuando está publicada. Los textos se ajustaron al funcionamiento real: campos del cotizador (incluidos empresa y presupuesto opcionales), ausencia de campo «asunto» y duración de `XSRF-TOKEN` igual a la sesión.
- CSP en las páginas públicas desde `SecurityHeaders`: `default-src 'self'`, `object-src 'none'`, `frame-ancestors 'self'`, `base-uri 'self'`, `form-action 'self'` y orígenes de Google solo si la analítica o AdSense están habilitados. El panel y Livewire quedan excluidos. `CSP_REPORT_ONLY=true` permite observar antes de aplicar.
- Todos los scripts en línea y los assets de Vite llevan un nonce por petición (`Vite::useCspNonce()`). `'unsafe-eval'` se mantiene porque Alpine lo requiere para evaluar sus expresiones.
- Validado en navegador real (Chromium) con CSP activa en inicio, blog, artículo, proyecto, servicio, perfil, cotizador y 404: sin errores de CSP en consola y con los botones funcionando (aviso de cookies: solo necesarias, aceptar todas, guardar preferencias, reabrir desde el pie y Escape; menú móvil; carrusel de proyectos). El defecto detectado —Alpine bloqueado por la CSP anterior— quedó corregido con los nonces y `'unsafe-eval'`.

### Google AdSense (preparado, desactivado)

- Configuración por entorno en `config/adsense.php`: `ADSENSE_ENABLED`, `ADSENSE_CLIENT` y `ADSENSE_AUTO_ADS`.
- La meta de verificación solo se inyecta si `ADSENSE_ENABLED=true` y hay un ID válido; `/ads.txt` responde 404 mientras esté desactivado. El script externo lo carga el navegador después del consentimiento de publicidad.
- No se incluyen bloques de anuncios en el contenido porque todavía no hay contenido indexable ni aprobación. La activación requiere contenido real, sitio indexable, páginas legales publicadas y CSP validada en un navegador real.
- El ID de editor no se guarda en el CMS: es infraestructura y se define en `.env`.

### Multimedia

- Biblioteca reutilizable (`media`) con UUID como clave pública, original + variantes WebP (320/640/960) generadas con GD.
- Formatos permitidos: JPG, PNG, WebP y PDF; validación de MIME real con `fileinfo`, no solo extensión.
- Límites: imágenes hasta 5 MB; documentos PDF hasta 10 MB. Se rechazan SVG y contenido ejecutable camuflado.
- Servicio de archivos mediante `MediaController` en `/media/{uuid}/{variant?}`: los archivos privados no se exponen directamente desde `public/`.
- Imágenes con caché `public, max-age=31536000, immutable`, `nosniff` y disposición inline.
- PDFs servidos como `attachment` con `X-Robots-Tag: noindex, nofollow`.
- Eliminación bloqueada cuando el archivo está referenciado por configuración, perfil, proyecto, servicio, página o portada de artículo.
- Logotipo de marca importado y asignado a los fondos claro y oscuro.
- Capturas de los 11 proyectos importadas como archivos privados con sus variantes WebP.

### Accesibilidad, SEO y pruebas

- Lighthouse sobre el inicio público (navegador real, build de producción): **Accesibilidad 100, Buenas prácticas 100, SEO 100**.
- Lighthouse sobre `/cotizar`: **Accesibilidad 100, Buenas prácticas 100, SEO 100**.
- Lighthouse sobre `/proyectos`, el detalle de proyecto y el filtro por categoría: **Accesibilidad 100, Buenas prácticas 100, SEO 100**.
- Lighthouse sobre `/servicios`, el detalle de servicio y el filtro por categoría: **Accesibilidad 100, Buenas prácticas 100, SEO 100**.
- Panel de administración: **Accesibilidad 100** tras ajustar el tono 600 del color primario para contraste AA.
- `noindex, nofollow` global mientras `indexable` esté desactivado; `noindex, follow` en el perfil no publicado.
- Pruebas automatizadas: **115 pruebas, 492 aserciones, todas pasando**.

## Pruebas ejecutadas

```powershell
php artisan test
```

Resultado real: `Tests: 115 passed (492 assertions)`.

Cobertura actual:

- Rutas públicas, 404 personalizado, cabeceras de seguridad y ausencia de registro público.
- Redirección de invitados, login Filament, acceso admin/editor y detección de rol.
- Apertura de recursos del CMS por editores y restricción de configuración a administradores.
- Guardado de identidad desde Livewire y persistencia en `site_settings`.
- Inicio y perfil alimentados por el CMS, escape de XSS, visibilidad de secciones y cambio de `robots`.
- Bloques del inicio: render por sección, visibilidad individual, icono configurable en ventajas, ocultamiento de secciones sin bloques y escape de XSS en preguntas y respuestas.
- Cotizador: formulario público, validación, consentimiento, honeypot, almacenamiento, notificación interna con destinatario configurable, persistencia aunque falle el correo, contenido del aviso, redirección de `/contacto` y gestión de estado/notas en el panel.
- Proyectos: listado público solo de publicados, detalle, 404 de borradores, filtro por categoría, carrusel horizontal de publicados en el inicio con autoplay y control de pausa, exclusión de borradores en el carrusel, escape de XSS, datos estructurados y bloqueo de borrado de la captura en uso.
- Servicios: listado público solo de publicados, detalle con beneficios y alcance, 404 de borradores, filtro por categoría, destacados en el inicio, escape de XSS, `Service` en JSON-LD y bloqueo de borrado de la imagen en uso.
- Páginas dinámicas: publicación condicionada, 404 de borradores y fechas futuras, render de bloques en orden, bloques ocultos, bloques de columnas, FAQ y galería, escape de XSS, descarte de CTA inseguros, slugs reservados, ausencia de colisiones con rutas existentes, creación de bloques desde Livewire y bloqueo de borrado de la imagen en uso.
- Blog: listado solo de publicados, 404 de borradores y programados antes de su fecha, publicación al vencer la fecha, filtros por categoría y etiqueta, búsqueda con `noindex`, sanitización del HTML al guardar y al renderizar, rechazo de slugs reservados, artículos recientes en el inicio y relacionados por categoría.
- AdSense: apagado por defecto, carga solo tras el consentimiento de publicidad, validación del ID de editor y publicación de `ads.txt` solo con configuración válida.
- Privacidad y cookies: aviso de consentimiento, preferencias desde el pie, scripts opcionales fuera del HTML inicial, páginas legales enlazadas solo al publicarse y enlace a la política desde el cotizador.
- CSP: cabecera en páginas públicas, orígenes de Google condicionados a la configuración, nonce en los scripts en línea y en los assets de Vite, exclusión del panel y desactivación por entorno.
- SEO: datos estructurados de inicio, cotizador y perfil publicado; canonical del cotizador.
- Sitemap y robots: solo URLs publicadas y canónicas en `/sitemap.xml`, exclusión de borradores y búsquedas, XML válido, `robots.txt` bloqueado o abierto según `indexable` y sitemap declarado al activar la indexación.
- Redirecciones: 301 aplicada solo a URLs inexistentes, prioridad de las rutas activas, normalización de rutas, rechazo de destinos externos y de bucles, aplanado de cadenas, 404 para redirecciones inactivas, creación automática al cambiar el slug y acceso restringido a administradores.
- Validación de MIME/tamaño, variantes WebP, cabeceras de imágenes y PDFs, acceso a multimedia privada y bloqueo de borrado en uso.
- Publicación condicionada del perfil y ocultamiento de datos no públicos.

## Bloqueos y limitaciones

- **MySQL no está instalado** en el equipo local. Todo el desarrollo local usa SQLite; MySQL queda documentado como destino de producción.
- **Contenido real del perfil, portafolio y servicios**: el perfil publica solo la trayectoria profesional verificada de la hoja de vida; el portafolio publica 11 sitios revisados y el catálogo publica 6 servicios. Faltan la foto profesional y la decisión sobre publicar el CV descargable. Clientes, testimonios y métricas siguen sin contenido; no se inventan.
- **`aportapaz.com` no está activo**: se mantiene fuera del portafolio mientras no responda y su contenido pueda revisarse. No se incluyen sitios inactivos.
- **Datos de contacto de ejemplo** (`contacto@ejemplo.com`, `+57 300 000 0000`, WhatsApp `573000000000`): son marcadores visibles en el pie y en el cotizador hasta que se reemplacen por los datos reales desde `Identidad`.
- **Cotizador sin SMTP local**: la solicitud y la confirmación funcionan, y la notificación interna ya está implementada. El envío real se activa en el hosting al configurar SMTP y `QUOTE_NOTIFICATION_EMAIL`; si el correo falla, la solicitud se conserva.
- **AdSense desactivado**: falta aprobación de Google y contenido indexable. El consentimiento y la CSP ya están implementados; el código queda preparado, no activo.
- **Cuenta administradora local creada** (`admin@portal.test`) solo para pruebas. La contraseña no se versiona y debe cambiarse; el MFA es opcional en local y se configurará al reactivar la exigencia.
- **Assets del frontend compilados** con `npm run build`. `public/build` está excluido del repositorio; para desarrollo usar `npm run dev`.
- **Servidor local verificado** en `http://127.0.0.1:8000`.
- **MFA desactivado temporalmente en local** por petición del usuario. En producción/staging sigue siendo obligatorio; debe validarse el flujo y reactivarse antes de desplegar.
- **CSP aplicada en páginas públicas** con nonces por petición y `'unsafe-eval'` para Alpine. La revisión de la CSP del panel Filament y la posible migración de Alpine al build CSP quedan pendientes antes de producción.
- El correo local usa `MAIL_MAILER=log`; el SMTP, el remitente y `QUOTE_NOTIFICATION_EMAIL` se configuran en el hosting después de subir el proyecto.
- El blog publica tres adaptaciones de noticias con atribución y enlace a la fuente. Antes de activar la indexación hay que revisar los textos, confirmar que los enlaces siguen vigentes y definir una política editorial para futuras adaptaciones.
- Las páginas legales están redactadas y cargadas como **borrador**. Publicarlas requiere revisión legal y confirmar el responsable del tratamiento y los canales de contacto reales; mientras tanto no se enlazan desde el pie.
- Las capturas del portafolio son imágenes estáticas tomadas el 2026-12-03; si un sitio cambia, la captura debe reemplazarse desde **Proyectos**.

## Próximos pasos (no iniciados)

1. Revisar el contenido del blog y del resto del sitio antes de activar `indexable`; después declarar el sitemap en Search Console.
2. Revisar legalmente y publicar las páginas de privacidad, cookies y términos; confirmar el responsable del tratamiento y los datos de contacto reales.
3. Validar el flujo MFA en navegador y reactivar su obligatoriedad antes de producción.
4. Revisar la CSP en el panel Filament antes de producción, decidir si se activa GA4 y, si se requiere, migrar Alpine al build CSP para retirar `'unsafe-eval'`.
5. Al subir al hosting: configurar SMTP, remitente y `QUOTE_NOTIFICATION_EMAIL`, verificar el aviso de cotizaciones y el resto de variables de entorno.
