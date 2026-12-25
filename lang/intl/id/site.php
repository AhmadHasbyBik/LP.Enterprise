<?php

/*
 * Teks situs berbahasa Indonesia (bahasa kedua di "/id") khusus edisi internasional.
 * Hanya berisi kunci yang berbeda dari lang/id/site.php; sisanya otomatis memakai berkas itu.
 */

return [
    'common' => ['preview' => 'Mode pratinjau: halaman ini mungkin belum terbit.'],
    'home' => [
        'track' => ['Dijemput di gudang', 'Tiba di hub Dallas', 'Dalam perjalanan', 'Diterima · e-POD'],
    ],
    'careers' => [
        'fields' => ['phone' => 'Nomor telepon'],
        'attributes' => ['phone' => 'nomor telepon'],
    ],
    'contact' => [
        'fields' => [
            'message_placeholder' => 'Misal: 40 truk FTL per bulan Los Angeles–Dallas, plus 1.500 palet di gudang Atlanta, mulai kuartal II 2027.',
            'phone' => 'Nomor telepon',
        ],
        'attributes' => ['phone' => 'nomor telepon'],
        'needs' => [
            'road_freight' => 'Angkutan darat (FTL/LTL)',
            'sea_freight' => 'Kargo laut',
            'air_freight' => 'Kargo udara',
            'warehousing' => 'Pergudangan & fulfillment',
            'customs' => 'Kepabeanan',
            'cold_chain' => 'Rantai dingin',
            'supply_chain_review' => 'Kajian rantai pasok',
            'other' => 'Lainnya',
        ],
        'company_sizes' => ['1-50' => '1–50', '51-200' => '51–200', '201-500' => '201–500', '501-1000' => '501–1.000', '1000+' => '> 1.000'],
        'thanks_title' => 'Terima kasih. Permintaan Anda sudah kami terima',
        'budgets' => ['<100m' => '< US$25 ribu/bulan', '100-500m' => 'US$25–100 ribu/bulan', '500m-2b' => 'US$100–500 ribu/bulan', '2b+' => '> US$500 ribu/bulan', 'unknown' => 'Belum tahu'],
    ],
    'footer' => [
        'made' => 'Dirancang di Atlanta',
    ],
];
