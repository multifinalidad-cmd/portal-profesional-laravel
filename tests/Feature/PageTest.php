<?php

namespace Tests\Feature;

use App\Enums\PageBlockType;
use App\Enums\PageStatus;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\RelationManagers\BlocksRelationManager;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\User;
use App\Support\MediaService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function page(array $overrides = []): Page
    {
        return Page::query()->create(array_merge([
            'title' => 'Página de prueba',
            'slug' => 'pagina-de-prueba',
            'summary' => 'Resumen verificable de la página de prueba.',
            'status' => PageStatus::Published,
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function block(Page $page, array $overrides = []): PageBlock
    {
        return PageBlock::query()->create(array_merge([
            'page_id' => $page->getKey(),
            'type' => PageBlockType::Text,
            'title' => 'Bloque de prueba',
            'content' => 'Contenido del bloque de prueba.',
            'is_visible' => true,
        ], $overrides));
    }

    public function test_dynamic_pages_are_public_only_when_published(): void
    {
        $published = $this->page([
            'title' => 'Página publicada',
            'slug' => 'pagina-publicada',
        ]);
        $this->block($published, [
            'title' => 'Contenido publicado',
            'content' => 'Texto visible para cualquier visitante.',
        ]);

        $draft = $this->page([
            'title' => 'Página en borrador',
            'slug' => 'pagina-en-borrador',
            'status' => PageStatus::Draft,
        ]);

        $this->get('/'.$published->slug)
            ->assertOk()
            ->assertSee('Página publicada')
            ->assertSee('Texto visible para cualquier visitante.')
            ->assertSee('"@type":"WebPage"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('noindex, nofollow', false);

        $this->get('/'.$draft->slug)->assertNotFound();
    }

    public function test_pages_with_a_future_publication_date_are_not_visible(): void
    {
        $future = $this->page([
            'title' => 'Página programada',
            'slug' => 'pagina-programada',
            'published_at' => now()->addDay(),
        ]);

        $this->get('/'.$future->slug)->assertNotFound();
    }

    public function test_page_blocks_render_in_order_and_hidden_blocks_are_skipped(): void
    {
        $page = $this->page([
            'title' => 'Página con bloques',
            'slug' => 'pagina-con-bloques',
        ]);

        $this->block($page, [
            'title' => 'Primer bloque',
            'content' => "Primera línea\nSegunda línea",
            'sort_order' => 1,
        ]);
        $this->block($page, [
            'type' => PageBlockType::List,
            'title' => 'Lista de requisitos',
            'content' => "Uno\nDos",
            'sort_order' => 2,
        ]);
        $this->block($page, [
            'type' => PageBlockType::Cta,
            'title' => 'Hablemos',
            'content' => 'Cuéntanos qué necesitas.',
            'settings' => [
                'cta_label' => 'Cotizar',
                'cta_url' => '/cotizar',
            ],
            'sort_order' => 3,
        ]);
        $this->block($page, [
            'title' => 'Bloque oculto',
            'content' => 'Este texto no debe mostrarse.',
            'is_visible' => false,
            'sort_order' => 4,
        ]);

        $this->get('/'.$page->slug)
            ->assertOk()
            ->assertSeeInOrder(['Primer bloque', 'Lista de requisitos', 'Hablemos'])
            ->assertSee('Primera línea')
            ->assertSee('Segunda línea')
            ->assertSee('Uno')
            ->assertSee('Dos')
            ->assertSee('Cuéntanos qué necesitas.')
            ->assertSee('href="/cotizar"', false)
            ->assertDontSee('Este texto no debe mostrarse.');
    }

    public function test_columns_faq_and_gallery_blocks_render(): void
    {
        Storage::fake('local');

        $first = app(MediaService::class)->store(
            UploadedFile::fake()->image('galeria-uno.jpg', 800, 600),
        );
        $second = app(MediaService::class)->store(
            UploadedFile::fake()->image('galeria-dos.jpg', 800, 600),
        );

        $page = $this->page([
            'title' => 'Página con bloques avanzados',
            'slug' => 'pagina-con-bloques-avanzados',
        ]);

        $this->block($page, [
            'type' => PageBlockType::Columns,
            'title' => 'Dos columnas',
            'settings' => [
                'left' => 'Contenido de la columna izquierda.',
                'right' => 'Contenido de la columna derecha.',
            ],
            'sort_order' => 1,
        ]);
        $this->block($page, [
            'type' => PageBlockType::Faq,
            'title' => 'Preguntas de la página',
            'settings' => [
                'items' => [
                    [
                        'question' => '¿Cómo se publica una página?',
                        'answer' => 'Desde el panel, con estado publicado y fecha válida.',
                    ],
                ],
            ],
            'sort_order' => 2,
        ]);
        $this->block($page, [
            'type' => PageBlockType::Gallery,
            'title' => 'Galería de ejemplo',
            'settings' => [
                'media_ids' => [$first->getKey(), $second->getKey()],
            ],
            'sort_order' => 3,
        ]);

        $this->get('/'.$page->slug)
            ->assertOk()
            ->assertSeeInOrder(['Dos columnas', 'Preguntas de la página', 'Galería de ejemplo'])
            ->assertSee('Contenido de la columna izquierda.')
            ->assertSee('Contenido de la columna derecha.')
            ->assertSee('¿Cómo se publica una página?')
            ->assertSee('Desde el panel, con estado publicado y fecha válida.')
            ->assertSee($first->url(640), false)
            ->assertSee($second->url(640), false);
    }

    public function test_page_content_is_escaped_and_unsafe_cta_urls_are_not_rendered(): void
    {
        $page = $this->page([
            'title' => 'Aviso <script>alert("titulo")</script>',
            'slug' => 'aviso-con-script',
        ]);

        $this->block($page, [
            'title' => 'Texto con script',
            'content' => '<script>alert("xss")</script>',
        ]);
        $this->block($page, [
            'type' => PageBlockType::Cta,
            'title' => 'Enlace inseguro',
            'content' => 'No debe generar un enlace.',
            'settings' => [
                'cta_label' => 'Peligro',
                'cta_url' => 'javascript:alert(1)',
            ],
            'sort_order' => 2,
        ]);

        $this->get('/'.$page->slug)
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertDontSee('href="javascript:alert(1)"', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_reserved_slugs_are_rejected_and_empty_slugs_are_generated(): void
    {
        $this->assertTrue(Page::isReservedSlug('perfil'));
        $this->assertTrue(Page::isReservedSlug('servicios'));
        $this->assertTrue(Page::isReservedSlug('proyectos'));
        $this->assertTrue(Page::isReservedSlug('blog'));
        $this->assertTrue(Page::isReservedSlug('cotizar'));
        $this->assertTrue(Page::isReservedSlug('contacto'));
        $this->assertTrue(Page::isReservedSlug('admin'));
        $this->assertTrue(Page::isReservedSlug('media'));
        $this->assertFalse(Page::isReservedSlug('aviso-legal'));

        $page = $this->page([
            'title' => 'Aviso legal',
            'slug' => null,
        ]);

        $this->assertSame('aviso-legal', $page->fresh()->slug);

        $this->expectException(ValidationException::class);

        $this->page([
            'title' => 'Página reservada',
            'slug' => 'perfil',
        ]);
    }

    public function test_dynamic_pages_do_not_replace_existing_routes(): void
    {
        $page = $this->page([
            'title' => 'Aviso legal',
            'slug' => 'aviso-legal',
        ]);

        foreach (['servicios', 'proyectos', 'perfil', 'cotizar', 'blog'] as $path) {
            $this->get('/'.$path)->assertOk();
        }

        $this->get('/'.$page->slug)
            ->assertOk()
            ->assertSee('Aviso legal');

        $this->get('/esta-pagina-no-existe')->assertNotFound();
    }

    public function test_page_images_cannot_be_deleted_while_in_use(): void
    {
        Storage::fake('local');

        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('pagina.jpg', 1200, 800),
        );

        $page = $this->page([
            'title' => 'Página con imagen',
            'slug' => 'pagina-con-imagen',
        ]);

        $this->block($page, [
            'type' => PageBlockType::Image,
            'title' => 'Captura',
            'content' => 'Pie de foto',
            'media_id' => $media->getKey(),
        ]);

        $this->expectException(ValidationException::class);

        $media->delete();
    }

    public function test_page_blocks_can_be_created_from_the_cms(): void
    {
        $editor = User::factory()->create();
        $page = $this->page([
            'title' => 'Página administrable',
            'slug' => 'pagina-administrable',
            'status' => PageStatus::Draft,
        ]);

        $component = Livewire::actingAs($editor)
            ->test(BlocksRelationManager::class, [
                'ownerRecord' => $page,
                'pageClass' => EditPage::class,
            ])
            ->assertSuccessful()
            ->loadTable();

        $component
            ->callAction(TestAction::make('create')->table(), data: [
                'type' => PageBlockType::Text->value,
                'title' => 'Bloque desde el CMS',
                'content' => 'Contenido creado desde el panel.',
                'is_visible' => true,
                'sort_order' => 1,
            ])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('page_blocks', [
            'page_id' => $page->getKey(),
            'title' => 'Bloque desde el CMS',
            'content' => 'Contenido creado desde el panel.',
        ]);
    }
}
