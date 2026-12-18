# Decisiones técnicas

## Plataforma

- **Laravel 12.75.0 / PHP 8.4.28**: versión con soporte de seguridad y compatible con las dependencias elegidas. Dependencias fijadas con `composer.lock`.
- **Filament 5.12.4** para el CMS en `/admin`. Se descartó fijar `5.0.0` porque Composer lo bloqueó por avisos de seguridad; se instaló la versión estable actual. Se verificó compatibilidad con Laravel 12 y PHP 8.4.
- **Tailwind CSS 4 + Vite 7 + Alpine.js 3** para el frontend público. Alpine se usa solo para el menú móvil y los selectores del CMS; no se añade JavaScript innecesario.
- **SQLite en local** porque no hay servicio MySQL instalado. **MySQL/MariaDB es el destino de producción**; no se sustituye el requisito de forma silenciosa. La configuración de ejemplo incluye el bloque MySQL comentado.
- **Livewire** se usa a través de Filament. No se añaden componentes Livewire propios mientras Blade + Alpine resuelvan la necesidad.

## Seguridad y roles

- Campo `users.role` con enum `App\Enums\UserRole` (`admin`, `editor`) en lugar de instalar un paquete de roles. Los permisos se gestionan con gates/policies; se migrará a permisos granulares si la matriz lo exige.
- `admin` y `editor` acceden al panel; solo `admin` puede gestionar usuarios y configuración sensible (`manageUsers`, `manageSettings`).
- En E2, los editores pueden gestionar perfil, multimedia, menús, redes sociales y secciones del inicio. La identidad y el SEO global quedan restringidos a administradores mediante `ManageSite::canAccess()`.
- **MFA** con `Filament\Auth\MultiFactor\App\AppAuthentication` y códigos de recuperación. Los secretos se cifran con el cast `encrypted` de Filament. Es **obligatorio fuera de `local`/`testing`**; en local se desactivó temporalmente la exigencia por petición del usuario, manteniéndolo disponible como opción. Debe reactivarse antes de cualquier despliegue.
- **Sin registro público** ni cuentas demo. La primera cuenta se crea con `php artisan app:create-admin`.
- Contraseñas mínimas de 12 caracteres al crear administradores.
- Sesiones con `HttpOnly`, `SameSite=Lax`, cifrado de sesión en producción y `Secure` obligatorio bajo HTTPS.
- Cabeceras de seguridad globales mediante `App\Http\Middleware\SecurityHeaders`, incluida una **CSP** en las páginas públicas. El panel y Livewire quedan fuera hasta revisar sus scripts; `CSP_ENABLED` y `CSP_REPORT_ONLY` permiten desactivarla u observar bloqueos. La política usa `default-src 'self'`, `object-src 'none'`, `frame-ancestors 'self'`, `base-uri 'self'` y `form-action 'self'`, y añade los orígenes de Google solo cuando la analítica o AdSense están configurados. Los scripts en línea (JSON-LD, detección de movimiento reducido y configuración de consentimiento) y los assets de Vite llevan un **nonce por petición** generado con `Vite::useCspNonce()`. Se mantiene `'unsafe-eval'` porque Alpine evalúa sus expresiones con `AsyncFunction`; los estilos en línea siguen permitidos por los estilos críticos. Todo `<script>` en línea nuevo en una vista pública debe incluir `nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}"`. Retirar `'unsafe-eval'` exigiría migrar Alpine al build CSP.
- Enlaces externos (menús, redes, credenciales y CV) solo se aceptan con **HTTPS**. Las URL externas se abren con `rel="noopener noreferrer"`.

## Contenido y diseño

- `config/site.php` conserva únicamente valores de respaldo de la identidad. La fuente de verdad es `site_settings`, administrable desde Filament.
- **No se publican datos profesionales inventados.** El sitio se identifica como placeholder y permanece en `noindex, nofollow` mientras `indexable` esté desactivado.
- Diseño Clean Design de la matriz: blanco, gris claro, azul pizarra y acento configurable; tarjetas discretas, sin animaciones excesivas ni sliders pesados. El portafolio del inicio usa desplazamiento horizontal nativo con `scroll-snap`, botones, autoplay de 5 segundos y transiciones suaves.
- **Tipografía Nunito**: autoalojada en el portal con `@fontsource-variable/nunito` (variable, vía Vite, sin CDN externa). El panel de Filament la carga con `->font('Nunito')` mediante Bunny Fonts.
- El componente de iconos propio se movió a `resources/views/components/ui/icon.blade.php` (`x-ui.icon`) porque Filament registra `x-icon` mediante Blade Icons y producía un error 500.

