<?php

namespace App\Filament\Resources\TeamMembers;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\TeamMembers\Pages\CreateTeamMember;
use App\Filament\Resources\TeamMembers\Pages\EditTeamMember;
use App\Filament\Resources\TeamMembers\Pages\ListTeamMembers;
use App\Filament\Support\Columns;
use App\Filament\Support\MediaField;
use App\Filament\Support\Translatable;
use App\Models\TeamMember;
use App\Support\Edition;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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

class TeamMemberResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = TeamMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 50;

    protected static ?string $modelLabel = 'anggota tim';

    protected static ?string $pluralModelLabel = 'tim';

    protected static ?string $navigationLabel = 'Tim';

    protected static ?string $slug = 'tim';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Profil'))
                        ->icon(Heroicon::OutlinedIdentification)
                        ->schema([
                            Grid::make(['default' => 1, 'md' => 2])->schema([
                                TextInput::make('name')->label(__('Nama lengkap'))->required()->maxLength(160),
                                TextInput::make('credentials')->label(__('Kredensial'))->placeholder(Edition::pick('CA, BKP C, M.Ak.', 'CPA, CFE'))->maxLength(160),
                            ]),
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                TextInput::make("position.{$locale}")->label(__('Jabatan'))->required($required)->maxLength(160),
                                Textarea::make("bio.{$locale}")->label(__('Biografi singkat'))->rows(5)->maxLength(1500),
                            ], 'team'),
                        ]),
                    Section::make(__('Kontak'))
                        ->icon(Heroicon::OutlinedAtSymbol)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextInput::make('email')->label('Email')->email()->maxLength(160),
                            TextInput::make('linkedin_url')->label(__('URL LinkedIn'))->url()->maxLength(255),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make(__('Tampilan'))
                        ->icon(Heroicon::OutlinedEye)
                        ->schema([
                            Toggle::make('is_visible')->label(__('Tampilkan di situs'))->default(true),
                            Toggle::make('is_leadership')->label(__('Tim manajemen / partner')),
                        ]),
                    Section::make(__('Foto'))
                        ->icon(Heroicon::OutlinedCamera)
                        ->schema([MediaField::image('photo', __('Foto profil'), aspectRatio: '4:5')]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('photo')->label('')->collection('photo')->conversion('thumb')->circular()->imageSize(44),
                TextColumn::make('name')->label(__('Nama'))->searchable()->sortable()->weight('medium')
                    ->description(fn (TeamMember $record): ?string => $record->credentials),
                Columns::translated('position', __('Jabatan'), withSecondary: false),
                TextColumn::make('is_leadership')->label(__('Peran'))->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? __('Partner') : __('Tim'))
                    ->color(fn (bool $state): string => $state ? 'primary' : 'gray'),
                ToggleColumn::make('is_visible')->label(__('Tampil')),
            ])
            ->filters([
                TernaryFilter::make('is_leadership')->label(__('Tim manajemen')),
                TernaryFilter::make('is_visible')->label(__('Tampil di situs')),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading(__('Belum ada anggota tim'))
            ->emptyStateDescription(__('Tampilkan partner dan tim yang menangani klien.'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTeamMembers::route('/'),
            'create' => CreateTeamMember::route('/create'),
            'edit' => EditTeamMember::route('/{record}/edit'),
        ];
    }
}
