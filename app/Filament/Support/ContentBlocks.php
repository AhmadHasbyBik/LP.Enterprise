<?php

namespace App\Filament\Support;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;

/**
 * Editor blok konten halaman statis yang dibentuk otomatis dari struktur konten (bahasa default).
 *
 * - string pendek  → TextInput, string panjang → Textarea, kunci "body" → RichEditor
 * - angka          → TextInput numerik
 * - daftar string  → Repeater sederhana
 * - daftar objek   → Repeater dengan field per kunci objek
 * - objek          → Section/Fieldset bertingkat
 *
 * Dengan begitu struktur yang dibaca halaman React selalu cocok dengan yang disunting.
 */
final class ContentBlocks
{
    /** Label ramah untuk kunci yang sering muncul. */
    private const LABELS = [
        'eyebrow' => 'Label kecil (eyebrow)',
        'title' => 'Judul',
        'headline' => 'Judul utama (per baris)',
        'lead' => 'Paragraf pembuka',
        'text' => 'Teks',
        'body' => 'Isi',
        'primary_cta' => 'Tombol utama',
        'secondary_cta' => 'Tombol kedua',
        'button' => 'Teks tombol',
        'whatsapp' => 'Teks tombol WhatsApp',
        'hero' => 'Hero',
        'intro' => 'Pengantar',
        'value_props' => 'Nilai utama',
        'stats' => 'Angka kunci',
        'value' => 'Nilai',
        'prefix' => 'Awalan',
        'suffix' => 'Akhiran',
        'decimals' => 'Desimal',
        'label' => 'Keterangan',
        'process' => 'Proses',
        'steps' => 'Langkah',
        'cases' => 'Studi kasus',
        'services' => 'Layanan',
        'clients' => 'Klien',
        'testimonials' => 'Testimoni',
        'insights' => 'Wawasan',
        'cta' => 'Ajakan (CTA)',
        'story' => 'Cerita',
        'vision' => 'Visi',
        'mission' => 'Misi',
        'values' => 'Nilai perusahaan',
        'milestones' => 'Tonggak sejarah',
        'year' => 'Tahun',
        'team' => 'Tim',
        'recognition' => 'Pengakuan',
        'intro_title' => 'Judul pengantar',
        'intro_text' => 'Teks pengantar',
        'industries_title' => 'Judul industri',
        'newsletter_title' => 'Judul buletin',
        'newsletter_text' => 'Teks buletin',
        'culture' => 'Budaya',
        'benefits' => 'Benefit',
        'icon' => 'Ikon',
        'values_title' => 'Judul nilai',
        'openings_title' => 'Judul lowongan',
        'empty_text' => 'Teks saat tidak ada lowongan',
        'form_title' => 'Judul formulir',
        'form_text' => 'Teks formulir',
        'response_promise' => 'Janji waktu respons',
        'branches_title' => 'Judul cabang',
        'thank_you_title' => 'Judul halaman terima kasih',
        'thank_you_text' => 'Teks halaman terima kasih',
        'thank_you_next' => 'Langkah berikutnya (terima kasih)',
    ];

    /** Ikon yang tersedia di situs publik (lihat resources/js/components/ui/icon.tsx). */
    public const ICONS = [
        'Anchor', 'ArrowUpRight', 'Award', 'BadgeCheck', 'Banknote', 'BookOpen', 'Boxes', 'Briefcase', 'Building2',
        'Calculator', 'ClipboardCheck', 'Clock', 'Compass', 'Construction', 'Container', 'Cpu', 'DraftingCompass', 'Factory',
        'FileCheck2', 'FileText', 'Forklift', 'Gauge', 'Globe', 'GraduationCap', 'Hammer', 'HardHat', 'HeartHandshake',
        'HeartPulse', 'Landmark', 'Laptop', 'Layers', 'LineChart', 'MapPinned', 'Network', 'Package', 'PackageCheck',
        'PiggyBank', 'Plane', 'Radar', 'ReceiptText', 'Route', 'Ruler', 'Scale', 'ShieldCheck', 'Ship', 'Snowflake', 'Sparkles',
        'Sprout', 'Thermometer', 'Timer', 'Truck', 'Users', 'Wallet', 'Warehouse', 'Wrench', 'Zap',
    ];

    /**
     * @param  array<string, mixed>  $template  struktur konten bahasa default
     * @return array<int, mixed>
     */
    public static function schema(array $template, string $basePath, bool $required = false): array
    {
        $fields = [];

        foreach ($template as $key => $value) {
            $fields[] = self::field((string) $key, $value, "{$basePath}.{$key}", 0);
        }

        return $fields;
    }

    public static function label(string $key): string
    {
        return self::LABELS[$key] ?? Str::of($key)->replace('_', ' ')->ucfirst()->toString();
    }

    private static function field(string $key, mixed $value, string $path, int $depth): mixed
    {
        if (is_array($value) && array_is_list($value)) {
            return self::repeater($key, $value, $path);
        }

        if (is_array($value)) {
            $children = [];

            foreach ($value as $k => $v) {
                $children[] = self::field((string) $k, $v, "{$path}.{$k}", $depth + 1);
            }

            return $depth === 0
                ? Section::make(self::label($key))->schema($children)->collapsible()->compact()
                : Fieldset::make(self::label($key))->schema($children)->columns(1);
        }

        return self::leaf($key, $value, $path);
    }

    /** @param  array<int, mixed>  $items */
    private static function repeater(string $key, array $items, string $path): Repeater
    {
        $first = $items[0] ?? '';
        $repeater = Repeater::make($path)
            ->label(self::label($key))
            ->reorderableWithDragAndDrop()
            ->collapsible()
            ->addActionLabel(__('Tambah'))
            ->defaultItems(0);

        if (! is_array($first)) {
            return $repeater->simple(
                mb_strlen((string) $first) > 90
                    ? Textarea::make('value')->rows(2)->required()
                    : TextInput::make('value')->required(),
            );
        }

        $fields = [];

        foreach ($first as $k => $v) {
            $fields[] = self::leaf((string) $k, $v, (string) $k);
        }

        $titleKey = collect(['title', 'label', 'year'])->first(fn ($k) => array_key_exists($k, $first));

        return $repeater
            ->schema([Grid::make(['default' => 1, 'md' => count($fields) > 3 ? 2 : 1])->schema($fields)])
            ->itemLabel(fn (array $state): ?string => $titleKey ? (string) ($state[$titleKey] ?? '') : null);
    }

    private static function leaf(string $key, mixed $value, string $path): mixed
    {
        if ($key === 'icon') {
            return Select::make($path)
                ->label(self::label($key))
                ->options(array_combine(self::ICONS, self::ICONS))
                ->searchable();
        }

        if (is_int($value) || is_float($value)) {
            return TextInput::make($path)->label(self::label($key))->numeric();
        }

        $string = (string) $value;

        if ($key === 'body' || str_contains($string, '</p>')) {
            return Fields::richText($path, self::label($key));
        }

        if (mb_strlen($string) > 90) {
            return Textarea::make($path)->label(self::label($key))->rows(mb_strlen($string) > 260 ? 5 : 3)->autosize();
        }

        return TextInput::make($path)->label(self::label($key))->maxLength(255);
    }
}
