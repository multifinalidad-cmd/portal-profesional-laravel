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

## Previsto para etapas posteriores (no implementado)

Según `MATRIZ_MAESTRA.md`: `site_settings`, `profile`, `experiences`, `education`, `certifications`, `skills`, `services`, `service_categories`, `projects`, `project_categories`, `technologies` y pivotes, `posts`, `categories`, `tags`, `media`, `pages`, `page_blocks`, `home_sections`, `menus`, `menu_items`, `social_links`, `contact_messages`, `contact_notes`, `redirects`, `ad_slots`, `audit_logs`.

Reglas acordadas:

- Slugs únicos por tipo de ruta y rutas del sistema reservadas.
- Contenido publicable con `status`, `published_at`, `created_by`, `updated_by`.
- Scope central de publicación que compruebe estado y fecha.
- Campos SEO reutilizables o relación polimórfica controlada.
- Integridad referencial, índices y estrategia de borrado definidos antes de implementar cada módulo.
- No crear tablas redundantes si el framework ya resuelve el caso.

## Zona horaria

Todas las fechas se almacenan en UTC. La presentación en America/Bogota se realiza en la capa de vista/servicio.
