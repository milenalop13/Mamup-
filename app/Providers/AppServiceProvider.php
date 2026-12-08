<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- Importante

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Forzar HTTPS solo cuando estemos en el servidor (producción)
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}