### Configuración del sitio (`site_settings`)

- Almacenamiento clave/valor JSON con **lista blanca** en `App\Support\SiteSettings::DEFAULTS`. Cualquier clave ajena se ignora al guardar y al leer.
- Caché `site.settings` renovada al guardar. Si la tabla no existe, se devuelven los valores por defecto sin romper el arranque.
- Los campos de imagen guardan **IDs de `media`**, no rutas, para conservar integridad y bloquear el borrado de archivos en uso.

### Paleta de acento

- Presets `teal`, `blue`, `indigo`, `slate` y `rose`. Cada paleta define tonos 50, 100, 200, 600 y 700 comprobados para contraste AA sobre fondo blanco.
- El tono 600 se usa en botones y enlaces principales; el 700 en texto sobre superficies claras y estados hover.
- `teal` con `#0f766e` es el valor por defecto; sustituye al azul inicial tras la comprobación de contraste.
- El color primario del panel de Filament se ajustó a `#0f766e` (tono 600) para que el texto blanco de los botones cumpla AA. Lighthouse del panel: accesibilidad 100.

### Multimedia

- Biblioteca **reutilizable y privada**: los archivos se guardan en el disco `local` (`storage/app/private`) y **no** se enlazan desde `public/`.
- `App\Http\Controllers\MediaController` sirve originales y variantes por UUID. Esto permite controlar autorización de archivos privados, cabeceras y borrado sin exponer el almacenamiento.
- Validación con `fileinfo` sobre el MIME real, no por extensión. Se rechazan SVG y archivos ejecutables camuflados.
- Variantes WebP 320/640/960 generadas con GD al subir. Si GD/WebP no está disponible, se conserva el original y la vista usa la ruta compatible.
- Los archivos en uso por `site_settings`, `profiles`, `projects`, `services` o `page_blocks` **no se pueden eliminar**; el modelo lanza `ValidationException` y el CMS muestra el error.
- Los PDFs se sirven como `attachment` y con `X-Robots-Tag: noindex, nofollow`. Las imágenes usan caché inmutable de un año.
- El logotipo de G.A. WEB LAB se importó a la biblioteca (PNG con márgenes recortados) y se asignó a los fondos claro y oscuro.

### Navegación y redes

- Menús `header` y `footer` con dos niveles máximo. Los elementos de tipo ruta solo admiten nombres de `config('site.menu_routes')`; los de tipo URL exigen HTTPS.
- Los iconos sociales se limitan al enum `SocialIcon`, evitando inyección de clases o HTML desde el CMS.
- Las listas visibles se ordenan por `sort_order` y se filtran por `is_visible`.

### Perfil y secciones del inicio

