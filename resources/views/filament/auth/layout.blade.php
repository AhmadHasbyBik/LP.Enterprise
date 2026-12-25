@php
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;
    $renderHookScopes = $livewire?->getRenderHookScopes();
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="rk-auth">
        {{-- Visual merek (CSS/SVG saja) --}}
        <aside class="rk-auth-visual" aria-hidden="true">
            <div class="rk-auth-grain"></div>
            <div class="rk-auth-grid"></div>

            {{-- Gambar rangka baja portal: digambar ulang garis demi garis saat halaman dibuka --}}
            <svg class="rk-auth-frame" viewBox="0 0 480 520" preserveAspectRatio="xMidYMax meet" fill="none">
                <g class="rk-frame-dim">
                    <path pathLength="1" d="M40 508H440"/>
                    <path pathLength="1" d="M40 500v16M160 500v16M280 500v16M400 500v16M440 500v16"/>
                    <path pathLength="1" d="M18 480V200M10 480h16M10 200h16"/>
                </g>
                <text class="rk-frame-label" x="88" y="500">{{ \App\Support\Edition::pick('6.000', '20′-0″') }}</text>
                <text class="rk-frame-label" x="208" y="500">{{ \App\Support\Edition::pick('6.000', '20′-0″') }}</text>
                <text class="rk-frame-label" x="328" y="500">{{ \App\Support\Edition::pick('6.000', '20′-0″') }}</text>
                <text class="rk-frame-label" x="24" y="344" transform="rotate(-90 24 344)">{{ \App\Support\Edition::pick('+8.400', '+28′-0″') }}</text>
                <g class="rk-frame-line">
                    <path pathLength="1" d="M40 480V200M160 480V164M280 480V164M400 480V200"/>
                    <path pathLength="1" d="M28 206 220 110 412 206"/>
                    <path pathLength="1" d="M40 330H400"/>
                    <path pathLength="1" d="M30 480H450"/>
                </g>
                <g class="rk-frame-line rk-frame-brace">
                    <path pathLength="1" d="M160 330 280 480M160 480 280 330"/>
                    <path pathLength="1" d="M40 200 160 330"/>
                </g>
                <g class="rk-frame-node">
                    <circle cx="40" cy="330" r="4"/><circle cx="160" cy="330" r="4"/><circle cx="280" cy="330" r="4"/><circle cx="400" cy="330" r="4"/>
                    <circle cx="220" cy="110" r="5"/>
                </g>
            </svg>

            <div class="rk-auth-copy">
                <div class="rk-auth-logo">@include('filament.components.brand-logo')</div>
                <p class="rk-auth-eyebrow">{{ __('Panel admin') }}</p>
                <blockquote class="rk-auth-quote">
                    {{ __('Setiap proyek,') }}<br><em>{{ __('terukur.') }}</em>
                </blockquote>
                <p class="rk-auth-caption">{{ __('Dari gambar kerja hingga serah terima, data di sini menjaga setiap proyek tetap presisi, selamat, dan tuntas.') }}</p>
            </div>

            <div class="rk-auth-meta">
                <span>&copy; {{ now()->year }} {{ \App\Support\Settings::get('company_name', config('app.name')) }}</span>
                <span class="rk-auth-dot"></span>
                <span>{{ __('Akses terbatas untuk tim internal') }}</span>
            </div>
        </aside>

        {{-- Formulir --}}
        <main class="rk-auth-main" id="fi-main-content" tabindex="-1">
            {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

            <div class="rk-auth-panel">
                {{ $slot }}
            </div>

            <p class="rk-auth-footnote">{{ __('Butuh akses? Hubungi administrator situs.') }}</p>

            {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
        </main>
    </div>
</x-filament-panels::layout.base>
