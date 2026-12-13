<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // The Next.js server calls the API for visitors and forwards their address.
        TrustProxies::at(config('gabacloud.trusted_proxies'));

        // Sign-in and registration: limited per email and visitor address.
        RateLimiter::for('auth', fn (Request $request) => [
            Limit::perMinute(10)->by('auth:'.strtolower((string) $request->input('email')).'|'.$request->ip()),
            Limit::perMinute(60)->by('auth-ip:'.$request->ip()),
        ]);

        RateLimiter::for('reading', fn (Request $request) => Limit::perMinute(60)->by('reading:'.$request->ip()));
        RateLimiter::for('summary', fn (Request $request) => Limit::perMinute(10)->by('summary:'.$request->ip()));
    }
}
