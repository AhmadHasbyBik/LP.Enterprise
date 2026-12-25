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

    public const BUDGETS = ['<50' => '< Rp50 jt', '50-150' => 'Rp50–150 jt', '150-500' => 'Rp150–500 jt', '500+' => '> Rp500 jt', 'unknown' => 'Belum tahu'];

    public const TIMELINES = ['urgent' => 'Segera (< 2 minggu)', '1-month' => '1 bulan', '1-3-months' => '1–3 bulan', 'exploring' => 'Masih menjajaki'];

    public const NEEDS = [
        'compliance' => ['id' => 'Kepatuhan rutin', 'en' => 'Routine compliance'],
        'audit' => ['id' => 'Pemeriksaan / SP2DK', 'en' => 'Tax audit / SP2DK'],
        'dispute' => ['id' => 'Keberatan & banding', 'en' => 'Objection & appeal'],
        'transfer-pricing' => ['id' => 'Transfer pricing', 'en' => 'Transfer pricing'],
        'refund' => ['id' => 'Restitusi', 'en' => 'Tax refund'],
        'restructuring' => ['id' => 'Restrukturisasi / M&A', 'en' => 'Restructuring / M&A'],
        'coretax' => ['id' => 'Coretax & sistem', 'en' => 'Coretax & systems'],
        'training' => ['id' => 'Pelatihan tim', 'en' => 'Team training'],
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
