<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Filament\Pages\ManageSite;
use App\Models\HomeBlock;
use App\Models\HomeSection;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Profile;
use App\Models\SocialLink;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_open_content_resources(): void
    {
        $editor = User::factory()->create();

        $this->actingAs($editor)->get('/admin/perfil')->assertRedirect();

        foreach ([
            '/admin/media',
            '/admin/media/create',
            '/admin/menus',
            '/admin/menus/create',
            '/admin/social-links',
            '/admin/social-links/create',
            '/admin/home-sections',
            '/admin/home-blocks',
            '/admin/home-blocks/create',
            '/admin/quote-requests',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/project-categories',
            '/admin/project-categories/create',
            '/admin/services',
            '/admin/services/create',
            '/admin/service-categories',
            '/admin/service-categories/create',
            '/admin/pages',
            '/admin/pages/create',
            '/admin/posts',
            '/admin/posts/create',
            '/admin/post-categories',
            '/admin/post-categories/create',
            '/admin/tags',
            '/admin/tags/create',
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertOk();
        }
    }

    public function test_page_resource_exposes_content_blocks(): void
    {
        $editor = User::factory()->create();
        $page = Page::query()->create([
            'title' => 'Página administrable',
            'slug' => 'pagina-administrable',
            'status' => PageStatus::Draft,
        ]);

        $this->actingAs($editor)
            ->get('/admin/pages/'.$page->getKey().'/edit')
            ->assertOk();
    }

    public function test_only_administrators_can_open_site_settings(): void
    {
        $editor = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($editor)->get('/admin/identidad')->assertForbidden();
        $this->actingAs($admin)->get('/admin/identidad')->assertOk();
    }

    public function test_profile_resource_creates_the_single_profile_and_redirects_to_edit(): void
    {
        $editor = User::factory()->create();

        $this->actingAs($editor)->get('/admin/perfil')->assertRedirect();
        $this->assertSame(1, Profile::query()->count());
    }

    public function test_menus_and_sections_seed_defaults(): void
    {
        $this->assertSame(2, Menu::query()->count());
        $this->assertGreaterThan(0, MenuItem::query()->count());
        $this->assertSame(9, HomeSection::query()->count());
        $this->assertSame(['hero', 'profile', 'benefits', 'process', 'services', 'projects', 'faq', 'blog', 'contact'], HomeSection::query()
            ->orderBy('sort_order')
            ->pluck('key')
            ->all());
        $this->assertSame(16, HomeBlock::query()->count());
    }

    public function test_administrator_can_save_identity_settings(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(ManageSite::class)
            ->fillForm([
                'brand' => 'Estudio de prueba',
                'hero_title' => 'Título gestionado desde el CMS',
                'accent_color' => 'indigo',
                'indexable' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Estudio de prueba', SiteSettings::get('brand'));
        $this->assertSame('Título gestionado desde el CMS', SiteSettings::get('hero_title'));
        $this->assertSame('indigo', SiteSettings::get('accent_color'));
        $this->assertTrue((bool) SiteSettings::get('indexable'));
    }

    public function test_panel_offers_a_link_to_the_public_site(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Ver sitio')
            ->assertSee('href="'.route('home').'"', false);

        $this->actingAs($admin)
            ->get('/admin/identidad')
            ->assertOk()
            ->assertSee('href="'.route('home').'"', false);
    }

    public function test_editor_can_reorder_and_edit_navigation(): void
    {
        $editor = User::factory()->create();
        $menu = Menu::query()->where('location', 'header')->firstOrFail();

        SocialLink::query()->create([
            'label' => 'GitHub',
            'icon' => 'github',
            'url' => 'https://github.com/example',
            'sort_order' => 0,
            'is_visible' => true,
        ]);

        $this->actingAs($editor)->get('/admin/menus/'.$menu->getKey().'/edit')->assertOk();
        $this->actingAs($editor)->get('/admin/social-links')->assertOk()->assertSee('GitHub');
    }
}
