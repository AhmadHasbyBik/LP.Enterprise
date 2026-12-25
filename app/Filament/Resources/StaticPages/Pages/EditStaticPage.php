<?php

namespace App\Filament\Resources\StaticPages\Pages;

use App\Filament\Concerns\InteractsWithTranslations;
use App\Filament\Resources\StaticPages\StaticPageResource;
use App\Filament\Support\Translatable;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditStaticPage extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = StaticPageResource::class;

    public function getTitle(): string
    {
        /** @var Page $page */
        $page = $this->getRecord();

        return __('Halaman: :nama', ['nama' => __(Page::KEYS[$page->key] ?? $page->key)]);
    }

    protected function afterTranslationsFilled(array $data): array
    {
        $content = $data['content'] ?? [];

        foreach (array_keys(Translatable::locales()) as $locale) {
            $content[$locale] ??= [];
        }

        $data['content'] = $content;

        return $data;
    }

    protected function getHeaderActions(): array
    {
        $actions = [];

        foreach (Translatable::locales() as $locale => $name) {
            $actions[] = Action::make("open_{$locale}")
                ->label(__('Lihat').' ('.strtoupper($locale).')')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (): ?string => StaticPageResource::publicUrl($this->getRecord(), $locale), shouldOpenInNewTab: true);
        }

        return $actions;
    }
}
