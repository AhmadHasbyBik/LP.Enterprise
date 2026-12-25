<?php

namespace App\Filament\Resources\JobOpenings;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\JobOpenings\Pages\CreateJobOpening;
use App\Filament\Resources\JobOpenings\Pages\EditJobOpening;
use App\Filament\Resources\JobOpenings\Pages\ListJobOpenings;
use App\Filament\Support\Columns;
use App\Filament\Support\Fields;
use App\Filament\Support\Publishing;
use App\Filament\Support\SeoSection;
use App\Filament\Support\Translatable;
use App\Models\JobOpening;
use App\Support\Edition;
use App\Support\Localized;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class JobOpeningResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = JobOpening::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Briefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Karier';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'lowongan';

    protected static ?string $pluralModelLabel = 'lowongan';

    protected static ?string $navigationLabel = 'Lowongan';

    protected static ?string $slug = 'lowongan';

    protected static ?bool $isGlobalSearchForcedCaseInsensitive = true;

    /** @return array<string, string> */
    public static function employmentOptions(): array
    {
        return collect(JobOpening::EMPLOYMENT_TYPES)->map(fn (array $l) => $l[Edition::locale()])->all();
    }

    /** @return array<string, string> */
    public static function workModeOptions(): array
    {
        return collect(JobOpening::WORK_MODES)->map(fn (array $l) => $l[Edition::locale()])->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Deskripsi lowongan'))
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Fields::titleWithSlug($locale, $required, 'title', __('Posisi')),
                                Fields::slug($locale, Localized::prefix('careers.show', $locale)),
                                TextInput::make("department.{$locale}")->label(__('Departemen'))->maxLength(120),
                                Textarea::make("summary.{$locale}")->label(__('Ringkasan'))->rows(3)->maxLength(500)->required($required),
                                Fields::richText("body.{$locale}", __('Tanggung jawab & kualifikasi')),
                            ], 'job-content'),
                        ]),
                    SeoSection::make(descriptionField: 'summary', route: 'careers.show', withOgImage: false),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Publishing::section(),
                    Section::make(__('Detail posisi'))
                        ->icon(Heroicon::OutlinedMapPin)
                        ->schema([
                            TextInput::make('location')->label(__('Lokasi'))->placeholder(Edition::pick('Jakarta Selatan', 'Atlanta, GA'))->maxLength(120),
                            Select::make('employment_type')->label(__('Jenis pekerjaan'))->options(self::employmentOptions())->default('full_time')->required()->native(false),
                            Select::make('work_mode')->label(__('Mode kerja'))->options(self::workModeOptions())->default('hybrid')->required()->native(false),
                            TextInput::make('salary_range')->label(__('Rentang gaji'))->placeholder(Edition::pick('Rp15–22 jt / bulan', '$85,000–$110,000 / year'))->maxLength(120),
                            DatePicker::make('closes_at')->label(__('Ditutup pada'))->native(false)->displayFormat(__('d M Y'))
                                ->helperText(__('Kosongkan bila lowongan dibuka sampai terisi.')),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                Columns::translated('title', __('Posisi')),
                TextColumn::make('department')
                    ->label(__('Departemen'))
                    ->state(fn (JobOpening $record): ?string => $record->getTranslation('department', Edition::locale(), false) ?: null)
                    ->toggleable(),
                TextColumn::make('employment_type')->label(__('Jenis'))->badge()->color('gray')
                    ->formatStateUsing(fn (string $state): string => self::employmentOptions()[$state] ?? $state)
                    ->description(fn (JobOpening $record): string => trim(($record->location ? $record->location.' · ' : '').(self::workModeOptions()[$record->work_mode] ?? ''))),
                Publishing::statusColumn(),
                TextColumn::make('closes_at')->label(Edition::pick('Ditutup', 'Closes'))->date(__('d M Y'))->placeholder(__('Sampai terisi'))->sortable()
                    ->color(fn (JobOpening $record): string => $record->closes_at?->isPast() ? 'danger' : 'gray'),
                TextColumn::make('applications_count')->label(__('Pelamar'))->counts('applications')->badge()->color('info')->alignCenter(),
            ])
            ->filters([
                Publishing::statusFilter(),
                SelectFilter::make('employment_type')->label(__('Jenis pekerjaan'))->options(self::employmentOptions()),
                SelectFilter::make('work_mode')->label(__('Mode kerja'))->options(self::workModeOptions()),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading(__('Belum ada lowongan'))
            ->emptyStateDescription(__('Buka posisi baru agar tampil di halaman Karier.'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobOpenings::route('/'),
            'create' => CreateJobOpening::route('/create'),
            'edit' => EditJobOpening::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        return (string) $record->getTranslation('title', Edition::locale(), false);
    }
}
