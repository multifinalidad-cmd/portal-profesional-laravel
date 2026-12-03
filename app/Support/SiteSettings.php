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
        'description' => 'Diseño y desarrollo de sitios web y aplicaciones a medida con Laravel, Tailwind CSS y Filament. Sitios accesibles, rápidos y con un panel para administrar el contenido.',
        'email' => null,
        'phone' => null,
        'whatsapp' => null,
        'whatsapp_message' => 'Hola, quiero hablar sobre un proyecto web.',
        'location' => 'Colombia',
        'hours' => null,
        'footer_text' => null,

        'hero_eyebrow' => 'Diseño y desarrollo web',
        'hero_title' => 'Diseño y desarrollo web a medida',
        'hero_description' => 'Sitios y aplicaciones web construidos con Laravel, Tailwind CSS y Filament. Rápidos, accesibles y con un panel para administrar el contenido sin tocar código.',
        'hero_primary_label' => 'Cotizar mi proyecto',
        'hero_primary_route' => 'quote',
        'hero_secondary_label' => 'Conocer el perfil',
        'hero_secondary_route' => 'profile',
        'header_cta_label' => 'Cotizar',

        'quote_title' => 'Cotiza tu sitio web o aplicación',
        'quote_intro' => 'Cuéntame qué necesitas: un sitio web, una tienda en línea, una aplicación o el rediseño de tu presencia actual. Con el objetivo y el alcance puedo responder con un siguiente paso concreto.',
        'quote_note' => 'Revisaré la solicitud y te responderé al correo que indiques.',
        'quote_success' => 'Gracias. Recibí tu solicitud y te responderé al correo indicado. Si necesito aclarar algo, te escribiré por ese mismo medio.',

        'cta_title' => '¿Necesitas un sitio web o una aplicación?',
        'cta_text' => 'Cuéntame el objetivo y el punto en el que estás. Te responderé con preguntas concretas y un siguiente paso, sin propuestas genéricas.',
        'cta_label' => 'Cotizar mi proyecto',
        'cta_route' => 'quote',

        'seo_title' => 'Diseño y desarrollo web a medida | G.A. WEB LAB',
        'seo_description' => 'Diseño y desarrollo de sitios web y aplicaciones a medida con Laravel. Portafolio, servicios y artículos sobre rendimiento, accesibilidad y seguridad.',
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
