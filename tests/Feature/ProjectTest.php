<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Support\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function project(array $overrides = []): Project
    {
        return Project::query()->create(array_merge([
            'title' => 'Proyecto de prueba',
            'slug' => 'proyecto-de-prueba',
            'summary' => 'Resumen verificable del proyecto de prueba.',
            'description' => 'Descripción tomada del sitio del proyecto.',
            'website_url' => 'https://example.com',
            'status' => ProjectStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    public function test_projects_page_lists_only_published_projects(): void
    {
        $category = ProjectCategory::query()->create([
            'name' => 'Turismo',
            'slug' => 'turismo',
            'is_visible' => true,
        ]);

        $published = $this->project([
            'title' => 'Proyecto publicado',
            'slug' => 'proyecto-publicado',
            'project_category_id' => $category->getKey(),
        ]);

        $draft = $this->project([
            'title' => 'Proyecto en borrador',
            'slug' => 'proyecto-en-borrador',
            'status' => ProjectStatus::Draft,
        ]);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertSee('"@type":"ItemList"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_project_detail_is_public_only_when_published(): void
    {
        $published = $this->project([
            'title' => 'Proyecto visible',
            'slug' => 'proyecto-visible',
        ]);

        $draft = $this->project([
            'title' => 'Proyecto oculto',
            'slug' => 'proyecto-oculto',
            'status' => ProjectStatus::Draft,
        ]);

        $this->get(route('projects.show', $published))
            ->assertOk()
            ->assertSee('Proyecto visible')
            ->assertSee('Descripción tomada del sitio del proyecto.')
            ->assertSee('https://example.com', false)
            ->assertSee('"@type":"CreativeWork"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get(route('projects.show', $draft))->assertNotFound();
    }

    public function test_project_detail_uses_seo_title_and_description(): void
    {
        $project = $this->project([
            'slug' => 'proyecto-con-seo',
            'seo_title' => 'Proyecto con SEO',
            'seo_description' => 'Descripción SEO del proyecto.',
        ]);

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('<title>Proyecto con SEO', false)
            ->assertSee('<meta name="description" content="Descripción SEO del proyecto.">', false);
    }

    public function test_projects_can_be_filtered_by_category(): void
    {
        $tourism = ProjectCategory::query()->create([
            'name' => 'Turismo',
            'slug' => 'turismo',
            'is_visible' => true,
        ]);
        $education = ProjectCategory::query()->create([
            'name' => 'Educación',
            'slug' => 'educacion',
            'is_visible' => true,
        ]);

        $this->project([
            'title' => 'Hotel de prueba',
            'slug' => 'hotel-de-prueba',
            'project_category_id' => $tourism->getKey(),
        ]);
        $this->project([
            'title' => 'Curso de prueba',
            'slug' => 'curso-de-prueba',
            'project_category_id' => $education->getKey(),
        ]);

        $this->get(route('projects.index', ['categoria' => 'turismo']))
            ->assertOk()
            ->assertSee('Hotel de prueba')
            ->assertDontSee('Curso de prueba');

        $this->get(route('projects.index', ['categoria' => 'no-existe']))->assertNotFound();
    }

    public function test_home_shows_featured_projects(): void
    {
        $this->project([
            'title' => 'Proyecto destacado',
            'slug' => 'proyecto-destacado',
            'is_featured' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Proyecto destacado')
            ->assertSee('Ver todos los proyectos');
    }

    public function test_home_carousel_lists_published_projects(): void
    {
        $this->project([
            'title' => 'Proyecto destacado',
            'slug' => 'proyecto-destacado',
            'is_featured' => true,
        ]);
        $this->project([
            'title' => 'Segundo proyecto',
            'slug' => 'segundo-proyecto',
        ]);
        $this->project([
            'title' => 'Tercer proyecto',
            'slug' => 'tercer-proyecto',
        ]);
        $this->project([
            'title' => 'Proyecto en borrador',
            'slug' => 'proyecto-en-borrador',
            'status' => ProjectStatus::Draft,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Proyecto destacado')
            ->assertSee('Segundo proyecto')
            ->assertSee('Tercer proyecto')
            ->assertDontSee('Proyecto en borrador')
            ->assertSee('data-project-track', false)
            ->assertSee('Pausar el desplazamiento automático');
    }

    public function test_project_content_is_escaped(): void
    {
        $this->project([
            'title' => 'Proyecto con script',
            'slug' => 'proyecto-con-script',
            'description' => '<script>alert("xss")</script>',
        ]);

        $this->get(route('projects.show', 'proyecto-con-script'))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_project_images_cannot_be_deleted_while_in_use(): void
    {
        Storage::fake('local');

        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('captura.jpg', 1200, 800),
        );

        $this->project([
            'title' => 'Proyecto con imagen',
            'slug' => 'proyecto-con-imagen',
            'image_media_id' => $media->getKey(),
        ]);

        $this->expectException(ValidationException::class);

        $media->delete();
    }
}
