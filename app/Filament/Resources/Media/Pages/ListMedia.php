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

    protected ?string $subheading = 'Semua gambar situs di satu tempat. Lengkapi teks alt agar ramah aksesibilitas & SEO.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make('upload')
                ->label('Unggah aset')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->model(MediaAsset::class)
                ->modalHeading('Unggah aset baru')
                ->modalDescription('Aset umum dapat dipakai ulang di mana saja (mis. tautan di artikel).')
                ->modalSubmitActionLabel('Unggah')
                ->createAnother(false)
                ->visible(fn (): bool => MediaResource::canCreate())
                ->schema([
                    TextInput::make('title')->label('Judul aset')->required()->maxLength(255),
                    MediaField::image('file', 'Berkas gambar', required: true),
                ])
                ->successNotificationTitle('Aset diunggah'),
        ];
    }
}
