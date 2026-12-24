<?php

namespace App\Filament\Concerns;

use App\Filament\Support\Translatable;

/**
 * Untuk halaman Edit/View resource dengan model HasTranslations:
 * mengisi form dengan seluruh terjemahan (bukan hanya bahasa aktif).
 */
trait InteractsWithTranslations
{
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data = Translatable::fill($this->getRecord(), $data);

        return $this->afterTranslationsFilled($data);
    }

    /**
     * Hook tambahan untuk halaman yang perlu menormalkan data lain.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function afterTranslationsFilled(array $data): array
    {
        return $data;
    }
}
