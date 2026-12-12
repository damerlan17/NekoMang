<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('website', function (Request $request) {

            return Limit::perMinute(120)
                ->by('website:' . $request->ip());
        });

        RateLimiter::for('login-requests', function (Request $request) {

            return Limit::perMinute(10)
                ->by('login-requests:' . $request->ip());
        });
    }
}
