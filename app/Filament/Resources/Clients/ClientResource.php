<?php

namespace App\Filament\Resources\Clients;

use App\Enums\ClientType;
use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\Clients\Pages\CreateClient;
use App\Filament\Resources\Clients\Pages\EditClient;
use App\Filament\Resources\Clients\Pages\ListClients;
use App\Filament\Support\MediaField;
use App\Filament\Support\Translatable;
use App\Models\Client;
use App\Support\Edition;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class ClientResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::BuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 60;

    protected static ?string $modelLabel = 'klien & mitra';

    protected static ?string $pluralModelLabel = 'klien & mitra';

    protected static ?string $navigationLabel = 'Klien & Mitra';

    protected static ?string $slug = 'klien';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Detail'))
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->schema([
                            Grid::make(['default' => 1, 'md' => 2])->schema([
                                TextInput::make('name')->label(__('Nama'))->required()->maxLength(160),
                                Select::make('type')->label(__('Jenis'))->options(ClientType::class)->default(ClientType::Client)->required()->native(false),
                                TextInput::make('url')->label(__('Situs web'))->url()->maxLength(255),
                                TextInput::make('year')->label(__('Tahun'))->numeric()->minValue(1990)->maxValue(2100),
                            ]),
                            Translatable::tabs(fn (string $locale) => [
                                TextInput::make("industry.{$locale}")->label(__('Industri'))->maxLength(120),
                                Textarea::make("description.{$locale}")->label(__('Keterangan'))->rows(3)->maxLength(600),
                            ], 'client'),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make(__('Tampilan'))
                        ->icon(Heroicon::OutlinedEye)
                        ->schema([Toggle::make('is_visible')->label(__('Tampilkan di situs'))->default(true)]),
                    Section::make('Logo')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([MediaField::image('logo', 'Logo', helperText: __('Gunakan PNG/WebP berlatar transparan, maks. 6 MB.'))]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')->label('')->collection('logo')->conversion('thumb')->imageWidth(72)->imageHeight(40)
                    ->extraImgAttributes(['class' => 'saka-logo-thumb']),
                TextColumn::make('name')->label(__('Nama'))->searchable()->sortable()->weight('medium')
                    ->description(fn (Client $record): ?string => $record->getTranslation('industry', Edition::locale(), false) ?: null),
                TextColumn::make('type')->label(__('Jenis'))->badge(),
                TextColumn::make('year')->label(__('Tahun'))->sortable()->toggleable(),
                ToggleColumn::make('is_visible')->label(__('Tampil')),
            ])
            ->filters([
                TernaryFilter::make('is_visible')->label(__('Tampil di situs')),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading(__('Belum ada entri'))
            ->emptyStateDescription(__('Tambahkan klien, mitra, sertifikasi, atau penghargaan.'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClients::route('/'),
            'create' => CreateClient::route('/create'),
            'edit' => EditClient::route('/{record}/edit'),
        ];
    }
}
