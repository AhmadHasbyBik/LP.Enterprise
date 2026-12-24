<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Filament\Support\Columns;
use App\Filament\Support\Publishing;
use App\Models\Post;
use App\Models\PostCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with(['category', 'author']))
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')
                    ->label('')
                    ->collection('cover')
                    ->conversion('thumb')
                    ->imageWidth(72)
                    ->imageHeight(52)
                    ->extraImgAttributes(['class' => 'saka-thumb']),
                Columns::translated('title', 'Judul'),
                TextColumn::make('category_name')
                    ->label('Kategori')
                    ->state(fn (Post $record): ?string => $record->category?->getTranslation('name', 'id', false))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('author.name')->label('Penulis')->toggleable(),
                Publishing::statusColumn(),
                IconColumn::make('is_featured')->label('Pilihan')->boolean()->alignCenter()->toggleable(),
                TextColumn::make('views')->label('Dilihat')->numeric(thousandsSeparator: '.')->sortable()->alignEnd()->toggleable(),
                TextColumn::make('reading_time')->label('Baca')->suffix(' mnt')->alignEnd()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Publishing::statusFilter(),
                SelectFilter::make('post_category_id')
                    ->label('Kategori')
                    ->options(fn (): array => PostCategory::query()->orderBy('sort')->get()->mapWithKeys(fn (PostCategory $c) => [$c->id => $c->getTranslation('name', 'id', false)])->all()),
                SelectFilter::make('author_id')->label('Penulis')->relationship('author', 'name'),
                TernaryFilter::make('is_featured')->label('Pilihan'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading('Belum ada artikel')
            ->emptyStateDescription('Tulis wawasan pertama untuk halaman Wawasan.');
    }
}
