<?php

namespace App\Filament\Resources\CaseStudies;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\CaseStudies\Pages\CreateCaseStudy;
use App\Filament\Resources\CaseStudies\Pages\EditCaseStudy;
use App\Filament\Resources\CaseStudies\Pages\ListCaseStudies;
use App\Filament\Resources\CaseStudies\Schemas\CaseStudyForm;
use App\Filament\Resources\CaseStudies\Tables\CaseStudiesTable;
use App\Models\CaseStudy;
use App\Support\Edition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class CaseStudyResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = CaseStudy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::PresentationChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 30;

    protected static ?string $modelLabel = 'studi kasus';

    protected static ?string $pluralModelLabel = 'studi kasus';

    protected static ?string $navigationLabel = 'Studi Kasus';

    protected static ?string $slug = 'studi-kasus';

    protected static ?bool $isGlobalSearchForcedCaseInsensitive = true;

    public static function form(Schema $schema): Schema
    {
        return CaseStudyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CaseStudiesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCaseStudies::route('/'),
            'create' => CreateCaseStudy::route('/create'),
            'edit' => EditCaseStudy::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'client_name'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        return (string) $record->getTranslation('title', Edition::locale(), false);
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            __('Klien') => $record->client_name,
            'Status' => $record->isScheduled() ? __('Terjadwal') : $record->status?->getLabel(),
        ];
    }
}
