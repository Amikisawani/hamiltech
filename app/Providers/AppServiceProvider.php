<?php

namespace App\Providers;

use App\Models\Commande;
use App\Support\VercelRuntime;
use App\View\Composers\AdminComposer;
use App\View\Composers\SiteComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        VercelRuntime::configure($this->app);
    }

    public function boot(): void
    {
        VercelRuntime::ensureDatabase();

        Schema::defaultStringLength(191);

        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinutes(15, 5)->by($request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('quote', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('uploads', function (Request $request) {
            return Limit::perMinute(20)->by(optional($request->user())->id ?: $request->ip());
        });

        Route::bind('quote', fn (string $value) => Commande::query()->findOrFail($value));

        View::composer('layouts.public', SiteComposer::class);
        View::composer('layouts.admin', AdminComposer::class);
        View::composer('site.*', SiteComposer::class);
    }
}
