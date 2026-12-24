<?php

return [
    /*
    | Bahasa situs. Bahasa default tanpa prefix URL ("/"), bahasa lain memakai prefix ("/en").
    */
    'default_locale' => 'id',
    'locales' => ['id', 'en'],
    'locale_names' => ['id' => 'Bahasa Indonesia', 'en' => 'English'],
    'og_locales' => ['id' => 'id_ID', 'en' => 'en_US'],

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
];
