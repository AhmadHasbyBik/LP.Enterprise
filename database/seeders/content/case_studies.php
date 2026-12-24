<?php

// GANTI: seluruh studi kasus di bawah ini fiktif (nama klien, angka, kutipan, dan narasi).
// Ganti dengan studi kasus asli yang sudah disetujui klien sebelum situs dipublikasikan.

return [
    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'design-build',
        'featured' => true,
        'client_name' => 'PT Cakra Logistik Terpadu',
        'industry' => [
            'id' => 'Logistik Rantai Dingin',
            'en' => 'Cold Chain Logistics',
        ],
        'year' => 2025,
        'duration' => ['id' => '11 bulan', 'en' => '11 months'],
        'title' => [
            'id' => 'Cold storage 18.000 m² di Cikarang beroperasi dalam 11 bulan',
            'en' => 'An 18,000 m² cold store in Cikarang running in 11 months',
        ],
        'slug' => [
            'id' => 'cold-storage-18000-m2-cikarang-11-bulan',
            'en' => 'cikarang-cold-storage-18000-m2-11-months',
        ],
        'summary' => [
            'id' => 'Operator logistik rantai dingin ini butuh gudang beku dan gudang distribusi sebelum kontrak dengan dua peritel besar dimulai. Dengan skema rancang-bangun dan harga terkunci sejak desain, fasilitas 18.000 m² beroperasi dalam 11 bulan, hemat Rp9,6 miliar dari anggaran awal.',
            'en' => 'This cold chain operator needed a frozen store and distribution warehouse in place before contracts with two major retailers began. Under a design-build contract with the price locked at design stage, the 18,000 m² facility was running in 11 months, IDR 9.6 bn under the original budget.',
        ],
        'challenge' => [
            'id' => '<p>Cakra sudah menandatangani kontrak distribusi dengan dua jaringan ritel yang mulai berlaku 12 bulan kemudian. Lahannya ada, tetapi gambar belum ada, dan tanah di lokasi adalah lempung lunak bekas sawah dengan muka air tanah dangkal.</p>'
                .'<p>Cold storage bukan gudang biasa. Ruang beku −25 °C bisa mengangkat lantainya sendiri bila tanah di bawahnya membeku (frost heave), panel insulasi harus kedap uap air, dan pendinginnya baru bisa diuji setelah bangunan tertutup rapat. Dengan tender terpisah untuk desain, struktur, dan refrigerasi, jadwal 12 bulan hampir tidak masuk akal.</p>',
            'en' => '<p>Cakra had signed distribution contracts with two retail chains that would start in 12 months. It had the land, but no drawings, and the site was soft clay on former paddy fields with a shallow water table.</p>'
                .'<p>A cold store is not an ordinary warehouse. A −25 °C chamber can lift its own floor if the ground beneath it freezes (frost heave), the insulated panels have to be vapour-tight, and the refrigeration can only be commissioned once the building is fully sealed. With separate tenders for design, structure and refrigeration, a 12-month programme was close to impossible.</p>',
        ],
        'solution' => [
            'id' => '<p>Satu kontrak rancang-bangun, satu penanggung jawab, dan harga yang dikunci begitu desain konsep disetujui.</p>'
                .'<ul>'
                .'<li>Desain konsep dan RAB terbuka (open book) dalam 6 minggu, lalu harga lump sum dikunci sebelum pekerjaan fisik dimulai.</li>'
                .'<li>Fondasi tiang pancang spun pile Ø400 mm sedalam 24 m, dipancang paralel dengan pengurusan PBG.</li>'
                .'<li>Rangka baja PEB bentang 48 m, panel PIR 150 mm untuk ruang beku, dan pemanas bawah lantai berbasis glikol untuk mencegah frost heave.</li>'
                .'<li>Pekerjaan refrigerasi, MEP, dan 24 dock leveler dikoordinasikan dalam satu model BIM sejak minggu pertama.</li>'
                .'</ul>',
            'en' => '<p>One design-build contract, one party accountable, and a price locked as soon as the concept design was approved.</p>'
                .'<ul>'
                .'<li>Concept design and an open-book cost plan in six weeks, then a lump-sum price locked before any work on site.</li>'
                .'<li>Ø400 mm spun piles driven to 24 m, running in parallel with the building permit (PBG) process.</li>'
                .'<li>A 48 m clear-span pre-engineered steel (PEB) frame, 150 mm PIR panels for the freezer and glycol underfloor heating to prevent frost heave.</li>'
                .'<li>Refrigeration, MEP and 24 dock levellers coordinated in a single BIM model from week one.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Mengapa tender terpisah tidak akan sempat</h2>'
                .'<p>Pola umum untuk gudang adalah: konsultan menggambar, pemilik menender, kontraktor membangun, lalu subkontraktor refrigerasi masuk paling akhir. Setiap serah terima antar pihak memakan waktu, dan setiap gambar yang tidak sinkron berakhir sebagai pekerjaan tambah. Untuk cold storage, risiko terbesar justru ada di sambungan antar pekerjaan: lantai, panel, pintu, dan pipa pendingin.</p>'
                .'<p>Cakra memilih rancang-bangun karena satu alasan sederhana: bila ada yang tidak cocok, hanya ada satu pihak yang harus membereskannya.</p>'
                .'<h2>Minggu 1–6: desain dan harga dikunci bersama</h2>'
                .'<p>Tim desain kami, dipimpin Direktur Teknik, menyusun tata letak berdasarkan alur palet harian Cakra, bukan sebaliknya. Kami membandingkan dua opsi struktur: beton konvensional dan baja PEB bentang lebar. PEB dipilih karena memangkas jumlah kolom di area rak dan mempercepat pemasangan atap sebelum musim hujan. Keputusan itu, ditambah penyederhanaan desain dock, menghemat Rp9,6 miliar atau sekitar 7,8% dari anggaran awal klien.</p>'
                .'<p>RAB dibuka per pos pekerjaan. Begitu desain konsep disetujui, harga lump sum dikunci dan hanya bisa berubah bila lingkup berubah atas permintaan klien.</p>'
                .'<h2>Bulan 2–5: tanah lunak dan fondasi</h2>'
                .'<p>Penyelidikan tanah (sondir dan bor) menunjukkan lapisan keras baru ditemukan di kedalaman 22–24 m. Kami memancang 1.180 titik spun pile sambil menunggu PBG terbit, dengan izin pemancangan awal yang sudah disepakati. Lantai ruang beku dibangun berlapis: pelat struktural, pipa pemanas glikol, insulasi XPS, lapisan kedap uap, lalu pelat atas dengan floor hardener.</p>'
                .'<h2>Bulan 6–11: menutup bangunan, menguji dingin</h2>'
                .'<p>Atap dan dinding panel tertutup pada bulan keenam, tepat sebelum hujan deras pertama. Setelah itu pekerjaan berjalan paralel: refrigerasi, sprinkler, hydrant, listrik, dan dock leveler. Ruang beku diturunkan suhunya secara bertahap 3–5 °C per hari agar panel dan lantai tidak retak karena kejutan suhu. Uji kinerja 72 jam selesai di bulan kesebelas, dan SLF terbit dua minggu setelah serah terima pertama.</p>'
                .'<h2>K3 sepanjang proyek</h2>'
                .'<p>Pekerjaan di ketinggian dan pemasangan panel besar adalah risiko utama di proyek ini. Setiap pengangkatan di atas 2 ton memakai lifting plan tertulis, dan pekerjaan atap berhenti bila angin melewati batas. Hasilnya, 612.000 jam kerja tanpa kecelakaan hilang waktu.</p>',
            'en' => '<h2>Why separate tenders would not have made it</h2>'
                .'<p>The usual route for a warehouse goes like this: a consultant draws it, the owner tenders it, a contractor builds it, and the refrigeration subcontractor arrives last. Every hand-off takes time, and every drawing that does not match ends up as a variation. In a cold store, the biggest risks sit exactly at those interfaces: floor, panels, doors and refrigerant piping.</p>'
                .'<p>Cakra chose design-build for one simple reason: if something did not fit, only one party had to fix it.</p>'
                .'<h2>Weeks 1–6: design and price locked together</h2>'
                .'<p>Our design team, led by our Technical Director, built the layout around Cakra\'s daily pallet flow rather than the other way round. We compared two structural options: conventional concrete and a wide-span PEB steel frame. PEB won because it took columns out of the racking zone and got the roof on before the rainy season. That choice, together with a simpler dock design, saved IDR 9.6 bn, roughly 7.8% of the client\'s original budget.</p>'
                .'<p>The cost plan was open line by line. Once the concept design was approved, the lump-sum price was locked and could only change if the client changed the scope.</p>'
                .'<h2>Months 2–5: soft ground and foundations</h2>'
                .'<p>Soil investigation (CPT and boreholes) found firm strata only at 22–24 m. We drove 1,180 spun piles while the PBG permit was still in process, under an agreed early-piling approval. The freezer floor was built in layers: a structural slab, glycol heating pipes, XPS insulation, a vapour barrier, then a topping slab with floor hardener.</p>'
                .'<h2>Months 6–11: closing the envelope, pulling down the temperature</h2>'
                .'<p>The roof and wall panels were closed in month six, just before the first heavy rain. From then on, trades ran in parallel: refrigeration, sprinklers, hydrants, power and dock levellers. The freezer was pulled down gradually, 3–5 °C a day, so the panels and floor would not crack from thermal shock. A 72-hour performance test was completed in month eleven, and the certificate of occupancy (SLF) was issued two weeks after first handover.</p>'
                .'<h2>Safety throughout</h2>'
                .'<p>Work at height and lifting large panels were the main hazards on this job. Every lift over 2 tonnes had a written lifting plan, and roof work stopped whenever wind exceeded the limit. The result: 612,000 work hours without a lost-time injury.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 11, 'prefix' => '', 'suffix' => ['id' => ' bulan', 'en' => ' months'], 'decimals' => 0, 'label' => ['id' => 'dari desain konsep hingga beroperasi', 'en' => 'from concept design to operation']],
            ['value' => 9.6, 'prefix' => 'Rp', 'suffix' => ['id' => ' M', 'en' => ' bn'], 'decimals' => 1, 'label' => ['id' => 'penghematan dari value engineering', 'en' => 'saved through value engineering']],
            ['value' => 612000, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'jam kerja tanpa kecelakaan hilang waktu', 'en' => 'work hours without a lost-time injury']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Harga yang disepakati di minggu keenam adalah harga yang kami bayar di akhir. Ruang beku sudah stabil di −25 °C sebelum truk ritel pertama datang.',
                'en' => 'The price we agreed in week six was the price we paid at the end. The freezer was holding −25 °C before the first retail truck arrived.',
            ],
            'author_name' => 'Yohanes Hartanto',
            'author_role' => [
                'id' => 'Direktur Operasional, PT Cakra Logistik Terpadu',
                'en' => 'Operations Director, PT Cakra Logistik Terpadu',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Cold Storage 18.000 m² Cikarang dalam 11 Bulan | Rangka',
                'en' => 'Case Study: 18,000 m² Cikarang Cold Store in 11 Months',
            ],
            'description' => [
                'id' => 'Bagaimana skema rancang-bangun dengan harga terkunci menyelesaikan cold storage dan gudang distribusi 18.000 m² di Cikarang dalam 11 bulan, hemat Rp9,6 miliar.',
                'en' => 'How a design-build contract with a locked price delivered an 18,000 m² cold store and distribution warehouse in Cikarang in 11 months, IDR 9.6 bn under budget.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'industrial',
        'featured' => true,
        'client_name' => 'PT Sentosa Pangan Makmur',
        'industry' => [
            'id' => 'Makanan Olahan',
            'en' => 'Processed Food',
        ],
        'year' => 2024,
        'duration' => ['id' => '14 bulan', 'en' => '14 months'],
        'title' => [
            'id' => 'Pabrik pangan 24.000 m² diserahkan bertahap, produksi mulai dua minggu lebih awal',
            'en' => 'A 24,000 m² food plant handed over in phases, production starts two weeks early',
        ],
        'slug' => [
            'id' => 'pabrik-pangan-24000-m2-karawang-serah-terima-bertahap',
            'en' => 'karawang-food-plant-24000-m2-phased-handover',
        ],
        'summary' => [
            'id' => 'Mesin produksi dari Eropa sudah dipesan dengan tanggal kirim yang tidak bisa digeser. Dengan serah terima bertahap per zona, mesin terpasang sesuai jadwal dan produksi komersial dimulai dua minggu lebih cepat dari target.',
            'en' => 'Production lines from Europe had been ordered with a delivery date that could not move. By handing over the building zone by zone, the lines went in on schedule and commercial production started two weeks ahead of target.',
        ],
        'challenge' => [
            'id' => '<p>Sentosa membangun pabrik kedua di Karawang untuk produk beku dan siap saji. Desain sudah disiapkan konsultan klien, dan empat lini produksi dari Eropa dijadwalkan tiba di pelabuhan pada bulan kesembilan. Bila bangunan belum siap, mesin harus disimpan di gudang sewaan dengan biaya dan risiko kerusakan.</p>'
                .'<p>Pabrik pangan juga menuntut standar yang tidak ada di gudang biasa: lantai yang tahan bahan pembersih dan suhu panas, dinding yang mudah dicuci, zona bersih bertekanan positif, dan saluran pembuangan yang tidak menjadi sarang bakteri. Semua itu harus lolos audit keamanan pangan sebelum produksi pertama.</p>',
            'en' => '<p>Sentosa was building its second plant in Karawang for frozen and ready-to-eat products. The design had been prepared by the client\'s consultant, and four production lines from Europe were due at port in month nine. If the building was not ready, the machines would sit in rented storage, adding cost and risk of damage.</p>'
                .'<p>A food plant also calls for standards no ordinary warehouse needs: floors that stand up to cleaning chemicals and hot water, washable walls, positively pressurised clean zones, and drains that do not harbour bacteria. All of it had to pass a food safety audit before the first production run.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami membalik pertanyaannya: bukan kapan seluruh pabrik selesai, tetapi kapan zona pertama bisa menerima mesin.</p>'
                .'<ul>'
                .'<li>Membagi pabrik menjadi tiga zona serah terima, dengan zona produksi A diprioritaskan untuk pemasangan mesin.</li>'
                .'<li>Rangka baja PEB untuk aula produksi dan beton pracetak (precast) untuk gedung utilitas, agar pekerjaan bisa berjalan paralel.</li>'
                .'<li>Koordinasi MEP dan pondasi mesin dalam model BIM bersama vendor mesin sejak bulan kedua.</li>'
                .'<li>Kurva S dan laporan progres mingguan yang dibagikan langsung ke tim proyek klien.</li>'
                .'</ul>',
            'en' => '<p>We flipped the question: not when the whole plant would be finished, but when the first zone could take machines.</p>'
                .'<ul>'
                .'<li>Split the plant into three handover zones, with production zone A prioritised for machine installation.</li>'
                .'<li>PEB steel for the production hall and precast concrete for the utility building, so both could go up in parallel.</li>'
                .'<li>Coordinated MEP and machine foundations in a shared BIM model with the equipment vendor from month two.</li>'
                .'<li>A weekly S-curve and progress report shared directly with the client\'s project team.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Tanggal kirim mesin sebagai titik awal jadwal</h2>'
                .'<p>Jadwal proyek biasanya disusun dari depan: tanah, fondasi, struktur, atap, finishing. Di proyek ini kami menyusunnya dari belakang. Tanggal mesin tiba di Tanjung Priok adalah titik tetap, dan seluruh urutan pekerjaan di zona A diatur agar lantai, atap, utilitas, dan pondasi mesin siap dua minggu sebelumnya.</p>'
                .'<h2>Bulan 1–4: tanah, hujan, dan fondasi</h2>'
                .'<p>Pekerjaan tanah dimulai di akhir musim kemarau. Kami memadatkan timbunan per lapis 30 cm dengan uji kepadatan di setiap lapis, lalu memancang tiang pancang persegi 350 mm untuk area produksi dan utilitas. Saat hujan datang di bulan ketiga, drainase sementara sudah terpasang sehingga area kerja tidak tergenang lebih dari satu hari.</p>'
                .'<h2>Bulan 4–9: dua struktur berjalan paralel</h2>'
                .'<p>Rangka PEB aula produksi didirikan dalam tujuh minggu, sementara elemen pracetak gedung utilitas dicor di lokasi pabrikasi dan dipasang tanpa menunggu struktur utama. Shop drawing pondasi mesin dicek silang dengan data vendor di model BIM. Dua bentrokan antara saluran pembuangan dan pondasi mesin ditemukan di model, bukan di lapangan.</p>'
                .'<h2>Lantai dan zona bersih</h2>'
                .'<p>Lantai zona proses memakai pelapis polyurethane concrete setebal 9 mm yang tahan air panas hingga 80 °C, dengan kemiringan 1% ke saluran stainless steel. Dinding memakai panel sandwich food-grade, dan sistem HVAC menjaga tekanan positif di zona pengemasan. Semua material diajukan lebih dulu untuk persetujuan tim QA klien.</p>'
                .'<h2>Bulan 9–14: serah terima bertahap</h2>'
                .'<p>Zona A diserahkan di bulan kedelapan setengah, dua minggu sebelum mesin tiba. Sementara vendor memasang mesin, kami menyelesaikan zona B dan C dengan pembatas debu agar area mesin tetap bersih. Pekerjaan tambah selama proyek hanya 2,3% dari nilai kontrak, seluruhnya atas perubahan lingkup dari klien. Produksi komersial dimulai di bulan ketiga belas, lebih cepat dua minggu dari rencana klien, dan audit keamanan pangan lolos tanpa temuan mayor.</p>',
            'en' => '<h2>The machine delivery date as the starting point</h2>'
                .'<p>Construction programmes are usually built front to back: earthworks, foundations, structure, roof, finishes. On this project we built it back to front. The date the machines would land at Tanjung Priok was fixed, and every activity in zone A was sequenced so that the floor, roof, utilities and machine foundations were ready two weeks before.</p>'
                .'<h2>Months 1–4: earthworks, rain and foundations</h2>'
                .'<p>Earthworks began at the end of the dry season. Fill was compacted in 300 mm layers with a density test on every layer, followed by 350 mm square driven piles for the production and utility areas. When the rains came in month three, temporary drainage was already in, so no work area stayed flooded for more than a day.</p>'
                .'<h2>Months 4–9: two structures in parallel</h2>'
                .'<p>The PEB frame for the production hall went up in seven weeks, while the precast elements for the utility building were cast at the yard and erected without waiting for the main structure. Machine foundation shop drawings were checked against vendor data in the BIM model. Two clashes between drains and machine foundations were found in the model, not on site.</p>'
                .'<h2>Floors and clean zones</h2>'
                .'<p>Process area floors were finished with 9 mm polyurethane concrete rated for hot water up to 80 °C, laid at a 1% fall to stainless steel drains. Walls used food-grade sandwich panels, and the HVAC system kept the packing zone under positive pressure. Every material was submitted for the client QA team\'s approval first.</p>'
                .'<h2>Months 9–14: handing over in phases</h2>'
                .'<p>Zone A was handed over at month eight and a half, two weeks before the machines arrived. While the vendor installed the lines, we finished zones B and C behind dust barriers to keep the machine area clean. Variations over the whole job came to just 2.3% of the contract value, all of them client scope changes. Commercial production began in month thirteen, two weeks ahead of the client\'s plan, and the food safety audit passed with no major findings.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 2, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'produksi dimulai lebih awal dari target', 'en' => 'ahead of the target production start']],
            ['value' => 2.3, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'pekerjaan tambah terhadap nilai kontrak', 'en' => 'variations against contract value']],
            ['value' => 1100000, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'jam kerja tanpa kecelakaan hilang waktu', 'en' => 'work hours without a lost-time injury']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Kami menerima zona pertama dua minggu sebelum kontainer mesin tiba. Selama 14 bulan, kurva S yang kami terima setiap Senin selalu sama dengan yang kami lihat di lapangan.',
                'en' => 'We got the first zone two weeks before the machine containers arrived. For 14 months, the S-curve we received every Monday always matched what we saw on site.',
            ],
            'author_name' => 'Ratna Kusumawardhani',
            'author_role' => [
                'id' => 'Plant Manager, PT Sentosa Pangan Makmur',
                'en' => 'Plant Manager, PT Sentosa Pangan Makmur',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Pabrik Pangan 24.000 m² Karawang | Rangka',
                'en' => 'Case Study: 24,000 m² Food Plant in Karawang, Phased Handover',
            ],
            'description' => [
                'id' => 'Bagaimana serah terima bertahap per zona membuat mesin produksi terpasang tepat waktu dan pabrik makanan olahan 24.000 m² di Karawang berproduksi dua minggu lebih awal.',
                'en' => 'How zone-by-zone handover got production lines installed on time and a 24,000 m² processed food plant in Karawang running two weeks early.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'commercial',
        'featured' => true,
        'client_name' => 'PT Lintang Properti Jaya',
        'industry' => [
            'id' => 'Pengembang Properti Komersial',
            'en' => 'Commercial Property Development',
        ],
        'year' => 2024,
        'duration' => ['id' => '16 bulan', 'en' => '16 months'],
        'title' => [
            'id' => 'Gedung kantor 9 lantai di pusat Surabaya, tanpa satu pun klaim dari tetangga',
            'en' => 'A nine-storey office in central Surabaya, without a single claim from the neighbours',
        ],
        'slug' => [
            'id' => 'gedung-kantor-9-lantai-surabaya',
            'en' => 'nine-storey-office-building-surabaya',
        ],
        'summary' => [
            'id' => 'Lahan 2.400 m² yang diapit ruko tua dan sekolah, akses truk hanya malam hari, dan satu lantai basement di tanah berair. Gedung kantor 9 lantai ini selesai dalam 16 bulan, 1,8% di bawah nilai kontrak, tanpa klaim kerusakan dari bangunan sekitar.',
            'en' => 'A 2,400 m² plot squeezed between old shophouses and a school, truck access only at night, and a basement in waterlogged ground. This nine-storey office was finished in 16 months, 1.8% under contract value, with no damage claims from neighbouring buildings.',
        ],
        'challenge' => [
            'id' => '<p>Lintang membeli lahan di koridor bisnis Surabaya untuk gedung kantor sewa dengan satu basement parkir. Di sisi timur dan barat berdiri deretan ruko berumur lebih dari 40 tahun dengan fondasi dangkal, dan di seberang jalan ada sekolah dasar.</p>'
                .'<p>Peraturan setempat membatasi truk besar hanya boleh masuk pukul 22.00–05.00. Galian basement sedalam 4,5 m di tanah dengan muka air tanah 1,5 m berisiko menurunkan tanah di sekitarnya. Satu retakan di ruko tetangga bisa berujung pada penghentian proyek oleh warga.</p>',
            'en' => '<p>Lintang had bought a plot in a Surabaya business corridor for a leasable office building with one basement level of parking. On the east and west sides stood rows of shophouses more than 40 years old on shallow foundations, and across the street was a primary school.</p>'
                .'<p>Local rules only allowed heavy trucks in between 10 pm and 5 am. A 4.5 m basement dig in ground with the water table at 1.5 m risked settling the land around it. A single crack in a neighbour\'s shophouse could have ended with residents halting the project.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami memperlakukan tetangga sebagai pemangku kepentingan proyek, bukan gangguan.</p>'
                .'<ul>'
                .'<li>Survei kondisi awal (pre-construction survey) terdokumentasi foto dan disaksikan pemilik untuk 23 bangunan sekitar.</li>'
                .'<li>Fondasi bored pile dan dinding penahan secant pile untuk basement, tanpa getaran pemancangan.</li>'
                .'<li>Pemantauan penurunan dan kemiringan bangunan tetangga setiap minggu, dengan batas peringatan yang disepakati di awal.</li>'
                .'<li>Jadwal pengecoran dan pengiriman material yang disusun mengikuti jendela akses malam.</li>'
                .'</ul>',
            'en' => '<p>We treated the neighbours as project stakeholders, not as a nuisance.</p>'
                .'<ul>'
                .'<li>A pre-construction condition survey of 23 surrounding buildings, photographed and witnessed by the owners.</li>'
                .'<li>Bored pile foundations and a secant pile retaining wall for the basement, with no piling vibration.</li>'
                .'<li>Weekly settlement and tilt monitoring of neighbouring buildings, with alert limits agreed at the start.</li>'
                .'<li>Concrete pours and deliveries scheduled around the night access window.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Sebelum menggali, mendokumentasikan</h2>'
                .'<p>Retak rambut di bangunan tua hampir selalu ada sebelum proyek dimulai. Masalahnya, tanpa catatan, semua retakan akan dianggap akibat proyek. Dalam tiga minggu pertama, tim kami memotret dan mengukur kondisi 23 bangunan di sekitar lahan bersama pemilik atau penyewanya. Setiap lembar ditandatangani dua pihak dan salinannya diberikan ke pemilik bangunan.</p>'
                .'<h2>Basement tanpa getaran</h2>'
                .'<p>Tiang pancang akan lebih murah, tetapi getarannya berisiko bagi ruko berfondasi dangkal. Kami memakai bored pile Ø800 mm untuk struktur utama dan secant pile sebagai dinding penahan tanah yang sekaligus menahan rembesan air. Air tanah di dalam galian dipompa dengan sistem sumur dalam yang debitnya dibatasi, sementara 12 titik pemantau di bangunan tetangga dibaca setiap minggu. Penurunan maksimum yang tercatat 4 mm, jauh di bawah batas peringatan 15 mm.</p>'
                .'<h2>Membangun di jendela malam</h2>'
                .'<p>Semua pengecoran pelat dijadwalkan mulai pukul 22.00 dengan beton dari dua batching plant berbeda sebagai cadangan. Struktur memakai pelat datar dengan drop panel agar tinggi antarlantai lebih efisien dan bekisting bisa dipakai ulang. Siklus satu lantai turun dari 14 menjadi 9 hari setelah lantai ketiga.</p>'
                .'<h2>Fasad, MEP, dan efisiensi energi</h2>'
                .'<p>Fasad memakai curtain wall unitized dengan kaca low-E yang dirakit di pabrik dan dipasang dari dalam gedung, tanpa perancah di trotoar sekolah. Sistem pendingin VRF, hydrant, sprinkler, dan fire alarm diuji bersama sebelum pemeriksaan dinas pemadam kebakaran. Penggantian sistem pendingin dari chiller ke VRF, yang diusulkan tim kami di tahap shop drawing, menurunkan biaya sekaligus kebutuhan ruang mesin.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Gedung diserahkan pada bulan keenam belas dengan biaya akhir 1,8% di bawah nilai kontrak. SLF terbit tiga minggu setelah serah terima, dan sampai akhir masa pemeliharaan 12 bulan tidak ada satu pun klaim kerusakan dari tetangga.</p>',
            'en' => '<h2>Document before you dig</h2>'
                .'<p>Old buildings almost always have hairline cracks before a project starts. Without a record, every one of them will be blamed on the project. In the first three weeks, our team photographed and measured 23 surrounding buildings together with their owners or tenants. Each sheet was signed by both sides and the owner kept a copy.</p>'
                .'<h2>A basement without vibration</h2>'
                .'<p>Driven piles would have been cheaper, but their vibration was a real risk to shophouses on shallow footings. We used Ø800 mm bored piles for the main structure and a secant pile wall that both retained the soil and held back groundwater. Water inside the dig was pumped through deep wells with a capped discharge rate, while 12 monitoring points on neighbouring buildings were read every week. The largest settlement recorded was 4 mm, well under the 15 mm alert limit.</p>'
                .'<h2>Building in the night window</h2>'
                .'<p>Every slab pour was scheduled to start at 10 pm, with concrete from two separate batching plants for back-up. The structure used flat slabs with drop panels for a tighter floor-to-floor height and reusable formwork. The floor cycle dropped from 14 days to 9 after level three.</p>'
                .'<h2>Facade, MEP and energy</h2>'
                .'<p>The facade is a unitised curtain wall with low-E glass, factory-assembled and installed from inside the building, with no scaffolding over the school\'s pavement. VRF air conditioning, hydrants, sprinklers and fire alarms were tested together before the fire department inspection. Switching from a chiller to VRF, which our team proposed at shop drawing stage, cut cost and freed up plant room space.</p>'
                .'<h2>The outcome</h2>'
                .'<p>The building was handed over in month sixteen, with a final cost 1.8% below the contract value. The SLF was issued three weeks after handover, and through the end of the 12-month defects liability period there was not one damage claim from a neighbour.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 0, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'klaim kerusakan dari 23 bangunan sekitar', 'en' => 'damage claims from 23 neighbouring buildings']],
            ['value' => 1.8, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'biaya akhir di bawah nilai kontrak', 'en' => 'final cost below contract value']],
            ['value' => 9, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 0, 'label' => ['id' => 'siklus struktur per lantai, sebelumnya 14', 'en' => 'structural cycle per floor, down from 14']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Yang paling saya khawatirkan bukan gedungnya, tetapi tetangga. Survei di awal dan laporan pemantauan mingguan membuat kami selalu punya jawaban setiap kali warga bertanya.',
                'en' => 'What worried me most was not the building, it was the neighbours. The upfront survey and weekly monitoring reports meant we always had an answer whenever residents asked.',
            ],
            'author_name' => 'Stefanus Gunadi',
            'author_role' => [
                'id' => 'Direktur Pengembangan Proyek, PT Lintang Properti Jaya',
                'en' => 'Director of Project Development, PT Lintang Properti Jaya',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Gedung Kantor 9 Lantai di Surabaya | Rangka',
                'en' => 'Case Study: Nine-Storey Office in Central Surabaya',
            ],
            'description' => [
                'id' => 'Gedung kantor 9 lantai dengan basement di lahan sempit Surabaya selesai dalam 16 bulan, 1,8% di bawah kontrak, tanpa klaim kerusakan dari bangunan sekitar.',
                'en' => 'A nine-storey office with a basement on a tight Surabaya plot, finished in 16 months, 1.8% under contract and with no damage claims from neighbouring buildings.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'retrofit',
        'featured' => false,
        'client_name' => 'PT Bumi Tekstil Prima',
        'industry' => [
            'id' => 'Tekstil & Garmen',
            'en' => 'Textiles & Garments',
        ],
        'year' => 2025,
        'duration' => ['id' => '7 bulan', 'en' => '7 months'],
        'title' => [
            'id' => 'Pabrik tekstil era 1990-an diperkuat untuk mesin baru, tanpa menghentikan produksi',
            'en' => 'A 1990s textile mill strengthened for new machines without stopping production',
        ],
        'slug' => [
            'id' => 'perkuatan-struktur-pabrik-tekstil-bandung',
            'en' => 'bandung-textile-mill-structural-retrofit',
        ],
        'summary' => [
            'id' => 'Mesin tenun baru dua kali lebih berat dari yang lama, sementara lantai dan rangka atap pabrik dibangun tahun 1994. Perkuatan bertahap menaikkan daya dukung lantai dua setengah kali lipat dengan biaya 41% lebih rendah dari membongkar dan membangun ulang.',
            'en' => 'The new looms weighed twice as much as the old ones, and the mill\'s floor and roof trusses dated from 1994. A phased retrofit raised floor capacity two and a half times, at 41% less than the cost of demolishing and rebuilding.',
        ],
        'challenge' => [
            'id' => '<p>Bumi Tekstil berencana mengganti 180 mesin tenun dengan mesin air-jet generasi baru untuk menaikkan kapasitas. Mesin baru lebih berat dan bergetar lebih kuat. Lantai beton pabrik dirancang untuk beban 5 kN/m², dan sebagian kolom sudah menunjukkan retak dan karat tulangan di dekat saluran air.</p>'
                .'<p>Pilihan awal dari konsultan sebelumnya adalah membangun pabrik baru. Itu berarti investasi besar dan setahun tanpa kapasitas tambahan. Di sisi lain, pabrik lama berjalan tiga shift dan tidak boleh berhenti lebih dari akhir pekan.</p>',
            'en' => '<p>Bumi Tekstil planned to replace 180 looms with a new generation of air-jet machines to raise capacity. The new machines were heavier and vibrated harder. The mill\'s concrete floor had been designed for 5 kN/m², and some columns already showed cracking and corroded reinforcement near the water channels.</p>'
                .'<p>A previous consultant had recommended building a new mill. That meant a large investment and a year with no added capacity. Meanwhile, the existing mill ran three shifts and could not stop for longer than a weekend.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami mulai dengan mengukur kondisi struktur yang sebenarnya, lalu memperkuat hanya yang perlu, zona demi zona.</p>'
                .'<ul>'
                .'<li>Kajian kondisi struktur: hammer test, core drill, uji UPV, uji karbonasi, dan pemindaian tulangan di 64 titik.</li>'
                .'<li>Perkuatan kolom dengan concrete jacketing dan balok dengan lembaran serat karbon (CFRP).</li>'
                .'<li>Pondasi mesin terpisah dengan peredam getaran, terisolasi dari pelat lantai lama.</li>'
                .'<li>Perkuatan rangka atap baja dan penggantian atap dengan lembaran berinsulasi dan skylight.</li>'
                .'</ul>',
            'en' => '<p>We started by measuring the structure\'s real condition, then strengthened only what needed it, zone by zone.</p>'
                .'<ul>'
                .'<li>A structural condition assessment: rebound hammer, cores, UPV testing, carbonation tests and rebar scanning at 64 points.</li>'
                .'<li>Column strengthening with concrete jacketing, and beams with carbon fibre (CFRP) sheets.</li>'
                .'<li>Separate machine foundations with vibration isolators, decoupled from the old floor slab.</li>'
                .'<li>Steel roof truss strengthening and a new insulated roof with skylights.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Mengukur sebelum memutuskan</h2>'
                .'<p>Gambar asli pabrik hanya tersisa sebagian, dan kondisi beton setelah 30 tahun tidak bisa ditebak dari gambar. Tim teknik kami, dipimpin Direktur Teknik, mengambil 64 titik uji dan membuat model struktur ulang berdasarkan hasil lapangan. Kesimpulannya: 82% struktur masih layak, karbonasi baru mencapai tulangan di kolom dekat saluran air, dan pelat lantai bisa dipertahankan bila mesin tidak lagi bertumpu langsung di atasnya.</p>'
                .'<h2>Pondasi mesin sendiri, bukan pelat yang lebih tebal</h2>'
                .'<p>Menebalkan seluruh pelat lantai akan mahal dan membutuhkan penghentian produksi lama. Kami memilih memotong pelat di posisi mesin dan membuat blok pondasi beton terpisah dengan peredam getaran. Beban dan getaran mesin langsung diteruskan ke tanah, sehingga pelat lama hanya menanggung lalu lintas forklift dan pejalan kaki. Daya dukung efektif di area mesin naik dari 5 menjadi 12,5 kN/m².</p>'
                .'<h2>Kolom dan balok yang rusak</h2>'
                .'<p>Kolom dengan karat tulangan dibersihkan, diberi pelindung korosi, lalu diselimuti beton baru setebal 15 cm. Balok yang perlu tambahan kapasitas lentur diperkuat dengan CFRP, yang cukup tipis sehingga tidak mengurangi tinggi bersih untuk crane dan saluran udara.</p>'
                .'<h2>Bekerja di pabrik yang tetap berjalan</h2>'
                .'<p>Pabrik dibagi menjadi tujuh zona. Setiap zona dikosongkan dari mesin lama pada Jumat malam, dikerjakan dengan pembatas debu dan izin kerja panas yang ketat, lalu mesin baru dipasang mulai hari Senin. Pekerjaan berisik dijadwalkan di luar jam istirahat karyawan. Selama tujuh bulan tidak ada satu hari pun produksi hilang di luar jadwal yang disepakati.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Total biaya perkuatan 41% lebih rendah dari estimasi membangun pabrik baru, dan kapasitas tenun naik bertahap sejak zona pertama selesai di bulan kedua. Laporan kajian dan gambar as-built kini menjadi dasar rencana perawatan struktur pabrik untuk sepuluh tahun ke depan.</p>',
            'en' => '<h2>Measure before deciding</h2>'
                .'<p>Only some of the original drawings survived, and the condition of 30-year-old concrete cannot be read off a drawing anyway. Our engineering team, led by our Technical Director, took 64 test points and rebuilt the structural model from the site results. The conclusion: 82% of the structure was sound, carbonation had reached the reinforcement only in columns near the water channels, and the floor slab could stay as long as the machines no longer sat directly on it.</p>'
                .'<h2>Dedicated machine foundations, not a thicker slab</h2>'
                .'<p>Thickening the whole slab would have been expensive and meant a long shutdown. Instead we cut the slab at each machine position and cast separate concrete foundation blocks with vibration isolators. Machine loads and vibration now go straight to the ground, and the old slab only carries forklifts and foot traffic. Effective capacity in the machine areas went from 5 to 12.5 kN/m².</p>'
                .'<h2>Damaged columns and beams</h2>'
                .'<p>Columns with corroded reinforcement were cleaned, treated against corrosion and encased in 150 mm of new concrete. Beams that needed more bending capacity were strengthened with CFRP, which is thin enough not to eat into the clear height needed for cranes and ductwork.</p>'
                .'<h2>Working inside a running mill</h2>'
                .'<p>The mill was divided into seven zones. Each zone was cleared of old machines on Friday night, worked behind dust barriers under strict hot-work permits, and handed back for new machines from Monday. Noisy work was kept out of staff break times. Over seven months, not one day of production was lost outside the agreed shutdowns.</p>'
                .'<h2>The outcome</h2>'
                .'<p>The retrofit cost 41% less than the estimate for a new mill, and weaving capacity rose step by step from the moment the first zone was finished in month two. The assessment report and as-built drawings are now the basis for the mill\'s structural maintenance plan for the next ten years.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 12.5, 'prefix' => '', 'suffix' => ' kN/m²', 'decimals' => 1, 'label' => ['id' => 'daya dukung area mesin, sebelumnya 5', 'en' => 'machine area capacity, up from 5']],
            ['value' => 41, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'lebih hemat dari membangun pabrik baru', 'en' => 'less than building a new mill']],
            ['value' => 0, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'hari produksi hilang di luar jadwal', 'en' => 'production days lost outside agreed shutdowns']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Kami hampir membangun pabrik baru. Kajian struktur Rangka menunjukkan sebagian besar bangunan masih layak, dan mesin baru masuk zona demi zona tanpa kami harus menghentikan shift.',
                'en' => 'We very nearly built a new mill. Rangka\'s structural assessment showed most of the building was still sound, and the new machines went in zone by zone without us cutting a shift.',
            ],
            'author_name' => 'Agus Setiadi',
            'author_role' => [
                'id' => 'Kepala Teknik & Pemeliharaan, PT Bumi Tekstil Prima',
                'en' => 'Head of Engineering & Maintenance, PT Bumi Tekstil Prima',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Perkuatan Struktur Pabrik Tekstil Bandung | Rangka',
                'en' => 'Case Study: Structural Retrofit of a Bandung Textile Mill',
            ],
            'description' => [
                'id' => 'Perkuatan bertahap pabrik tekstil 1990-an di Bandung menaikkan daya dukung lantai menjadi 12,5 kN/m² untuk mesin baru, 41% lebih hemat dari membangun ulang, tanpa menghentikan produksi.',
                'en' => 'A phased retrofit of a 1990s Bandung textile mill raised floor capacity to 12.5 kN/m² for new machines, at 41% less than rebuilding and without stopping production.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'civil',
        'featured' => false,
        'client_name' => 'PT Cipta Kawasan Industri Selaras',
        'industry' => [
            'id' => 'Pengembang Kawasan Industri',
            'en' => 'Industrial Estate Development',
        ],
        'year' => 2023,
        'duration' => ['id' => '13 bulan', 'en' => '13 months'],
        'title' => [
            'id' => 'Pematangan lahan 42 ha di Batang: kavling pertama siap dalam 7 bulan',
            'en' => '42 ha of estate works in Batang: first plots ready in 7 months',
        ],
        'slug' => [
            'id' => 'pematangan-lahan-kawasan-industri-batang-42-ha',
            'en' => 'batang-industrial-estate-42-ha-site-works',
        ],
        'summary' => [
            'id' => 'Pengembang kawasan industri ini sudah punya calon penyewa pertama, tetapi lahannya masih berupa kebun dan sawah berkontur. Dengan pekerjaan tanah yang diukur mingguan lewat survei drone, kavling pertama diserahkan dalam 7 bulan dan seluruh 42 ha selesai dalam 13 bulan.',
            'en' => 'This estate developer already had its first tenant lined up, but the land was still sloping plantation and paddy fields. With earthworks measured weekly by drone survey, the first plots were handed over in 7 months and all 42 ha were complete in 13.',
        ],
        'challenge' => [
            'id' => '<p>Cipta Kawasan mengembangkan tahap pertama kawasan industri seluas 42 ha di Batang, Jawa Tengah. Seorang calon penyewa, produsen alas kaki, siap menandatangani sewa bila kavling 6 ha beserta akses jalan dan drainase siap dalam delapan bulan.</p>'
                .'<p>Kontur lahan berbeda hingga 9 m dari ujung ke ujung, sebagian tanahnya lempung ekspansif yang mengembang saat basah, dan musim hujan akan datang di bulan kelima. Pembayaran ke kontraktor tanah juga kerap menjadi sumber sengketa, karena volume galian dan timbunan sulit diverifikasi.</p>',
            'en' => '<p>Cipta Kawasan was developing the first 42 ha phase of an industrial estate in Batang, Central Java. A prospective tenant, a footwear manufacturer, was ready to sign a lease if a 6 ha plot with road access and drainage was ready within eight months.</p>'
                .'<p>Ground levels varied by up to 9 m across the site, some of the soil was expansive clay that swells when wet, and the rainy season would arrive in month five. Payments for earthworks are also a common source of disputes, because cut and fill volumes are hard to verify.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami mengukur semuanya, setiap minggu, dan membuka hasilnya ke klien.</p>'
                .'<ul>'
                .'<li>Survei drone dan model permukaan digital setiap minggu untuk menghitung volume galian dan timbunan secara terbuka.</li>'
                .'<li>Urutan pekerjaan tanah yang memprioritaskan kavling penyewa pertama dan saluran drainase utama sebelum musim hujan.</li>'
                .'<li>Stabilisasi tanah ekspansif dengan kapur di badan jalan, lalu perkerasan kaku beton.</li>'
                .'<li>Kolam sedimen sementara dan kolam retensi permanen untuk menahan lumpur dan limpasan.</li>'
                .'</ul>',
            'en' => '<p>We measured everything, every week, and opened the numbers to the client.</p>'
                .'<ul>'
                .'<li>Weekly drone surveys and a digital surface model to calculate cut and fill volumes transparently.</li>'
                .'<li>An earthworks sequence that put the first tenant\'s plot and main drainage channels ahead of the rains.</li>'
                .'<li>Lime stabilisation of expansive clay under the roads, followed by rigid concrete pavement.</li>'
                .'<li>Temporary sediment ponds and a permanent retention pond to hold back silt and runoff.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Volume yang bisa diperiksa siapa saja</h2>'
                .'<p>Pekerjaan tanah dibayar per meter kubik, dan di banyak proyek angka itu diperdebatkan setiap kali termin diajukan. Di Batang, kami menerbangkan drone setiap Jumat dan membandingkan model permukaan terbaru dengan kondisi awal. Konsultan pengawas klien menerima file yang sama dan bisa menghitung ulang sendiri. Total galian dan timbunan 620.000 m³ ditagih tanpa satu pun sengketa volume.</p>'
                .'<h2>Bulan 1–4: mendahului musim hujan</h2>'
                .'<p>Kami membalik urutan yang biasa. Saluran drainase utama dan kolam sedimen sementara dikerjakan lebih dulu, baru kemudian galian besar. Timbunan untuk kavling penyewa pertama dipadatkan per lapis 30 cm dengan uji kepadatan lapangan dan uji CBR, sehingga saat hujan turun di bulan kelima, kavling tersebut sudah stabil dan berdrainase.</p>'
                .'<h2>Jalan di atas tanah yang mengembang</h2>'
                .'<p>Tanah lempung ekspansif di jalur jalan utama distabilisasi dengan campuran kapur setebal 30 cm, lalu dilapisi lapis pondasi agregat dan perkerasan beton setebal 25 cm. Total 6,4 km jalan kawasan dibangun dengan saluran U-ditch pracetak di kedua sisi dan empat gorong-gorong box culvert di titik persilangan sungai kecil.</p>'
                .'<h2>Tenaga kerja dan warga sekitar</h2>'
                .'<p>Sekitar 60% tenaga kerja lapangan direkrut dari desa sekitar dan dilatih K3 dasar sebelum mulai bekerja. Jalan desa yang dilalui truk tanah disiram dua kali sehari dan diperbaiki setelah proyek selesai. Proyek mencatat 780.000 jam kerja tanpa kecelakaan hilang waktu.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Kavling 6 ha untuk penyewa pertama diserahkan di bulan ketujuh, sebulan lebih cepat dari syarat penyewa. Seluruh 42 ha tahap pertama, termasuk jalan, drainase, kolam retensi, dan jaringan pipa air bersih, selesai di bulan ketiga belas. Gambar as-built dan data survei akhir diserahkan dalam format digital untuk perencanaan tahap berikutnya.</p>',
            'en' => '<h2>Volumes anyone can check</h2>'
                .'<p>Earthworks are paid by the cubic metre, and on many projects that number is argued over at every progress claim. In Batang, we flew a drone every Friday and compared the latest surface model with the original ground. The client\'s supervising consultant got the same files and could run the numbers independently. All 620,000 m³ of cut and fill were billed without a single volume dispute.</p>'
                .'<h2>Months 1–4: beating the rains</h2>'
                .'<p>We reversed the usual order. The main drainage channels and temporary sediment ponds went in first, then the bulk earthworks. Fill for the first tenant\'s plot was compacted in 300 mm layers with field density and CBR tests, so when the rains arrived in month five, the plot was already stable and draining.</p>'
                .'<h2>Roads on swelling ground</h2>'
                .'<p>Expansive clay along the main road alignment was stabilised with a 300 mm lime-treated layer, topped with an aggregate base and 250 mm of concrete pavement. In total, 6.4 km of estate roads were built, with precast U-ditch drains on both sides and four box culverts where the roads cross small streams.</p>'
                .'<h2>Workforce and neighbours</h2>'
                .'<p>Around 60% of the site workforce was hired from surrounding villages and given basic safety training before starting work. Village roads used by earthmoving trucks were watered twice a day and repaired once the job was done. The project logged 780,000 work hours without a lost-time injury.</p>'
                .'<h2>The outcome</h2>'
                .'<p>The 6 ha plot for the first tenant was handed over in month seven, a month ahead of the tenant\'s deadline. All 42 ha of phase one, including roads, drainage, the retention pond and the water supply network, were complete in month thirteen. As-built drawings and final survey data were handed over digitally for planning the next phase.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 42, 'prefix' => '', 'suffix' => ' ha', 'decimals' => 0, 'label' => ['id' => 'lahan siap bangun dalam 13 bulan', 'en' => 'of build-ready land in 13 months']],
            ['value' => 6.4, 'prefix' => '', 'suffix' => ' km', 'decimals' => 1, 'label' => ['id' => 'jalan kawasan perkerasan beton', 'en' => 'of concrete estate roads']],
            ['value' => 620000, 'prefix' => '', 'suffix' => ' m³', 'decimals' => 0, 'label' => ['id' => 'galian dan timbunan tanpa sengketa volume', 'en' => 'of cut and fill with no volume disputes']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Setiap Jumat kami menerima data drone yang sama dengan yang dipakai Rangka untuk menagih. Untuk pertama kalinya, termin pekerjaan tanah tidak pernah jadi bahan rapat panjang.',
                'en' => 'Every Friday we got the same drone data Rangka used to invoice us. For the first time, earthworks progress claims never turned into a long meeting.',
            ],
            'author_name' => 'Dewi Anggraini',
            'author_role' => [
                'id' => 'Direktur Pengembangan Kawasan, PT Cipta Kawasan Industri Selaras',
                'en' => 'Estate Development Director, PT Cipta Kawasan Industri Selaras',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Pematangan Lahan Kawasan Industri 42 ha Batang | Rangka',
                'en' => 'Case Study: 42 ha Industrial Estate Site Works in Batang',
            ],
            'description' => [
                'id' => 'Pematangan lahan, jalan beton 6,4 km, dan drainase untuk kawasan industri 42 ha di Batang. Kavling pertama siap dalam 7 bulan, volume tanah diukur mingguan dengan drone.',
                'en' => 'Site preparation, 6.4 km of concrete roads and drainage for a 42 ha industrial estate in Batang. First plots ready in 7 months, with earthworks measured weekly by drone.',
            ],
        ],
    ],
];
