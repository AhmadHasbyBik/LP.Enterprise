<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Enums\LeadStatus;
use App\Filament\Exports\LeadExporter;
use App\Filament\Pages\LeadBoard;
use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\ExportAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListLeads extends ListRecords
{
    protected static string $resource = LeadResource::class;

    public function getSubheading(): ?string
    {
        return __('Semua calon klien dari formulir situs, WhatsApp, referensi, dan acara.');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('board')
                ->label(__('Papan prospek'))
                ->icon(Heroicon::OutlinedViewColumns)
                ->color('gray')
                ->url(fn (): string => LeadBoard::getUrl())
                ->visible(fn (): bool => LeadBoard::canAccess()),
            ExportAction::make()
                ->label(__('Ekspor'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->exporter(LeadExporter::class)
                ->formats([ExportFormat::Xlsx, ExportFormat::Csv]),
            CreateAction::make()->label(__('Tambah prospek')),
        ];
    }

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make(__('Semua'))->badge(Lead::query()->count())];

        foreach ([LeadStatus::New, LeadStatus::Contacted, LeadStatus::Negotiation, LeadStatus::Won, LeadStatus::Lost] as $status) {
            $tabs[$status->value] = Tab::make($status->getLabel())
                ->icon($status->getIcon())
                ->badge(Lead::query()->where('status', $status->value)->count())
                ->badgeColor($status->getColor())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', $status->value));
        }

        return $tabs;
    }
}
