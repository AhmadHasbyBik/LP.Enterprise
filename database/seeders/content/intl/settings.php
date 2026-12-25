<?php

/*
 * Konten contoh edisi internasional (Saka Tax Advisors LLC, Chicago). Struktur sama dengan ../settings.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    'company_name' => 'Saka Tax Advisors LLC',
    'brand_name' => 'Saka',
    'tagline' => ['id' => 'Kepastian fiskal, dirancang.', 'en' => 'Fiscal certainty, by design.'],
    'description' => [
        'id' => 'Penasihat pajak korporat yang dipimpin partner untuk perusahaan menengah: kepatuhan, sengketa, transfer pricing, refund, dan teknologi pajak.',
        'en' => 'Partner-led corporate tax advisors for mid-sized companies: compliance, audit defense, transfer pricing, refunds and credits, and tax technology.',
    ],
    'email' => 'hello@sakatax.example',
    'lead_email' => 'leads@sakatax.example',
    'careers_email' => 'careers@sakatax.example',
    'phone' => '+1 (312) 555-0142',
    'whatsapp' => '',
    'whatsapp_message' => [
        'id' => 'Halo Saka, saya ingin berkonsultasi tentang kebutuhan pajak perusahaan kami.',
        'en' => 'Hello Saka, I\'d like to discuss our company\'s tax needs.',
    ],
    'hours' => ['id' => 'Senin–Jumat, 08.30–17.30', 'en' => 'Monday–Friday, 8:30 AM–5:30 PM'],
    'founded_year' => 2012,
    'branches' => [
        [
            'name' => ['id' => 'Kantor Pusat Chicago', 'en' => 'Chicago Head Office'],
            'is_hq' => true,
            'address' => '210 West Calder Street, Suite 1800',
            'city' => 'Chicago',
            'province' => 'IL',
            'postal_code' => '60606',
            'phone' => '+1 (312) 555-0142',
            'email' => 'chicago@sakatax.example',
            'lat' => 41.882,
            'lng' => -87.6345,
            'maps_url' => 'https://maps.google.com/?q=41.8820,-87.6345',
            'hours' => ['id' => 'Senin–Jumat, 08.30–17.30', 'en' => 'Monday–Friday, 8:30 AM–5:30 PM'],
        ],
        [
            'name' => ['id' => 'Kantor Dallas', 'en' => 'Dallas Office'],
            'is_hq' => false,
            'address' => '3400 Marlin Oak Avenue, Suite 700',
            'city' => 'Dallas',
            'province' => 'TX',
            'postal_code' => '75201',
            'phone' => '+1 (214) 555-0167',
            'email' => 'dallas@sakatax.example',
            'lat' => 32.7876,
            'lng' => -96.7994,
            'maps_url' => 'https://maps.google.com/?q=32.7876,-96.7994',
            'hours' => ['id' => 'Senin–Jumat, 08.30–17.30', 'en' => 'Monday–Friday, 8:30 AM–5:30 PM'],
        ],
        [
            'name' => ['id' => 'Kantor Charlotte', 'en' => 'Charlotte Office'],
            'is_hq' => false,
            'address' => '128 South Kerrigan Street, Suite 500',
            'city' => 'Charlotte',
            'province' => 'NC',
            'postal_code' => '28202',
            'phone' => '+1 (704) 555-0119',
            'email' => 'charlotte@sakatax.example',
            'lat' => 35.2251,
            'lng' => -80.846,
            'maps_url' => 'https://maps.google.com/?q=35.2251,-80.8460',
            'hours' => ['id' => 'Senin–Jumat, 08.30–17.30', 'en' => 'Monday–Friday, 8:30 AM–5:30 PM'],
        ],
    ],
    'socials' => [
        'linkedin' => 'https://www.linkedin.com/',
        'instagram' => 'https://www.instagram.com/',
        'youtube' => 'https://www.youtube.com/',
        'x' => null,
        'facebook' => null,
    ],
];
