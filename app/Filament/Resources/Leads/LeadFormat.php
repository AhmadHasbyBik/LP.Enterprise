<?php

namespace App\Filament\Resources\Leads;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

/**
 * Format & helper kecil untuk CRM (rupiah, umur prospek, daftar penanggung jawab).
 */
final class LeadFormat
{
    public static function rupiah(int|float|null $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return 'Rp'.number_format((float) $value, 0, ',', '.');
    }

    /** Rp1,2 M · Rp350 jt · Rp12 rb */
    public static function compact(int|float|null $value): string
    {
        $value = (float) ($value ?? 0);

        return match (true) {
            $value >= 1_000_000_000_000 => 'Rp'.self::trim($value / 1_000_000_000_000).' T',
            $value >= 1_000_000_000 => 'Rp'.self::trim($value / 1_000_000_000).' M',
            $value >= 1_000_000 => 'Rp'.self::trim($value / 1_000_000).' jt',
            $value >= 1_000 => 'Rp'.self::trim($value / 1_000).' rb',
            default => 'Rp'.number_format($value, 0, ',', '.'),
        };
    }

    private static function trim(float $value): string
    {
        return rtrim(rtrim(number_format($value, 1, ',', '.'), '0'), ',');
    }

    /** "Hari ini", "3 hari", "2 mgg", "4 bln". */
    public static function age(?CarbonInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        $days = (int) $date->copy()->startOfDay()->diffInDays(now()->startOfDay());

        return match (true) {
            $days <= 0 => 'Hari ini',
            $days < 14 => $days.' hari',
            $days < 60 => intdiv($days, 7).' mgg',
            default => intdiv($days, 30).' bln',
        };
    }

    public static function initials(?string $name): string
    {
        return collect(explode(' ', (string) $name))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    }

    /** Pengguna aktif yang boleh menangani prospek (super admin atau role ber-izin ViewAny:Lead). */
    public static function assignableUsers(): Builder
    {
        return User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn (Builder $q) => $q
                ->where('name', User::ROLE_SUPER_ADMIN)
                ->orWhereHas('permissions', fn (Builder $p) => $p->where('name', 'ViewAny:Lead')))
            ->orderBy('name');
    }

    /** @return array<int, string> */
    public static function assignableOptions(): array
    {
        return self::assignableUsers()->pluck('name', 'id')->all();
    }

    /** @return array<string, string> */
    public static function needsOptions(): array
    {
        return collect(Lead::NEEDS)->map(fn (array $labels) => $labels['id'])->all();
    }

    public static function statusLabel(mixed $value): string
    {
        $status = $value instanceof LeadStatus ? $value : LeadStatus::tryFrom((string) $value);

        return $status?->getLabel() ?? (string) ($value ?: '—');
    }
}
