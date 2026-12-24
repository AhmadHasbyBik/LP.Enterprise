@php
    /** @var \App\Models\LeadNote $record */
    $record = $getRecord();
    $type = $record->type;
@endphp
<div class="saka-note saka-note-{{ $type?->value }}">
    <span class="saka-note-icon" aria-hidden="true">
        {{ \Filament\Support\generate_icon_html($type?->getIcon() ?? 'heroicon-o-pencil') }}
    </span>
    <div class="saka-note-body">
        <p class="saka-note-meta">
            <span class="saka-note-type">{{ $type?->getLabel() ?? 'Catatan' }}</span>
            <span>{{ $record->user?->name ?? 'Sistem' }}</span>
            <time datetime="{{ $record->created_at?->toIso8601String() }}" title="{{ $record->created_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB">· {{ $record->created_at?->diffForHumans() }}</time>
        </p>
        <p class="saka-note-text">{!! nl2br(e($record->body)) !!}</p>
    </div>
</div>