- Perfil **singleton**: el CMS crea el registro al entrar si no existe y redirige a edición.
- Educación, experiencia, certificaciones y habilidades viven en tablas separadas con orden y visibilidad propios; no se serializan en un JSON difícil de consultar.
- El perfil solo se considera público cuando `is_published` es verdadero y existen nombre, titular y biografía. En caso contrario se muestra un estado vacío y se sirve con `noindex, follow`.
- Las secciones del inicio se activan, desactivan y reordenan desde el CMS. **Las secciones vacías se ocultan** (por ejemplo, perfil no publicado o módulos de E3/E4 aún inexistentes).
- Las listas repetibles del inicio (ventajas, etapas del proceso y preguntas frecuentes) viven en `home_blocks`, una tabla con sección, orden y visibilidad. Así se reutiliza el patrón de las secciones y no se serializa contenido en JSON.
- El acordeón de preguntas usa `<details>/<summary>` nativo, sin JavaScript ni librerías nuevas; el estado abierto lo controla el navegador y el texto se escapa como el resto del CMS.
- El contenido inicial de esos bloques es un **borrador editable** con afirmaciones verificables del servicio; no incluye métricas, clientes, testimonios ni resultados inventados.
- El orden de las secciones se define en `home_sections.sort_order`; los bloques se ordenan dentro de su sección con `home_blocks.sort_order`.
- Cada bloque guarda un `icon` de una lista cerrada (`HomeBlock::ICON_OPTIONS`). El CMS solo permite esos nombres y la vista los resuelve con `x-ui.icon`, sin SVG ni HTML arbitrario. Las ventajas usan iconos distintos para conversación, código, estructura, etapas y seguridad.
- Las fechas se almacenan en UTC y se presentan en `America/Bogota` en las vistas.
- La formación admite `started_on` nulo porque una hoja de vida suele indicar solo el año de grado; la vista muestra un único año cuando no hay fecha de inicio y el orden usa `COALESCE(ended_on, started_on)`.
- Las certificaciones se ordenan por fecha de emisión y luego por orden manual; sin fecha quedan al final.
- La formación y las certificaciones tienen `is_featured` para separar los estudios que respaldan directamente los servicios de los que solo completan la hoja de vida. El perfil público muestra los destacados y enlaza a `/perfil/estudios` con el listado completo, servido con `noindex, follow` para no competir con `/perfil` en buscadores.
- La página de estudios se crea solo si el perfil es público; si el perfil está en borrador responde 404 y no expone datos. Cuando no hay ningún estudio destacado se muestran todos en el perfil, de modo que marcar la casilla es opcional y nunca deja la sección vacía.
- Las secciones del inicio alternan superficies blancas y teñidas con el color de acento para separar bloques sin introducir colores ajenos a la identidad. La asignación se calcula según el orden de las secciones que realmente se renderizan, no con un mapa fijo, para que ocultar o reordenar secciones no rompa el ritmo.
- La sección de preguntas frecuentes se distingue con una superficie `accent-100` en lugar de la alternancia blanca/`accent-50`, para separar el bloque de dudas del portafolio sin salir de la paleta.
- La aparición de las secciones bajo la portada se hace con una transición de opacidad y desplazamiento sobre el contenido interior, no sobre el fondo, mediante `IntersectionObserver`. El estado inicial se activa con `reveal-ready` desde el `<head>` para evitar destellos; `prefers-reduced-motion` desactiva la animación y sin JavaScript el contenido queda visible. No se añaden librerías de animación.
- Los datos de contacto del sitio (`email`, `phone`, `whatsapp`) se cargan como marcadores de ejemplo y se reemplazan desde `Identidad`; no se publican datos personales sin confirmación explícita (por ejemplo, número de documento).
- El perfil publica únicamente la información profesional verificada de la hoja de vida y sus anexos: formación, experiencia, certificaciones y habilidades. Se excluyen documento, fecha y lugar de nacimiento, dirección, teléfonos, correo personal, estado civil y los empleos ajenos a los servicios ofrecidos.
- Las certificaciones muestran emisor, fecha y horas solo cuando el CV o el diploma lo confirman; no se inventan credenciales, enlaces de verificación ni resultados.

### Cotizador

- El formulario vive en `/cotizar`; `/contacto` redirige con `301` al cotizador para conservar enlaces y evitar contenido duplicado.
- Los envíos se guardan en `quote_requests`, no se envían por correo todavía. La persona ve una confirmación y el equipo revisa la solicitud en **Solicitudes → Cotizaciones**.
- Validación en servidor con mensajes en español, consentimiento obligatorio y `privacy_accepted_at` como evidencia. **No se guarda IP ni user-agent** para reducir datos personales.
- Antispam sin servicios externos: honeypot `website` (los envíos con valor se descartan silenciosamente) y `throttle:10,1` por IP.
- La solicitud se guarda **antes** de intentar la notificación. Si `QUOTE_NOTIFICATION_EMAIL` está definido, se envía un correo interno con los datos y un enlace al panel; si el envío falla, se registra el error sin incluir datos personales y la persona recibe igualmente la confirmación. El SMTP y el destinatario se configuran en el hosting; en local se usa `MAIL_MAILER=log`.
- Los datos originales de la solicitud no se editan en el panel; solo se cambia el estado (`pending`, `contacted`, `closed`) y se añaden notas internas. Esto preserva la evidencia de lo que la persona envió.
- Los textos editables del cotizador (título, introducción, nota y confirmación) viven en `site_settings` y se gestionan desde **Identidad y sitio**.

### Servicios

