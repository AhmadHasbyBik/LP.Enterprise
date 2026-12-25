<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\Testimonials\Pages\CreateTestimonial;
use App\Filament\Resources\Testimonials\Pages\EditTestimonial;
use App\Filament\Resources\Testimonials\Pages\ListTestimonials;
use App\Filament\Support\Columns;
use App\Filament\Support\MediaField;
use App\Filament\Support\Translatable;
use App\Models\Testimonial;
use App\Support\Edition;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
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

class TestimonialResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ChatBubbleBottomCenterText;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 70;

    protected static ?string $modelLabel = 'testimoni';

    protected static ?string $pluralModelLabel = 'testimoni';

    protected static ?string $navigationLabel = 'Testimoni';

    protected static ?string $slug = 'testimoni';

    protected static ?string $recordTitleAttribute = 'author_name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Kutipan'))
                        ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Textarea::make("quote.{$locale}")->label(__('Kutipan'))->rows(4)->maxLength(800)->required($required),
                                TextInput::make("author_role.{$locale}")->label(__('Jabatan pemberi testimoni'))->maxLength(160),
                            ], 'testimonial'),
                            Grid::make(['default' => 1, 'md' => 2])->schema([
                                TextInput::make('author_name')->label(__('Nama'))->required()->maxLength(160),
                                TextInput::make('company')->label(__('Perusahaan'))->maxLength(160),
                            ]),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make(__('Tampilan'))
                        ->icon(Heroicon::OutlinedEye)
                        ->schema([
                            ToggleButtons::make('rating')
                                ->label(__('Penilaian'))
                                ->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'])
                                ->icons(array_fill_keys([1, 2, 3, 4, 5], 'heroicon-s-star'))
                                ->default(5)
                                ->inline()
                                ->required(),
                            Toggle::make('is_featured')->label(__('Unggulan')),
                            Toggle::make('is_visible')->label(__('Tampilkan di situs'))->default(true),
                        ]),
                    Section::make(__('Foto'))
                        ->icon(Heroicon::OutlinedCamera)
                        ->schema([MediaField::image('photo', __('Foto'), aspectRatio: '1:1')]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('photo')->label('')->collection('photo')->conversion('thumb')->circular()->imageSize(40),
                TextColumn::make('author_name')->label(__('Nama'))->searchable()->weight('medium')
                    ->description(fn (Testimonial $record): ?string => $record->company),
                Columns::translated('quote', __('Kutipan'), withSecondary: false, limit: 90),
                TextColumn::make('rating')->label(Edition::pick('Nilai', 'Rating'))
                    ->formatStateUsing(fn (?int $state): string => str_repeat('★', (int) $state).str_repeat('☆', 5 - (int) $state))
                    ->color('warning')
                    ->sortable(),
                ToggleColumn::make('is_featured')->label(__('Unggulan')),
                ToggleColumn::make('is_visible')->label(__('Tampil')),
            ])
            ->filters([
                TernaryFilter::make('is_featured')->label(__('Unggulan')),
                TernaryFilter::make('is_visible')->label(__('Tampil di situs')),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading(__('Belum ada testimoni'))
            ->emptyStateDescription(__('Kutipan klien memperkuat kepercayaan calon klien.'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestimonials::route('/'),
            'create' => CreateTestimonial::route('/create'),
            'edit' => EditTestimonial::route('/{record}/edit'),
        ];
    }
}
