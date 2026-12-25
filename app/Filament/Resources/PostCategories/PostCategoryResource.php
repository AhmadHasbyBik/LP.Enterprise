<?php

namespace App\Filament\Resources\PostCategories;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\PostCategories\Pages\ManagePostCategories;
use App\Filament\Support\Columns;
use App\Filament\Support\Fields;
use App\Filament\Support\Translatable;
use App\Models\PostCategory;
use App\Support\Edition;
use App\Support\Localized;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class PostCategoryResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = PostCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Folder;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 41;

    protected static ?string $modelLabel = 'kategori artikel';

    protected static ?string $pluralModelLabel = 'kategori artikel';

    protected static ?string $navigationLabel = 'Kategori Artikel';

    protected static ?string $slug = 'kategori-artikel';

    protected static bool $isGloballySearchable = false;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Translatable::tabs(fn (string $locale, bool $required) => [
                    Fields::titleWithSlug($locale, $required, 'name', __('Nama')),
                    Fields::slug($locale, Localized::prefix('insights.index', $locale).($locale === 'id' ? '?kategori=' : '?category=')),
                    Textarea::make("description.{$locale}")->label(__('Deskripsi'))->rows(3)->maxLength(400),
                ], 'category'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                Columns::translated('name', __('Nama')),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->state(fn (PostCategory $record): ?string => $record->getTranslation('slug', Edition::locale(), false))
                    ->fontFamily('mono')
                    ->color('gray'),
                TextColumn::make('posts_count')->label(__('Artikel'))->counts('posts')->badge()->color('gray')->alignCenter(),
            ])
            ->recordActions([
                EditAction::make()->mutateRecordDataUsing(fn (array $data, Model $record): array => Translatable::fill($record, $data)),
                DeleteAction::make(),
            ])
            ->emptyStateHeading(__('Belum ada kategori'))
            ->emptyStateDescription(__('Kelompokkan artikel agar mudah ditelusuri pembaca.'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePostCategories::route('/'),
        ];
    }
}