- `service_categories` y `services` repiten el patrón de proyectos: tablas propias, scope `published()`, filtro por categoría y 404 para borradores.
- El scope exige `status = published` y `published_at` nulo o pasado. Los servicios no publicados no aparecen en el catálogo, en el inicio ni en el detalle.
- El catálogo se sembró con 6 servicios y 3 categorías coherentes con la propuesta que el sitio ya declara (sitios, tiendas, aplicaciones, rediseño, mantenimiento y optimización). No se añadieron precios, clientes, testimonios, métricas ni resultados.
- `benefits` y `technologies` se guardan como listas JSON y se muestran solo si tienen valores. `scope` es texto opcional. Ninguno se rellena con datos no verificados.
- El botón principal del servicio siempre lleva al cotizador. `cta_label` y `cta_url` permiten un enlace externo opcional, validado como URL.
- La imagen es opcional. Si falta, la tarjeta y el detalle usan un encabezado compacto con icono y categoría en lugar de reservar un bloque de imagen vacío.
- Las tarjetas del inicio y del catálogo alternan superficie sólida con el color de acento (texto blanco) y superficie blanca (texto oscuro) para reforzar la identidad visual. La alternancia se calcula por índice de la lista y la tarjeta sólida usa `accent-600`, que mantiene contraste AA con texto blanco en todas las paletas disponibles.
- El JSON-LD del detalle usa `Service` con `provider` de la marca; no incluye precios ni valoraciones. El listado usa `CollectionPage` + `ItemList` + `BreadcrumbList`.
- La sección `services` del inicio solo se renderiza si hay servicios destacados visibles; el título y el subtítulo se editan en **Secciones del inicio**.

### Páginas dinámicas

- `pages` y `page_blocks` permiten crear páginas propias sin duplicar vistas ni lógica de publicación. La ruta pública se resuelve con `Route::fallback` después de todas las demás: una página nunca puede sustituir `/admin`, las secciones públicas ni `/media`.
- Los slugs reservados se validan en el formulario y en el modelo (`Page::isReservedSlug`). El modelo normaliza el slug con `Str::slug` y lanza `ValidationException` si coincide con una ruta del sistema.
- Los bloques se limitan a tipos controlados por el enum `PageBlockType` (texto, lista, imagen, columnas, destacado, CTA, FAQ y galería). El contenido es texto plano con `white-space: pre-line`; no se interpreta HTML ni se añade un editor WYSIWYG que amplíe la superficie de XSS. Las FAQ usan `details`/`summary` nativos y la galería reutiliza la biblioteca multimedia.
- Las imágenes de los bloques usan `media_id` y las galerías guardan una lista de IDs en `settings.media_ids`; ambos casos bloquean el borrado del archivo mientras estén en uso.
- Las CTA se validan en el panel y se vuelven a filtrar en la vista: solo se renderiza una ruta interna que empiece por `/` o una URL `https://`. Cualquier otro esquema se descarta.
- El scope `published()` y las reglas de fecha son equivalentes a proyectos y servicios. Los borradores no aparecen ni se pueden solicitar por URL.
- Las páginas legales (privacidad, cookies y términos) se cargan con `LegalPageSeeder` como **borrador**, no publicadas: el contenido jurídico debe revisarse y el responsable del tratamiento y los canales de contacto deben ser reales antes de enlazarlas. El pie solo muestra las que estén publicadas y el cotizador enlaza la política de privacidad cuando existe. El seeder es idempotente y no sobrescribe ediciones hechas en el CMS.

### Proyectos (portafolio)

- `project_categories` y `projects` son tablas propias, no un JSON dentro de otra entidad. Así se filtran, ordenan y publican por estado sin duplicar lógica.
- El scope `published()` exige `status = published` y `published_at` nulo o pasado. Los borradores devuelven 404 en el detalle y no aparecen en listados ni en el inicio.
- El filtro por categoría usa un parámetro de consulta (`?categoria=slug`) y responde 404 si la categoría no existe o no es visible. La paginación conserva el filtro con `withQueryString()`.
- La captura se guarda como `image_media_id` (no como ruta) para reutilizar la biblioteca, servir variantes WebP y bloquear su borrado mientras esté en uso.
- Las capturas se importan desde `database/seeders/assets/projects/` a `media` mediante un seeder idempotente; el sitio nunca enlaza archivos de `public/` directamente.
- El contenido inicial no incluye `problem`, `solution`, `scope`, `results` ni `technologies`: no hay información verificada. Los campos quedan opcionales y la vista los omite si están vacíos.
- La descripción y el resumen se toman del sitio público revisado; no se atribuyen tecnologías, clientes, métricas ni resultados. `client_name` solo se muestra con `client_permission = true`.
- Solo se publican proyectos cuyo sitio esté **activo y verificable**: debe responder y mostrar su contenido real en la revisión. Los dominios caídos, en construcción, parkeados o con error no se incluyen en el portafolio, ni siquiera como borrador público. Si un sitio deja de estar activo, el proyecto se despublica.
- El inicio muestra hasta ocho proyectos publicados en un carrusel horizontal; los tres marcados como destacados alimentan el JSON-LD y el resto se puede recorrer con los botones o el desplazamiento nativo. El listado completo sigue en `/proyectos`.
- El carrusel avanza cada 5 segundos y vuelve al inicio al llegar al final. Se pausa al pasar el cursor, al enfocar un control o al ocultarse la pestaña; incluye un botón de pausa/reanudar y no se inicia si el sistema pide movimiento reducido (`prefers-reduced-motion`).
- El JSON-LD usa `CreativeWork` (no `SoftwareApplication`) para no afirmar que el proyecto es una aplicación ni describir tecnologías no verificadas.
- La paginación usa una vista propia en `resources/views/vendor/pagination/tailwind.blade.php` con el diseño del sitio y atributos ARIA válidos (los `span` deshabilitados ya no llevan `aria-label` sin rol).

