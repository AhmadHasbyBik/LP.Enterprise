{{-- Linimasa riwayat perubahan prospek (activity log). --}}
@if (empty($items))
    <p class="saka-crm-muted">{{ __('Belum ada riwayat perubahan.') }}</p>
@else
    <ol class="saka-timeline">
        @foreach ($items as $item)
            <li class="saka-timeline-item saka-timeline-{{ $item['event'] }}">
                <span class="saka-timeline-dot" aria-hidden="true"></span>
                <div class="saka-timeline-body">
                    <p class="saka-timeline-head">
                        <strong>{{ $item['title'] }}</strong>
                        <span class="saka-crm-muted">{{ __('oleh :nama', ['nama' => $item['causer']]) }}</span>
                        @if ($item['when'])
                            <time class="saka-crm-muted" datetime="{{ $item['when']->toIso8601String() }}" title="{{ \App\Support\Edition::stamp($item['when']) }}">· {{ $item['when']->diffForHumans() }}</time>
                        @endif
                    </p>
                    @foreach ($item['changes'] as $change)
                        <p class="saka-timeline-change">
                            <span class="saka-timeline-label">{{ $change['label'] }}:</span>
                            @if ($change['old'] !== null)
                                <span class="saka-timeline-old">{{ $change['old'] }}</span>
                                <span class="saka-timeline-arrow" aria-label="{{ __('menjadi') }}">→</span>
                            @endif
                            <span class="saka-timeline-new">{{ $change['new'] ?? '—' }}</span>
                        </p>
                    @endforeach
                </div>
            </li>
        @endforeach
    </ol>
@endif
