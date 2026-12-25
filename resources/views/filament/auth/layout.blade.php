@php
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;
    $renderHookScopes = $livewire?->getRenderHookScopes();
    $hub = \App\Support\Edition::pick(...); // kode hub di peta per edisi
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="ar-auth">
        {{-- Visual merek (CSS/SVG saja) --}}
        <aside class="ar-auth-visual" aria-hidden="true">
            <div class="ar-auth-grain"></div>
            <div class="ar-auth-grid"></div>

            {{-- Peta jaringan rute: hub & jalur dengan kiriman yang bergerak --}}
            <svg class="ar-auth-map" viewBox="0 0 480 520" preserveAspectRatio="xMidYMax meet" fill="none">
                <path class="ar-route" pathLength="1" style="--i: 0" d="M70 150 Q90 200 150 300"/>
                <path class="ar-route-flow" style="--i: 0" d="M70 150 Q90 200 150 300"/>
                <path class="ar-route" pathLength="1" style="--i: 1" d="M150 300 Q210 280 270 330"/>
                <path class="ar-route-flow" style="--i: 1" d="M150 300 Q210 280 270 330"/>
                <path class="ar-route" pathLength="1" style="--i: 2" d="M270 330 Q340 340 400 290"/>
                <path class="ar-route-flow" style="--i: 2" d="M270 330 Q340 340 400 290"/>
                <path class="ar-route" pathLength="1" style="--i: 3" d="M270 330 Q310 260 320 200"/>
                <path class="ar-route-flow" style="--i: 3" d="M270 330 Q310 260 320 200"/>
                <path class="ar-route" pathLength="1" style="--i: 4" d="M320 200 Q380 220 400 290"/>
                <path class="ar-route-flow" style="--i: 4" d="M320 200 Q380 220 400 290"/>
                <path class="ar-route" pathLength="1" style="--i: 5" d="M270 330 Q300 370 300 400"/>
                <path class="ar-route-flow" style="--i: 5" d="M270 330 Q300 370 300 400"/>
                <path class="ar-route" pathLength="1" style="--i: 6" d="M150 300 Q220 200 320 200"/>
                <path class="ar-route-flow" style="--i: 6" d="M150 300 Q220 200 320 200"/>
                <g class="ar-hub" style="--i: 0"><circle class="ar-hub-ring" cx="70" cy="150" r="12"/><circle class="ar-hub-dot" cx="70" cy="150" r="5"/><text class="ar-hub-label" x="82" y="138">{{ $hub('MES', 'SEA') }}</text></g>
                <g class="ar-hub" style="--i: 1"><circle class="ar-hub-ring" cx="150" cy="300" r="12"/><circle class="ar-hub-dot" cx="150" cy="300" r="5"/><text class="ar-hub-label" x="162" y="288">{{ $hub('JKT', 'LAX') }}</text></g>
                <g class="ar-hub" style="--i: 2"><circle class="ar-hub-ring" cx="270" cy="330" r="12"/><circle class="ar-hub-dot" cx="270" cy="330" r="5"/><text class="ar-hub-label" x="282" y="318">{{ $hub('SUB', 'DFW') }}</text></g>
                <g class="ar-hub" style="--i: 3"><circle class="ar-hub-ring" cx="320" cy="200" r="12"/><circle class="ar-hub-dot" cx="320" cy="200" r="5"/><text class="ar-hub-label" x="332" y="188">{{ $hub('BPN', 'CHI') }}</text></g>
                <g class="ar-hub" style="--i: 4"><circle class="ar-hub-ring" cx="400" cy="290" r="12"/><circle class="ar-hub-dot" cx="400" cy="290" r="5"/><text class="ar-hub-label" x="412" y="278">{{ $hub('UPG', 'NYC') }}</text></g>
                <g class="ar-hub" style="--i: 5"><circle class="ar-hub-ring" cx="300" cy="400" r="12"/><circle class="ar-hub-dot" cx="300" cy="400" r="5"/><text class="ar-hub-label" x="312" y="388">{{ $hub('DPS', 'MIA') }}</text></g>
            </svg>

            <div class="ar-auth-copy">
                <div class="ar-auth-logo">@include('filament.components.brand-logo')</div>
                <p class="ar-auth-eyebrow">{{ __('Panel admin') }}</p>
                <blockquote class="ar-auth-quote">
                    {{ __('Setiap kiriman,') }}<br><em>{{ __('terlihat.') }}</em>
                </blockquote>
                <p class="ar-auth-caption">{{ __('Dari order masuk hingga bukti terima, data di sini menjaga setiap kiriman tepat waktu, aman, dan terlacak.') }}</p>
            </div>

            <div class="ar-auth-meta">
                <span>&copy; {{ now()->year }} {{ \App\Support\Settings::get('company_name', config('app.name')) }}</span>
                <span class="ar-auth-dot"></span>
                <span>{{ __('Akses terbatas untuk tim internal') }}</span>
            </div>
        </aside>

        {{-- Formulir --}}
        <main class="ar-auth-main" id="fi-main-content" tabindex="-1">
            {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

            <div class="ar-auth-panel">
                {{ $slot }}
            </div>

            <p class="ar-auth-footnote">{{ __('Butuh akses? Hubungi administrator situs.') }}</p>

            {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
        </main>
    </div>
</x-filament-panels::layout.base>
