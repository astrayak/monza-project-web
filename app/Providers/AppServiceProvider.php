<?php

namespace App\Providers;

use App\Models\FooterLink;
use App\Models\MarqueeItem;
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
    /** Kunci cache beranda dipakai bersama oleh HomeController dan flushSiteCache. */
    public const HOME_CACHE_KEY = 'monza.home.v4';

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
        // Di production (Vercel) selalu pakai https dan domain yang sedang dibuka,
        // walau APP_URL masih http atau domain lama. Tanpa ini, CSS/JS bisa
        // dimuat lewat http (diblokir CSP) atau tautan memakai domain lama.
        // Di localhost (127.0.0.1/localhost) tidak dipaksa, jadi localhost tetap jalan.
        if ($this->app->environment('production') && ! $this->app->runningInConsole()) {
            $host = strtolower((string) request()->getHost());
            $isLocal = in_array($host, ['localhost', '127.0.0.1', '::1', ''], true);

            if (! $isLocal) {
                config(['app.url' => 'https://'.$host]);
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }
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
            MarqueeItem::class,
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
                    'marquee_items' => MarqueeItem::count(),
                    'admins' => \App\Models\Admin::count(),
                ];
            }));
        });
    }

    public function flushSiteCache(): void
    {
        foreach ([
            'monza.settings',
            self::HOME_CACHE_KEY,
            'monza.home',
            'monza.home.v2',
            'monza.home.v3',
            'monza.footer_links',
            'monza.admin.nav_counts',
        ] as $key) {
            Cache::forget($key);
        }
    }
}
