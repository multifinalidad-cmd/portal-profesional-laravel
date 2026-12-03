<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('location', 20)->unique();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('label');
            $table->string('type', 10)->default('route');
            $table->string('route_name')->nullable();
            $table->string('url', 2048)->nullable();
            $table->string('target', 10)->default('_self');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['menu_id', 'sort_order']);
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('icon', 20)->default('globe');
            $table->string('url', 2048);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();
            $table->string('title')->nullable();
            $table->string('subtitle', 500)->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        $defaultItems = [
            ['label' => 'Inicio', 'route_name' => 'home'],
            ['label' => 'Perfil', 'route_name' => 'profile'],
            ['label' => 'Servicios', 'route_name' => 'services.index'],
            ['label' => 'Proyectos', 'route_name' => 'projects.index'],
            ['label' => 'Blog', 'route_name' => 'blog.index'],
            ['label' => 'Contacto', 'route_name' => 'contact'],
        ];

        foreach (['header' => 'Navegación principal', 'footer' => 'Navegación del pie'] as $location => $name) {
            $menuId = DB::table('menus')->insertGetId([
                'location' => $location,
                'name' => $name,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($defaultItems as $index => $item) {
                DB::table('menu_items')->insert([
                    'menu_id' => $menuId,
                    'parent_id' => null,
                    'label' => $item['label'],
                    'type' => 'route',
                    'route_name' => $item['route_name'],
                    'url' => null,
                    'target' => '_self',
                    'sort_order' => $index + 1,
                    'is_visible' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        foreach ([
            ['key' => 'hero', 'title' => null, 'subtitle' => null],
            ['key' => 'profile', 'title' => 'Perfil profesional', 'subtitle' => 'Trayectoria, formación y tecnologías con las que trabajo.'],
            ['key' => 'services', 'title' => 'Servicios', 'subtitle' => null],
            ['key' => 'projects', 'title' => 'Proyectos', 'subtitle' => null],
            ['key' => 'blog', 'title' => 'Artículos', 'subtitle' => null],
            ['key' => 'contact', 'title' => null, 'subtitle' => null],
        ] as $index => $section) {
            DB::table('home_sections')->insert([
                'key' => $section['key'],
                'title' => $section['title'],
                'subtitle' => $section['subtitle'],
                'is_visible' => true,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_sections');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
    }
};
