<?php

namespace App\Filament\Resources\JobOpenings;

use App\Filament\Resources\JobOpenings\Pages\CreateJobOpening;
use App\Filament\Resources\JobOpenings\Pages\EditJobOpening;
use App\Filament\Resources\JobOpenings\Pages\ListJobOpenings;
use App\Filament\Support\Columns;
use App\Filament\Support\Fields;
use App\Filament\Support\Publishing;
use App\Filament\Support\SeoSection;
use App\Filament\Support\Translatable;
use App\Models\JobOpening;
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
        return collect(JobOpening::EMPLOYMENT_TYPES)->map(fn (array $l) => $l['id'])->all();
    }

    /** @return array<string, string> */
    public static function workModeOptions(): array
    {
        return collect(JobOpening::WORK_MODES)->map(fn (array $l) => $l['id'])->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Deskripsi lowongan')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Fields::titleWithSlug($locale, $required, 'title', 'Posisi'),
                                Fields::slug($locale, $locale === 'id' ? '/karier/' : '/en/careers/'),
                                TextInput::make("department.{$locale}")->label('Departemen')->maxLength(120),
                                Textarea::make("summary.{$locale}")->label('Ringkasan')->rows(3)->maxLength(500)->required($required),
                                Fields::richText("body.{$locale}", 'Tanggung jawab & kualifikasi'),
                            ], 'job-content'),
                        ]),
                    SeoSection::make(descriptionField: 'summary', route: 'careers.show', withOgImage: false),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Publishing::section(),
                    Section::make('Detail posisi')
                        ->icon(Heroicon::OutlinedMapPin)
                        ->schema([
                            TextInput::make('location')->label('Lokasi')->placeholder('Jakarta Selatan')->maxLength(120),
                            Select::make('employment_type')->label('Jenis pekerjaan')->options(self::employmentOptions())->default('full_time')->required()->native(false),
                            Select::make('work_mode')->label('Mode kerja')->options(self::workModeOptions())->default('hybrid')->required()->native(false),
                            TextInput::make('salary_range')->label('Rentang gaji')->placeholder('Rp15–22 jt / bulan')->maxLength(120),
                            DatePicker::make('closes_at')->label('Ditutup pada')->native(false)->displayFormat('d M Y')
                                ->helperText('Kosongkan bila lowongan dibuka sampai terisi.'),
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
                Columns::translated('title', 'Posisi'),
                TextColumn::make('department')
                    ->label('Departemen')
                    ->state(fn (JobOpening $record): ?string => $record->getTranslation('department', 'id', false) ?: null)
                    ->toggleable(),
                TextColumn::make('employment_type')->label('Jenis')->badge()->color('gray')
                    ->formatStateUsing(fn (string $state): string => self::employmentOptions()[$state] ?? $state)
                    ->description(fn (JobOpening $record): string => trim(($record->location ? $record->location.' · ' : '').(self::workModeOptions()[$record->work_mode] ?? ''))),
                Publishing::statusColumn(),
                TextColumn::make('closes_at')->label('Ditutup')->date('d M Y')->placeholder('Sampai terisi')->sortable()
                    ->color(fn (JobOpening $record): string => $record->closes_at?->isPast() ? 'danger' : 'gray'),
                TextColumn::make('applications_count')->label('Pelamar')->counts('applications')->badge()->color('info')->alignCenter(),
            ])
            ->filters([
                Publishing::statusFilter(),
                SelectFilter::make('employment_type')->label('Jenis pekerjaan')->options(self::employmentOptions()),
                SelectFilter::make('work_mode')->label('Mode kerja')->options(self::workModeOptions()),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading('Belum ada lowongan')
            ->emptyStateDescription('Buka posisi baru agar tampil di halaman Karier.');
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
        return (string) $record->getTranslation('title', 'id', false);
    }
}
