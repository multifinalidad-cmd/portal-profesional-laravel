<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ajusta solo los títulos que conservan el valor inicial. Si el usuario ya
     * los editó desde el CMS, se respeta su texto.
     */
    public function up(): void
    {
        $now = now();

        foreach ([
            ['key' => 'benefits', 'from' => 'Por qué trabajar conmigo', 'to' => 'Diseño y desarrollo web con trato directo'],
            ['key' => 'process', 'from' => 'Cómo trabajamos', 'to' => 'Cómo desarrollamos tu proyecto web'],
            ['key' => 'faq', 'from' => 'Preguntas frecuentes', 'to' => 'Preguntas frecuentes sobre diseño y desarrollo web'],
        ] as $section) {
            DB::table('home_sections')
                ->where('key', $section['key'])
                ->where('title', $section['from'])
                ->update(['title' => $section['to'], 'updated_at' => $now]);
        }

        DB::table('home_blocks')
            ->where('section', 'faq')
            ->where('title', '¿El sitio queda preparado para Google?')
            ->update(['title' => '¿El sitio queda preparado para SEO y Google?', 'updated_at' => $now]);
    }

    public function down(): void
    {
        foreach ([
            ['key' => 'benefits', 'from' => 'Diseño y desarrollo web con trato directo', 'to' => 'Por qué trabajar conmigo'],
            ['key' => 'process', 'from' => 'Cómo desarrollamos tu proyecto web', 'to' => 'Cómo trabajamos'],
            ['key' => 'faq', 'from' => 'Preguntas frecuentes sobre diseño y desarrollo web', 'to' => 'Preguntas frecuentes'],
        ] as $section) {
            DB::table('home_sections')
                ->where('key', $section['key'])
                ->where('title', $section['from'])
                ->update(['title' => $section['to']]);
        }

        DB::table('home_blocks')
            ->where('section', 'faq')
            ->where('title', '¿El sitio queda preparado para SEO y Google?')
            ->update(['title' => '¿El sitio queda preparado para Google?']);
    }
};
