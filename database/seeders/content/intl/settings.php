<?php

return [
    // REPLACE: nama perusahaan, merek, dan seluruh data kontak di bawah ini fiktif.
    'company_name' => 'Rangka Design-Build, Inc.',
    'brand_name' => 'Rangka',
    'tagline' => [
        'id' => 'Dibangun tepat, diserahkan tuntas.',
        'en' => 'Built right. Handed over complete.',
    ],
    'description' => [
        'id' => 'Kontraktor umum dan rancang-bangun untuk bangunan industri dan komersial: pabrik, gudang, cold storage, gedung kantor, infrastruktur kawasan, MEP, dan perkuatan struktur.',
        'en' => 'General contractor and design-build firm for industrial and commercial buildings: factories, warehouses, cold storage, offices, site infrastructure, MEP and structural retrofits.',
    ],
    // REPLACE: alamat email dan telepon fiktif. WhatsApp kosong = seluruh tombol WhatsApp disembunyikan.
    'email' => 'hello@rangkabuild.example',
    'lead_email' => 'bids@rangkabuild.example',
    'careers_email' => 'careers@rangkabuild.example',
    'phone' => '+1 (713) 555-0120',
    'whatsapp' => '',
    'whatsapp_message' => [
        'id' => 'Halo Rangka, saya ingin membicarakan rencana proyek pembangunan kami.',
        'en' => 'Hello Rangka, I\'d like to discuss an upcoming building project.',
    ],
    'hours' => [
        'id' => 'Senin–Jumat, 07.00–17.00 CT',
        'en' => 'Mon–Fri, 7:00 AM – 5:00 PM CT',
    ],
    'founded_year' => 2009,
    'branches' => [
        // REPLACE: gedung, alamat, telepon, dan koordinat fiktif.
        [
            'name' => ['id' => 'Kantor Pusat Houston', 'en' => 'Houston Head Office'],
            'is_hq' => true,
            'address' => '4180 Ferrous Way, Suite 200',
            'city' => 'Houston',
            'province' => 'TX',
            'postal_code' => '77029',
            'phone' => '+1 (713) 555-0120',
            'email' => 'houston@rangkabuild.example',
            'lat' => 29.7790,
            'lng' => -95.2700,
            'maps_url' => 'https://maps.google.com/?q=29.7790,-95.2700',
            'hours' => [
                'id' => 'Senin–Jumat, 07.00–17.00 CT',
                'en' => 'Mon–Fri, 7:00 AM – 5:00 PM CT',
            ],
        ],
        // REPLACE: gedung, alamat, telepon, dan koordinat fiktif.
        [
            'name' => ['id' => 'Kantor Atlanta', 'en' => 'Atlanta Office'],
            'is_hq' => false,
            'address' => '1275 Calder Mill Street NW, Suite 410',
            'city' => 'Atlanta',
            'province' => 'GA',
            'postal_code' => '30318',
            'phone' => '+1 (404) 555-0134',
            'email' => 'atlanta@rangkabuild.example',
            'lat' => 33.7920,
            'lng' => -84.4140,
            'maps_url' => 'https://maps.google.com/?q=33.7920,-84.4140',
            'hours' => [
                'id' => 'Senin–Jumat, 07.00–17.00 ET',
                'en' => 'Mon–Fri, 7:00 AM – 5:00 PM ET',
            ],
        ],
        // REPLACE: gedung, alamat, telepon, dan koordinat fiktif.
        [
            'name' => ['id' => 'Kantor Mobile', 'en' => 'Mobile Office'],
            'is_hq' => false,
            'address' => '60 Slipway Road, Building C',
            'city' => 'Mobile',
            'province' => 'AL',
            'postal_code' => '36602',
            'phone' => '+1 (251) 555-0147',
            'email' => 'mobile@rangkabuild.example',
            'lat' => 30.6890,
            'lng' => -88.0480,
            'maps_url' => 'https://maps.google.com/?q=30.6890,-88.0480',
            'hours' => [
                'id' => 'Senin–Jumat, 07.00–17.00 CT',
                'en' => 'Mon–Fri, 7:00 AM – 5:00 PM CT',
            ],
        ],
    ],
    // REPLACE: tautan profil media sosial resmi.
    'socials' => [
        'linkedin' => 'https://www.linkedin.com/',
        'instagram' => 'https://www.instagram.com/',
        'youtube' => 'https://www.youtube.com/',
        'x' => null,
        'facebook' => null,
    ],
];
