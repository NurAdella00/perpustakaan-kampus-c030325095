<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        (str_contains(config('app.url'), 'https://') || env('APP_ENV') === 'production' || isset($_SERVER['VERCEL'])) {
            URL::forceScheme('https');
        }
    }
}