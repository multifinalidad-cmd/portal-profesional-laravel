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
            ->assertDontSee('google-adsense-account', false);

        $this->get('/ads.txt')->assertNotFound();
    }

    public function test_adsense_loads_and_publishes_ads_txt_when_configured(): void
    {
        config()->set('adsense.enabled', true);
        config()->set('adsense.client', 'ca-pub-1234567890123456');

        $this->get('/')
            ->assertOk()
            ->assertSee('adsbygoogle.js?client=ca-pub-1234567890123456', false)
            ->assertSee('google-adsense-account', false);

        $this->get('/ads.txt')
            ->assertOk()
            ->assertSee('google.com, pub-1234567890123456, DIRECT, f08c47fec0942fa0');
    }
}
