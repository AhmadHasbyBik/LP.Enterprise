<?php

namespace App\Filament\Resources\Services\Tables;

use App\Filament\Support\Columns;
use App\Filament\Support\Publishing;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')
                    ->label('')
                    ->collection('cover')
                    ->conversion('thumb')
                    ->imageWidth(64)
                    ->imageHeight(48)
                    ->extraImgAttributes(['class' => 'saka-thumb']),
                Columns::translated('title', __('Layanan')),
                Publishing::statusColumn(),
                IconColumn::make('is_featured')->label(__('Unggulan'))->boolean()->alignCenter(),
                TextColumn::make('faqs_count')->label('FAQ')->counts('faqs')->badge()->color('gray')->alignCenter(),
                TextColumn::make('updated_at')->label(__('Diperbarui'))->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Publishing::statusFilter(),
                TernaryFilter::make('is_featured')->label(__('Unggulan')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading(__('Belum ada layanan'))
            ->emptyStateDescription(__('Tambahkan layanan pertama agar tampil di halaman Layanan.'));
    }
}
