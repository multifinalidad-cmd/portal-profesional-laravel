<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public static function publicRoutes(): array
    {
        return [
            'inicio' => ['/'],
            'perfil' => ['/perfil'],
            'servicios' => ['/servicios'],
            'proyectos' => ['/proyectos'],
            'blog' => ['/blog'],
            'contacto' => ['/contacto'],
        ];
    }

    #[DataProvider('publicRoutes')]
    public function test_public_pages_respond_successfully(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public function test_unknown_page_returns_custom_404(): void
    {
        $this->get('/esta-pagina-no-existe')
            ->assertNotFound()
            ->assertSee('Página no encontrada');
    }

    public function test_placeholder_site_is_not_indexable(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_public_registration_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
