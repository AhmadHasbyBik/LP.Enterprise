<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Filament\Support\Columns;
use App\Filament\Support\Publishing;
use App\Models\Post;
use App\Models\PostCategory;
use App\Support\Edition;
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
                Columns::translated('title', __('Judul')),
                TextColumn::make('category_name')
                    ->label(__('Kategori'))
                    ->state(fn (Post $record): ?string => $record->category?->getTranslation('name', Edition::locale(), false))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('author.name')->label(__('Penulis'))->toggleable(),
                Publishing::statusColumn(),
                IconColumn::make('is_featured')->label(__('Pilihan'))->boolean()->alignCenter()->toggleable(),
                TextColumn::make('views')->label(__('Dilihat'))->numeric(thousandsSeparator: '.')->sortable()->alignEnd()->toggleable(),
                TextColumn::make('reading_time')->label(__('Baca'))->suffix(Edition::pick(' mnt', ' min'))->alignEnd()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Publishing::statusFilter(),
                SelectFilter::make('post_category_id')
                    ->label(__('Kategori'))
                    ->options(fn (): array => PostCategory::query()->orderBy('sort')->get()->mapWithKeys(fn (PostCategory $c) => [$c->id => $c->getTranslation('name', Edition::locale(), false)])->all()),
                SelectFilter::make('author_id')->label(__('Penulis'))->relationship('author', 'name'),
                TernaryFilter::make('is_featured')->label(__('Pilihan')),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading(__('Belum ada artikel'))
            ->emptyStateDescription(__('Tulis wawasan pertama untuk halaman Wawasan.'));
    }
}
