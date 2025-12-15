<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;

class FilamentServiceProvider extends ServiceProvider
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
    Filament::serving(function () {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            auth()->logout();
            session()->invalidate();
            session()->regenerateToken();

            abort(403, 'Anda tidak memiliki akses ke admin panel.');
        }
    });

    }
}
