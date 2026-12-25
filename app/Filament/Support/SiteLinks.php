<?php

namespace App\Filament\Support;

use App\Support\Edition;
use App\Support\Localized;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Throwable;

/**
 * Tautan "Pratinjau di situs" (URL bertanda tangan 30 menit) dan "Lihat di situs".
 */
final class SiteLinks
{
    /**
     * @param  'layanan'|'studi-kasus'|'artikel'|'lowongan'  $type
     */
    public static function previewUrl(string $type, Model $record, string $locale): string
    {
        return URL::temporarySignedRoute('preview', now()->addMinutes(30), [
            'type' => Edition::slug($type),
            'id' => $record->getKey(),
            'locale' => $locale,
        ]);
    }

    /**
     * @param  'layanan'|'studi-kasus'|'artikel'|'lowongan'  $type
     */
    public static function preview(string $type): ActionGroup
    {
        $actions = [];

        foreach (Translatable::locales() as $locale => $name) {
            $actions[] = Action::make("preview_{$locale}")
                ->label($name)
                ->icon(Heroicon::OutlinedEye)
                ->url(fn (Model $record): string => self::previewUrl($type, $record, $locale), shouldOpenInNewTab: true);
        }

        return ActionGroup::make($actions)
            ->label(__('Pratinjau di situs'))
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->button()
            ->visible(fn (?Model $record): bool => $record?->exists ?? false);
    }

    /**
     * @param  string  $route  nama rute publik tanpa prefix bahasa, mis. services.show
     */
    public static function view(string $route): Action
    {
        return Action::make('view_on_site')
            ->label(__('Lihat di situs'))
            ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
            ->color('gray')
            ->url(fn (Model $record): ?string => self::liveUrl($route, $record), shouldOpenInNewTab: true)
            ->visible(fn (?Model $record): bool => $record && method_exists($record, 'isLive') && $record->isLive() && self::liveUrl($route, $record) !== null);
    }

    public static function liveUrl(string $route, Model $record, ?string $locale = null): ?string
    {
        $locale ??= Translatable::default();

        try {
            $slug = method_exists($record, 'slugFor') ? $record->slugFor($locale) : null;

            return $slug ? Localized::route($route, ['slug' => $slug], $locale) : null;
        } catch (Throwable) {
            return null;
        }
    }
}
