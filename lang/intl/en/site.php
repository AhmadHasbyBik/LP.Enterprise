<?php

/*
 * Teks situs berbahasa Inggris khusus edisi internasional (SITE_EDITION=intl).
 * Hanya berisi kunci yang berbeda dari lang/en/site.php; sisanya otomatis memakai berkas itu.
 */

return [
    'common' => ['preview' => 'Preview mode: this page may not be published yet.'],
    'home' => ['reply' => ['IRS notice received · Fri 4:40 PM', 'Partner response · Mon 9:15 AM']],
    'insights' => ['search_placeholder' => 'Search topics: sales tax, IRS notices, transfer pricing…'],
    'careers' => [
        'fields' => ['phone' => 'Phone number'],
        'attributes' => ['phone' => 'phone number'],
    ],
    'contact' => [
        'fields' => [
            'message_placeholder' => 'E.g. we received an IRS notice on our 2024 return and need to respond within 30 days.',
            'phone' => 'Phone number',
        ],
        'attributes' => ['phone' => 'phone number'],
        // Kunci needs, company_sizes, budgets, dan timelines harus sama dengan konstanta di App\Models\Lead.
        'needs' => [
            'compliance' => 'Routine compliance',
            'audit' => 'IRS audit / notice',
            'dispute' => 'Appeals & disputes',
            'transfer-pricing' => 'Transfer pricing',
            'refund' => 'Tax refund & credits',
            'restructuring' => 'Restructuring / M&A',
            'coretax' => 'Tax technology',
            'training' => 'Team training',
        ],
        'company_sizes' => ['1-50' => '1–50', '51-200' => '51–200', '201-500' => '201–500', '501-1000' => '501–1,000', '1000+' => '1,000+'],
        'budgets' => ['<50' => 'Under $10,000', '50-150' => '$10,000–$50,000', '150-500' => '$50,000–$150,000', '500+' => 'Over $150,000', 'unknown' => 'Not sure yet'],
        'thanks_title' => 'Thank you. We have received your request',
    ],
    'footer' => ['made' => 'Designed in Chicago'],
    'editorial' => [
        'cta' => [
            'memo' => [['First session', '30 min'], ['Initial consultation fee', '$0'], ['Partner reply', '1 day']],
        ],
    ],
];
