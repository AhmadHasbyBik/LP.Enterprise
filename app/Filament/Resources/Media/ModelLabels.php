<?php

namespace App\Filament\Resources\Media;

use App\Support\Edition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use Throwable;

/**
 * Label untuk tipe model & koleksi media (dipakai Pustaka Media dan Log aktivitas).
 */
final class ModelLabels
{
    public const MODELS = [
        'Service' => 'Layanan',
        'CaseStudy' => 'Studi kasus',
        'Post' => 'Artikel',
        'PostCategory' => 'Kategori artikel',
        'TeamMember' => 'Tim',
        'Testimonial' => 'Testimoni',
        'Client' => 'Klien',
        'Page' => 'Halaman',
        'MediaAsset' => 'Aset umum',
        'JobApplication' => 'Lamaran',
        'JobOpening' => 'Lowongan',
        'Faq' => 'FAQ',
        'Lead' => 'Lead',
        'LeadNote' => 'Catatan lead',
        'Setting' => 'Pengaturan',
        'User' => 'Pengguna',
        'Role' => 'Peran',
    ];

    public const COLLECTIONS = [
        'cover' => 'Sampul',
        'og' => 'Open Graph',
        'gallery' => 'Galeri',
        'logo' => 'Logo',
        'photo' => 'Foto',
        'file' => 'Aset',
        'cv' => 'CV',
    ];

    public static function model(?string $class): string
    {
        if (blank($class)) {
            return '—';
        }

        $basename = class_basename($class);

        return trans_choice(self::MODELS[$basename] ?? $basename, 1);
    }

    public static function collection(?string $name): string
    {
        return __(self::COLLECTIONS[$name] ?? (string) $name);
    }

    /** Judul ringkas untuk sebuah model (judul terjemahan, nama, atau ID). */
    public static function title(?Model $model): ?string
    {
        if (! $model) {
            return null;
        }

        try {
            foreach (['title', 'name', 'question', 'author_name', 'key'] as $attribute) {
                if (! array_key_exists($attribute, $model->getAttributes())) {
                    continue;
                }

                $value = method_exists($model, 'isTranslatableAttribute') && $model->isTranslatableAttribute($attribute)
                    ? $model->getTranslation($attribute, Edition::locale(), true)
                    : $model->getAttribute($attribute);

                if (filled($value) && is_scalar($value)) {
                    return (string) $value;
                }
            }
        } catch (Throwable) {
            // abaikan
        }

        return '#'.$model->getKey();
    }

    public static function bytes(?int $bytes): string
    {
        return $bytes === null ? '—' : Number::fileSize($bytes, precision: 1);
    }
}
