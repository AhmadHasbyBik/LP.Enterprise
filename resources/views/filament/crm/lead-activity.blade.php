{{-- Linimasa riwayat perubahan prospek (activity log). --}}
@if (empty($items))
    <p class="rk-crm-muted">{{ __('Belum ada riwayat perubahan.') }}</p>
@else
    <ol class="rk-timeline">
        @foreach ($items as $item)
            <li class="rk-timeline-item rk-timeline-{{ $item['event'] }}">
                <span class="rk-timeline-dot" aria-hidden="true"></span>
                <div class="rk-timeline-body">
                    <p class="rk-timeline-head">
                        <strong>{{ $item['title'] }}</strong>
                        <span class="rk-crm-muted">{{ __('oleh :nama', ['nama' => $item['causer']]) }}</span>
                        @if ($item['when'])
                            <time class="rk-crm-muted" datetime="{{ $item['when']->toIso8601String() }}" title="{{ \App\Support\Edition::stamp($item['when']) }}">· {{ $item['when']->diffForHumans() }}</time>
                        @endif
                    </p>
                    @foreach ($item['changes'] as $change)
                        <p class="rk-timeline-change">
                            <span class="rk-timeline-label">{{ $change['label'] }}:</span>
                            @if ($change['old'] !== null)
                                <span class="rk-timeline-old">{{ $change['old'] }}</span>
                                <span class="rk-timeline-arrow" aria-label="{{ __('menjadi') }}">→</span>
                            @endif
                            <span class="rk-timeline-new">{{ $change['new'] ?? '—' }}</span>
                        </p>
                    @endforeach
                </div>
            </li>
        @endforeach
    </ol>
@endif
