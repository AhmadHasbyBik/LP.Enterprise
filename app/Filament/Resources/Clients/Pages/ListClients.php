<?php

namespace App\Filament\Resources\Clients\Pages;

use App\Enums\ClientType;
use App\Filament\Resources\Clients\ClientResource;
use App\Models\Client;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListClients extends ListRecords
{
    protected static string $resource = ClientResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label(__('Tambah entri'))];
    }

    public function getTabs(): array
    {
        $counts = Client::query()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');

        $tabs = ['all' => Tab::make(__('Semua'))->badge((string) $counts->sum())];

        foreach (ClientType::cases() as $type) {
            $tabs[$type->value] = Tab::make($type->getLabel())
                ->icon($type->getIcon())
                ->badge((string) ($counts[$type->value] ?? 0))
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('type', $type->value));
        }

        return $tabs;
    }
}
