<?php

namespace Tests\Feature\Intl;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Concerns\TranslatesPageLabels;
use App\Filament\Resources\Activities\ActivityDiff;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Leads\Schemas\LeadHistory;
use App\Filament\Resources\Media\ModelLabels;
use App\Filament\Resources\Users\UserResource;
use App\Models\Page;
use Illuminate\Support\Facades\File;
use ReflectionClass;

/**
 * Mengumpulkan semua teks sumber (Bahasa Indonesia) yang harus punya padanan di lang/intl/en.json:
 * pemanggilan __('...') di kode PHP/Blade, label statis Resource/Page, dan konstanta label.
 */
final class TranslationKeys
{
    /** @return array<int, string> */
    public static function all(): array
    {
        $keys = [];

        foreach (['app', 'resources/views', 'routes', 'database/seeders'] as $directory) {
            foreach (File::allFiles(base_path($directory)) as $file) {
                if ($file->getExtension() !== 'php' || str_contains($file->getPathname(), 'seeders/content')) {
                    continue;
                }

                preg_match_all("/(?<![\\w>])__\\(\\\\?'((?:[^'\\\\]|\\\\[^'])*(?:\\\\'(?=[^)\\],])(?:[^'\\\\]|\\\\[^'])*)*)\\\\?'/u", $file->getContents(), $matches);
                $keys = [...$keys, ...array_map(stripslashes(...), $matches[1])];
            }
        }

        foreach (File::allFiles(app_path('Filament')) as $file) {
            $class = 'App\\Filament\\'.str_replace(['/', '.php'], ['\\', ''], $file->getRelativePathname());

            if (! class_exists($class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);
            $traits = $reflection->getTraitNames();

            if (array_intersect($traits, [TranslatesLabels::class, TranslatesPageLabels::class]) || str_contains($class, 'RelationManager')) {
                foreach (['navigationGroup', 'navigationLabel', 'title', 'modelLabel', 'pluralModelLabel'] as $property) {
                    // Label navigasi Resource dibentuk dari label jamak, jadi propertinya tidak perlu diterjemahkan.
                    if ($property === 'navigationLabel' && in_array(TranslatesLabels::class, $traits, true)) {
                        continue;
                    }

                    if ($reflection->hasProperty($property) && $reflection->getProperty($property)->getDeclaringClass()->getName() === $class) {
                        $keys[] = $reflection->getStaticPropertyValue($property);
                    }
                }
            }
        }

        $keys = [
            ...$keys,
            ...array_values(ActivityDiff::ATTRIBUTE_LABELS),
            ...array_column(ActivityResource::EVENTS, 0),
            ...array_column(ActivityResource::LOGS, 0),
            ...array_values(ModelLabels::MODELS),
            ...array_values(ModelLabels::COLLECTIONS),
            ...array_values(LeadHistory::LABELS),
            ...array_values(UserResource::ROLE_LABELS),
            ...array_values(Page::KEYS),
            ...array_values(config('site.locale_names')),
            'sistem', // nama log aktivitas alat sistem
        ];

        return collect($keys)
            ->filter(fn (mixed $key): bool => is_string($key) && preg_match('/\p{L}/u', $key) === 1)
            // Kunci berkas (site.nav.home) punya berkas PHP sendiri di lang/.
            ->reject(fn (string $key): bool => preg_match('/^[a-z_]+\.[a-z0-9_.{$]+$/', $key) === 1)
            ->unique()->sort()->values()->all();
    }
}
