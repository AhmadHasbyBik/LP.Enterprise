<?php

/*
| Edisi situs (SITE_EDITION di .env), dibaca lewat App\Support\Edition:
| - "id"   : Bahasa Indonesia di "/", Inggris di "/en", panel admin berbahasa Indonesia (bawaan).
| - "intl" : Inggris di "/", Indonesia di "/id", panel admin berbahasa Inggris, konten contoh internasional.
*/
$intl = env('SITE_EDITION', 'id') === 'intl';

return [
    'edition' => $intl ? 'intl' : 'id',

    /*
    | Bahasa situs. Bahasa default tanpa prefix URL ("/"), bahasa lain memakai prefix ("/en" atau "/id").
    | Urutannya menentukan urutan pengalih bahasa dan tab bahasa di panel admin.
    */
    'default_locale' => $intl ? 'en' : 'id',
    'locales' => $intl ? ['en', 'id'] : ['id', 'en'],
    'locale_names' => $intl
        ? ['en' => 'English', 'id' => 'Bahasa Indonesia']
        : ['id' => 'Bahasa Indonesia', 'en' => 'English'],
    'og_locales' => ['id' => 'id_ID', 'en' => 'en_US'],

    /*
    | Format tanggal di situs publik per bahasa.
    */
    'date_formats' => ['id' => 'j F Y', 'en' => $intl ? 'M j, Y' : 'j F Y'],

    /*
    | Zona waktu bisnis (jadwal cron, jam di panel admin), negara untuk JSON-LD, dan simbol mata uang CRM.
    */
    'timezone' => env('SITE_TIMEZONE', $intl ? 'America/New_York' : 'Asia/Jakarta'),
    'country' => env('SITE_COUNTRY', $intl ? 'US' : 'ID'),
    'country_name' => env('SITE_COUNTRY_NAME', $intl ? 'United States' : 'Indonesia'),
    'currency_symbol' => env('SITE_CURRENCY_SYMBOL', $intl ? '$' : 'Rp'),

    /*
    | Peta rute publik per bahasa. Kunci = nama rute (tanpa prefix bahasa).
    */
    'routes' => [
        'home' => ['id' => '', 'en' => ''],
        'about' => ['id' => 'tentang', 'en' => 'about'],
        'services.index' => ['id' => 'layanan', 'en' => 'services'],
        'services.show' => ['id' => 'layanan/{slug}', 'en' => 'services/{slug}'],
        'cases.index' => ['id' => 'studi-kasus', 'en' => 'case-studies'],
        'cases.show' => ['id' => 'studi-kasus/{slug}', 'en' => 'case-studies/{slug}'],
        'insights.index' => ['id' => 'wawasan', 'en' => 'insights'],
        'insights.rss' => ['id' => 'wawasan/rss.xml', 'en' => 'insights/rss.xml'],
        'insights.show' => ['id' => 'wawasan/{slug}', 'en' => 'insights/{slug}'],
        'careers.index' => ['id' => 'karier', 'en' => 'careers'],
        'careers.show' => ['id' => 'karier/{slug}', 'en' => 'careers/{slug}'],
        'careers.apply' => ['id' => 'karier/{slug}/lamar', 'en' => 'careers/{slug}/apply'],
        'contact' => ['id' => 'kontak', 'en' => 'contact'],
        'contact.store' => ['id' => 'kontak', 'en' => 'contact'],
        'contact.thanks' => ['id' => 'kontak/terima-kasih', 'en' => 'contact/thank-you'],
        'privacy' => ['id' => 'kebijakan-privasi', 'en' => 'privacy-policy'],
    ],

    'lead_notification_email' => env('LEAD_NOTIFICATION_EMAIL'),

    'admin' => [
        'name' => env('ADMIN_NAME', 'Super Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'uploads' => [
        'cv_max_kb' => 5120,
        'cv_mimes' => ['pdf', 'doc', 'docx'],
        'image_max_kb' => 6144,
    ],

    /*
    | Edisi internasional: padanan slug panel admin (/admin/prospek → /admin/leads) dan tipe pratinjau.
    */
    'intl_slugs' => [
        'pratinjau' => 'preview',
        'papan-prospek' => 'lead-board',
        'prospek' => 'leads',
        'pengaturan' => 'settings',
        'alat-sistem' => 'system-tools',
        'log-aktivitas' => 'activity-log',
        'halaman' => 'pages',
        'layanan' => 'services',
        'studi-kasus' => 'case-studies',
        'artikel' => 'articles',
        'kategori-artikel' => 'article-categories',
        'klien' => 'clients',
        'testimoni' => 'testimonials',
        'tim' => 'team',
        'faq' => 'faqs',
        'pustaka-media' => 'media-library',
        'lowongan' => 'jobs',
        'lamaran' => 'applications',
        'pengguna' => 'users',
    ],
];
