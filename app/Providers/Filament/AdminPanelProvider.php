<?php

namespace App\Providers\Filament;

use App\Support\SiteSettings;
use Filament\Actions\Action;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->font('Nunito')
            ->brandName((string) SiteSettings::get('brand', config('site.brand')))
            ->favicon(asset('favicon.svg'))
            ->login()
            ->passwordReset()
            ->profile()
            ->multiFactorAuthentication(
                providers: [
                    AppAuthentication::make()
                        ->recoverable()
                        ->brandName(config('site.brand')),
                ],
                // MFA obligatorio fuera de desarrollo/pruebas. En local se
                // mantiene disponible como opción, pero no bloquea el acceso.
                isRequired: ! app()->environment('local', 'testing'),
            )
            ->colors([
                // Teal 600 se oscurece para que el texto blanco de los botones
                // mantenga contraste AA (4.5:1) sobre el color de marca.
                'primary' => [600 => '#0f766e', 700 => '#115e59'] + Color::Teal,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            // Acceso directo a la parte pública desde el panel, sin cerrar la
            // sesión de administración. Abre el inicio en otra pestaña.
            ->navigationItems([
                NavigationItem::make('Ver sitio')
                    ->url(fn (): string => route('home'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt')
                    ->sort(1),
            ])
            ->userMenuItems([
                'view-site' => Action::make('viewSite')
                    ->label('Ver sitio público')
                    ->icon('heroicon-o-globe-alt')
                    ->url(fn (): string => route('home'), shouldOpenInNewTab: true),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
