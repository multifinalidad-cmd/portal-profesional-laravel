<?php

namespace App\Providers;

use App\Models\User;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(SiteContent::class, fn (): SiteContent => new SiteContent);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ViewFacade::composer(
            ['layouts.app', 'home', 'profile', 'quote', 'projects.*', 'services.*', 'blog.*', 'pages.*', 'errors.*', 'components.site.*'],
            function (View $view): void {
                $view->with('site', app(SiteContent::class)->toArray());
            },
        );

        Gate::define('manageSettings', fn (User $user): bool => $user->isAdmin());
        Gate::define('manageUsers', fn (User $user): bool => $user->isAdmin());
        Gate::define('manageContent', fn (User $user): bool => $user->canManageContent());
    }
}
