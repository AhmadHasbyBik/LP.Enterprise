<?php

namespace App\Http\Middleware;

use App\Models\Service;
use App\Support\ContentCache;
use App\Support\Localized;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            // Lazy: bahasa baru ditetapkan oleh middleware rute SetLocale (berjalan setelah middleware ini).
            'locale' => fn () => app()->getLocale(),
            'defaultLocale' => config('site.default_locale'),
            'edition' => config('site.edition'),
            'site' => fn () => ContentCache::remember('shared.site', fn () => $this->site()),
            'nav' => fn () => ContentCache::remember('shared.nav', fn () => $this->nav()),
            't' => fn () => trans('site'),
            'flash' => [
                'success' => $request->session()->get('success'),
                'leadSubmitted' => (bool) $request->session()->get('lead_submitted'),
                'applied' => (bool) $request->session()->get('applied'),
            ],
        ];
    }

    protected function site(): array
    {
        $whatsapp = preg_replace('/\D+/', '', (string) Settings::get('whatsapp'));
        $message = (string) Settings::t('whatsapp_message');

        return [
            'name' => Settings::get('brand_name'),
            'company' => Settings::get('company_name'),
            'tagline' => Settings::t('tagline'),
            'email' => Settings::get('email'),
            'phone' => Settings::get('phone'),
            'hours' => Settings::t('hours'),
            'whatsapp' => $whatsapp ? [
                'number' => $whatsapp,
                'url' => 'https://wa.me/'.$whatsapp.($message ? '?text='.rawurlencode($message) : ''),
            ] : null,
            'socials' => collect(Settings::get('socials', []))->filter()->all(),
            'branches' => collect(Settings::get('branches', []))->map(fn (array $b) => [
                'name' => $b['name'][app()->getLocale()] ?? $b['name'][config('site.default_locale')] ?? '',
                'isHq' => (bool) ($b['is_hq'] ?? false),
                'address' => $b['address'] ?? '',
                'city' => $b['city'] ?? '',
                'province' => $b['province'] ?? '',
                'postalCode' => $b['postal_code'] ?? '',
                'phone' => $b['phone'] ?? null,
                'email' => $b['email'] ?? null,
                'mapsUrl' => $b['maps_url'] ?? null,
                'lat' => isset($b['lat']) ? (float) $b['lat'] : null,
                'lng' => isset($b['lng']) ? (float) $b['lng'] : null,
                'hours' => $b['hours'][app()->getLocale()] ?? null,
            ])->values()->all(),
            'analytics' => [
                'ga4' => Settings::get('ga4_id'),
                'pixel' => Settings::get('meta_pixel_id'),
            ],
            'appearance' => collect(Settings::get('appearance', []))
                ->map(fn ($v, $k) => in_array($k, ['hero_video', 'hero_poster'], true) && filled($v) && ! str_starts_with((string) $v, 'http') ? Storage::disk('public')->url($v) : $v)
                ->all(),
            'cookieBanner' => (bool) Settings::get('cookie_banner', true),
            'year' => now()->year,
        ];
    }

    protected function nav(): array
    {
        $routes = ['home', 'about', 'services.index', 'cases.index', 'insights.index', 'careers.index', 'contact', 'privacy'];

        return [
            'routes' => collect($routes)->mapWithKeys(fn ($r) => [$r => Localized::route($r)])->all(),
            'contactStore' => Localized::route('contact.store'),
            'primary' => [
                ['key' => 'services', 'label' => __('site.nav.services'), 'href' => Localized::route('services.index')],
                ['key' => 'cases', 'label' => __('site.nav.cases'), 'href' => Localized::route('cases.index')],
                ['key' => 'about', 'label' => __('site.nav.about'), 'href' => Localized::route('about')],
                ['key' => 'insights', 'label' => __('site.nav.insights'), 'href' => Localized::route('insights.index')],
                ['key' => 'careers', 'label' => __('site.nav.careers'), 'href' => Localized::route('careers.index')],
            ],
            'services' => Service::query()->published()->orderBy('sort')->get()->map(fn (Service $s) => [
                'title' => $s->title,
                'icon' => $s->icon,
                'href' => Localized::route('services.show', ['slug' => $s->slugFor()]),
            ])->all(),
        ];
    }
}
