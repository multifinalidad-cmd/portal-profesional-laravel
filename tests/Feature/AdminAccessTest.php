<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_login_page_is_available(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_administrators_and_editors_can_access_the_panel(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertTrue(User::factory()->admin()->make()->canAccessPanel($panel));
        $this->assertTrue(User::factory()->make()->canAccessPanel($panel));
    }

    public function test_multi_factor_authentication_is_optional_in_testing(): void
    {
        $this->assertFalse(Filament::getPanel('admin')->isMultiFactorAuthenticationRequired());
        $this->assertTrue(Filament::getPanel('admin')->hasMultiFactorAuthentication());
    }

    public function test_administrator_can_open_the_dashboard_without_mfa_in_testing(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_administrators_are_detected_by_role(): void
    {
        $this->assertTrue(User::factory()->admin()->make()->isAdmin());
        $this->assertFalse(User::factory()->make()->isAdmin());
        $this->assertTrue(User::factory()->make()->canManageContent());
    }
}
