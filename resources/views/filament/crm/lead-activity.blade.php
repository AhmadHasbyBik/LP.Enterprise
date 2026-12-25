{{-- Linimasa riwayat perubahan prospek (activity log). --}}
@if (empty($items))
    <p class="ar-crm-muted">{{ __('Belum ada riwayat perubahan.') }}</p>
@else
    <ol class="ar-timeline">
        @foreach ($items as $item)
            <li class="ar-timeline-item ar-timeline-{{ $item['event'] }}">
                <span class="ar-timeline-dot" aria-hidden="true"></span>
                <div class="ar-timeline-body">
                    <p class="ar-timeline-head">
                        <strong>{{ $item['title'] }}</strong>
                        <span class="ar-crm-muted">{{ __('oleh :nama', ['nama' => $item['causer']]) }}</span>
                        @if ($item['when'])
                            <time class="ar-crm-muted" datetime="{{ $item['when']->toIso8601String() }}" title="{{ \App\Support\Edition::stamp($item['when']) }}">· {{ $item['when']->diffForHumans() }}</time>
                        @endif
                    </p>
                    @foreach ($item['changes'] as $change)
                        <p class="ar-timeline-change">
                            <span class="ar-timeline-label">{{ $change['label'] }}:</span>
                            @if ($change['old'] !== null)
                                <span class="ar-timeline-old">{{ $change['old'] }}</span>
                                <span class="ar-timeline-arrow" aria-label="{{ __('menjadi') }}">→</span>
                            @endif
                            <span class="ar-timeline-new">{{ $change['new'] ?? '—' }}</span>
                        </p>
                    @endforeach
                </div>
            </li>
        @endforeach
    </ol>
@endif
