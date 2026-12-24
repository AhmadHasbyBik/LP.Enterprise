<?php

namespace App\Filament\Resources\JobApplications;

use App\Enums\ApplicationStatus;
use App\Filament\Resources\JobApplications\Actions\ApplicationActions;
use App\Filament\Resources\JobApplications\Pages\ListJobApplications;
use App\Filament\Resources\JobApplications\Pages\ViewJobApplication;
use App\Filament\Support\EmptyState;
use App\Models\JobApplication;
use App\Models\JobOpening;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class JobApplicationResource extends Resource
{
    protected static ?string $model = JobApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::InboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Karier';

    protected static ?int $navigationSort = 20;

    protected static ?string $modelLabel = 'lamaran';

    protected static ?string $pluralModelLabel = 'lamaran';

    protected static ?string $navigationLabel = 'Lamaran';

    protected static ?string $slug = 'lamaran';

    protected static ?string $recordTitleAttribute = 'name';

    protected static bool $isGloballySearchable = false;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('status', ApplicationStatus::New->value)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Lamaran baru belum ditinjau';
    }

    /** @return array<int, string> */
    public static function jobOptions(): array
    {
        return JobOpening::query()->orderBy('sort')->get()
            ->mapWithKeys(fn (JobOpening $j) => [$j->id => $j->getTranslation('title', 'id', false)])
            ->all();
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Pelamar')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            Grid::make(['default' => 1, 'md' => 2])->schema([
                                TextEntry::make('name')->label('Nama')->weight('semibold')->size('lg'),
                                TextEntry::make('position')
                                    ->label('Posisi dilamar')
                                    ->state(fn (JobApplication $record): string => $record->jobOpening?->getTranslation('title', 'id', false) ?? '— (lowongan dihapus)'),
                                TextEntry::make('email')->label('Email')->icon(Heroicon::OutlinedEnvelope)->copyable()
                                    ->url(fn (JobApplication $record): string => 'mailto:'.$record->email),
                                TextEntry::make('phone')->label('Telepon')->icon(Heroicon::OutlinedPhone)->placeholder('—')->copyable(),
                                TextEntry::make('linkedin_url')->label('LinkedIn')->placeholder('—')->limit(48)
                                    ->url(fn (JobApplication $record): ?string => $record->linkedin_url, shouldOpenInNewTab: true),
                                TextEntry::make('portfolio_url')->label('Portofolio')->placeholder('—')->limit(48)
                                    ->url(fn (JobApplication $record): ?string => $record->portfolio_url, shouldOpenInNewTab: true),
                            ]),
                        ]),
                    Section::make('Surat lamaran')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            TextEntry::make('cover_letter')->hiddenLabel()->placeholder('Tidak ada surat lamaran.')
                                ->extraAttributes(['class' => 'saka-prose-plain', 'style' => 'white-space: pre-line']),
                        ]),
                    Section::make('Catatan internal')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            TextEntry::make('notes')->hiddenLabel()->placeholder('Belum ada catatan.')
                                ->extraAttributes(['style' => 'white-space: pre-line']),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Status')
                        ->icon(Heroicon::OutlinedFlag)
                        ->schema([
                            TextEntry::make('status')->label('Status')->badge(),
                            TextEntry::make('rating')->label('Penilaian')
                                ->formatStateUsing(fn (?int $state): string => ApplicationActions::stars($state))
                                ->placeholder('Belum dinilai')
                                ->color('warning'),
                            TextEntry::make('cv')
                                ->label('CV')
                                ->state(fn (JobApplication $record): string => ($m = $record->getFirstMedia('cv'))
                                    ? $m->file_name.' · '.$m->human_readable_size
                                    : 'Tidak ada CV')
                                ->icon(Heroicon::OutlinedPaperClip),
                        ]),
                    Section::make('Informasi kiriman')
                        ->icon(Heroicon::OutlinedInformationCircle)
                        ->schema([
                            TextEntry::make('created_at')->label('Dikirim')->dateTime('d M Y, H:i')->timezone('Asia/Jakarta')
                                ->helperText(fn (JobApplication $record): string => $record->created_at?->diffForHumans() ?? ''),
                            TextEntry::make('locale')->label('Bahasa formulir')
                                ->formatStateUsing(fn (?string $state): string => config("site.locale_names.{$state}", (string) $state)),
                            TextEntry::make('ip_address')->label('Alamat IP')->placeholder('—')->fontFamily('mono'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['jobOpening', 'media']))
            ->columns([
                TextColumn::make('name')->label('Pelamar')->searchable(['name', 'email'])->weight('medium')
                    ->description(fn (JobApplication $record): string => $record->email),
                TextColumn::make('job')
                    ->label('Posisi')
                    ->state(fn (JobApplication $record): string => $record->jobOpening?->getTranslation('title', 'id', false) ?? '—')
                    ->wrap(),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
                TextColumn::make('rating')->label('Nilai')
                    ->formatStateUsing(fn (?int $state): string => ApplicationActions::stars($state))
                    ->placeholder('—')
                    ->color('warning')
                    ->sortable(),
                TextColumn::make('created_at')->label('Masuk')->since()->sortable()
                    ->tooltip(fn (JobApplication $record): string => $record->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?? ''),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(ApplicationStatus::class)->multiple(),
                SelectFilter::make('job_opening_id')->label('Lowongan')->options(fn (): array => self::jobOptions()),
                Filter::make('has_rating')->label('Sudah dinilai')->query(fn (Builder $q): Builder => $q->whereNotNull('rating')),
            ])
            ->recordUrl(fn (JobApplication $record): string => static::getUrl('view', ['record' => $record]))
            ->recordActions([
                ViewAction::make(),
                ActionGroup::make([
                    ApplicationActions::changeStatus(),
                    ApplicationActions::rate(),
                    ApplicationActions::downloadCv(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateIcon(EmptyState::illustration('inbox'))
            ->emptyStateHeading('Belum ada lamaran')
            ->emptyStateDescription('Lamaran dari halaman Karier akan masuk ke sini.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobApplications::route('/'),
            'view' => ViewJobApplication::route('/{record}'),
        ];
    }
}
