<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Filament\Support\Columns;
use App\Filament\Support\Translatable;
use App\Models\Faq;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::QuestionMarkCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 80;

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'FAQ';

    protected static ?string $navigationLabel = 'FAQ';

    protected static ?string $slug = 'faq';

    /** @return array<int|string, string> */
    public static function serviceOptions(): array
    {
        return Service::query()->orderBy('sort')->get()
            ->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', 'id', false)])
            ->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Pertanyaan & jawaban')
                    ->icon(Heroicon::OutlinedQuestionMarkCircle)
                    ->schema([
                        Select::make('service_id')
                            ->label('Layanan')
                            ->options(fn (): array => self::serviceOptions())
                            ->placeholder('Umum (tanpa layanan)')
                            ->helperText('Kosongkan untuk FAQ umum di halaman Kontak/Layanan.')
                            ->searchable(),
                        Translatable::tabs(fn (string $locale, bool $required) => [
                            TextInput::make("question.{$locale}")->label('Pertanyaan')->required($required)->maxLength(255),
                            Textarea::make("answer.{$locale}")->label('Jawaban')->rows(6)->required($required),
                        ], 'faq'),
                        Toggle::make('is_visible')->label('Tampilkan di situs')->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('service'))
            ->columns([
                Columns::translated('question', 'Pertanyaan'),
                TextColumn::make('service_label')
                    ->label('Layanan')
                    ->state(fn (Faq $record): string => $record->service?->getTranslation('title', 'id', false) ?? 'Umum')
                    ->badge()
                    ->color(fn (Faq $record): string => $record->service_id ? 'primary' : 'gray'),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->filters([
                SelectFilter::make('service')
                    ->label('Layanan')
                    ->options(fn (): array => ['general' => 'Umum (tanpa layanan)'] + self::serviceOptions())
                    ->query(fn (Builder $query, array $data): Builder => match (true) {
                        blank($data['value'] ?? null) => $query,
                        $data['value'] === 'general' => $query->whereNull('service_id'),
                        default => $query->where('service_id', $data['value']),
                    }),
                TernaryFilter::make('is_visible')->label('Tampil di situs'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading('Belum ada FAQ')
            ->emptyStateDescription('Jawab pertanyaan yang paling sering diajukan calon klien.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}
