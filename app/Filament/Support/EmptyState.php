<?php

namespace App\Filament\Support;

use Closure;
use Illuminate\Support\HtmlString;

/**
 * Ilustrasi kosong bermerek (SVG inline) untuk tabel & widget.
 */
final class EmptyState
{
    /**
     * @param  'ledger'|'inbox'|'media'|'search'  $variant
     */
    public static function illustration(string $variant = 'ledger'): Closure
    {
        return fn (): HtmlString => self::html($variant);
    }

    public static function html(string $variant = 'ledger'): HtmlString
    {
        return new HtmlString(view('filament.components.empty-illustration', ['variant' => $variant])->render());
    }
}
