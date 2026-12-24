<?php

namespace App\Filament\Resources\Activities;

use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Resources\Activities\Pages\ViewActivity;
use App\Filament\Resources\Media\ModelLabels;
use App\Models\User;
use App\Policies\ActivityPolicy;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?string $navigationLabel = 'Log aktivitas';

    protected static ?string $modelLabel = 'aktivitas';

    protected static ?string $pluralModelLabel = 'log aktivitas';

    protected static ?string $slug = 'log-aktivitas';

    protected static ?int $navigationSort = 20;

    protected static bool $isGloballySearchable = false;

    public const EVENTS = [
        'created' => ['Dibuat', 'success', 'heroicon-o-plus-circle'],
        'updated' => ['Diubah', 'info', 'heroicon-o-pencil-square'],
        'deleted' => ['Dihapus', 'danger', 'heroicon-o-trash'],
        'restored' => ['Dipulihkan', 'warning', 'heroicon-o-arrow-uturn-left'],
    ];

    public const LOGS = [
        'konten' => ['Konten', 'primary'],
        'crm' => ['CRM', 'warning'],
        'karier' => ['Karier', 'info'],
        'pengguna' => ['Pengguna', 'gray'],
        'default' => ['Umum', 'gray'],
    ];

    public static function getAuthorizationResponse(string|UnitEnum $action, ?Model $record = null): Response
    {
        if (! array_key_exists(Activity::class, Gate::policies())) {
            Gate::policy(Activity::class, ActivityPolicy::class);
        }

        return parent::getAuthorizationResponse($action, $record);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['causer', 'subject']);
    }

    public static function eventLabel(?string $event): string
    {
        return self::EVENTS[$event][0] ?? ($event ?: '—');
    }

    public static function subjectLabel(Activity $record): string
    {
        $title = ModelLabels::title($record->subject) ?? ('#'.$record->subject_id.' (terhapus)');

        return ModelLabels::model($record->subject_type).' · '.$title;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Ringkasan')
                    ->icon(Heroicon::OutlinedInformationCircle)
                    ->schema([
                        Grid::make(['default' => 1, 'sm' => 2, 'lg' => 4])->schema([
                            TextEntry::make('created_at')->label('Waktu')->dateTime('d M Y, H:i:s')->timezone('Asia/Jakarta'),
                            TextEntry::make('causer.name')->label('Oleh')->placeholder('Sistem'),
                            TextEntry::make('event')
                                ->label('Peristiwa')
                                ->badge()
                                ->formatStateUsing(fn (?string $state): string => self::eventLabel($state))
                                ->color(fn (?string $state): string => self::EVENTS[$state][1] ?? 'gray'),
                            TextEntry::make('log_name')
                                ->label('Log')
                                ->badge()
                                ->formatStateUsing(fn (?string $state): string => self::LOGS[$state][0] ?? (string) $state)
                                ->color(fn (?string $state): string => self::LOGS[$state][1] ?? 'gray'),
                        ]),
                        TextEntry::make('subject')
                            ->label('Objek')
                            ->state(fn (Activity $record): string => self::subjectLabel($record)),
                    ]),
                Section::make('Perubahan')
                    ->description('Nilai sebelum dan sesudah. Atribut terjemahan ditampilkan per bahasa.')
                    ->icon(Heroicon::OutlinedArrowsRightLeft)
                    ->schema([
                        View::make('filament.activity.diff')
                            ->viewData(fn (Activity $record): array => ['rows' => ActivityDiff::rows($record)]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i')
                    ->timezone('Asia/Jakarta')
                    ->description(fn (Activity $record): string => $record->created_at?->diffForHumans() ?? '')
                    ->sortable(),
                TextColumn::make('causer.name')
                    ->label('Oleh')
                    ->placeholder('Sistem')
                    ->icon(Heroicon::OutlinedUserCircle)
                    ->searchable(),
                TextColumn::make('event')
                    ->label('Peristiwa')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => self::eventLabel($state))
                    ->color(fn (?string $state): string => self::EVENTS[$state][1] ?? 'gray')
                    ->icon(fn (?string $state): ?string => self::EVENTS[$state][2] ?? null),
                TextColumn::make('subject_type')
                    ->label('Objek')
                    ->formatStateUsing(fn (Activity $record): string => self::subjectLabel($record))
                    ->wrap()
                    ->limit(70),
                TextColumn::make('changed')
                    ->label('Atribut')
                    ->state(fn (Activity $record): string => collect(array_keys((array) ($record->attribute_changes['attributes'] ?? [])))
                        ->map(fn (string $a): string => ActivityDiff::label($a))
                        ->take(4)
                        ->implode(', '))
                    ->color('gray')
                    ->size('sm')
                    ->limit(60)
                    ->toggleable(),
                TextColumn::make('log_name')
                    ->label('Log')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => self::LOGS[$state][0] ?? (string) $state)
                    ->color(fn (?string $state): string => self::LOGS[$state][1] ?? 'gray')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Peristiwa')
                    ->options(collect(self::EVENTS)->map(fn (array $e): string => $e[0])->all()),
                SelectFilter::make('log_name')
                    ->label('Log')
                    ->options(collect(self::LOGS)->map(fn (array $e): string => $e[0])->all()),
                SelectFilter::make('causer_id')
                    ->label('Oleh')
                    ->options(fn (): array => User::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                        ? $query->where('causer_type', (new User)->getMorphClass())->where('causer_id', $data['value'])
                        : $query),
                SelectFilter::make('subject_type')
                    ->label('Jenis objek')
                    ->options(fn (): array => Activity::query()
                        ->whereNotNull('subject_type')
                        ->distinct()
                        ->pluck('subject_type')
                        ->mapWithKeys(fn (string $t): array => [$t => ModelLabels::model($t)])
                        ->sort()
                        ->all()),
                Filter::make('created_at')
                    ->label('Rentang tanggal')
                    ->schema([
                        DatePicker::make('from')->label('Dari tanggal')->native(false),
                        DatePicker::make('until')->label('Sampai tanggal')->native(false),
                    ])
                    ->columns(2)
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date)))
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['from'] ?? null) {
                            $indicators[] = 'Dari '.Carbon::parse($data['from'])->translatedFormat('d M Y');
                        }

                        if ($data['until'] ?? null) {
                            $indicators[] = 'Sampai '.Carbon::parse($data['until'])->translatedFormat('d M Y');
                        }

                        return $indicators;
                    }),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat perubahan'),
            ])
            ->recordUrl(fn (Activity $record): string => static::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Belum ada aktivitas tercatat')
            ->emptyStateDescription('Setiap perubahan konten, lead, dan pengguna akan tercatat di sini.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivities::route('/'),
            'view' => ViewActivity::route('/{record}'),
        ];
    }
}
