<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdSenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_adsense_is_disabled_by_default(): void
    {
        config()->set('adsense.enabled', false);
        config()->set('adsense.client', null);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('adsbygoogle.js', false)
            ->assertDontSee('google-adsense-account', false)
            ->assertDontSee('consent-scripts-config', false);

        $this->get('/ads.txt')->assertNotFound();
    }

    public function test_adsense_waits_for_consent_before_loading_the_script(): void
    {
        config()->set('adsense.enabled', true);
        config()->set('adsense.client', 'ca-pub-1234567890123456');

        $this->get('/')
            ->assertOk()
            ->assertSee('google-adsense-account', false)
            ->assertSee('consent-scripts-config', false)
            ->assertSee('ca-pub-1234567890123456')
            ->assertDontSee('pagead2.googlesyndication.com', false);

        $this->get('/ads.txt')
            ->assertOk()
            ->assertSee('google.com, pub-1234567890123456, DIRECT, f08c47fec0942fa0');
    }

    public function test_invalid_adsense_client_is_ignored(): void
    {
        config()->set('adsense.enabled', true);
        config()->set('adsense.client', 'no-es-un-id');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('google-adsense-account', false)
            ->assertDontSee('consent-scripts-config', false);
    }
}
