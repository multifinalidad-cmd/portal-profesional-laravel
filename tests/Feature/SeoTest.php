<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Enums\PostStatus;
use App\Enums\ProjectStatus;
use App\Enums\ServiceStatus;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makePost(array $overrides = []): Post
    {
        return Post::query()->create(array_merge([
            'title' => 'Artículo publicado',
            'slug' => 'articulo-publicado',
            'excerpt' => 'Extracto verificable del artículo.',
            'body' => '<p>Contenido del artículo.</p>',
            'status' => PostStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeProject(array $overrides = []): Project
    {
        return Project::query()->create(array_merge([
            'title' => 'Proyecto publicado',
            'slug' => 'proyecto-publicado',
            'summary' => 'Resumen verificable del proyecto.',
            'website_url' => 'https://example.com',
            'status' => ProjectStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeService(array $overrides = []): Service
    {
        return Service::query()->create(array_merge([
            'title' => 'Servicio publicado',
            'slug' => 'servicio-publicado',
            'summary' => 'Resumen verificable del servicio.',
            'status' => ServiceStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makePage(array $overrides = []): Page
    {
        return Page::query()->create(array_merge([
            'title' => 'Página publicada',
            'slug' => 'pagina-publicada',
            'status' => PageStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    public function test_sitemap_lists_only_published_canonical_urls(): void
    {
        $this->makePost();
        $this->makePost(['title' => 'Borrador', 'slug' => 'articulo-borrador', 'status' => PostStatus::Draft, 'published_at' => null]);
        $this->makeProject();
        $this->makeProject(['title' => 'Borrador', 'slug' => 'proyecto-borrador', 'status' => ProjectStatus::Draft, 'published_at' => null]);
        $this->makeService();
        $this->makeService(['title' => 'Borrador', 'slug' => 'servicio-borrador', 'status' => ServiceStatus::Draft, 'published_at' => null]);
        $this->makePage();
        $this->makePage(['title' => 'Borrador', 'slug' => 'pagina-borrador', 'status' => PageStatus::Draft, 'published_at' => null]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
            ->assertSee('/blog/articulo-publicado', false)
            ->assertSee('/proyectos/proyecto-publicado', false)
            ->assertSee('/servicios/servicio-publicado', false)
            ->assertSee('/pagina-publicada', false)
            ->assertDontSee('/blog/articulo-borrador', false)
            ->assertDontSee('/proyectos/proyecto-borrador', false)
            ->assertDontSee('/servicios/servicio-borrador', false)
            ->assertDontSee('/pagina-borrador', false)
            ->assertDontSee('?buscar=', false)
            ->assertDontSee('/admin', false);

        $this->assertStringContainsString('<lastmod>', $response->getContent());
    }

    public function test_robots_blocks_everything_while_the_site_is_not_indexable(): void
    {
        SiteSettings::setMany(['indexable' => false]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee("User-agent: *\nDisallow: /", false)
            ->assertDontSee('Sitemap:', false);
    }

    public function test_robots_allows_crawling_and_points_to_the_sitemap_when_indexable(): void
    {
        SiteSettings::setMany(['indexable' => true]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Allow: /', false)
            ->assertSee('Disallow: /admin', false)
            ->assertSee('Disallow: /*?buscar=', false)
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_historical_contact_url_redirects_permanently(): void
    {
        $this->get('/contacto')
            ->assertStatus(301)
            ->assertRedirect('/cotizar');
    }

    public function test_redirect_applies_when_the_original_url_does_not_exist(): void
    {
        Redirect::query()->create([
            'from_path' => '/blog/titulo-anterior',
            'to_path' => '/blog/titulo-actual',
        ]);

        $this->get('/blog/titulo-anterior')
            ->assertStatus(301)
            ->assertRedirect('/blog/titulo-actual');

        $redirect = Redirect::query()->firstOrFail();
        $this->assertSame(1, $redirect->hits);
        $this->assertNotNull($redirect->last_hit_at);
    }

    public function test_redirect_never_shadows_an_existing_route(): void
    {
        Redirect::query()->create([
            'from_path' => '/blog',
            'to_path' => '/otra-ruta',
        ]);

        $this->get('/blog')->assertOk();
    }

    public function test_inactive_redirect_is_ignored(): void
    {
        Redirect::query()->create([
            'from_path' => '/blog/titulo-anterior',
            'to_path' => '/blog/titulo-actual',
            'is_active' => false,
        ]);

        $this->get('/blog/titulo-anterior')->assertNotFound();
    }

    public function test_redirect_paths_are_normalized_and_external_targets_are_rejected(): void
    {
        $redirect = Redirect::query()->create([
            'from_path' => 'blog/titulo-anterior/',
            'to_path' => 'https://example.com/blog/titulo-actual/',
        ]);

        $this->assertSame('/blog/titulo-anterior', $redirect->from_path);
        $this->assertSame('/blog/titulo-actual', $redirect->to_path);
    }

    public function test_redirect_chains_are_flattened(): void
    {
        $first = Redirect::query()->create([
            'from_path' => '/a',
            'to_path' => '/b',
        ]);

        Redirect::query()->create([
            'from_path' => '/b',
            'to_path' => '/c',
        ]);

        $this->assertSame('/c', $first->fresh()?->to_path);

        $third = Redirect::query()->create([
            'from_path' => '/x',
            'to_path' => '/a',
        ]);

        $this->assertSame('/c', $third->to_path);
    }

    public function test_redirect_loops_are_rejected(): void
    {
        Redirect::query()->create([
            'from_path' => '/a',
            'to_path' => '/b',
        ]);

        $this->expectException(ValidationException::class);

        Redirect::query()->create([
            'from_path' => '/b',
            'to_path' => '/a',
        ]);
    }

    public function test_a_slug_change_creates_a_permanent_redirect(): void
    {
        $post = $this->makePost(['slug' => 'titulo-anterior']);

        $post->update(['slug' => 'titulo-actual']);

        $this->assertDatabaseHas('redirects', [
            'from_path' => '/blog/titulo-anterior',
            'to_path' => '/blog/titulo-actual',
            'status_code' => 301,
            'is_active' => true,
        ]);

        $this->get('/blog/titulo-anterior')->assertRedirect('/blog/titulo-actual');
    }

    public function test_a_slug_change_on_a_draft_does_not_create_a_redirect(): void
    {
        $post = $this->makePost([
            'slug' => 'borrador-anterior',
            'status' => PostStatus::Draft,
            'published_at' => null,
        ]);

        $post->update(['slug' => 'borrador-actual']);

        $this->assertDatabaseCount('redirects', 0);
    }

    public function test_only_administrators_can_manage_redirects(): void
    {
        $editor = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($editor)->get('/admin/redirects')->assertForbidden();
        $this->actingAs($admin)->get('/admin/redirects')->assertOk();
    }
}
