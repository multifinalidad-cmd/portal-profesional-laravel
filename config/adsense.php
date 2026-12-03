<?php

/*
|--------------------------------------------------------------------------
| Google AdSense
|--------------------------------------------------------------------------
|
| La integración queda preparada pero desactivada. No se carga ningún script
| ni se publica ads.txt hasta que ADSENSE_ENABLED sea verdadero y exista un
| ID de editor real. No guardes el ID en el CMS: es configuración de
| infraestructura y se define por entorno.
|
*/

return [
    'enabled' => filter_var(env('ADSENSE_ENABLED', false), FILTER_VALIDATE_BOOLEAN),

    'client' => env('ADSENSE_CLIENT'),

    'auto_ads' => filter_var(env('ADSENSE_AUTO_ADS', true), FILTER_VALIDATE_BOOLEAN),
];
