<?php

namespace App\Models\Concerns;

use Stevebauman\Purify\Facades\Purify;

/**
 * Membersihkan HTML dari rich editor sebelum disimpan (XSS-safe).
 * Model mendefinisikan `protected array $richText = ['body', ...];`.
 */
trait SanitizesRichText
{
    public static function bootSanitizesRichText(): void
    {
        static::saving(function (self $model): void {
            foreach ($model->richText ?? [] as $attribute) {
                if (! $model->isDirty($attribute)) {
                    continue;
                }

                if ($model->isTranslatableAttribute($attribute)) {
                    foreach ($model->getTranslations($attribute) as $locale => $html) {
                        $model->setTranslation($attribute, $locale, is_string($html) ? Purify::clean($html) : $html);
                    }

                    continue;
                }

                $value = $model->getAttribute($attribute);
                $model->setAttribute($attribute, is_string($value) ? Purify::clean($value) : $value);
            }
        });
    }
}
