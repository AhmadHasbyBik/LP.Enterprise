<?php

namespace App\Filament\Concerns;

use App\Support\Edition;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

/**
 * Menerjemahkan label navigasi, label model, dan slug Resource yang ditulis sebagai properti statis
 * (properti tidak bisa memuat pemanggilan __()). Di edisi Indonesia hasilnya sama persis dengan propertinya.
 */
trait TranslatesLabels
{
    public static function getNavigationGroup(): string|UnitEnum|null
    {
        $group = parent::getNavigationGroup();

        return is_string($group) ? __($group) : $group;
    }

    public static function getNavigationLabel(): string|Htmlable
    {
        return Edition::isIntl() ? ucfirst(static::getPluralModelLabel()) : parent::getNavigationLabel();
    }

    /** Terjemahan label model berbentuk "tunggal|jamak" di lang/intl/en.json. */
    public static function getModelLabel(): string
    {
        return trans_choice(parent::getModelLabel(), 1);
    }

    public static function getPluralModelLabel(): string
    {
        return trans_choice(parent::getPluralModelLabel(), 2);
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return Edition::slug(parent::getSlug($panel));
    }
}
