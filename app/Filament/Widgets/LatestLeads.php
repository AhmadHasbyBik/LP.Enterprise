<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Leads\LeadFormat;
use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use App\Support\Edition;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * Prospek terbaru dengan tautan cepat WhatsApp.
 */
class LatestLeads extends TableWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 2];

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('Prospek terbaru'))
            ->query(Lead::query()->with('service')->latest()->limit(6))
            ->paginated(false)
            ->columns([
                TextColumn::make('name')
                    ->label(__('Nama'))
                    ->weight('medium')
                    ->description(fn (Lead $r): ?string => $r->company),
                TextColumn::make('service.title')
                    ->label(__('Layanan'))
                    ->formatStateUsing(fn (Lead $r): string => $r->service?->getTranslation('title', Edition::locale(), false) ?? '—')
                    ->limit(26)
                    ->color('gray'),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('created_at')->label(__('Masuk'))->since()->color('gray'),
            ])
            ->recordUrl(fn (Lead $r): string => LeadResource::getUrl('view', ['record' => $r]))
            ->recordActions([
                Action::make('wa')
                    ->label('WA')
                    ->icon(Heroicon::OutlinedChatBubbleOvalLeft)
                    ->color('success')
                    ->iconButton()
                    ->tooltip(__('Hubungi via WhatsApp'))
                    ->url(fn (Lead $r): ?string => $r->whatsappUrl(), shouldOpenInNewTab: true)
                    ->visible(fn (Lead $r): bool => filled($r->phone) && LeadFormat::whatsappEnabled()),
            ])
            ->headerActions([
                Action::make('all')->label(__('Semua prospek'))->link()->url(LeadResource::getUrl('index')),
            ]);
    }
}
