<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\HomeBlock;
use App\Models\HomeSection;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_identity_navigation_and_metadata_from_the_cms(): void
    {
        SiteSettings::setMany([
            'brand' => 'Marca de prueba',
            'hero_title' => 'Título editable desde el CMS',
            'seo_description' => 'Descripción gestionada desde el panel.',
        ]);

        SocialLink::query()->create([
            'label' => 'GitHub',
            'icon' => 'github',
            'url' => 'https://github.com/example',
            'sort_order' => 0,
            'is_visible' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Título editable desde el CMS')
            ->assertSee('Marca de prueba')
            ->assertSee('Descripción gestionada desde el panel.')
            ->assertSee('GitHub')
            ->assertSee('https://github.com/example', false)
            ->assertSee('noindex, nofollow', false);
    }

    public function test_indexable_setting_switches_the_robots_meta_tag(): void
    {
        SiteSettings::setMany(['indexable' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertDontSee('noindex, nofollow', false);
    }

    public function test_hidden_home_sections_are_not_rendered(): void
    {
        HomeSection::query()->where('key', 'hero')->update(['is_visible' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="hero-title"', false);
    }

    public function test_empty_profile_section_is_hidden(): void
    {
        HomeSection::query()->where('key', 'profile')->update(['title' => 'Sobre mí']);

        $this->get('/')->assertOk()->assertDontSee('Sobre mí');
    }

    public function test_home_renders_content_blocks_from_the_cms(): void
    {
        HomeBlock::query()->create([
            'section' => 'benefits',
            'title' => 'Beneficio de prueba',
            'description' => 'Descripción del beneficio.',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        HomeBlock::query()->create([
            'section' => 'process',
            'title' => 'Etapa de prueba',
            'description' => 'Descripción de la etapa.',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        HomeBlock::query()->create([
            'section' => 'faq',
            'title' => '¿Pregunta de prueba?',
            'description' => '<script>alert(1)</script>',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Beneficio de prueba')
            ->assertSee('Etapa de prueba')
            ->assertSee('¿Pregunta de prueba?')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_benefits_render_their_configured_icons(): void
    {
        HomeBlock::query()->create([
            'section' => 'benefits',
            'title' => 'Trato directo',
            'description' => 'Descripción del beneficio.',
            'icon' => 'chat',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        HomeBlock::query()->create([
            'section' => 'benefits',
            'title' => 'Seguridad',
            'description' => 'Descripción del beneficio.',
            'icon' => 'shield',
            'sort_order' => 2,
            'is_visible' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-icon="chat"', false)
            ->assertSee('data-icon="shield"', false);
    }

    public function test_home_blocks_respect_their_visibility(): void
    {
        HomeBlock::query()->create([
            'section' => 'benefits',
            'title' => 'Bloque visible',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        HomeBlock::query()->create([
            'section' => 'benefits',
            'title' => 'Bloque oculto',
            'sort_order' => 2,
            'is_visible' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Bloque visible')
            ->assertDontSee('Bloque oculto');
    }

    public function test_hidden_home_section_hides_its_blocks(): void
    {
        HomeBlock::query()->create([
            'section' => 'benefits',
            'title' => 'Bloque de la sección oculta',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        HomeSection::query()->where('key', 'benefits')->update(['is_visible' => false]);

        $this->get('/')->assertOk()->assertDontSee('Bloque de la sección oculta');
    }

    public function test_section_without_blocks_is_not_rendered(): void
    {
        HomeBlock::query()->where('section', 'faq')->delete();

        $this->get('/')->assertOk()->assertDontSee('Preguntas frecuentes');
    }

    public function test_cms_values_are_escaped_against_xss(): void
    {
        SiteSettings::setMany([
            'hero_title' => '<script>alert(1)</script>',
            'brand' => '<img src=x onerror=alert(1)>',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_profile_page_shows_an_empty_state_until_published(): void
    {
        Profile::query()->create([
            'full_name' => 'Nombre no público',
            'headline' => 'Titular',
            'is_published' => false,
        ]);

        $this->get('/perfil')
            ->assertOk()
            ->assertSee('Perfil en preparación')
            ->assertDontSee('Nombre no público')
            ->assertSee('noindex, follow', false);
    }

    public function test_published_profile_renders_verified_content(): void
    {
        $profile = Profile::query()->create([
            'full_name' => 'Ana Pérez',
            'headline' => 'Desarrollo de aplicaciones web',
            'bio' => "Primera línea.\nSegunda línea.",
            'location' => 'Bogotá',
            'is_published' => true,
        ]);

        Experience::query()->create([
            'profile_id' => $profile->getKey(),
            'role' => 'Desarrolladora backend',
            'organization' => 'Organización verificada',
            'started_on' => '2020-01-01',
            'is_current' => true,
            'is_visible' => true,
        ]);

        Education::query()->create([
            'profile_id' => $profile->getKey(),
            'program' => 'Ingeniería de sistemas',
            'institution' => 'Universidad',
            'started_on' => '2015-01-01',
            'ended_on' => '2019-12-01',
            'is_visible' => true,
        ]);

        Certification::query()->create([
            'profile_id' => $profile->getKey(),
            'name' => 'Certificación verificada',
            'issuer' => 'Entidad',
            'issued_on' => '2023-01-01',
            'credential_url' => 'http://insecure.example/credential',
            'is_visible' => true,
        ]);

        Skill::query()->create([
            'profile_id' => $profile->getKey(),
            'name' => 'Laravel',
            'category' => 'Backend',
            'is_visible' => true,
        ]);

        $this->get('/perfil')
            ->assertOk()
            ->assertSee('Ana Pérez')
            ->assertSee('Desarrollo de aplicaciones web')
            ->assertSee('Primera línea.')
            ->assertSee('Desarrolladora backend')
            ->assertSee('Organización verificada')
            ->assertSee('Ingeniería de sistemas')
            ->assertSee('Certificación verificada')
            ->assertSee('Laravel')
            ->assertDontSee('http://insecure.example/credential', false)
            ->assertSee('noindex, nofollow', false);
    }

    public function test_unpublished_profile_hides_its_sections_from_the_home_page(): void
    {
        Profile::query()->create([
            'full_name' => 'Perfil oculto',
            'headline' => 'Titular',
            'is_published' => false,
        ]);

        $this->get('/')->assertOk()->assertDontSee('Perfil oculto');
    }

    public function test_profile_limits_studies_to_featured_and_links_to_the_full_list(): void
    {
        $profile = Profile::query()->create([
            'full_name' => 'Ana Pérez',
            'headline' => 'Desarrollo de aplicaciones web',
            'bio' => 'Perfil verificado.',
            'is_published' => true,
        ]);

        Education::query()->create([
            'profile_id' => $profile->getKey(),
            'program' => 'Ingeniería de sistemas',
            'institution' => 'Universidad',
            'ended_on' => '2019-12-01',
            'is_visible' => true,
            'is_featured' => true,
        ]);

        Education::query()->create([
            'profile_id' => $profile->getKey(),
            'program' => 'Especialización complementaria',
            'institution' => 'Universidad',
            'ended_on' => '2022-12-01',
            'is_visible' => true,
            'is_featured' => false,
        ]);

        Certification::query()->create([
            'profile_id' => $profile->getKey(),
            'name' => 'Certificación de desarrollo',
            'issuer' => 'Entidad',
            'issued_on' => '2023-01-01',
            'is_visible' => true,
            'is_featured' => true,
        ]);

        Certification::query()->create([
            'profile_id' => $profile->getKey(),
            'name' => 'Certificación complementaria',
            'issuer' => 'Entidad',
            'issued_on' => '2021-01-01',
            'is_visible' => true,
            'is_featured' => false,
        ]);

        $this->get('/perfil')
            ->assertOk()
            ->assertSee('Ingeniería de sistemas')
            ->assertSee('Certificación de desarrollo')
            ->assertDontSee('Especialización complementaria')
            ->assertDontSee('Certificación complementaria')
            ->assertSee('Ver todos los estudios')
            ->assertSee(route('profile.studies'), false);

        $this->get('/perfil/estudios')
            ->assertOk()
            ->assertSee('Estudios y certificaciones')
            ->assertSee('Ingeniería de sistemas')
            ->assertSee('Especialización complementaria')
            ->assertSee('Certificación de desarrollo')
            ->assertSee('Certificación complementaria')
            ->assertSee('noindex, follow', false);
    }

    public function test_studies_page_requires_a_published_profile(): void
    {
        Profile::query()->create([
            'full_name' => 'Perfil oculto',
            'headline' => 'Titular',
            'is_published' => false,
        ]);

        $this->get('/perfil/estudios')->assertNotFound();
    }
}