### Blog

- `posts`, `post_categories`, `tags` y la pivote `post_tag` siguen el mismo patrón que proyectos y servicios: tablas propias, scope `published()`, filtros por consulta y 404 para borradores.
- La publicación programada se resuelve con `status = published` + `published_at` futuro; no se añade un estado `scheduled` que obligue a un job para cambiar de estado. El panel muestra "Programado" cuando corresponde y la vista vuelve a comprobar la visibilidad para no depender del listado.
- El cuerpo usa el editor enriquecido de Filament, pero el HTML nunca se confía: `App\Support\ContentSanitizer` aplica una lista blanca con `symfony/html-sanitizer` al guardar y otra vez al renderizar. Se eliminan scripts, iframes, formularios, SVG, imágenes embebidas y esquemas `javascript:`; los enlaces externos se fuerzan a HTTPS con `rel="noopener noreferrer"`.
- Las imágenes dentro del cuerpo no se permiten para no abrir una vía de XSS ni duplicar la gestión de multimedia. La portada se guarda como `cover_media_id`, se sirve con variantes WebP y bloquea el borrado del archivo mientras esté en uso.
- El autor es opcional: si el artículo tiene `author_id` se emite `Person` en JSON-LD; si no, se usa la marca del sitio como `Organization`. No se inventan autores.
- Los relacionados priorizan la misma categoría y completan con los artículos publicados más recientes. La búsqueda filtra por título, extracto y cuerpo, y se marca `noindex, follow` para no indexar resultados internos.
- La sección `blog` del inicio muestra hasta tres artículos publicados y se oculta si no hay contenido o si se desactiva en **Secciones del inicio**. No se sembraron artículos de ejemplo: el blog queda vacío hasta que exista contenido real revisado.
- El detalle emite `WebPage` + `BlogPosting` + `BreadcrumbList`; el listado, `CollectionPage` + `ItemList` + `BreadcrumbList`. El `BlogPosting` usa el extracto como descripción y omite campos vacíos.
- El contenido inicial del blog no es inventado ni copiado: son adaptaciones en español de reportajes verificados de BBC News y WIRED (diciembre de 2026). Cada artículo enlaza a la fuente original, marca las citas traducidas y aclara que no reproduce el texto íntegro. Las cifras se atribuyen a la publicación citada.
- Las portadas son ilustraciones editoriales originales creadas para el sitio, no fotografías de prensa. Se versionan en `database/seeders/assets/blog/` y se importan a `media` mediante `BlogSeeder`; los créditos indican que son ilustraciones originales.
- Los artículos adaptados no tienen autor persona: se deja `author_id` nulo para no atribuir a un profesional un texto que no escribió. La vista muestra «Redacción G.A. WEB LAB» y el JSON-LD usa la marca del sitio como `Organization`.

### AdSense y SEO

