@php
    $seo = $page['props']['seo'] ?? [];
    $nonce = app()->bound('csp-nonce') ? app('csp-nonce') : null;
    $settings = \App\Support\Settings::all();
    $verification = $settings['google_site_verification'] ?? null;
    $bootPreloader = ($settings['appearance']['preloader'] ?? true) !== false;
    $robots = !empty($seo['noindex']) ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#f2f0f7">
        <meta name="color-scheme" content="light">
        <meta name="format-detection" content="telephone=no">

        {{-- SEO dirender di server (tanpa SSR Node) — dikelola ulang oleh <Head> Inertia saat navigasi. --}}
        <title data-inertia="">{{ $seo['title'] ?? config('app.name') }}</title>
        <meta name="description" content="{{ $seo['description'] ?? '' }}" data-inertia="description">
        <meta name="robots" content="{{ $robots }}" data-inertia="robots">
        @isset($seo['canonical'])
            <link rel="canonical" href="{{ $seo['canonical'] }}" data-inertia="canonical">
        @endisset
        @foreach ($seo['alternates'] ?? [] as $alt)
            <link rel="alternate" hreflang="{{ $alt['hreflang'] }}" href="{{ $alt['href'] }}" data-inertia="alt-{{ $alt['hreflang'] }}">
        @endforeach

        <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}" data-inertia="og:type">
        <meta property="og:site_name" content="{{ $seo['siteName'] ?? config('app.name') }}" data-inertia="og:site_name">
        <meta property="og:title" content="{{ $seo['title'] ?? '' }}" data-inertia="og:title">
        <meta property="og:description" content="{{ $seo['description'] ?? '' }}" data-inertia="og:description">
        <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}" data-inertia="og:url">
        <meta property="og:locale" content="{{ $seo['locale'] ?? config('site.og_locales')[app()->getLocale()] }}" data-inertia="og:locale">
        @isset($seo['image'])
            <meta property="og:image" content="{{ $seo['image'] }}" data-inertia="og:image">
            <meta property="og:image:width" content="1200" data-inertia="og:image:width">
            <meta property="og:image:height" content="630" data-inertia="og:image:height">
        @endisset
        @if (!empty($seo['article']['publishedTime']))
            <meta property="article:published_time" content="{{ $seo['article']['publishedTime'] }}" data-inertia="article:published_time">
        @endif
        <meta name="twitter:card" content="summary_large_image" data-inertia="twitter:card">
        <meta name="twitter:title" content="{{ $seo['title'] ?? '' }}" data-inertia="twitter:title">
        <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}" data-inertia="twitter:description">
        @isset($seo['image'])
            <meta name="twitter:image" content="{{ $seo['image'] }}" data-inertia="twitter:image">
        @endisset
        @if ($verification)
            <meta name="google-site-verification" content="{{ $verification }}">
        @endif

        @foreach ($seo['jsonLd'] ?? [] as $i => $schema)
            <script type="application/ld+json" data-inertia="jsonld-{{ $i }}">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        @endforeach

        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="{{ \App\Support\Edition::pick('/site.webmanifest', '/site.en.webmanifest') }}">
        <link rel="alternate" type="application/rss+xml" title="RSS" href="{{ \App\Support\Localized::route('insights.rss') }}">

        {{-- Penanda awal: JS aktif, kunjungan pertama (preloader), preferensi gerak. --}}
        <script @if($nonce) nonce="{{ $nonce }}" @endif>
            (function (d) {
                var h = d.documentElement;
                h.classList.remove('no-js');
                h.classList.add('js');
                try {
                    if (!sessionStorage.getItem('arus:visited')) h.classList.add('is-first-visit');
                    // Halaman pendaratan pertama untuk atribusi prospek.
                    if (!sessionStorage.getItem('arus:landing')) sessionStorage.setItem('arus:landing', location.pathname + location.search);
                } catch (e) {}
            })(document);
        </script>

        {{-- Font kritis dimuat paralel dengan JS: tidak ada pergantian font (CLS) saat hero dirender. --}}
        @foreach (['bricolage-grotesque/files/bricolage-grotesque-latin-standard-normal.woff2', 'instrument-sans/files/instrument-sans-latin-wght-normal.woff2'] as $font)
            <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset('node_modules/@fontsource-variable/'.$font) }}" crossorigin>
        @endforeach
        @vite(['resources/css/app.css', 'resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
        <x-inertia::head />
    </head>
    <body>
        @if ($bootPreloader)
            {{-- Preloader statis: tampil sejak HTML+CSS tiba (kunjungan pertama), lalu diambil alih React. --}}
            <div id="boot-preloader" class="boot-preloader" aria-hidden="true">
                <div class="flex items-end gap-2">
                    <span class="boot-bar h-[2.475rem] bg-paper-100"></span>
                    <span class="boot-bar h-[4.05rem] bg-cargo-500"></span>
                    <span class="boot-bar h-[3.15rem] bg-paper-100"></span>
                    <span class="display ml-4 text-4xl leading-none tracking-[-0.04em]">arus</span>
                </div>
                <span id="boot-count" class="num text-[clamp(3rem,10vw,8rem)] leading-none">000</span>
            </div>
            <script @if($nonce) nonce="{{ $nonce }}" @endif>
                (function () {
                    var el = document.getElementById('boot-count');
                    if (!document.documentElement.classList.contains('is-first-visit') || !el) return;
                    (function tick() {
                        if (!el.isConnected) return;
                        var p = Math.min(1, performance.now() / 800);
                        el.textContent = String(Math.round((1 - Math.pow(1 - p, 3)) * 100)).padStart(3, '0');
                        if (p < 1) requestAnimationFrame(tick);
                    })();
                })();
            </script>
        @endif
        <x-inertia::app />
        <noscript>
            <div style="padding:2rem;font-family:system-ui;background:#0e0a1a;color:#f2f0f7">
                {{ app()->getLocale() === 'en' ? 'Please enable JavaScript for the best experience.' : 'Aktifkan JavaScript untuk pengalaman terbaik.' }}
            </div>
        </noscript>
    </body>
</html>
