<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Railway's edge proxy terminates TLS and forwards plain HTTP internally,
        // so Laravel would otherwise generate http:// asset/URL links in production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
