<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Resources\Media\MediaResource;
use App\Filament\Support\MediaField;
use App\Models\MediaAsset;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListMedia extends ListRecords
{
    protected static string $resource = MediaResource::class;

    public function getSubheading(): ?string
    {
        return __('Semua gambar situs di satu tempat. Lengkapi teks alt agar ramah aksesibilitas & SEO.');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make('upload')
                ->label(__('Unggah aset'))
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->model(MediaAsset::class)
                ->modalHeading(__('Unggah aset baru'))
                ->modalDescription(__('Aset umum dapat dipakai ulang di mana saja (mis. tautan di artikel).'))
                ->modalSubmitActionLabel(__('Unggah'))
                ->createAnother(false)
                ->visible(fn (): bool => MediaResource::canCreate())
                ->schema([
                    TextInput::make('title')->label(__('Judul aset'))->required()->maxLength(255),
                    MediaField::image('file', __('Berkas gambar'), required: true),
                ])
                ->successNotificationTitle(__('Aset diunggah')),
        ];
    }
}
