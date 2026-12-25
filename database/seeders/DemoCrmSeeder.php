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
        $companies = ['PT Cahaya Baja Mandiri', 'PT Lintas Pangan Sejahtera', 'PT Mitra Kemasan Nusantara', 'PT Sinar Tekstil Abadi', 'CV Karya Logistik', 'PT Bumi Kimia Utama', 'PT Nusa Retail Prima', 'PT Tirta Energi Lestari', 'PT Delta Medika Sarana', 'PT Graha Konstruksi Andalan', 'PT Selaras Agro Makmur', 'PT Arta Digital Solusi'];
        $positions = ['Direktur Keuangan', 'CFO', 'Tax Manager', 'Finance Manager', 'Direktur Utama', 'Kepala Akuntansi'];
        $messages = [
            'Kami menerima SP2DK atas PPN tahun 2024 dan perlu pendampingan segera.',
            'Butuh review kepatuhan bulanan dan persiapan SPT Tahunan badan.',
            'Grup kami punya 3 entitas dengan transaksi afiliasi, perlu dokumentasi TP.',
            'Restitusi PPN kami tertahan lebih dari setahun. Bisa dibantu?',
            'Kami sedang persiapan masuknya investor, perlu tax due diligence.',
            'Tim kami kesulitan dengan Coretax, perlu pendampingan implementasi.',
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
                'utm' => mt_rand(0, 2) === 0 ? ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => $intl['campaign'] ?? 'coretax-2026'] : null,
                'landing_page' => $intl ? '/services' : '/layanan',
                'locale' => mt_rand(0, 5) === 0 ? ($intl ? 'id' : 'en') : Edition::locale(),
                'assigned_to' => $status !== LeadStatus::New && $sales ? $sales[array_rand($sales)] : null,
                'value_estimate' => in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true) ? ($intl ? mt_rand(...$intl['value']) * 1_000 : mt_rand(6, 60) * 10_000_000) : null,
            ]);

            $lead->forceFill(['created_at' => $created, 'updated_at' => $created])->saveQuietly();

            if ($status !== LeadStatus::New) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Call,
                    'body' => $intl['call'] ?? 'Panggilan awal: kebutuhan dikonfirmasi, kirim proposal biaya tetap.',
                ]);
            }

            if (in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true)) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Meeting,
                    'body' => $intl['meeting'] ?? 'Rapat dengan direksi. Proposal direvisi sesuai ruang lingkup 3 entitas.',
                ]);
            }
        }

        $job = JobOpening::query()->first();

        foreach (range(1, 7) as $n) {
            JobApplication::query()->create([
                'job_opening_id' => $job?->id,
                ...self::person($faker, $intl !== null),
                'linkedin_url' => 'https://www.linkedin.com/',
                'cover_letter' => $intl['cover_letter'] ?? 'Saya tertarik bergabung karena fokus Saka pada perusahaan menengah dan pendekatan berbasis data.',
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
                'Stonebridge Construction',
                'Prairie Gold Agriculture',
                'Brightwell Software',
            ],
            'positions' => [
                'Finance Director',
                'CFO',
                'Tax Manager',
                'Finance Manager',
                'CEO',
                'Controller',
            ],
            'messages' => [
                'We received an IRS notice about our 2024 return and need help with the response right away.',
                'We need a monthly compliance review and help preparing our corporate tax return.',
                'Our group has 3 entities with intercompany transactions and needs transfer pricing documentation.',
                'Our tax refund has been held up for more than a year. Can you help?',
                'We are preparing for a new investor and need tax due diligence.',
                'We sell in 14 states and are not sure where we have to register for sales tax.',
            ],
            'campaign' => 'tax-advisory-2026',
            'value' => [8, 180],
            'call' => 'First call: requirements confirmed. Fixed-fee proposal to follow.',
            'meeting' => 'Meeting with the board. Proposal revised to cover all 3 entities.',
            'cover_letter' => 'I would like to join because of Saka\'s focus on mid-sized companies and its data-driven approach.',
        ];
    }
}
