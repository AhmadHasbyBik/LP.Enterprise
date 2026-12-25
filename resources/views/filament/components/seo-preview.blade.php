{{-- Pratinjau hasil Google & kartu sosial (diperbarui saat mengetik). --}}
<div class="saka-seo-preview" wire:key="seo-preview-{{ $locale }}">
    <div class="saka-seo-preview-block">
        <p class="saka-seo-preview-label">{{ __('Pratinjau Google') }}</p>
        <div class="saka-serp">
            <div class="saka-serp-site">
                <span class="saka-serp-favicon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="14" height="14"><rect x="6" y="9" width="3" height="11" rx=".6" fill="currentColor"/><rect x="15" y="9" width="3" height="11" rx=".6" fill="currentColor"/><rect x="4" y="5" width="16" height="3" rx=".8" fill="currentColor"/></svg>
                </span>
                <span>
                    <span class="saka-serp-host">{{ $host }}</span>
                    <span class="saka-serp-path">{{ $breadcrumb ? '› '.str_replace('/', ' › ', $breadcrumb) : '' }}</span>
                </span>
            </div>
            <p class="saka-serp-title">{{ $seoTitle }}</p>
            <p class="saka-serp-desc">{{ $description ?: __('Tambahkan deskripsi meta agar hasil pencarian lebih menarik.') }}</p>
        </div>
        @if ($titleLength > 60)
            <p class="saka-seo-preview-warn">{{ __('Judul lengkap :jumlah karakter; Google kemungkinan memotongnya.', ['jumlah' => $titleLength]) }}</p>
        @endif
    </div>

    <div class="saka-seo-preview-block">
        <p class="saka-seo-preview-label">{{ __('Kartu media sosial') }}</p>
        <div class="saka-social-card">
            <div class="saka-social-card-image">
                @if ($image)
                    <img src="{{ $image }}" alt="" loading="lazy">
                @else
                    <div class="saka-social-card-placeholder">
                        <svg viewBox="0 0 120 64" aria-hidden="true"><g fill="currentColor"><rect x="40" y="22" width="8" height="34" rx="1.5"/><rect x="72" y="22" width="8" height="34" rx="1.5"/><rect x="34" y="14" width="52" height="6" rx="1.5"/></g></svg>
                    </div>
                @endif
            </div>
            <div class="saka-social-card-body">
                <p class="saka-social-card-host">{{ strtoupper($host) }}</p>
                <p class="saka-social-card-title">{{ $socialTitle }}</p>
                <p class="saka-social-card-desc">{{ $description }}</p>
            </div>
        </div>
    </div>
</div>
