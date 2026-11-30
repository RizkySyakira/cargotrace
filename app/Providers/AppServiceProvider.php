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
        $host = request()->getHost();
        $isLocal = in_array($host, ['127.0.0.1', 'localhost']) || str_ends_with($host, '.test') || str_ends_with($host, '.local');

        if (!$isLocal || app()->environment('production') || str_contains($host, 'railway.app') || request()->header('X-Forwarded-Proto') === 'https' || isset($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            URL::forceScheme('https');
        }
    }
}
