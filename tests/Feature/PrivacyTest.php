<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Models\Page;
use Database\Seeders\LegalPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_consent_banner_and_preferences_entry_point_are_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Cookies y privacidad')
            ->assertSee('Solo necesarias')
            ->assertSee('data-open-cookie-preferences', false)
            ->assertSee('cookieConsent', false);
    }

    public function test_optional_scripts_are_not_injected_before_consent(): void
    {
        config()->set('analytics.enabled', true);
        config()->set('analytics.ga4_id', 'G-ABCDEFGHIJ');
        config()->set('adsense.enabled', true);
        config()->set('adsense.client', 'ca-pub-1234567890123456');

        $this->get('/')
            ->assertOk()
            ->assertSee('consent-scripts-config', false)
            ->assertSee('G-ABCDEFGHIJ')
            ->assertDontSee('googletagmanager.com', false)
            ->assertDontSee('pagead2.googlesyndication.com', false);
    }

    public function test_footer_only_links_published_legal_pages(): void
    {
        Page::query()->create([
            'title' => 'Política de privacidad',
            'slug' => 'politica-de-privacidad',
            'status' => PageStatus::Draft,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('/politica-de-privacidad', false);

        Page::query()->where('slug', 'politica-de-privacidad')->update([
            'status' => PageStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        app()->forgetScopedInstances();

        $this->get('/')
            ->assertOk()
            ->assertSee('/politica-de-privacidad', false)
            ->assertSee('Política de privacidad');
    }

    public function test_legal_seeder_creates_reviewable_draft_pages(): void
    {
        $this->seed(LegalPageSeeder::class);
        $this->seed(LegalPageSeeder::class);

        $this->assertSame(3, Page::query()->count());

        $privacy = Page::query()->where('slug', 'politica-de-privacidad')->firstOrFail();

        $this->assertSame(PageStatus::Draft, $privacy->status);
        $this->assertGreaterThanOrEqual(5, $privacy->blocks()->count());

        $cookies = Page::query()->where('slug', 'politica-de-cookies')->firstOrFail();
        $this->assertStringContainsString('cookie_consent', (string) $cookies->blocks()->pluck('content')->implode(' '));
    }

    public function test_published_legal_page_renders_its_blocks(): void
    {
        $this->seed(LegalPageSeeder::class);

        Page::query()->whereIn('slug', ['politica-de-cookies', 'politica-de-privacidad'])
            ->update(['status' => PageStatus::Published, 'published_at' => now()->subDay()]);

        app()->forgetScopedInstances();

        $this->get('/politica-de-cookies')
            ->assertOk()
            ->assertSee('Política de cookies')
            ->assertSee('Cookies necesarias')
            ->assertSee('cookie_consent')
            ->assertSee('/politica-de-privacidad', false);

        $this->get('/cotizar')
            ->assertOk()
            ->assertSee('/politica-de-privacidad', false)
            ->assertSee('Leer la política de privacidad');
    }

    public function test_csp_header_is_sent_on_public_pages(): void
    {
        $response = $this->get('/');
        $response->assertOk()->assertHeader('Content-Security-Policy');

        $policy = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("default-src 'self'", $policy);
        $this->assertStringContainsString("object-src 'none'", $policy);
        $this->assertStringContainsString("frame-ancestors 'self'", $policy);
        $this->assertStringContainsString("form-action 'self'", $policy);
        $this->assertStringContainsString("'unsafe-eval'", $policy);

        preg_match("/'nonce-([^']+)'/", $policy, $matches);
        $this->assertNotEmpty($matches[1] ?? null);
        $response->assertSee('nonce="'.$matches[1].'"', false);
    }

    public function test_csp_adds_google_domains_only_when_services_are_enabled(): void
    {
        $policy = (string) $this->get('/')->headers->get('Content-Security-Policy');
        $this->assertStringNotContainsString('googletagmanager.com', $policy);
        $this->assertStringNotContainsString('googlesyndication.com', $policy);

        config()->set('analytics.enabled', true);
        config()->set('analytics.ga4_id', 'G-ABCDEFGHIJ');
        config()->set('adsense.enabled', true);
        config()->set('adsense.client', 'ca-pub-1234567890123456');

        $policy = (string) $this->get('/')->headers->get('Content-Security-Policy');

        $this->assertStringContainsString('https://www.googletagmanager.com', $policy);
        $this->assertStringContainsString('https://pagead2.googlesyndication.com', $policy);
        $this->assertStringContainsString('https://googleads.g.doubleclick.net', $policy);
    }

    public function test_csp_can_be_disabled_and_does_not_cover_the_admin_panel(): void
    {
        config()->set('security.csp.enabled', false);

        $this->get('/')->assertHeaderMissing('Content-Security-Policy');

        config()->set('security.csp.enabled', true);

        $this->get('/admin')->assertHeaderMissing('Content-Security-Policy');
    }
}
