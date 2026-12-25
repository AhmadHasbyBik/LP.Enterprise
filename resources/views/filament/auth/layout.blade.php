@php
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;
    $renderHookScopes = $livewire?->getRenderHookScopes();
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="saka-auth">
        {{-- Visual merek (CSS/SVG saja) --}}
        <aside class="saka-auth-visual" aria-hidden="true">
            <div class="saka-auth-grain"></div>
            <div class="saka-auth-ledger">
                @for ($i = 0; $i < 14; $i++)
                    <span style="--i: {{ $i }}"></span>
                @endfor
            </div>

            <svg class="saka-auth-pillars" viewBox="0 0 480 520" preserveAspectRatio="xMidYMax meet">
                <defs>
                    <linearGradient id="saka-pillar" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#97b136" stop-opacity=".95"/>
                        <stop offset="1" stop-color="#47600e" stop-opacity=".2"/>
                    </linearGradient>
                </defs>
                <g class="saka-auth-pillar-group">
                    <rect class="saka-pillar p1" x="70" y="140" width="46" height="380" rx="3" fill="url(#saka-pillar)"/>
                    <rect class="saka-pillar p2" x="168" y="90" width="46" height="430" rx="3" fill="url(#saka-pillar)"/>
                    <rect class="saka-pillar p3" x="266" y="190" width="46" height="330" rx="3" fill="url(#saka-pillar)"/>
                    <rect class="saka-pillar p4" x="364" y="60" width="46" height="460" rx="3" fill="url(#saka-pillar)"/>
                    <rect class="saka-lintel" x="150" y="70" width="282" height="12" rx="3" fill="#8fc514"/>
                </g>
            </svg>

            <div class="saka-auth-copy">
                <div class="saka-auth-logo">@include('filament.components.brand-logo')</div>
                <p class="saka-auth-eyebrow">{{ __('Panel admin') }}</p>
                <blockquote class="saka-auth-quote">
                    {{ __('Kepastian fiskal,') }}<br><em>{{ __('dirancang.') }}</em>
                </blockquote>
                <p class="saka-auth-caption">{{ __('Seperti saka guru menopang atap joglo, setiap data di sini menopang keputusan klien kami.') }}</p>
            </div>

            <div class="saka-auth-meta">
                <span>&copy; {{ now()->year }} {{ \App\Support\Settings::get('company_name', config('app.name')) }}</span>
                <span class="saka-auth-dot"></span>
                <span>{{ __('Akses terbatas untuk tim internal') }}</span>
            </div>
        </aside>

        {{-- Formulir --}}
        <main class="saka-auth-main" id="fi-main-content" tabindex="-1">
            {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

            <div class="saka-auth-panel">
                {{ $slot }}
            </div>

            <p class="saka-auth-footnote">{{ __('Butuh akses? Hubungi administrator situs.') }}</p>

            {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
        </main>
    </div>
</x-filament-panels::layout.base>
