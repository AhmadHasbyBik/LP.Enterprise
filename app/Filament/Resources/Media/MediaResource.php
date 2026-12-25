<?php

namespace App\Filament\Resources\Media;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\Media\Pages\ListMedia;
use App\Filament\Support\Translatable;
use App\Policies\MediaPolicy;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use UnitEnum;

/**
 * Pustaka Media: seluruh media publik (tanpa CV pelamar di disk privat).
 */
class MediaResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = Media::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Photo;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $navigationLabel = 'Pustaka Media';

    protected static ?string $modelLabel = 'media';

    protected static ?string $pluralModelLabel = 'Pustaka Media';

    protected static ?string $slug = 'pustaka-media';

    protected static ?int $navigationSort = 10;

    protected static bool $isGloballySearchable = false;

    /** Koleksi/disk privat yang tidak boleh tampil di pustaka. */
    public const PRIVATE_COLLECTIONS = ['cv'];

    public const PRIVATE_DISKS = ['local'];

    public static function getAuthorizationResponse(string|UnitEnum $action, ?Model $record = null): Response
    {
        // Model vendor tidak ditemukan otomatis oleh Laravel; daftarkan kebijakan Shield bila belum.
        if (! array_key_exists(Media::class, Gate::policies())) {
            Gate::policy(Media::class, MediaPolicy::class);
        }

        return parent::getAuthorizationResponse($action, $record);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereNotIn('collection_name', self::PRIVATE_COLLECTIONS)
            ->whereNotIn('disk', self::PRIVATE_DISKS)
            ->with('model');
    }

    public static function isImage(Media $media): bool
    {
        return str_starts_with((string) $media->mime_type, 'image/');
    }

    public static function thumbUrl(Media $media): ?string
    {
        if (! self::isImage($media)) {
            return null;
        }

        return $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : $media->getUrl();
    }

    public static function dimensions(Media $media): ?string
    {
        $w = $media->getCustomProperty('width');
        $h = $media->getCustomProperty('height');

        return $w && $h ? "{$w} × {$h} px" : null;
    }

    public static function fileIconDataUri(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 240"><rect width="320" height="240" fill="#efefec"/><g fill="none" stroke="#7d7d75" stroke-width="6" stroke-linejoin="round"><path d="M132 62h40l24 24v92h-64z"/><path d="M172 62v24h24"/></g><g fill="#7d7d75"><rect x="146" y="112" width="34" height="6" rx="3"/><rect x="146" y="128" width="34" height="6" rx="3"/><rect x="146" y="144" width="22" height="6" rx="3"/></g></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextEntry::make('preview')
                        ->hiddenLabel()
                        ->state(fn (Media $record): string => sprintf(
                            '<img src="%s" alt="" class="saka-media-preview">',
                            e(self::thumbUrl($record) ?? self::fileIconDataUri()),
                        ))
                        ->html(),
                    Section::make(__('Detail berkas'))
                        ->compact()
                        ->schema([
                            TextEntry::make('file_name')->label(__('Nama berkas')),
                            TextEntry::make('mime_type')->label(__('Tipe')),
                            TextEntry::make('size')->label(__('Ukuran'))->state(fn (Media $record): string => ModelLabels::bytes($record->size)),
                            TextEntry::make('dimensions')->label(__('Dimensi'))->state(fn (Media $record): string => self::dimensions($record) ?? '—'),
                            TextEntry::make('conversions')
                                ->label(__('Konversi tersedia'))
                                ->state(fn (Media $record): array => array_keys(array_filter($record->generated_conversions ?? [])) ?: [__('Belum ada')])
                                ->badge()
                                ->color('gray'),
                            TextEntry::make('used_by')
                                ->label(__('Dipakai di'))
                                ->state(fn (Media $record): string => ModelLabels::model($record->model_type).' · '.(ModelLabels::title($record->model) ?? '—').' · '.ModelLabels::collection($record->collection_name)),
                        ]),
                ]),
                TextEntry::make('url')
                    ->label(__('URL publik'))
                    ->state(fn (Media $record): string => $record->getFullUrl())
                    ->copyable()
                    ->copyMessage(__('URL disalin'))
                    ->icon(Heroicon::OutlinedClipboardDocument)
                    ->extraAttributes(['class' => 'saka-media-url']),
                TextInput::make('name')->label(__('Nama media'))->required()->maxLength(255),
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    ...collect(Translatable::locales())->map(fn (string $name, string $locale): TextInput => TextInput::make("alt_{$locale}")
                        ->label(__('Teks alt')." ({$name})")
                        ->required(fn (Media $record): bool => Translatable::isDefault($locale) && self::isImage($record))
                        ->validationMessages(['required' => __('Teks alt wajib diisi untuk aksesibilitas & SEO.')])
                        ->maxLength(180))->values()->all(),
                ]),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function fillAlt(Media $record, array $data): array
    {
        $alt = $record->getCustomProperty('alt');
        $data['alt_id'] = is_array($alt) ? ($alt['id'] ?? null) : (Translatable::isDefault('id') ? $alt : null);
        $data['alt_en'] = is_array($alt) ? ($alt['en'] ?? null) : (Translatable::isDefault('en') ? $alt : null);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function saveAlt(Media $record, array $data): Media
    {
        $record->name = $data['name'] ?? $record->name;
        $record->setCustomProperty('alt', ['id' => $data['alt_id'] ?? null, 'en' => $data['alt_en'] ?? null]);
        $record->save();

        return $record;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->contentGrid(['default' => 1, 'sm' => 2, 'lg' => 3, 'xl' => 4, '2xl' => 5])
            ->paginationPageOptions([20, 40, 80])
            ->defaultPaginationPageOption(20)
            ->recordClasses('saka-media-card')
            ->columns([
                Stack::make([
                    ImageColumn::make('thumbnail')
                        ->state(fn (Media $record): ?string => self::thumbUrl($record))
                        ->defaultImageUrl(self::fileIconDataUri())
                        ->imageHeight(160)
                        ->extraImgAttributes(['class' => 'saka-media-thumb', 'loading' => 'lazy'])
                        ->extraAttributes(['class' => 'saka-media-thumb-wrap']),
                    Stack::make([
                        TextColumn::make('name')
                            ->label(__('Nama'))
                            ->weight('semibold')
                            ->limit(40)
                            ->searchable(query: fn (Builder $query, string $search): Builder => $query->where(function (Builder $q) use ($search): void {
                                $needle = '%'.mb_strtolower($search).'%';
                                $q->whereRaw('LOWER(name) LIKE ?', [$needle])
                                    ->orWhereRaw('LOWER(file_name) LIKE ?', [$needle])
                                    ->orWhereRaw('LOWER(custom_properties) LIKE ?', [$needle]);
                            })),
                        TextColumn::make('file_name')
                            ->label(__('Berkas'))
                            ->size('xs')
                            ->color('gray')
                            ->limit(42)
                            ->fontFamily('mono'),
                        Split::make([
                            TextColumn::make('collection_name')
                                ->label(__('Koleksi'))
                                ->badge()
                                ->color('primary')
                                ->formatStateUsing(fn (string $state): string => ModelLabels::collection($state))
                                ->grow(false),
                            TextColumn::make('model_type')
                                ->label(__('Tipe'))
                                ->badge()
                                ->color('gray')
                                ->formatStateUsing(fn (?string $state): string => ModelLabels::model($state))
                                ->grow(false),
                        ])->extraAttributes(['class' => 'saka-media-badges']),
                        TextColumn::make('size')
                            ->label(__('Ukuran'))
                            ->size('xs')
                            ->color('gray')
                            ->formatStateUsing(fn (Media $record): string => collect([ModelLabels::bytes($record->size), self::dimensions($record)])->filter()->implode(' · '))
                            ->sortable(),
                        TextColumn::make('alt_status')
                            ->state(fn (Media $record): ?string => self::isImage($record) && blank(data_get($record->custom_properties, 'alt.'.Translatable::default())) ? __('Alt belum diisi') : null)
                            ->badge()
                            ->color('danger')
                            ->icon(Heroicon::OutlinedExclamationTriangle),
                    ])->space(1)->extraAttributes(['class' => 'saka-media-meta']),
                ])->space(3),
            ])
            ->filters([
                SelectFilter::make('collection_name')
                    ->label(__('Koleksi'))
                    ->options(fn (): array => Media::query()
                        ->whereNotIn('collection_name', self::PRIVATE_COLLECTIONS)
                        ->distinct()
                        ->orderBy('collection_name')
                        ->pluck('collection_name')
                        ->mapWithKeys(fn (string $c): array => [$c => ModelLabels::collection($c)])
                        ->all()),
                SelectFilter::make('model_type')
                    ->label(__('Tipe konten'))
                    ->options(fn (): array => Media::query()
                        ->whereNotIn('collection_name', self::PRIVATE_COLLECTIONS)
                        ->distinct()
                        ->pluck('model_type')
                        ->mapWithKeys(fn (string $c): array => [$c => ModelLabels::model($c)])
                        ->sort()
                        ->all()),
            ])
            ->recordActions([
                Action::make('open')
                    ->label(__('Buka'))
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->iconButton()
                    ->tooltip(__('Buka berkas'))
                    ->url(fn (Media $record): string => $record->getFullUrl(), shouldOpenInNewTab: true),
                EditAction::make()
                    ->label(__('Ubah'))
                    ->modalHeading(__('Detail media'))
                    ->modalWidth('3xl')
                    ->mutateRecordDataUsing(fn (array $data, Media $record): array => self::fillAlt($record, $data))
                    ->using(fn (Media $record, array $data): Media => self::saveAlt($record, $data))
                    ->successNotificationTitle(__('Media diperbarui')),
                DeleteAction::make()
                    ->label(__('Hapus'))
                    ->modalHeading(__('Hapus media?'))
                    ->modalDescription(__('Berkas dan seluruh konversinya akan dihapus permanen. Konten yang memakai gambar ini akan kehilangan gambarnya.')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->modalDescription(__('Berkas terpilih akan dihapus permanen. Konten yang memakainya akan kehilangan gambar.')),
                ]),
            ])
            ->emptyStateHeading(__('Pustaka media masih kosong'))
            ->emptyStateDescription(__('Unggah aset atau tambahkan gambar dari formulir konten. Semua gambar akan terkumpul di sini.'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMedia::route('/'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $missing = static::getEloquentQuery()
            ->where('mime_type', 'like', 'image/%')
            ->get(['id', 'custom_properties', 'mime_type'])
            ->filter(fn (Media $m): bool => blank(data_get($m->custom_properties, 'alt.'.Translatable::default())))
            ->count();

        return $missing > 0 ? (string) $missing : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('Gambar tanpa teks alt');
    }
}
