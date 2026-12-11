<?php

/*
|--------------------------------------------------------------------------
| Analítica opcional (GA4)
|--------------------------------------------------------------------------
|
| Desactivada por defecto. El identificador se define por entorno y nunca en
| el CMS. El script solo se carga en el navegador después de que la persona
| acepte las cookies de analítica.
|
*/

return [
    'enabled' => filter_var(env('ANALYTICS_ENABLED', false), FILTER_VALIDATE_BOOLEAN),

    'ga4_id' => trim((string) env('ANALYTICS_GA4_ID', '')),
];
