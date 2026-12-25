<?php

/*
 * Teks situs berbahasa Inggris khusus edisi internasional (SITE_EDITION=intl).
 * Hanya berisi kunci yang berbeda dari lang/en/site.php; sisanya otomatis memakai berkas itu.
 */

return [
    'common' => ['preview' => 'Preview mode: this page may not be published yet.'],
    'home' => [
        'track' => ['Picked up at warehouse', 'Arrived at Dallas hub', 'Out for delivery', 'Received · e-POD'],
    ],
    'careers' => [
        'fields' => ['phone' => 'Phone number'],
        'attributes' => ['phone' => 'phone number'],
    ],
    'contact' => [
        'fields' => [
            'message_placeholder' => 'E.g. 40 FTL trucks a month from Los Angeles to Dallas, plus 1,500 pallets stored in Atlanta, starting Q2 2027.',
            'phone' => 'Phone number',
        ],
        'attributes' => ['phone' => 'phone number'],
        // Kunci needs, company_sizes, budgets, dan timelines harus sama dengan konstanta di App\Models\Lead.
        'needs' => [
            'road_freight' => 'Road freight (FTL/LTL)',
            'sea_freight' => 'Ocean freight',
            'air_freight' => 'Air cargo',
            'warehousing' => 'Warehousing & fulfillment',
            'customs' => 'Customs brokerage',
            'cold_chain' => 'Cold chain',
            'supply_chain_review' => 'Supply chain review',
            'other' => 'Other',
        ],
        'company_sizes' => ['1-50' => '1–50', '51-200' => '51–200', '201-500' => '201–500', '501-1000' => '501–1,000', '1000+' => '1,000+'],
        'thanks_title' => 'Thank you. We have received your request',
        'budgets' => ['<100m' => 'Under $25K/month', '100-500m' => '$25K–$100K/month', '500m-2b' => '$100K–$500K/month', '2b+' => 'Over $500K/month', 'unknown' => 'Not sure yet'],
    ],
    'footer' => [
        'made' => 'Designed in Atlanta',
    ],
];
