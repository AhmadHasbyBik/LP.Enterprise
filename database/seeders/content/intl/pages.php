<?php

/*
 * Konten contoh edisi internasional (Arus Logistics, Inc., Atlanta). Struktur sama dengan ../pages.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    'home' => [
        'title' => ['id' => 'Beranda', 'en' => 'Home'],
        'subtitle' => [
            'id' => 'Logistik terintegrasi B2B untuk manufaktur, distributor, dan e-commerce yang butuh kiriman tepat waktu: satu kontrak, satu dasbor pelacakan, satu manajer akun.',
            'en' => 'Integrated B2B logistics for manufacturers, distributors and e-commerce businesses that need shipments on time: one contract, one tracking dashboard, one account manager.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Arus: Logistik Terintegrasi Darat, Laut, Udara & Gudang',
                'en' => 'Arus: Integrated Logistics by Road, Sea, Air & Warehouse',
            ],
            'description' => [
                'id' => 'Angkutan darat, kargo laut dan udara, pergudangan, kepabeanan, dan rantai dingin. 1,8 juta kiriman per tahun, OTIF 98,6%, terlacak penuh.',
                'en' => 'Road freight, ocean and air cargo, warehousing, customs and cold chain. 1.8 million shipments a year at 98.6% OTIF, tracked end to end.',
            ],
        ],
        'content' => [
            'id' => [
                'hero' => [
                    'eyebrow' => 'Logistik terintegrasi untuk bisnis B2B',
                    'headline' => ['Bergerak tepat,', 'terlacak penuh.'],
                    'lead' => 'Kami mengangkut, menyimpan, dan mengurus kepabeanan barang Anda, dengan 1,8 juta kiriman per tahun ke 34 kota tujuan. Satu kontrak, satu dasbor pelacakan, dan satu manajer akun yang tahu di mana barang Anda saat ini.',
                    'primary_cta' => 'Minta penawaran tarif',
                    'secondary_cta' => 'Lihat studi kasus',
                ],
                'intro' => [
                    'eyebrow' => 'Mengapa Arus',
                    'title' => 'Barang yang terlambat bukan sekadar urusan gudang. Itu rak kosong, lini produksi yang berhenti, dan pelanggan yang beralih.',
                    'text' => 'Arus dibangun untuk tim rantai pasok yang lelah menebak: vendor truk, pelayaran, dan gudang yang masing-masing punya spreadsheet sendiri, status kiriman yang baru diketahui setelah ditelepon, dan biaya tambahan yang muncul di tagihan. Kami menyatukan semuanya dalam satu kontrak dan membuka datanya apa adanya.',
                ],
                'value_props' => [
                    [
                        'title' => 'Satu kontrak, satu manajer akun',
                        'text' => 'Angkutan darat, laut, udara, gudang, dan kepabeanan ditangani satu tim. Manajer akun Anda mengenal rute, SKU, dan jadwal bongkar di gudang Anda, sehingga Anda tidak perlu menjelaskan ulang ke lima vendor.',
                    ],
                    [
                        'title' => 'Terlacak dari pintu ke pintu',
                        'text' => 'Setiap kiriman punya status dan posisi GPS di satu dasbor, dengan bukti terima digital (e-POD) yang biasanya tersedia dalam hitungan jam setelah barang diterima.',
                    ],
                    [
                        'title' => 'SLA diukur, bukan dijanjikan',
                        'text' => 'Setiap Senin Anda menerima laporan OTIF (on time in full: tiba tepat waktu dan lengkap) per rute, beserta penyebab setiap kiriman yang meleset dan langkah perbaikannya.',
                    ],
                ],
                // REPLACE: contoh (fiktif), ganti dengan data asli.
                'stats' => [
                    ['value' => 1.8, 'prefix' => '', 'suffix' => ' juta', 'decimals' => 1, 'label' => 'kiriman per tahun'],
                    [
                        'value' => 98.6,
                        'prefix' => '',
                        'suffix' => '%',
                        'decimals' => 1,
                        'label' => 'kiriman OTIF: tepat waktu dan lengkap',
                    ],
                    [
                        'value' => 950000,
                        'prefix' => '',
                        'suffix' => ' ft²',
                        'decimals' => 0,
                        'label' => 'luas gudang yang kami kelola',
                    ],
                    ['value' => 34, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => 'kota tujuan dengan layanan langsung'],
                ],
                'process' => [
                    'eyebrow' => 'Cara kami bekerja',
                    'title' => 'Empat tahap. Satu kontrak.',
                    'steps' => [
                        [
                            'title' => 'Petakan',
                            'text' => 'Dalam dua minggu pertama kami mempelajari data pengiriman Anda: rute, volume per bulan, jenis barang, dan titik yang paling sering bermasalah. Hasilnya peta jaringan dengan biaya per kiriman saat ini dan peluang perbaikannya.',
                        ],
                        [
                            'title' => 'Rancang',
                            'text' => 'Kami menyusun moda, jadwal, dan alokasi gudang untuk setiap rute, lalu menawarkan tarif per rute dan SLA (standar layanan yang disepakati) secara tertulis. Tidak ada biaya tambahan yang baru muncul di tagihan.',
                        ],
                        [
                            'title' => 'Jalankan',
                            'text' => 'Onboarding dimulai dengan rute percontohan. Sistem kami terhubung ke ERP atau WMS Anda melalui API, dan pusat kendali memantau setiap kiriman 24 jam sehari.',
                        ],
                        [
                            'title' => 'Tinjau',
                            'text' => 'Laporan OTIF mingguan dan tinjauan bisnis setiap kuartal bersama tim Anda: apa yang meleset, mengapa, dan rute mana yang bisa dibuat lebih cepat atau lebih murah.',
                        ],
                    ],
                ],
                'cases' => [
                    'eyebrow' => 'Studi kasus',
                    'title' => 'Hasil yang bisa diukur.',
                    'text' => 'OTIF, lead time, biaya per kiriman, dan akurasi stok. Setiap proyek kami sajikan dengan angka sebelum dan sesudah, serta pelajaran yang bisa Anda pakai untuk rantai pasok Anda.',
                ],
                'services' => [
                    'eyebrow' => 'Layanan',
                    'title' => 'Enam layanan. Satu penanggung jawab.',
                    'text' => 'Dari jemput di pabrik sampai diterima di toko atau pelanggan akhir, darat, laut, udara, gudang, dan kepabeanan ditangani satu tim. Anda tidak perlu menjadi penengah antarvendor.',
                ],
                'clients' => ['eyebrow' => 'Dipercaya oleh'],
                'testimonials' => ['eyebrow' => 'Kata klien', 'title' => 'Dari mereka yang barangnya kami gerakkan setiap hari.'],
                'insights' => ['eyebrow' => 'Wawasan', 'title' => 'Catatan operasional untuk tim rantai pasok, ditulis dengan jelas.'],
                'cta' => [
                    'eyebrow' => 'Mulai dari satu rute',
                    'title' => 'Ceritakan rute dan volume Anda. Kami jawab dalam satu hari kerja.',
                    'text' => 'Kirim gambaran rute, volume, dan jenis barang Anda. Manajer akun kami menyusun usulan tarif per rute dan SLA, tanpa biaya dan tanpa kewajiban.',
                    'button' => 'Minta penawaran tarif',
                    'whatsapp' => 'Bicara di WhatsApp',
                ],
            ],
            'en' => [
                'hero' => [
                    'eyebrow' => 'Integrated logistics for B2B businesses',
                    'headline' => ['Moved right.', 'Tracked end to end.'],
                    'lead' => 'We move, store and clear your goods through customs, handling 1.8 million shipments a year to 34 destination cities. One contract, one tracking dashboard, and one account manager who knows where your goods are right now.',
                    'primary_cta' => 'Get a rate quote',
                    'secondary_cta' => 'See our case studies',
                ],
                'intro' => [
                    'eyebrow' => 'Why Arus',
                    'title' => 'A late delivery is never just a warehouse problem. It is an empty shelf, a stalled production line and a customer who switches.',
                    'text' => 'Arus was built for supply chain teams who are tired of guessing: trucking firms, shipping lines and warehouses that each keep their own spreadsheet, shipment status you only learn after a phone call, and surcharges that first appear on the invoice. We bring it all under one contract and show you the data as it is.',
                ],
                'value_props' => [
                    [
                        'title' => 'One contract, one account manager',
                        'text' => 'Road, sea, air, warehousing and customs are handled by one team. Your account manager knows your lanes, your SKUs and your receiving windows, so you never have to brief five vendors again.',
                    ],
                    [
                        'title' => 'Tracked door to door',
                        'text' => 'Every shipment has a status and GPS position on one dashboard, with digital proof of delivery (e-POD) usually available within hours of receipt.',
                    ],
                    [
                        'title' => 'SLAs measured, not promised',
                        'text' => 'Every Monday you receive an OTIF report (on time in full: delivered on schedule and complete) for each lane, with the cause of every missed shipment and what we are doing about it.',
                    ],
                ],
                // REPLACE: contoh (fiktif), ganti dengan data asli.
                'stats' => [
                    ['value' => 1.8, 'prefix' => '', 'suffix' => ' million', 'decimals' => 1, 'label' => 'shipments a year'],
                    [
                        'value' => 98.6,
                        'prefix' => '',
                        'suffix' => '%',
                        'decimals' => 1,
                        'label' => 'of shipments OTIF: on time and in full',
                    ],
                    [
                        'value' => 950000,
                        'prefix' => '',
                        'suffix' => ' sq ft',
                        'decimals' => 0,
                        'label' => 'of warehouse space under management',
                    ],
                    ['value' => 34, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => 'destination cities served directly'],
                ],
                'process' => [
                    'eyebrow' => 'How we work',
                    'title' => 'Four stages. One contract.',
                    'steps' => [
                        [
                            'title' => 'Map',
                            'text' => 'In the first two weeks we study your shipment data: lanes, monthly volumes, cargo types and the points where things most often go wrong. You get a network map with your current cost per shipment and where it can improve.',
                        ],
                        [
                            'title' => 'Design',
                            'text' => 'We set the mode, schedule and warehouse allocation for each lane, then quote a rate per lane and an SLA (the agreed service standard) in writing. No surcharges that first appear on the invoice.',
                        ],
                        [
                            'title' => 'Run',
                            'text' => 'Onboarding starts with a pilot lane. Our systems connect to your ERP or WMS through an API, and our control tower watches every shipment around the clock.',
                        ],
                        [
                            'title' => 'Review',
                            'text' => 'A weekly OTIF report and a quarterly business review with your team: what was missed, why, and which lanes can be made faster or cheaper.',
                        ],
                    ],
                ],
                'cases' => [
                    'eyebrow' => 'Case studies',
                    'title' => 'Results you can measure.',
                    'text' => 'OTIF, lead time, cost per shipment and stock accuracy. Every project comes with before-and-after numbers and lessons you can apply to your own supply chain.',
                ],
                'services' => [
                    'eyebrow' => 'Services',
                    'title' => 'Six services. One party accountable.',
                    'text' => 'From pickup at the factory to receipt at the store or end customer, one team handles road, sea, air, warehousing and customs. You never have to referee between vendors.',
                ],
                'clients' => ['eyebrow' => 'Trusted by'],
                'testimonials' => ['eyebrow' => 'Client voices', 'title' => 'From the people whose goods we move every day.'],
                'insights' => ['eyebrow' => 'Insights', 'title' => 'Operational notes for supply chain teams, written up clearly.'],
                'cta' => [
                    'eyebrow' => 'Start with one lane',
                    'title' => 'Tell us your lanes and volumes. We will reply within one business day.',
                    'text' => 'Send us an outline of your lanes, volumes and cargo types. Our account manager will prepare a rate per lane and a proposed SLA, free of charge and with no obligation.',
                    'button' => 'Get a rate quote',
                    'whatsapp' => 'Chat on WhatsApp',
                ],
            ],
        ],
    ],
    'about' => [
        'title' => ['id' => 'Tentang Arus', 'en' => 'About Arus'],
        'subtitle' => [
            'id' => 'Didirikan pada 2006 oleh mantan manajer distribusi yang lelah kehilangan jejak barang di antara truk, kapal, dan gudang yang tidak saling bicara.',
            'en' => 'Founded in 2006 by a former distribution manager tired of losing track of goods between trucks, ships and warehouses that never talked to each other.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Tentang Arus | Logistik Terintegrasi sejak 2006',
                'en' => 'About Arus | Integrated Logistics since 2006',
            ],
            'description' => [
                'id' => 'Sejak 2006, Arus menggerakkan barang manufaktur, konsumsi, dan e-commerce dari hub Atlanta, Los Angeles, dan Dallas. Kenali cerita, nilai, dan tim kami.',
                'en' => 'Since 2006, Arus has moved goods for manufacturers, consumer brands and e-commerce from hubs in Atlanta, Los Angeles and Dallas. Meet our story, values and team.',
            ],
        ],
        'content' => [
            'id' => [
                // REPLACE: contoh (fiktif), ganti dengan data asli.
                'story' => [
                    'eyebrow' => 'Cerita kami',
                    'title' => 'Lahir di gudang, bukan di ruang rapat.',
                    'body' => '<p>Arus berdiri di sisi barat Atlanta pada 2006. Daniel Whitmore saat itu sudah sepuluh tahun menjadi manajer distribusi di sebuah produsen makanan. Ia melihat pola yang sama berulang: barang berpindah dari truk ke kapal ke gudang, setiap vendor memegang catatannya sendiri, dan ketika kiriman terlambat, tidak ada yang bisa menjawab di mana barangnya sekarang. Toko kehabisan stok, dan pemilik barang membayar selisihnya.</p>'
                        .'<p>Nama Arus berarti aliran air: bergerak terus, tidak berhenti di setiap pergantian tangan, dan bisa diikuti dari hulu ke hilir. Sejak kontrak pertama, kami memegang pengangkutan dan penyimpanan dalam satu tanggung jawab, sehingga satu pihak menjawab untuk jadwal, kondisi barang, dan datanya.</p>'
                        .'<p>Hari ini Arus menangani sekitar 1,8 juta kiriman per tahun dari hub Atlanta, Los Angeles, dan Dallas, dengan 950.000 kaki persegi gudang yang kami kelola. Kami menambah kargo laut, kargo udara, kepabeanan, dan rantai dingin, tetapi cara kerjanya tetap sama: tarif disepakati di depan, setiap kiriman terlacak, dan OTIF dilaporkan setiap minggu.</p>',
                ],
                'vision' => 'Menjadi mitra logistik B2B paling tepercaya di Amerika Serikat pada 2030, diukur dari kiriman yang tiba tepat waktu dan lengkap, dan dari data yang bisa dilihat klien kapan saja.',
                'mission' => [
                    'Menyepakati tarif, rute, dan SLA secara tertulis sejak awal, lalu melaporkan realisasinya setiap minggu.',
                    'Menjaga keselamatan pengemudi, pekerja gudang, dan barang di atas target waktu, di setiap rute dan setiap hub.',
                    'Membuka data pengiriman sepenuhnya kepada klien, dari jemput sampai bukti terima, tanpa harus ditanya.',
                ],
                'values' => [
                    [
                        'title' => 'Tepat',
                        'text' => 'Tepat waktu dan lengkap, bukan salah satunya. Kami mengukur diri dengan OTIF per rute, bukan dengan rata-rata yang menyembunyikan kiriman yang meleset.',
                    ],
                    [
                        'title' => 'Terlihat',
                        'text' => 'Posisi barang, status kiriman, dan angka kinerja terbuka di dasbor klien. Jika ada masalah, Anda tahu dari kami lebih dulu, bukan dari pelanggan Anda.',
                    ],
                    [
                        'title' => 'Aman',
                        'text' => 'Barang dan orang sama pentingnya. Jam mengemudi dibatasi, armada diinspeksi sebelum berangkat, dan siapa pun di gudang berhak menghentikan pekerjaan yang tidak aman.',
                    ],
                    [
                        'title' => 'Tanggap',
                        'text' => 'Pusat kendali kami aktif 24 jam. Saat truk tertahan atau kontainer belum keluar pelabuhan, kami menghubungi Anda dengan rencana pemulihan, bukan sekadar kabar buruk.',
                    ],
                ],
                // REPLACE: contoh (fiktif), ganti dengan data asli.
                'milestones' => [
                    [
                        'year' => '2006',
                        'title' => 'Arus berdiri',
                        'text' => 'Gudang pertama seluas 26.000 kaki persegi dibuka di Atlanta dengan enam truk dan dua klien distributor makanan.',
                    ],
                    [
                        'year' => '2010',
                        'title' => 'Layanan kargo laut',
                        'text' => 'Kontrak kargo laut pertama ke Puerto Riko, dengan pelayaran mingguan dari pelabuhan di wilayah Tenggara.',
                    ],
                    [
                        'year' => '2013',
                        'title' => 'Hub Los Angeles',
                        'text' => 'Hub kedua dibuka di dekat pelabuhan Los Angeles untuk melayani Pantai Barat dan impor dari Asia.',
                    ],
                    [
                        'year' => '2016',
                        'title' => 'Lisensi broker kepabeanan',
                        'text' => 'Teresa Quintero bergabung dan membangun tim kepabeanan internal, sehingga impor klien diurus tanpa pihak ketiga.',
                    ],
                    [
                        'year' => '2019',
                        'title' => 'Pusat kendali 24/7',
                        'text' => 'Seluruh armada dipasangi GPS, dan dasbor pelacakan klien diluncurkan di atas TMS (sistem manajemen transportasi) buatan tim Priya Raman.',
                    ],
                    [
                        'year' => '2022',
                        'title' => 'Hub Dallas dan rantai dingin',
                        'text' => 'Hub ketiga dibuka di Dallas, lengkap dengan ruang berpendingin 2–8 °C dan beku untuk farmasi dan makanan.',
                    ],
                    [
                        'year' => '2024',
                        'title' => 'Fulfillment Savannah dan ISO 28000',
                        'text' => 'Pusat fulfillment Savannah beroperasi, dan sistem manajemen keamanan rantai pasok kami tersertifikasi ISO 28000.',
                    ],
                ],
                'team' => [
                    'eyebrow' => 'Tim kepemimpinan',
                    'title' => 'Orang yang Anda temui di rapat adalah orang yang Anda telepon saat ada masalah.',
                    'text' => 'Praktisi operasi, kepabeanan, armada, dan data. Setiap klien mengenal manajer akunnya dengan nama, dan tahu nomor pusat kendali yang bisa dihubungi kapan saja.',
                ],
                'recognition' => ['eyebrow' => 'Pengakuan', 'title' => 'Sertifikasi, keanggotaan, dan penghargaan.'],
            ],
            'en' => [
                // REPLACE: contoh (fiktif), ganti dengan data asli.
                'story' => [
                    'eyebrow' => 'Our story',
                    'title' => 'Born in a warehouse, not in a boardroom.',
                    'body' => '<p>Arus opened on the west side of Atlanta in 2006. Daniel Whitmore had by then spent ten years as distribution manager at a food manufacturer. He kept seeing the same pattern: goods moved from truck to ship to warehouse, each vendor kept its own records, and when a shipment ran late nobody could say where it actually was. Stores ran out of stock, and the cargo owner paid the difference.</p>'
                        .'<p>The name Arus means <em>current</em>, as in the flow of a river: it keeps moving, does not stop at every hand-off, and can be followed from source to mouth. From our first contract, we have taken responsibility for both transport and storage, so a single party answers for the schedule, the condition of the goods and the data.</p>'
                        .'<p>Today Arus handles around 1.8 million shipments a year from hubs in Atlanta, Los Angeles and Dallas, with 950,000 sq ft of warehouse space under management. We have added ocean freight, air cargo, customs brokerage and cold chain, but the way we work has not changed: rates agreed up front, every shipment tracked, and OTIF reported every week.</p>',
                ],
                'vision' => 'To be the most trusted B2B logistics partner in the US by 2030, measured by shipments delivered on time and in full, and by data our clients can see whenever they want.',
                'mission' => [
                    'Agree rates, lanes and SLAs in writing from the start, then report actual performance every week.',
                    'Put the safety of drivers, warehouse teams and cargo ahead of delivery targets, on every lane and at every hub.',
                    'Give clients full access to their shipment data, from pickup to proof of delivery, without having to ask.',
                ],
                'values' => [
                    [
                        'title' => 'On time',
                        'text' => 'On time and in full, not one or the other. We hold ourselves to OTIF by lane, not to an average that hides the shipments we missed.',
                    ],
                    [
                        'title' => 'Visible',
                        'text' => 'Cargo position, shipment status and performance figures are open on the client dashboard. If something goes wrong, you hear it from us first, not from your customer.',
                    ],
                    [
                        'title' => 'Safe',
                        'text' => 'People matter as much as cargo. Driving hours are capped, every vehicle is inspected before departure, and anyone in our warehouses can stop unsafe work.',
                    ],
                    [
                        'title' => 'Responsive',
                        'text' => 'Our control tower runs 24 hours a day. When a truck is held up or a container has not cleared the port, we call you with a recovery plan, not just bad news.',
                    ],
                ],
                // REPLACE: contoh (fiktif), ganti dengan data asli.
                'milestones' => [
                    [
                        'year' => '2006',
                        'title' => 'Arus is founded',
                        'text' => 'A first 26,000 sq ft warehouse opens in Atlanta with six trucks and two food distribution clients.',
                    ],
                    [
                        'year' => '2010',
                        'title' => 'Ocean freight service',
                        'text' => 'Our first ocean freight contract to Puerto Rico, with weekly sailings from ports in the Southeast.',
                    ],
                    [
                        'year' => '2013',
                        'title' => 'Los Angeles hub',
                        'text' => 'A second hub opens near the port of Los Angeles to serve the West Coast and imports from Asia.',
                    ],
                    [
                        'year' => '2016',
                        'title' => 'Customs broker license',
                        'text' => 'Teresa Quintero joins and builds our in-house customs team, so client imports are cleared without a third party.',
                    ],
                    [
                        'year' => '2019',
                        'title' => '24/7 control tower',
                        'text' => 'GPS is fitted across the fleet, and the client tracking dashboard launches on a TMS (transport management system) built by Priya Raman\'s team.',
                    ],
                    [
                        'year' => '2022',
                        'title' => 'Dallas hub and cold chain',
                        'text' => 'A third hub opens in Dallas, with 2–8 °C and frozen storage for pharmaceuticals and food.',
                    ],
                    [
                        'year' => '2024',
                        'title' => 'Savannah fulfillment and ISO 28000',
                        'text' => 'Our Savannah fulfillment center goes live, and our supply chain security management system is certified to ISO 28000.',
                    ],
                ],
                'team' => [
                    'eyebrow' => 'Leadership',
                    'title' => 'The people you meet in the boardroom are the people you call when something goes wrong.',
                    'text' => 'Operations, customs, fleet and data specialists. Every client knows their account manager by name, and has a control tower number they can call at any hour.',
                ],
                'recognition' => ['eyebrow' => 'Recognition', 'title' => 'Certifications, memberships and awards.'],
            ],
        ],
    ],
    'services' => [
        'title' => ['id' => 'Layanan', 'en' => 'Services'],
        'subtitle' => [
            'id' => 'Enam layanan logistik untuk barang industri, konsumsi, dan e-commerce, dari jemput di pabrik sampai diterima pelanggan. Satu kontrak, satu tim yang bertanggung jawab.',
            'en' => 'Six logistics services for industrial, consumer and e-commerce goods, from factory pickup to customer receipt. One contract, one accountable team.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Layanan Logistik: Darat, Laut, Udara, Gudang, Kepabeanan | Arus',
                'en' => 'Logistics Services: Road, Sea, Air, Warehousing, Customs | Arus',
            ],
            'description' => [
                'id' => 'Angkutan darat FTL dan LTL, kargo laut dan proyek, kargo udara, pergudangan dan fulfillment, kepabeanan, serta rantai dingin untuk bisnis B2B.',
                'en' => 'FTL and LTL road freight, ocean and project freight, air cargo, warehousing and fulfillment, customs brokerage and cold chain for B2B businesses.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Mulai dari satu rute atau seluruh rantai pasok. Kami tangani sisanya.',
                'intro_text' => 'Sebagian klien datang dengan satu rute yang terus bermasalah. Sebagian lagi dengan jaringan distribusi nasional yang ingin dirapikan di bawah satu kontrak. Apa pun titik awalnya, Anda mendapat satu manajer akun, satu dasbor pelacakan, dan tarif per rute yang disepakati sebelum barang pertama bergerak.',
                'industries_title' => 'Industri yang kami layani setiap hari',
            ],
            'en' => [
                'intro_title' => 'Start with one lane or your whole supply chain. We will handle the rest.',
                'intro_text' => 'Some clients come to us with one lane that keeps going wrong. Others have a national distribution network they want under a single contract. Wherever you start, you get one account manager, one tracking dashboard and a rate per lane agreed before the first pallet moves.',
                'industries_title' => 'Industries we serve every day',
            ],
        ],
    ],
    'cases' => [
        'title' => ['id' => 'Studi Kasus', 'en' => 'Case Studies'],
        'subtitle' => [
            'id' => 'Angka dari operasi nyata: OTIF, lead time, biaya per kiriman, dan apa yang kami pelajari di jalan, di pelabuhan, dan di gudang.',
            'en' => 'Numbers from real operations: OTIF, lead time, cost per shipment and what we learned on the road, at the port and in the warehouse.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus Logistik: Distribusi, Fulfillment, Rantai Dingin | Arus',
                'en' => 'Logistics Case Studies: Distribution, Fulfillment, Cold Chain | Arus',
            ],
            'description' => [
                'id' => 'Distribusi makanan, fulfillment e-commerce, rantai dingin farmasi, kargo proyek, dan kepabeanan impor. Lihat angka di balik operasi Arus.',
                'en' => 'Food distribution, e-commerce fulfillment, pharma cold chain, ocean project cargo and import customs. See the numbers behind Arus operations.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Setiap kiriman punya tanggal yang tidak boleh meleset.',
                'intro_text' => 'Kami menuliskan konteks, keputusan operasional, dan hasilnya dalam angka: OTIF, lead time, biaya, dan akurasi stok. Nama dan detail tertentu disamarkan atas permintaan klien, tetapi angkanya tidak kami poles.',
            ],
            'en' => [
                'intro_title' => 'Every shipment has a date it cannot miss.',
                'intro_text' => 'We set out the context, the operational decisions and the result in numbers: OTIF, lead time, cost and stock accuracy. Some names and details are withheld at the client\'s request, but the numbers are never dressed up.',
            ],
        ],
    ],
    'insights' => [
        'title' => ['id' => 'Wawasan', 'en' => 'Insights'],
        'subtitle' => [
            'id' => 'Catatan tentang operasi dan armada, rantai pasok, serta kepabeanan dan regulasi, ditulis oleh tim yang menanganinya setiap hari.',
            'en' => 'Notes on operations and fleet, supply chain, and customs and regulation, written by the people who deal with them every day.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Wawasan Logistik: Operasi, Rantai Pasok, Kepabeanan | Arus',
                'en' => 'Logistics Insights: Operations, Supply Chain, Customs | Arus',
            ],
            'description' => [
                'id' => 'Panduan praktis tentang armada, pergudangan, rantai pasok, dan kepabeanan untuk tim logistik dan pengadaan. Ringkas dan berbasis data operasional.',
                'en' => 'Practical guides to fleet, warehousing, supply chain and customs for logistics and procurement teams. Concise and grounded in operational data.',
            ],
        ],
        'content' => [
            'id' => [
                'newsletter_title' => 'Catatan operasional, sebulan sekali.',
                'newsletter_text' => 'Satu email di awal bulan: pelajaran dari operasi kami, perubahan aturan kepabeanan dan angkutan yang relevan, serta hal yang perlu disiapkan menjelang musim puncak. Tanpa promosi, berhenti kapan saja.',
            ],
            'en' => [
                'newsletter_title' => 'Operational notes, once a month.',
                'newsletter_text' => 'One email at the start of each month: lessons from our operations, the customs and transport rules that have changed, and what to prepare before peak season. No sales pitch, unsubscribe at any time.',
            ],
        ],
    ],
    'careers' => [
        'title' => ['id' => 'Karier', 'en' => 'Careers'],
        'subtitle' => [
            'id' => 'Bergabunglah dengan tim yang menggerakkan barang ke 34 kota dengan cara yang benar. Anda belajar langsung dari praktisi senior, di kantor, di gudang, dan di pusat kendali.',
            'en' => 'Join a team that moves goods to 34 cities the right way. You learn directly from senior practitioners, in the office, the warehouse and the control tower.',
        ],
        'seo' => [
            'title' => ['id' => 'Karier di Arus | Logistik & Rantai Pasok', 'en' => 'Careers at Arus | Logistics & Supply Chain'],
            'description' => [
                'id' => 'Lowongan supervisor gudang, analis data rantai pasok, staf kepabeanan, dan koordinator armada di Arus. Mentor senior, sertifikasi dibiayai, hub di tiga kota.',
                'en' => 'Openings for warehouse supervisors, supply chain analysts, customs entry writers and fleet coordinators at Arus. Senior mentors, funded certification, three hubs.',
            ],
        ],
        'content' => [
            'id' => [
                'culture' => [
                    'eyebrow' => 'Budaya kerja',
                    'title' => 'Belajar langsung dari praktisi senior, sejak minggu pertama.',
                    'text' => 'Di Arus, staf baru ikut rapat operasional harian, membaca laporan OTIF yang sama dengan direksi, dan menerima umpan balik tertulis dari atasannya. Tim kami cukup kecil untuk mengenal setiap orang dengan nama, dan cukup besar untuk memberi Anda tanggung jawab atas rute dan klien sungguhan.',
                ],
                'benefits' => [
                    [
                        'title' => 'Sertifikasi dibiayai',
                        'text' => 'Kami menanggung biaya pelatihan dan ujian untuk lisensi broker kepabeanan, sertifikasi operator forklift, atau sertifikasi rantai pasok, termasuk waktu belajar sebelum ujian.',
                        'icon' => 'GraduationCap',
                    ],
                    [
                        'title' => 'Mentor senior',
                        'text' => 'Setiap staf baru didampingi satu manajer atau praktisi senior, dengan sesi satu lawan satu setiap bulan.',
                        'icon' => 'Users',
                    ],
                    [
                        'title' => 'Bedah Rabu',
                        'text' => 'Satu jam setiap Rabu untuk membedah satu kejadian nyata, dari kontainer yang tertahan sampai selisih stok, bersama tim lintas hub.',
                        'icon' => 'BookOpen',
                    ],
                    [
                        'title' => 'Tunjangan shift & penugasan',
                        'text' => 'Tunjangan shift malam untuk gudang dan pusat kendali, serta akomodasi dan transportasi untuk penugasan di luar kota, dengan jadwal pulang yang disepakati sejak awal.',
                        'icon' => 'Briefcase',
                    ],
                    [
                        'title' => 'Asuransi kesehatan keluarga',
                        'text' => 'Asuransi kesehatan, gigi, dan mata untuk Anda, pasangan, dan anak, ditambah program pensiun 401(k) dengan kontribusi perusahaan.',
                        'icon' => 'HeartPulse',
                    ],
                    [
                        'title' => 'Keselamatan kerja penuh',
                        'text' => 'Alat pelindung diri bersertifikat disediakan perusahaan, jam mengemudi dibatasi, dan asuransi kecelakaan kerja berlaku untuk setiap orang di gudang dan armada.',
                        'icon' => 'ShieldCheck',
                    ],
                ],
                'values_title' => 'Nilai yang kami pegang setiap hari',
                'openings_title' => 'Lowongan terbuka',
                'empty_text' => 'Saat ini belum ada posisi terbuka. Kirim CV Anda ke careers@aruslogistics.example; kami menyimpannya selama 12 bulan dan menghubungi Anda saat ada peran yang cocok.',
                'process' => [
                    [
                        'title' => 'Kirim lamaran',
                        'text' => 'Isi formulir dan unggah CV Anda. Tim kami membaca setiap lamaran dan membalas dalam 5 hari kerja.',
                    ],
                    [
                        'title' => 'Studi kasus',
                        'text' => 'Anda menerima satu soal operasional sederhana, misalnya menyusun rencana muat atau membaca laporan OTIF, untuk dikerjakan dalam 3 hari. Kami menilai cara berpikir, bukan hafalan.',
                    ],
                    [
                        'title' => 'Wawancara & kunjungan hub',
                        'text' => 'Diskusi 60 menit dengan calon atasan dan direktur terkait, dilanjutkan kunjungan singkat ke gudang atau pusat kendali kami.',
                    ],
                    [
                        'title' => 'Penawaran',
                        'text' => 'Keputusan disampaikan paling lambat satu minggu setelah wawancara, lengkap dengan rincian paket dan tanggal mulai.',
                    ],
                ],
            ],
            'en' => [
                'culture' => [
                    'eyebrow' => 'How we work',
                    'title' => 'Learn directly from senior practitioners, from your first week.',
                    'text' => 'At Arus, new joiners sit in on the daily operations meeting, read the same OTIF reports as the board and receive written feedback from their manager. The team is small enough to know everyone by name, and big enough to give you real lanes and real clients to look after.',
                ],
                'benefits' => [
                    [
                        'title' => 'Funded certification',
                        'text' => 'We cover training and exam fees for the customs broker license, forklift operator certification or supply chain credentials such as CSCP, plus study time before exams.',
                        'icon' => 'GraduationCap',
                    ],
                    [
                        'title' => 'A senior mentor',
                        'text' => 'Every new joiner is paired with a manager or senior practitioner, with a one-on-one session every month.',
                        'icon' => 'Users',
                    ],
                    [
                        'title' => 'Wednesday debriefs',
                        'text' => 'One hour every Wednesday to take apart a real incident, from a container held at port to a stock discrepancy, with colleagues from every hub.',
                        'icon' => 'BookOpen',
                    ],
                    [
                        'title' => 'Shift & posting allowances',
                        'text' => 'Night shift allowances for warehouse and control tower teams, plus accommodation and travel for out-of-town postings, with regular trips home agreed from the start.',
                        'icon' => 'Briefcase',
                    ],
                    [
                        'title' => 'Family health coverage',
                        'text' => 'Medical, dental and vision coverage for you, your partner and your children, plus a 401(k) plan with company match.',
                        'icon' => 'HeartPulse',
                    ],
                    [
                        'title' => 'Full protection at work',
                        'text' => 'Certified personal protective equipment provided by the company, capped driving hours, and accident insurance for everyone in our warehouses and fleet.',
                        'icon' => 'ShieldCheck',
                    ],
                ],
                'values_title' => 'The values we work by every day',
                'openings_title' => 'Open roles',
                'empty_text' => 'There are no open roles right now. Send your resume to careers@aruslogistics.example; we keep it on file for 12 months and will get in touch when a suitable role opens.',
                'process' => [
                    [
                        'title' => 'Apply',
                        'text' => 'Fill in the form and upload your resume. We read every application and reply within 5 business days.',
                    ],
                    [
                        'title' => 'Case exercise',
                        'text' => 'You receive a short operational problem, such as building a load plan or reading an OTIF report, to complete within 3 days. We assess how you think, not what you have memorized.',
                    ],
                    [
                        'title' => 'Interview & hub visit',
                        'text' => 'A 60-minute conversation with your future manager and the relevant director, followed by a short visit to one of our warehouses or our control tower.',
                    ],
                    [
                        'title' => 'Offer',
                        'text' => 'You hear our decision within a week of the interview, with full package details and a start date.',
                    ],
                ],
            ],
        ],
    ],
    'contact' => [
        'title' => ['id' => 'Kontak', 'en' => 'Contact'],
        'subtitle' => [
            'id' => 'Ceritakan rute, volume, dan jenis barang Anda dalam beberapa kalimat. Manajer akun yang relevan akan menghubungi Anda dalam satu hari kerja.',
            'en' => 'Tell us about your lanes, volumes and cargo in a few sentences. The right account manager will contact you within one business day.',
        ],
        'seo' => [
            'title' => ['id' => 'Kontak Arus | Minta Penawaran Tarif Logistik', 'en' => 'Contact Arus | Get a Logistics Rate Quote'],
            'description' => [
                'id' => 'Minta penawaran tarif dari Arus lewat formulir atau telepon. Hub di Atlanta, Los Angeles, dan Dallas, pusat kendali 24/7. Balasan dalam satu hari kerja.',
                'en' => 'Request a rate quote from Arus online or by phone. Hubs in Atlanta, Los Angeles and Dallas, with a 24/7 control tower. Replies within one business day.',
            ],
        ],
        'content' => [
            'id' => [
                'form_title' => 'Ceritakan kebutuhan pengiriman Anda',
                'form_text' => 'Tiga langkah singkat, sekitar dua menit. Data volume rinci, daftar SKU, atau dokumen impor belum perlu dilampirkan di tahap ini; kami akan memintanya melalui jalur yang aman setelah kebutuhan Anda jelas.',
                'response_promise' => 'Kami membalas dalam 1×24 jam kerja',
                'branches_title' => 'Kantor & hub kami',
                'thank_you_title' => 'Terima kasih. Pesan Anda sudah kami terima.',
                'thank_you_text' => 'Salinan ringkasan permintaan Anda telah dikirim ke email Anda. Jika ada yang mendesak, misalnya kontainer yang tertahan di pelabuhan atau kiriman yang harus berangkat besok, telepon kami langsung di +1 (404) 555-0126.',
                'thank_you_next' => [
                    'Manajer akun yang relevan membaca kebutuhan Anda dan menghubungi Anda dalam 1×24 jam kerja.',
                    'Kami menjadwalkan sesi pemetaan kebutuhan, secara daring atau di gudang Anda, pada waktu yang Anda pilih.',
                    'Setelah itu, Anda menerima usulan tarif per rute, SLA, dan rencana onboarding, tanpa kewajiban apa pun.',
                ],
            ],
            'en' => [
                'form_title' => 'Tell us about your shipments',
                'form_text' => 'Three short steps, about two minutes. There is no need to attach detailed volume data, SKU lists or import documents at this stage; once we understand your needs, we will request them through a secure channel.',
                'response_promise' => 'We reply within one business day',
                'branches_title' => 'Our offices & hubs',
                'thank_you_title' => 'Thank you. We have received your message.',
                'thank_you_text' => 'A copy of your request summary is on its way to your inbox. If something is urgent, such as a container held at port or a shipment that has to leave tomorrow, call us directly at +1 (404) 555-0126.',
                'thank_you_next' => [
                    'The relevant account manager reads your request and contacts you within one business day.',
                    'We book a requirements mapping session, online or at your warehouse, at a time that suits you.',
                    'You then receive a proposed rate per lane, SLA and onboarding plan, with no obligation.',
                ],
            ],
        ],
    ],
    'privacy' => [
        'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy'],
        'subtitle' => [
            'id' => 'Cara kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda sesuai hukum privasi yang berlaku, termasuk undang-undang privasi negara bagian di Amerika Serikat.',
            'en' => 'How we collect, use and protect your personal data in line with applicable privacy laws, including US state privacy laws.',
        ],
        'seo' => [
            'title' => ['id' => 'Kebijakan Privasi | Arus Logistics', 'en' => 'Privacy Policy | Arus Logistics'],
            'description' => [
                'id' => 'Kebijakan privasi Arus Logistics, Inc.: data yang kami kumpulkan, pelacakan kiriman, cookie dan analitik, dasar pemrosesan, retensi, serta hak privasi Anda.',
                'en' => 'Arus Logistics, Inc. privacy policy: the data we collect, shipment tracking, cookies and analytics, reasons for processing, retention, and your privacy rights.',
            ],
        ],
        'content' => [
            'id' => [
                'body' => '<p><strong>Terakhir diperbarui: 1 Desember 2026.</strong></p>'
                    .'<p>Kebijakan ini menjelaskan bagaimana Arus Logistics, Inc. ("Arus", "kami") memproses data pribadi Anda saat Anda mengunjungi situs ini, meminta penawaran tarif, mengirim atau menerima barang melalui layanan kami, mengunjungi gudang kami, atau melamar pekerjaan. Kami menentukan bagaimana data itu digunakan, sehingga kami bertindak sebagai pengendali data (atau "business" menurut sebagian undang-undang negara bagian di Amerika Serikat). Untuk data penerima barang yang kami terima dari klien, kami dapat bertindak sebagai penyedia layanan atau pemroses data atas instruksi klien tersebut.</p>'
                    .'<h2>1. Data yang kami kumpulkan</h2>'
                    .'<h3>Data yang Anda berikan</h3>'
                    .'<ul>'
                    .'<li><strong>Formulir permintaan penawaran:</strong> nama, email, nomor telepon, nama perusahaan, jabatan, ukuran perusahaan, jenis kebutuhan logistik, layanan yang diminati, perkiraan biaya logistik per bulan dan jadwal, serta pesan Anda, termasuk keterangan umum tentang rute dan volume.</li>'
                    .'<li><strong>Data pengiriman:</strong> nama, alamat, dan nomor telepon pengirim dan penerima (consignee), isi dan nilai barang yang dideklarasikan, serta dokumen pengiriman seperti surat jalan, packing list, dan bill of lading.</li>'
                    .'<li><strong>Data kepabeanan:</strong> data importir atau eksportir, nomor identifikasi pajak perusahaan, invoice, dan dokumen pabean lain yang diperlukan untuk mengurus kepabeanan atas nama klien sebagai broker kepabeanan berlisensi.</li>'
                    .'<li><strong>Bukti terima (e-POD):</strong> nama penerima, tanda tangan atau foto serah terima, serta waktu dan lokasi penerimaan barang.</li>'
                    .'<li><strong>Kunjungan gudang dan hub:</strong> nama, instansi, nomor kendaraan, foto kartu identitas bila diwajibkan pengelola lokasi, dan data induksi keselamatan ketika Anda, pengemudi, atau tamu Anda memasuki gudang kami. Area gudang dipantau CCTV untuk keamanan barang dan orang.</li>'
                    .'<li><strong>Lamaran kerja:</strong> nama, kontak, profil LinkedIn, portofolio, surat lamaran, dan CV beserta riwayat pendidikan, sertifikat kompetensi, SIM, dan pekerjaan di dalamnya.</li>'
                    .'<li><strong>Buletin:</strong> alamat email dan preferensi bahasa.</li>'
                    .'</ul>'
                    .'<p>Mohon tidak mengirim nomor identitas, data keuangan, atau dokumen pabean melalui formulir situs. Dokumen semacam itu kami minta melalui jalur aman bila memang diperlukan.</p>'
                    .'<h3>Data yang terkumpul otomatis</h3>'
                    .'<p>Alamat IP, jenis peramban dan perangkat, halaman yang dikunjungi, halaman perujuk, parameter kampanye (UTM), serta waktu kunjungan. Data ini kami gunakan untuk keamanan, pencegahan penyalahgunaan formulir, dan, jika Anda setuju, analitik.</p>'
                    .'<h3>Data pelacakan armada</h3>'
                    .'<p>Kendaraan kami dilengkapi GPS. Data lokasi dan waktu perjalanan digunakan untuk menampilkan status kiriman kepada klien, merencanakan rute, dan memantau keselamatan pengemudi, termasuk batas jam mengemudi. Data ini terkait dengan kendaraan dan pengemudi kami, bukan dengan penerima barang.</p>'
                    .'<h2>2. Cookie dan analitik</h2>'
                    .'<p>Kami menggunakan dua jenis cookie:</p>'
                    .'<ul>'
                    .'<li><strong>Cookie esensial</strong> untuk sesi, keamanan formulir, dan pilihan bahasa. Cookie ini diperlukan agar situs berfungsi dan selalu aktif.</li>'
                    .'<li><strong>Cookie analitik dan pemasaran</strong>, yaitu Google Analytics 4 dan Meta Pixel. Keduanya <strong>hanya dimuat setelah Anda memberikan persetujuan</strong> melalui banner cookie.</li>'
                    .'</ul>'
                    .'<p>Anda dapat menarik persetujuan kapan saja melalui tautan "Pengaturan cookie" di bagian bawah setiap halaman. Penarikan persetujuan tidak memengaruhi keabsahan pemrosesan yang telah dilakukan sebelumnya.</p>'
                    .'<h2>3. Tujuan dan dasar pemrosesan</h2>'
                    .'<ul>'
                    .'<li><strong>Menjawab permintaan penawaran dan menyusun usulan tarif:</strong> berdasarkan persetujuan Anda dan langkah yang Anda minta sebelum perjanjian.</li>'
                    .'<li><strong>Mengangkut, menyimpan, dan mengantarkan barang, termasuk pelacakan dan bukti terima:</strong> berdasarkan pemenuhan kewajiban perjanjian dengan klien.</li>'
                    .'<li><strong>Mengurus kepabeanan sebagai broker berlisensi:</strong> berdasarkan pemenuhan kewajiban perjanjian dan kewajiban hukum di bidang kepabeanan.</li>'
                    .'<li><strong>Mengelola akses dan keselamatan di gudang, hub, dan armada:</strong> berdasarkan kewajiban hukum di bidang keselamatan kerja dan kepentingan yang sah.</li>'
                    .'<li><strong>Proses rekrutmen:</strong> berdasarkan persetujuan Anda dan langkah sebelum perjanjian kerja.</li>'
                    .'<li><strong>Mengirim buletin:</strong> berdasarkan persetujuan Anda, yang dapat ditarik melalui tautan berhenti berlangganan.</li>'
                    .'<li><strong>Analitik dan pengukuran iklan:</strong> berdasarkan persetujuan Anda melalui banner cookie.</li>'
                    .'<li><strong>Keamanan situs, gudang, dan pencegahan penipuan:</strong> berdasarkan kepentingan yang sah.</li>'
                    .'<li><strong>Kepatuhan pada peraturan perundang-undangan</strong>, termasuk kewajiban penyimpanan dokumen pengangkutan dan pabean: berdasarkan kewajiban hukum.</li>'
                    .'</ul>'
                    .'<h2>4. Berapa lama data disimpan</h2>'
                    .'<ul>'
                    .'<li>Data permintaan penawaran yang tidak berlanjut menjadi kontrak: 24 bulan sejak komunikasi terakhir.</li>'
                    .'<li>Data pengiriman dan bukti terima: selama masa kontrak dan paling lama 5 tahun setelahnya untuk keperluan klaim dan audit, kecuali klien menetapkan jangka waktu yang lebih singkat.</li>'
                    .'<li>Dokumen kepabeanan: selama jangka waktu yang diwajibkan peraturan kepabeanan, umumnya lima tahun sejak tanggal pengajuan dokumen impor.</li>'
                    .'<li>Data kunjungan gudang dan rekaman CCTV: data kunjungan 12 bulan dan rekaman CCTV 90 hari, kecuali diperlukan lebih lama untuk penyelidikan insiden atau klaim.</li>'
                    .'<li>Data lamaran kerja: 12 bulan sejak proses seleksi selesai, kecuali Anda setuju disimpan lebih lama untuk peluang berikutnya.</li>'
                    .'<li>Data analitik: paling lama 14 bulan, sesuai pengaturan retensi pada alat analitik.</li>'
                    .'</ul>'
                    .'<p>Setelah masa retensi berakhir, data dihapus atau dianonimkan.</p>'
                    .'<h2>5. Dengan siapa data dibagikan</h2>'
                    .'<p>Kami <strong>tidak menjual</strong> data pribadi Anda. Data hanya dibagikan kepada:</p>'
                    .'<ul>'
                    .'<li>Prosesor data yang membantu operasional kami, seperti penyedia hosting, layanan email, sistem pengelolaan pelanggan, serta sistem pelacakan dan manajemen gudang, di bawah perjanjian tertulis yang mewajibkan kerahasiaan dan keamanan.</li>'
                    .'<li>Mitra pengangkutan seperti perusahaan pelayaran, maskapai kargo, dan mitra armada, sebatas data yang diperlukan untuk mengangkut dan mengantarkan barang.</li>'
                    .'<li>Otoritas bea cukai (U.S. Customs and Border Protection) serta instansi terkait lainnya, untuk keperluan kepabeanan dan perizinan barang.</li>'
                    .'<li>Google dan Meta, khusus untuk data analitik dan hanya jika Anda telah memberi persetujuan.</li>'
                    .'<li>Instansi pemerintah atau aparat penegak hukum, apabila diwajibkan oleh peraturan perundang-undangan.</li>'
                    .'</ul>'
                    .'<p>Kami beroperasi di Amerika Serikat, dan sebagian penyedia layanan dapat menyimpan data di negara lain. Bila data dipindahkan lintas negara, kami menerapkan perlindungan kontraktual dan teknis yang diwajibkan hukum yang berlaku.</p>'
                    .'<h2>6. Hak privasi Anda</h2>'
                    .'<p>Tergantung tempat tinggal Anda, Anda dapat memiliki hak untuk:</p>'
                    .'<ul>'
                    .'<li>memperoleh informasi tentang pemrosesan data dan mengakses salinan data Anda;</li>'
                    .'<li>memperbarui atau memperbaiki data yang keliru atau tidak lengkap;</li>'
                    .'<li>meminta penghapusan data Anda, dengan pengecualian yang diatur hukum;</li>'
                    .'<li>menarik kembali persetujuan yang telah diberikan;</li>'
                    .'<li>menolak penggunaan data Anda untuk iklan bertarget;</li>'
                    .'<li>menolak keputusan penting yang hanya didasarkan pada pemrosesan otomatis;</li>'
                    .'<li>memperoleh dan menggunakan data Anda dalam format yang umum dan dapat dibaca sistem;</li>'
                    .'<li>menggunakan hak-hak ini tanpa diperlakukan berbeda, dan mengajukan banding bila permintaan Anda ditolak.</li>'
                    .'</ul>'
                    .'<p>Jika Anda adalah penerima barang dan data Anda kami terima dari pengirim, kami dapat meneruskan permintaan Anda kepada klien yang bersangkutan sebagai pengendali data. Ajukan permintaan ke alamat di bagian 8. Kami akan memverifikasi identitas Anda dan menanggapi dalam jangka waktu yang ditetapkan hukum yang berlaku, umumnya 45 hari.</p>'
                    .'<h2>7. Keamanan data</h2>'
                    .'<p>Langkah pengamanan kami meliputi enkripsi saat transmisi dan penyimpanan, kontrol akses berbasis peran, autentikasi dua faktor untuk panel admin dan dasbor klien, pencatatan aktivitas, pemisahan data antarklien di sistem pelacakan dan gudang, serta perjanjian kerahasiaan bagi seluruh karyawan dan mitra armada.</p>'
                    .'<p>Jika terjadi pelanggaran keamanan yang memengaruhi data pribadi Anda, kami akan memberi tahu Anda dan otoritas terkait tanpa penundaan yang tidak wajar, sesuai hukum yang berlaku.</p>'
                    .'<h2>8. Hubungi kami</h2>'
                    .'<p>Pertanyaan atau permintaan terkait data pribadi dapat dikirim kepada tim privasi kami melalui <a href="mailto:privacy@aruslogistics.example">privacy@aruslogistics.example</a> atau dengan surat ke Kantor Pusat Atlanta (alamat lengkap tersedia di halaman <a href="/id/kontak">Kontak</a>).</p>'
                    .'<h2>9. Perubahan kebijakan</h2>'
                    .'<p>Kami dapat memperbarui kebijakan ini mengikuti perubahan regulasi atau layanan. Tanggal pembaruan selalu tercantum di bagian atas halaman. Untuk perubahan yang material, kami akan memberi tahu melalui situs ini atau email bila Anda berlangganan buletin.</p>',
            ],
            'en' => [
                'body' => '<p><strong>Last updated: December 1, 2026.</strong></p>'
                    .'<p>This policy explains how Arus Logistics, Inc. ("Arus", "we") processes your personal data when you visit this website, request a rate quote, send or receive goods through our services, visit one of our warehouses or apply for a job. We decide how that data is used, so we act as the data controller (or the "business" under some US state laws). For consignee data we receive from our clients, we may act as a service provider or processor on those clients\' instructions.</p>'
                    .'<h2>1. The data we collect</h2>'
                    .'<h3>Data you give us</h3>'
                    .'<ul>'
                    .'<li><strong>Rate quote requests:</strong> name, email, phone number, company name, job title, company size, the type of logistics need, the service you are interested in, indicative monthly logistics spend and timeline, and your message, including general details about your lanes and volumes.</li>'
                    .'<li><strong>Shipment data:</strong> names, addresses and phone numbers of shippers and consignees, declared contents and value of goods, and shipping documents such as delivery receipts, packing lists and bills of lading.</li>'
                    .'<li><strong>Customs data:</strong> importer or exporter details, company tax ID, invoices and other customs documents needed to clear goods on our clients\' behalf as a licensed customs broker.</li>'
                    .'<li><strong>Proof of delivery (e-POD):</strong> the recipient\'s name, signature or handover photo, and the time and place of delivery.</li>'
                    .'<li><strong>Warehouse and hub visits:</strong> name, organization, vehicle registration, a copy of your photo ID where the site operator requires it, and safety induction records when you, your drivers or your guests enter our warehouses. Warehouse areas are monitored by CCTV to keep goods and people safe.</li>'
                    .'<li><strong>Job applications:</strong> name, contact details, LinkedIn profile, portfolio, cover letter and resume, including the education, competency certificates, driving licenses and employment history it contains.</li>'
                    .'<li><strong>Newsletter:</strong> email address and language preference.</li>'
                    .'</ul>'
                    .'<p>Please do not send identity numbers, financial data or customs documents through the website forms. We will request such documents through a secure channel where they are genuinely needed.</p>'
                    .'<h3>Data collected automatically</h3>'
                    .'<p>IP address, browser and device type, pages visited, referring page, campaign parameters (UTM) and time of visit. We use this data for security, to prevent form abuse and, if you consent, for analytics.</p>'
                    .'<h3>Fleet tracking data</h3>'
                    .'<p>Our vehicles are fitted with GPS. Location and journey times are used to show shipment status to clients, plan routes and monitor driver safety, including driving hour limits. This data relates to our vehicles and drivers, not to consignees.</p>'
                    .'<h2>2. Cookies and analytics</h2>'
                    .'<p>We use two types of cookie:</p>'
                    .'<ul>'
                    .'<li><strong>Essential cookies</strong> for sessions, form security and your language choice. These are needed for the site to work and are always on.</li>'
                    .'<li><strong>Analytics and marketing cookies</strong>, namely Google Analytics 4 and Meta Pixel. Both are <strong>loaded only after you give consent</strong> through the cookie banner.</li>'
                    .'</ul>'
                    .'<p>You can withdraw consent at any time via the "Cookie settings" link at the bottom of every page. Withdrawing consent does not affect the lawfulness of processing carried out before you withdrew it.</p>'
                    .'<h2>3. Why we process data, and on what basis</h2>'
                    .'<ul>'
                    .'<li><strong>Responding to quote requests and preparing rate proposals:</strong> your consent and steps you ask us to take before entering into a contract.</li>'
                    .'<li><strong>Transporting, storing and delivering goods, including tracking and proof of delivery:</strong> performance of our contract with the client.</li>'
                    .'<li><strong>Customs clearance as a licensed customs broker:</strong> performance of a contract and our legal obligations under customs law.</li>'
                    .'<li><strong>Managing access and safety at warehouses, hubs and across our fleet:</strong> our legal obligations on workplace safety, and our legitimate interests.</li>'
                    .'<li><strong>Recruitment:</strong> your consent and steps taken before an employment contract.</li>'
                    .'<li><strong>Sending our newsletter:</strong> your consent, which you can withdraw through the unsubscribe link.</li>'
                    .'<li><strong>Analytics and advertising measurement:</strong> your consent via the cookie banner.</li>'
                    .'<li><strong>Website and warehouse security and fraud prevention:</strong> our legitimate interests.</li>'
                    .'<li><strong>Compliance with the law</strong>, including retention duties for transport and customs documents: legal obligation.</li>'
                    .'</ul>'
                    .'<h2>4. How long we keep data</h2>'
                    .'<ul>'
                    .'<li>Quote requests that do not lead to a contract: 24 months from our last contact.</li>'
                    .'<li>Shipment data and proof of delivery: for the contract term and up to 5 years afterwards for claims and audits, unless the client sets a shorter period.</li>'
                    .'<li>Customs documents: for the period required by customs regulations, generally five years from the date of entry.</li>'
                    .'<li>Warehouse visit records and CCTV footage: visit records for 12 months and CCTV footage for 90 days, unless needed for longer to investigate an incident or claim.</li>'
                    .'<li>Job applications: 12 months after the selection process ends, unless you agree to a longer period for future openings.</li>'
                    .'<li>Analytics data: no more than 14 months, in line with the retention settings of our analytics tools.</li>'
                    .'</ul>'
                    .'<p>When the retention period ends, data is deleted or anonymized.</p>'
                    .'<h2>5. Who we share data with</h2>'
                    .'<p>We <strong>never sell</strong> your personal data. We share it only with:</p>'
                    .'<ul>'
                    .'<li>Data processors that support our operations, such as hosting, email, customer relationship management, tracking and warehouse management system providers, under written agreements that require confidentiality and security.</li>'
                    .'<li>Transport partners such as shipping lines, cargo airlines and fleet partners, only as far as needed to move and deliver the goods.</li>'
                    .'<li>U.S. Customs and Border Protection and other relevant agencies, for customs clearance and goods permits.</li>'
                    .'<li>Google and Meta, for analytics data only and only where you have consented.</li>'
                    .'<li>Government bodies or law enforcement authorities, where the law requires it.</li>'
                    .'</ul>'
                    .'<p>We operate in the United States, and some service providers may store data in other countries. When data moves across borders, we put in place the contractual and technical safeguards that applicable law requires.</p>'
                    .'<h2>6. Your privacy rights</h2>'
                    .'<p>Depending on where you live, you may have the right to:</p>'
                    .'<ul>'
                    .'<li>be informed about how your data is processed and obtain a copy of it;</li>'
                    .'<li>update or correct data that is inaccurate or incomplete;</li>'
                    .'<li>ask us to delete your data, subject to exceptions set by law;</li>'
                    .'<li>withdraw consent you have given;</li>'
                    .'<li>opt out of the use of your data for targeted advertising;</li>'
                    .'<li>opt out of significant decisions based solely on automated processing;</li>'
                    .'<li>obtain and reuse your data in a common, machine-readable format;</li>'
                    .'<li>use these rights without being treated differently, and appeal if we decline your request.</li>'
                    .'</ul>'
                    .'<p>If you are a consignee and we received your data from the shipper, we may pass your request on to that client as the data controller. Send your request to the address in section 8. We will verify your identity and respond within the time limits set by applicable law, usually 45 days.</p>'
                    .'<h2>7. Security</h2>'
                    .'<p>Our safeguards include encryption in transit and at rest, role-based access control, two-factor authentication for the admin panel and client dashboard, activity logging, separation of each client\'s data in our tracking and warehouse systems, and confidentiality agreements for every employee and fleet partner.</p>'
                    .'<p>If a security breach affects your personal data, we will notify you and the relevant authorities without unreasonable delay, as applicable law requires.</p>'
                    .'<h2>8. Contact us</h2>'
                    .'<p>Questions or requests about your personal data can be sent to our privacy team at <a href="mailto:privacy@aruslogistics.example">privacy@aruslogistics.example</a> or by post to our Atlanta Head Office (full address on our <a href="/contact">Contact</a> page).</p>'
                    .'<h2>9. Changes to this policy</h2>'
                    .'<p>We may update this policy as regulations or our services change. The date of the latest update always appears at the top of this page. For material changes, we will give notice on this website, or by email if you subscribe to our newsletter.</p>',
            ],
        ],
    ],
];
