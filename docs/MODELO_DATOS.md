# Modelo de datos

## Implementado en E1

### `users`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `name` | string(255) | |
| `email` | string(255), único | |
| `email_verified_at` | timestamp nullable | |
| `password` | string(255) | Hash automático (`hashed`) |
| `role` | string(20), índice | `admin` o `editor`; por defecto `editor` |
| `app_authentication_secret` | text nullable | Secreto TOTP cifrado |
| `app_authentication_recovery_codes` | text nullable | Códigos cifrados (array) |
| `remember_token` | string(100) nullable | |
| `created_at`, `updated_at` | timestamp | UTC |

### Tablas del framework

`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`.

## Implementado en E2

### `site_settings`

Configuración del sitio como clave/valor JSON.

| Campo | Tipo | Notas |
|---|---|---|
| `key` | string(100), PK | Solo se aceptan claves de `SiteSettings::DEFAULTS` |
| `value` | json nullable | Booleanos, textos, IDs de multimedia o arrays simples |
| `created_at`, `updated_at` | timestamp | UTC |

El acceso se hace mediante `App\Support\SiteSettings`, que aplica valores por defecto, lista blanca y la caché `site.settings`.

### `media`

Biblioteca reutilizable de imágenes y documentos.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `uuid` | uuid, único | Clave pública usada en `/media/{uuid}` |
| `disk` | string(50) | `local`; en producción puede ser otro disco privado |
| `path` | string(255) | Ruta interna del original |
| `file_name` | string(255) | Nombre almacenado |
| `original_name` | string(255) | Nombre original mostrado en el CMS |
| `mime_type` | string(150), índice | MIME real detectado |
| `extension` | string(10) | |
| `size` | unsigned bigint | Bytes |
| `width`, `height` | unsigned int nullable | Solo imágenes |
| `title`, `alt`, `credits` | string nullable | Metadatos editoriales |
| `variants` | json nullable | Mapa ancho → ruta WebP (320/640/960) |
| `is_private` | boolean | Por defecto `false`; los archivos nunca se sirven desde `public/` |
| `created_by` | FK `users`, nullable | `nullOnDelete` |
| `created_at`, `updated_at` | timestamp | UTC |

### `profiles`

Perfil profesional único (singleton).

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `full_name` | string nullable | Obligatorio para publicar |
| `headline` | string nullable | Obligatorio para publicar |
| `bio` | text nullable | Obligatorio para publicar |
| `location`, `availability` | string nullable | |
| `photo_media_id` | FK `media`, nullable | `nullOnDelete` |
| `cv_media_id` | FK `media`, nullable | `nullOnDelete` |
| `is_published` | boolean | Por defecto `false` |
| `created_at`, `updated_at` | timestamp | UTC |

### `experiences`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `profile_id` | FK `profiles` | `cascadeOnDelete` |
| `role`, `organization` | string | |
| `location` | string nullable | |
| `description` | text nullable | |
| `started_on` | date | |
| `ended_on` | date nullable | |
| `is_current` | boolean | |
| `sort_order` | unsigned int | |
| `is_visible` | boolean | |
| `created_at`, `updated_at` | timestamp | UTC |

### `education`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `profile_id` | FK `profiles` | `cascadeOnDelete` |
| `institution`, `program` | string | |
| `description` | text nullable | |
| `started_on` | date nullable | Opcional: muchas hojas de vida solo indican el año de grado |
| `ended_on` | date nullable | |
| `sort_order` | unsigned int | |
| `is_visible` | boolean | |
| `is_featured` | boolean | Aparece en la página principal del perfil; el resto queda en `/perfil/estudios` |
| `created_at`, `updated_at` | timestamp | UTC |

### `certifications`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `profile_id` | FK `profiles` | `cascadeOnDelete` |
| `name`, `issuer` | string | |
| `description` | text nullable | |
| `issued_on`, `expires_on` | date nullable | |
| `credential_url` | string nullable | Solo HTTPS en la vista pública |
| `sort_order` | unsigned int | |
| `is_visible` | boolean | |
| `is_featured` | boolean | Aparece en la página principal del perfil; el resto queda en `/perfil/estudios` |
| `created_at`, `updated_at` | timestamp | UTC |

### `skills`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `profile_id` | FK `profiles` | `cascadeOnDelete` |
| `name` | string | |
| `category` | string nullable | Agrupa habilidades en el perfil |
| `sort_order` | unsigned int | |
| `is_visible` | boolean | |
| `created_at`, `updated_at` | timestamp | UTC |

### `menus`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `location` | string(20), único | `header` o `footer` |
| `name` | string | |
| `is_active` | boolean | |
| `created_at`, `updated_at` | timestamp | UTC |

