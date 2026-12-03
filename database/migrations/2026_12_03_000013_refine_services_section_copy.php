<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ajusta solo los valores iniciales de la sección de servicios. Si el
     * usuario ya editó el título o el subtítulo desde el CMS, se respeta.
     */
    public function up(): void
    {
        DB::table('home_sections')
            ->where('key', 'services')
            ->where('title', 'Servicios')
            ->whereNull('subtitle')
            ->update([
                'title' => 'Servicios web a medida',
                'subtitle' => 'Sitios, tiendas y aplicaciones con contenido administrable y soporte técnico.',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('home_sections')
            ->where('key', 'services')
            ->where('title', 'Servicios web a medida')
            ->update([
                'title' => 'Servicios',
                'subtitle' => null,
                'updated_at' => now(),
            ]);
    }
};
