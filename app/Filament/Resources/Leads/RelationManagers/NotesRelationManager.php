<?php

namespace App\Filament\Resources\Leads\RelationManagers;

use App\Enums\NoteType;
use App\Models\LeadNote;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Catatan & aktivitas kontak (telepon, email, WhatsApp, rapat) dalam bentuk linimasa.
 */
class NotesRelationManager extends RelationManager
{
    protected static string $relationship = 'notes';

    protected static ?string $modelLabel = 'catatan';

    protected static ?string $pluralModelLabel = 'catatan';

    protected static string|\BackedEnum|null $icon = Heroicon::OutlinedChatBubbleLeftEllipsis;

    public function isReadOnly(): bool
    {
        return false;
    }

    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        $count = $ownerRecord->notes()->count();

        return $count ? (string) $count : null;
    }

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Catatan & aktivitas');
    }

    protected static function getModelLabel(): ?string
    {
        return trans_choice(static::$modelLabel, 1);
    }

    protected static function getPluralModelLabel(): ?string
    {
        return trans_choice(static::$pluralModelLabel, 2);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                ToggleButtons::make('type')
                    ->label(__('Jenis'))
                    ->options(NoteType::class)
                    ->default(NoteType::Note)
                    ->inline()
                    ->required(),
                Textarea::make('body')
                    ->label(__('Catatan'))
                    ->placeholder(__('Ringkas hasil percakapan, kebutuhan, atau langkah berikutnya.'))
                    ->rows(5)
                    ->required()
                    ->maxLength(5000),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('body')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort('created_at', 'desc')
            ->extraAttributes(['class' => 'saka-notes-table'])
            ->columns([
                Stack::make([
                    ViewColumn::make('body')->view('filament.crm.note-item'),
                ]),
            ])
            ->filters([
                SelectFilter::make('type')->label(__('Jenis'))->options(NoteType::class),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label(__('Tambah catatan'))
                    ->icon(Heroicon::OutlinedPlus)
                    ->modalHeading(__('Catatan baru'))
                    ->createAnother(false),
            ])
            ->recordActions([
                DeleteAction::make()
                    ->iconButton()
                    ->visible(fn (LeadNote $record): bool => $record->user_id === auth()->id() || (bool) auth()->user()?->isSuperAdmin()),
            ])
            ->paginated([10, 25, 50])
            ->emptyStateHeading(__('Belum ada catatan'))
            ->emptyStateDescription(__('Catat setiap panggilan, email, atau rapat agar tim tahu riwayatnya.'));
    }
}