### `menu_items`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `menu_id` | FK `menus` | `cascadeOnDelete` |
| `parent_id` | FK `menu_items`, nullable | Máximo dos niveles en la interfaz |
| `label` | string | |
| `type` | string(10) | `route` o `url` |
| `route_name` | string nullable | Debe existir en `config('site.menu_routes')` |
| `url` | string(2048) nullable | Solo HTTPS para enlaces externos |
| `target` | string(10) | `_self` o `_blank` |
| `sort_order` | unsigned int | |
| `is_visible` | boolean | |
| `created_at`, `updated_at` | timestamp | UTC |

### `social_links`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `label` | string | |
| `icon` | string(20) | Enum `SocialIcon` |
| `url` | string(2048) | Solo HTTPS |
| `sort_order` | unsigned int | |
| `is_visible` | boolean | |
| `created_at`, `updated_at` | timestamp | UTC |

### `home_sections`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `key` | string(50), único | `hero`, `profile`, `benefits`, `process`, `services`, `projects`, `faq`, `blog`, `contact` |
| `title`, `subtitle` | string nullable | Editables desde el CMS |
| `is_visible` | boolean | |
| `sort_order` | unsigned int | Orden de aparición |
| `created_at`, `updated_at` | timestamp | UTC |

La migración de E2 crea por defecto los menús de encabezado y pie con seis enlaces y las secciones base del inicio. La migración `000007` añade `benefits`, `process` y `faq`.

### `home_blocks`

Bloques repetibles de las secciones del inicio (ventajas, etapas del proceso y preguntas frecuentes).

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `section` | string(30) | `benefits`, `process`, `faq` (enum `HomeBlockSection`) |
| `title` | string(200) | Ventaja, nombre de etapa o pregunta |
| `description` | text nullable | Detalle o respuesta |
| `icon` | string(40) | Icono de la tarjeta; por defecto `spark`. Solo se usa en `benefits` |
| `sort_order` | unsigned int | Orden dentro de la sección |
| `is_visible` | boolean | |
| `created_at`, `updated_at` | timestamp | UTC |

Índice `(section, sort_order)`. `icon` se limita a las claves de `HomeBlock::ICON_OPTIONS` y se resuelve con `x-ui.icon`; no se guarda SVG. La migración siembra contenido inicial editable y asigna iconos a las cinco ventajas; las secciones sin bloques visibles no se renderizan.

### `quote_requests`

Solicitudes enviadas desde el formulario público `/cotizar`.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `name` | string(120) | Nombre de contacto |
| `email` | string(180) | Correo para responder |
| `phone` | string(40) nullable | Teléfono o WhatsApp, validado con caracteres permitidos |
| `company` | string(160) nullable | Empresa o marca |
| `project_type` | string(30) | Enum `ProjectType`: sitio, tienda, aplicación, rediseño, mantenimiento u otro |
| `budget` | string(80) nullable | Texto libre; no se imponen rangos |
| `message` | text | Descripción del proyecto |
| `status` | string(20) | Enum `QuoteStatus`: `pending`, `contacted`, `closed` |
| `internal_notes` | text nullable | Solo visibles en el panel |
| `privacy_accepted_at` | timestamp nullable | Evidencia del consentimiento; no se guarda IP |
| `created_at`, `updated_at` | timestamp | UTC |

Índice `(status, created_at)`. Los datos originales no se editan desde el panel; solo se gestionan estado y notas. No se almacenan IP ni user-agent para reducir datos personales.

## Implementado en E3 (proyectos)

### `project_categories`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `name` | string(120) | Nombre visible como filtro |
| `slug` | string(140), único | Parámetro `?categoria=` |
| `description` | string(300) nullable | |
| `sort_order` | unsigned int | Orden de los filtros |
| `is_visible` | boolean | Las no visibles no se listan ni se pueden filtrar |
| `created_at`, `updated_at` | timestamp | UTC |

### `projects`

Portafolio de sitios publicados.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `project_category_id` | FK `project_categories`, nullable | `nullOnDelete` |
| `title` | string(180) | |
| `slug` | string(200), único | Ruta `/proyectos/{slug}` |
| `summary` | string(300) | Tarjetas y meta description |
| `description` | text nullable | Texto tomado del sitio |
| `problem`, `solution`, `scope`, `results` | text nullable | Opcionales; vacíos si no hay dato verificado |
| `technologies` | json nullable | Lista opcional; no se rellena sin verificación |
| `website_url` | string(2048) nullable | Enlace externo HTTPS |
| `image_media_id` | FK `media`, nullable | `nullOnDelete`; captura del sitio |
| `client_name` | string(180) nullable | Solo se muestra con permiso |
| `client_permission` | boolean | Por defecto `false` |
| `is_featured` | boolean | Destacado en el inicio |
| `sort_order` | unsigned int | Orden manual |
| `status` | string(20) | Enum `ProjectStatus`: `draft`, `published` |
| `published_at` | timestamp nullable | Si es futura, no se publica |
| `seo_title` | string(200) nullable | |
| `seo_description` | string(300) nullable | |
| `created_by`, `updated_by` | FK `users`, nullable | `nullOnDelete` |
| `created_at`, `updated_at` | timestamp | UTC |

