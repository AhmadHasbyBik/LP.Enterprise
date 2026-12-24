<?php

namespace App\Filament\Resources\Services\RelationManagers;

use App\Filament\Support\Columns;
use App\Filament\Support\Translatable;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FaqsRelationManager extends RelationManager
{
    protected static string $relationship = 'faqs';

    protected static ?string $title = 'Pertanyaan umum (FAQ)';

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'FAQ';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Translatable::tabs(fn (string $locale, bool $required) => [
                    TextInput::make("question.{$locale}")->label('Pertanyaan')->required($required)->maxLength(255),
                    Textarea::make("answer.{$locale}")->label('Jawaban')->rows(5)->required($required),
                ], 'faq'),
                Toggle::make('is_visible')->label('Tampilkan di situs')->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                Columns::translated('question', 'Pertanyaan'),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah FAQ'),
            ])
            ->recordActions([
                EditAction::make()->mutateRecordDataUsing(fn (array $data, Model $record): array => Translatable::fill($record, $data)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ])
            ->emptyStateHeading('Belum ada FAQ untuk layanan ini');
    }
}
