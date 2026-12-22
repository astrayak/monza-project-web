<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\FooterLinkController;
use App\Http\Controllers\Admin\MarqueeItemController;
use App\Http\Controllers\Admin\MediaUploadController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StatController;
use App\Http\Controllers\Admin\StepController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\CountVisit;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->middleware(CountVisit::class)->name('home');
Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

Route::get('locale/{locale}', function (Illuminate\Http\Request $request, string $locale) {
    if (in_array($locale, ['id', 'en'], true)) {
        $request->session()->put('locale', $locale);
        cookie()->queue(cookie()->forever('locale', $locale));
    }

    // Hanya boleh kembali ke halaman di domain sendiri.
    $previous = url()->previous(route('home'));
    $host = parse_url($previous, PHP_URL_HOST);
    if (! is_string($host) || strcasecmp($host, $request->getHost()) !== 0) {
        $previous = route('home');
    }

    return redirect()->to($previous);
})->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Panel Admin (rahasia, tanpa tautan dari situs publik)
|--------------------------------------------------------------------------
| Path default: /_superadmin (ubah lewat ADMIN_PATH di .env).
| Tidak ada route pendaftaran. Pengunjung tidak bisa membuat akun.
*/
(function () {
    $registerAdmin = function (string $path, string $namePrefix) {
        Route::prefix($path)->name($namePrefix)->group(function () {
            Route::middleware('guest:admin')->group(function () {
                Route::get('login', [AuthController::class, 'showLogin'])->name('login');
                Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
            });

            Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:admin')->name('logout');

            Route::middleware('auth:admin')->group(function () {
                Route::get('/', DashboardController::class)->name('dashboard');

                Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
                Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

                Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
                Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

                Route::resource('services', ServiceController::class)->except('show');
                Route::delete('services/{service}/media/{media}', [ServiceController::class, 'destroyMedia'])->name('services.media.destroy');
                Route::resource('projects', ProjectController::class)->except('show');
                Route::resource('testimonials', TestimonialController::class)->except('show');
                Route::resource('steps', StepController::class)->except('show');
                Route::resource('stats', StatController::class)->except('show');

                Route::resource('footer-links', FooterLinkController::class)->except('show')->parameters(['footer-links' => 'footerLink']);
                Route::resource('marquee-items', MarqueeItemController::class)->except('show')->parameters(['marquee-items' => 'marqueeItem']);
                Route::post('media/sign-upload', [MediaUploadController::class, 'sign'])->middleware('throttle:40,1')->name('media.sign');
                Route::post('translate', [TranslationController::class, 'translate'])->middleware('throttle:120,1')->name('translate');
                Route::resource('admin-users', AdminUserController::class)->except('show')->parameters(['admin-users' => 'adminUser']);

                Route::get('activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
            });
        });
    };

    // Path utama selalu /_syssuperadmin agar tidak bergantung pada env Vercel.
    $registerAdmin('_syssuperadmin', 'admin.');

    // Path tambahan dari ADMIN_PATH (bila berbeda).
    $configured = trim((string) config('admin.path'), '/');
    if ($configured !== '' && $configured !== '_syssuperadmin') {
        $registerAdmin($configured, 'admin.alt.');
    }
})();
