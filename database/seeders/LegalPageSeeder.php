<?php

namespace Database\Seeders;

use App\Enums\PageBlockType;
use App\Enums\PageStatus;
use App\Models\Page;
use Illuminate\Database\Seeder;

class LegalPageSeeder extends Seeder
{
    /**
     * Crea las páginas legales como borrador para que se revisen en el panel
     * antes de publicarlas. No sobrescribe contenido editado: si la página ya
     * existe, se conserva tal cual.
     */
    public function run(): void
    {
        foreach ($this->pages() as $slug => $data) {
            $page = Page::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'summary' => $data['summary'],
                    'status' => PageStatus::Draft,
                    'published_at' => null,
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                ],
            );

            if ($page->blocks()->exists()) {
                continue;
            }

            foreach ($data['blocks'] as $index => $block) {
                $page->blocks()->create([
                    'type' => $block['type'] ?? PageBlockType::Text,
                    'title' => $block['title'],
                    'content' => $block['content'],
                    'sort_order' => $index,
                    'is_visible' => true,
                ]);
            }
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function pages(): array
    {
        return [
            'politica-de-privacidad' => [
                'title' => 'Política de privacidad',
                'summary' => 'Qué datos personales recibe este sitio, con qué finalidad se tratan y cómo ejercer tus derechos.',
                'seo_title' => 'Política de privacidad y tratamiento de datos personales',
                'seo_description' => 'Qué datos recoge este sitio al enviar una solicitud, para qué se usan, cuánto tiempo se conservan y cómo solicitar acceso, corrección o supresión.',
                'blocks' => [
                    [
                        'title' => 'Responsable del tratamiento',
                        'content' => "El responsable del tratamiento es la persona titular de este sitio profesional. Su identidad y sus canales de contacto publicados aparecen en la página de perfil y en el pie de página del sitio.\n\nEsta política se aplica a los datos que envías a través de este sitio web. No cubre los servicios de terceros a los que se enlaza desde aquí.",
                    ],
                    [
                        'title' => 'Qué datos se recogen',
                        'content' => "A través del formulario de cotización se recogen el nombre, el correo electrónico, el teléfono, la empresa o marca y el presupuesto estimado cuando decides indicarlos, el tipo de proyecto, la descripción del mensaje y la fecha en la que aceptaste el tratamiento.\n\nEl servidor también puede registrar datos técnicos mínimos, como la dirección IP y el agente del navegador, en los registros de acceso necesarios para mantener la seguridad del sitio y diagnosticar fallos.",
                    ],
                    [
                        'title' => 'Para qué se usan',
                        'content' => "Los datos del formulario se usan únicamente para leer tu solicitud, responderla y, si hay interés, preparar una propuesta o continuar la conversación sobre el proyecto.\n\nNo se usan para enviar boletines ni publicidad, no se venden y no se emplean para elaborar perfiles comerciales.",
                    ],
                    [
                        'title' => 'Base legal',
                        'content' => "El tratamiento se basa en el consentimiento que otorgas al marcar la casilla del formulario y enviarlo. Puedes retirar ese consentimiento en cualquier momento; la retirada no afecta a las comunicaciones ya realizadas.\n\nLos registros técnicos de seguridad se tratan por el interés legítimo de proteger el sitio frente a abusos y ataques.",
                    ],
                    [
                        'title' => 'Cuánto tiempo se conservan',
                        'content' => "Las solicitudes se conservan mientras dure la conversación y el tiempo necesario para atender posibles responsabilidades derivadas de la relación. Después se eliminan o se anonimizan.\n\nLos registros técnicos del servidor se conservan durante el periodo limitado que exija el proveedor de alojamiento para operar y proteger el servicio.",
                    ],
                    [
                        'title' => 'Quién puede acceder',
                        'content' => "Solo la persona titular del sitio accede al contenido de las solicitudes. El proveedor de alojamiento y, si se configura, el proveedor de correo pueden tratar los datos como encargados necesarios para prestar el servicio.\n\nNo se ceden datos a terceros con fines publicitarios. Solo se comunicarán cuando exista una obligación legal.",
                    ],
                    [
                        'title' => 'Tus derechos',
                        'content' => "Puedes solicitar el acceso a tus datos, su corrección, su supresión, la limitación del tratamiento o la oposición a él, así como retirar el consentimiento.\n\nPara ejercer estos derechos, envía una solicitud a través del formulario de cotización e indica en el mensaje «Protección de datos» junto con el correo con el que contactaste. Se responderá en un plazo razonable.",
                    ],
                    [
                        'title' => 'Seguridad',
                        'content' => "El sitio aplica medidas técnicas y organizativas para proteger la información: conexión cifrada cuando se publica con HTTPS, control de acceso al panel, validación de formularios y protección frente a envíos automatizados.\n\nNingún sistema es infalible. Si detectas un acceso o uso indebido, comunícalo por el canal de contacto para revisarlo.",
                    ],
                    [
                        'title' => 'Cookies y cambios',
                        'content' => "El uso de cookies se explica en la política de cookies, accesible desde el pie de página.\n\nEsta política puede actualizarse para reflejar cambios en el sitio o en la normativa. La versión vigente será la publicada en esta página.",
                    ],
                ],
            ],

            'politica-de-cookies' => [
                'title' => 'Política de cookies',
                'summary' => 'Qué cookies usa este sitio, cuáles son necesarias y cómo aceptar, rechazar o cambiar las opcionales.',
                'seo_title' => 'Política de cookies, consentimiento y servicios opcionales',
                'seo_description' => 'Cookies necesarias de sesión y seguridad, cookies opcionales de analítica y publicidad, y cómo cambiar tu consentimiento en cualquier momento.',
                'blocks' => [
                    [
                        'title' => 'Qué son las cookies',
                        'content' => "Las cookies son pequeños archivos que un sitio guarda en tu navegador para recordar información entre páginas o entre visitas. También se usan tecnologías similares, como el almacenamiento local.\n\nEste sitio no usa cookies para identificar personalmente a quien lo visita sin su consentimiento.",
                    ],
                    [
                        'title' => 'Cookies necesarias',
                        'type' => PageBlockType::List,
                        'content' => "Cookie de sesión (portal-profesional-session): mantiene tu sesión y protege los formularios. Duración limitada al tiempo de sesión configurado en el servidor.\nCookie XSRF-TOKEN: ayuda a evitar envíos falsificados desde otros sitios. Su duración es la misma que la de la sesión configurada en el servidor.\nCookie cookie_consent: guarda tu decisión sobre las cookies opcionales durante un máximo de 180 días.",
                    ],
                    [
                        'title' => 'Cookies opcionales',
                        'content' => "Si se activan la analítica o la publicidad, el sitio podrá cargar cookies de Google solo después de que las aceptes:\n\n• Analítica (Google Analytics 4): cookies _ga y _ga_<identificador>, con una duración de hasta dos años, para medir visitas de forma agregada.\n• Publicidad (Google AdSense): cookies de Google para mostrar y medir anuncios.\n\nEstos servicios están desactivados por defecto. Mientras no se activen o no des tu consentimiento, sus scripts no se cargan.",
                    ],
                    [
                        'title' => 'Cómo cambiar tu elección',
                        'content' => "Puedes aceptar todas las cookies, quedarte solo con las necesarias o elegir cada categoría desde el aviso que aparece al entrar. Después puedes volver a abrirlo con el botón «Preferencias de cookies» del pie de página.\n\nSi rechazas las cookies opcionales, el sitio sigue funcionando con normalidad.",
                    ],
                    [
                        'title' => 'Cómo eliminar cookies',
                        'content' => "Puedes borrar o bloquear las cookies desde la configuración de tu navegador. Al hacerlo es posible que se pierdan preferencias y que algunos formularios requieran volver a cargarse.\n\nLas instrucciones concretas dependen de cada navegador y se encuentran en su sección de ayuda.",
                    ],
                    [
                        'title' => 'Actualizaciones',
                        'content' => "Esta política puede cambiar si se incorporan nuevos servicios o si cambia la normativa aplicable. La versión vigente será la publicada en esta página.\n\nPara dudas sobre cookies o datos personales, usa el formulario de cotización e indica en el mensaje que tu consulta trata sobre privacidad.",
                    ],
                ],
            ],

            'terminos-y-condiciones' => [
                'title' => 'Términos y condiciones',
                'summary' => 'Condiciones de uso del sitio, alcance de la información publicada y propiedad intelectual.',
                'seo_title' => 'Términos y condiciones de uso del sitio profesional web',
                'seo_description' => 'Condiciones de uso de este sitio profesional: información publicada, cotizaciones, propiedad intelectual, enlaces externos y legislación aplicable.',
                'blocks' => [
                    [
                        'title' => 'Objeto',
                        'content' => "Este sitio presenta el trabajo profesional de diseño y desarrollo web de su titular, junto con servicios, proyectos y artículos informativos.\n\nEl acceso al sitio es gratuito y no exige registro, salvo para las áreas privadas de administración.",
                    ],
                    [
                        'title' => 'Uso del sitio',
                        'content' => "Debes usar el sitio de forma lícita y respetuosa. No está permitido intentar acceder a zonas privadas, interferir en el funcionamiento del servicio, introducir código malicioso ni automatizar peticiones de forma abusiva.\n\nEl titular puede limitar el acceso cuando detecte un uso que ponga en riesgo la seguridad o la disponibilidad.",
                    ],
                    [
                        'title' => 'Información y cotizaciones',
                        'content' => "El contenido del sitio tiene carácter informativo y no constituye una oferta contractual. Los plazos, alcances y precios de un proyecto se acuerdan por escrito después de revisar cada solicitud.\n\nLas descripciones de proyectos y artículos se basan en información disponible en la fecha de publicación y pueden actualizarse.",
                    ],
                    [
                        'title' => 'Propiedad intelectual',
                        'content' => "Los textos, el código, las ilustraciones, la identidad visual y las imágenes propias de este sitio pertenecen a su titular y no pueden reproducirse sin autorización.\n\nLas marcas, capturas y contenidos de terceros citados conservan los derechos de sus propietarios y se usan con fines informativos o de referencia.",
                    ],
                    [
                        'title' => 'Enlaces externos',
                        'content' => "El sitio puede incluir enlaces a páginas de terceros. El titular no controla su contenido ni sus políticas, y no responde por la información o los servicios que ofrezcan.\n\nLos enlaces se revisan al publicarse, pero pueden cambiar con el tiempo.",
                    ],
                    [
                        'title' => 'Disponibilidad',
                        'content' => "Se procura mantener el sitio disponible y actualizado, pero pueden producirse interrupciones por mantenimiento, fallos técnicos o causas ajenas. No se garantiza la ausencia total de errores.\n\nLas secciones privadas pueden suspenderse temporalmente sin previo aviso.",
                    ],
                    [
                        'title' => 'Legislación aplicable',
                        'content' => 'Estos términos se rigen por la legislación de la República de Colombia. Cualquier controversia se someterá a los jueces y tribunales competentes conforme a la ley aplicable.',
                    ],
                    [
                        'title' => 'Cambios',
                        'content' => "Los términos pueden actualizarse para reflejar cambios en el sitio o en la normativa. La versión vigente será la publicada en esta página.\n\nSi tienes dudas sobre estas condiciones, puedes plantearlas a través del formulario de cotización.",
                    ],
                ],
            ],
        ];
    }
}
