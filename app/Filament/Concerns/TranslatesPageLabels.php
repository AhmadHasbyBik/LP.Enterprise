<?php

namespace App\Filament\Concerns;

use App\Support\Edition;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

/**
 * Padanan {@see TranslatesLabels} untuk halaman panel (label navigasi, judul, slug).
 */
trait TranslatesPageLabels
{
    public static function getNavigationGroup(): string|UnitEnum|null
    {
        $group = parent::getNavigationGroup();

        return is_string($group) ? __($group) : $group;
    }

    public static function getNavigationLabel(): string|Htmlable
    {
        $label = parent::getNavigationLabel();

        return is_string($label) ? __($label) : $label;
    }

    public function getTitle(): string|Htmlable
    {
        $title = parent::getTitle();

        return is_string($title) ? __($title) : $title;
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return Edition::slug(parent::getSlug($panel));
    }
}
