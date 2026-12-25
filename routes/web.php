<?php

use App\Http\Controllers\Site\AboutController;
use App\Http\Controllers\Site\CareerController;
use App\Http\Controllers\Site\CaseStudyController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\InsightController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PreviewController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\ServiceController;
use App\Http\Middleware\SetLocale;
use App\Support\Edition;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Situs publik multibahasa
|--------------------------------------------------------------------------
| Bahasa default tanpa prefix, bahasa lain memakai prefix: /en/... (edisi internasional: Inggris di "/", Indonesia di "/id").
| Path tiap rute diambil dari config/site.php → routes.
*/

Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

Route::get(Edition::slug('pratinjau').'/{type}/{id}/{locale?}', PreviewController::class)
    ->middleware('signed')
    ->whereIn('locale', config('site.locales'))
    ->name('preview');

foreach (config('site.locales') as $locale) {
    // Kunci rute mengandung titik (mis. "services.index"), jadi ambil array-nya langsung — bukan notasi titik config().
    $routes = config('site.routes');
    $path = fn (string $key) => $routes[$key][$locale] ?? throw new LogicException("Path rute [{$key}] untuk bahasa [{$locale}] belum diatur di config/site.php.");
    $prefix = $locale === config('site.default_locale') ? '' : $locale;

    Route::middleware(SetLocale::class.':'.$locale)
        ->prefix($prefix)
        ->name("{$locale}.")
        ->group(function () use ($path) {
            Route::get($path('home') === '' ? '/' : $path('home'), HomeController::class)->name('home');
            Route::get($path('about'), AboutController::class)->name('about');

            Route::get($path('services.index'), [ServiceController::class, 'index'])->name('services.index');
            Route::get($path('services.show'), [ServiceController::class, 'show'])->name('services.show');

            Route::get($path('cases.index'), [CaseStudyController::class, 'index'])->name('cases.index');
            Route::get($path('cases.show'), [CaseStudyController::class, 'show'])->name('cases.show');

            Route::get($path('insights.index'), [InsightController::class, 'index'])->name('insights.index');
            Route::get($path('insights.rss'), [InsightController::class, 'rss'])->name('insights.rss');
            Route::get($path('insights.show'), [InsightController::class, 'show'])->name('insights.show');

            Route::get($path('careers.index'), [CareerController::class, 'index'])->name('careers.index');
            Route::get($path('careers.show'), [CareerController::class, 'show'])->name('careers.show');
            Route::post($path('careers.apply'), [CareerController::class, 'apply'])->middleware('throttle:forms')->name('careers.apply');

            Route::get($path('contact'), [ContactController::class, 'show'])->name('contact');
            Route::post($path('contact.store'), [ContactController::class, 'store'])->middleware('throttle:forms')->name('contact.store');
            Route::get($path('contact.thanks'), [ContactController::class, 'thanks'])->name('contact.thanks');

            Route::get($path('privacy'), [PageController::class, 'privacy'])->name('privacy');
        });
}

// 404 bermerek untuk URL yang tidak dikenal (melewati middleware web agar props bersama tersedia).
Route::fallback(function () {
    $segment = request()->segment(1);
    $locale = in_array($segment, config('site.locales'), true) ? $segment : config('site.default_locale');
    app()->setLocale($locale);

    abort(404);
});
