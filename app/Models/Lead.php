<?php

namespace App\Models;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Support\Edition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Lead extends Model
{
    use LogsActivity;

    public const COMPANY_SIZES = ['1-50' => '1–50', '51-200' => '51–200', '201-500' => '201–500', '501-1000' => '501–1.000', '1000+' => '> 1.000'];

    // Perkiraan nilai proyek konstruksi. Kunci harus sama dengan 'site.contact.budgets' di lang/*/site.php.
    public const BUDGETS = ['<5b' => '< Rp5 M', '5-25b' => 'Rp5–25 M', '25-100b' => 'Rp25–100 M', '100b+' => '> Rp100 M', 'unknown' => 'Belum tahu'];

    public const TIMELINES = ['urgent' => 'Segera (< 2 minggu)', '1-month' => '1 bulan', '1-3-months' => '1–3 bulan', 'exploring' => 'Masih menjajaki'];

    public const NEEDS = [
        'new_build' => ['id' => 'Bangun baru', 'en' => 'New build'],
        'design_build' => ['id' => 'Rancang bangun', 'en' => 'Design & build'],
        'expansion' => ['id' => 'Perluasan fasilitas', 'en' => 'Facility expansion'],
        'mep' => ['id' => 'Pekerjaan MEP', 'en' => 'MEP works'],
        'retrofit' => ['id' => 'Perkuatan / renovasi', 'en' => 'Retrofit / renovation'],
        'civil' => ['id' => 'Infrastruktur kawasan', 'en' => 'Site & estate infrastructure'],
        'estimate' => ['id' => 'Estimasi biaya / studi kelayakan', 'en' => 'Cost estimate / feasibility'],
        'other' => ['id' => 'Lainnya', 'en' => 'Other'],
    ];

    /**
     * Pilihan formulir (kunci → label) untuk 'needs', 'company_sizes', 'budgets', atau 'timelines'.
     * Edisi internasional memakai label di lang/intl/{en,id}/site.php → contact.
     *
     * @return array<string, string>
     */
    public static function options(string $group, ?string $locale = null): array
    {
        $locale ??= Edition::locale();

        if (Edition::isIntl()) {
            return trans("site.contact.{$group}", [], $locale);
        }

        return match ($group) {
            'needs' => array_map(fn (array $labels): string => $labels[$locale], self::NEEDS),
            'company_sizes' => self::COMPANY_SIZES,
            'budgets' => self::BUDGETS,
            'timelines' => self::TIMELINES,
        };
    }

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'position', 'company_size', 'service_id', 'needs', 'budget',
        'timeline', 'message', 'status', 'sort', 'source', 'utm', 'landing_page', 'referrer', 'locale',
        'assigned_to', 'value_estimate', 'last_contacted_at', 'closed_at', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'status' => LeadStatus::class,
            'source' => LeadSource::class,
            'needs' => 'array',
            'utm' => 'array',
            'last_contacted_at' => 'datetime',
            'closed_at' => 'datetime',
            'value_estimate' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Lead $lead): void {
            if ($lead->isDirty('status') && in_array($lead->status, [LeadStatus::Won, LeadStatus::Lost], true)) {
                $lead->closed_at ??= now();
            }

            if ($lead->isDirty('status') && $lead->status === LeadStatus::Contacted) {
                $lead->last_contacted_at = now();
            }
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function whatsappUrl(?string $text = null): ?string
    {
        if (! $this->phone) {
            return null;
        }

        $number = preg_replace('/\D+/', '', $this->phone);
        $number = ! Edition::isIntl() && str_starts_with($number, '0') ? '62'.substr($number, 1) : $number;

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }

    public function needsLabels(?string $locale = null): array
    {
        $labels = self::options('needs', $locale);

        return collect($this->needs ?? [])->map(fn ($n) => $labels[$n] ?? $n)->all();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('crm')
            ->logOnly(['status', 'assigned_to', 'value_estimate', 'name', 'email', 'phone', 'company'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
