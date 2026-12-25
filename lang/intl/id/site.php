<?php

/*
 * Teks situs berbahasa Indonesia (bahasa kedua di "/id") khusus edisi internasional.
 * Hanya berisi kunci yang berbeda dari lang/id/site.php; sisanya otomatis memakai berkas itu.
 */

return [
    'common' => ['preview' => 'Mode pratinjau: halaman ini mungkin belum terbit.'],
    'careers' => [
        'fields' => ['phone' => 'Nomor telepon'],
        'attributes' => ['phone' => 'nomor telepon'],
    ],
    'contact' => [
        'fields' => [
            'message_placeholder' => 'Misal: gudang 65.000 kaki persegi di Katy, lahan sudah matang, target beroperasi kuartal III 2027.',
            'phone' => 'Nomor telepon',
        ],
        'attributes' => ['phone' => 'nomor telepon'],
        'needs' => [
            'new_build' => 'Bangun baru',
            'design_build' => 'Rancang bangun',
            'expansion' => 'Perluasan fasilitas',
            'mep' => 'Pekerjaan MEP',
            'retrofit' => 'Perkuatan / renovasi',
            'civil' => 'Infrastruktur kawasan',
            'estimate' => 'Estimasi biaya / studi kelayakan',
            'other' => 'Lainnya',
        ],
        'company_sizes' => ['1-50' => '1–50', '51-200' => '51–200', '201-500' => '201–500', '501-1000' => '501–1.000', '1000+' => '> 1.000'],
        'budgets' => ['<5b' => '< US$2 juta', '5-25b' => 'US$2–10 juta', '25-100b' => 'US$10–50 juta', '100b+' => '> US$50 juta', 'unknown' => 'Belum tahu'],
        'thanks_title' => 'Terima kasih. Permintaan Anda sudah kami terima',
    ],
    'footer' => ['made' => 'Dirancang di Houston'],
];
