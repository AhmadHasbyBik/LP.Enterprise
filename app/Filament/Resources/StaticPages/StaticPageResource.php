<?php

namespace App\Filament\Resources\StaticPages;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\StaticPages\Pages\EditStaticPage;
use App\Filament\Resources\StaticPages\Pages\ListStaticPages;
use App\Filament\Support\ContentBlocks;
use App\Filament\Support\Fields;
use App\Filament\Support\MediaField;
use App\Filament\Support\SeoSection;
use App\Filament\Support\Translatable;
use App\Models\Page;
use App\Support\Edition;
use App\Support\Localized;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Throwable;
use UnitEnum;

/**
 * Halaman statis (Beranda, Tentang, dst). Tidak dapat ditambah/dihapus; hanya disunting.
 */
class StaticPageResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::DocumentDuplicate;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'halaman';

    protected static ?string $pluralModelLabel = 'halaman';

    protected static ?string $navigationLabel = 'Halaman';

    protected static ?string $slug = 'halaman';

    public static function getRecordTitle(?Model $record): string
    {
        return $record instanceof Page ? __(Page::KEYS[$record->key] ?? $record->key) : __('Halaman');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function publicUrl(Page $page, ?string $locale = null): ?string
    {
        $locale ??= Translatable::default();

        try {
            return $page->routeName() ? Localized::route($page->routeName(), [], $locale) : null;
        } catch (Throwable) {
            return null;
        }
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(fn (?Page $record): array => static::formComponents($record));
    }

    /** @return array<int, mixed> */
    public static function formComponents(?Page $record): array
    {
        $template = $record?->content[Translatable::default()] ?? [];

        return [
            Tabs::make('page')
                ->persistTabInQueryString()
                ->columnSpanFull()
                ->tabs([
                    Tab::make(__('Judul & pengantar'))
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => array_filter([
                                TextInput::make("title.{$locale}")->label(__('Judul halaman'))->required($required)->maxLength(180),
                                Textarea::make("subtitle.{$locale}")->label(__('Subjudul / pengantar'))->rows(3)->maxLength(400),
                                $record?->key === 'privacy' ? Fields::richText("body.{$locale}", __('Isi kebijakan')) : null,
                            ]), 'page-main'),
                            MediaField::image('cover', __('Gambar sampul (opsional)')),
                        ]),
                    Tab::make(__('Blok konten'))
                        ->icon(Heroicon::OutlinedSquares2x2)
                        ->visible(filled($template))
                        ->schema([
                            Translatable::tabs(fn (string $locale) => ContentBlocks::schema($template, "content.{$locale}"), 'page-blocks'),
                        ]),
                    Tab::make('SEO')
                        ->icon(Heroicon::OutlinedMagnifyingGlass)
                        ->schema([
                            SeoSection::make(
                                titleField: 'title',
                                descriptionField: 'subtitle',
                                url: fn (Get $get, string $locale, ?Model $record): ?string => $record instanceof Page ? static::publicUrl($record, $locale) : null,
                            ),
                        ]),
                ]),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id')
            ->paginated(false)
            ->columns([
                TextColumn::make('title')
                    ->label(__('Halaman'))
                    ->formatStateUsing(fn (Page $record): string => $record->getTranslation('title', Edition::locale(), false))
                    ->description(fn (Page $record): string => __(Page::KEYS[$record->key] ?? $record->key))
                    ->weight('medium')
                    ->searchable(query: fn ($query, string $search) => $query->where('title', 'like', "%{$search}%")),
                TextColumn::make('url')
                    ->label(__('Alamat'))
                    ->state(fn (Page $record): ?string => parse_url((string) static::publicUrl($record), PHP_URL_PATH) ?: '/')
                    ->fontFamily('mono')
                    ->color('gray'),
                TextColumn::make('translation')
                    ->label(Translatable::locales()[Translatable::secondary()])
                    ->state(fn (Page $record): string => filled($record->getTranslation('title', Translatable::secondary(), false)) ? __('Lengkap') : __('Belum'))
                    ->badge()
                    ->color(fn (string $state): string => $state === __('Lengkap') ? 'success' : 'warning'),
                TextColumn::make('updated_at')->label(__('Diperbarui'))->since()->sortable(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label(__('Lihat'))
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Page $record): ?string => static::publicUrl($record), shouldOpenInNewTab: true),
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStaticPages::route('/'),
            'edit' => EditStaticPage::route('/{record}/edit'),
        ];
    }
}
