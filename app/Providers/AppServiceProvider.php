<?php

namespace App\Providers;

use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Faq;
use App\Models\JobOpening;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Observers\ContentObserver;
use App\Support\ContentCache;
use App\Support\Edition;
use Carbon\CarbonImmutable;
use Filament\Support\Facades\FilamentTimezone;
use Filament\Tables\Table;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Translation\Loader;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Edisi internasional: lang/intl berisi terjemahan panel admin (en.json) dan teks situs yang disesuaikan.
        if (Edition::isIntl()) {
            $this->callAfterResolving('translation.loader', fn (Loader $loader) => $loader->addPath(lang_path('intl')));
        }
    }

    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRateLimits();
        $this->configureContentCache();
        $this->configureMedia();
        $this->configureTrustedProxies();
        $this->configureEdition();
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(app()->isProduction());

        // Hosting bersama kadang meneruskan HTTPS lewat proxy: pastikan URL yang dibuat tetap https.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)->mixedCase()->letters()->numbers()->symbols()->uncompromised()
            : null);
    }

    /** Edisi internasional menampilkan jam di panel admin sesuai zona waktu bisnis (SITE_TIMEZONE). */
    protected function configureEdition(): void
    {
        if (Edition::isIntl()) {
            FilamentTimezone::set(Edition::timezone());
        }
    }

    protected function configureRateLimits(): void
    {
        // Formulir publik: 5/menit & 30/hari per IP.
        RateLimiter::for('forms', fn (Request $request) => [
            Limit::perMinute(5)->by('forms:m:'.$request->ip()),
            Limit::perDay(30)->by('forms:d:'.$request->ip()),
        ]);
    }

    protected function configureContentCache(): void
    {
        foreach ([Page::class, Service::class, CaseStudy::class, TeamMember::class, Testimonial::class, Client::class, Faq::class, PostCategory::class, Post::class, JobOpening::class, Setting::class] as $model) {
            $model::observe(ContentObserver::class);
        }

        foreach (['saved', 'deleted'] as $event) {
            Media::{$event}(fn () => ContentCache::flush());
        }

        // Urutan drag-and-drop disimpan lewat satu query massal (tanpa event model),
        // jadi cache konten dibersihkan manual agar urutan baru langsung tampil.
        Table::configureUsing(fn (Table $table) => $table->afterReordering(fn () => ContentCache::flush()));
    }

    /**
     * Bila situs di belakang Cloudflare/proxy, isi TRUSTED_PROXIES di .env agar
     * IP pengunjung asli yang dipakai (rate limit formulir tidak tercampur).
     */
    protected function configureTrustedProxies(): void
    {
        $proxies = config('app.trusted_proxies');

        if (filled($proxies)) {
            TrustProxies::at($proxies === '*' ? '*' : array_map('trim', explode(',', (string) $proxies)));
        }
    }

    protected function configureMedia(): void
    {
        // Simpan dimensi gambar asli (untuk width/height & mencegah layout shift).
        Event::listen(MediaHasBeenAddedEvent::class, function (MediaHasBeenAddedEvent $event): void {
            $media = $event->media;

            if (! str_starts_with((string) $media->mime_type, 'image/') || $media->getCustomProperty('width')) {
                return;
            }

            try {
                $size = @getimagesize($media->getPath());

                if ($size) {
                    $media->setCustomProperty('width', $size[0])->setCustomProperty('height', $size[1]);
                    $media->saveQuietly();
                }
            } catch (\Throwable) {
                // abaikan
            }
        });
    }
}
