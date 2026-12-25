<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Enums\NoteType;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\Lead;
use App\Models\Service;
use App\Models\User;
use App\Support\Edition;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * GANTI: data CRM contoh untuk demo dasbor & Kanban. Jangan dijalankan di produksi.
 * Edisi internasional memakai data di intl() (nama, perusahaan, dan nilai USD fiktif).
 */
class DemoCrmSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction() || Lead::query()->exists()) {
            return;
        }

        mt_srand(2026);
        $intl = Edition::isIntl() ? self::intl() : null;
        $faker = fake($intl ? 'en_US' : 'id_ID');
        $services = Service::query()->pluck('id')->all();
        $sales = User::role(User::ROLE_SALES)->pluck('id')->all();
        $admin = User::query()->first();
        $statuses = [LeadStatus::New, LeadStatus::New, LeadStatus::Contacted, LeadStatus::Contacted, LeadStatus::Negotiation, LeadStatus::Won, LeadStatus::Lost];
        $sources = [LeadSource::Website, LeadSource::Website, LeadSource::Website, LeadSource::Website, LeadSource::Whatsapp, LeadSource::Referral, LeadSource::Event];
        $companies = ['PT Cahaya Baja Mandiri', 'PT Lintas Pangan Sejahtera', 'PT Mitra Kemasan Nusantara', 'PT Sinar Tekstil Abadi', 'CV Karya Logistik', 'PT Bumi Kimia Utama', 'PT Nusa Retail Prima', 'PT Tirta Energi Lestari', 'PT Delta Medika Sarana', 'PT Kawasan Industri Puncak Jaya', 'PT Selaras Agro Makmur', 'PT Arta Data Center Indonesia'];
        $positions = ['Direktur Utama', 'Direktur Operasional', 'Plant Manager', 'Manajer Proyek', 'Kepala Engineering', 'Manajer Pengadaan'];
        $messages = [
            'Rencana gudang distribusi 8.000 m² di Cikarang, lahan sudah matang. Mohon estimasi biaya dan jadwal.',
            'Kami butuh perluasan pabrik sekitar 4.500 m² tanpa menghentikan lini produksi yang berjalan.',
            'Gedung kantor 6 lantai di Surabaya, desain awal sudah ada. Tertarik skema rancang-bangun.',
            'Lantai gudang lama retak di banyak titik. Perlu kajian dan perkuatan sebelum rak baru dipasang.',
            'Cold storage 2.000 ton untuk produk beku, target beroperasi kuartal III tahun depan.',
            'Kawasan 20 ha perlu jalan, drainase, dan pematangan lahan. Kami sedang menyiapkan tender.',
        ];

        if ($intl) {
            ['companies' => $companies, 'positions' => $positions, 'messages' => $messages] = $intl;
            // Nomor WhatsApp situs kosong di edisi internasional, jadi tidak ada prospek dari WhatsApp.
            $sources = array_values(array_filter($sources, fn (LeadSource $s): bool => $s !== LeadSource::Whatsapp));
        }

        for ($i = 0; $i < 56; $i++) {
            $created = now()->subDays(mt_rand(0, 76))->setTime(mt_rand(8, 20), mt_rand(0, 59));
            $status = $created->gt(now()->subDays(6)) ? LeadStatus::New : $statuses[array_rand($statuses)];
            $needs = array_rand(Lead::NEEDS, mt_rand(1, 3));

            $lead = Lead::query()->create([
                ...self::person($faker, $intl !== null),
                'company' => $companies[array_rand($companies)],
                'position' => $positions[array_rand($positions)],
                'company_size' => array_rand(Lead::COMPANY_SIZES),
                'service_id' => $services ? $services[array_rand($services)] : null,
                'needs' => (array) $needs,
                'budget' => array_rand(Lead::BUDGETS),
                'timeline' => array_rand(Lead::TIMELINES),
                'message' => $messages[array_rand($messages)],
                'status' => $status,
                'sort' => $i,
                'source' => $sources[array_rand($sources)],
                'utm' => mt_rand(0, 2) === 0 ? ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => $intl['campaign'] ?? 'rancang-bangun-2026'] : null,
                'landing_page' => $intl ? '/services' : '/layanan',
                'locale' => mt_rand(0, 5) === 0 ? ($intl ? 'id' : 'en') : Edition::locale(),
                'assigned_to' => $status !== LeadStatus::New && $sales ? $sales[array_rand($sales)] : null,
                'value_estimate' => in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true) ? ($intl ? mt_rand(...$intl['value']) * 1_000 : mt_rand(5, 120) * 1_000_000_000) : null,
            ]);

            $lead->forceFill(['created_at' => $created, 'updated_at' => $created])->saveQuietly();

            if ($status !== LeadStatus::New) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Call,
                    'body' => $intl['call'] ?? 'Panggilan awal: kebutuhan dan lokasi dikonfirmasi, jadwalkan survei lokasi minggu depan.',
                ]);
            }

            if (in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true)) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Meeting,
                    'body' => $intl['meeting'] ?? 'Rapat dengan direksi setelah survei. Penawaran direvisi: lingkup MEP ditambahkan, jadwal 10 bulan.',
                ]);
            }
        }

        $job = JobOpening::query()->first();

        foreach (range(1, 7) as $n) {
            JobApplication::query()->create([
                'job_opening_id' => $job?->id,
                ...self::person($faker, $intl !== null),
                'linkedin_url' => 'https://www.linkedin.com/',
                'cover_letter' => $intl['cover_letter'] ?? 'Saya tertarik bergabung karena Rangka menangani proyek industri secara rancang-bangun dan menempatkan K3 di atas jadwal.',
                'status' => [ApplicationStatus::New, ApplicationStatus::Reviewing, ApplicationStatus::Interview][$n % 3],
                'locale' => Edition::locale(),
            ])->forceFill(['created_at' => now()->subDays($n * 2)])->saveQuietly();
        }
    }

    /** @return array{name: string, email: string, phone: string} */
    private static function person(Generator $faker, bool $intl): array
    {
        if (! $intl) {
            return [
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => '08'.mt_rand(1100000000, 1399999999),
            ];
        }

        $name = $faker->unique()->firstName().' '.$faker->lastName();
        $areaCodes = ['212', '213', '312', '404', '713', '206'];

        return [
            'name' => $name,
            'email' => Str::slug($name, '.').'@mail.example',
            // Rentang 555-0100 s.d. 555-0199 memang disediakan untuk nomor fiktif.
            'phone' => sprintf('+1 (%s) 555-01%02d', $areaCodes[array_rand($areaCodes)], mt_rand(0, 99)),
        ];
    }

    /**
     * REPLACE: data contoh edisi internasional. value = kisaran nilai kontrak dalam ribuan dolar AS.
     *
     * @return array<string, mixed>
     */
    private static function intl(): array
    {
        return [
            'companies' => [
                'Northfield Steel Supply',
                'Harvest Lane Foods',
                'Crestline Packaging Co.',
                'Blue Ridge Textiles',
                'Gulf Coast Distribution',
                'Lakeshore Chemicals',
                'Summit Retail Group',
                'Clearwater Energy Partners',
                'Delta Medical Supply',
                'Pine Hollow Industrial Park',
                'Prairie Gold Agriculture',
                'Redstone Data Centers',
            ],
            'positions' => [
                'CEO',
                'VP of Operations',
                'Plant Manager',
                'Project Manager',
                'Head of Engineering',
                'Procurement Manager',
            ],
            'messages' => [
                'Planning an 85,000 sq ft distribution warehouse near Katy, land already prepared. Please send a cost estimate and schedule.',
                'We need to expand our plant by about 48,000 sq ft without stopping the running production lines.',
                'A 6-story office building in Austin, concept design is ready. Interested in a design-build contract.',
                'Our old warehouse floor is cracked in many places. We need an assessment and repairs before the new racking goes in.',
                'A 2,000-ton cold storage facility for frozen products, aiming to open in Q3 next year.',
                'A 50-acre site needs roads, drainage and grading. We are preparing the tender now.',
            ],
            'campaign' => 'design-build-2026',
            'value' => [400, 14000],
            'call' => 'First call: requirements and location confirmed. Site survey to be scheduled for next week.',
            'meeting' => 'Meeting with the board after the survey. Quote revised: MEP scope added, 10-month schedule.',
            'cover_letter' => 'I would like to join because Rangka delivers industrial projects as design-build and puts safety ahead of the schedule.',
        ];
    }
}
