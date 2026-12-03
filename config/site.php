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

    'description' => 'Diseño y desarrollo de sitios web y aplicaciones a medida con Laravel, Tailwind CSS y Filament. Sitios accesibles, rápidos y con un panel para administrar el contenido.',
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
        'quote' => 'Cotizar',
        'contact' => 'Contacto',
    ],

    'seo' => [
        'title' => 'Diseño y desarrollo web a medida | G.A. WEB LAB',
        'description' => 'Diseño y desarrollo de sitios web y aplicaciones a medida con Laravel. Portafolio, servicios y artículos sobre rendimiento, accesibilidad y seguridad.',
    ],
];
