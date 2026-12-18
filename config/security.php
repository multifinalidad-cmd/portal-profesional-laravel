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
| La política usa nonces por petición en todos los scripts en línea y en los
| generados por Vite, y mantiene 'unsafe-eval' porque Alpine lo necesita para
| evaluar sus expresiones. Los estilos en línea siguen permitidos por los
| estilos críticos. Riesgos y migración pendiente: docs/DECISIONES.md.
|
*/

return [
    'csp' => [
        'enabled' => filter_var(env('CSP_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

        'report_only' => filter_var(env('CSP_REPORT_ONLY', false), FILTER_VALIDATE_BOOLEAN),

        'report_uri' => trim((string) env('CSP_REPORT_URI', '')),
    ],
];
