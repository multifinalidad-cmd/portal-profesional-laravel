<?php

/*
|--------------------------------------------------------------------------
| Configuración temporal de identidad pública
|--------------------------------------------------------------------------
|
| Estos valores son marcadores de posición para la etapa E1. En E2 se
| sustituirán por la configuración administrable desde Filament, sin tocar
| código. No usar datos profesionales ficticios en producción.
|
*/

return [

    'name' => 'Nombre profesional',
    'brand' => 'Portal profesional',
    'role' => 'Ingeniería y desarrollo web',

    'description' => 'Portal profesional de ingeniería y desarrollo web. Base técnica construida con Laravel, Filament y Tailwind CSS, preparada para SEO, accesibilidad y rendimiento.',
    'email' => null,
    'phone' => null,
    'whatsapp' => null,
    'location' => 'Colombia',
    'locale' => 'es_CO',
    'timezone' => 'America/Bogota',

    /*
    | Mientras no exista identidad real configurada, el sitio público se
    | marca como noindex y se muestra un aviso en desarrollo.
    */
    'is_placeholder' => true,

    'socials' => [],

    'seo' => [
        'title' => 'Portal profesional de ingeniería y desarrollo web',
        'description' => 'Portal profesional de ingeniería y desarrollo web. Servicios, proyectos y artículos sobre desarrollo de software.',
    ],

];
