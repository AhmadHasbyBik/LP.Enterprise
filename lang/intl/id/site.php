<?php

/*
 * Teks situs berbahasa Indonesia (bahasa kedua di "/id") khusus edisi internasional.
 * Hanya berisi kunci yang berbeda dari lang/id/site.php; sisanya otomatis memakai berkas itu.
 */

return [
    'common' => ['preview' => 'Mode pratinjau: halaman ini mungkin belum terbit.'],
    'home' => ['reply' => ['Surat IRS diterima · Jumat 16.40', 'Tanggapan partner · Senin 09.15']],
    'insights' => ['search_placeholder' => 'Cari topik: pajak penjualan, surat IRS, transfer pricing…'],
    'careers' => [
        'fields' => ['phone' => 'Nomor telepon'],
        'attributes' => ['phone' => 'nomor telepon'],
    ],
    'contact' => [
        'fields' => [
            'message_placeholder' => 'Misal: kami menerima surat IRS atas SPT 2024 dan perlu respons dalam 30 hari.',
            'phone' => 'Nomor telepon',
        ],
        'attributes' => ['phone' => 'nomor telepon'],
        'needs' => [
            'compliance' => 'Kepatuhan rutin',
            'audit' => 'Pemeriksaan / surat IRS',
            'dispute' => 'Keberatan & banding',
            'transfer-pricing' => 'Transfer pricing',
            'refund' => 'Restitusi & kredit pajak',
            'restructuring' => 'Restrukturisasi / M&A',
            'coretax' => 'Teknologi pajak',
            'training' => 'Pelatihan tim',
        ],
        'company_sizes' => ['1-50' => '1–50', '51-200' => '51–200', '201-500' => '201–500', '501-1000' => '501–1.000', '1000+' => '> 1.000'],
        'budgets' => ['<50' => '< US$10 ribu', '50-150' => 'US$10–50 ribu', '150-500' => 'US$50–150 ribu', '500+' => '> US$150 ribu', 'unknown' => 'Belum tahu'],
        'thanks_title' => 'Terima kasih. Permintaan Anda sudah kami terima',
    ],
    'footer' => ['made' => 'Dirancang di Chicago'],
    'editorial' => [
        'cta' => [
            'memo' => [['Sesi perdana', '30 menit'], ['Biaya konsultasi awal', '$0'], ['Balasan partner', '1 hari']],
        ],
    ],
];
