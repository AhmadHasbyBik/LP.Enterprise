<x-filament-panels::page>
    <div class="ar-tools">
        <div class="ar-tools-actions">
            <x-filament::section icon="heroicon-o-map" heading="Sitemap">
                <p class="ar-tools-text">{{ __('Sitemap dibuat otomatis setiap malam dan setelah konten berubah. Buat ulang manual bila perlu.') }}</p>
                <div class="ar-tools-btn">{{ $this->sitemapAction }}</div>
            </x-filament::section>
            <x-filament::section icon="heroicon-o-arrow-path" heading="Cache">
                <p class="ar-tools-text">{{ __('Bersihkan cache bila perubahan belum terlihat di situs publik.') }}</p>
                <div class="ar-tools-btn">{{ $this->clearCacheAction }}</div>
            </x-filament::section>
            <x-filament::section icon="heroicon-o-circle-stack" :heading="__('Cadangan basis data')">
                <p class="ar-tools-text">{{ __('Unduh salinan lengkap basis data (.sql.gz). Cadangan otomatis berjalan setiap hari pukul 02.30.') }}</p>
                <div class="ar-tools-btn">{{ $this->backupAction }}</div>
            </x-filament::section>
        </div>

        <div class="ar-tools-grid">
            <x-filament::section :heading="__('Status sistem')" icon="heroicon-o-signal">
                <dl class="ar-status">
                    @foreach ($this->getStatus() as $row)
                        <div class="ar-status-row">
                            <dt>{{ $row['label'] }}</dt>
                            <dd>
                                @if ($row['ok'] === true)
                                    <span class="ar-status-dot is-ok" aria-label="{{ __('Baik') }}"></span>
                                @elseif ($row['ok'] === false)
                                    <span class="ar-status-dot is-bad" aria-label="{{ __('Perlu perhatian') }}"></span>
                                @endif
                                {{ $row['value'] }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </x-filament::section>

            <x-filament::section :heading="__('Cadangan tersimpan')" icon="heroicon-o-archive-box">
                @forelse ($this->getBackups() as $backup)
                    <div class="ar-status-row">
                        <div>
                            <p class="ar-mono">{{ $backup['name'] }}</p>
                            <p class="ar-crm-muted">{{ $backup['time'] }} · {{ $backup['size'] }}</p>
                        </div>
                        <x-filament::icon-button icon="heroicon-o-arrow-down-tray" :label="__('Unduh :berkas', ['berkas' => $backup['name']])" wire:click="download('{{ $backup['name'] }}')" />
                    </div>
                @empty
                    <div class="ar-tools-empty">
                        {{ \App\Filament\Support\EmptyState::html('ledger') }}
                        <p>{{ __('Belum ada cadangan. Buat yang pertama dengan tombol di atas.') }}</p>
                    </div>
                @endforelse
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
