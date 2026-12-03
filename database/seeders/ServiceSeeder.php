<?php

namespace Database\Seeders;

use App\Enums\ServiceStatus;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Carga el catálogo inicial de servicios. Es idempotente: no sobrescribe
     * servicios ni categorías existentes con el mismo slug. El contenido se
     * limita a lo que el sitio ya declara y no incluye precios, clientes,
     * métricas ni resultados inventados.
     */
    public function run(): void
    {
        $categories = [
            'desarrollo-web' => [
                'name' => 'Desarrollo web',
                'description' => 'Sitios, aplicaciones y plataformas construidas a medida.',
                'sort_order' => 1,
            ],
            'comercio-electronico' => [
                'name' => 'Comercio electrónico',
                'description' => 'Tiendas y flujos de pedido para vender en línea.',
                'sort_order' => 2,
            ],
            'soporte-y-optimizacion' => [
                'name' => 'Soporte y optimización',
                'description' => 'Mejora, mantenimiento y rendimiento de sitios existentes.',
                'sort_order' => 3,
            ],
        ];

        $categoryIds = [];

        foreach ($categories as $slug => $data) {
            $category = ServiceCategory::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'sort_order' => $data['sort_order'],
                    'is_visible' => true,
                ],
            );

            $categoryIds[$slug] = $category->getKey();
        }

        $services = [
            [
                'slug' => 'sitios-web',
                'title' => 'Sitios web corporativos y portafolios',
                'category' => 'desarrollo-web',
                'summary' => 'Diseño y desarrollo de sitios informativos y portafolios con contenido administrable desde un panel.',
                'description' => 'Construyo sitios web a medida para presentar una empresa, un servicio o un portafolio. El trabajo parte del objetivo, los contenidos y las secciones necesarias; después se implementa el sitio público y un panel para editar textos, imágenes, menús y secciones sin tocar código. El diseño es responsive y se apoya en HTML semántico, navegación clara y metadatos para buscadores.',
                'benefits' => [
                    'Diseño responsive para móvil, tablet y escritorio',
                    'Panel de administración para editar el contenido',
                    'HTML semántico y metadatos para buscadores',
                    'Navegación accesible por teclado',
                    'Formulario de contacto con protección antispam',
                ],
                'scope' => 'El alcance incluye estructura, diseño, desarrollo, pruebas y publicación. Dominio y hosting se definen según el proyecto. Los textos, imágenes y el logotipo los aporta el cliente o se definen en el diagnóstico.',
                'technologies' => ['Laravel', 'Tailwind CSS', 'Filament', 'Alpine.js', 'MySQL'],
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'tiendas-en-linea',
                'title' => 'Tiendas en línea',
                'category' => 'comercio-electronico',
                'summary' => 'Catálogos y flujos de pedido para vender productos o recibir pedidos desde el navegador.',
                'description' => 'Desarrollo tiendas y catálogos en línea adaptados a la forma en que el negocio vende. El trabajo incluye la organización de productos y categorías, el flujo de pedido y un panel para actualizar el catálogo. El alcance de pagos, envíos e inventario se define con el cliente antes de implementar, porque cada operación tiene reglas distintas.',
                'benefits' => [
                    'Catálogo de productos y categorías administrable',
                    'Flujo de pedido adaptado a la operación',
                    'Diseño responsive y navegación clara',
                    'Panel para actualizar productos y contenido',
                ],
                'scope' => 'El alcance de pagos, envíos, impuestos e inventario se acuerda por separado. No se integran pasarelas ni servicios de terceros sin validar requisitos, costos y disponibilidad.',
                'technologies' => ['Laravel', 'Tailwind CSS', 'Filament', 'MySQL'],
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'aplicaciones-web',
                'title' => 'Aplicaciones web a medida',
                'category' => 'desarrollo-web',
                'summary' => 'Paneles, formularios y flujos de trabajo internos construidos para una necesidad concreta.',
                'description' => 'Cuando una hoja de cálculo o un proceso manual ya no alcanza, desarrollo aplicaciones web para organizar la información y las tareas del equipo. El trabajo parte de un diagnóstico de roles, permisos y flujos; luego se implementan las pantallas, la base de datos y las validaciones necesarias. El acceso se controla por roles y cada usuario ve solo lo que le corresponde.',
                'benefits' => [
                    'Acceso por roles y permisos',
                    'Formularios con validación en servidor',
                    'Base de datos y consultas organizadas',
                    'Interfaz responsive y accesible',
                    'Documentación básica de uso y despliegue',
                ],
                'scope' => 'El alcance se define por módulos y flujos. Las integraciones con sistemas externos se evalúan según documentación, credenciales y disponibilidad de cada servicio.',
                'technologies' => ['Laravel', 'Tailwind CSS', 'Filament', 'Alpine.js', 'MySQL'],
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'rediseno-web',
                'title' => 'Rediseño de sitios existentes',
                'category' => 'soporte-y-optimizacion',
                'summary' => 'Actualización de diseño, estructura y experiencia sin perder el contenido ni la historia del sitio.',
                'description' => 'Reviso el sitio actual, identifico problemas de estructura, navegación, accesibilidad y rendimiento, y propongo un rediseño por etapas. El objetivo es conservar lo que funciona, mejorar la experiencia y dejar el contenido en un formato que se pueda mantener. Si el sitio no se puede migrar sin riesgo, se explica antes de intervenir.',
                'benefits' => [
                    'Revisión de estructura y navegación',
                    'Diseño actualizado y responsive',
                    'Mejora de accesibilidad y legibilidad',
                    'Migración cuidada de contenido existente',
                    'Redirecciones para no perder enlaces',
                ],
                'scope' => 'El alcance depende del estado técnico del sitio. Antes de modificar se documentan respaldos, accesos y riesgos. No se promete conservar funcionalidades que dependan de plataformas o plugins sin soporte.',
                'technologies' => null,
                'featured' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'mantenimiento-y-soporte',
                'title' => 'Mantenimiento y soporte',
                'category' => 'soporte-y-optimizacion',
                'summary' => 'Actualizaciones, correcciones y acompañamiento para que el sitio siga funcionando después de publicarse.',
                'description' => 'El mantenimiento incluye revisar el funcionamiento del sitio, aplicar actualizaciones de dependencias cuando sea seguro, corregir errores y atender ajustes de contenido. También se pueden programar respaldos y revisiones periódicas. El alcance y la frecuencia se acuerdan según el tamaño y la criticidad del sitio.',
                'benefits' => [
                    'Revisión periódica del funcionamiento',
                    'Actualización controlada de dependencias',
                    'Corrección de errores y ajustes de contenido',
                    'Respaldos y verificación de restauración',
                ],
                'scope' => 'No incluye desarrollo de funcionalidades nuevas ni soporte de terceros sin acuerdo previo. La frecuencia y el tiempo de respuesta se definen en la propuesta.',
                'technologies' => null,
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'optimizacion-rendimiento-seo',
                'title' => 'Optimización de rendimiento y SEO técnico',
                'category' => 'soporte-y-optimizacion',
                'summary' => 'Mejoras medibles en carga, accesibilidad y estructura para que el sitio sea más fácil de rastrear y usar.',
                'description' => 'Reviso el rendimiento y la base técnica del sitio: peso de las imágenes, carga de assets, estructura HTML, metadatos, canonical, datos estructurados y navegación. A partir de una medición inicial propongo cambios concretos y verificables con Lighthouse y pruebas manuales. No se garantizan posiciones en buscadores ni resultados de tráfico.',
                'benefits' => [
                    'Diagnóstico con Lighthouse y revisión manual',
                    'Optimización de imágenes y assets',
                    'Revisión de metadatos y datos estructurados',
                    'Mejoras de accesibilidad y navegación',
                    'Informe de cambios y medición posterior',
                ],
                'scope' => 'El trabajo se limita a la base técnica y al contenido existente. La creación de contenido, la estrategia de palabras clave y las campañas de posicionamiento se acuerdan por separado. No se garantizan posiciones ni volúmenes de tráfico.',
                'technologies' => null,
                'featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $data) {
            Service::query()->firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'service_category_id' => $categoryIds[$data['category']],
                    'title' => $data['title'],
                    'summary' => $data['summary'],
                    'description' => $data['description'],
                    'benefits' => $data['benefits'],
                    'scope' => $data['scope'],
                    'technologies' => $data['technologies'],
                    'is_featured' => $data['featured'],
                    'sort_order' => $data['sort_order'],
                    'status' => ServiceStatus::Published,
                    'published_at' => now(),
                ],
            );
        }
    }
}
