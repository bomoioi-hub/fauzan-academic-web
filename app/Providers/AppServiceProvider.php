<?php

namespace App\Providers;

use App\Services\SettingService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class);
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        if (config('app.force_https')) {
            URL::forceScheme('https');
        }

        // URL media publik mengikuti alamat yang sedang diakses (aman bila APP_URL belum disesuaikan).
        if (! $this->app->runningInConsole()) {
            config(['filesystems.disks.public.url' => rtrim(url('/uploads'), '/')]);
        }

        Password::defaults(fn () => Password::min(8)->letters()->mixedCase()->numbers());

        RateLimiter::for('login', fn (Request $r) => [
            Limit::perMinute(5)->by(strtolower((string) $r->input('email')) . '|' . $r->ip()),
            Limit::perMinute(20)->by($r->ip()),
        ]);
        RateLimiter::for('register', fn (Request $r) => Limit::perHour(10)->by($r->ip()));
        RateLimiter::for('contact', fn (Request $r) => Limit::perHour(5)->by($r->ip()));
        RateLimiter::for('reader', fn (Request $r) => Limit::perMinute(60)->by(optional($r->user())->id ?: $r->ip()));

        View::composer('*', function ($view) {
            static $shared = null;
            $shared ??= ['settings' => app(SettingService::class)];
            $view->with($shared);
        });
    }
}
