<?php

namespace Database\Seeders;

use App\Enums\ProjectStatus;
use App\Models\Media;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /**
     * Carga los proyectos activos verificados y sus capturas. Es idempotente:
     * no sobrescribe proyectos ni categorías que ya existan con el mismo slug,
     * y solo importa la captura cuando el proyecto no tiene una asignada.
     */
    public function run(): void
    {
        $categories = [
            'turismo-y-hoteleria' => [
                'name' => 'Turismo y hotelería',
                'description' => 'Sitios de hoteles, destinos y servicios turísticos.',
                'sort_order' => 1,
            ],
            'institucional-y-ctei' => [
                'name' => 'Institucional y CTeI',
                'description' => 'Portales de entidades y organizaciones de ciencia, tecnología e innovación.',
                'sort_order' => 2,
            ],
            'educacion-y-formacion' => [
                'name' => 'Educación y formación',
                'description' => 'Plataformas educativas, cursos y sitios de congresos académicos.',
                'sort_order' => 3,
            ],
            'comercio-y-servicios' => [
                'name' => 'Comercio y servicios',
                'description' => 'Tiendas en línea, marcas y plataformas de servicios.',
                'sort_order' => 4,
            ],
            'cultura' => [
                'name' => 'Cultura',
                'description' => 'Festivales y proyectos culturales.',
                'sort_order' => 5,
            ],
        ];

        $categoryIds = [];

        foreach ($categories as $slug => $data) {
            $category = ProjectCategory::query()->firstOrCreate(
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

        $projects = [
            [
                'slug' => 'hotel-malibu',
                'title' => 'Hotel Malibú',
                'category' => 'turismo-y-hoteleria',
                'summary' => 'Sitio oficial del Hotel Malibú y Centro de Eventos en Sincelejo, con reserva directa de habitaciones y servicios del hotel.',
                'description' => 'El sitio presenta el Hotel Malibú y Centro de Eventos en Sincelejo y permite reservar directamente, sin intermediarios. Describe las habitaciones Estándar, Junior Suite King, Junior Suite Triple y Suite Deluxe, e incluye servicios como Wi-Fi sin costo, parqueadero gratuito y vigilado, recepción 24 horas y piscina y solárium. También reúne secciones de eventos, restaurantes, tour virtual, galería y blog.',
                'website_url' => 'https://hotelmalibu.co',
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'festy',
                'title' => 'Festy',
                'category' => 'comercio-y-servicios',
                'summary' => 'Plataforma web para pedir a los negocios de Sincelejo y Montería desde el navegador, sin descargas ni registros largos.',
                'description' => 'Festy vuelve con una experiencia web para pedir a los negocios locales. El flujo se explica en tres pasos: elegir la ciudad, armar el pedido y recibirlo o recogerlo. El sitio incluye una sección para comercios y destaca que funciona en cualquier navegador, sin instalar una aplicación.',
                'website_url' => 'https://festy.app',
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'codecti-cordoba',
                'title' => 'CODECTI Córdoba',
                'category' => 'institucional-y-ctei',
                'summary' => 'Sitio del Consejo Departamental de Ciencia, Tecnología e Innovación de Córdoba.',
                'description' => 'El sitio presenta la misión de CODECTI Córdoba: fortalecer la capacidad científica, de desarrollo tecnológico y de innovación del departamento. Reúne información institucional, normatividad, noticias, convocatorias, boletines y canales de contacto, además de un banco de soluciones innovadoras y acciones de cultura de innovación y emprendimiento.',
                'website_url' => 'https://codecticordoba.com',
                'featured' => false,
                'sort_order' => 3,
            ],
            [
                'slug' => 'visitsucre',
                'title' => 'VisitsSucre',
                'category' => 'turismo-y-hoteleria',
                'summary' => 'Portal turístico del departamento de Sucre con rutas, destinos, eventos y una tienda en línea.',
                'description' => 'VisitsSucre reúne la oferta turística del departamento de Sucre. El sitio organiza rutas por municipios como Sampués, San Luis de Sincé, Coveñas, San Onofre, Toluviejo, Santiago de Tolú, Ovejas, San Juan de Betulia, Morroa, Coloso y Los Palmitos, y complementa con publicaciones, eventos, blog y tienda.',
                'website_url' => 'https://visitsucre.com.co',
                'featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'codecti-sucre',
                'title' => 'CODECTI Sucre',
                'category' => 'institucional-y-ctei',
                'summary' => 'Sitio del Comité Departamental de Ciencia, Tecnología e Innovación de Sucre.',
                'description' => 'El sitio describe el trabajo de CODECTI Sucre: apoyo técnico, diagnósticos y estudios, asesorías especializadas e investigaciones para la sociedad sucreña. Publica proyectos, boletines y su método de trabajo, además del plan de acción 2025 y los datos de contacto.',
                'website_url' => 'https://codectisucre.com',
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'jahir-perez',
                'title' => 'Jahir Pérez',
                'category' => 'educacion-y-formacion',
                'summary' => 'Sitio personal y plataforma de formación virtual con cursos, eventos, noticias y publicaciones.',
                'description' => 'Espacio personal y de aprendizaje de Jahir Pérez, profesional, magíster en Digitalización y doctor en Innovación. Reúne cursos y cátedras, eventos, noticias, artículos y publicaciones, con registro de usuarios y acceso a contenidos de formación.',
                'website_url' => 'https://jahirperez.com',
                'featured' => false,
                'sort_order' => 6,
            ],
            [
                'slug' => 'congresos-edutlan',
                'title' => 'Congresos Edutlán',
                'category' => 'educacion-y-formacion',
                'summary' => 'Sitio del Primer Congreso Internacional y Simposio de Inteligencia Artificial y Aprendizaje Autónomo en Montería.',
                'description' => 'El sitio difunde el Primer Congreso Internacional y Simposio de Inteligencia Artificial y Aprendizaje Autónomo, realizado en el Centro de Convenciones de Montería. Incluye presentación, conferencistas, programación, inscripciones, aliados, galería y líneas de contacto.',
                'website_url' => 'https://congresos.edutlan.co',
                'featured' => false,
                'sort_order' => 7,
            ],
            [
                'slug' => 'aneiccus',
                'title' => 'ANEICCUS',
                'category' => 'institucional-y-ctei',
                'summary' => 'Sitio de la Asociación Nacional de Estudiantes de Ingeniería Civil y carreras afines.',
                'description' => 'El sitio presenta a ANEICCUS como una organización autónoma, científica, tecnológica y cultural sin fines de lucro. Incluye su identidad, junta directiva, equipo, blog, novedades y canales de contacto para estudiantes de ingeniería civil.',
                'website_url' => 'https://aneiccus.org',
                'featured' => false,
                'sort_order' => 8,
            ],
            [
                'slug' => 'bachue',
                'title' => 'Bachué',
                'category' => 'comercio-y-servicios',
                'summary' => 'Tienda en línea de gorras y ropa colombiana inspirada en la naturaleza.',
                'description' => 'Bachué Sportswear es una marca colombiana de gorras y moda inspirada en la naturaleza. El sitio presenta la colección «El poder del jaguar» y permite comprar gorras, camisetas, tops, leggings y accesorios en línea, con secciones de historia de la marca, novedades y suscripción.',
                'website_url' => 'https://bachue.co',
                'featured' => false,
                'sort_order' => 9,
            ],
            [
                'slug' => 'festival-porro-jazz',
                'title' => 'Festival Porro Jazz',
                'category' => 'cultura',
                'summary' => 'Sitio del Primer Festival de Porro y Jazz en Sincelejo, con programación y fototeca virtual.',
                'description' => 'El sitio difunde el Primer Festival de Porro y Jazz en Sincelejo, un homenaje a Justo Almario Gómez. Reúne la programación del evento, muestras gastronómicas, actividades culturales, la fototeca virtual y los organizadores y aliados.',
                'website_url' => 'https://festivalporrojazz.com',
                'featured' => false,
                'sort_order' => 10,
            ],
            [
                'slug' => 'ietalagallera',
                'title' => 'I.E. Técnico Agropecuario La Gallera',
                'category' => 'educacion-y-formacion',
                'summary' => 'Sitio institucional de la I.E. Técnico Agropecuario La Gallera, en el corregimiento La Gallera (Sincelejo), con información académica, proyectos, publicaciones y canales de atención.',
                'description' => 'El sitio de la Institución Educativa Técnico Agropecuario La Gallera reúne la información institucional y académica para estudiantes, familias y comunidad. Incluye reseña histórica, himno, valores, sedes, proyectos institucionales, publicaciones y noticias, además de contratación, comunidad educativa y canales de contacto. La institución está ubicada en el corregimiento La Gallera, en Sincelejo (Sucre), y su reconocimiento oficial consta en la resolución 3442 del 24 de septiembre de 2014 de la Secretaría de Educación de Sincelejo.',
                'website_url' => 'https://ietalagallera.edu.co/',
                'featured' => false,
                'sort_order' => 11,
                'seo_title' => 'I.E. Técnico Agropecuario La Gallera, Sincelejo',
                'seo_description' => 'Sitio institucional de la I.E. Técnico Agropecuario La Gallera, en Sincelejo: reseña histórica, valores, sedes, proyectos, publicaciones y contacto.',
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::query()->firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'project_category_id' => $categoryIds[$data['category']],
                    'title' => $data['title'],
                    'summary' => $data['summary'],
                    'description' => $data['description'],
                    'website_url' => $data['website_url'],
                    'seo_title' => $data['seo_title'] ?? null,
                    'seo_description' => $data['seo_description'] ?? null,
                    'is_featured' => $data['featured'],
                    'sort_order' => $data['sort_order'],
                    'status' => ProjectStatus::Published,
                    'published_at' => now(),
                    'client_permission' => false,
                ],
            );

            if ($project->image_media_id === null) {
                $media = $this->importScreenshot($data['slug'], $data['title']);

                if ($media) {
                    $project->forceFill(['image_media_id' => $media->getKey()])->save();
                }
            }
        }
    }

    private function importScreenshot(string $slug, string $title): ?Media
    {
        $originalName = 'captura-'.$slug.'.jpg';

        $existing = Media::query()->where('original_name', $originalName)->first();

        if ($existing) {
            return $existing;
        }

        $source = database_path('seeders/assets/projects/'.$slug.'.jpg');

        if (! is_file($source)) {
            return null;
        }

        $uuid = (string) Str::uuid();
        $path = 'media/'.now()->format('Y/m').'/'.$uuid.'.jpg';

        Storage::disk('local')->put($path, file_get_contents($source));

        return Media::query()->create([
            'uuid' => $uuid,
            'disk' => 'local',
            'path' => $path,
            'file_name' => $uuid.'.jpg',
            'original_name' => $originalName,
            'title' => 'Captura de '.$title,
            'alt' => 'Captura de la portada del sitio '.$title,
            'credits' => 'Captura del sitio público '.$title,
            'is_private' => false,
        ]);
    }
}
