<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

final class SiteSettings
{
    private const CACHE_KEY = 'site.settings';

    /**
     * Claves permitidas y valores por defecto. Cualquier valor guardado fuera
     * de esta lista se ignora, de modo que el CMS no pueda inyectar opciones
     * arbitrarias en la configuración del sitio.
     *
     * @var array<string, mixed>
     */
    public const DEFAULTS = [
        'brand' => 'G.A. WEB LAB',
        'professional_name' => null,
        'role' => 'Diseño | Desarrollo | Estrategia',
        'description' => 'Portal profesional de diseño, desarrollo web y estrategia. La identidad y los contenidos se publican desde el panel de administración.',
        'email' => null,
        'phone' => null,
        'whatsapp' => null,
        'whatsapp_message' => 'Hola, quiero hablar sobre un proyecto web.',
        'location' => 'Colombia',
        'hours' => null,
        'footer_text' => null,

        'hero_eyebrow' => 'Diseño | Desarrollo | Estrategia',
        'hero_title' => 'Desarrollo web con base técnica sólida',
        'hero_description' => 'Este portal está en construcción. La identidad, el perfil y los contenidos se publican desde el panel de administración, sin inventar datos profesionales.',
        'hero_primary_label' => 'Hablar de un proyecto',
        'hero_primary_route' => 'contact',
        'hero_secondary_label' => 'Conocer el perfil',
        'hero_secondary_route' => 'profile',
        'header_cta_label' => 'Hablemos',

        'cta_title' => '¿Tienes un proyecto web en mente?',
        'cta_text' => 'Cuéntame qué necesitas y en qué punto estás. Te responderé con un siguiente paso concreto.',
        'cta_label' => 'Ir a contacto',
        'cta_route' => 'contact',

        'seo_title' => 'G.A. WEB LAB — Diseño, desarrollo y estrategia web',
        'seo_description' => 'Diseño, desarrollo web y estrategia. Servicios, proyectos y artículos sobre construcción de software.',
        'indexable' => false,

        'accent_color' => 'teal',
        'logo_light_media_id' => null,
        'logo_dark_media_id' => null,
        'favicon_media_id' => null,
        'og_image_media_id' => null,
    ];

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function (): array {
                $stored = SiteSetting::query()
                    ->pluck('value', 'key')
                    ->all();

                return array_replace(
                    self::DEFAULTS,
                    array_intersect_key($stored, self::DEFAULTS),
                );
            });
        } catch (QueryException) {
            return self::DEFAULTS;
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all()[$key] ?? $default;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public static function setMany(array $values): void
    {
        foreach (array_intersect_key($values, self::DEFAULTS) as $key => $value) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
