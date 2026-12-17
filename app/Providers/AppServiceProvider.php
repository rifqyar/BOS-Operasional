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
        $appUrl = config('app.url');
        if (is_string($appUrl) && $appUrl !== '' && ! str_contains($appUrl, 'localhost')) {
            $parsedPath = trim((string) parse_url($appUrl, PHP_URL_PATH), '/');
            if ($parsedPath !== '') {
                URL::forceRootUrl($appUrl);
            }
            if (str_starts_with($appUrl, 'https://')) {
                URL::forceScheme('https');
            }
        }
    }
}
