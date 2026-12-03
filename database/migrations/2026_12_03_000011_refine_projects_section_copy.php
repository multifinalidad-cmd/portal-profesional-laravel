<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ajusta solo los valores iniciales de la sección de proyectos. Si el
     * usuario ya editó el título o el subtítulo desde el CMS, se respeta.
     */
    public function up(): void
    {
        DB::table('home_sections')
            ->where('key', 'projects')
            ->where('title', 'Proyectos')
            ->whereNull('subtitle')
            ->update([
                'title' => 'Proyectos web y aplicaciones',
                'subtitle' => 'Una selección de sitios web, tiendas y plataformas publicadas, con captura y descripción de cada proyecto.',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('home_sections')
            ->where('key', 'projects')
            ->where('title', 'Proyectos web y aplicaciones')
            ->update([
                'title' => 'Proyectos',
                'subtitle' => null,
                'updated_at' => now(),
            ]);
    }
};
