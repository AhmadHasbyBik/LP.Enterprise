<?php

/*
 * Konten halaman statis (pages). Setiap halaman memiliki title, subtitle, seo,
 * dan content per bahasa dengan struktur kunci yang identik untuk 'id' dan 'en'.
 * REPLACE: semua angka, tahun, dan fakta perusahaan di bawah ini contoh (fiktif).
 */

return [

    'home' => [
        'title' => ['id' => 'Beranda', 'en' => 'Home'],
        'subtitle' => [
            'id' => 'Kontraktor design-build untuk pemilik pabrik dan gedung yang tidak mau menebak: biaya terkunci sejak desain, progres diukur mingguan, keselamatan tanpa kompromi.',
            'en' => 'A design-build contractor for factory and building owners who would rather not guess: costs locked in at design, progress measured weekly, no compromise on safety.',
        ],
        'seo' => [
            'title' => ['id' => 'Rangka | Kontraktor Design-Build Pabrik, Gudang & Kantor', 'en' => 'Rangka | Design-Build Contractor for Factories and Offices'],
            'description' => [
                'id' => 'Kontraktor umum dan design-build untuk pabrik, gudang, cold storage, dan kantor. 140+ proyek sejak 2009, dengan biaya terkunci sejak desain.',
                'en' => 'General contractor and design-build firm for factories, warehouses, cold storage and offices. 140+ projects since 2009, with costs locked in at design.',
            ],
        ],
        'content' => [
            'id' => [
                'hero' => [
                    'eyebrow' => 'Design-build untuk proyek industri & komersial',
                    'headline' => ['Dibangun tepat,', 'diserahkan tuntas.'],
                    // REPLACE: jumlah proyek selesai
                    'lead' => 'Kami merancang dan membangun pabrik, gudang, dan gedung komersial, dengan lebih dari 140 proyek selesai sejak 2009. Satu kontrak, satu manajer proyek, dan harga yang dikunci sebelum ekskavator pertama masuk lokasi.',
                    'primary_cta' => 'Jadwalkan survei lokasi',
                    'secondary_cta' => 'Lihat studi kasus',
                ],
                'intro' => [
                    'eyebrow' => 'Mengapa Rangka',
                    'title' => 'Bangunan Anda adalah aset produksi. Setiap minggu keterlambatan berarti lini yang belum berjalan.',
                    'text' => 'Rangka dibangun untuk pemilik pabrik dan gedung yang lelah menebak: gambar yang berubah di tengah jalan, anggaran yang terus merayap naik, dan laporan progres yang hanya berisi foto. Kami mengunci biaya sejak desain, mengukur jadwal setiap minggu, dan menunjukkan angkanya apa adanya.',
                ],
                'value_props' => [
                    ['title' => 'Biaya terkunci sejak desain', 'text' => 'Harga disepakati dari gambar dan volume yang terukur, bukan tebakan kasar. Jika ada perubahan, Anda melihat dampak biaya dan jadwalnya secara tertulis sebelum pekerjaan dimulai.'],
                    ['title' => 'Progres diukur setiap minggu', 'text' => 'Setiap Senin Anda menerima kurva S terbaru, grafik progres rencana dibandingkan realisasi, beserta item kritis dan rencana pemulihan bila ada yang mundur.'],
                    ['title' => 'Keselamatan tanpa kompromi', 'text' => 'Pekerjaan berhenti saat kondisi tidak aman, seketat apa pun jadwalnya. Begitulah kami mencatat 9,8 juta jam kerja tanpa kecelakaan yang menghilangkan waktu kerja.'],
                ],
                'stats' => [
                    // REPLACE: angka fiktif
                    ['value' => 140, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => 'proyek selesai sejak 2009'],
                    ['value' => 22.6, 'prefix' => '', 'suffix' => ' juta sq ft', 'decimals' => 1, 'label' => 'luas lantai terbangun'],
                    ['value' => 9.8, 'prefix' => '', 'suffix' => ' juta', 'decimals' => 1, 'label' => 'jam kerja tanpa kecelakaan hilang waktu (LTI)'],
                    ['value' => 94, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => 'proyek diserahkan sesuai jadwal kontrak'],
                ],
                'process' => [
                    'eyebrow' => 'Cara kami bekerja',
                    'title' => 'Empat tahap. Satu kontrak.',
                    'steps' => [
                        ['title' => 'Survei', 'text' => 'Dalam dua minggu pertama kami meninjau lokasi, mempelajari data tanah, dan memahami cara operasional Anda harus berjalan. Anda menerima studi kelayakan berisi estimasi biaya, jadwal induk, dan risiko lokasi secara tertulis.'],
                        ['title' => 'Desain', 'text' => 'Arsitek serta engineer struktur dan MEP kami mengembangkan desain bersama estimator. Setiap revisi gambar langsung dihitung biayanya, sehingga harga terkunci saat desain disetujui.'],
                        ['title' => 'Bangun', 'text' => 'Manajer proyek memimpin lapangan dengan laporan kurva S mingguan dan inspeksi keselamatan harian. Tulangan dan sambungan baja diperiksa sebelum tahap berikutnya dimulai.'],
                        ['title' => 'Serah terima', 'text' => 'Commissioning, gambar as-built, manual operasi, dan pelatihan untuk tim Anda. Kami tetap bertanggung jawab selama masa garansi, biasanya 12 bulan setelah serah terima.'],
                    ],
                ],
                'cases' => [
                    'eyebrow' => 'Studi kasus',
                    'title' => 'Hasil yang bisa diukur.',
                    'text' => 'Luas lantai, durasi, selisih biaya, dan jam kerja aman. Setiap proyek disertai angka dan pelajaran yang bisa Anda bawa ke pembangunan berikutnya.',
                ],
                'services' => [
                    'eyebrow' => 'Layanan',
                    'title' => 'Enam layanan. Satu penanggung jawab.',
                    'text' => 'Dari studi kelayakan hingga akhir masa garansi, satu tim menangani desain dan konstruksi. Anda tidak perlu menengahi perencana dan kontraktor.',
                ],
                'clients' => ['eyebrow' => 'Dipercaya oleh'],
                'testimonials' => ['eyebrow' => 'Suara klien', 'title' => 'Dari mereka yang menerima kuncinya.'],
                'insights' => ['eyebrow' => 'Wawasan', 'title' => 'Catatan lapangan untuk pemilik proyek, ditulis dengan jelas.'],
                'cta' => [
                    'eyebrow' => 'Mulai dari satu kunjungan lokasi',
                    'title' => 'Ceritakan rencana pembangunan Anda. Kami membalas dalam satu hari kerja.',
                    'text' => 'Survei lokasi awal gratis bersama manajer proyek senior dan salah satu estimator kami. Anda mendapat gambaran biaya, jadwal, dan risiko lokasi sebelum berkomitmen apa pun.',
                    'button' => 'Jadwalkan survei lokasi',
                    'whatsapp' => 'Chat via WhatsApp',
                ],
            ],
            'en' => [
                'hero' => [
                    'eyebrow' => 'Design-build for industrial & commercial projects',
                    'headline' => ['Built right.', 'Handed over complete.'],
                    // REPLACE: jumlah proyek selesai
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
                    ['title' => 'Costs locked in at design', 'text' => 'The price is agreed on measured drawings and quantities, not rough guesses. If anything changes, you see its cost and schedule impact in writing before any work starts.'],
                    ['title' => 'Progress measured weekly', 'text' => 'Every Monday you receive an updated S-curve, the chart of planned against actual progress, along with the critical items and a recovery plan if anything slips.'],
                    ['title' => 'No compromise on safety', 'text' => 'Work stops when conditions are unsafe, however tight the schedule. That is how we have logged 9.8 million work hours without a lost-time injury.'],
                ],
                'stats' => [
                    // REPLACE: angka fiktif
                    ['value' => 140, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => 'projects completed since 2009'],
                    ['value' => 22.6, 'prefix' => '', 'suffix' => 'M sq ft', 'decimals' => 1, 'label' => 'of floor area built'],
                    ['value' => 9.8, 'prefix' => '', 'suffix' => ' million', 'decimals' => 1, 'label' => 'work hours without a lost-time injury (LTI)'],
                    ['value' => 94, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => 'of projects handed over on the contract schedule'],
                ],
                'process' => [
                    'eyebrow' => 'How we work',
                    'title' => 'Four stages. One contract.',
                    'steps' => [
                        ['title' => 'Survey', 'text' => 'In the first two weeks we walk the site, review the soil data and learn how your operation needs to run. You get a feasibility study with a cost estimate, a master schedule and the site risks set out in writing.'],
                        ['title' => 'Design', 'text' => 'Our architects and structural and MEP engineers develop the design alongside our estimators. Every drawing revision is costed as it happens, so the price is locked in when the design is approved.'],
                        ['title' => 'Build', 'text' => 'A project manager runs the site with a weekly S-curve report and daily safety inspections. Rebar and steel connections are checked before the next stage of work begins.'],
                        ['title' => 'Hand over', 'text' => 'Commissioning, as-built drawings, operating manuals and training for your team. We stay responsible through the warranty period, usually 12 months after handover.'],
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
                    'text' => 'From feasibility to the end of the warranty period, one team handles design and construction. You never have to referee between your designer and your contractor.',
                ],
                'clients' => ['eyebrow' => 'Trusted by'],
                'testimonials' => ['eyebrow' => 'Client voices', 'title' => 'From the people who took the keys.'],
                'insights' => ['eyebrow' => 'Insights', 'title' => 'Field notes for project owners, written up clearly.'],
                'cta' => [
                    'eyebrow' => 'Start with one site visit',
                    'title' => 'Tell us what you plan to build. We will reply within one business day.',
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
            'id' => 'Didirikan pada 2009 oleh insinyur sipil yang lelah melihat proyek industri molor karena desain dan konstruksi tidak pernah saling bicara.',
            'en' => 'Founded in 2009 by a civil engineer tired of watching industrial projects run late because design and construction never talked to each other.',
        ],
        'seo' => [
            'title' => ['id' => 'Tentang Rangka | Kontraktor Design-Build sejak 2009', 'en' => 'About Rangka | Design-Build Contractor since 2009'],
            'description' => [
                'id' => 'Sejak 2009, Rangka membangun pabrik, gudang, dan kantor dari Houston, Atlanta, dan Mobile. Kenali cerita, nilai, dan tim di balik setiap proyek.',
                'en' => 'Since 2009, Rangka has built factories, warehouses and offices from Houston, Atlanta and Mobile. Meet the story, the values and the team behind every project.',
            ],
        ],
        'content' => [
            'id' => [
                'story' => [
                    'eyebrow' => 'Cerita kami',
                    'title' => 'Lahir di lapangan, bukan di ruang rapat.',
                    'body' => '<p>Rangka dibuka di sisi timur Houston pada 2009. Saat itu Thomas Whitaker sudah sembilan tahun menjadi engineer lapangan dan manajer proyek pabrik di sepanjang Pesisir Teluk Texas. Ia terus melihat pola yang sama: perencana menyelesaikan gambar, kontraktor menawar, lalu di lapangan ada kolom yang ternyata berbenturan dengan ducting dan anggaran harus dibuka lagi. Pemilik pabrik yang membayar selisihnya, dengan uang dan waktu.</p><p>Nama Rangka berasal dari kata Asia Tenggara yang berarti <em>frame</em>: bagian bangunan yang tidak lagi terlihat setelah dinding dan atap terpasang, tetapi menentukan apakah semuanya berdiri tegak. Sejak proyek pertama, kami memegang desain dan konstruksi dalam satu kontrak, sehingga satu pihak bertanggung jawab atas gambar, biaya, dan jadwal.</p><p>Kini Rangka telah menyelesaikan lebih dari 140 proyek dari kantor di Houston, Atlanta, dan Mobile, dengan 22,6 juta kaki persegi luas lantai terbangun. Kami menambah kemampuan MEP, infrastruktur kawasan, dan perkuatan struktur, tetapi cara kerja kami tidak berubah: biaya terkunci sejak desain, progres dilaporkan setiap minggu, dan pekerjaan baru selesai saat masa garansi berakhir.</p>',
                ],
                'vision' => 'Menjadi kontraktor design-build paling tepercaya di kawasan industri Amerika Selatan (US South) pada 2030, diukur dari proyek yang selesai tepat waktu dan pekerja yang pulang dengan selamat.',
                'mission' => [
                    'Mengunci biaya dan jadwal di tahap desain, lalu melaporkan progres nyata setiap minggu.',
                    'Mendahulukan keselamatan daripada jadwal, di setiap lokasi dan untuk setiap subkontraktor.',
                    'Menyerahkan bangunan lengkap dengan dokumen, pelatihan, dan dukungan pemeliharaan, bukan hanya kunci.',
                ],
                'values' => [
                    ['title' => 'Presisi', 'text' => 'Gambar, volume, dan jadwal diukur, bukan ditebak. Setiap angka yang kami berikan bisa ditelusuri ke gambar dan perhitungannya.'],
                    ['title' => 'Selamat', 'text' => 'Keselamatan didahulukan daripada jadwal. Siapa pun di lokasi berhak menghentikan pekerjaan tidak aman tanpa meminta izin lebih dulu.'],
                    ['title' => 'Terbuka', 'text' => 'Kami menunjukkan rincian biaya dan progres apa adanya, termasuk ketika pekerjaan tertinggal dan bagaimana kami akan mengejarnya.'],
                    ['title' => 'Tuntas', 'text' => 'Pekerjaan kami selesai saat bangunan diserahkan dan masa garansi berakhir. Bukan saat tagihan terakhir dibayar.'],
                ],
                'milestones' => [
                    // REPLACE: tahun dan peristiwa fiktif
                    ['year' => '2009', 'title' => 'Rangka didirikan', 'text' => 'Kantor pertama dibuka di Houston dengan tim sembilan orang dan satu proyek gudang 35.000 kaki persegi di Pasadena, Texas.'],
                    ['year' => '2011', 'title' => 'Kontrak design-build pertama', 'text' => 'Pabrik komponen 90.000 kaki persegi di Conroe diserahkan dua minggu lebih cepat dari jadwal kontrak.'],
                    ['year' => '2014', 'title' => 'Tim desain internal', 'text' => 'Elena Marquez bergabung dan membangun tim desain struktur dan MEP kami sendiri, menyatukan gambar dan estimasi di satu atap.'],
                    ['year' => '2017', 'title' => 'Kantor Atlanta', 'text' => 'Kantor kedua dibuka untuk melayani koridor industri di wilayah Tenggara.'],
                    ['year' => '2019', 'title' => 'ISO 9001, 14001, dan 45001', 'text' => 'Sistem manajemen mutu, lingkungan, serta kesehatan dan keselamatan kami disertifikasi sebagai satu sistem terintegrasi.'],
                    ['year' => '2022', 'title' => 'Kantor Mobile', 'text' => 'Kami membuka kantor di Pesisir Teluk Alabama untuk melayani galangan kapal, produsen elektronik, dan operator logistik.'],
                    ['year' => '2026', 'title' => 'Proyek ke-140 dan Gold Safety', 'text' => 'Rangka menyerahkan proyek ke-140 dan meraih peringkat Gold dalam audit keselamatan kontraktor oleh pihak ketiga.'],
                ],
                'team' => [
                    'eyebrow' => 'Kepemimpinan',
                    'title' => 'Orang yang Anda temui di ruang rapat adalah orang yang Anda temui di lapangan.',
                    'text' => 'Insinyur sipil dan struktur, ahli keselamatan, manajer proyek, dan estimator. Setiap klien mengenal manajer proyeknya dengan nama, dan tahu nomor mana yang harus dihubungi.',
                ],
                'recognition' => ['eyebrow' => 'Pengakuan', 'title' => 'Sertifikasi, kemitraan, dan penghargaan.'],
            ],
            'en' => [
                'story' => [
                    'eyebrow' => 'Our story',
                    'title' => 'Born on site, not in a boardroom.',
                    'body' => '<p>Rangka opened on Houston\'s east side in 2009. Thomas Whitaker had by then spent nine years as a field engineer and project manager on factory projects along the Texas Gulf Coast. He kept seeing the same pattern: the designer finished the drawings, contractors bid on them, and then on site a column turned out to clash with a duct run and the budget had to be reopened. The factory owner paid the difference, in money and in time.</p><p>Rangka takes its name from a Southeast Asian word for <em>frame</em>: the part of a building you no longer see once the walls and roof are on, but the part that decides whether everything stands straight. From our first project, we have held design and construction under one contract, so a single party answers for the drawings, the cost and the schedule.</p><p>Today Rangka has completed more than 140 projects from offices in Houston, Atlanta and Mobile, with 22.6 million sq ft of floor area built. We have added MEP, site infrastructure and structural retrofit capabilities, but the way we work has not changed: costs locked in at design, progress reported every week, and the job finished only when the warranty period ends.</p>',
                ],
                'vision' => 'To be the most trusted design-build contractor in the industrial parks of the US South by 2030, measured by projects delivered on time and workers who go home safe.',
                'mission' => [
                    'Lock in cost and schedule at the design stage, then report actual progress every week.',
                    'Put safety ahead of the schedule, on every site and for every subcontractor.',
                    'Hand over buildings complete with documents, training and maintenance support, not just a set of keys.',
                ],
                'values' => [
                    ['title' => 'Precise', 'text' => 'Drawings, quantities and schedules are measured, not guessed. Every number we give you can be traced back to a drawing and a calculation.'],
                    ['title' => 'Safe', 'text' => 'Safety comes before the schedule. Anyone on site has the right to stop unsafe work without asking for permission first.'],
                    ['title' => 'Open', 'text' => 'We show you the cost breakdown and progress as they are, including when work has fallen behind and how we plan to recover it.'],
                    ['title' => 'Complete', 'text' => 'Our work is done when the building is handed over and the warranty period has ended. Not when the last invoice is paid.'],
                ],
                'milestones' => [
                    // REPLACE: tahun dan peristiwa fiktif
                    ['year' => '2009', 'title' => 'Rangka is founded', 'text' => 'The first office opens in Houston with a team of nine and one 35,000 sq ft warehouse project in Pasadena, Texas.'],
                    ['year' => '2011', 'title' => 'First design-build contract', 'text' => 'A 90,000 sq ft component factory in Conroe is handed over two weeks ahead of the contract schedule.'],
                    ['year' => '2014', 'title' => 'In-house design team', 'text' => 'Elena Marquez joins and builds our own structural and MEP design team, bringing drawings and estimates under one roof.'],
                    ['year' => '2017', 'title' => 'Atlanta office', 'text' => 'A second office opens to serve the industrial corridors of the Southeast.'],
                    ['year' => '2019', 'title' => 'ISO 9001, 14001 and 45001', 'text' => 'Our quality, environmental and health and safety management systems are certified as one integrated system.'],
                    ['year' => '2022', 'title' => 'Mobile office', 'text' => 'We open on the Alabama Gulf Coast to serve shipyards, electronics manufacturers and logistics operators.'],
                    ['year' => '2026', 'title' => '140th project and Gold safety', 'text' => 'Rangka hands over its 140th project and earns a Gold rating in a third-party contractor safety audit.'],
                ],
                'team' => [
                    'eyebrow' => 'Leadership',
                    'title' => 'The people you meet in the boardroom are the people you meet on site.',
                    'text' => 'Civil and structural engineers, safety specialists, project managers and estimators. Every client knows their project manager by name, and knows which number to call.',
                ],
                'recognition' => ['eyebrow' => 'Recognition', 'title' => 'Certifications, partnerships and awards.'],
            ],
        ],
    ],

    'services' => [
        'title' => ['id' => 'Layanan', 'en' => 'Services'],
        'subtitle' => [
            'id' => 'Enam layanan konstruksi untuk bangunan industri dan komersial, dari studi kelayakan sampai akhir masa garansi. Satu kontrak, satu tim yang bertanggung jawab.',
            'en' => 'Six construction services for industrial and commercial buildings, from feasibility to the end of the warranty period. One contract, one accountable team.',
        ],
        'seo' => [
            'title' => ['id' => 'Layanan Design-Build dan Konstruksi Industri | Rangka', 'en' => 'Design-Build and Industrial Construction Services | Rangka'],
            'description' => [
                'id' => 'Design-build, pabrik dan gudang, gedung komersial, instalasi MEP, infrastruktur kawasan, serta perkuatan struktur dan renovasi.',
                'en' => 'Design-build, factories and warehouses, commercial buildings, MEP installation, industrial park infrastructure, and structural retrofit and renovation.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Mulai dari lahan kosong atau bangunan tua. Sisanya kami yang urus.',
                'intro_text' => 'Sebagian klien datang dengan sebidang lahan dan tanggal mulai produksi. Yang lain punya pabrik lama yang kini harus menahan mesin baru. Dari mana pun Anda mulai, Anda mendapat satu manajer proyek, satu jadwal induk, dan harga yang disepakati sebelum pekerjaan dimulai.',
                'industries_title' => 'Industri yang kami kenal dari dalam',
            ],
            'en' => [
                'intro_title' => 'Start from bare land or an aging building. We will handle the rest.',
                'intro_text' => 'Some clients come to us with a parcel of land and a production start date. Others have an older factory that now has to carry new machinery. Wherever you start, you get one project manager, one master schedule and a price agreed before any work begins.',
                'industries_title' => 'Industries we know from the inside',
            ],
        ],
    ],

    'cases' => [
        'title' => ['id' => 'Studi Kasus', 'en' => 'Case Studies'],
        'subtitle' => [
            'id' => 'Angka dari proyek nyata: luas lantai, durasi, selisih biaya, dan apa yang kami pelajari di lapangan.',
            'en' => 'Numbers from real projects: floor area, duration, cost variance and what we learned on site.',
        ],
        'seo' => [
            'title' => ['id' => 'Studi Kasus Proyek Pabrik, Gudang & Kantor | Rangka', 'en' => 'Factory, Warehouse & Office Project Case Studies | Rangka'],
            'description' => [
                'id' => 'Cold storage, pabrik makanan, gedung kantor, perkuatan struktur, dan infrastruktur kawasan. Lihat angka di balik proyek yang diselesaikan Rangka.',
                'en' => 'Cold storage, a food factory, an office building, a structural retrofit and park infrastructure. See the numbers behind the projects Rangka has delivered.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Setiap proyek dimulai dari tanggal yang tidak bisa bergeser.',
                'intro_text' => 'Kami menguraikan konteks, keputusan teknis, dan hasilnya dalam angka: luas lantai, durasi, biaya, dan jam kerja aman. Sebagian nama dan detail disamarkan atas permintaan klien, tetapi angkanya tidak pernah dipoles.',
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
            'id' => 'Catatan tentang manajemen proyek, rekayasa, serta keselamatan dan mutu, ditulis oleh engineer dan manajer yang menanganinya setiap hari.',
            'en' => 'Notes on project delivery, engineering, and safety and quality, written by the engineers and managers who deal with them every day.',
        ],
        'seo' => [
            'title' => ['id' => 'Wawasan Konstruksi: Design-Build, Rekayasa, Keselamatan | Rangka', 'en' => 'Construction Insights: Design-Build, Engineering, Safety | Rangka'],
            'description' => [
                'id' => 'Panduan praktis tentang design-build, spesifikasi teknis, dan keselamatan lapangan bagi pemilik pabrik, gudang, dan gedung. Ringkas dan dari lapangan.',
                'en' => 'Practical guides to design-build, technical specifications and site safety for factory, warehouse and building owners. Concise and drawn from the field.',
            ],
        ],
        'content' => [
            'id' => [
                'newsletter_title' => 'Catatan lapangan, sebulan sekali.',
                'newsletter_text' => 'Satu email di awal bulan: pelajaran dari proyek kami, kode dan standar bangunan yang berubah, dan apa yang perlu disiapkan sebelum membangun. Tanpa promosi, bisa berhenti kapan saja.',
            ],
            'en' => [
                'newsletter_title' => 'Field notes, once a month.',
                'newsletter_text' => 'One email at the start of each month: lessons from our projects, the building codes and standards that have changed, and what to prepare before you build. No sales pitch, unsubscribe at any time.',
            ],
        ],
    ],

    'careers' => [
        'title' => ['id' => 'Karier', 'en' => 'Careers'],
        'subtitle' => [
            'id' => 'Bergabunglah dengan tim yang membangun pabrik dan kantor dengan cara yang benar. Anda belajar langsung dari engineer senior, di kantor dan di lapangan.',
            'en' => 'Join a team that builds factories and offices the right way. You learn directly from senior engineers, in the office and on site.',
        ],
        'seo' => [
            'title' => ['id' => 'Karier di Rangka | Kontraktor Design-Build di Houston', 'en' => 'Careers at Rangka | Design-Build Contractor in Houston'],
            'description' => [
                'id' => 'Lowongan field engineer, estimator, manajer keselamatan, dan modeler BIM di Rangka. Mentor senior, sertifikasi dibiayai, tiga kantor.',
                'en' => 'Openings for field engineers, estimators, safety managers and BIM modelers at Rangka. Senior mentors, funded certification, three offices.',
            ],
        ],
        'content' => [
            'id' => [
                'culture' => [
                    'eyebrow' => 'Cara kami bekerja',
                    'title' => 'Belajar langsung dari engineer senior, sejak minggu pertama.',
                    'text' => 'Di Rangka, engineer junior ikut rapat koordinasi mingguan, memeriksa tulangan sebelum setiap pengecoran, dan menerima masukan tertulis dari manajer proyeknya. Timnya cukup kecil untuk saling mengenal nama, dan cukup besar untuk memberi Anda proyek yang menantang.',
                ],
                'benefits' => [
                    ['title' => 'Sertifikasi dibiayai', 'text' => 'Kami menanggung biaya pelatihan dan ujian untuk lisensi PE, kredensial keselamatan, atau PMP, ditambah waktu belajar sebelum ujian.', 'icon' => 'GraduationCap'],
                    ['title' => 'Mentor senior', 'text' => 'Setiap engineer junior dipasangkan dengan manajer proyek atau engineer senior, dengan sesi empat mata setiap bulan.', 'icon' => 'Users'],
                    ['title' => 'Sesi Kamis', 'text' => 'Satu jam setiap Kamis untuk membedah masalah lapangan nyata, dari pelat retak hingga benturan MEP, bersama rekan dari berbagai proyek.', 'icon' => 'BookOpen'],
                    ['title' => 'Tunjangan proyek', 'text' => 'Uang harian, akomodasi, dan perjalanan untuk penugasan luar kota, dengan jadwal pulang rutin yang disepakati sejak awal.', 'icon' => 'Briefcase'],
                    ['title' => 'Kesehatan keluarga', 'text' => 'Asuransi kesehatan, gigi, dan mata untuk Anda, pasangan, dan anak-anak, serta 401(k) dengan kontribusi perusahaan.', 'icon' => 'HeartPulse'],
                    ['title' => 'Perlindungan penuh saat bekerja', 'text' => 'Alat pelindung diri bersertifikat dari perusahaan, ditambah asuransi kecelakaan bagi semua karyawan di lokasi kami.', 'icon' => 'ShieldCheck'],
                ],
                'values_title' => 'Nilai yang kami jalankan setiap hari',
                'openings_title' => 'Lowongan terbuka',
                'empty_text' => 'Saat ini belum ada lowongan terbuka. Kirim CV Anda ke careers@rangkabuild.example; kami menyimpannya selama 12 bulan dan akan menghubungi Anda saat ada posisi yang cocok.',
                'process' => [
                    ['title' => 'Lamar', 'text' => 'Isi formulir dan unggah CV Anda. Kami membaca setiap lamaran dan membalas dalam 5 hari kerja.'],
                    ['title' => 'Latihan teknis', 'text' => 'Anda menerima soal lapangan singkat, seperti membaca gambar kerja atau menghitung volume, untuk diselesaikan dalam 3 hari. Yang kami nilai cara berpikir Anda, bukan hafalan.'],
                    ['title' => 'Wawancara & kunjungan lokasi', 'text' => 'Percakapan 60 menit dengan manajer proyek dan direktur terkait, dilanjutkan kunjungan singkat ke salah satu lokasi proyek kami.'],
                    ['title' => 'Penawaran', 'text' => 'Anda menerima keputusan dalam seminggu setelah wawancara, lengkap dengan rincian paket dan tanggal mulai.'],
                ],
            ],
            'en' => [
                'culture' => [
                    'eyebrow' => 'How we work',
                    'title' => 'Learn directly from senior engineers, from your first week.',
                    'text' => 'At Rangka, junior engineers sit in on weekly coordination meetings, check rebar before every pour and receive written feedback from their project manager. The team is small enough to know everyone by name, and big enough to give you projects that stretch you.',
                ],
                'benefits' => [
                    ['title' => 'Funded certification', 'text' => 'We cover training and exam fees for your PE license, safety credentials or PMP, plus study time before exams.', 'icon' => 'GraduationCap'],
                    ['title' => 'A senior mentor', 'text' => 'Every junior engineer is paired with a project manager or senior engineer, with a one-on-one session every month.', 'icon' => 'Users'],
                    ['title' => 'Thursday sessions', 'text' => 'One hour every Thursday to take apart a real site problem, from a cracked slab to an MEP clash, with colleagues from across our projects.', 'icon' => 'BookOpen'],
                    ['title' => 'Project allowances', 'text' => 'Per diem, housing and travel for out-of-town postings, with regular trips home agreed from the start.', 'icon' => 'Briefcase'],
                    ['title' => 'Family health coverage', 'text' => 'Medical, dental and vision insurance for you, your partner and your children, plus a 401(k) with company match.', 'icon' => 'HeartPulse'],
                    ['title' => 'Full protection at work', 'text' => 'Certified personal protective equipment provided by the company, plus accident insurance for every employee on our sites.', 'icon' => 'ShieldCheck'],
                ],
                'values_title' => 'The values we work by every day',
                'openings_title' => 'Open roles',
                'empty_text' => 'There are no open roles right now. Send your resume to careers@rangkabuild.example; we keep it on file for 12 months and will get in touch when a suitable role opens.',
                'process' => [
                    ['title' => 'Apply', 'text' => 'Fill in the form and upload your resume. We read every application and reply within 5 business days.'],
                    ['title' => 'Technical exercise', 'text' => 'You receive a short site problem, such as reading a working drawing or taking off quantities, to complete within 3 days. We assess how you think, not what you have memorized.'],
                    ['title' => 'Interview & site visit', 'text' => 'A 60-minute conversation with a project manager and the relevant director, followed by a short visit to one of our project sites.'],
                    ['title' => 'Offer', 'text' => 'You hear our decision within a week of the interview, with full package details and a start date.'],
                ],
            ],
        ],
    ],

    'contact' => [
        'title' => ['id' => 'Kontak', 'en' => 'Contact'],
        'subtitle' => [
            'id' => 'Ceritakan proyek Anda dalam beberapa kalimat. Manajer proyek yang tepat akan menghubungi Anda dalam satu hari kerja.',
            'en' => 'Tell us about your project in a few sentences. The right project manager will contact you within one business day.',
        ],
        'seo' => [
            'title' => ['id' => 'Kontak Rangka | Jadwalkan Survei Lokasi', 'en' => 'Contact Rangka | Book a Site Survey'],
            'description' => [
                'id' => 'Jadwalkan survei lokasi, minta proposal, atau telepon Rangka. Kantor di Houston, Atlanta, dan Mobile. Dibalas dalam satu hari kerja.',
                'en' => 'Book a site survey, request a proposal or call Rangka directly. Offices in Houston, Atlanta and Mobile. Replies within one business day.',
            ],
        ],
        'content' => [
            'id' => [
                'form_title' => 'Ceritakan proyek Anda',
                'form_text' => 'Tiga langkah singkat, sekitar dua menit. Tidak perlu melampirkan gambar, data tanah, atau dokumen tender pada tahap ini; setelah kami memahami kebutuhan Anda, kami akan memintanya lewat saluran yang aman.',
                'response_promise' => 'Kami membalas dalam satu hari kerja',
                'branches_title' => 'Kantor kami',
                'thank_you_title' => 'Terima kasih. Pesan Anda sudah kami terima.',
                'thank_you_text' => 'Salinan ringkasan permintaan sedang dikirim ke email Anda. Jika ada yang mendesak, seperti tenggat tender yang tinggal beberapa hari, telepon kami langsung di +1 (713) 555-0120.',
                'thank_you_next' => [
                    'Manajer proyek yang relevan membaca permintaan Anda dan menghubungi Anda dalam satu hari kerja.',
                    'Kami menjadwalkan survei lokasi atau rapat awal, di lokasi atau daring, pada waktu yang cocok bagi Anda.',
                    'Setelah survei, Anda menerima lingkup awal, estimasi biaya, dan jadwal induk, tanpa kewajiban.',
                ],
            ],
            'en' => [
                'form_title' => 'Tell us about your project',
                'form_text' => 'Three short steps, about two minutes. There is no need to attach drawings, soil data or bid documents at this stage; once we understand your needs, we will request them through a secure channel.',
                'response_promise' => 'We reply within one business day',
                'branches_title' => 'Our offices',
                'thank_you_title' => 'Thank you. We have received your message.',
                'thank_you_text' => 'A copy of your request summary is on its way to your inbox. If something is urgent, such as a bid deadline only days away, call us directly at +1 (713) 555-0120.',
                'thank_you_next' => [
                    'The relevant project manager reads your request and contacts you within one business day.',
                    'We book a site survey or kick-off meeting, on site or online, at a time that suits you.',
                    'After the survey, you receive an initial scope, cost estimate and master schedule, with no obligation.',
                ],
            ],
        ],
    ],

    // REPLACE: teks contoh. Minta penasihat hukum Anda meninjaunya sebelum dipublikasikan.
    'privacy' => [
        'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy'],
        'subtitle' => [
            'id' => 'Cara kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda, serta pilihan yang Anda miliki berdasarkan hukum privasi yang berlaku.',
            'en' => 'How we collect, use and protect your personal information, and the choices you have under applicable privacy laws.',
        ],
        'seo' => [
            'title' => ['id' => 'Kebijakan Privasi | Rangka Design-Build', 'en' => 'Privacy Policy | Rangka Design-Build'],
            'description' => [
                'id' => 'Kebijakan privasi Rangka Design-Build, Inc.: data yang kami kumpulkan, cookie dan analitik, alasan pemakaian, masa simpan, dan hak privasi Anda.',
                'en' => 'Rangka Design-Build, Inc. privacy policy: the data we collect, cookies and analytics, why we use it, retention, and your privacy rights.',
            ],
        ],
        'content' => [
            'id' => [
                'body' => '<p><strong>Terakhir diperbarui: 1 Desember 2026.</strong></p><p>Kebijakan ini menjelaskan bagaimana Rangka Design-Build, Inc. ("Rangka", "kami") menangani informasi pribadi Anda saat Anda mengunjungi situs ini, meminta proposal atau survei lokasi, mengirim dokumen tender, atau melamar pekerjaan. Rangka menentukan bagaimana dan mengapa informasi tersebut digunakan, dan bertanggung jawab atasnya berdasarkan hukum privasi yang berlaku.</p><h2>1. Data yang kami kumpulkan</h2><h3>Data yang Anda berikan</h3><ul><li><strong>Permintaan proposal dan survei lokasi:</strong> nama, email, nomor telepon, nama perusahaan, jabatan, ukuran perusahaan, jenis proyek, layanan yang diminati, perkiraan anggaran dan waktu, serta pesan Anda, termasuk gambaran umum lokasi proyek.</li><li><strong>Dokumen tender dan proyek:</strong> gambar, spesifikasi, data tanah, dan dokumen tender yang Anda kirim lewat saluran kami, termasuk nama dan kontak orang yang tercantum di dalamnya.</li><li><strong>Kunjungan lokasi:</strong> nama, organisasi, dan data yang diperlukan untuk akses serta orientasi keselamatan saat Anda atau tamu Anda mengunjungi lokasi proyek kami.</li><li><strong>Lamaran kerja:</strong> nama, kontak, profil LinkedIn, portofolio, surat lamaran, dan CV, termasuk pendidikan, sertifikasi, dan riwayat kerja di dalamnya.</li><li><strong>Newsletter:</strong> alamat email dan pilihan bahasa.</li></ul><p>Mohon tidak mengirim nomor identitas pemerintah, data keuangan, atau dokumen tender lewat formulir situs. Dokumen semacam itu akan kami minta lewat saluran aman bila benar-benar diperlukan.</p><h3>Data yang terkumpul otomatis</h3><p>Alamat IP, jenis peramban dan perangkat, halaman yang dikunjungi, halaman perujuk, parameter kampanye (UTM), dan waktu kunjungan. Data ini kami pakai untuk keamanan, mencegah penyalahgunaan formulir, dan, bila Anda setuju, untuk analitik.</p><h2>2. Cookie dan analitik</h2><p>Kami memakai dua jenis cookie:</p><ul><li><strong>Cookie esensial</strong> untuk sesi, keamanan formulir, dan pilihan bahasa Anda. Cookie ini diperlukan agar situs berfungsi dan selalu aktif.</li><li><strong>Cookie analitik dan pemasaran</strong>, yaitu Google Analytics 4 dan Meta Pixel. Keduanya <strong>hanya dimuat setelah Anda menyetujui</strong> lewat banner cookie.</li></ul><p>Anda bisa menarik persetujuan kapan saja lewat tautan "Pengaturan cookie" di bagian bawah setiap halaman. Penarikan persetujuan tidak memengaruhi keabsahan pemrosesan yang dilakukan sebelumnya.</p><h2>3. Mengapa kami menggunakan data Anda</h2><ul><li><strong>Menjawab permintaan proposal, menjadwalkan survei lokasi, dan menilai dokumen tender:</strong> persetujuan Anda dan langkah yang Anda minta sebelum kontrak dibuat.</li><li><strong>Mengerjakan proyek klien</strong>, termasuk masa garansi: pelaksanaan kontrak.</li><li><strong>Mengelola akses dan keselamatan di lokasi proyek:</strong> kewajiban hukum kami di bidang keselamatan kerja dan kepentingan sah kami.</li><li><strong>Rekrutmen:</strong> persetujuan Anda dan langkah sebelum hubungan kerja.</li><li><strong>Mengirim newsletter:</strong> persetujuan Anda, yang bisa ditarik lewat tautan berhenti berlangganan.</li><li><strong>Analitik dan pengukuran iklan:</strong> persetujuan Anda lewat banner cookie.</li><li><strong>Keamanan situs dan pencegahan penipuan:</strong> kepentingan sah kami.</li><li><strong>Kepatuhan terhadap hukum</strong>, termasuk kewajiban menyimpan catatan: kewajiban hukum.</li></ul><h2>4. Berapa lama data disimpan</h2><ul><li>Permintaan proposal dan dokumen tender yang tidak berujung kontrak: 24 bulan sejak kontak terakhir.</li><li>Catatan kunjungan lokasi: 12 bulan sejak kunjungan, kecuali diperlukan lebih lama untuk menyelidiki insiden.</li><li>Lamaran kerja: 12 bulan setelah proses seleksi berakhir, atau lebih lama bila hukum mewajibkan atau Anda menyetujuinya untuk lowongan mendatang.</li><li>Catatan kontrak proyek: selama masa kontrak, masa garansi, dan jangka waktu pertanggungjawaban serta penyimpanan yang ditetapkan hukum.</li><li>Data analitik: paling lama 14 bulan, sesuai pengaturan retensi alat analitik kami.</li></ul><p>Setelah masa simpan berakhir, data dihapus atau dianonimkan.</p><h2>5. Dengan siapa kami berbagi data</h2><p>Kami <strong>tidak menjual</strong> informasi pribadi Anda demi uang. Kami hanya membagikannya kepada:</p><ul><li>Penyedia layanan yang mendukung operasional kami, seperti hosting, email, dan manajemen hubungan pelanggan, dengan perjanjian tertulis yang mewajibkan kerahasiaan dan keamanan.</li><li>Konsultan dan subkontraktor yang mengerjakan proyek Anda, sebatas kebutuhan pekerjaan dan dengan kewajiban kerahasiaan.</li><li>Google dan Meta, hanya untuk data analitik dan pemasaran, dan hanya bila Anda menyetujuinya.</li><li>Lembaga pemerintah atau penegak hukum, bila diwajibkan hukum.</li></ul><p>Sebagian penyedia layanan dapat menyimpan data di negara lain. Bila itu terjadi, kami menerapkan pengaman kontraktual dan teknis yang sesuai untuk melindungi informasi Anda, sebagaimana diwajibkan hukum yang berlaku.</p><h2>6. Hak privasi Anda</h2><p>Tergantung tempat tinggal Anda, Anda dapat berhak untuk:</p><ul><li>mengetahui bagaimana data Anda digunakan dan memperoleh salinannya;</li><li>memperbaiki data yang tidak akurat atau tidak lengkap;</li><li>meminta kami menghapus data Anda;</li><li>menarik persetujuan yang telah Anda berikan;</li><li>membatasi atau menolak pemrosesan tertentu;</li><li>menolak iklan bertarget dan keputusan yang sepenuhnya otomatis;</li><li>menerima data Anda dalam format umum yang dapat dibaca mesin;</li><li>mengajukan banding atas keputusan kami atau mengadu kepada otoritas yang berwenang.</li></ul><p>Kirim permintaan Anda ke alamat di bagian 8. Kami akan memverifikasi identitas Anda dan menjawab dalam batas waktu yang ditetapkan hukum yang berlaku. Kami tidak akan memperlakukan Anda berbeda karena menggunakan hak Anda.</p><h2>7. Keamanan</h2><p>Pengamanan kami mencakup enkripsi saat transit dan saat tersimpan, kontrol akses berbasis peran, autentikasi dua faktor untuk panel admin, pencatatan aktivitas, ruang dokumen proyek yang hanya bisa diakses tim proyek terkait, dan perjanjian kerahasiaan bagi setiap karyawan.</p><p>Jika terjadi pelanggaran keamanan yang memengaruhi informasi pribadi Anda, kami akan memberi tahu Anda dan otoritas terkait tanpa penundaan yang tidak semestinya, sebagaimana diwajibkan hukum yang berlaku.</p><h2>8. Hubungi kami</h2><p>Pertanyaan atau permintaan tentang informasi pribadi Anda dapat dikirim ke tim privasi kami di <a href="mailto:privacy@rangkabuild.example">privacy@rangkabuild.example</a> atau lewat pos ke Kantor Pusat Houston (alamat lengkap ada di halaman <a href="/id/kontak">Kontak</a>).</p><h2>9. Perubahan kebijakan</h2><p>Kami dapat memperbarui kebijakan ini seiring perubahan peraturan atau layanan kami. Tanggal pembaruan terakhir selalu tercantum di bagian atas halaman ini. Untuk perubahan penting, kami akan memberi tahu lewat situs ini, atau lewat email bila Anda berlangganan newsletter kami.</p>',
            ],
            'en' => [
                'body' => '<p><strong>Last updated: Dec 1, 2026.</strong></p><p>This policy explains how Rangka Design-Build, Inc. ("Rangka", "we") handles your personal information when you visit this website, request a proposal or site survey, send us bid documents or apply for a job. Rangka decides how and why that information is used, and is responsible for it under applicable privacy laws.</p><h2>1. The data we collect</h2><h3>Data you give us</h3><ul><li><strong>Proposal and site survey requests:</strong> name, email, phone number, company name, job title, company size, the type of project, the service you are interested in, indicative budget and timeline, and your message, including general details about the project site.</li><li><strong>Bid and project documents:</strong> drawings, specifications, soil data and bid documents you send through the channels we provide, including the names and contact details of people listed in them.</li><li><strong>Site visits:</strong> name, organization and the details needed for site access and safety orientation when you or your guests visit one of our project sites.</li><li><strong>Job applications:</strong> name, contact details, LinkedIn profile, portfolio, cover letter and resume, including the education, certifications and employment history it contains.</li><li><strong>Newsletter:</strong> email address and language preference.</li></ul><p>Please do not send government ID numbers, financial data or bid documents through the website forms. We will request such documents through a secure channel where they are genuinely needed.</p><h3>Data collected automatically</h3><p>IP address, browser and device type, pages visited, referring page, campaign parameters (UTM) and time of visit. We use this data for security, to prevent form abuse and, if you consent, for analytics.</p><h2>2. Cookies and analytics</h2><p>We use two types of cookie:</p><ul><li><strong>Essential cookies</strong> for sessions, form security and your language choice. These are needed for the site to work and are always on.</li><li><strong>Analytics and marketing cookies</strong>, namely Google Analytics 4 and Meta Pixel. Both are <strong>loaded only after you give consent</strong> through the cookie banner.</li></ul><p>You can withdraw consent at any time via the "Cookie settings" link at the bottom of every page. Withdrawing consent does not affect the lawfulness of processing carried out before you withdrew it.</p><h2>3. Why we use your data</h2><ul><li><strong>Responding to proposal requests, scheduling site surveys and evaluating bid documents:</strong> your consent and steps you ask us to take before entering into a contract.</li><li><strong>Delivering client projects</strong>, including the warranty period: performance of a contract.</li><li><strong>Managing access and safety on project sites:</strong> our legal obligations on workplace safety, and our legitimate interests.</li><li><strong>Recruitment:</strong> your consent and steps taken before employment.</li><li><strong>Sending our newsletter:</strong> your consent, which you can withdraw through the unsubscribe link.</li><li><strong>Analytics and advertising measurement:</strong> your consent via the cookie banner.</li><li><strong>Website security and fraud prevention:</strong> our legitimate interests.</li><li><strong>Compliance with the law</strong>, including record-keeping duties: legal obligation.</li></ul><h2>4. How long we keep data</h2><ul><li>Proposal requests and bid documents that do not lead to a contract: 24 months from our last contact.</li><li>Site visit records: 12 months from the visit, unless needed for longer to investigate an incident.</li><li>Job applications: 12 months after the selection process ends, or longer where the law requires it or you agree to it for future openings.</li><li>Project contract records: for the contract term, the warranty period and the liability and record-keeping periods set by law.</li><li>Analytics data: no more than 14 months, in line with the retention settings of our analytics tools.</li></ul><p>When the retention period ends, data is deleted or anonymized.</p><h2>5. Who we share data with</h2><p>We <strong>do not sell</strong> your personal information for money. We share it only with:</p><ul><li>Service providers that support our operations, such as hosting, email and customer relationship management, under written agreements that require confidentiality and security.</li><li>Consultants and subcontractors working on your project, only as far as the work requires and under confidentiality obligations.</li><li>Google and Meta, for analytics and marketing data only and only where you have consented.</li><li>Government bodies or law enforcement authorities, where the law requires it.</li></ul><p>Some service providers may store data in other countries. Where this happens, we put appropriate contractual and technical safeguards in place to protect your information, as required by applicable law.</p><h2>6. Your privacy rights</h2><p>Depending on where you live, you may have the right to:</p><ul><li>know how your data is used and obtain a copy of it;</li><li>correct data that is inaccurate or incomplete;</li><li>ask us to delete your data;</li><li>withdraw consent you have given;</li><li>restrict or object to certain processing;</li><li>opt out of targeted advertising and solely automated decisions;</li><li>receive your data in a common, machine-readable format;</li><li>appeal our decision or complain to the relevant authority.</li></ul><p>Send your request to the address in section 8. We will verify your identity and respond within the time limits set by applicable law. We will not treat you differently for using your rights.</p><h2>7. Security</h2><p>Our safeguards include encryption in transit and at rest, role-based access control, two-factor authentication for the admin panel, activity logging, project document workspaces with access limited to each project team, and confidentiality agreements for every employee.</p><p>If a security breach affects your personal information, we will notify you and the relevant authorities without undue delay, as required by applicable law.</p><h2>8. Contact us</h2><p>Questions or requests about your personal information can be sent to our privacy team at <a href="mailto:privacy@rangkabuild.example">privacy@rangkabuild.example</a> or by mail to our Houston Head Office (full address on our <a href="/contact">Contact</a> page).</p><h2>9. Changes to this policy</h2><p>We may update this policy as regulations or our services change. The date of the latest update always appears at the top of this page. For material changes, we will give notice on this website, or by email if you subscribe to our newsletter.</p>',
            ],
        ],
    ],
];
