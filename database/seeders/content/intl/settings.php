<?php

/*
 * Konten contoh edisi internasional (Arus Logistics, Inc., Atlanta). Struktur sama dengan ../settings.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    'company_name' => 'Arus Logistics, Inc.',
    'brand_name' => 'Arus',
    'tagline' => ['id' => 'Bergerak tepat, terlacak penuh.', 'en' => 'Moved right. Tracked end to end.'],
    'description' => [
        'id' => 'Penyedia logistik terintegrasi B2B (3PL) di seluruh Amerika Serikat: angkutan darat, kargo laut dan udara, pergudangan dan fulfillment, kepabeanan, serta rantai dingin untuk manufaktur, distributor, dan e-commerce.',
        'en' => 'Integrated B2B logistics provider (3PL) across the United States: road freight, ocean and air cargo, warehousing and fulfillment, customs brokerage and cold chain for manufacturers, distributors and e-commerce.',
    ],
    'email' => 'hello@aruslogistics.example',
    'lead_email' => 'sales@aruslogistics.example',
    'careers_email' => 'careers@aruslogistics.example',
    'phone' => '+1 (404) 555-0126',
    'whatsapp' => '',
    'whatsapp_message' => [
        'id' => 'Halo Arus, saya ingin meminta penawaran tarif untuk kebutuhan pengiriman kami.',
        'en' => 'Hello Arus, I\'d like to request a rate quote for our shipments.',
    ],
    'hours' => [
        'id' => 'Senin–Sabtu, 08.00–18.00 ET · pusat kendali 24/7',
        'en' => 'Monday–Saturday, 8:00 AM–6:00 PM ET · control tower 24/7',
    ],
    'founded_year' => 2006,
    'branches' => [
        [
            'name' => ['id' => 'Kantor Pusat & Hub Atlanta', 'en' => 'Head Office & Atlanta Hub'],
            'is_hq' => true,
            'address' => 'Arus Logistics Center, 4180 Fulton Yards Parkway SW',
            'city' => 'Atlanta',
            'province' => 'GA',
            'postal_code' => '30336',
            'phone' => '+1 (404) 555-0126',
            'email' => 'atlanta@aruslogistics.example',
            'lat' => 33.7362,
            'lng' => -84.5661,
            'maps_url' => 'https://maps.google.com/?q=33.7362,-84.5661',
            'hours' => [
                'id' => 'Senin–Sabtu, 08.00–18.00 ET · pusat kendali 24/7',
                'en' => 'Monday–Saturday, 8:00 AM–6:00 PM ET · control tower 24/7',
            ],
        ],
        [
            'name' => ['id' => 'Hub Los Angeles', 'en' => 'Los Angeles Hub'],
            'is_hq' => false,
            'address' => '2750 Harbor Gate Avenue, Wilmington',
            'city' => 'Los Angeles',
            'province' => 'CA',
            'postal_code' => '90744',
            'phone' => '+1 (310) 555-0118',
            'email' => 'losangeles@aruslogistics.example',
            'lat' => 33.7794,
            'lng' => -118.2623,
            'maps_url' => 'https://maps.google.com/?q=33.7794,-118.2623',
            'hours' => ['id' => 'Senin–Sabtu, 08.00–18.00 PT', 'en' => 'Monday–Saturday, 8:00 AM–6:00 PM PT'],
        ],
        [
            'name' => ['id' => 'Hub Dallas', 'en' => 'Dallas Hub'],
            'is_hq' => false,
            'address' => '9600 Trinity Rail Drive, Building C',
            'city' => 'Dallas',
            'province' => 'TX',
            'postal_code' => '75212',
            'phone' => '+1 (214) 555-0143',
            'email' => 'dallas@aruslogistics.example',
            'lat' => 32.7831,
            'lng' => -96.8724,
            'maps_url' => 'https://maps.google.com/?q=32.7831,-96.8724',
            'hours' => ['id' => 'Senin–Sabtu, 08.00–18.00 CT', 'en' => 'Monday–Saturday, 8:00 AM–6:00 PM CT'],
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
