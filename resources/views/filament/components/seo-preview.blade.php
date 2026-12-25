{{-- Pratinjau hasil Google & kartu sosial (diperbarui saat mengetik). --}}
<div class="rk-seo-preview" wire:key="seo-preview-{{ $locale }}">
    <div class="rk-seo-preview-block">
        <p class="rk-seo-preview-label">{{ __('Pratinjau Google') }}</p>
        <div class="rk-serp">
            <div class="rk-serp-site">
                <span class="rk-serp-favicon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="14" height="14"><rect x="6" y="9" width="3" height="11" rx=".6" fill="currentColor"/><rect x="15" y="9" width="3" height="11" rx=".6" fill="currentColor"/><rect x="4" y="5" width="16" height="3" rx=".8" fill="currentColor"/></svg>
                </span>
                <span>
                    <span class="rk-serp-host">{{ $host }}</span>
                    <span class="rk-serp-path">{{ $breadcrumb ? '› '.str_replace('/', ' › ', $breadcrumb) : '' }}</span>
                </span>
            </div>
            <p class="rk-serp-title">{{ $seoTitle }}</p>
            <p class="rk-serp-desc">{{ $description ?: __('Tambahkan deskripsi meta agar hasil pencarian lebih menarik.') }}</p>
        </div>
        @if ($titleLength > 60)
            <p class="rk-seo-preview-warn">{{ __('Judul lengkap :jumlah karakter; Google kemungkinan memotongnya.', ['jumlah' => $titleLength]) }}</p>
        @endif
    </div>

    <div class="rk-seo-preview-block">
        <p class="rk-seo-preview-label">{{ __('Kartu media sosial') }}</p>
        <div class="rk-social-card">
            <div class="rk-social-card-image">
                @if ($image)
                    <img src="{{ $image }}" alt="" loading="lazy">
                @else
                    <div class="rk-social-card-placeholder">
                        <svg viewBox="0 0 120 64" aria-hidden="true"><g fill="currentColor"><rect x="40" y="22" width="8" height="34" rx="1.5"/><rect x="72" y="22" width="8" height="34" rx="1.5"/><rect x="34" y="14" width="52" height="6" rx="1.5"/></g></svg>
                    </div>
                @endif
            </div>
            <div class="rk-social-card-body">
                <p class="rk-social-card-host">{{ strtoupper($host) }}</p>
                <p class="rk-social-card-title">{{ $socialTitle }}</p>
                <p class="rk-social-card-desc">{{ $description }}</p>
            </div>
        </div>
    </div>
</div>
