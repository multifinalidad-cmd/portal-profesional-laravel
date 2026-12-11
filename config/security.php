<?php

/*
|--------------------------------------------------------------------------
| Cabeceras de seguridad
|--------------------------------------------------------------------------
|
| La política de seguridad de contenido (CSP) se aplica a las páginas
| públicas. El panel de administración queda fuera porque Filament y Livewire
| cargan scripts propios que se revisan por separado antes de producción.
|
| La política actual permite scripts y estilos en línea porque las vistas
| incluyen datos estructurados y estilos críticos. La migración a nonces está
| documentada como pendiente en docs/DECISIONES.md.
|
*/

return [
    'csp' => [
        'enabled' => filter_var(env('CSP_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

        'report_only' => filter_var(env('CSP_REPORT_ONLY', false), FILTER_VALIDATE_BOOLEAN),

        'report_uri' => trim((string) env('CSP_REPORT_URI', '')),
    ],
];
