<?php

/*
|--------------------------------------------------------------------------
| Valores de respaldo del sitio
|--------------------------------------------------------------------------
|
| La identidad real se administra desde Filament y se guarda en
| `site_settings`. Estos valores solo se usan antes de configurar el CMS o
| si la base de datos no está disponible, y deben coincidir con
| App\Support\SiteSettings::DEFAULTS.
|
*/

return [
    'name' => 'G.A. WEB LAB',
    'brand' => 'G.A. WEB LAB',
    'role' => 'Diseño | Desarrollo | Estrategia',

    'description' => 'Portal profesional de diseño, desarrollo web y estrategia. Base técnica construida con Laravel, Filament y Tailwind CSS, preparada para SEO, accesibilidad y rendimiento.',
    'email' => null,
    'phone' => null,
    'whatsapp' => null,
    'location' => 'Colombia',
    'locale' => 'es_CO',
    'timezone' => 'America/Bogota',

    /*
    | Navegación de respaldo cuando todavía no existe un menú activo en el CMS.
    */
    'navigation' => [
        ['route' => 'home', 'label' => 'Inicio'],
        ['route' => 'profile', 'label' => 'Perfil'],
        ['route' => 'services.index', 'label' => 'Servicios'],
        ['route' => 'projects.index', 'label' => 'Proyectos'],
        ['route' => 'blog.index', 'label' => 'Blog'],
        ['route' => 'contact', 'label' => 'Contacto'],
    ],

    /*
    | Rutas internas permitidas en el menú. Evita que el CMS genere enlaces a
    | rutas administrativas o inexistentes.
    */
    'menu_routes' => [
        'home' => 'Inicio',
        'profile' => 'Perfil',
        'services.index' => 'Servicios',
        'projects.index' => 'Proyectos',
        'blog.index' => 'Blog',
        'contact' => 'Contacto',
    ],

    'seo' => [
        'title' => 'G.A. WEB LAB — Diseño, desarrollo y estrategia web',
        'description' => 'Diseño, desarrollo web y estrategia. Servicios, proyectos y artículos sobre construcción de software.',
    ],
];
