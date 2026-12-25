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
        $companies = ['PT Cahaya Baja Mandiri', 'PT Lintas Pangan Sejahtera', 'PT Mitra Kemasan Nusantara', 'PT Sinar Tekstil Abadi', 'PT Belanja Cepat Digital', 'PT Bumi Kimia Utama', 'PT Nusa Retail Prima', 'PT Segar Beku Nusantara', 'PT Delta Medika Sarana', 'PT Otomotif Suku Cadang Jaya', 'PT Selaras Agro Makmur', 'PT Rumah Elektronik Indonesia'];
        $positions = ['Direktur Operasional', 'Supply Chain Manager', 'Manajer Logistik', 'Kepala Gudang', 'Manajer Pengadaan', 'Head of Fulfillment'];
        $messages = [
            'Sekitar 40 truk FTL per bulan rute Cikarang–Surabaya. Mohon penawaran tarif per rute dan SLA.',
            'Kami butuh gudang 3.000 palet di Jakarta dengan fulfillment B2C untuk kampanye akhir tahun.',
            'Distribusi rutin ke Makassar dan Balikpapan, 6 kontainer 20 kaki per bulan. Tertarik layanan antarpulau.',
            'Impor bahan baku dari Tiongkok sering tertahan di jalur merah. Perlu PPJK yang bisa mempercepat clearance.',
            'Produk beku 2–8 °C dan -18 °C ke Indonesia Timur. Butuh rantai dingin dengan data suhu terekam.',
            'Vendor kami sekarang ada lima. Ingin kajian jaringan distribusi dan konsolidasi ke satu kontrak.',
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
                'utm' => mt_rand(0, 2) === 0 ? ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => $intl['campaign'] ?? 'tarif-logistik-2026'] : null,
                'landing_page' => $intl ? '/services' : '/layanan',
                'locale' => mt_rand(0, 5) === 0 ? ($intl ? 'id' : 'en') : Edition::locale(),
                'assigned_to' => $status !== LeadStatus::New && $sales ? $sales[array_rand($sales)] : null,
                'value_estimate' => in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true) ? ($intl ? mt_rand(...$intl['value']) * 1_000 : mt_rand(6, 180) * 100_000_000) : null, // nilai kontrak tahunan Rp0,6–18 miliar
            ]);

            $lead->forceFill(['created_at' => $created, 'updated_at' => $created])->saveQuietly();

            if ($status !== LeadStatus::New) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Call,
                    'body' => $intl['call'] ?? 'Panggilan awal: rute, volume, dan jenis barang dikonfirmasi. Minta data pengiriman 3 bulan terakhir untuk pemetaan.',
                ]);
            }

            if (in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true)) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Meeting,
                    'body' => $intl['meeting'] ?? 'Rapat dengan tim rantai pasok klien. Penawaran direvisi: tambah layanan gudang, rute percontohan Cikarang–Surabaya 4 minggu.',
                ]);
            }
        }

        $job = JobOpening::query()->first();

        foreach (range(1, 7) as $n) {
            JobApplication::query()->create([
                'job_opening_id' => $job?->id,
                ...self::person($faker, $intl !== null),
                'linkedin_url' => 'https://www.linkedin.com/',
                'cover_letter' => $intl['cover_letter'] ?? 'Saya tertarik bergabung karena Arus membuka data OTIF ke klien dan menempatkan keselamatan armada di atas target waktu.',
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
                'Parcel & Pine',
                'Lakeshore Chemicals',
                'Summit Retail Group',
                'Polar Peak Frozen Foods',
                'Delta Medical Supply',
                'Ironwood Auto Parts',
                'Prairie Gold Agriculture',
                'Brightwell Electronics',
            ],
            'positions' => [
                'VP of Operations',
                'Supply Chain Manager',
                'Logistics Manager',
                'Warehouse Manager',
                'Procurement Manager',
                'Head of Fulfillment',
            ],
            'messages' => [
                'About 40 FTL trucks a month from Los Angeles to Dallas. Please send a rate per lane and your SLA.',
                'We need space for 3,000 pallets in Atlanta with B2C fulfillment for the holiday season.',
                'Regular distribution to Chicago and New York, six 40-foot containers a month. Interested in a rail and truck option.',
                'Our raw material imports keep getting held for inspection in Savannah. We need a broker who can speed up clearance.',
                'Frozen and chilled products (36–46 °F and 0 °F) to the Southeast. We need a cold chain with recorded temperature data.',
                'We work with five carriers today. We would like a network review and one consolidated contract.',
            ],
            'campaign' => 'freight-quote-2026',
            'value' => [40, 1200],
            'call' => 'First call: lanes, volume and cargo type confirmed. Asked for the last 3 months of shipment data to map the network.',
            'meeting' => 'Meeting with the client\'s supply chain team. Quote revised: warehousing added, 4-week pilot on the Los Angeles–Dallas lane.',
            'cover_letter' => 'I would like to join because Arus shares its OTIF data with clients and puts fleet safety ahead of delivery targets.',
        ];
    }
}
