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
        // Behind Render's proxy the app sees http; build every URL as https in production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
