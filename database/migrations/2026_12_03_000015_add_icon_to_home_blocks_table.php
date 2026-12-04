<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Icono decorativo de cada bloque. De momento solo lo usan las ventajas del
     * inicio, pero la columna queda disponible para futuras secciones.
     */
    public function up(): void
    {
        Schema::table('home_blocks', function (Blueprint $table) {
            $table->string('icon', 40)->default('spark')->after('description');
        });

        $icons = [
            'Trato directo' => 'chat',
            'Código propio y mantenible' => 'code',
            'Contenido administrable' => 'layout',
            'Entrega por etapas' => 'route',
            'Seguridad desde la base' => 'shield',
        ];

        foreach ($icons as $title => $icon) {
            DB::table('home_blocks')
                ->where('section', 'benefits')
                ->where('title', $title)
                ->update(['icon' => $icon]);
        }
    }

    public function down(): void
    {
        Schema::table('home_blocks', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};
