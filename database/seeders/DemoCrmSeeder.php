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
use Illuminate\Database\Seeder;

/**
 * GANTI: data CRM contoh untuk demo dasbor & Kanban. Jangan dijalankan di produksi.
 */
class DemoCrmSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction() || Lead::query()->exists()) {
            return;
        }

        mt_srand(2026);
        $faker = fake('id_ID');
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

        for ($i = 0; $i < 56; $i++) {
            $created = now()->subDays(mt_rand(0, 76))->setTime(mt_rand(8, 20), mt_rand(0, 59));
            $status = $created->gt(now()->subDays(6)) ? LeadStatus::New : $statuses[array_rand($statuses)];
            $needs = array_rand(Lead::NEEDS, mt_rand(1, 3));

            $lead = Lead::query()->create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => '08'.mt_rand(1100000000, 1399999999),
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
                'utm' => mt_rand(0, 2) === 0 ? ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'tarif-logistik-2026'] : null,
                'landing_page' => '/layanan',
                'locale' => mt_rand(0, 5) === 0 ? 'en' : 'id',
                'assigned_to' => $status !== LeadStatus::New && $sales ? $sales[array_rand($sales)] : null,
                'value_estimate' => in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true) ? mt_rand(6, 180) * 100_000_000 : null, // nilai kontrak tahunan Rp0,6–18 miliar
            ]);

            $lead->forceFill(['created_at' => $created, 'updated_at' => $created])->saveQuietly();

            if ($status !== LeadStatus::New) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Call,
                    'body' => 'Panggilan awal: rute, volume, dan jenis barang dikonfirmasi. Minta data pengiriman 3 bulan terakhir untuk pemetaan.',
                ]);
            }

            if (in_array($status, [LeadStatus::Negotiation, LeadStatus::Won], true)) {
                $lead->notes()->create([
                    'user_id' => $lead->assigned_to ?? $admin?->id,
                    'type' => NoteType::Meeting,
                    'body' => 'Rapat dengan tim rantai pasok klien. Penawaran direvisi: tambah layanan gudang, rute percontohan Cikarang–Surabaya 4 minggu.',
                ]);
            }
        }

        $job = JobOpening::query()->first();

        foreach (range(1, 7) as $n) {
            JobApplication::query()->create([
                'job_opening_id' => $job?->id,
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => '08'.mt_rand(1100000000, 1399999999),
                'linkedin_url' => 'https://www.linkedin.com/',
                'cover_letter' => 'Saya tertarik bergabung karena Arus membuka data OTIF ke klien dan menempatkan keselamatan armada di atas target waktu.',
                'status' => [ApplicationStatus::New, ApplicationStatus::Reviewing, ApplicationStatus::Interview][$n % 3],
                'locale' => 'id',
            ])->forceFill(['created_at' => now()->subDays($n * 2)])->saveQuietly();
        }
    }
}
