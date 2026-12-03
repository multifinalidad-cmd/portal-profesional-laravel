<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La formación suele documentarse solo con el año de grado.
     * La fecha de inicio pasa a ser opcional.
     */
    public function up(): void
    {
        Schema::table('education', function (Blueprint $table) {
            $table->date('started_on')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('education', function (Blueprint $table) {
            $table->date('started_on')->nullable(false)->change();
        });
    }
};