Índices `(status, published_at)` y `(is_featured, sort_order)`. El scope `published()` exige estado publicado y fecha nula o pasada. Los borradores no aparecen en listados, inicio ni detalle.

## Implementado en E3 (servicios)

### `service_categories`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `name` | string(120) | Nombre visible como filtro |
| `slug` | string(140), único | Parámetro `?categoria=` |
| `description` | string(300) nullable | |
| `sort_order` | unsigned int | Orden de los filtros |
| `is_visible` | boolean | Las no visibles no se listan ni se pueden filtrar |
| `created_at`, `updated_at` | timestamp | UTC |

### `services`

Catálogo de servicios publicados.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `service_category_id` | FK `service_categories`, nullable | `nullOnDelete` |
| `title` | string(180) | |
| `slug` | string(200), único | Ruta `/servicios/{slug}` |
| `summary` | string(300) | Tarjetas y meta description |
| `description` | text nullable | En qué consiste el servicio |
| `benefits` | json nullable | Lista de entregables o características |
| `scope` | text nullable | Límites y supuestos |
| `technologies` | json nullable | Lista opcional; solo tecnologías realmente usadas |
| `cta_label` | string(80) nullable | Texto del enlace externo opcional |
| `cta_url` | string(2048) nullable | URL externa opcional |
| `image_media_id` | FK `media`, nullable | `nullOnDelete`; imagen representativa opcional |
| `is_featured` | boolean | Destacado en el inicio |
| `sort_order` | unsigned int | Orden manual |
| `status` | string(20) | Enum `ServiceStatus`: `draft`, `published` |
| `published_at` | timestamp nullable | Si es futura, no se publica |
| `seo_title` | string(200) nullable | |
| `seo_description` | string(300) nullable | |
| `created_by`, `updated_by` | FK `users`, nullable | `nullOnDelete` |
| `created_at`, `updated_at` | timestamp | UTC |

Índices `(status, published_at)` y `(is_featured, sort_order)`. El scope `published()` exige estado publicado y fecha nula o pasada. Los borradores no aparecen en el catálogo, el inicio ni el detalle.

## Implementado en E3 (páginas dinámicas)

### `pages`

Páginas de contenido propias, editables desde el CMS.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `title` | string(180) | |
| `slug` | string(200), único | Ruta pública de un solo segmento; se normaliza con `Str::slug` |
| `summary` | string(300) nullable | Resumen y meta description de respaldo |
| `status` | string(20) | Enum `PageStatus`: `draft`, `published` |
| `published_at` | timestamp nullable | Si es futura, no se publica |
| `seo_title` | string(200) nullable | |
| `seo_description` | string(300) nullable | |
| `created_by`, `updated_by` | FK `users`, nullable | `nullOnDelete` |
| `created_at`, `updated_at` | timestamp | UTC |

Índice `(status, published_at)`. Los slugs de rutas del sistema (`admin`, `perfil`, `servicios`, `proyectos`, `blog`, `cotizar`, `contacto`, `media`, etc.) se rechazan en el modelo. La ruta pública se resuelve con el fallback de Laravel, después de todas las rutas existentes.

### `page_blocks`

Bloques ordenados que componen una página dinámica.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `page_id` | FK `pages` | `cascadeOnDelete` |
| `type` | string(20) | Enum `PageBlockType`: `text`, `list`, `image`, `columns`, `callout`, `cta`, `faq`, `gallery` |
| `title` | string(200) nullable | Encabezado opcional |
| `content` | text nullable | Texto plano; en `list` se interpreta una línea por elemento |
| `media_id` | FK `media`, nullable | `nullOnDelete`; solo para bloques de imagen |
| `settings` | json nullable | `cta`: `cta_label`, `cta_url`; `columns`: `left`, `right`; `faq`: `items` (pregunta/respuesta); `gallery`: `media_ids` |
| `sort_order` | unsigned int | Orden dentro de la página |
| `is_visible` | boolean | Los bloques ocultos no se renderizan |
| `created_at`, `updated_at` | timestamp | UTC |

