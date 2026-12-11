<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Models\HomeSection;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makePost(array $overrides = []): Post
    {
        return Post::query()->create(array_merge([
            'title' => 'Artículo de prueba',
            'slug' => 'articulo-de-prueba',
            'excerpt' => 'Extracto verificable del artículo de prueba.',
            'body' => '<p>Contenido revisado del artículo.</p>',
            'status' => PostStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    public function test_blog_index_lists_only_published_posts(): void
    {
        $category = PostCategory::query()->create([
            'name' => 'Desarrollo web',
            'slug' => 'desarrollo-web',
            'is_visible' => true,
        ]);

        $published = $this->makePost([
            'title' => 'Artículo publicado',
            'slug' => 'articulo-publicado',
            'post_category_id' => $category->getKey(),
        ]);

        $draft = $this->makePost([
            'title' => 'Artículo en borrador',
            'slug' => 'articulo-en-borrador',
            'status' => PostStatus::Draft,
        ]);

        $scheduled = $this->makePost([
            'title' => 'Artículo programado',
            'slug' => 'articulo-programado',
            'published_at' => now()->addDays(3),
        ]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee($category->name)
            ->assertDontSee($draft->title)
            ->assertDontSee($scheduled->title)
            ->assertSee('"@type":"CollectionPage"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get(route('blog.show', $published))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee('Contenido revisado del artículo.')
            ->assertSee('"@type":"BlogPosting"', false);
    }

    public function test_draft_and_scheduled_posts_are_not_public(): void
    {
        $draft = $this->makePost([
            'title' => 'Borrador privado',
            'slug' => 'borrador-privado',
            'status' => PostStatus::Draft,
        ]);

        $scheduled = $this->makePost([
            'title' => 'Programado para después',
            'slug' => 'programado-para-despues',
            'published_at' => now()->addDays(2),
        ]);

        $this->get(route('blog.show', $draft))->assertNotFound();
        $this->get(route('blog.show', $scheduled))->assertNotFound();

        $this->travel(3)->days();

        $this->get(route('blog.show', $scheduled))
            ->assertOk()
            ->assertSee($scheduled->title);
    }

    public function test_blog_filters_by_category_tag_and_search(): void
    {
        $laravel = PostCategory::query()->create([
            'name' => 'Laravel',
            'slug' => 'laravel',
            'is_visible' => true,
        ]);

        $tag = Tag::query()->create([
            'name' => 'Rendimiento',
            'slug' => 'rendimiento',
        ]);

        $first = $this->makePost([
            'title' => 'Optimizar consultas en Laravel',
            'slug' => 'optimizar-consultas-laravel',
            'post_category_id' => $laravel->getKey(),
        ]);

        $first->tags()->sync([$tag->getKey()]);

        $second = $this->makePost([
            'title' => 'Introducción a Tailwind',
            'slug' => 'introduccion-tailwind',
            'excerpt' => 'Notas sobre estilos utilitarios.',
        ]);

        $this->get(route('blog.index', ['categoria' => 'laravel']))
            ->assertOk()
            ->assertSee($first->title)
            ->assertDontSee($second->title);

        $this->get(route('blog.index', ['etiqueta' => 'rendimiento']))
            ->assertOk()
            ->assertSee($first->title)
            ->assertDontSee($second->title);

        $this->get(route('blog.index', ['buscar' => 'Tailwind']))
            ->assertOk()
            ->assertSee($second->title)
            ->assertDontSee($first->title)
            ->assertSee('noindex, follow', false);

        $this->get(route('blog.index', ['categoria' => 'no-existe']))->assertNotFound();
        $this->get(route('blog.index', ['etiqueta' => 'no-existe']))->assertNotFound();
    }

    public function test_post_body_is_sanitized_when_saved_and_rendered(): void
    {
        $post = $this->makePost([
            'title' => 'Artículo con HTML riesgoso',
            'slug' => 'articulo-html-riesgoso',
            'body' => '<p>Texto <strong>seguro</strong>.</p><script>alert(1)</script><a href="javascript:alert(1)">enlace</a><iframe src="https://example.com"></iframe>',
        ]);

        $stored = (string) $post->fresh()->body;

        $this->assertStringNotContainsString('<script', $stored);
        $this->assertStringNotContainsString('<iframe', $stored);
        $this->assertStringNotContainsString('javascript:', $stored);
        $this->assertStringContainsString('<strong>seguro</strong>', $stored);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee('<strong>seguro</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_post_rejects_reserved_slugs(): void
    {
        $this->expectException(ValidationException::class);

        $this->makePost([
            'title' => 'Slug reservado',
            'slug' => 'admin',
        ]);
    }

    public function test_home_shows_latest_posts_when_the_blog_section_is_visible(): void
    {
        HomeSection::query()->updateOrCreate(
            ['key' => 'blog'],
            [
                'title' => 'Notas recientes',
                'subtitle' => 'Artículos revisados antes de publicar.',
                'is_visible' => true,
                'sort_order' => 8,
            ],
        );

        $author = User::factory()->create(['name' => 'Autora de prueba']);

        $post = $this->makePost([
            'title' => 'Artículo destacado en el inicio',
            'slug' => 'articulo-destacado-inicio',
            'author_id' => $author->getKey(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Notas recientes')
            ->assertSee($post->title)
            ->assertSee(route('blog.show', $post), false)
            ->assertSee('Ver todos los artículos');
    }

    public function test_post_detail_uses_seo_title_and_description(): void
    {
        $post = $this->makePost([
            'slug' => 'articulo-con-seo',
            'seo_title' => 'Título SEO del artículo',
            'seo_description' => 'Descripción SEO del artículo para buscadores.',
        ]);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee('<title>Título SEO del artículo', false)
            ->assertSee('<meta name="description" content="Descripción SEO del artículo para buscadores.">', false);
    }

    public function test_related_posts_prefer_the_same_category(): void
    {
        $category = PostCategory::query()->create([
            'name' => 'Mantenimiento',
            'slug' => 'mantenimiento',
            'is_visible' => true,
        ]);

        $post = $this->makePost([
            'title' => 'Artículo principal',
            'slug' => 'articulo-principal',
            'post_category_id' => $category->getKey(),
        ]);

        $related = $this->makePost([
            'title' => 'Artículo relacionado',
            'slug' => 'articulo-relacionado',
            'post_category_id' => $category->getKey(),
        ]);

        $this->makePost([
            'title' => 'Artículo de otra categoría',
            'slug' => 'articulo-otra-categoria',
        ]);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee('Más artículos')
            ->assertSee($related->title);
    }
}
