<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('education', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('is_visible');
        });

        Schema::table('certifications', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('is_visible');
        });
    }

    public function down(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });

        Schema::table('education', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });
    }
};
