<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Filament\Resources\Posts\Tables\PostsTable;
use App\Models\Post;
use App\Support\Edition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class PostResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Newspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 40;

    protected static ?string $modelLabel = 'artikel';

    protected static ?string $pluralModelLabel = 'artikel';

    protected static ?string $navigationLabel = 'Artikel';

    protected static ?string $slug = 'artikel';

    protected static ?bool $isGlobalSearchForcedCaseInsensitive = true;

    public static function form(Schema $schema): Schema
    {
        return PostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'excerpt'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        return (string) $record->getTranslation('title', Edition::locale(), false);
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            __('Kategori') => $record->category?->getTranslation('name', Edition::locale(), false) ?? '—',
            'Status' => $record->isScheduled() ? __('Terjadwal') : $record->status?->getLabel(),
        ];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with('category');
    }
}
