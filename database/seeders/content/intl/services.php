<?php

/*
 * Konten contoh: layanan (6 item, bilingual id/en) untuk Rangka (Rangka Design-Build, Inc.),
 * kontraktor umum dan rancang-bangun fiktif yang berkantor pusat di Houston.
 * REPLACE: seluruh statistik, nama klien, angka proyek, dan hasil di bawah ini fiktif.
 */

return [
    [
        'key' => 'design-build',
        'icon' => 'DraftingCompass',
        'featured' => true,
        'title' => ['id' => 'Rancang Bangun (Design-Build)', 'en' => 'Design-Build'],
        'slug' => ['id' => 'rancang-bangun', 'en' => 'design-build'],
        'excerpt' => [
            'id' => 'Satu kontrak dan satu tim yang bertanggung jawab dari sketsa pertama hingga serah terima. Biaya dituntaskan saat desain, bukan ditemukan di tengah konstruksi.',
            'en' => 'One contract and one accountable team from first sketch to handover. Costs are settled during design, not discovered halfway through construction.',
        ],
        'problem' => [
            'id' => '<p>Pada pola design-bid-build tradisional, perencana menggambar dan kontraktor menawar gambar itu. Celah di antara keduanya baru terlihat di lapangan: detail yang sulit dibangun, volume yang menjauh dari anggaran, dan daftar pekerjaan tambah yang terus memanjang.</p><p>Pemilik proyek terjebak di tengah, menengahi dua pihak yang saling menyalahkan. Jadwal mundur, anggaran membengkak, dan tidak ada yang bertanggung jawab penuh atas bangunan yang akhirnya Anda terima.</p>',
            'en' => '<p>In traditional design-bid-build, the designer draws and the contractor prices the drawings. The gaps between the two only show up on site: details that are hard to build, quantities that drift away from the budget, and a list of change orders that keeps growing.</p><p>The owner ends up in the middle, refereeing two parties who blame each other. The schedule slips, the budget swells, and nobody is fully answerable for the building you finally receive.</p>',
        ],
        'approach' => [
            'id' => '<p>Arsitek, engineer struktur dan MEP, estimator, serta manajer proyek kami bekerja sebagai satu tim sejak hari pertama. Setiap keputusan desain langsung dihitung biayanya, sehingga Anda memilih dengan angka nyata, bukan perkiraan.</p><ul><li>Studi lokasi dan desain konsep yang berangkat dari cara operasional Anda berjalan</li><li>Value engineering: alternatif material dan sistem struktur dibandingkan dari sisi biaya dan umur pakai</li><li>Model BIM (Building Information Modeling) terkoordinasi yang menangkap benturan struktur dan MEP sebelum ada yang dibangun</li><li>Rencana biaya terbuka dan harga kontrak lump sum yang tetap setelah Anda menyetujui desain rinci</li><li>Izin bangunan dan sertifikat izin huni diurus tim perizinan kami</li></ul>',
            'en' => '<p>Our architects, structural and MEP engineers, estimators and project managers work as one team from day one. Every design decision is priced as it is made, so you choose with real numbers in front of you rather than guesses.</p><ul><li>A site study and concept design that start from how your operation actually runs</li><li>Value engineering: alternative materials and structural systems compared on cost and service life</li><li>A coordinated BIM (Building Information Modeling) model that catches structure and MEP clashes before anything is built</li><li>An open cost plan and a lump-sum contract price, fixed once you approve the detailed design</li><li>Building permits and the certificate of occupancy handled by our permitting team</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan satu titik tanggung jawab: jika ada yang salah di desain atau di lapangan, Rangka yang memperbaikinya. Harga kontrak diketahui sebelum ekskavator pertama tiba, dan hanya berubah bila Anda meminta perubahan.</p><p>Karena desain dan konstruksi tumpang tindih, pekerjaan tanah dan fondasi bisa dimulai saat detail arsitektur masih disempurnakan. Bangunan biasanya siap dipakai lebih cepat daripada lewat design-bid-build.</p>',
            'en' => '<p>You get a single point of responsibility: if something goes wrong in design or on site, Rangka fixes it. The contract price is known before the first excavator arrives, and it only changes when you ask for a change.</p><p>Because design and construction overlap, earthwork and foundations can start while the architectural details are still being finalized. Buildings are usually ready for use sooner than under design-bid-build.</p>',
        ],
        'industries' => [
            'id' => ['Logistik & Pergudangan', 'Makanan & Minuman', 'Manufaktur', 'Properti Komersial', 'Ritel & Distribusi'],
            'en' => ['Logistics & Warehousing', 'Food & Beverage', 'Manufacturing', 'Commercial Property', 'Retail & Distribution'],
        ],
        'deliverables' => [
            'id' => ['Studi lokasi dan desain konsep', 'Gambar rinci arsitektur, struktur, dan MEP', 'Model BIM terkoordinasi', 'Uraian biaya terbuka dan kontrak lump sum', 'Dokumen izin bangunan dan izin huni', 'Gambar as-built serta manual operasi & pemeliharaan'],
            'en' => ['Site study and concept design', 'Detailed architectural, structural and MEP drawings', 'Coordinated BIM model', 'Open cost breakdown and a lump-sum contract', 'Building permit and occupancy documents', 'As-built drawings and operation & maintenance manuals'],
        ],
        'process' => [
            'id' => [
                ['title' => 'Kebutuhan & Lahan', 'text' => 'Kami mempelajari cara Anda beroperasi, pergerakan barang dan orang, serta kondisi lahan melalui survei topografi dan penyelidikan tanah.'],
                ['title' => 'Desain & Biaya', 'text' => 'Konsep dikembangkan menjadi desain rinci dengan estimasi biaya yang terus diperbarui. Value engineering menutup selisih terhadap anggaran Anda.'],
                ['title' => 'Bangun', 'text' => 'Konstruksi berjalan mengikuti kurva S, dengan laporan progres mingguan dan inspeksi mutu di setiap tahap kritis.'],
                ['title' => 'Serah Terima', 'text' => 'Uji fungsi, substantial completion, gambar as-built, pelatihan tim Anda, lalu masa garansi.'],
            ],
            'en' => [
                ['title' => 'Brief & Site', 'text' => 'We study how you operate, how goods and people move, and what the land is like through a topographic survey and geotechnical investigation.'],
                ['title' => 'Design & Cost', 'text' => 'The concept is developed into detailed design with a live cost estimate. Value engineering closes any gap to your budget.'],
                ['title' => 'Build', 'text' => 'Construction runs against an S-curve, with weekly progress reports and quality inspections at every critical stage.'],
                ['title' => 'Hand Over', 'text' => 'Functional testing, substantial completion, as-built drawings, training for your team, then the warranty period.'],
            ],
        ],
        // REPLACE: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 60, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'proyek rancang-bangun diserahkan sejak 2009', 'en' => 'design-build projects handed over since 2009']],
            ['value' => 2.8, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'rata-rata pekerjaan tambah terhadap nilai kontrak awal', 'en' => 'average change orders against the original contract']],
            ['value' => 6, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'dari kebutuhan awal ke desain konsep dan estimasi biaya pertama', 'en' => 'from brief to concept design and a first cost estimate']],
        ],
        'faqs' => [
            [
                'question' => ['id' => 'Apa beda design-build dengan design-bid-build?', 'en' => 'How is design-build different from design-bid-build?'],
                'answer' => [
                    'id' => 'Pada design-bid-build Anda menunjuk perencana dan kontraktor secara terpisah, sehingga risiko kesalahan gambar ada pada Anda. Pada design-build, desain dan konstruksi berada dalam satu kontrak dengan Rangka. Jika gambar tidak bisa dibangun atau ada volume yang terlewat, itu masalah kami untuk diselesaikan, bukan tagihan tambahan bagi Anda.',
                    'en' => 'In design-bid-build you hire the designer and the contractor separately, so the risk of drawing errors sits with you. In design-build, design and construction sit in one contract with Rangka. If a drawing cannot be built or a quantity was missed, that is our problem to solve, not a change order on your bill.',
                ],
            ],
            [
                'question' => ['id' => 'Kami sudah punya arsitek. Apakah tetap bisa memakai design-build?', 'en' => 'We already have an architect. Can we still use design-build?'],
                'answer' => [
                    'id' => 'Bisa. Kami mengambil konsep arsitek Anda dan mengembangkannya menjadi desain rinci struktur dan MEP serta gambar kerja yang bisa dibangun. Arsitek Anda tetap memegang arah desain dan menyetujui finishing yang terlihat, sedangkan tanggung jawab teknis dan biaya ada pada kami. Pembagian peran ini ditulis dalam kontrak sejak awal.',
                    'en' => 'Yes. We take your architect\'s concept and develop it into detailed structural and MEP design and buildable working drawings. Your architect keeps ownership of the design intent and approves visible finishes, while technical and cost responsibility stays with us. The split of roles is written into the contract from the start.',
                ],
            ],
            [
                'question' => ['id' => 'Kapan harga kontrak benar-benar tetap?', 'en' => 'When is the contract price actually fixed?'],
                'answer' => [
                    'id' => 'Biasanya setelah Anda menyetujui desain rinci. Sebelumnya kami memberikan estimasi bertahap yang makin presisi: rentangnya lebar di tahap konsep dan menyempit di desain skematik. Bila kebutuhan Anda sudah pasti, harga dapat dikunci lebih awal, pada tahap konsep. Setelah itu harga lump sum berlaku dan hanya berubah bila Anda meminta perubahan lingkup secara tertulis.',
                    'en' => 'Usually once you approve the detailed design. Before that we give staged estimates that tighten as the design develops: the range is wide at concept stage and narrows at schematic design. If your requirements are firm, we can lock the price earlier, at concept. From then on the lump sum applies, and it only moves if you request a scope change in writing.',
                ],
            ],
            [
                'question' => ['id' => 'Siapa yang memeriksa mutu jika perusahaan yang sama merancang dan membangun?', 'en' => 'Who checks quality when the same firm designs and builds?'],
                'answer' => [
                    'id' => 'Anda bebas menunjuk perwakilan pemilik atau manajer konstruksi independen, dan untuk proyek besar kami menyarankannya. Rencana inspeksi dan uji, hasil uji beton dan baja, serta laporan mingguan kami terbuka penuh bagi mereka. Tahap kritis, seperti pengecoran fondasi, hanya berjalan setelah inspeksi bersama.',
                    'en' => 'You are free to appoint an owner\'s representative or independent construction manager, and on larger projects we recommend it. Our inspection and test plan, concrete and steel test results and weekly reports are fully open to them. Critical stages, such as pouring foundations, only go ahead after a joint inspection.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Kontraktor Design-Build untuk Pabrik dan Gedung', 'en' => 'Design-Build Contractor for Factories and Buildings'],
            'description' => [
                'id' => 'Satu kontrak dari desain hingga serah terima: rencana biaya terbuka, harga lump sum setelah desain rinci, BIM terkoordinasi, dan perizinan yang kami urus.',
                'en' => 'One contract from design to handover: an open cost plan, a lump-sum price fixed after detailed design, coordinated BIM, and permits handled for you.',
            ],
        ],
    ],

    [
        'key' => 'industrial',
        'icon' => 'Factory',
        'featured' => true,
        'title' => ['id' => 'Pabrik & Gudang', 'en' => 'Factories & Warehouses'],
        'slug' => ['id' => 'pabrik-dan-gudang', 'en' => 'factories-and-warehouses'],
        'excerpt' => [
            'id' => 'Pabrik, pusat distribusi, dan cold storage yang direncanakan dari alur produksi dan beban rak Anda, dengan lantai yang tetap rata setelah bertahun-tahun dilalui forklift.',
            'en' => 'Factories, distribution centers and cold stores planned around your production flow and racking loads, with floors that stay flat after years of forklift traffic.',
        ],
        'problem' => [
            'id' => '<p>Bangunan industri jarang gagal pada hal yang tampak di brosur. Masalahnya ada pada detail: lantai yang retak dan bergelombang di bawah rak tinggi, atap yang bocor di sambungan, kolom yang memotong jalur forklift, dan dok yang tidak pas dengan tinggi bak truk.</p><p>Setiap minggu keterlambatan berarti produksi tertunda atau tambahan sewa gudang sementara. Dan memperbaiki lantai atau fondasi setelah mesin dan rak masuk hampir selalu lebih mahal daripada mengerjakannya dengan benar sejak awal.</p>',
            'en' => '<p>Industrial buildings rarely fail at what shows up in the brochure. They fail at the details: floors that crack and roll under high racking, roofs that leak at the seams, columns that cut across forklift aisles, and docks that do not match the truck bed height.</p><p>Every week of delay means deferred production or another month of temporary warehouse rent. And fixing a floor or a foundation after the machines and racking are in is almost always more expensive than getting it right the first time.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami mulai dari alur material Anda, bukan dari denah standar. Jarak kolom, tinggi bersih, posisi dok, dan beban lantai ditentukan oleh cara barang bergerak dan disimpan di dalam bangunan.</p><ul><li>Penyelidikan tanah (uji penetrasi konus dan bor) untuk memilih fondasi, termasuk tiang pancang di tanah lunak</li><li>Rangka baja pre-engineered building (PEB) yang dirancang dan difabrikasi sesuai pesanan, sehingga bentang lebar tanpa kolom diperoleh dengan biaya masuk akal</li><li>Lantai beton industri yang dirancang untuk beban kaki rak dan roda forklift, dengan lapisan floor hardener dan tata letak sambungan yang direncanakan</li><li>Untuk cold storage: panel insulasi, lapisan penahan uap, dan pemanas bawah lantai agar tanah di bawahnya tidak membeku dan mengangkat pelat</li><li>Dok dengan dock leveler, area manuver truk, serta sistem hidran dan sprinkler yang sesuai fungsi bangunan</li></ul>',
            'en' => '<p>We start from your material flow, not from a standard floor plan. Column spacing, clear height, dock positions and floor loads are all set by how goods move and are stored inside the building.</p><ul><li>Geotechnical investigation (cone penetration tests and borings) to choose the foundation, including driven piles on soft ground</li><li>A pre-engineered metal building (PEMB) frame, designed and fabricated to order so wide column-free spans come at a sensible cost</li><li>An industrial concrete floor designed for rack leg and forklift wheel loads, with a floor hardener topping and a planned joint layout</li><li>For cold stores: insulated panels, a vapor barrier, and underfloor heating so the ground below never freezes and heaves the slab</li><li>Loading docks with dock levelers, truck courts, and hydrant and sprinkler systems matched to the building\'s use</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda menerima bangunan yang siap beroperasi pada tanggal yang disepakati: lantai siap untuk rak tinggi, dok siap untuk truk, dan utilitas yang sudah memperhitungkan rencana ekspansi Anda.</p><p>Setiap pengecoran pelat, sambungan baja, dan lapisan atap disertai catatan uji dan foto, sehingga tim fasilitas Anda tahu persis apa yang ada di bawah dan di atas mereka.</p>',
            'en' => '<p>You receive a building that is ready to operate on the agreed date: floors ready for high-bay racking, docks ready for trucks, and utilities sized with your expansion plans already in mind.</p><p>Every slab pour, steel connection and roof layer comes with test records and photos, so your facilities team knows exactly what lies beneath and above them.</p>',
        ],
        'industries' => [
            'id' => ['Makanan & Minuman', 'Logistik & Rantai Dingin', 'Otomotif & Komponen', 'Kemasan', 'Elektronik'],
            'en' => ['Food & Beverage', 'Logistics & Cold Chain', 'Automotive & Components', 'Packaging', 'Electronics'],
        ],
        'deliverables' => [
            'id' => ['Tata letak bangunan dan studi alur material', 'Laporan geoteknik dan desain fondasi', 'Bangunan baja PEB lengkap dengan atap dan dinding', 'Lantai beton industri dengan floor hardener', 'Dok, dock leveler, dan area truk', 'Laporan uji material dan gambar as-built'],
            'en' => ['Building layout and material flow study', 'Geotechnical report and foundation design', 'Metal building complete with roof and cladding', 'Industrial concrete floor with floor hardener', 'Loading docks, dock levelers and truck court', 'Material test reports and as-built drawings'],
        ],
        'process' => [
            'id' => [
                ['title' => 'Tata Letak', 'text' => 'Alur produksi, kebutuhan rak, dan pergerakan truk diterjemahkan menjadi denah, grid kolom, dan tinggi bersih.'],
                ['title' => 'Fondasi', 'text' => 'Penyelidikan tanah menentukan jenis fondasi. Tiang diuji sebelum tahap berikutnya dimulai.'],
                ['title' => 'Rangka & Atap', 'text' => 'Baja difabrikasi saat fondasi dikerjakan, lalu dirakit dan ditutup atap dengan cepat agar lantai dicor di bawah naungan.'],
                ['title' => 'Lantai & Serah Terima', 'text' => 'Lantai dicor per bidang dan diperiksa kerataannya, lalu dok, utilitas, dan proteksi kebakaran diuji sebelum serah terima.'],
            ],
            'en' => [
                ['title' => 'Layout', 'text' => 'Production flow, racking needs and truck movements are turned into a floor plan, column grid and clear height.'],
                ['title' => 'Foundations', 'text' => 'The geotechnical report sets the foundation type. Piles are tested before the next stage begins.'],
                ['title' => 'Frame & Roof', 'text' => 'Steel is fabricated while foundations go in, then erected and roofed quickly so the floor is poured under cover.'],
                ['title' => 'Floor & Handover', 'text' => 'The floor is poured bay by bay and checked for flatness, then docks, utilities and fire protection are tested before handover.'],
            ],
        ],
        // REPLACE: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 15.1, 'prefix' => '', 'suffix' => ['id' => ' juta sq ft', 'en' => ' million sq ft'], 'decimals' => 1, 'label' => ['id' => 'lantai pabrik dan gudang terbangun', 'en' => 'of factory and warehouse floor built']],
            ['value' => 85, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'pabrik, gudang, dan cold storage diserahkan', 'en' => 'factories, warehouses and cold stores handed over']],
            ['value' => 28, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'waktu bangun umum untuk gudang baja 110.000 sq ft', 'en' => 'typical build time for a 110,000 sq ft warehouse']],
        ],
        'faqs' => [
            [
                'question' => ['id' => 'Berapa lama membangun gudang atau pabrik?', 'en' => 'How long does it take to build a warehouse or factory?'],
                'answer' => [
                    'id' => 'Untuk gudang rangka baja sekitar 110.000 kaki persegi di atas tiang pancang, konstruksi biasanya memakan enam sampai delapan bulan. Faktor terbesarnya adalah kondisi tanah, kecepatan persetujuan izin dan gambar, serta waktu pengiriman baja. Jadwal kurva S yang rinci kami sertakan bersama penawaran.',
                    'en' => 'For a steel-framed warehouse of around 110,000 sq ft on driven piles, construction usually takes six to eight months. The biggest drivers are ground conditions, how quickly permits and drawings are approved, and steel delivery lead times. A detailed S-curve schedule comes with our proposal.',
                ],
            ],
            [
                'question' => ['id' => 'Mengapa lantai gudang retak dan bagaimana mencegahnya?', 'en' => 'Why do warehouse floors crack, and how do you prevent it?'],
                'answer' => [
                    'id' => 'Penyebab umumnya adalah tanah dasar yang kurang padat, susut beton yang tidak dikendalikan, dan sambungan yang ditempatkan tanpa rencana. Kami menguji kepadatan tanah dasar, menghitung pelat dan tulangan dari beban rak Anda yang sebenarnya, merencanakan tata letak sambungan, dan merawat beton dengan benar setelah pengecoran. Spesifikasi kerataan disesuaikan dengan forklift yang akan Anda pakai.',
                    'en' => 'The usual causes are a poorly compacted subgrade, uncontrolled concrete shrinkage and joints placed without a plan. We test subgrade compaction, size the slab and reinforcement from your actual racking loads, plan the joint layout and cure the concrete properly after pouring. The flatness specification is matched to the forklifts you will run.',
                ],
            ],
            [
                'question' => ['id' => 'Bisakah membangun perluasan saat pabrik lama tetap beroperasi?', 'en' => 'Can you build an extension while our existing plant keeps running?'],
                'answer' => [
                    'id' => 'Bisa, dan kami sering melakukannya. Area kerja dipagari dengan jalur logistik sendiri, debu dan getaran dikendalikan, dan semua yang menyentuh bangunan lama, seperti penyambungan atap atau utilitas, dijadwalkan pada jam atau hari pilihan Anda. Rencananya disepakati bersama tim produksi dan keselamatan Anda sebelum kami mulai.',
                    'en' => 'Yes, and we do it often. The work area is fenced off with its own logistics route, dust and vibration are controlled, and anything that touches the existing building, such as tying in the roof or utilities, is scheduled for hours or days you choose. The plan is agreed with your production and safety teams before we start.',
                ],
            ],
            [
                'question' => ['id' => 'Apa yang berbeda dari pembangunan cold storage?', 'en' => 'What is different about building a cold store?'],
                'answer' => [
                    'id' => 'Cold storage membutuhkan selubung yang benar-benar kedap: panel insulasi yang tersambung tanpa celah, lapisan penahan uap yang menerus, serta pintu dan dock seal yang menahan dingin. Lantai freezer perlu pemanas atau ventilasi di bawahnya agar tanah tidak membeku. Kami bekerja bersama spesialis refrigerasi Anda atau rekanan kami, dan setiap titik temu dikelola dalam satu jadwal.',
                    'en' => 'A cold store needs a truly airtight envelope: insulated panels joined without gaps, a continuous vapor barrier, and doors and dock seals that keep the cold in. Freezer floors need underfloor heating or ventilation so the ground does not freeze. We work alongside your refrigeration specialist or one of ours, with every interface managed in a single schedule.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Kontraktor Pabrik, Gudang, dan Cold Storage', 'en' => 'Factory, Warehouse and Cold Storage Contractor'],
            'description' => [
                'id' => 'Pabrik dan gudang baja dengan lantai industri yang dirancang untuk beban rak, fondasi berbasis penyelidikan tanah, dan serah terima sesuai jadwal.',
                'en' => 'Steel factories and warehouses with industrial floors designed for racking loads, foundations based on geotechnical data, and on-schedule handover.',
            ],
        ],
    ],

    [
        'key' => 'commercial',
        'icon' => 'Building2',
        'featured' => false,
        'title' => ['id' => 'Gedung Komersial & Perkantoran', 'en' => 'Commercial & Office Buildings'],
        'slug' => ['id' => 'gedung-komersial-dan-perkantoran', 'en' => 'commercial-and-office-buildings'],
        'excerpt' => [
            'id' => 'Gedung kantor dan komersial bertingkat, dari galian basement hingga fasad, dengan siklus lantai yang terukur dan MEP yang dikoordinasikan sebelum plafon ditutup.',
            'en' => 'Multi-story office and commercial buildings, from basement excavation to facade, delivered on a measured floor cycle with MEP coordinated before the ceilings close.',
        ],
        'problem' => [
            'id' => '<p>Gedung bertingkat di tengah kota punya banyak titik tekan: basement yang digali tepat di samping bangunan tetangga, air tanah yang harus dikendalikan, logistik material di lahan sempit, dan ratusan pipa, kabel, serta ducting yang berebut ruang di atas plafon.</p><p>Bagi pemilik, setiap bulan keterlambatan adalah pendapatan sewa yang hilang dan penyewa yang menunggu. Masalah koordinasi yang terlambat ditemukan biasanya berakhir dengan plafon yang diturunkan atau dinding yang dibongkar lagi.</p>',
            'en' => '<p>A tall building in the middle of a city has many pressure points: a basement dug right next to neighboring buildings, groundwater to control, material logistics on a tight lot, and hundreds of pipes, cables and ducts competing for space above the ceiling.</p><p>For the owner, every month of delay is lost rental income and tenants left waiting. Coordination problems found too late usually end with lowered ceilings or walls being opened up again.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami merencanakan metode konstruksi sebelum menetapkan harga. Urutan galian, penahan tanah, akses material, dan posisi tower crane didahulukan, karena di situlah sebagian besar biaya dan risiko proyek gedung ditentukan.</p><ul><li>Survei kondisi bangunan tetangga yang terdokumentasi sebelum galian, lalu pemantauan penurunan tanah selama pekerjaan basement</li><li>Dinding penahan tanah dan dewatering (pengendalian air tanah) yang dirancang dari data geoteknik</li><li>Siklus struktur per lantai yang direncanakan, dengan bekisting sistem dan jadwal pengecoran yang stabil</li><li>Koordinasi struktur, MEP, dan plafon dalam model BIM sebelum shop drawing dirilis</li><li>Mock-up fasad untuk menguji tampilan dan kekedapan air sebelum produksi penuh</li></ul>',
            'en' => '<p>We plan the construction method before we price the job. The excavation sequence, earth retention, material access and tower crane position come first, because that is where most of the cost and risk in a building project is decided.</p><ul><li>A documented condition survey of neighboring buildings before excavation, then settlement monitoring throughout the basement work</li><li>Retaining walls and dewatering (groundwater control) designed from geotechnical data</li><li>A planned structural cycle per floor, with system formwork and a steady pour schedule</li><li>Structure, MEP and ceiling coordination in a BIM model before shop drawings are issued</li><li>A facade mock-up to test appearance and watertightness before full production</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Struktur naik dengan ritme yang bisa Anda pantau dari minggu ke minggu, dan tinggi plafon yang dijanjikan kepada penyewa benar-benar tercapai karena ruang di atasnya sudah dikoordinasikan.</p><p>Gedung diserahkan dengan gambar as-built, hasil testing dan commissioning, serta dokumen untuk izin huni, sehingga Anda bisa mulai menyerahkan ruang kepada penyewa tanpa menunggu berkas.</p>',
            'en' => '<p>The structure rises at a rhythm you can track week by week, and the ceiling heights promised to tenants are actually delivered because the space above them was coordinated in advance.</p><p>The building is handed over with as-built drawings, testing and commissioning results and the documents needed for the certificate of occupancy, so you can start handing space to tenants without waiting on paperwork.</p>',
        ],
        'industries' => [
            'id' => ['Properti Komersial', 'Kantor Pusat Perusahaan', 'Perhotelan', 'Pendidikan', 'Fasilitas Kesehatan'],
            'en' => ['Commercial Property', 'Corporate Headquarters', 'Hospitality', 'Education', 'Healthcare Facilities'],
        ],
        'deliverables' => [
            'id' => ['Metode konstruksi dan rencana logistik lokasi', 'Survei kondisi tetangga dan laporan pemantauan', 'Pekerjaan basement, penahan tanah, dan dewatering', 'Struktur beton bertulang hingga atap', 'Fasad, mock-up, dan uji kekedapan air', 'Gambar as-built, dokumen izin huni, dan manual O&M'],
            'en' => ['Construction work plan and site logistics plan', 'Neighbor condition survey and monitoring reports', 'Basement, earth retention and dewatering work', 'Reinforced concrete structure up to the roof', 'Facade, mock-up and water-tightness testing', 'As-built drawings, occupancy documents and O&M manuals'],
        ],
        'process' => [
            'id' => [
                ['title' => 'Metode', 'text' => 'Urutan galian, penahan tanah, posisi crane, dan jalur material direncanakan sebelum harga ditetapkan.'],
                ['title' => 'Bawah Tanah', 'text' => 'Basement dibangun dengan pemantauan air tanah dan bangunan tetangga. Datanya dibagikan kepada Anda setiap minggu.'],
                ['title' => 'Struktur & Fasad', 'text' => 'Lantai naik dengan siklus stabil, diikuti fasad dan pekerjaan MEP yang sudah terkoordinasi dalam model BIM.'],
                ['title' => 'Uji & Serah Terima', 'text' => 'Testing dan commissioning setiap sistem, daftar perbaikan dituntaskan, lalu serah terima dengan dokumen izin huni.'],
            ],
            'en' => [
                ['title' => 'Method', 'text' => 'The excavation sequence, earth retention, crane position and material routes are planned before the price is set.'],
                ['title' => 'Below Ground', 'text' => 'The basement is built with groundwater and neighbor monitoring. The data is shared with you every week.'],
                ['title' => 'Frame & Facade', 'text' => 'Floors go up on a steady cycle, followed by the facade and MEP work already coordinated in the BIM model.'],
                ['title' => 'Test & Hand Over', 'text' => 'Testing and commissioning of every system, the punch list closed out, then handover with the occupancy documents.'],
            ],
        ],
        // REPLACE: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 22, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'gedung bertingkat diserahkan sejak 2009', 'en' => 'multi-story buildings handed over since 2009']],
            ['value' => 3, 'prefix' => '', 'suffix' => ['id' => ' juta sq ft', 'en' => 'M sq ft'], 'decimals' => 0, 'label' => ['id' => 'luas lantai komersial terbangun', 'en' => 'of commercial floor area built']],
            ['value' => 8, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 0, 'label' => ['id' => 'siklus struktur terbaik per lantai tipikal', 'en' => 'best structural cycle per typical floor']],
        ],
        'faqs' => [
            [
                'question' => ['id' => 'Bagaimana Rangka melindungi bangunan tetangga saat galian basement?', 'en' => 'How do you protect neighboring buildings during basement excavation?'],
                'answer' => [
                    'id' => 'Sebelum menggali, kami mencatat kondisi bangunan sekitar dengan foto dan catatan retak yang sudah ada, sebaiknya disaksikan pemiliknya. Selama pekerjaan basement, penurunan tanah dan muka air tanah dipantau berkala terhadap batas peringatan yang disepakati. Bila angka mendekati batas, metode disesuaikan sebelum galian dilanjutkan.',
                    'en' => 'Before we dig, we record the condition of surrounding buildings with photos and notes on existing cracks, ideally witnessed by their owners. During basement work, ground settlement and groundwater levels are monitored at set intervals against agreed alert limits. If readings approach a limit, the method is adjusted before excavation continues.',
                ],
            ],
            [
                'question' => ['id' => 'Bisakah sebagian gedung ditempati sebelum semuanya selesai?', 'en' => 'Can part of the building be occupied before everything is finished?'],
                'answer' => [
                    'id' => 'Serah terima bertahap bisa direncanakan, misalnya lantai bawah lebih dulu untuk penyewa ritel. Karena penempatan memerlukan izin huni sementara atau sebagian dari otoritas setempat, pengaturannya perlu diputuskan saat perencanaan: jalur evakuasi, proteksi kebakaran, dan pemisahan dari area kerja harus sudah berfungsi di bagian yang dipakai.',
                    'en' => 'A phased handover can be planned, for example the lower floors first for retail tenants. Because occupancy requires a temporary or partial certificate from the local jurisdiction, the arrangement needs to be settled at planning stage: escape routes, fire protection and separation from the work area must already be working in the part being used.',
                ],
            ],
            [
                'question' => ['id' => 'Apakah Rangka juga menangani interior dan fit-out?', 'en' => 'Do you also handle interiors and fit-out?'],
                'answer' => [
                    'id' => 'Ya. Kami mengerjakan core and shell (struktur, fasad, area bersama, dan sistem utama gedung) serta fit-out kantor bila diperlukan. Untuk gedung sewa, kami juga bisa menyusun panduan teknis bagi penyewa agar pekerjaan fit-out mereka tidak mengganggu sistem gedung.',
                    'en' => 'Yes. We deliver core and shell (structure, facade, common areas and the main building systems) and office fit-out where needed. For leased buildings, we can also prepare a technical guide for tenants so their own fit-out does not compromise the building systems.',
                ],
            ],
            [
                'question' => ['id' => 'Bisakah Rangka mendukung target sertifikasi bangunan hijau?', 'en' => 'Can you support a green building certification target?'],
                'answer' => [
                    'id' => 'Bisa. Kami bekerja bersama konsultan bangunan hijau Anda untuk memastikan material, pengelolaan limbah konstruksi, serta sistem hemat energi dan air terpasang sesuai desain, lengkap dengan dokumentasi untuk penilaian LEED atau sejenisnya. Keputusan sertifikasi tetap berada pada lembaga penilai.',
                    'en' => 'Yes. We work with your green building consultant to make sure materials, construction waste management and energy- and water-saving systems are installed as designed, with the documentation needed for LEED or a similar assessment. The certification decision itself rests with the assessing body.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Kontraktor Gedung Kantor dan Komersial Bertingkat', 'en' => 'Office and Commercial Building Contractor'],
            'description' => [
                'id' => 'Gedung kantor dan komersial dari basement hingga fasad: metode terencana, pemantauan tetangga, koordinasi BIM, dan dokumen izin huni saat serah terima.',
                'en' => 'Office and commercial buildings from basement to facade: a planned method, neighbor monitoring, BIM coordination and occupancy documents at handover.',
            ],
        ],
    ],

    [
        'key' => 'mep',
        'icon' => 'Zap',
        'featured' => false,
        'title' => ['id' => 'Instalasi MEP', 'en' => 'MEP Installation'],
        'slug' => ['id' => 'instalasi-mep', 'en' => 'mep-installation'],
        'excerpt' => [
            'id' => 'Listrik, HVAC, plumbing, dan proteksi kebakaran yang dikoordinasikan sejak gambar, diuji sebelum serah terima, dan didokumentasikan untuk tim fasilitas Anda.',
            'en' => 'Electrical, HVAC, plumbing and fire protection, coordinated from the drawings, tested before handover and documented for your facilities team.',
        ],
        'problem' => [
            'id' => '<p>Pekerjaan MEP (mekanikal, elektrikal, dan plumbing) bisa menyerap porsi besar biaya bangunan, tetapi sering menjadi korban pertama koordinasi yang buruk. Ducting bertabrakan dengan balok, pipa dibelokkan di lapangan, dan tinggi plafon turun dari rencana.</p><p>Di akhir proyek, testing dan commissioning cenderung terburu-buru. Sistem diserahkan tanpa catatan uji yang lengkap, dan tim fasilitas Anda harus menebak setelan pompa, panel, dan unit pendingin udara yang mereka warisi.</p>',
            'en' => '<p>MEP (mechanical, electrical and plumbing) work can take a large share of a building\'s cost, yet it is often the first casualty of poor coordination. Ducts clash with beams, pipes get rerouted on site, and ceiling heights drop below what was planned.</p><p>At the end of the project, testing and commissioning tends to be rushed. Systems are handed over without complete test records, leaving your facilities team to guess at the settings of the pumps, panels and air-conditioning units they inherit.</p>',
        ],
        'approach' => [
            'id' => '<p>Engineer MEP kami terlibat sejak desain, bukan dipanggil setelah struktur berdiri. Kapasitas dihitung dari kebutuhan nyata, jalur dikoordinasikan dalam model, dan setiap sistem diuji dengan prosedur tertulis.</p><ul><li>Perhitungan beban listrik dan pendinginan berdasarkan profil operasi Anda, dengan ruang untuk ekspansi</li><li>Shop drawing MEP yang dikoordinasikan dengan struktur dalam model BIM untuk menghilangkan benturan</li><li>Daya tegangan menengah dan rendah: transformator, switchgear, generator, grounding, dan proteksi petir</li><li>HVAC (pendingin dan ventilasi udara), air bersih, air limbah, dan pengolahan air limbah</li><li>Proteksi kebakaran: hidran, sprinkler, alarm, dan pompa kebakaran sesuai kode dan standar yang berlaku</li></ul>',
            'en' => '<p>Our MEP engineers are involved from design, not called in after the structure is up. Capacities are calculated from real demand, routes are coordinated in the model, and every system is tested to a written procedure.</p><ul><li>Electrical and cooling load calculations based on your operating profile, with headroom for expansion</li><li>MEP shop drawings (construction-ready working drawings) coordinated with the structure in a BIM model to remove clashes</li><li>Medium- and low-voltage power: transformers, switchgear, generators, grounding and lightning protection</li><li>HVAC (heating, cooling and ventilation), clean water, wastewater and wastewater treatment</li><li>Fire protection: hydrants, sprinklers, fire alarms and fire pumps to the applicable codes and standards</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan sistem yang berjalan sesuai desain sejak hari pertama, dengan hasil testing dan commissioning tercatat untuk setiap panel, pompa, dan unit pengolah udara.</p><p>Tim fasilitas Anda dilatih oleh teknisi yang memasang sistemnya, serta menerima manual operasi, jadwal pemeliharaan, dan gambar as-built yang sesuai dengan kondisi nyata di gedung.</p>',
            'en' => '<p>You get systems that run as designed from day one, with testing and commissioning results recorded for every panel, pump and air-handling unit.</p><p>Your facilities team is trained by the technicians who installed the systems, and receives operating manuals, maintenance schedules and as-built drawings that match what is actually in the building.</p>',
        ],
        'industries' => [
            'id' => ['Manufaktur', 'Makanan & Minuman', 'Gedung Perkantoran', 'Logistik & Rantai Dingin', 'Elektronik'],
            'en' => ['Manufacturing', 'Food & Beverage', 'Office Buildings', 'Logistics & Cold Chain', 'Electronics'],
        ],
        'deliverables' => [
            'id' => ['Perhitungan beban listrik dan pendinginan', 'Shop drawing MEP terkoordinasi dalam model BIM', 'Daya MV/LV, generator, dan proteksi petir', 'Sistem HVAC, plumbing, dan pengolahan air limbah', 'Proteksi kebakaran dan laporan testing & commissioning', 'Manual O&M, jadwal pemeliharaan, dan pelatihan operator'],
            'en' => ['Electrical and cooling load calculations', 'MEP shop drawings coordinated in a BIM model', 'MV/LV power, generators and lightning protection', 'HVAC, plumbing and wastewater treatment systems', 'Fire protection systems and testing & commissioning reports', 'O&M manuals, maintenance schedules and operator training'],
        ],
        'process' => [
            'id' => [
                ['title' => 'Hitung', 'text' => 'Kebutuhan daya, pendinginan, air, dan proteksi kebakaran dihitung dari cara gedung akan benar-benar dipakai.'],
                ['title' => 'Koordinasi', 'text' => 'Jalur utilitas dimodelkan bersama struktur. Benturan diselesaikan di model sebelum shop drawing disetujui.'],
                ['title' => 'Pasang', 'text' => 'Pemasangan mengikuti shop drawing, dengan inspeksi serta uji tekan atau uji isolasi di setiap tahap.'],
                ['title' => 'Uji & Latih', 'text' => 'Testing dan commissioning per sistem, lalu pelatihan operator dan penyerahan manual serta gambar as-built.'],
            ],
            'en' => [
                ['title' => 'Calculate', 'text' => 'Power, cooling, water and fire protection demands are calculated from how the building will actually be used.'],
                ['title' => 'Coordinate', 'text' => 'Service routes are modeled with the structure. Clashes are resolved in the model before shop drawings are approved.'],
                ['title' => 'Install', 'text' => 'Installation follows the shop drawings, with inspections and pressure or insulation tests at every stage.'],
                ['title' => 'Test & Train', 'text' => 'System-by-system testing and commissioning, then operator training and handover of manuals and as-built drawings.'],
            ],
        ],
        // REPLACE: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 70, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'paket MEP diserahkan', 'en' => 'MEP packages handed over']],
            ['value' => 38, 'prefix' => '', 'suffix' => ' MVA', 'decimals' => 0, 'label' => ['id' => 'kapasitas listrik terpasang di proyek kami', 'en' => 'of electrical capacity installed on our projects']],
            ['value' => 1900, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'benturan diselesaikan di model BIM pada satu gedung kantor', 'en' => 'clashes resolved in the BIM model on one office building']],
        ],
        'faqs' => [
            [
                'question' => ['id' => 'Bisakah Rangka mengerjakan MEP saja, dengan struktur oleh kontraktor lain?', 'en' => 'Can Rangka take on MEP only, with another contractor doing the structure?'],
                'answer' => [
                    'id' => 'Bisa, baik langsung untuk Anda maupun sebagai subkontraktor dari kontraktor utama. Yang penting batas pekerjaannya jelas: siapa yang membuat bukaan di dinding dan pelat, siapa yang menyediakan dudukan peralatan, dan bagaimana kedua jadwal bertemu. Semuanya kami tuangkan dalam matriks antarmuka sebelum pekerjaan dimulai.',
                    'en' => 'Yes, either directly for you or as a subcontractor to the general contractor. What matters is a clear boundary of work: who forms the openings in walls and slabs, who provides equipment pads, and how the two schedules fit together. We set all of that out in an interface matrix before work begins.',
                ],
            ],
            [
                'question' => ['id' => 'Apa itu testing dan commissioning, dan mengapa penting?', 'en' => 'What is testing and commissioning, and why does it matter?'],
                'answer' => [
                    'id' => 'Testing memastikan setiap komponen terpasang benar, misalnya uji tekan pipa atau uji isolasi kabel. Commissioning memastikan sistem bekerja bersama sesuai desain dalam kondisi operasi nyata, misalnya pompa kebakaran menyala otomatis saat tekanan turun. Lewati salah satunya, dan masalah muncul setelah gedung ditempati, saat perbaikan paling mengganggu.',
                    'en' => 'Testing confirms each component is installed correctly, for example pressure-testing piping or insulation-testing cables. Commissioning confirms the systems work together as designed under real operating conditions, for example the fire pump starting automatically when pressure drops. Skip either and problems surface after occupancy, when fixing them is most disruptive.',
                ],
            ],
            [
                'question' => ['id' => 'Apakah sistem proteksi kebakaran siap diperiksa otoritas?', 'en' => 'Will your fire protection systems be ready for inspection by the authorities?'],
                'answer' => [
                    'id' => 'Kami merancang dan memasang hidran, sprinkler, dan alarm kebakaran dengan mengacu pada standar NFPA dan kode kebakaran setempat, lalu menyiapkan gambar, hasil uji, dan dokumen yang umumnya diminta saat inspeksi. Tim kami juga hadir pada inspeksi tersebut. Keputusan akhir ada pada fire marshal, jadi setiap temuan kami tindak lanjuti sampai tuntas.',
                    'en' => 'We design and install hydrants, sprinklers and fire alarms with reference to NFPA standards and the local fire code, then prepare the drawings, test results and documents typically requested at inspection. Our team also attends the inspection itself. The final decision rests with the fire marshal, so we follow up any findings they raise until they are closed.',
                ],
            ],
            [
                'question' => ['id' => 'Apakah ada layanan pemeliharaan setelah masa garansi berakhir?', 'en' => 'Do you offer maintenance after the warranty period ends?'],
                'answer' => [
                    'id' => 'Ada. Kami menawarkan kontrak pemeliharaan preventif untuk sistem listrik, HVAC, pompa, dan proteksi kebakaran, dengan kunjungan terjadwal dan layanan panggilan darurat. Banyak klien mempertahankan tim yang memasang sistemnya, sehingga riwayat instalasi tidak pernah hilang.',
                    'en' => 'Yes. We offer preventive maintenance contracts for electrical, HVAC, pumping and fire protection systems, with scheduled visits and an emergency call-out service. Many clients keep the same team that installed the systems, so the installation history is never lost.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Kontraktor MEP: Listrik, HVAC, Plumbing, Proteksi Kebakaran', 'en' => 'MEP Contractor: Electrical, HVAC, Plumbing and Fire Protection'],
            'description' => [
                'id' => 'Instalasi MEP yang dikoordinasikan dalam BIM, dibuktikan lewat testing dan commissioning, serta diserahkan dengan gambar as-built dan pelatihan operator.',
                'en' => 'MEP installation coordinated in BIM, proven through testing and commissioning, and handed over with as-built drawings and operator training.',
            ],
        ],
    ],

    [
        'key' => 'civil',
        'icon' => 'Route',
        'featured' => false,
        'title' => ['id' => 'Infrastruktur Lahan & Kawasan', 'en' => 'Site & Park Infrastructure'],
        'slug' => ['id' => 'infrastruktur-lahan-dan-kawasan', 'en' => 'site-and-park-infrastructure'],
        'excerpt' => [
            'id' => 'Penyiapan lahan, jalan kawasan, drainase, dan jaringan utilitas untuk kawasan industri dan logistik, dibangun dari data survei dan uji kepadatan, bukan tebakan.',
            'en' => 'Land preparation, access roads, drainage and utility networks for industrial and logistics parks, built on survey data and compaction tests rather than guesswork.',
        ],
        'problem' => [
            'id' => '<p>Lahan kawasan yang luas jarang rata atau seragam. Elevasinya naik turun, sebagian tanahnya lunak, dan sebagian tergenang saat hujan. Bila volume galian dan timbunan hanya diperkirakan, biaya bisa jauh melampaui anggaran.</p><p>Jalan di atas tanah dasar yang kurang padat mulai retak setelah beberapa bulan dilalui truk bermuatan penuh. Drainase yang terlalu kecil membanjiri kaveling, dan utilitas yang dipasang belakangan membuat jalan baru harus dibongkar lagi.</p>',
            'en' => '<p>Large industrial sites are rarely flat or uniform. Levels rise and fall, some ground is soft, and some floods when it rains. If cut and fill volumes are only estimated, costs can run far past the budget.</p><p>Roads built on a poorly compacted subgrade start cracking after a few months of fully loaded trucks. Undersized drains flood the lots, and utilities laid as an afterthought mean brand-new roads get dug up again.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami mengukur dulu, baru menghitung. Survei drone dan topografi menghasilkan model elevasi digital, sehingga volume galian dan timbunan, kebutuhan material, dan urutan alat berat dihitung dari data, bukan asumsi.</p><ul><li>Survei topografi dan drone, ditambah penyelidikan tanah di titik kritis</li><li>Optimasi galian dan timbunan agar sebanyak mungkin tanah galian dipakai kembali di lokasi yang sama</li><li>Pemadatan berlapis dengan uji kepadatan dan CBR (daya dukung tanah dasar) sebelum perkerasan</li><li>Jalan beton (perkerasan kaku) untuk lalu lintas truk berat, dengan tebal yang dirancang dari beban gandar</li><li>Drainase yang dirancang dari analisis curah hujan, mencakup saluran, gorong-gorong, dan kolam detensi, dengan jalur utilitas terpasang sebelum jalan dicor</li></ul>',
            'en' => '<p>We measure first, then calculate. Drone and topographic surveys produce a digital terrain model, so cut and fill volumes, material needs and the sequence of heavy equipment are worked out from data, not assumptions.</p><ul><li>Topographic and drone surveys, plus soil borings at critical points</li><li>Cut and fill optimization, so as much excavated soil as possible is reused as fill on the same site</li><li>Layered compaction with density and CBR (subgrade bearing capacity) tests before paving</li><li>Concrete roads (rigid pavement) for heavy truck traffic, with thickness designed from axle loads</li><li>Drainage designed from rainfall analysis, including channels, culverts and detention ponds, with utility conduits laid before the roads are poured</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan kawasan dengan kaveling siap bangun, jalan siap untuk truk berat, dan drainase yang sudah melewati musim badai pertamanya.</p><p>Pekerjaan bisa diserahkan per blok, sehingga kaveling pertama dapat dipasarkan atau dibangun sementara tahap berikutnya berjalan. Survei as-built memberi Anda posisi dan elevasi setiap saluran dan jalur utilitas.</p>',
            'en' => '<p>You get a park with lots ready to build on, roads ready for heavy trucks, and drainage that has already been through its first storm season.</p><p>Work can be handed over block by block, so the first lots can be marketed or built on while later phases continue. An as-built survey gives you the position and level of every drain and utility line.</p>',
        ],
        'industries' => [
            'id' => ['Kawasan Industri', 'Logistik & Pergudangan', 'Pengembang Properti', 'Manufaktur Skala Besar', 'Energi & Utilitas'],
            'en' => ['Industrial Parks', 'Logistics & Warehousing', 'Property Developers', 'Large-Scale Manufacturing', 'Energy & Utilities'],
        ],
        'deliverables' => [
            'id' => ['Survei topografi dan model elevasi digital', 'Rencana galian timbunan dan penyiapan lahan', 'Jalan kawasan beton dan perkerasan area truk', 'Saluran drainase, gorong-gorong, dan kolam detensi', 'Jalur utilitas dan jaringan air bersih', 'Laporan uji kepadatan dan survei as-built'],
            'en' => ['Topographic survey and digital terrain model', 'Cut and fill and land preparation plan', 'Concrete park roads and truck court paving', 'Drainage channels, culverts and detention ponds', 'Utility conduits and clean water network', 'Compaction test reports and as-built survey'],
        ],
        'process' => [
            'id' => [
                ['title' => 'Ukur', 'text' => 'Survei drone, topografi, dan tanah memberi kami elevasi dan daya dukung di seluruh lahan.'],
                ['title' => 'Rencanakan', 'text' => 'Elevasi rencana, keseimbangan galian timbunan, trase jalan, dan drainase dihitung lalu disepakati bersama Anda.'],
                ['title' => 'Siapkan', 'text' => 'Lahan digali, ditimbun, dan dipadatkan berlapis. Setiap lapis diuji sebelum lapis berikutnya.'],
                ['title' => 'Bangun & Serahkan', 'text' => 'Utilitas, drainase, dan jalan dibangun per blok, lalu diserahkan bertahap dengan survei as-built.'],
            ],
            'en' => [
                ['title' => 'Measure', 'text' => 'Drone, topographic and soil surveys give us levels and bearing capacity across the whole site.'],
                ['title' => 'Plan', 'text' => 'Design levels, the cut and fill balance, road alignments and drainage are calculated, then agreed with you.'],
                ['title' => 'Prepare', 'text' => 'The land is cut, filled and compacted in layers. Each layer is tested before the next one goes on.'],
                ['title' => 'Build & Hand Over', 'text' => 'Utilities, drainage and roads are built block by block, then handed over in phases with an as-built survey.'],
            ],
        ],
        // REPLACE: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 940, 'prefix' => '', 'suffix' => ' ac', 'decimals' => 0, 'label' => ['id' => 'lahan kawasan disiapkan', 'en' => 'of industrial land prepared']],
            ['value' => 29, 'prefix' => '', 'suffix' => ' mi', 'decimals' => 0, 'label' => ['id' => 'jalan kawasan dibangun', 'en' => 'of industrial roads built']],
            ['value' => 12, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'rata-rata hingga blok pertama siap diserahkan', 'en' => 'on average until the first block is ready to hand over']],
        ],
        'faqs' => [
            [
                'question' => ['id' => 'Kami sudah punya peta lahan. Mengapa perlu survei lagi?', 'en' => 'We already have a site map. Why survey again?'],
                'answer' => [
                    'id' => 'Peta lama sering dibuat untuk keperluan lain dan titiknya tidak cukup untuk menghitung volume tanah. Selisih elevasi satu kaki saja pada lahan 100 acre berarti lebih dari 160.000 yard kubik tanah. Survei drone dan topografi cepat dan murah dibandingkan risiko salah menghitung volume.',
                    'en' => 'Older maps are often made for other purposes and do not have enough points to calculate earthwork volumes. A level difference of just one foot across 100 acres means more than 160,000 cubic yards of soil. A drone and topographic survey is quick and inexpensive compared with the risk of getting volumes wrong.',
                ],
            ],
            [
                'question' => ['id' => 'Jalan kawasan sebaiknya beton atau aspal?', 'en' => 'Should industrial park roads be concrete or asphalt?'],
                'answer' => [
                    'id' => 'Untuk kawasan industri dengan truk berat dan area belok, jalan beton biasanya lebih awet dan lebih murah dirawat, meski biaya awalnya lebih tinggi. Aspal bisa cocok untuk jalan dalam berbeban ringan atau bila jalan harus dibuka lebih cepat. Kami membandingkan keduanya dari biaya sepanjang umur pakai, bukan hanya harga awal.',
                    'en' => 'For industrial parks with heavy trucks and turning areas, concrete roads usually last longer and cost less to maintain, even though they cost more up front. Asphalt can suit lightly loaded internal roads or cases where you need to open sooner. We compare the two on whole-life cost, not just the initial price.',
                ],
            ],
            [
                'question' => ['id' => 'Siapa yang mengurus dokumen lingkungan dan izin lahan?', 'en' => 'Who handles environmental documents and site permits?'],
                'answer' => [
                    'id' => 'Kajian lingkungan serta izin lahan basah atau tata guna lahan biasanya diurus pemilik bersama konsultan lingkungan. Kami menyediakan data teknis yang mereka perlukan, menyiapkan rencana pencegahan pencemaran air hujan untuk konstruksi, lalu menjalankannya di lapangan, seperti mengendalikan debu, sedimen, dan lalu lintas alat berat.',
                    'en' => 'Environmental assessments and any wetland or zoning approvals are usually obtained by the owner with an environmental consultant. We supply the technical data they need, prepare the stormwater pollution prevention plan for construction, then carry it out on site, including controls for dust, sediment and heavy equipment traffic.',
                ],
            ],
            [
                'question' => ['id' => 'Bisakah kawasan diserahkan bertahap?', 'en' => 'Can the park be handed over in phases?'],
                'answer' => [
                    'id' => 'Bisa, dan pada lahan luas kami menyarankannya. Pekerjaan dibagi menjadi beberapa blok, masing-masing dengan akses jalan, drainase, dan utilitas yang berfungsi. Dengan begitu blok pertama bisa dipasarkan, atau pembeli kaveling mulai membangun, sementara blok berikutnya masih dikerjakan.',
                    'en' => 'Yes, and on large sites we recommend it. We split the work into blocks, each with working road access, drainage and utilities. That way the first block can be marketed, or lot buyers can start building, while the next blocks are still in progress.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Kontraktor Infrastruktur Kawasan Industri: Tanah, Jalan, Drainase', 'en' => 'Industrial Park Infrastructure Contractor: Earthwork, Roads, Drainage'],
            'description' => [
                'id' => 'Penyiapan lahan, jalan beton, drainase, dan utilitas kawasan berbasis survei drone dan uji kepadatan, diserahkan blok demi blok.',
                'en' => 'Land preparation, concrete roads, drainage and utilities based on drone surveys and compaction tests, handed over block by block.',
            ],
        ],
    ],

    [
        'key' => 'retrofit',
        'icon' => 'Hammer',
        'featured' => false,
        'title' => ['id' => 'Perkuatan Struktur & Renovasi', 'en' => 'Structural Retrofit & Renovation'],
        'slug' => ['id' => 'perkuatan-struktur-dan-renovasi', 'en' => 'structural-retrofit-and-renovation'],
        'excerpt' => [
            'id' => 'Bangunan lama dinilai dengan data uji, diperkuat untuk beban atau fungsi baru, dan direnovasi saat operasional Anda tetap berjalan.',
            'en' => 'Existing buildings assessed with test data, strengthened for new loads or uses, and renovated while your operation keeps running.',
        ],
        'problem' => [
            'id' => '<p>Banyak pabrik dan gedung dirancang untuk beban dan aturan pada zamannya. Kini Anda ingin mesin yang lebih berat, lantai mezanin, panel surya di atap, atau perubahan fungsi, sementara gambar aslinya tidak lengkap atau sudah lama hilang.</p><p>Membongkar dan membangun ulang itu mahal dan menghentikan operasional berbulan-bulan. Namun menambah beban atas dasar tebakan berbahaya. Retak, tulangan berkarat, dan elemen yang melendut bila dibiarkan cenderung memburuk dan makin mahal diperbaiki.</p>',
            'en' => '<p>Many factories and buildings were designed for the loads and codes of their day. Now you want heavier machines, a mezzanine floor, solar panels on the roof or a change of use, and the original drawings are incomplete or long gone.</p><p>Demolishing and rebuilding is expensive and stops operations for months. But adding load on the strength of a guess is dangerous. Cracks, corroding rebar and sagging members left alone tend to get worse and more expensive to repair.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami menilai bangunan dengan data, bukan firasat. Kondisi nyata struktur diuji, dianalisis terhadap beban baru dan kode terkini, lalu kami memilih metode perkuatan yang paling sedikit mengganggu operasional Anda.</p><ul><li>Survei visual, uji rebound hammer, pengambilan inti beton, dan pemindaian tulangan untuk mengetahui kekuatan dan kondisi material</li><li>Analisis struktur terhadap beban baru, termasuk pemeriksaan angin dan gempa</li><li>Pilihan metode perkuatan: CFRP (lembaran serat karbon yang direkatkan ke beton), selubung baja, pembesaran penampang beton, atau fondasi tambahan</li><li>Metode bertahap dengan perancah sementara, pengendalian debu dan bising, serta pekerjaan di luar jam produksi bila perlu</li><li>Uji beban setelah perkuatan bila diperlukan, untuk membuktikan kapasitas barunya</li></ul>',
            'en' => '<p>We assess buildings with data, not hunches. The actual condition of the structure is tested, analyzed against the new loads and current codes, and then we choose the strengthening method that disturbs your operation the least.</p><ul><li>Visual survey, rebound hammer tests, concrete core sampling and rebar scanning to establish material strength and condition</li><li>Structural analysis against the new loads, including wind and seismic checks</li><li>A choice of strengthening methods: CFRP (carbon-fiber sheets bonded to concrete), steel jacketing, concrete section enlargement or additional foundations</li><li>A phased method with temporary shoring, dust and noise control, and work outside production hours where needed</li><li>A load test after strengthening where required, to prove the new capacity</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda memiliki bangunan yang kapasitasnya diketahui dan terdokumentasi, sehingga mesin atau fungsi baru bisa masuk atas dasar perhitungan yang jelas.</p><p>Perkuatan biasanya jauh lebih murah daripada membangun ulang, dan operasional Anda hanya berhenti pada jendela waktu singkat yang disepakati sejak awal.</p>',
            'en' => '<p>You end up with a building whose capacity is known and documented, so new machinery or a new use can move in on the basis of clear calculations.</p><p>Strengthening usually costs far less than rebuilding, and your operation only pauses during short windows agreed at the outset.</p>',
        ],
        'industries' => [
            'id' => ['Tekstil & Garmen', 'Manufaktur', 'Gedung Perkantoran Lama', 'Pergudangan', 'Pendidikan & Fasilitas Publik'],
            'en' => ['Textiles & Apparel', 'Manufacturing', 'Older Office Buildings', 'Warehousing', 'Education & Public Facilities'],
        ],
        'deliverables' => [
            'id' => ['Laporan penilaian kondisi struktur', 'Hasil uji material: rebound hammer, inti beton, pemindaian tulangan', 'Analisis struktur dan desain perkuatan', 'Metode kerja bertahap dan rencana perancah', 'Pekerjaan perkuatan dan renovasi', 'Laporan uji beban dan gambar as-built'],
            'en' => ['Structural condition assessment report', 'Material test results: rebound hammer, cores and rebar scans', 'Structural analysis and strengthening design', 'Phased work plan and shoring plan', 'Strengthening and renovation work', 'Load test report and as-built drawings'],
        ],
        'process' => [
            'id' => [
                ['title' => 'Nilai', 'text' => 'Survei lapangan dan uji material memetakan kekuatan beton, posisi tulangan, dan kerusakan yang ada.'],
                ['title' => 'Analisis', 'text' => 'Struktur dihitung ulang untuk beban baru: mana yang aman, mana yang perlu diperkuat, dan apa saja pilihannya.'],
                ['title' => 'Perkuat', 'text' => 'Pekerjaan berjalan bertahap, dengan perancah dan zona kerja yang terpisah dari area produksi.'],
                ['title' => 'Buktikan', 'text' => 'Uji beban bila perlu, gambar as-built, dan laporan kapasitas akhir untuk arsip dan perizinan Anda.'],
            ],
            'en' => [
                ['title' => 'Assess', 'text' => 'Site surveys and material tests map concrete strength, rebar positions and existing damage.'],
                ['title' => 'Analyze', 'text' => 'The structure is recalculated for the new loads, showing what is safe, what needs strengthening and the options for doing it.'],
                ['title' => 'Strengthen', 'text' => 'Work proceeds in phases, with shoring and work zones kept separate from production areas.'],
                ['title' => 'Prove', 'text' => 'A load test where needed, as-built drawings and a final capacity report for your records and permits.'],
            ],
        ],
        // REPLACE: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 45, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'bangunan diperkuat atau direnovasi', 'en' => 'buildings strengthened or renovated']],
            ['value' => 4, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'dari survei lapangan ke laporan penilaian struktur', 'en' => 'from site survey to structural assessment report']],
            ['value' => 55, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'rata-rata biaya perkuatan terhadap estimasi bangun ulang', 'en' => 'average retrofit cost relative to a rebuild estimate']],
        ],
        'faqs' => [
            [
                'question' => ['id' => 'Bagaimana mengetahui bangunan kami perlu diperkuat?', 'en' => 'How do we know whether our building needs strengthening?'],
                'answer' => [
                    'id' => 'Tanda peringatannya antara lain retak pada balok atau kolom, beton terkelupas dengan tulangan terlihat, lantai melendut, dan karat pada rangka baja. Di luar itu, setiap rencana menambah beban, seperti mesin baru, mezanin, atau panel surya di atap, sebaiknya diawali penilaian struktur, meski bangunan tampak baik-baik saja.',
                    'en' => 'Warning signs include cracks in beams or columns, spalling concrete with exposed rebar, sagging floors and rust on steel frames. Beyond that, any plan to add load, such as new machinery, a mezzanine or rooftop solar, should start with a structural assessment, even if the building looks fine.',
                ],
            ],
            [
                'question' => ['id' => 'Bisakah perkuatan dilakukan tanpa menghentikan produksi?', 'en' => 'Can strengthening be done without stopping production?'],
                'answer' => [
                    'id' => 'Sebagian besar bisa. Kami membagi bangunan menjadi zona kerja yang terpisah dari lini produksi, memasang perancah, serta mengendalikan debu dan getaran. Pekerjaan yang benar-benar membutuhkan area kosong dijadwalkan pada hari libur atau penghentian mesin terencana, sehingga waktu henti sesingkat mungkin.',
                    'en' => 'Most of it can. We divide the building into work zones separated from production lines, install shoring and control dust and vibration. Anything that truly needs an empty area is scheduled for holidays or planned machine shutdowns, keeping downtime as short as possible.',
                ],
            ],
            [
                'question' => ['id' => 'Apakah perkuatan atau perubahan fungsi memerlukan izin?', 'en' => 'Do strengthening work or a change of use need a permit?'],
                'answer' => [
                    'id' => 'Perubahan struktur atau fungsi bangunan umumnya memerlukan izin bangunan, dan perubahan fungsi biasanya memerlukan sertifikat izin huni baru. Di awal, kami meninjau berkas bangunan Anda, lalu menyiapkan gambar dan perhitungan struktur bersegel untuk pengajuan. Persyaratan berbeda antar wilayah, jadi kami memastikannya ke kantor perizinan setempat.',
                    'en' => 'Changes to a building\'s structure or use generally require a building permit, and a change of use usually calls for a new certificate of occupancy. At the start we review your existing building records, then prepare the sealed drawings and calculations needed for the application. Requirements vary by jurisdiction, so we confirm them with the local building department.',
                ],
            ],
            [
                'question' => ['id' => 'Apa itu CFRP, dan kapan dipakai?', 'en' => 'What is CFRP, and when is it used?'],
                'answer' => [
                    'id' => 'CFRP (carbon fiber reinforced polymer) adalah lembaran atau strip serat karbon yang direkatkan ke permukaan beton dengan epoksi untuk menambah kekuatan lentur atau geser. Bahannya tipis dan ringan, sehingga hampir tidak menambah beban atau memakan ruang, dan cepat dipasang. CFRP cocok untuk balok, pelat, dan kolom yang betonnya masih baik; untuk kerusakan berat, metode lain sering lebih tepat.',
                    'en' => 'CFRP (carbon fiber reinforced polymer) is a carbon-fiber sheet or strip bonded to the concrete surface with epoxy to add bending or shear strength. It is thin and light, so it adds almost no load and takes up almost no space, and it goes on quickly. CFRP suits beams, slabs and columns whose concrete is still sound; for heavy damage, other methods are often a better fit.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Perkuatan Struktur dan Renovasi Pabrik dan Gedung', 'en' => 'Structural Strengthening and Renovation for Factories and Buildings'],
            'description' => [
                'id' => 'Penilaian struktur berbasis uji, desain perkuatan (CFRP, selubung baja, fondasi tambahan), dan renovasi bertahap tanpa menghentikan operasional.',
                'en' => 'Test-based structural assessment, strengthening design (CFRP, steel jacketing, extra foundations) and phased renovation without shutting down operations.',
            ],
        ],
    ],
];
