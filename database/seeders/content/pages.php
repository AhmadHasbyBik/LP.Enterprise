<?php

/*
 * Konten halaman statis (pages). Setiap halaman memiliki title, subtitle, seo,
 * dan content per bahasa dengan struktur kunci yang identik untuk 'id' dan 'en'.
 * Semua angka, tahun, dan fakta perusahaan bersifat contoh (fiktif).
 */

return [

    'home' => [
        'title' => ['id' => 'Beranda', 'en' => 'Home'],
        'subtitle' => [
            'id' => 'Kontraktor rancang-bangun untuk pemilik pabrik dan gedung yang tidak mau menebak: biaya terkunci sejak desain, jadwal diukur mingguan, K3 tanpa kompromi.',
            'en' => 'A design-build contractor for factory and building owners who would rather not guess: costs locked in at design, progress measured weekly, no compromise on safety.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Rangka — Kontraktor Rancang-Bangun Pabrik, Gudang & Gedung',
                'en' => 'Rangka — Design & Build Contractor for Factories and Offices',
            ],
            'description' => [
                'id' => 'Kontraktor umum dan rancang-bangun untuk pabrik, gudang, cold storage, dan gedung komersial. 140+ proyek sejak 2009, biaya terkunci sejak desain.',
                'en' => 'General contractor and design-build firm for factories, warehouses, cold storage and offices. 140+ projects since 2009, with costs locked in at design.',
            ],
        ],
        'content' => [
            'id' => [
                'hero' => [
                    'eyebrow' => 'Kontraktor rancang-bangun industri & komersial',
                    'headline' => ['Dibangun tepat,', 'diserahkan tuntas.'],
                    // GANTI: jumlah proyek selesai
                    'lead' => 'Kami merancang dan membangun pabrik, gudang, dan gedung komersial, dengan lebih dari 140 proyek selesai sejak 2009. Satu kontrak, satu manajer proyek, dan harga yang dikunci sebelum alat berat masuk lokasi.',
                    'primary_cta' => 'Jadwalkan survei lokasi',
                    'secondary_cta' => 'Lihat studi kasus',
                ],
                'intro' => [
                    'eyebrow' => 'Mengapa Rangka',
                    'title' => 'Bangunan Anda adalah aset produksi. Setiap minggu keterlambatan berarti mesin yang belum bisa berputar.',
                    'text' => 'Rangka dibangun untuk pemilik pabrik dan gedung yang lelah menebak: gambar yang berubah di tengah jalan, anggaran yang terus membengkak, dan laporan progres yang hanya berisi foto. Kami mengunci biaya sejak desain, mengukur jadwal setiap minggu, dan membuka angkanya apa adanya.',
                ],
                'value_props' => [
                    [
                        'title' => 'Biaya terkunci sejak desain',
                        'text' => 'Harga disepakati dari gambar dan volume yang terukur, bukan perkiraan kasar. Jika ada perubahan, Anda melihat dampak biaya dan jadwalnya secara tertulis sebelum pekerjaan dimulai.',
                    ],
                    [
                        'title' => 'Jadwal diukur mingguan',
                        'text' => 'Setiap Senin Anda menerima kurva-S terbaru, yaitu grafik progres rencana lawan realisasi, beserta item kritis dan langkah pemulihan bila ada yang tertinggal.',
                    ],
                    [
                        'title' => 'K3 tanpa kompromi',
                        'text' => 'Pekerjaan dihentikan bila kondisinya tidak aman, seketat apa pun jadwalnya. Begitulah kami mencatat 9,8 juta jam kerja tanpa kecelakaan hilang waktu.',
                    ],
                ],
                'stats' => [
                    // GANTI: statistik contoh
                    ['value' => 140, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => 'proyek selesai sejak 2009'],
                    // GANTI: statistik contoh
                    ['value' => 2.1, 'prefix' => '', 'suffix' => ' juta m²', 'decimals' => 1, 'label' => 'area bangunan terbangun'],
                    // GANTI: statistik contoh
                    ['value' => 9.8, 'prefix' => '', 'suffix' => ' juta', 'decimals' => 1, 'label' => 'jam kerja tanpa kecelakaan hilang waktu (LTI)'],
                    // GANTI: statistik contoh
                    ['value' => 94, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => 'proyek diserahkan sesuai jadwal kontrak'],
                ],
                'process' => [
                    'eyebrow' => 'Cara kami bekerja',
                    'title' => 'Empat tahap. Satu kontrak.',
                    'steps' => [
                        [
                            'title' => 'Survei',
                            'text' => 'Dalam dua minggu pertama kami meninjau lokasi, data tanah, dan kebutuhan produksi Anda. Hasilnya studi kelayakan dengan estimasi biaya, jadwal induk, dan risiko lahan yang tertulis jelas.',
                        ],
                        [
                            'title' => 'Rancang',
                            'text' => 'Arsitek serta insinyur struktur dan MEP kami menyusun desain bersama tim estimasi. Setiap revisi gambar langsung dihitung dampak biayanya, sehingga harga terkunci saat desain disetujui.',
                        ],
                        [
                            'title' => 'Bangun',
                            'text' => 'Manajer proyek memimpin pekerjaan di lapangan dengan laporan kurva-S mingguan dan inspeksi K3 harian. Pembesian dan sambungan baja diperiksa sebelum pekerjaan berikutnya dimulai.',
                        ],
                        [
                            'title' => 'Serahkan',
                            'text' => 'Uji fungsi, gambar terbangun (as-built), manual operasi, dan pelatihan tim Anda. Kami tetap bertanggung jawab selama masa pemeliharaan, umumnya 6–12 bulan setelah serah terima.',
                        ],
                    ],
                ],
                'cases' => [
                    'eyebrow' => 'Studi kasus',
                    'title' => 'Hasil yang bisa diukur.',
                    'text' => 'Luas bangunan, durasi, deviasi biaya, dan jam kerja aman. Setiap proyek kami sajikan dengan angka dan pelajaran yang bisa Anda pakai untuk proyek berikutnya.',
                ],
                'services' => [
                    'eyebrow' => 'Layanan',
                    'title' => 'Enam layanan. Satu penanggung jawab.',
                    'text' => 'Dari studi kelayakan sampai masa pemeliharaan, desain dan konstruksi ditangani satu tim. Anda tidak perlu menjadi penengah antara perencana dan kontraktor.',
                ],
                'clients' => [
                    'eyebrow' => 'Dipercaya oleh',
                ],
                'testimonials' => [
                    'eyebrow' => 'Kata klien',
                    'title' => 'Dari mereka yang menerima kunci bangunannya.',
                ],
                'insights' => [
                    'eyebrow' => 'Wawasan',
                    'title' => 'Catatan lapangan untuk pemilik proyek, ditulis dengan jelas.',
                ],
                'cta' => [
                    'eyebrow' => 'Mulai dari satu kunjungan',
                    'title' => 'Ceritakan rencana bangunan Anda. Kami jawab dalam satu hari kerja.',
                    'text' => 'Survei lokasi awal tanpa biaya bersama manajer proyek senior dan estimator kami. Anda mendapat gambaran biaya, jadwal, dan risiko lahan sebelum mengambil keputusan.',
                    'button' => 'Jadwalkan survei lokasi',
                    'whatsapp' => 'Bicara di WhatsApp',
                ],
            ],
            'en' => [
                'hero' => [
                    'eyebrow' => 'Design-build for industrial & commercial projects',
                    'headline' => ['Built right.', 'Handed over complete.'],
                    // GANTI: completed project count
                    'lead' => 'We design and build factories, warehouses and commercial buildings, with more than 140 projects delivered since 2009. One contract, one project manager, and a price locked in before the first excavator reaches site.',
                    'primary_cta' => 'Book a site survey',
                    'secondary_cta' => 'See our case studies',
                ],
                'intro' => [
                    'eyebrow' => 'Why Rangka',
                    'title' => 'Your building is a production asset. Every week of delay is a week your lines are not running.',
                    'text' => 'Rangka was built for factory and building owners who are tired of guessing: drawings that change mid-build, budgets that keep creeping up and progress reports that are nothing but photos. We lock in costs at design, measure the schedule every week and show you the numbers as they are.',
                ],
                'value_props' => [
                    [
                        'title' => 'Costs locked in at design',
                        'text' => 'The price is agreed on measured drawings and quantities, not rough guesses. If anything changes, you see its cost and schedule impact in writing before any work starts.',
                    ],
                    [
                        'title' => 'Progress measured weekly',
                        'text' => 'Every Monday you receive an updated S-curve, the chart of planned against actual progress, along with the critical items and a recovery plan if anything slips.',
                    ],
                    [
                        'title' => 'No compromise on safety',
                        'text' => 'Work stops when conditions are unsafe, however tight the schedule. That is how we have logged 9.8 million work hours without a lost-time injury.',
                    ],
                ],
                'stats' => [
                    // GANTI: sample statistic
                    ['value' => 140, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => 'projects completed since 2009'],
                    // GANTI: sample statistic
                    ['value' => 2.1, 'prefix' => '', 'suffix' => ' million m²', 'decimals' => 1, 'label' => 'of floor area built'],
                    // GANTI: sample statistic
                    ['value' => 9.8, 'prefix' => '', 'suffix' => ' million', 'decimals' => 1, 'label' => 'work hours without a lost-time injury (LTI)'],
                    // GANTI: sample statistic
                    ['value' => 94, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => 'of projects handed over on the contract schedule'],
                ],
                'process' => [
                    'eyebrow' => 'How we work',
                    'title' => 'Four stages. One contract.',
                    'steps' => [
                        [
                            'title' => 'Survey',
                            'text' => 'In the first two weeks we walk the site, review the soil data and learn how your operation needs to run. You get a feasibility study with a cost estimate, a master schedule and the site risks set out in writing.',
                        ],
                        [
                            'title' => 'Design',
                            'text' => 'Our architects and structural and MEP engineers develop the design alongside our estimators. Every drawing revision is costed as it happens, so the price is locked in when the design is approved.',
                        ],
                        [
                            'title' => 'Build',
                            'text' => 'A project manager runs the site with a weekly S-curve report and daily safety inspections. Reinforcement and steel connections are checked before the next stage of work begins.',
                        ],
                        [
                            'title' => 'Hand over',
                            'text' => 'Commissioning, as-built drawings, operating manuals and training for your team. We stay responsible through the defects liability period, usually 6–12 months after handover.',
                        ],
                    ],
                ],
                'cases' => [
                    'eyebrow' => 'Case studies',
                    'title' => 'Results you can measure.',
                    'text' => 'Floor area, duration, cost variance and safe work hours. Every project comes with the numbers and the lessons you can take into your next build.',
                ],
                'services' => [
                    'eyebrow' => 'Services',
                    'title' => 'Six services. One party accountable.',
                    'text' => 'From feasibility to the end of the defects liability period, one team handles design and construction. You never have to referee between your designer and your contractor.',
                ],
                'clients' => [
                    'eyebrow' => 'Trusted by',
                ],
                'testimonials' => [
                    'eyebrow' => 'Client voices',
                    'title' => 'From the people who took the keys.',
                ],
                'insights' => [
                    'eyebrow' => 'Insights',
                    'title' => 'Field notes for project owners, written up clearly.',
                ],
                'cta' => [
                    'eyebrow' => 'Start with one site visit',
                    'title' => 'Tell us what you plan to build. We will reply within one working day.',
                    'text' => 'A free initial site survey with a senior project manager and one of our estimators. You get a view of cost, schedule and site risk before you commit to anything.',
                    'button' => 'Book a site survey',
                    'whatsapp' => 'Chat on WhatsApp',
                ],
            ],
        ],
    ],

    'about' => [
        'title' => ['id' => 'Tentang Rangka', 'en' => 'About Rangka'],
        'subtitle' => [
            'id' => 'Didirikan pada 2009 oleh insinyur sipil yang lelah melihat proyek industri molor karena desain dan konstruksi berjalan sendiri-sendiri.',
            'en' => 'Founded in 2009 by a civil engineer tired of watching industrial projects run late because design and construction never talked to each other.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Tentang Rangka — Kontraktor Rancang-Bangun sejak 2009',
                'en' => 'About Rangka — Design & Build Contractor since 2009',
            ],
            'description' => [
                'id' => 'Sejak 2009, Rangka membangun pabrik, gudang, dan gedung dari Jakarta, Surabaya, dan Batam. Kenali cerita, nilai, dan tim di balik setiap proyek.',
                'en' => 'Since 2009, Rangka has built factories, warehouses and offices from Jakarta, Surabaya and Batam. Meet the story, the values and the team behind every project.',
            ],
        ],
        'content' => [
            'id' => [
                'story' => [
                    'eyebrow' => 'Cerita kami',
                    'title' => 'Lahir di lapangan, bukan di ruang rapat.',
                    // GANTI: cerita pendiri bersifat fiktif
                    'body' => '<p>Rangka berdiri di Jakarta Timur pada 2009. Hendarto Wibisono saat itu sudah sembilan tahun menjadi insinyur lapangan di proyek-proyek pabrik sepanjang koridor Bekasi–Karawang. Ia melihat pola yang sama berulang: gambar perencana selesai, kontraktor menawar, lalu di lapangan ditemukan kolom yang berbenturan dengan jalur ducting dan anggaran harus dibuka kembali. Pemilik pabrik membayar selisihnya, dengan uang dan dengan waktu.</p><p>Nama Rangka diambil dari kerangka bangunan: bagian yang tidak lagi terlihat setelah dinding dan atap terpasang, tetapi menentukan apakah semuanya berdiri tegak. Sejak proyek pertama, kami memegang desain dan konstruksi dalam satu kontrak, sehingga satu pihak bertanggung jawab atas gambar, biaya, dan jadwal.</p><p>Hari ini Rangka telah menyelesaikan lebih dari 140 proyek dari kantor Jakarta, Surabaya, dan Batam, dengan total area terbangun 2,1 juta m². Kami menambah kemampuan MEP, infrastruktur kawasan, dan perkuatan struktur, tetapi cara kerjanya tetap sama: biaya dikunci sejak desain, progres dilaporkan setiap minggu, dan pekerjaan baru selesai ketika masa pemeliharaan berakhir.</p>',
                ],
                'vision' => 'Menjadi kontraktor rancang-bangun paling tepercaya di kawasan industri Indonesia pada 2030, diukur dari proyek yang selesai tepat waktu dan pekerja yang pulang dengan selamat.',
                'mission' => [
                    'Mengunci biaya dan jadwal sejak tahap desain, lalu melaporkan realisasinya setiap minggu.',
                    'Menempatkan keselamatan kerja di atas jadwal, di setiap lokasi dan untuk setiap subkontraktor.',
                    'Menyerahkan bangunan lengkap dengan dokumen, pelatihan, dan dukungan pemeliharaan, bukan sekadar kunci.',
                ],
                'values' => [
                    [
                        'title' => 'Presisi',
                        'text' => 'Gambar, volume, dan jadwal diukur, bukan diperkirakan. Angka yang kami sampaikan selalu bisa ditelusuri ke gambar dan hitungannya.',
                    ],
                    [
                        'title' => 'Selamat',
                        'text' => 'K3 di atas jadwal. Siapa pun di lokasi berhak menghentikan pekerjaan yang tidak aman, tanpa harus meminta izin terlebih dahulu.',
                    ],
                    [
                        'title' => 'Terbuka',
                        'text' => 'RAB dan progres kami buka apa adanya, termasuk ketika ada pekerjaan yang tertinggal dan bagaimana kami mengejarnya.',
                    ],
                    [
                        'title' => 'Tuntas',
                        'text' => 'Pekerjaan kami selesai sampai serah terima dan masa pemeliharaan berakhir. Bukan sampai tagihan terakhir dibayar.',
                    ],
                ],
                'milestones' => [
                    // GANTI: seluruh tonggak sejarah bersifat fiktif
                    ['year' => '2009', 'title' => 'Rangka berdiri', 'text' => 'Kantor pertama dibuka di Cakung dengan sembilan orang dan satu proyek gudang 3.200 m² di Bekasi.'],
                    ['year' => '2011', 'title' => 'Kontrak rancang-bangun pertama', 'text' => 'Pabrik komponen 8.500 m² di Karawang diserahkan dua minggu lebih awal dari jadwal kontrak.'],
                    ['year' => '2014', 'title' => 'Tim desain internal', 'text' => 'Larasati Wulandari bergabung dan membangun tim desain struktur dan MEP sendiri, sehingga gambar dan estimasi dikerjakan di bawah satu atap.'],
                    ['year' => '2017', 'title' => 'Kantor Surabaya', 'text' => 'Kantor kedua dibuka untuk melayani kawasan industri di Jawa Timur.'],
                    ['year' => '2019', 'title' => 'ISO 9001, 14001, dan 45001', 'text' => 'Sistem manajemen mutu, lingkungan, serta K3 kami tersertifikasi sebagai satu sistem terintegrasi.'],
                    ['year' => '2022', 'title' => 'Kantor Batam', 'text' => 'Hadir di Kepulauan Riau untuk proyek galangan kapal, manufaktur elektronik, dan pergudangan.'],
                    ['year' => '2026', 'title' => 'Proyek ke-140 dan SMK3 Emas', 'text' => 'Rangka menyerahkan proyek ke-140 dan meraih penilaian SMK3 tingkat Emas.'],
                ],
                'team' => [
                    'eyebrow' => 'Tim kepemimpinan',
                    'title' => 'Orang yang Anda temui di rapat adalah orang yang Anda temui di lokasi.',
                    'text' => 'Insinyur sipil dan struktur, ahli K3, manajer proyek, dan quantity surveyor. Setiap klien mengenal manajer proyeknya dengan nama, dan tahu nomor yang bisa dihubungi.',
                ],
                'recognition' => [
                    'eyebrow' => 'Pengakuan',
                    'title' => 'Sertifikasi, keanggotaan, dan penghargaan.',
                ],
            ],
            'en' => [
                'story' => [
                    'eyebrow' => 'Our story',
                    'title' => 'Born on site, not in a boardroom.',
                    // GANTI: founder story is fictional
                    'body' => '<p>Rangka opened in East Jakarta in 2009. Hendarto Wibisono had by then spent nine years as a site engineer on factory projects along the Bekasi–Karawang industrial corridor. He kept seeing the same pattern: the designer finished the drawings, contractors bid on them, and then on site a column turned out to clash with a duct run and the budget had to be reopened. The factory owner paid the difference, in money and in time.</p><p>The name Rangka means <em>frame</em>: the part of a building you no longer see once the walls and roof are on, but the part that decides whether everything stands straight. From our first project, we have held design and construction under one contract, so a single party answers for the drawings, the cost and the schedule.</p><p>Today Rangka has completed more than 140 projects from offices in Jakarta, Surabaya and Batam, with 2.1 million m² of floor area built. We have added MEP, estate infrastructure and structural retrofit capabilities, but the way we work has not changed: costs locked in at design, progress reported every week, and the job finished only when the defects liability period ends.</p>',
                ],
                'vision' => 'To be the most trusted design-build contractor in Indonesia\'s industrial estates by 2030, measured by projects delivered on time and workers who go home safe.',
                'mission' => [
                    'Lock in cost and schedule at the design stage, then report actual progress every week.',
                    'Put safety ahead of the schedule, on every site and for every subcontractor.',
                    'Hand over buildings complete with documents, training and maintenance support, not just a set of keys.',
                ],
                'values' => [
                    [
                        'title' => 'Precise',
                        'text' => 'Drawings, quantities and schedules are measured, not estimated. Every number we give you can be traced back to a drawing and a calculation.',
                    ],
                    [
                        'title' => 'Safe',
                        'text' => 'Safety comes before the schedule. Anyone on site has the right to stop unsafe work without asking for permission first.',
                    ],
                    [
                        'title' => 'Open',
                        'text' => 'We show you the cost breakdown and progress as they are, including when work has fallen behind and how we plan to recover it.',
                    ],
                    [
                        'title' => 'Complete',
                        'text' => 'Our work is done when the building is handed over and the defects liability period has ended. Not when the last invoice is paid.',
                    ],
                ],
                'milestones' => [
                    // GANTI: all milestones are fictional
                    ['year' => '2009', 'title' => 'Rangka is founded', 'text' => 'The first office opens in Cakung with a team of nine and one 3,200 m² warehouse project in Bekasi.'],
                    ['year' => '2011', 'title' => 'First design-build contract', 'text' => 'An 8,500 m² component factory in Karawang is handed over two weeks ahead of the contract schedule.'],
                    ['year' => '2014', 'title' => 'In-house design team', 'text' => 'Larasati Wulandari joins and builds our own structural and MEP design team, bringing drawings and estimates under one roof.'],
                    ['year' => '2017', 'title' => 'Surabaya office', 'text' => 'A second office opens to serve the industrial estates of East Java.'],
                    ['year' => '2019', 'title' => 'ISO 9001, 14001 and 45001', 'text' => 'Our quality, environmental and health and safety management systems are certified as one integrated system.'],
                    ['year' => '2022', 'title' => 'Batam office', 'text' => 'We open in the Riau Islands to serve shipyards, electronics manufacturers and logistics operators.'],
                    ['year' => '2026', 'title' => '140th project and SMK3 Gold', 'text' => 'Rangka hands over its 140th project and achieves a Gold rating under the national SMK3 safety management assessment.'],
                ],
                'team' => [
                    'eyebrow' => 'Leadership',
                    'title' => 'The people you meet in the boardroom are the people you meet on site.',
                    'text' => 'Civil and structural engineers, safety specialists, project managers and quantity surveyors. Every client knows their project manager by name, and knows which number to call.',
                ],
                'recognition' => [
                    'eyebrow' => 'Recognition',
                    'title' => 'Certifications, memberships and awards.',
                ],
            ],
        ],
    ],

    'services' => [
        'title' => ['id' => 'Layanan', 'en' => 'Services'],
        'subtitle' => [
            'id' => 'Enam layanan konstruksi untuk bangunan industri dan komersial, dari studi kelayakan sampai masa pemeliharaan. Satu kontrak, satu tim yang bertanggung jawab.',
            'en' => 'Six construction services for industrial and commercial buildings, from feasibility to the end of the defects period. One contract, one accountable team.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Layanan Kontraktor Rancang-Bangun & Konstruksi Industri | Rangka',
                'en' => 'Design & Build and Industrial Construction Services | Rangka',
            ],
            'description' => [
                'id' => 'Rancang-bangun, pabrik dan gudang, gedung komersial, instalasi MEP, infrastruktur kawasan, serta perkuatan struktur dan renovasi untuk pemilik bangunan.',
                'en' => 'Design and build, factories and warehouses, commercial buildings, MEP installation, estate infrastructure, and structural retrofit and renovation.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Mulai dari lahan kosong atau bangunan lama. Kami tangani sisanya.',
                'intro_text' => 'Sebagian klien datang dengan sebidang lahan dan target tanggal produksi. Sebagian lagi dengan pabrik lama yang harus menampung mesin baru. Apa pun titik awalnya, Anda mendapat satu manajer proyek, satu jadwal induk, dan harga yang disepakati sebelum pekerjaan dimulai.',
                'industries_title' => 'Industri yang kami pahami dari dalam',
            ],
            'en' => [
                'intro_title' => 'Start from bare land or an ageing building. We will handle the rest.',
                'intro_text' => 'Some clients come to us with a plot of land and a production start date. Others have an older factory that now has to carry new machinery. Wherever you start, you get one project manager, one master schedule and a price agreed before any work begins.',
                'industries_title' => 'Industries we know from the inside',
            ],
        ],
    ],

    'cases' => [
        'title' => ['id' => 'Studi Kasus', 'en' => 'Case Studies'],
        'subtitle' => [
            'id' => 'Angka dari proyek nyata: luas, durasi, deviasi biaya, dan apa yang kami pelajari di lapangan.',
            'en' => 'Numbers from real projects: floor area, duration, cost variance and what we learnt on site.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus Proyek Pabrik, Gudang & Gedung | Rangka',
                'en' => 'Factory, Warehouse & Office Project Case Studies | Rangka',
            ],
            'description' => [
                'id' => 'Cold storage, pabrik makanan, gedung kantor, perkuatan struktur, dan infrastruktur kawasan. Lihat angka di balik proyek-proyek yang dikerjakan Rangka.',
                'en' => 'Cold storage, a food factory, an office tower, a structural retrofit and estate infrastructure. See the numbers behind the projects Rangka has delivered.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Setiap proyek dimulai dari tanggal yang tidak boleh mundur.',
                'intro_text' => 'Kami menuliskan konteks, keputusan teknis, dan hasilnya dalam angka: luas, durasi, biaya, dan jam kerja aman. Nama dan detail tertentu disamarkan atas permintaan klien, tetapi angkanya tidak kami poles.',
            ],
            'en' => [
                'intro_title' => 'Every project starts with a date that cannot move.',
                'intro_text' => 'We set out the context, the engineering decisions and the result in numbers: floor area, duration, cost and safe work hours. Some names and details are withheld at the client\'s request, but the numbers are never dressed up.',
            ],
        ],
    ],

    'insights' => [
        'title' => ['id' => 'Wawasan', 'en' => 'Insights'],
        'subtitle' => [
            'id' => 'Catatan tentang manajemen proyek, teknik, serta K3 dan mutu, ditulis oleh insinyur dan manajer yang menanganinya setiap hari.',
            'en' => 'Notes on project delivery, engineering, and safety and quality, written by the engineers and managers who deal with them every day.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Wawasan Konstruksi: Rancang-Bangun, Teknik, K3 | Rangka',
                'en' => 'Construction Insights: Design & Build, Engineering, Safety | Rangka',
            ],
            'description' => [
                'id' => 'Panduan praktis tentang rancang-bangun, spesifikasi teknis, dan K3 untuk pemilik pabrik, gudang, dan gedung. Ringkas dan berbasis pengalaman lapangan.',
                'en' => 'Practical guides to design and build, technical specifications and site safety for factory, warehouse and building owners. Concise and drawn from the field.',
            ],
        ],
        'content' => [
            'id' => [
                'newsletter_title' => 'Catatan lapangan, sebulan sekali.',
                'newsletter_text' => 'Satu email di awal bulan: pelajaran dari proyek, perubahan standar dan regulasi bangunan yang relevan, serta hal yang perlu disiapkan sebelum Anda membangun. Tanpa promosi, berhenti kapan saja.',
            ],
            'en' => [
                'newsletter_title' => 'Field notes, once a month.',
                'newsletter_text' => 'One email at the start of each month: lessons from our projects, the building standards and regulations that have changed, and what to prepare before you build. No sales pitch, unsubscribe at any time.',
            ],
        ],
    ],

    'careers' => [
        'title' => ['id' => 'Karier', 'en' => 'Careers'],
        'subtitle' => [
            'id' => 'Bergabunglah dengan tim yang membangun pabrik dan gedung dengan cara yang benar. Anda belajar langsung dari insinyur senior, di kantor dan di lapangan.',
            'en' => 'Join a team that builds factories and offices the right way. You learn directly from senior engineers, in the office and on site.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Karier di Rangka — Kontraktor Rancang-Bangun Jakarta',
                'en' => 'Careers at Rangka — Design & Build Contractor in Jakarta',
            ],
            'description' => [
                'id' => 'Lowongan site engineer, quantity surveyor, ahli K3, dan program lulusan teknik di Rangka. Mentor senior, sertifikasi dibiayai, kantor di Jakarta, Surabaya, Batam.',
                'en' => 'Openings for site engineers, quantity surveyors, safety officers and engineering graduates at Rangka. Senior mentors, funded certification, three offices.',
            ],
        ],
        'content' => [
            'id' => [
                'culture' => [
                    'eyebrow' => 'Budaya kerja',
                    'title' => 'Belajar langsung dari insinyur senior, sejak minggu pertama.',
                    'text' => 'Di Rangka, engineer muda ikut rapat koordinasi mingguan, memeriksa pembesian sebelum pengecoran, dan menerima umpan balik tertulis dari manajer proyek. Tim kami cukup kecil untuk mengenal setiap orang dengan nama, dan cukup besar untuk memberi Anda proyek yang menantang.',
                ],
                'benefits' => [
                    [
                        'title' => 'Sertifikasi dibiayai',
                        'text' => 'Biaya pelatihan dan uji kompetensi untuk SKK konstruksi, Ahli K3, atau PMP kami tanggung, termasuk waktu belajar menjelang ujian.',
                        'icon' => 'GraduationCap',
                    ],
                    [
                        'title' => 'Mentor senior',
                        'text' => 'Setiap engineer muda didampingi satu manajer proyek atau insinyur senior, dengan sesi satu lawan satu setiap bulan.',
                        'icon' => 'Users',
                    ],
                    [
                        'title' => 'Kelas Kamis',
                        'text' => 'Satu jam setiap Kamis untuk membedah satu masalah lapangan nyata, dari lantai retak sampai benturan MEP, bersama tim lintas proyek.',
                        'icon' => 'BookOpen',
                    ],
                    [
                        'title' => 'Tunjangan proyek',
                        'text' => 'Tunjangan lapangan, akomodasi, dan transportasi untuk penugasan di luar kota, dengan jadwal pulang berkala yang disepakati sejak awal.',
                        'icon' => 'Briefcase',
                    ],
                    [
                        'title' => 'Asuransi kesehatan keluarga',
                        'text' => 'Rawat inap dan rawat jalan untuk Anda, pasangan, dan anak, sebagai pelengkap BPJS Kesehatan dan BPJS Ketenagakerjaan.',
                        'icon' => 'HeartPulse',
                    ],
                    [
                        'title' => 'Perlindungan kerja penuh',
                        'text' => 'Alat pelindung diri bersertifikat disediakan perusahaan, ditambah asuransi kecelakaan kerja untuk setiap orang di lokasi proyek.',
                        'icon' => 'ShieldCheck',
                    ],
                ],
                'values_title' => 'Nilai yang kami pegang setiap hari',
                'openings_title' => 'Lowongan terbuka',
                'empty_text' => 'Saat ini belum ada posisi terbuka. Kirim CV Anda ke karier@rangkabangun.co.id; kami menyimpannya selama 12 bulan dan menghubungi Anda saat ada peran yang cocok.',
                'process' => [
                    [
                        'title' => 'Kirim lamaran',
                        'text' => 'Isi formulir dan unggah CV Anda. Tim kami membaca setiap lamaran dan membalas dalam 5 hari kerja.',
                    ],
                    [
                        'title' => 'Tes teknis',
                        'text' => 'Anda menerima satu soal lapangan sederhana, misalnya membaca gambar kerja atau menghitung volume, untuk dikerjakan dalam 3 hari. Kami menilai cara berpikir, bukan hafalan.',
                    ],
                    [
                        'title' => 'Wawancara & kunjungan proyek',
                        'text' => 'Diskusi 60 menit dengan manajer proyek dan direktur terkait, dilanjutkan kunjungan singkat ke salah satu lokasi proyek kami.',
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
                    'title' => 'Learn directly from senior engineers, from your first week.',
                    'text' => 'At Rangka, junior engineers sit in on weekly coordination meetings, check reinforcement before every pour and receive written feedback from their project manager. The team is small enough to know everyone by name, and big enough to give you projects that stretch you.',
                ],
                'benefits' => [
                    [
                        'title' => 'Funded certification',
                        'text' => 'We cover training and assessment fees for construction competency certificates (SKK), safety officer licences or PMP, plus study time before exams.',
                        'icon' => 'GraduationCap',
                    ],
                    [
                        'title' => 'A senior mentor',
                        'text' => 'Every junior engineer is paired with a project manager or senior engineer, with a one-to-one session every month.',
                        'icon' => 'Users',
                    ],
                    [
                        'title' => 'Thursday sessions',
                        'text' => 'One hour every Thursday to take apart a real site problem, from a cracked slab to an MEP clash, with colleagues from across our projects.',
                        'icon' => 'BookOpen',
                    ],
                    [
                        'title' => 'Project allowances',
                        'text' => 'Site, accommodation and travel allowances for out-of-town postings, with regular trips home agreed from the start.',
                        'icon' => 'Briefcase',
                    ],
                    [
                        'title' => 'Family health cover',
                        'text' => 'Inpatient and outpatient cover for you, your partner and your children, on top of the national BPJS schemes.',
                        'icon' => 'HeartPulse',
                    ],
                    [
                        'title' => 'Full protection at work',
                        'text' => 'Certified personal protective equipment provided by the company, plus accident insurance for everyone on our sites.',
                        'icon' => 'ShieldCheck',
                    ],
                ],
                'values_title' => 'The values we work by every day',
                'openings_title' => 'Open roles',
                'empty_text' => 'There are no open roles right now. Send your CV to karier@rangkabangun.co.id; we keep it on file for 12 months and will get in touch when a suitable role opens.',
                'process' => [
                    [
                        'title' => 'Apply',
                        'text' => 'Fill in the form and upload your CV. We read every application and reply within 5 working days.',
                    ],
                    [
                        'title' => 'Technical exercise',
                        'text' => 'You receive a short site problem, such as reading a working drawing or taking off quantities, to complete within 3 days. We assess how you think, not what you have memorised.',
                    ],
                    [
                        'title' => 'Interview & site visit',
                        'text' => 'A 60-minute conversation with a project manager and the relevant director, followed by a short visit to one of our project sites.',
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
            'id' => 'Ceritakan rencana proyek Anda dalam beberapa kalimat. Manajer proyek yang relevan akan menghubungi Anda dalam satu hari kerja.',
            'en' => 'Tell us about your project in a few sentences. The right project manager will contact you within one working day.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Hubungi Rangka — Jadwalkan Survei Lokasi',
                'en' => 'Contact Rangka — Book a Site Survey',
            ],
            'description' => [
                'id' => 'Jadwalkan survei lokasi atau minta penawaran dari Rangka, atau hubungi kami lewat WhatsApp. Kantor di Jakarta, Surabaya, dan Batam. Balasan 1×24 jam kerja.',
                'en' => 'Book a site survey or request a proposal from Rangka, or reach us on WhatsApp. Offices in Jakarta, Surabaya and Batam. Replies within one working day.',
            ],
        ],
        'content' => [
            'id' => [
                'form_title' => 'Ceritakan rencana proyek Anda',
                'form_text' => 'Tiga langkah singkat, sekitar dua menit. Gambar, data tanah, atau dokumen tender belum perlu dilampirkan di tahap ini; kami akan memintanya melalui jalur yang aman setelah kebutuhan Anda jelas.',
                'response_promise' => 'Kami membalas dalam 1×24 jam kerja',
                'branches_title' => 'Kantor kami',
                'thank_you_title' => 'Terima kasih. Pesan Anda sudah kami terima.',
                'thank_you_text' => 'Salinan ringkasan permintaan Anda telah dikirim ke email Anda. Jika ada yang mendesak, misalnya batas pemasukan penawaran tinggal beberapa hari, hubungi kami langsung lewat WhatsApp.',
                'thank_you_next' => [
                    'Manajer proyek yang relevan membaca kebutuhan Anda dan menghubungi Anda dalam 1×24 jam kerja.',
                    'Kami menjadwalkan survei lokasi atau rapat awal, di lokasi proyek atau secara daring, pada waktu yang Anda pilih.',
                    'Setelah survei, Anda menerima gambaran awal lingkup, estimasi biaya, dan jadwal induk, tanpa kewajiban apa pun.',
                ],
            ],
            'en' => [
                'form_title' => 'Tell us about your project',
                'form_text' => 'Three short steps, about two minutes. There is no need to attach drawings, soil data or tender documents at this stage; once we understand your needs, we will request them through a secure channel.',
                'response_promise' => 'We reply within one working day',
                'branches_title' => 'Our offices',
                'thank_you_title' => 'Thank you. We have received your message.',
                'thank_you_text' => 'A copy of your request summary is on its way to your inbox. If something is urgent, such as a tender submission deadline only days away, message us directly on WhatsApp.',
                'thank_you_next' => [
                    'The relevant project manager reads your request and contacts you within one working day.',
                    'We book a site survey or kick-off meeting, on site or online, at a time that suits you.',
                    'After the survey, you receive an initial scope, cost estimate and master schedule, with no obligation.',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy'],
        'subtitle' => [
            'id' => 'Cara kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.',
            'en' => 'How we collect, use and protect your personal data in line with Indonesian Law No. 27 of 2022 on Personal Data Protection.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Kebijakan Privasi | Rangka Bangun Nusantara',
                'en' => 'Privacy Policy | Rangka Bangun Nusantara',
            ],
            'description' => [
                'id' => 'Kebijakan privasi PT Rangka Bangun Nusantara: data yang kami kumpulkan, cookie dan analitik, dasar pemrosesan, retensi, serta hak Anda menurut UU PDP.',
                'en' => 'PT Rangka Bangun Nusantara privacy policy: the data we collect, cookies and analytics, legal bases, retention, and your rights under Indonesia\'s PDP Law.',
            ],
        ],
        // GANTI: kebijakan privasi ini adalah contoh dan wajib ditinjau penasihat hukum sebelum dipublikasikan.
        'content' => [
            'id' => [
                'body' => '<p><strong>Terakhir diperbarui: 1 Desember 2026.</strong></p><p>Kebijakan ini menjelaskan bagaimana PT Rangka Bangun Nusantara ("Rangka", "kami") memproses data pribadi Anda saat Anda mengunjungi situs ini, meminta penawaran atau survei lokasi, mengirim dokumen tender, atau melamar pekerjaan. Kami bertindak sebagai Pengendali Data Pribadi sebagaimana dimaksud dalam Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi ("UU PDP").</p><h2>1. Data yang kami kumpulkan</h2><h3>Data yang Anda berikan</h3><ul><li><strong>Formulir permintaan penawaran dan survei lokasi:</strong> nama, email, nomor telepon, nama perusahaan, jabatan, ukuran perusahaan, jenis kebutuhan proyek, layanan yang diminati, perkiraan anggaran dan jadwal, serta pesan Anda, termasuk keterangan umum tentang lokasi proyek.</li><li><strong>Dokumen tender dan proyek:</strong> gambar, spesifikasi, data tanah, dan dokumen tender yang Anda kirim melalui jalur yang kami sediakan, termasuk nama dan kontak personel yang tercantum di dalamnya.</li><li><strong>Kunjungan lokasi proyek:</strong> nama, instansi, dan data yang diperlukan untuk izin masuk serta induksi K3 ketika Anda atau tamu Anda mengunjungi lokasi proyek kami.</li><li><strong>Lamaran kerja:</strong> nama, kontak, profil LinkedIn, portofolio, surat lamaran, dan CV beserta riwayat pendidikan, sertifikat kompetensi, dan pekerjaan di dalamnya.</li><li><strong>Buletin:</strong> alamat email dan preferensi bahasa.</li></ul><p>Mohon tidak mengirim nomor identitas, data keuangan, atau dokumen tender melalui formulir situs. Dokumen semacam itu kami minta melalui jalur aman bila memang diperlukan.</p><h3>Data yang terkumpul otomatis</h3><p>Alamat IP, jenis peramban dan perangkat, halaman yang dikunjungi, halaman perujuk, parameter kampanye (UTM), serta waktu kunjungan. Data ini kami gunakan untuk keamanan, pencegahan penyalahgunaan formulir, dan, jika Anda setuju, analitik.</p><h2>2. Cookie dan analitik</h2><p>Kami menggunakan dua jenis cookie:</p><ul><li><strong>Cookie esensial</strong> untuk sesi, keamanan formulir, dan pilihan bahasa. Cookie ini diperlukan agar situs berfungsi dan selalu aktif.</li><li><strong>Cookie analitik dan pemasaran</strong>, yaitu Google Analytics 4 dan Meta Pixel. Keduanya <strong>hanya dimuat setelah Anda memberikan persetujuan</strong> melalui banner cookie.</li></ul><p>Anda dapat menarik persetujuan kapan saja melalui tautan "Pengaturan cookie" di bagian bawah setiap halaman. Penarikan persetujuan tidak memengaruhi keabsahan pemrosesan yang telah dilakukan sebelumnya.</p><h2>3. Tujuan dan dasar pemrosesan</h2><ul><li><strong>Menjawab permintaan penawaran, menjadwalkan survei lokasi, dan mengevaluasi dokumen tender:</strong> berdasarkan persetujuan Anda dan langkah yang Anda minta sebelum perjanjian.</li><li><strong>Menjalankan kontrak proyek dengan klien</strong>, termasuk masa pemeliharaan: berdasarkan pemenuhan kewajiban perjanjian.</li><li><strong>Mengelola akses dan keselamatan di lokasi proyek:</strong> berdasarkan kewajiban hukum di bidang K3 dan kepentingan yang sah.</li><li><strong>Proses rekrutmen:</strong> berdasarkan persetujuan Anda dan langkah sebelum perjanjian kerja.</li><li><strong>Mengirim buletin:</strong> berdasarkan persetujuan Anda, yang dapat ditarik melalui tautan berhenti berlangganan.</li><li><strong>Analitik dan pengukuran iklan:</strong> berdasarkan persetujuan Anda melalui banner cookie.</li><li><strong>Keamanan situs dan pencegahan penipuan:</strong> berdasarkan kepentingan yang sah.</li><li><strong>Kepatuhan pada peraturan perundang-undangan</strong>, termasuk kewajiban penyimpanan dokumen: berdasarkan kewajiban hukum.</li></ul><h2>4. Berapa lama data disimpan</h2><ul><li>Data permintaan penawaran dan dokumen tender yang tidak berlanjut menjadi kontrak: 24 bulan sejak komunikasi terakhir.</li><li>Data kunjungan lokasi: 12 bulan sejak kunjungan, kecuali diperlukan lebih lama untuk penyelidikan insiden.</li><li>Data lamaran kerja: 12 bulan sejak proses seleksi selesai, kecuali Anda setuju disimpan lebih lama untuk peluang berikutnya.</li><li>Data kontrak proyek: selama masa kontrak, masa pemeliharaan, dan jangka waktu pertanggungjawaban yang diwajibkan peraturan jasa konstruksi dan kearsipan.</li><li>Data analitik: paling lama 14 bulan, sesuai pengaturan retensi pada alat analitik.</li></ul><p>Setelah masa retensi berakhir, data dihapus atau dianonimkan.</p><h2>5. Dengan siapa data dibagikan</h2><p>Kami <strong>tidak menjual</strong> data pribadi Anda. Data hanya dibagikan kepada:</p><ul><li>Prosesor data yang membantu operasional kami, seperti penyedia hosting, layanan email, dan sistem pengelolaan pelanggan, di bawah perjanjian tertulis yang mewajibkan kerahasiaan dan keamanan.</li><li>Konsultan dan subkontraktor yang terlibat dalam proyek Anda, sebatas yang diperlukan untuk pekerjaan tersebut dan di bawah kewajiban kerahasiaan.</li><li>Google dan Meta, khusus untuk data analitik dan hanya jika Anda telah memberi persetujuan.</li><li>Instansi pemerintah atau aparat penegak hukum, apabila diwajibkan oleh peraturan perundang-undangan.</li></ul><p>Sebagian penyedia layanan dapat menyimpan data di luar wilayah Indonesia. Dalam hal ini, kami memastikan negara atau penerima data memiliki tingkat pelindungan data yang setara atau lebih tinggi, atau menerapkan pelindungan yang memadai sesuai UU PDP.</p><h2>6. Hak Anda sebagai subjek data</h2><p>Sesuai UU PDP, Anda berhak untuk:</p><ul><li>memperoleh informasi tentang pemrosesan data dan mengakses salinan data Anda;</li><li>memperbarui atau memperbaiki data yang keliru atau tidak lengkap;</li><li>meminta penghapusan atau pemusnahan data, serta mengakhiri pemrosesan;</li><li>menarik kembali persetujuan yang telah diberikan;</li><li>menunda atau membatasi pemrosesan;</li><li>mengajukan keberatan atas keputusan yang hanya didasarkan pada pemrosesan otomatis;</li><li>memperoleh dan menggunakan data Anda dalam format yang umum dan dapat dibaca sistem;</li><li>menggugat dan menerima ganti rugi atas pelanggaran pemrosesan data pribadi.</li></ul><p>Ajukan permintaan ke alamat di bagian 8. Kami akan memverifikasi identitas Anda dan menanggapi dalam jangka waktu yang ditetapkan UU PDP.</p><h2>7. Keamanan data</h2><p>Langkah pengamanan kami meliputi enkripsi saat transmisi dan penyimpanan, kontrol akses berbasis peran, autentikasi dua faktor untuk panel admin, pencatatan aktivitas, penyimpanan dokumen proyek di ruang kerja yang aksesnya dibatasi per proyek, serta perjanjian kerahasiaan bagi seluruh karyawan.</p><p>Jika terjadi kegagalan pelindungan data pribadi, kami akan memberi tahu Anda dan lembaga yang berwenang secara tertulis paling lambat 3×24 jam, sesuai ketentuan UU PDP.</p><h2>8. Hubungi kami</h2><p>Pertanyaan atau permintaan terkait data pribadi dapat dikirim kepada Petugas Pelindungan Data Pribadi kami melalui <a href="mailto:privasi@rangkabangun.co.id">privasi@rangkabangun.co.id</a> atau dengan surat ke Kantor Pusat Jakarta (alamat lengkap tersedia di halaman <a href="/kontak">Kontak</a>).</p><h2>9. Perubahan kebijakan</h2><p>Kami dapat memperbarui kebijakan ini mengikuti perubahan regulasi atau layanan. Tanggal pembaruan selalu tercantum di bagian atas halaman. Untuk perubahan yang material, kami akan memberi tahu melalui situs ini atau email bila Anda berlangganan buletin.</p>',
            ],
            'en' => [
                'body' => '<p><strong>Last updated: 1 December 2026.</strong></p><p>This policy explains how PT Rangka Bangun Nusantara ("Rangka", "we") processes your personal data when you visit this website, request a proposal or site survey, send us tender documents or apply for a job. We act as the Personal Data Controller within the meaning of Indonesian Law No. 27 of 2022 on Personal Data Protection (the "PDP Law").</p><h2>1. The data we collect</h2><h3>Data you give us</h3><ul><li><strong>Proposal and site survey requests:</strong> name, email, phone number, company name, job title, company size, the type of project, the service you are interested in, indicative budget and timeline, and your message, including general details about the project site.</li><li><strong>Tender and project documents:</strong> drawings, specifications, soil data and tender documents you send through the channels we provide, including the names and contact details of people listed in them.</li><li><strong>Site visits:</strong> name, organisation and the details needed for site access and safety induction when you or your guests visit one of our project sites.</li><li><strong>Job applications:</strong> name, contact details, LinkedIn profile, portfolio, cover letter and CV, including the education, competency certificates and employment history it contains.</li><li><strong>Newsletter:</strong> email address and language preference.</li></ul><p>Please do not send identity numbers, financial data or tender documents through the website forms. We will request such documents through a secure channel where they are genuinely needed.</p><h3>Data collected automatically</h3><p>IP address, browser and device type, pages visited, referring page, campaign parameters (UTM) and time of visit. We use this data for security, to prevent form abuse and, if you consent, for analytics.</p><h2>2. Cookies and analytics</h2><p>We use two types of cookie:</p><ul><li><strong>Essential cookies</strong> for sessions, form security and your language choice. These are needed for the site to work and are always on.</li><li><strong>Analytics and marketing cookies</strong>, namely Google Analytics 4 and Meta Pixel. Both are <strong>loaded only after you give consent</strong> through the cookie banner.</li></ul><p>You can withdraw consent at any time via the "Cookie settings" link at the foot of every page. Withdrawing consent does not affect the lawfulness of processing carried out before you withdrew it.</p><h2>3. Why we process data, and on what basis</h2><ul><li><strong>Responding to proposal requests, scheduling site surveys and evaluating tender documents:</strong> your consent and steps you ask us to take before entering into a contract.</li><li><strong>Delivering client projects</strong>, including the defects liability period: performance of a contract.</li><li><strong>Managing access and safety on project sites:</strong> our legal obligations on occupational health and safety, and our legitimate interests.</li><li><strong>Recruitment:</strong> your consent and steps taken before an employment contract.</li><li><strong>Sending our newsletter:</strong> your consent, which you can withdraw through the unsubscribe link.</li><li><strong>Analytics and advertising measurement:</strong> your consent via the cookie banner.</li><li><strong>Website security and fraud prevention:</strong> our legitimate interests.</li><li><strong>Compliance with the law</strong>, including document retention duties: legal obligation.</li></ul><h2>4. How long we keep data</h2><ul><li>Proposal requests and tender documents that do not lead to a contract: 24 months from our last contact.</li><li>Site visit records: 12 months from the visit, unless needed for longer to investigate an incident.</li><li>Job applications: 12 months after the selection process ends, unless you agree to a longer period for future openings.</li><li>Project contract records: for the contract term, the defects liability period and the liability period required by construction services and archiving regulations.</li><li>Analytics data: no more than 14 months, in line with the retention settings of our analytics tools.</li></ul><p>When the retention period ends, data is deleted or anonymised.</p><h2>5. Who we share data with</h2><p>We <strong>never sell</strong> your personal data. We share it only with:</p><ul><li>Data processors that support our operations, such as hosting, email and customer relationship management providers, under written agreements that require confidentiality and security.</li><li>Consultants and subcontractors working on your project, only as far as the work requires and under confidentiality obligations.</li><li>Google and Meta, for analytics data only and only where you have consented.</li><li>Government bodies or law enforcement authorities, where the law requires it.</li></ul><p>Some service providers may store data outside Indonesia. Where this happens, we make sure the destination country or recipient offers an equal or higher level of protection, or we put adequate safeguards in place as required by the PDP Law.</p><h2>6. Your rights as a data subject</h2><p>Under the PDP Law, you have the right to:</p><ul><li>be informed about how your data is processed and obtain a copy of it;</li><li>update or correct data that is inaccurate or incomplete;</li><li>ask us to delete or destroy your data and to end its processing;</li><li>withdraw consent you have given;</li><li>suspend or restrict processing;</li><li>object to decisions based solely on automated processing;</li><li>obtain and reuse your data in a common, machine-readable format;</li><li>bring a claim and receive compensation for breaches in the processing of your personal data.</li></ul><p>Send your request to the address in section 8. We will verify your identity and respond within the time limits set by the PDP Law.</p><h2>7. Security</h2><p>Our safeguards include encryption in transit and at rest, role-based access control, two-factor authentication for the admin panel, activity logging, project document workspaces with access limited to each project team, and confidentiality agreements for every employee.</p><p>If a personal data protection failure occurs, we will notify you and the competent authority in writing within 72 hours (3×24 hours), as the PDP Law requires.</p><h2>8. Contact us</h2><p>Questions or requests about your personal data can be sent to our Data Protection Officer at <a href="mailto:privasi@rangkabangun.co.id">privasi@rangkabangun.co.id</a> or by post to our Jakarta Head Office (full address on our <a href="/en/contact">Contact</a> page).</p><h2>9. Changes to this policy</h2><p>We may update this policy as regulations or our services change. The date of the latest update always appears at the top of this page. For material changes, we will give notice on this website, or by email if you subscribe to our newsletter.</p>',
            ],
        ],
    ],

];
