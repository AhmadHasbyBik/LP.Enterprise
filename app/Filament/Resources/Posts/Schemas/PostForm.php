<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\Fields;
use App\Filament\Support\MediaField;
use App\Filament\Support\Publishing;
use App\Filament\Support\SeoSection;
use App\Filament\Support\Translatable;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\TeamMember;
use App\Support\Edition;
use App\Support\Localized;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Artikel'))
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Fields::titleWithSlug($locale, $required),
                                Fields::slug($locale, Localized::prefix('insights.show', $locale)),
                                Textarea::make("excerpt.{$locale}")->label(__('Ringkasan'))->rows(3)->maxLength(400)->required($required),
                                Fields::richText("body.{$locale}", __('Isi artikel'))->required($required),
                            ], 'post-content'),
                        ]),
                    SeoSection::make(descriptionField: 'excerpt', route: 'insights.show'),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Publishing::section([
                        Toggle::make('is_featured')->label(__('Artikel pilihan')),
                    ]),
                    Section::make(__('Klasifikasi'))
                        ->icon(Heroicon::OutlinedTag)
                        ->schema([
                            Select::make('post_category_id')
                                ->label(__('Kategori'))
                                ->options(fn (): array => PostCategory::query()->orderBy('sort')->get()->mapWithKeys(fn (PostCategory $c) => [$c->id => $c->getTranslation('name', Edition::locale(), false)])->all())
                                ->searchable()
                                ->placeholder(__('Pilih kategori')),
                            Select::make('author_id')
                                ->label(__('Penulis'))
                                ->options(fn (): array => TeamMember::query()->orderBy('sort')->pluck('name', 'id')->all())
                                ->searchable()
                                ->placeholder(__('Pilih anggota tim')),
                            Text::make(fn (?Post $record): string => $record
                                ? __('Waktu baca ±:menit menit · Dilihat :kali kali', ['menit' => $record->reading_time, 'kali' => Edition::number((int) $record->views)])
                                : __('Waktu baca dihitung otomatis dari isi Bahasa Indonesia.'))
                                ->extraAttributes(['class' => 'saka-muted-note']),
                        ]),
                    Section::make(__('Gambar sampul'))
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([MediaField::image('cover', __('Sampul'), aspectRatio: null)]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