Índice `(page_id, sort_order)`. El HTML no se interpreta: el contenido se escapa en la vista. Las CTA solo aceptan rutas internas (`/...`) o URL HTTPS; el filtro se aplica en el panel y otra vez al renderizar. En `list` cada línea no vacía es un elemento; `columns` usa `settings.left`/`settings.right`; `faq` guarda pares pregunta/respuesta y `gallery` conserva el orden de `media_ids`.

## Implementado en E4 (blog)

### `post_categories`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `name` | string(120) | Nombre visible como filtro |
| `slug` | string(140), único | Parámetro `?categoria=` |
| `description` | string(300) nullable | |
| `sort_order` | unsigned int | Orden de los filtros |
| `is_visible` | boolean | Las no visibles no se listan ni se pueden filtrar |
| `created_at`, `updated_at` | timestamp | UTC |

### `tags`

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `name` | string(80) | Nombre visible como filtro |
| `slug` | string(90), único | Parámetro `?etiqueta=` |
| `created_at`, `updated_at` | timestamp | UTC |

### `posts`

Artículos del blog.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `post_category_id` | FK `post_categories`, nullable | `nullOnDelete` |
| `author_id` | FK `users`, nullable | `nullOnDelete`; si falta se usa la marca del sitio |
| `cover_media_id` | FK `media`, nullable | `nullOnDelete`; portada opcional |
| `title` | string(180) | |
| `slug` | string(200), único | Ruta `/blog/{slug}`; se normaliza con `Str::slug` |
| `excerpt` | string(300) | Tarjetas, relacionados y meta description de respaldo |
| `body` | longText nullable | HTML saneado con lista blanca (`ContentSanitizer`) |
| `status` | string(20) | Enum `PostStatus`: `draft`, `published` |
| `published_at` | timestamp nullable | Si es futura, no se publica hasta esa fecha |
| `is_featured` | boolean | Destacado para el inicio del blog |
| `seo_title` | string(200) nullable | |
| `seo_description` | string(300) nullable | |
| `created_by`, `updated_by` | FK `users`, nullable | `nullOnDelete` |
| `created_at`, `updated_at` | timestamp | UTC |

Índices `(status, published_at)` e `(is_featured, published_at)`. El scope `published()` exige estado publicado y fecha nula o pasada; `isPubliclyVisible()` repite la comprobación en el detalle y `isScheduled()` identifica publicaciones futuras para el panel. Los slugs reservados (`admin`, `api`, `media`, `sitemap`, etc.) se rechazan en el modelo. El cuerpo se sanea al guardar y otra vez al renderizar.

### `post_tag`

Pivote muchos-a-muchos entre artículos y etiquetas.

| Campo | Tipo | Notas |
|---|---|---|
| `post_id` | FK `posts` | `cascadeOnDelete` |
| `tag_id` | FK `tags` | `cascadeOnDelete` |

Clave primaria compuesta `(post_id, tag_id)`.

### `redirects`

Redirecciones permanentes o temporales para URLs que ya no existen. Se administran en **Configuración → Redirecciones** y también las crea el cambio de slug de contenido publicado.

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint unsigned, PK | |
| `from_path` | string(255), único | Ruta antigua normalizada: barra inicial, sin barra final ni dominio |
| `to_path` | string(255) | Destino interno normalizado; se rechazan destinos externos |
| `status_code` | smallint unsigned | 301 por defecto; admite 302, 307 y 308 |
| `is_active` | boolean | Solo las activas se resuelven |
| `hits` | bigint unsigned | Contador de usos |
| `last_hit_at` | timestamp nullable | Último uso registrado |
| `created_at`, `updated_at` | timestamp | UTC |

Índice sobre `is_active`. La redirección se aplica solo cuando la respuesta es 404, de modo que nunca tapa una ruta activa. El modelo normaliza las rutas, aplana cadenas, rechaza bucles y destinos externos, y el manejador de excepciones registra el uso antes de responder 301/302.

## Previsto para etapas posteriores (no implementado)

Según `MATRIZ_MAESTRA.md`: `technologies` y pivotes, `media_relations`, `contact_messages`, `contact_notes`, `ad_slots`, `audit_logs`.

Reglas acordadas:

- Slugs únicos por tipo de ruta y rutas del sistema reservadas.
- Contenido publicable con `status`, `published_at`, `created_by`, `updated_by`.
- Scope central de publicación que compruebe estado y fecha.
- Campos SEO reutilizables o relación polimórfica controlada.
- Integridad referencial, índices y estrategia de borrado definidos antes de implementar cada módulo.
- No crear tablas redundantes si el framework ya resuelve el caso.

## Zona horaria

Todas las fechas se almacenan en UTC. La presentación en America/Bogota se realiza en la capa de vista/servicio.
