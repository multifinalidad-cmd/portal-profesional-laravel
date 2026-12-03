<?php

namespace Tests\Feature;

use App\Enums\ServiceStatus;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function service(array $overrides = []): Service
    {
        return Service::query()->create(array_merge([
            'title' => 'Servicio de prueba',
            'slug' => 'servicio-de-prueba',
            'summary' => 'Resumen verificable del servicio de prueba.',
            'description' => 'Descripción del servicio de prueba.',
            'benefits' => ['Beneficio uno', 'Beneficio dos'],
            'status' => ServiceStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    public function test_services_page_lists_only_published_services(): void
    {
        $category = ServiceCategory::query()->create([
            'name' => 'Desarrollo web',
            'slug' => 'desarrollo-web',
            'is_visible' => true,
        ]);

        $published = $this->service([
            'title' => 'Servicio publicado',
            'slug' => 'servicio-publicado',
            'service_category_id' => $category->getKey(),
        ]);

        $draft = $this->service([
            'title' => 'Servicio en borrador',
            'slug' => 'servicio-en-borrador',
            'status' => ServiceStatus::Draft,
        ]);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertSee('"@type":"ItemList"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_service_detail_is_public_only_when_published(): void
    {
        $published = $this->service([
            'title' => 'Servicio visible',
            'slug' => 'servicio-visible',
        ]);

        $draft = $this->service([
            'title' => 'Servicio oculto',
            'slug' => 'servicio-oculto',
            'status' => ServiceStatus::Draft,
        ]);

        $this->get(route('services.show', $published))
            ->assertOk()
            ->assertSee('Servicio visible')
            ->assertSee('Beneficio uno')
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get(route('services.show', $draft))->assertNotFound();
    }

    public function test_services_can_be_filtered_by_category(): void
    {
        $development = ServiceCategory::query()->create([
            'name' => 'Desarrollo web',
            'slug' => 'desarrollo-web',
            'is_visible' => true,
        ]);
        $support = ServiceCategory::query()->create([
            'name' => 'Soporte',
            'slug' => 'soporte',
            'is_visible' => true,
        ]);

        $this->service([
            'title' => 'Sitio de prueba',
            'slug' => 'sitio-de-prueba',
            'service_category_id' => $development->getKey(),
        ]);
        $this->service([
            'title' => 'Mantenimiento de prueba',
            'slug' => 'mantenimiento-de-prueba',
            'service_category_id' => $support->getKey(),
        ]);

        $this->get(route('services.index', ['categoria' => 'desarrollo-web']))
            ->assertOk()
            ->assertSee('Sitio de prueba')
            ->assertDontSee('Mantenimiento de prueba');

        $this->get(route('services.index', ['categoria' => 'no-existe']))->assertNotFound();
    }

    public function test_home_shows_featured_services(): void
    {
        $this->service([
            'title' => 'Servicio destacado',
            'slug' => 'servicio-destacado',
            'is_featured' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Servicio destacado')
            ->assertSee('Ver todos los servicios');
    }

    public function test_service_content_is_escaped(): void
    {
        $this->service([
            'title' => 'Servicio con script',
            'slug' => 'servicio-con-script',
            'description' => '<script>alert("xss")</script>',
        ]);

        $this->get(route('services.show', 'servicio-con-script'))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_service_images_cannot_be_deleted_while_in_use(): void
    {
        Storage::fake('local');

        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('servicio.jpg', 1200, 800),
        );

        $this->service([
            'title' => 'Servicio con imagen',
            'slug' => 'servicio-con-imagen',
            'image_media_id' => $media->getKey(),
        ]);

        $this->expectException(ValidationException::class);

        $media->delete();
    }
}
