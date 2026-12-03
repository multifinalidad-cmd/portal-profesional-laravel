<?php

namespace Tests\Feature;

use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_exposes_organization_and_faq_structured_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('application/ld+json', false)
            ->assertSee('"@type":"ProfessionalService"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"Question"', false);
    }

    public function test_quote_page_exposes_contact_page_and_breadcrumb_data(): void
    {
        $this->get(route('quote'))
            ->assertOk()
            ->assertSee('"@type":"ContactPage"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('<link rel="canonical" href="'.route('quote').'"', false);
    }

    public function test_published_profile_exposes_person_data(): void
    {
        Profile::query()->create([
            'full_name' => 'Persona de prueba',
            'headline' => 'Desarrollo web',
            'bio' => 'Biografía verificable para la prueba de datos estructurados.',
            'location' => 'Colombia',
            'is_published' => true,
        ]);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('"@type":"Person"', false)
            ->assertSee('"@type":"ProfilePage"', false)
            ->assertSee('Persona de prueba', false);
    }
}
