<?php

namespace App\Filament\Resources\Leads;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;
use App\Support\Edition;
use App\Support\Settings;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

/**
 * Format & helper kecil untuk CRM (mata uang, umur prospek, daftar penanggung jawab).
 */
final class LeadFormat
{
    public static function rupiah(int|float|null $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return config('site.currency_symbol').Edition::number((float) $value);
    }

    /** Rp1,2 M · Rp350 jt · Rp12 rb (edisi internasional: $1.2M · $350K). */
    public static function compact(int|float|null $value): string
    {
        $value = (float) ($value ?? 0);

        if (Edition::isIntl()) {
            return config('site.currency_symbol').match (true) {
                $value >= 1_000_000_000 => self::trim($value / 1_000_000_000).'B',
                $value >= 1_000_000 => self::trim($value / 1_000_000).'M',
                $value >= 1_000 => self::trim($value / 1_000).'K',
                default => Edition::number($value),
            };
        }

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
        return preg_replace('/[.,]0$/', '', Edition::number($value, 1));
    }

    /** "Hari ini", "3 hari", "2 mgg", "4 bln". */
    public static function age(?CarbonInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        $days = (int) $date->copy()->startOfDay()->diffInDays(now()->startOfDay());

        return match (true) {
            $days <= 0 => __('Hari ini'),
            $days < 14 => __(':jumlah hari', ['jumlah' => $days]),
            $days < 60 => __(':jumlah mgg', ['jumlah' => intdiv($days, 7)]),
            default => __(':jumlah bln', ['jumlah' => intdiv($days, 30)]),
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
        return Lead::options('needs');
    }

    /** Tombol WhatsApp selalu ada di edisi Indonesia; di edisi internasional hanya bila nomor WhatsApp situs diisi. */
    public static function whatsappEnabled(): bool
    {
        return ! Edition::isIntl() || filled(Settings::get('whatsapp'));
    }

    public static function statusLabel(mixed $value): string
    {
        $status = $value instanceof LeadStatus ? $value : LeadStatus::tryFrom((string) $value);

        return $status?->getLabel() ?? (string) ($value ?: '—');
    }
}
