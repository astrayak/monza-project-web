<?php

namespace App\Providers;

use App\Models\FooterLink;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Setting;
use App\Models\Stat;
use App\Models\Step;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('site.settings', function () {
            try {
                return Cache::remember('monza.settings', 600, function () {
                    return Setting::query()->pluck('value', 'key')->all();
                });
            } catch (Throwable) {
                return [];
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Di production (Vercel) selalu pakai https, walau APP_URL masih http.
        // Tanpa ini, CSS/JS dimuat lewat http dan diblokir CSP browser.
        if ($this->app->environment('production')) {
            $url = (string) config('app.url');
            if ($url !== '' && str_starts_with($url, 'http://')) {
                config(['app.url' => 'https://'.substr($url, 7)]);
            }
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Semua konten situs di-cache. Saat admin mengubah konten lewat Eloquent,
        // cache langsung dibersihkan supaya perubahan tampil seketika.
        foreach ([
            Setting::class,
            Service::class,
            ServiceMedia::class,
            Project::class,
            Testimonial::class,
            Step::class,
            Stat::class,
            FooterLink::class,
        ] as $model) {
            $model::saved(fn () => $this->flushSiteCache());
            $model::deleted(fn () => $this->flushSiteCache());
        }

        View::composer('layouts.admin', function ($view) {
            $view->with('adminNavCounts', Cache::remember('monza.admin.nav_counts', 60, function () {
                return [
                    'services' => Service::count(),
                    'projects' => Project::count(),
                    'testimonials' => Testimonial::count(),
                    'steps' => Step::count(),
                    'stats' => Stat::count(),
                    'footer_links' => FooterLink::count(),
                    'admins' => \App\Models\Admin::count(),
                ];
            }));
        });
    }

    public function flushSiteCache(): void
    {
        foreach ([
            'monza.settings',
            'monza.home',
            'monza.footer_links',
            'monza.admin.nav_counts',
        ] as $key) {
            Cache::forget($key);
        }
    }
}
