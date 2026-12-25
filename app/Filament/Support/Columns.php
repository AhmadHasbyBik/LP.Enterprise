<?php

namespace App\Filament\Support;

use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Kolom tabel yang sering dipakai (atribut translatable, dsb.).
 */
final class Columns
{
    /**
     * Kolom teks untuk atribut translatable: tampil bahasa utama, deskripsi bahasa kedua, cari di semua bahasa.
     */
    public static function translated(string $attribute, string $label, bool $withSecondary = true, int $limit = 60): TextColumn
    {
        return TextColumn::make($attribute)
            ->label($label)
            ->getStateUsing(fn (Model $record): ?string => $record->getTranslation($attribute, Translatable::default(), false) ?: null)
            ->description(fn (Model $record): ?string => $withSecondary ? (Str::limit((string) $record->getTranslation($attribute, Translatable::secondary(), false), $limit) ?: null) : null)
            ->limit($limit)
            ->wrap()
            ->weight('medium')
            ->searchable(query: fn (Builder $query, string $search): Builder => self::searchJson($query, $attribute, $search))
            ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy($attribute.'->'.Translatable::default(), $direction));
    }

    /** Pencarian tidak peka huruf besar/kecil pada kolom JSON (semua bahasa). */
    public static function searchJson(Builder $query, string $attribute, string $search): Builder
    {
        $column = $query->getModel()->qualifyColumn($attribute);
        $grammar = $query->getQuery()->getGrammar();

        return $query->whereRaw('LOWER('.$grammar->wrap($column).') LIKE ?', ['%'.mb_strtolower($search).'%']);
    }
}
