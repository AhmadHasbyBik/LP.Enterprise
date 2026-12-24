<x-filament-widgets::widget>
    <x-filament::section heading="Konten situs" icon="heroicon-o-document-text">
        <table class="ar-mini-table">
            <thead>
                <tr><th scope="col">Jenis</th><th scope="col">Terbit</th><th scope="col">Terjadwal</th><th scope="col">Draf</th></tr>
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
            <p class="ar-mini-heading">Artikel terpopuler</p>
            <ol class="ar-popular">
                @foreach ($popular as $i => $post)
                    <li>
                        <span class="ar-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <a href="{{ \App\Filament\Resources\Posts\PostResource::getUrl('edit', ['record' => $post]) }}" wire:navigate>{{ $post->getTranslation('title', 'id', false) }}</a>
                        <span class="ar-crm-muted">{{ number_format($post->views, 0, ',', '.') }}×</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
