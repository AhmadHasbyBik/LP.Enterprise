<x-filament-widgets::widget>
    <x-filament::section :heading="__('Konten situs')" icon="heroicon-o-document-text">
        <table class="ar-mini-table">
            <thead>
                <tr><th scope="col">{{ __('Jenis') }}</th><th scope="col">{{ __('Terbit') }}</th><th scope="col">{{ __('Terjadwal') }}</th><th scope="col">{{ __('Draf') }}</th></tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <th scope="row"><a href="{{ $row['url'] }}" wire:navigate>{{ $row['label'] }}</a></th>
                        <td class="ar-num">{{ $row['live'] }}</td>
                        <td class="ar-num">{{ $row['scheduled'] ?: '—' }}</td>
                        <td class="ar-num">{{ $row['draft'] ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($popular->isNotEmpty())
            <p class="ar-mini-heading">{{ __('Artikel terpopuler') }}</p>
            <ol class="ar-popular">
                @foreach ($popular as $i => $post)
                    <li>
                        <span class="ar-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <a href="{{ \App\Filament\Resources\Posts\PostResource::getUrl('edit', ['record' => $post]) }}" wire:navigate>{{ $post->getTranslation('title', \App\Support\Edition::locale(), false) }}</a>
                        <span class="ar-crm-muted">{{ \App\Support\Edition::number($post->views) }}×</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
