@php
    /** @var \App\Models\LeadNote $record */
    $record = $getRecord();
    $type = $record->type;
@endphp
<div class="ar-note ar-note-{{ $type?->value }}">
    <span class="ar-note-icon" aria-hidden="true">
        {{ \Filament\Support\generate_icon_html($type?->getIcon() ?? 'heroicon-o-pencil') }}
    </span>
    <div class="ar-note-body">
        <p class="ar-note-meta">
            <span class="ar-note-type">{{ $type?->getLabel() ?? 'Catatan' }}</span>
            <span>{{ $record->user?->name ?? 'Sistem' }}</span>
            <time datetime="{{ $record->created_at?->toIso8601String() }}" title="{{ $record->created_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB">· {{ $record->created_at?->diffForHumans() }}</time>
        </p>
        <p class="ar-note-text">{!! nl2br(e($record->body)) !!}</p>
    </div>
</div>
