<?php

/*
|--------------------------------------------------------------------------
| Notificación de cotizaciones
|--------------------------------------------------------------------------
|
| Dirección interna que recibe un aviso por correo cuando llega una nueva
| solicitud. Se define por entorno para no guardar datos de contacto en el
| CMS ni en el repositorio. Si queda vacía, la solicitud se guarda igual y
| no se envía correo. El SMTP real se configura en el hosting.
|
*/

return [
    'notification_email' => trim((string) env('QUOTE_NOTIFICATION_EMAIL', '')),
];
