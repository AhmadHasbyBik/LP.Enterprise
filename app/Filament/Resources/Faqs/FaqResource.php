<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Filament\Support\Columns;
use App\Filament\Support\Translatable;
use App\Models\Faq;
use App\Models\Service;
use App\Support\Edition;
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
    use TranslatesLabels;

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
            ->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', Edition::locale(), false)])
            ->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make(__('Pertanyaan & jawaban'))
                    ->icon(Heroicon::OutlinedQuestionMarkCircle)
                    ->schema([
                        Select::make('service_id')
                            ->label(__('Layanan'))
                            ->options(fn (): array => self::serviceOptions())
                            ->placeholder(__('Umum (tanpa layanan)'))
                            ->helperText(__('Kosongkan untuk FAQ umum di halaman Kontak/Layanan.'))
                            ->searchable(),
                        Translatable::tabs(fn (string $locale, bool $required) => [
                            TextInput::make("question.{$locale}")->label(__('Pertanyaan'))->required($required)->maxLength(255),
                            Textarea::make("answer.{$locale}")->label(__('Jawaban'))->rows(6)->required($required),
                        ], 'faq'),
                        Toggle::make('is_visible')->label(__('Tampilkan di situs'))->default(true),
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
                Columns::translated('question', __('Pertanyaan')),
                TextColumn::make('service_label')
                    ->label(__('Layanan'))
                    ->state(fn (Faq $record): string => $record->service?->getTranslation('title', Edition::locale(), false) ?? __('Umum'))
                    ->badge()
                    ->color(fn (Faq $record): string => $record->service_id ? 'primary' : 'gray'),
                ToggleColumn::make('is_visible')->label(__('Tampil')),
            ])
            ->filters([
                SelectFilter::make('service')
                    ->label(__('Layanan'))
                    ->options(fn (): array => ['general' => __('Umum (tanpa layanan)')] + self::serviceOptions())
                    ->query(fn (Builder $query, array $data): Builder => match (true) {
                        blank($data['value'] ?? null) => $query,
                        $data['value'] === 'general' => $query->whereNull('service_id'),
                        default => $query->where('service_id', $data['value']),
                    }),
                TernaryFilter::make('is_visible')->label(__('Tampil di situs')),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading(__('Belum ada FAQ'))
            ->emptyStateDescription(__('Jawab pertanyaan yang paling sering diajukan calon klien.'));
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
