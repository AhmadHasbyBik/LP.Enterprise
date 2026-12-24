<?php

namespace App\Filament\Resources\CaseStudies\Tables;

use App\Filament\Support\Columns;
use App\Filament\Support\EmptyState;
use App\Filament\Support\Publishing;
use App\Models\Service;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class CaseStudiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->contentGrid(['md' => 2, 'xl' => 3])
            ->columns([
                Stack::make([
                    SpatieMediaLibraryImageColumn::make('cover')
                        ->label('Sampul')
                        ->collection('cover')
                        ->conversion('md')
                        ->imageWidth('100%')
                        ->imageHeight(176)
                        ->defaultImageUrl(asset('images/admin/placeholder-cover.svg'))
                        ->extraImgAttributes(['class' => 'saka-card-cover', 'loading' => 'lazy']),
                    Stack::make([
                        TextColumn::make('client_name')
                            ->label('Klien')
                            ->searchable()
                            ->size('xs')
                            ->color('gray')
                            ->extraAttributes(['class' => 'saka-card-eyebrow']),
                        Columns::translated('title', 'Judul', withEnglish: false, limit: 90)
                            ->extraAttributes(['class' => 'saka-card-title']),
                        Split::make([
                            Publishing::statusColumn(),
                            IconColumn::make('is_featured')
                                ->label('Unggulan')
                                ->icon(fn (bool $state): ?string => $state ? 'heroicon-s-star' : null)
                                ->color('warning')
                                ->tooltip('Unggulan'),
                            TextColumn::make('year')->label('Tahun')->color('gray')->size('xs')->alignEnd(),
                        ]),
                    ])->space(2)->extraAttributes(['class' => 'saka-card-body']),
                ])->space(3),
            ])
            ->filters([
                Publishing::statusFilter(),
                SelectFilter::make('service_id')
                    ->label('Layanan')
                    ->options(fn (): array => Service::query()->orderBy('sort')->get()->mapWithKeys(fn (Model $s) => [$s->id => $s->getTranslation('title', 'id', false)])->all()),
                TernaryFilter::make('is_featured')->label('Unggulan'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->paginationPageOptions([12, 24, 48])
            ->defaultPaginationPageOption(12)
            ->extraAttributes(['class' => 'saka-card-grid'])
            ->emptyStateIcon(EmptyState::illustration('media'))
            ->emptyStateHeading('Belum ada studi kasus')
            ->emptyStateDescription('Ceritakan hasil kerja untuk klien, lengkap dengan angka.');
    }
}
