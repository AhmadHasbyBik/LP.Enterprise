<?php

namespace App\Filament\Resources\Activities;

use App\Support\Edition;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

/**
 * Menyusun baris perbandingan sebelum/sesudah dari kolom attribute_changes (old / attributes).
 */
final class ActivityDiff
{
    public const ATTRIBUTE_LABELS = [
        'title' => 'Judul', 'slug' => 'Slug', 'name' => 'Nama', 'email' => 'Email', 'phone' => 'Telepon',
        'company' => 'Perusahaan', 'status' => 'Status', 'assigned_to' => 'Ditangani oleh', 'value_estimate' => 'Estimasi nilai',
        'excerpt' => 'Ringkasan', 'body' => 'Isi', 'summary' => 'Ringkasan', 'published_at' => 'Tanggal terbit',
        'is_featured' => 'Unggulan', 'is_visible' => 'Tampil', 'is_active' => 'Aktif', 'seo' => 'SEO', 'content' => 'Konten',
        'subtitle' => 'Subjudul', 'question' => 'Pertanyaan', 'answer' => 'Jawaban', 'position' => 'Jabatan', 'bio' => 'Bio',
        'quote' => 'Kutipan', 'rating' => 'Penilaian', 'notes' => 'Catatan', 'description' => 'Deskripsi', 'industry' => 'Industri',
        'results' => 'Hasil', 'highlights' => 'Angka unggulan', 'process' => 'Proses', 'deliverables' => 'Keluaran',
        'industries' => 'Industri', 'problem' => 'Masalah', 'approach' => 'Pendekatan', 'outcome' => 'Hasil',
        'challenge' => 'Tantangan', 'solution' => 'Solusi', 'department' => 'Departemen', 'location' => 'Lokasi',
        'closes_at' => 'Ditutup', 'type' => 'Tipe', 'url' => 'URL', 'year' => 'Tahun', 'key' => 'Kunci', 'icon' => 'Ikon',
        'value' => 'Nilai', 'author_name' => 'Nama penulis', 'author_role' => 'Jabatan penulis',
    ];

    public const LOCALE_LABELS = ['id' => 'ID', 'en' => 'EN'];

    public static function label(string $attribute): string
    {
        return isset(self::ATTRIBUTE_LABELS[$attribute])
            ? __(self::ATTRIBUTE_LABELS[$attribute])
            : Str::of($attribute)->replace('_', ' ')->ucfirst()->toString();
    }

    /**
     * @return array<int, array{attribute: string, locale: ?string, old: string, new: string, changed: bool, hasOld: bool}>
     */
    public static function rows(Activity $activity): array
    {
        $changes = collect($activity->attribute_changes ?? []);
        $new = (array) ($changes->get('attributes') ?? []);
        $old = (array) ($changes->get('old') ?? []);
        $hasOld = $changes->has('old');

        $rows = [];

        foreach (array_unique([...array_keys($new), ...array_keys($old)]) as $attribute) {
            $before = self::decode($old[$attribute] ?? null);
            $after = self::decode($new[$attribute] ?? null);

            if (self::isTranslation($before) || self::isTranslation($after)) {
                $locales = array_unique([...array_keys(is_array($before) ? $before : []), ...array_keys(is_array($after) ? $after : [])]);
                $order = config('site.locales');
                usort($locales, fn ($a, $b) => array_search($a, $order, true) <=> array_search($b, $order, true));

                foreach ($locales as $locale) {
                    $o = is_array($before) ? ($before[$locale] ?? null) : ($locale === Edition::locale() ? $before : null);
                    $n = is_array($after) ? ($after[$locale] ?? null) : ($locale === Edition::locale() ? $after : null);
                    $rows[] = self::row($attribute, (string) $locale, $o, $n, $hasOld);
                }

                continue;
            }

            $rows[] = self::row($attribute, null, $before, $after, $hasOld);
        }

        return $rows;
    }

    /**
     * @return array{attribute: string, locale: ?string, old: string, new: string, changed: bool, hasOld: bool}
     */
    protected static function row(string $attribute, ?string $locale, mixed $old, mixed $new, bool $hasOld): array
    {
        return [
            'attribute' => self::label($attribute),
            'locale' => $locale ? (self::LOCALE_LABELS[$locale] ?? strtoupper($locale)) : null,
            'old' => self::format($old),
            'new' => self::format($new),
            'changed' => ! $hasOld || $old != $new,
            'hasOld' => $hasOld,
        ];
    }

    protected static function decode(mixed $value): mixed
    {
        if (is_string($value) && ($value[0] ?? '') === '{') {
            $decoded = json_decode($value, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
        }

        return $value;
    }

    protected static function isTranslation(mixed $value): bool
    {
        if (! is_array($value) || $value === [] || array_is_list($value)) {
            return false;
        }

        return array_diff(array_keys($value), array_keys(config('site.locale_names', ['id' => 1, 'en' => 1]))) === [];
    }

    public static function format(mixed $value): string
    {
        return match (true) {
            $value === null, $value === '' => '—',
            is_bool($value) => $value ? __('Ya') : __('Tidak'),
            is_array($value) => json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            is_string($value) && $value !== strip_tags($value) => Str::limit(trim(html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '</li>'], "\n", $value)))), 800),
            default => Str::limit((string) $value, 800),
        };
    }
}
