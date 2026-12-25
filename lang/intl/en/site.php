<?php

/*
 * Teks situs berbahasa Inggris khusus edisi internasional (SITE_EDITION=intl).
 * Hanya berisi kunci yang berbeda dari lang/en/site.php; sisanya otomatis memakai berkas itu.
 */

return [
    'common' => ['preview' => 'Preview mode: this page may not be published yet.'],
    'insights' => ['search_placeholder' => 'Search topics: design-build, warehouse floors, safety…'],
    'careers' => [
        'fields' => ['phone' => 'Phone number'],
        'attributes' => ['phone' => 'phone number'],
    ],
    'contact' => [
        'fields' => [
            'message_placeholder' => 'E.g. a 65,000 sq ft warehouse in Katy, land already prepared, aiming to be operational in Q3 2027.',
            'phone' => 'Phone number',
        ],
        'attributes' => ['phone' => 'phone number'],
        // Kunci needs, company_sizes, budgets, dan timelines harus sama dengan konstanta di App\Models\Lead.
        'needs' => [
            'new_build' => 'New build',
            'design_build' => 'Design-build',
            'expansion' => 'Facility expansion',
            'mep' => 'MEP work',
            'retrofit' => 'Retrofit / renovation',
            'civil' => 'Site infrastructure',
            'estimate' => 'Cost estimate / feasibility',
            'other' => 'Other',
        ],
        'company_sizes' => ['1-50' => '1–50', '51-200' => '51–200', '201-500' => '201–500', '501-1000' => '501–1,000', '1000+' => '1,000+'],
        'budgets' => ['<5b' => 'Under $2 million', '5-25b' => '$2–$10 million', '25-100b' => '$10–$50 million', '100b+' => 'Over $50 million', 'unknown' => 'Not sure yet'],
        'thanks_title' => 'Thank you. We have received your request',
    ],
    'footer' => ['made' => 'Designed in Houston'],
];
