<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
          //$this->registerPolicies();

        // Gate para administradores
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        // Gate para cajeros
        Gate::define('cajero', function ($user) {
            return $user->role === 'cajero';
        });
    }
}
