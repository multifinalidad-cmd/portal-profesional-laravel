<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('section', 30);
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['section', 'sort_order']);
        });

        $now = now();

        // Nuevas secciones del inicio. Se numeran para que queden entre el
        // perfil y el pie: ventajas y proceso antes de servicios; el FAQ
        // después de proyectos y antes del blog.
        foreach ([
            ['key' => 'benefits', 'title' => 'Por qué trabajar conmigo', 'subtitle' => 'Criterios con los que encaro cada proyecto.', 'sort_order' => 3],
            ['key' => 'process', 'title' => 'Cómo trabajamos', 'subtitle' => 'De la idea a la publicación, sin sorpresas.', 'sort_order' => 4],
            ['key' => 'faq', 'title' => 'Preguntas frecuentes', 'subtitle' => null, 'sort_order' => 7],
        ] as $section) {
            DB::table('home_sections')->insert([
                'key' => $section['key'],
                'title' => $section['title'],
                'subtitle' => $section['subtitle'],
                'is_visible' => true,
                'sort_order' => $section['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach (['services' => 5, 'projects' => 6, 'blog' => 8, 'contact' => 9] as $key => $sortOrder) {
            DB::table('home_sections')->where('key', $key)->update([
                'sort_order' => $sortOrder,
                'updated_at' => $now,
            ]);
        }

        $blocks = [
            'benefits' => [
                ['Trato directo', 'Hablas con la misma persona que diseña y programa el sitio.'],
                ['Código propio y mantenible', 'Laravel y Tailwind, sin plantillas pesadas ni dependencias innecesarias.'],
                ['Contenido administrable', 'Textos, imágenes, menús y secciones se editan desde el panel, sin tocar código.'],
                ['Entrega por etapas', 'Cada fase termina con algo verificable, documentado y probado.'],
                ['Seguridad desde la base', 'Autenticación, permisos por rol y validación de archivos desde el primer día.'],
            ],
            'process' => [
                ['Diagnóstico', 'Aclaramos el objetivo, el alcance y qué contenidos existen.'],
                ['Estructura y diseño', 'Definimos secciones, navegación y jerarquía de la información.'],
                ['Desarrollo', 'Construimos el sitio público y el panel de administración.'],
                ['Pruebas', 'Revisamos accesibilidad, rendimiento, enlaces y seguridad.'],
                ['Publicación', 'Configuramos dominio, correo y respaldos, y entregamos los accesos.'],
            ],
            'faq' => [
                ['¿Cuánto tarda un sitio web?', 'Depende del alcance y de los contenidos disponibles. Después del diagnóstico entrego un cronograma con fechas concretas.'],
                ['¿Puedo actualizar el contenido yo mismo?', 'Sí. El sitio incluye un panel donde editas textos, imágenes, menús y secciones sin tocar código.'],
                ['¿El sitio queda preparado para Google?', 'Se construye con HTML semántico, metadatos, sitemap y buenas prácticas de accesibilidad.'],
                ['¿Usas plantillas?', 'No. El desarrollo es a medida sobre Laravel y Tailwind.'],
                ['¿Qué necesito para empezar?', 'El objetivo del sitio, los textos base y el logotipo. Si aún no tienes textos, los definimos en el diagnóstico.'],
                ['¿Incluye dominio y hosting?', 'Se define según el proyecto. Te acompaño en la elección y configuración del proveedor.'],
            ],
        ];

        foreach ($blocks as $section => $items) {
            foreach ($items as $index => [$title, $description]) {
                DB::table('home_blocks')->insert([
                    'section' => $section,
                    'title' => $title,
                    'description' => $description,
                    'sort_order' => $index + 1,
                    'is_visible' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_blocks');

        DB::table('home_sections')->whereIn('key', ['benefits', 'process', 'faq'])->delete();

        foreach (['services' => 3, 'projects' => 4, 'blog' => 5, 'contact' => 6] as $key => $sortOrder) {
            DB::table('home_sections')->where('key', $key)->update(['sort_order' => $sortOrder]);
        }
    }
};