- AdSense se configura **por entorno** (`ADSENSE_ENABLED`, `ADSENSE_CLIENT`, `ADSENSE_AUTO_ADS`) y no desde el CMS: el ID de editor es infraestructura y no debe quedar en la base de datos editable.
- Desactivado por defecto. La meta de verificación solo se inyecta con `ADSENSE_ENABLED=true` y un ID válido; `/ads.txt` responde `404` mientras esté apagado. El script externo **no** se incluye en el HTML: lo carga el navegador después del consentimiento de publicidad.
- La analítica GA4 (`ANALYTICS_ENABLED`, `ANALYTICS_GA4_ID`) sigue el mismo criterio: configuración por entorno, apagada por defecto y carga solo con consentimiento. El consentimiento se guarda 180 días en `cookie_consent` y puede retirarse desde el pie; la retirada de analítica activa `ga-disable-*` en la misma página.
- No se publican bloques de anuncios hasta tener contenido real, aprobación de Google, páginas legales revisadas y CSP validada en un navegador real.
- Los datos estructurados se construyen solo con contenido del CMS: `ProfessionalService` + `WebSite` + `FAQPage` en el inicio, `ContactPage` + `BreadcrumbList` en el cotizador, `Person` + `ProfilePage` en el perfil publicado, `BlogPosting` + `BreadcrumbList` en los artículos y `WebPage` + `BreadcrumbList` en las páginas dinámicas. El `FAQPage` se omite si no hay preguntas con respuesta.
- La indexación permanece desactivada (`indexable = false`) hasta revisar el contenido real; los metadatos, canonical, `hreflang` y JSON-LD quedan listos para ese momento.
- `robots.txt` es dinámico y depende de `indexable`: con la indexación apagada responde `Disallow: /`; al activarla permite el rastreo, bloquea panel, autenticación, Livewire y búsquedas/filtros, y declara el sitemap. No se mantiene un `robots.txt` estático en `public/` para evitar reglas contradictorias.
- `/sitemap.xml` se genera en cada petición con solo URLs canónicas publicadas y `lastmod` real. No incluye borradores, programados, búsquedas, filtros ni el panel. El sitemap existe aunque la indexación esté apagada, para poder revisarlo antes de publicar.
- Las redirecciones se administran en **Configuración → Redirecciones** (solo administradores) y se resuelven únicamente sobre respuestas 404: una ruta activa siempre gana. Se aceptan solo destinos internos, se normalizan las rutas, se aplanan las cadenas y se rechazan los bucles. El cambio de slug de contenido publicado crea un 301 automático desde la URL anterior; los borradores no generan redirecciones.
- Todo contenido nuevo se redacta con SEO desde el origen: `seo_title` de 50–60 caracteres con la palabra clave al inicio y `seo_description` de 140–160 caracteres que resuma el valor sin repetir el título. Los campos del panel muestran esa recomendación; si faltan, la vista usa el título y el extracto como respaldo, pero no es el modo esperado para contenido nuevo.
- La estructura editorial es parte del SEO: un solo `h1`, secciones `h2` cada dos o cuatro párrafos, respuesta directa en el primer párrafo, enlaces internos o a fuentes autorizadas, `alt` descriptivo en la portada y slug corto. No se rellena con palabras clave ni se inventan datos para posicionar.
- Cuando el contenido es una adaptación de otro medio se enlaza la fuente, se marcan las citas traducidas y se evita reproducir el texto original; el valor SEO está en el contexto propio, no en copiar.
- **Gobernanza del contenido:** todo lo que se publica en el front se crea, edita y despublica desde Filament. Artículos y proyectos tienen estado borrador/publicado; servicios y páginas, estado; el perfil, `is_published`; secciones, bloques, menús y categorías, visibilidad. No se introduce contenido editorial nuevo directamente en Blade, para que pueda retirarse sin tocar código.

## Git y despliegue

- Repositorio remoto de GitHub, rama `main`.
- **Cuenta remota única: `multifinalidad-cmd`** (`https://github.com/multifinalidad-cmd/portal-profesional-laravel.git`). Verificado en la API de GitHub; el usuario `multifinalidad` no existe. Cualquier operación de `push`, `fetch`, PR o despliegue usa esa cuenta.
- Autenticación con Git Credential Manager y cuenta con permiso de escritura; no se almacenan tokens en el repositorio ni en el chat.
- `.env`, `vendor`, `node_modules`, `public/build` y las bases SQLite están excluidos por `.gitignore`.
- Identidad local de commits: `multifinalidad-cmd <364043379+multifinalidad-cmd@users.noreply.github.com>` (GitHub no expone nombre/correo públicos).

## Zona horaria

- Las fechas se almacenan en **UTC** (`config/app.php`).
- La presentación al usuario se hará en **America/Bogota** mediante formateo en vistas/servicios, sin alterar el almacenamiento.
