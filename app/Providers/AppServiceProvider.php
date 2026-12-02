<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->share('site', config('site'));

        Gate::define('manageSettings', fn (User $user): bool => $user->isAdmin());
        Gate::define('manageUsers', fn (User $user): bool => $user->isAdmin());
        Gate::define('manageContent', fn (User $user): bool => $user->canManageContent());
    }
}
