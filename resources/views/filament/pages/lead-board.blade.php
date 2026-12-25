@php
    $columns = $this->getColumns();
    $services = $this->getServiceOptions();
@endphp
<x-filament-panels::page>
    <div class="rk-kanban-toolbar">
        <label class="rk-kanban-filter">
            <span class="sr-only">{{ __('Filter layanan') }}</span>
            <x-filament::input.wrapper prefix-icon="heroicon-o-funnel">
                <x-filament::input.select wire:model.live="serviceId">
                    <option value="">{{ __('Semua layanan') }}</option>
                    @foreach ($services as $id => $title)
                        <option value="{{ $id }}">{{ $title }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </label>
        <x-filament::button :color="$onlyMine ? 'primary' : 'gray'" :outlined="! $onlyMine" icon="heroicon-o-user" wire:click="toggleOnlyMine" size="sm">
            {{ __('Hanya milik saya') }}
        </x-filament::button>
        <span class="rk-kanban-hint">
            <x-filament::icon icon="heroicon-o-arrows-pointing-out" class="h-4 w-4" />
            {{ __('Seret kartu, atau gunakan menu “Pindah” pada kartu.') }}
        </span>
    </div>

    <div
        class="rk-kanban"
        x-data="{
            init() {
                const mount = () => this.mount();
                window.RangkaSortable ? mount() : window.addEventListener('rangka:sortable', mount, { once: true });
            },
            mount() {
                this.$root.querySelectorAll('[data-kanban-list]').forEach((list) => {
                    if (list._sortable) return;
                    list._sortable = new window.RangkaSortable(list, {
                        group: 'leads',
                        animation: 180,
                        forceFallback: true,
                        fallbackOnBody: true,
                        fallbackTolerance: 4,
                        easing: 'cubic-bezier(.22,1,.36,1)',
                        ghostClass: 'is-ghost',
                        chosenClass: 'is-chosen',
                        dragClass: 'is-dragging',
                        handle: '[data-kanban-card]',
                        filter: 'select, a, button',
                        preventOnFilter: false,
                        delayOnTouchOnly: true,
                        delay: 160,
                        onEnd: (event) => {
                            const id = Number(event.item.dataset.id);
                            const status = event.to.dataset.status;
                            const ordered = [...event.to.querySelectorAll('[data-id]')].map((el) => Number(el.dataset.id));
                            if (event.from === event.to && event.oldIndex === event.newIndex) return;
                            $wire.moveLead(id, status, ordered);
                        },
                    });
                });
            },
        }"
    >
        @foreach ($columns as $column)
            @php($status = $column['status'])
            <section class="rk-kanban-col rk-kanban-col--{{ $status->value }}" wire:key="col-{{ $status->value }}" aria-labelledby="col-{{ $status->value }}-title">
                <header class="rk-kanban-head">
                    <span class="rk-kanban-dot" aria-hidden="true"></span>
                    <h2 id="col-{{ $status->value }}-title">{{ $status->getLabel() }}</h2>
                    <span class="rk-kanban-count">{{ $column['count'] }}</span>
                    @if ($column['total'] > 0)
                        <span class="rk-kanban-total" title="{{ __('Total estimasi nilai') }}">{{ $this->formatMoney($column['total']) }}</span>
                    @endif
                </header>

                <ol class="rk-kanban-list" data-kanban-list data-status="{{ $status->value }}" aria-label="{{ __('Prospek :status', ['status' => $status->getLabel()]) }}">
                    @forelse ($column['leads'] as $lead)
                        <li class="rk-kanban-card" data-kanban-card data-id="{{ $lead->id }}" wire:key="lead-{{ $lead->id }}">
                            <div class="rk-kanban-card-top">
                                <a href="{{ \App\Filament\Resources\Leads\LeadResource::getUrl('view', ['record' => $lead]) }}" wire:navigate class="rk-kanban-name">{{ $lead->name }}</a>
                                <span class="rk-kanban-age" title="{{ \App\Support\Edition::stamp($lead->created_at) }}">{{ \App\Filament\Resources\Leads\LeadFormat::age($lead->created_at) }}</span>
                            </div>
                            @if ($lead->company)
                                <p class="rk-kanban-company">{{ $lead->company }}</p>
                            @endif
                            @if ($lead->service)
                                <p class="rk-kanban-service">{{ $lead->service->getTranslation('title', \App\Support\Edition::locale(), false) }}</p>
                            @endif
                            <div class="rk-kanban-meta">
                                @if ($lead->value_estimate)
                                    <span class="rk-kanban-value">{{ $this->formatMoney($lead->value_estimate) }}</span>
                                @endif
                                @if ($lead->assignee)
                                    <span class="rk-kanban-assignee" title="{{ __('Penanggung jawab') }}: {{ $lead->assignee->name }}">{{ str($lead->assignee->name)->explode(' ')->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('') }}</span>
                                @endif
                                <span class="rk-kanban-actions">
                                    @if ($lead->phone && \App\Filament\Resources\Leads\LeadFormat::whatsappEnabled())
                                        <a href="{{ $lead->whatsappUrl() }}" target="_blank" rel="noopener" class="rk-kanban-icon" title="WhatsApp {{ $lead->name }}">
                                            <x-filament::icon icon="heroicon-o-chat-bubble-oval-left" class="h-4 w-4" />
                                            <span class="sr-only">WhatsApp {{ $lead->name }}</span>
                                        </a>
                                    @endif
                                    <a href="mailto:{{ $lead->email }}" class="rk-kanban-icon" title="Email {{ $lead->name }}">
                                        <x-filament::icon icon="heroicon-o-envelope" class="h-4 w-4" />
                                        <span class="sr-only">Email {{ $lead->name }}</span>
                                    </a>
                                    <label class="rk-kanban-move">
                                        <span class="sr-only">{{ __('Pindahkan :nama ke status', ['nama' => $lead->name]) }}</span>
                                        <select x-on:change="$wire.moveLead({{ $lead->id }}, $event.target.value)">
                                            <option value="" selected disabled>{{ __('Pindah') }}</option>
                                            @foreach (\App\Filament\Pages\LeadBoard::statuses() as $value => $option)
                                                @continue($option === $status)
                                                <option value="{{ $value }}">{{ $option->getLabel() }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                </span>
                            </div>
                        </li>
                    @empty
                        <li class="rk-kanban-empty" aria-hidden="true">{{ __('Seret kartu ke sini') }}</li>
                    @endforelse
                </ol>
                @if ($column['count'] > \App\Filament\Pages\LeadBoard::PER_COLUMN)
                    <a class="rk-kanban-more" href="{{ \App\Filament\Resources\Leads\LeadResource::getUrl('index') }}" wire:navigate>{{ __('+:jumlah lainnya di tampilan daftar', ['jumlah' => $column['count'] - \App\Filament\Pages\LeadBoard::PER_COLUMN]) }}</a>
                @endif
            </section>
        @endforeach
    </div>
</x-filament-panels::page>
