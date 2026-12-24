<?php

/*
 * Seed content: services (6 items, bilingual id/en) for Rangka (PT Rangka Bangun Nusantara),
 * a fictional general contractor and design-build firm.
 * All statistics, client names, project figures and outcomes are fictional sample content.
 */

return [
    [
        'key' => 'design-build',
        'icon' => 'DraftingCompass',
        'featured' => true,
        'title' => [
            'id' => 'Rancang Bangun (Design & Build)',
            'en' => 'Design & Build',
        ],
        'slug' => [
            'id' => 'rancang-bangun',
            'en' => 'design-and-build',
        ],
        'excerpt' => [
            'id' => 'Satu kontrak dan satu penanggung jawab dari konsep hingga serah terima. Biaya dikunci sejak desain, bukan ditemukan saat konstruksi.',
            'en' => 'One contract and one accountable team from first sketch to handover. Costs are settled during design, not discovered halfway through construction.',
        ],
        'problem' => [
            'id' => '<p>Pada pola tender terpisah, konsultan perencana menggambar, lalu kontraktor menawar gambar itu. Celah di antara keduanya baru terlihat di lapangan: detail yang sulit dibangun, volume yang meleset dari RAB (Rencana Anggaran Biaya), dan daftar pekerjaan tambah yang terus memanjang.</p><p>Pemilik proyek terjebak di tengah, menengahi dua pihak yang saling menunjuk. Jadwal mundur, anggaran membengkak, dan tidak ada satu pihak pun yang bertanggung jawab penuh atas bangunan yang akhirnya Anda terima.</p>',
            'en' => '<p>In a traditional split tender, the designer draws and the contractor prices the drawings. The gaps between the two only show up on site: details that are hard to build, quantities that drift away from the budget, and a variation list that keeps growing.</p><p>The owner ends up in the middle, refereeing two parties who blame each other. The schedule slips, the budget swells, and nobody is fully answerable for the building you finally receive.</p>',
        ],
        'approach' => [
            'id' => '<p>Arsitek, insinyur struktur dan MEP, estimator biaya, dan manajer proyek kami bekerja sebagai satu tim sejak hari pertama. Setiap keputusan desain langsung dihitung biayanya, sehingga Anda memilih dengan angka di depan mata, bukan dengan perkiraan.</p><ul><li>Studi tapak dan desain konsep yang berangkat dari cara operasional Anda berjalan</li><li>Value engineering: alternatif material dan sistem struktur dibandingkan dari sisi biaya dan umur pakai</li><li>Model BIM (Building Information Modeling) terkoordinasi untuk menemukan benturan struktur dan MEP sebelum konstruksi</li><li>RAB terbuka dan harga kontrak lump sum yang dikunci setelah desain rinci (DED) Anda setujui</li><li>Pengurusan PBG (Persetujuan Bangunan Gedung) dan SLF (Sertifikat Laik Fungsi) oleh tim perizinan kami</li></ul>',
            'en' => '<p>Our architects, structural and MEP engineers, cost estimators and project managers work as one team from day one. Every design decision is priced as it is made, so you choose with real numbers in front of you rather than estimates.</p><ul><li>A site study and concept design that start from how your operation actually runs</li><li>Value engineering: alternative materials and structural systems compared on cost and service life</li><li>A coordinated BIM (Building Information Modeling) model that catches structure and MEP clashes before anything is built</li><li>An open cost plan and a lump-sum contract price, fixed once you approve the detailed design</li><li>Building approval (PBG) and the certificate of occupancy (SLF) handled by our permitting team</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan satu titik tanggung jawab: bila ada masalah desain atau pelaksanaan, Rangka yang menyelesaikannya. Harga kontrak diketahui sebelum alat berat masuk, dan perubahan hanya terjadi bila Anda yang memintanya.</p><p>Karena desain dan konstruksi berjalan tumpang tindih, pekerjaan tanah dan fondasi bisa dimulai sementara detail arsitektur difinalkan. Bangunan umumnya siap dipakai lebih awal dibanding pola tender terpisah.</p>',
            'en' => '<p>You get a single point of responsibility: if something goes wrong in design or on site, Rangka fixes it. The contract price is known before the first excavator arrives, and it only changes when you ask for a change.</p><p>Because design and construction overlap, earthworks and foundations can start while the architectural details are still being finalised. Buildings are usually ready for use sooner than under a split tender.</p>',
        ],
        'industries' => [
            'id' => ['Logistik & Pergudangan', 'Makanan & Minuman', 'Manufaktur', 'Properti Komersial', 'Ritel & Distribusi'],
            'en' => ['Logistics & Warehousing', 'Food & Beverage', 'Manufacturing', 'Commercial Property', 'Retail & Distribution'],
        ],
        'deliverables' => [
            'id' => [
                'Studi tapak dan desain konsep',
                'Gambar DED arsitektur, struktur, dan MEP',
                'Model BIM terkoordinasi',
                'RAB/BoQ terbuka dan kontrak lump sum',
                'Dokumen permohonan PBG dan SLF',
                'As-built drawing dan manual operasi & pemeliharaan',
            ],
            'en' => [
                'Site study and concept design',
                'Detailed architectural, structural and MEP drawings',
                'Coordinated BIM model',
                'Open bill of quantities and a lump-sum contract',
                'PBG and SLF application documents',
                'As-built drawings and operation & maintenance manuals',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Brief & Tapak', 'text' => 'Kami mempelajari kebutuhan operasional, alur barang dan orang, serta kondisi lahan lewat survei topografi dan penyelidikan tanah.'],
                ['title' => 'Desain & Biaya', 'text' => 'Desain konsep dikembangkan hingga DED bersama estimasi biaya. Value engineering menutup selisih terhadap anggaran Anda.'],
                ['title' => 'Bangun', 'text' => 'Konstruksi berjalan dengan kurva-S, laporan progres mingguan, dan inspeksi mutu di setiap tahap kritis.'],
                ['title' => 'Serahkan', 'text' => 'Uji fungsi, serah terima pertama (PHO), as-built drawing, pelatihan tim Anda, lalu masa pemeliharaan.'],
            ],
            'en' => [
                ['title' => 'Brief & Site', 'text' => 'We study how you operate, how goods and people move, and what the land is like through a topographic survey and soil investigation.'],
                ['title' => 'Design & Cost', 'text' => 'The concept is developed into detailed design with a live cost estimate. Value engineering closes any gap to your budget.'],
                ['title' => 'Build', 'text' => 'Construction runs against an S-curve, with weekly progress reports and quality inspections at every critical stage.'],
                ['title' => 'Hand Over', 'text' => 'Functional testing, provisional handover (PHO), as-built drawings, training for your team, then the maintenance period.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 60, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'proyek rancang-bangun diserahkan sejak 2009', 'en' => 'design-build projects handed over since 2009']],
            ['value' => 2.8, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'rata-rata pekerjaan tambah terhadap nilai kontrak awal', 'en' => 'average variations against the original contract value']],
            ['value' => 6, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'dari brief ke desain konsep dan estimasi biaya awal', 'en' => 'from brief to concept design and a first cost estimate']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apa bedanya rancang-bangun dengan tender terpisah?',
                    'en' => 'How is design and build different from a split tender?',
                ],
                'answer' => [
                    'id' => 'Pada tender terpisah, Anda mengontrak konsultan perencana dan kontraktor secara terpisah, sehingga risiko kesalahan gambar ada di pihak Anda. Pada rancang-bangun, desain dan pelaksanaan ada dalam satu kontrak dengan Rangka. Bila gambar tidak bisa dibangun atau volumenya kurang, itu menjadi tanggung jawab kami, bukan pekerjaan tambah untuk Anda.',
                    'en' => 'In a split tender you hire the designer and the contractor separately, so the risk of drawing errors sits with you. In design and build, design and construction sit in one contract with Rangka. If a drawing cannot be built or a quantity was missed, that is our problem to solve, not a variation on your bill.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Kami sudah punya arsitek. Apakah tetap bisa memakai rancang-bangun?',
                    'en' => 'We already have an architect. Can we still use design and build?',
                ],
                'answer' => [
                    'id' => 'Bisa. Kami mengambil desain konsep dari arsitek Anda, lalu mengembangkannya menjadi DED struktur dan MEP serta gambar kerja yang siap dibangun. Arsitek Anda tetap mengawal maksud desain dan menyetujui material tampak, sementara tanggung jawab teknis dan biaya ada di kami. Pembagian peran ini dituliskan di kontrak sejak awal.',
                    'en' => 'Yes. We take your architect\'s concept and develop it into detailed structural and MEP design and buildable working drawings. Your architect keeps ownership of the design intent and approves visible finishes, while technical and cost responsibility stays with us. The split of roles is written into the contract from the start.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Kapan harga kontrak benar-benar dikunci?',
                    'en' => 'When is the contract price actually fixed?',
                ],
                'answer' => [
                    'id' => 'Setelah DED Anda setujui. Sebelum itu kami memberikan estimasi bertahap yang makin akurat: pada tahap konsep rentangnya masih lebar, lalu menyempit di tahap pradesain. Setelah DED disetujui, harga lump sum berlaku dan hanya berubah bila Anda meminta perubahan lingkup secara tertulis.',
                    'en' => 'Once you approve the detailed design. Before that we give staged estimates that tighten as the design develops: the range is wide at concept stage and narrows at schematic design. After approval the lump-sum price applies, and it only moves if you request a scope change in writing.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Siapa yang mengawasi mutu bila desain dan konstruksi dari pihak yang sama?',
                    'en' => 'Who checks quality when the same firm designs and builds?',
                ],
                'answer' => [
                    'id' => 'Anda tetap bebas menunjuk konsultan manajemen konstruksi atau pengawas independen, dan kami menyarankannya untuk proyek besar. Rencana inspeksi dan pengujian, hasil uji beton dan baja, serta laporan mingguan kami dibuka penuh untuk mereka. Setiap tahap kritis, seperti pengecoran fondasi, baru berjalan setelah diperiksa bersama.',
                    'en' => 'You are free to appoint an independent construction manager or site supervisor, and on larger projects we recommend it. Our inspection and test plan, concrete and steel test results and weekly reports are fully open to them. Critical stages, such as pouring foundations, only go ahead after a joint inspection.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Kontraktor Rancang Bangun (Design & Build) Pabrik dan Gedung',
                'en' => 'Design & Build Contractor for Factories and Buildings',
            ],
            'description' => [
                'id' => 'Satu kontrak dari desain hingga serah terima: RAB terbuka, harga lump sum dikunci setelah DED, BIM terkoordinasi, dan pengurusan PBG serta SLF.',
                'en' => 'One contract from design to handover: an open cost plan, a lump-sum price fixed after detailed design, coordinated BIM, and PBG and SLF approvals handled.',
            ],
        ],
    ],

    [
        'key' => 'industrial',
        'icon' => 'Factory',
        'featured' => true,
        'title' => [
            'id' => 'Pabrik & Gudang',
            'en' => 'Factories & Warehouses',
        ],
        'slug' => [
            'id' => 'pabrik-dan-gudang',
            'en' => 'factories-and-warehouses',
        ],
        'excerpt' => [
            'id' => 'Pabrik, gudang distribusi, dan cold storage yang dirancang mengikuti alur produksi dan beban rak Anda, dengan lantai yang tetap rata setelah bertahun-tahun dilindas forklift.',
            'en' => 'Factories, distribution centres and cold stores planned around your production flow and racking loads, with floors that stay flat after years of forklift traffic.',
        ],
        'problem' => [
            'id' => '<p>Bangunan industri jarang gagal di hal yang terlihat di brosur. Masalahnya ada di detail: lantai yang retak dan bergelombang di bawah rak tinggi, atap yang bocor di sambungan, kolom yang memotong jalur forklift, dan dock yang tidak pas dengan tinggi bak truk.</p><p>Setiap minggu keterlambatan berarti produksi yang tertunda atau sewa gudang sementara yang terus berjalan. Sementara itu, memperbaiki lantai atau fondasi setelah mesin dan rak terpasang hampir selalu lebih mahal daripada membangunnya dengan benar sejak awal.</p>',
            'en' => '<p>Industrial buildings rarely fail at what shows up in the brochure. They fail at the details: floors that crack and undulate under high racking, roofs that leak at the laps, columns that cut across forklift aisles, and docks that do not match the truck bed height.</p><p>Every week of delay means deferred production or another month of temporary warehouse rent. And fixing a floor or a foundation after the machines and racking are in is almost always more expensive than getting it right the first time.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami mulai dari alur material Anda, bukan dari denah standar. Bentang kolom, tinggi bersih, posisi dock, dan beban lantai ditentukan oleh cara barang bergerak dan disimpan di dalam bangunan.</p><ul><li>Penyelidikan tanah (sondir dan bor) untuk menentukan fondasi, termasuk tiang pancang di lahan bertanah lunak</li><li>Rangka baja PEB (pre-engineered building), yaitu baja yang dirancang dan dipabrikasi khusus sehingga bentang lebar tanpa kolom tengah bisa dicapai dengan efisien</li><li>Lantai beton industri yang dihitung dari beban kaki rak dan roda forklift, lengkap dengan floor hardener (lapisan pengeras permukaan) dan pola siar yang terencana</li><li>Untuk cold storage: panel insulasi, penghalang uap, dan pemanas atau ventilasi bawah lantai agar tanah di bawahnya tidak membeku dan mengangkat lantai</li><li>Loading dock dengan dock leveler, area manuver truk, serta sistem hydrant dan sprinkler sesuai fungsi bangunan</li></ul>',
            'en' => '<p>We start from your material flow, not from a standard floor plan. Column spacing, clear height, dock positions and floor loads are all set by how goods move and are stored inside the building.</p><ul><li>Soil investigation (cone penetration tests and boreholes) to choose the foundation, including driven piles on soft ground</li><li>A pre-engineered building (PEB) steel frame, designed and fabricated to order so wide column-free spans come at a sensible cost</li><li>An industrial concrete floor designed for rack leg and forklift wheel loads, with a floor hardener topping and a planned joint layout</li><li>For cold stores: insulated panels, a vapour barrier, and underfloor heating or ventilation so the ground below never freezes and heaves the slab</li><li>Loading docks with dock levellers, truck manoeuvring areas, and hydrant and sprinkler systems matched to the building\'s use</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda menerima bangunan yang siap beroperasi pada tanggal yang disepakati: lantai siap menerima rak tinggi, dock siap menerima truk, dan utilitas yang kapasitasnya sudah memperhitungkan rencana ekspansi.</p><p>Setiap pengecoran lantai, sambungan baja, dan lapisan atap punya catatan uji dan foto, sehingga tim fasilitas Anda tahu persis apa yang ada di bawah dan di atas mereka.</p>',
            'en' => '<p>You receive a building that is ready to operate on the agreed date: floors ready for high-bay racking, docks ready for trucks, and utilities sized with your expansion plans already in mind.</p><p>Every slab pour, steel connection and roof layer comes with test records and photos, so your facilities team knows exactly what lies beneath and above them.</p>',
        ],
        'industries' => [
            'id' => ['Makanan & Minuman', 'Logistik & Cold Chain', 'Otomotif & Komponen', 'Kemasan', 'Elektronik'],
            'en' => ['Food & Beverage', 'Logistics & Cold Chain', 'Automotive & Components', 'Packaging', 'Electronics'],
        ],
        'deliverables' => [
            'id' => [
                'Tata letak bangunan dan studi alur material',
                'Laporan penyelidikan tanah dan desain fondasi',
                'Bangunan rangka baja PEB lengkap dengan atap dan dinding',
                'Lantai beton industri dengan floor hardener',
                'Loading dock, dock leveler, dan area manuver truk',
                'Laporan uji material dan as-built drawing',
            ],
            'en' => [
                'Building layout and material flow study',
                'Soil investigation report and foundation design',
                'PEB steel building complete with roof and cladding',
                'Industrial concrete floor with floor hardener',
                'Loading docks, dock levellers and truck yard',
                'Material test reports and as-built drawings',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Tata Letak', 'text' => 'Alur produksi, kebutuhan rak, dan pergerakan truk diterjemahkan menjadi denah, bentang kolom, dan tinggi bersih bangunan.'],
                ['title' => 'Fondasi', 'text' => 'Hasil penyelidikan tanah menentukan jenis fondasi. Tiang pancang diuji sebelum pekerjaan berikutnya dimulai.'],
                ['title' => 'Rangka & Atap', 'text' => 'Baja PEB dipabrikasi paralel dengan pekerjaan fondasi, lalu didirikan dan ditutup atap secepatnya agar lantai dicor di bawah naungan.'],
                ['title' => 'Lantai & Serah Terima', 'text' => 'Lantai dicor per segmen dan diukur kerataannya, lalu dock, utilitas, dan proteksi kebakaran diuji sebelum diserahkan.'],
            ],
            'en' => [
                ['title' => 'Layout', 'text' => 'Production flow, racking needs and truck movements are turned into a floor plan, column grid and clear height.'],
                ['title' => 'Foundations', 'text' => 'The soil investigation sets the foundation type. Piles are tested before the next stage begins.'],
                ['title' => 'Frame & Roof', 'text' => 'PEB steel is fabricated while foundations go in, then erected and roofed quickly so the floor is poured under cover.'],
                ['title' => 'Floor & Handover', 'text' => 'The floor is poured bay by bay and checked for flatness, then docks, utilities and fire protection are tested before handover.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 1.4, 'prefix' => '', 'suffix' => ['id' => ' juta m²', 'en' => ' million m²'], 'decimals' => 1, 'label' => ['id' => 'luas pabrik dan gudang terbangun', 'en' => 'of factory and warehouse floor built']],
            ['value' => 85, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'pabrik, gudang, dan cold storage diserahkan', 'en' => 'factories, warehouses and cold stores handed over']],
            ['value' => 28, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'rata-rata waktu bangun gudang PEB 10.000 m²', 'en' => 'typical build time for a 10,000 m² PEB warehouse']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Berapa lama membangun gudang atau pabrik?',
                    'en' => 'How long does it take to build a warehouse or factory?',
                ],
                'answer' => [
                    'id' => 'Untuk gudang rangka baja sekitar 10.000 m² dengan fondasi tiang pancang, konstruksi umumnya memakan waktu enam sampai delapan bulan. Faktor yang paling menentukan adalah kondisi tanah, kecepatan persetujuan gambar, dan waktu pengiriman baja. Jadwal rinci dalam bentuk kurva-S kami berikan bersama penawaran.',
                    'en' => 'For a steel-framed warehouse of around 10,000 m² on driven piles, construction usually takes six to eight months. The biggest drivers are ground conditions, how quickly drawings are approved, and steel delivery lead times. A detailed S-curve schedule comes with our quotation.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Mengapa lantai gudang sering retak, dan bagaimana Anda mencegahnya?',
                    'en' => 'Why do warehouse floors crack, and how do you prevent it?',
                ],
                'answer' => [
                    'id' => 'Penyebab paling umum adalah tanah dasar yang kurang padat, susut beton yang tidak dikendalikan, dan siar yang ditempatkan asal-asalan. Kami menguji pemadatan tanah dasar, menghitung tebal pelat dan tulangan dari beban rak yang sebenarnya, merencanakan pola siar, dan merawat beton dengan benar setelah dicor. Spesifikasi kerataan disesuaikan dengan jenis forklift yang akan Anda pakai.',
                    'en' => 'The usual causes are a poorly compacted subgrade, uncontrolled concrete shrinkage and joints placed without a plan. We test subgrade compaction, size the slab and reinforcement from your actual racking loads, plan the joint layout and cure the concrete properly after pouring. The flatness specification is matched to the forklifts you will run.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah ekspansi dibangun sementara pabrik lama tetap beroperasi?',
                    'en' => 'Can you build an extension while our existing plant keeps running?',
                ],
                'answer' => [
                    'id' => 'Bisa, dan ini cukup sering kami kerjakan. Area kerja dipisahkan dengan pagar dan jalur logistik sendiri, debu dan getaran dikendalikan, dan pekerjaan yang menyentuh bangunan lama, seperti penyambungan atap atau utilitas, dijadwalkan pada jam atau hari yang Anda tentukan. Rencana ini disepakati dengan tim produksi dan K3 Anda sebelum mulai.',
                    'en' => 'Yes, and we do it often. The work area is fenced off with its own logistics route, dust and vibration are controlled, and anything that touches the existing building, such as tying in the roof or utilities, is scheduled for hours or days you choose. The plan is agreed with your production and safety teams before we start.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apa yang berbeda saat membangun cold storage?',
                    'en' => 'What is different about building a cold store?',
                ],
                'answer' => [
                    'id' => 'Bangunan dingin menuntut selubung yang benar-benar rapat: panel insulasi tersambung tanpa celah, penghalang uap yang utuh, serta pintu dan dock seal yang menahan udara dingin. Lantainya perlu pemanas atau ventilasi bawah lantai agar tanah tidak membeku. Kami bekerja bersama spesialis refrigerasi pilihan Anda atau rekanan kami, dan seluruh antarmuka diatur dalam satu jadwal.',
                    'en' => 'A cold store needs a truly airtight envelope: insulated panels joined without gaps, a continuous vapour barrier, and doors and dock seals that keep the cold in. The floor needs underfloor heating or ventilation so the ground does not freeze. We work alongside your refrigeration specialist or one of ours, with every interface managed in a single programme.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Kontraktor Pabrik, Gudang, dan Cold Storage',
                'en' => 'Factory, Warehouse and Cold Storage Contractor',
            ],
            'description' => [
                'id' => 'Pabrik dan gudang rangka baja PEB dengan lantai industri yang dihitung dari beban rak, fondasi berdasar penyelidikan tanah, dan serah terima tepat jadwal.',
                'en' => 'PEB steel factories and warehouses with industrial floors designed for racking loads, foundations based on soil investigation, and on-schedule handover.',
            ],
        ],
    ],

    [
        'key' => 'commercial',
        'icon' => 'Building2',
        'featured' => false,
        'title' => [
            'id' => 'Gedung Komersial & Perkantoran',
            'en' => 'Commercial & Office Buildings',
        ],
        'slug' => [
            'id' => 'gedung-komersial-dan-perkantoran',
            'en' => 'commercial-and-office-buildings',
        ],
        'excerpt' => [
            'id' => 'Gedung kantor dan komersial bertingkat, dari galian basement hingga fasad, dikerjakan dengan siklus lantai yang terukur dan koordinasi MEP sebelum plafon ditutup.',
            'en' => 'Multi-storey office and commercial buildings, from basement excavation to facade, delivered on a measured floor cycle with MEP coordinated before the ceilings close.',
        ],
        'problem' => [
            'id' => '<p>Gedung bertingkat di tengah kota punya banyak titik rawan: galian basement di samping bangunan tetangga, air tanah yang harus dikendalikan, logistik material di lahan sempit, dan ratusan jalur pipa, kabel, serta ducting yang berebut ruang di atas plafon.</p><p>Bagi pemilik gedung, setiap bulan keterlambatan berarti pendapatan sewa yang hilang dan penyewa yang menunggu. Masalah koordinasi yang ditemukan terlambat sering berakhir dengan plafon yang diturunkan atau dinding yang dibongkar ulang.</p>',
            'en' => '<p>A high-rise in the middle of a city has many pressure points: a basement dug right next to neighbouring buildings, groundwater to control, material logistics on a tight plot, and hundreds of pipes, cables and ducts competing for space above the ceiling.</p><p>For the owner, every month of delay is lost rental income and tenants left waiting. Coordination problems found too late usually end with lowered ceilings or walls being opened up again.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami merencanakan metode kerja sebelum menawar harga. Urutan galian, penahan tanah, jalur keluar-masuk material, dan posisi tower crane ditetapkan lebih dulu, karena di situlah biaya dan risiko proyek gedung paling banyak ditentukan.</p><ul><li>Survei kondisi bangunan tetangga yang terdokumentasi sebelum galian, lalu pemantauan penurunan selama pekerjaan basement</li><li>Dinding penahan tanah dan dewatering (pengendalian air tanah) yang dirancang dari data penyelidikan tanah</li><li>Siklus struktur per lantai yang direncanakan, dengan bekisting sistem dan jadwal pengecoran yang konsisten</li><li>Koordinasi struktur, MEP, dan plafon di model BIM sebelum shop drawing diterbitkan</li><li>Mock-up fasad untuk menguji tampilan dan kekedapan air sebelum produksi massal</li></ul>',
            'en' => '<p>We plan the construction method before we price the job. The excavation sequence, earth retention, material access and tower crane position come first, because that is where most of the cost and risk in a building project is decided.</p><ul><li>A documented condition survey of neighbouring buildings before excavation, then settlement monitoring throughout the basement works</li><li>Retaining walls and dewatering (groundwater control) designed from soil investigation data</li><li>A planned structural cycle per floor, with system formwork and a steady pour schedule</li><li>Structure, MEP and ceiling coordination in a BIM model before shop drawings are issued</li><li>A facade mock-up to test appearance and watertightness before full production</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Struktur naik dengan ritme yang bisa Anda pantau setiap minggu, dan tinggi plafon yang dijanjikan kepada penyewa benar-benar tercapai karena ruang di atasnya sudah dikoordinasikan.</p><p>Gedung diserahkan dengan as-built drawing, hasil testing dan commissioning, serta dokumen pendukung SLF, sehingga Anda bisa mulai menyerahkan ruang kepada penyewa tanpa menunggu kelengkapan administrasi.</p>',
            'en' => '<p>The structure rises at a rhythm you can track week by week, and the ceiling heights promised to tenants are actually delivered because the space above them was coordinated in advance.</p><p>The building is handed over with as-built drawings, testing and commissioning results and the documents needed for the SLF, so you can start handing space to tenants without waiting on paperwork.</p>',
        ],
        'industries' => [
            'id' => ['Properti Komersial', 'Kantor Pusat Korporat', 'Perhotelan', 'Pendidikan', 'Fasilitas Kesehatan'],
            'en' => ['Commercial Property', 'Corporate Headquarters', 'Hospitality', 'Education', 'Healthcare Facilities'],
        ],
        'deliverables' => [
            'id' => [
                'Metode kerja dan rencana logistik lokasi',
                'Survei kondisi bangunan tetangga dan laporan pemantauan',
                'Pekerjaan basement, penahan tanah, dan dewatering',
                'Struktur beton bertulang hingga atap',
                'Fasad, mock-up, dan uji kekedapan air',
                'As-built drawing, dokumen pendukung SLF, dan manual O&M',
            ],
            'en' => [
                'Construction method statement and site logistics plan',
                'Neighbour condition survey and monitoring reports',
                'Basement, earth retention and dewatering works',
                'Reinforced concrete structure up to the roof',
                'Facade, mock-up and water-tightness testing',
                'As-built drawings, SLF supporting documents and O&M manuals',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Metode', 'text' => 'Urutan galian, penahan tanah, posisi tower crane, dan jalur material direncanakan sebelum harga ditetapkan.'],
                ['title' => 'Bawah Tanah', 'text' => 'Basement dikerjakan dengan pemantauan air tanah dan bangunan tetangga. Data pemantauan dibagikan kepada Anda setiap minggu.'],
                ['title' => 'Struktur & Fasad', 'text' => 'Lantai naik dengan siklus tetap, diikuti fasad dan pekerjaan MEP yang sudah dikoordinasikan di model BIM.'],
                ['title' => 'Uji & Serahkan', 'text' => 'Testing dan commissioning seluruh sistem, perbaikan daftar cacat, lalu serah terima bersama dokumen SLF.'],
            ],
            'en' => [
                ['title' => 'Method', 'text' => 'The excavation sequence, earth retention, crane position and material routes are planned before the price is set.'],
                ['title' => 'Below Ground', 'text' => 'The basement is built with groundwater and neighbour monitoring. The data is shared with you every week.'],
                ['title' => 'Frame & Facade', 'text' => 'Floors go up on a steady cycle, followed by the facade and MEP works already coordinated in the BIM model.'],
                ['title' => 'Test & Hand Over', 'text' => 'Testing and commissioning of every system, the snag list closed out, then handover with the SLF documents.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 22, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'gedung bertingkat diserahkan sejak 2009', 'en' => 'multi-storey buildings handed over since 2009']],
            ['value' => 310, 'prefix' => '', 'suffix' => ['id' => ' ribu m²', 'en' => 'k m²'], 'decimals' => 0, 'label' => ['id' => 'luas lantai gedung komersial terbangun', 'en' => 'of commercial floor area built']],
            ['value' => 8, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 0, 'label' => ['id' => 'siklus struktur per lantai tipikal', 'en' => 'structural cycle per typical floor']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Bagaimana Anda melindungi bangunan tetangga saat menggali basement?',
                    'en' => 'How do you protect neighbouring buildings during basement excavation?',
                ],
                'answer' => [
                    'id' => 'Sebelum galian, kami mendokumentasikan kondisi bangunan di sekitar lokasi dengan foto dan catatan retak yang sudah ada, idealnya disaksikan pemiliknya. Selama pekerjaan basement, penurunan tanah dan muka air tanah dipantau secara berkala dengan batas waspada yang disepakati. Bila angka mendekati batas, metode kerja disesuaikan sebelum galian dilanjutkan.',
                    'en' => 'Before we dig, we record the condition of surrounding buildings with photos and notes on existing cracks, ideally witnessed by their owners. During basement works, ground settlement and groundwater levels are monitored at set intervals against agreed alert limits. If readings approach a limit, the method is adjusted before excavation continues.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah sebagian gedung dipakai sebelum seluruh pekerjaan selesai?',
                    'en' => 'Can part of the building be occupied before everything is finished?',
                ],
                'answer' => [
                    'id' => 'Serah terima bertahap bisa direncanakan, misalnya lantai bawah lebih dulu untuk tenant ritel. Karena pemanfaatan bangunan berkaitan dengan SLF dan keselamatan pengguna, skemanya perlu dibahas sejak tahap perencanaan: jalur evakuasi, proteksi kebakaran, dan pemisahan area kerja harus sudah berfungsi di bagian yang akan dipakai.',
                    'en' => 'A phased handover can be planned, for example the lower floors first for retail tenants. Because occupying a building is tied to the SLF and to the safety of its users, the arrangement needs to be settled at planning stage: escape routes, fire protection and separation from the work area must already be working in the part being used.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah Rangka juga mengerjakan interior dan fit-out?',
                    'en' => 'Do you also handle interiors and fit-out?',
                ],
                'answer' => [
                    'id' => 'Ya. Kami mengerjakan core & shell (struktur, fasad, area bersama, dan sistem utama gedung) sekaligus fit-out ruang kantor bila dibutuhkan. Untuk gedung sewa, kami juga bisa menyiapkan panduan teknis bagi penyewa agar fit-out mereka tidak mengganggu sistem gedung.',
                    'en' => 'Yes. We deliver core and shell (structure, facade, common areas and the main building systems) and office fit-out where needed. For leased buildings, we can also prepare a technical guide for tenants so their own fit-out does not compromise the building systems.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah Anda mendukung target sertifikasi bangunan hijau?',
                    'en' => 'Can you support a green building certification target?',
                ],
                'answer' => [
                    'id' => 'Bisa. Kami bekerja bersama konsultan bangunan hijau Anda untuk memastikan material, pengelolaan limbah konstruksi, dan sistem hemat energi dan air terpasang sesuai yang direncanakan, lengkap dengan dokumentasi yang dibutuhkan saat penilaian. Keputusan sertifikasi tetap berada pada lembaga penilainya.',
                    'en' => 'Yes. We work with your green building consultant to make sure materials, construction waste management and energy- and water-saving systems are installed as designed, with the documentation needed for assessment. The certification decision itself rests with the assessing body.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Kontraktor Gedung Kantor dan Komersial Bertingkat',
                'en' => 'Office and Commercial High-Rise Contractor',
            ],
            'description' => [
                'id' => 'Gedung kantor dan komersial dari basement hingga fasad: metode kerja terencana, pemantauan bangunan tetangga, koordinasi BIM, dan dokumen SLF saat serah terima.',
                'en' => 'Office and commercial buildings from basement to facade: a planned method, neighbour monitoring, BIM coordination and SLF documents at handover.',
            ],
        ],
    ],

    [
        'key' => 'mep',
        'icon' => 'Zap',
        'featured' => false,
        'title' => [
            'id' => 'Instalasi MEP',
            'en' => 'MEP Installation',
        ],
        'slug' => [
            'id' => 'instalasi-mep',
            'en' => 'mep-installation',
        ],
        'excerpt' => [
            'id' => 'Listrik, HVAC, plumbing, dan proteksi kebakaran yang dikoordinasikan sejak gambar, diuji sebelum diserahkan, dan terdokumentasi untuk tim fasilitas Anda.',
            'en' => 'Electrical, HVAC, plumbing and fire protection, coordinated from the drawings, tested before handover and documented for your facilities team.',
        ],
        'problem' => [
            'id' => '<p>Pekerjaan MEP (mekanikal, elektrikal, dan plumbing) bisa menyerap porsi besar biaya bangunan, tetapi sering menjadi korban pertama koordinasi yang buruk. Ducting bertabrakan dengan balok, pipa dibelokkan di lapangan, dan tinggi plafon turun dari rencana.</p><p>Di akhir proyek, testing dan commissioning sering dikerjakan terburu-buru. Sistem diserahkan tanpa catatan uji yang lengkap, dan tim fasilitas Anda harus menebak setelan pompa, panel, dan unit AC yang mereka warisi.</p>',
            'en' => '<p>MEP (mechanical, electrical and plumbing) work can take a large share of a building\'s cost, yet it is often the first casualty of poor coordination. Ducts clash with beams, pipes get rerouted on site, and ceiling heights drop below what was planned.</p><p>At the end of the project, testing and commissioning tends to be rushed. Systems are handed over without complete test records, leaving your facilities team to guess at the settings of the pumps, panels and air-conditioning units they inherit.</p>',
        ],
        'approach' => [
            'id' => '<p>Insinyur MEP kami terlibat sejak desain, bukan dipanggil setelah struktur berdiri. Kapasitas dihitung dari kebutuhan nyata, jalur instalasi dikoordinasikan di model, dan setiap sistem diuji dengan prosedur tertulis.</p><ul><li>Perhitungan beban listrik dan pendinginan berdasarkan profil operasi Anda, termasuk cadangan untuk ekspansi</li><li>Shop drawing (gambar kerja pelaksanaan) MEP yang dikoordinasikan dengan struktur di model BIM untuk menghilangkan benturan</li><li>Listrik tegangan menengah dan rendah: trafo, panel, genset, pembumian, dan penangkal petir</li><li>HVAC (tata udara dan ventilasi), air bersih, air limbah, dan instalasi pengolahan air limbah</li><li>Proteksi kebakaran: hydrant, sprinkler, alarm kebakaran, dan pompa kebakaran sesuai standar yang berlaku</li></ul>',
            'en' => '<p>Our MEP engineers are involved from design, not called in after the structure is up. Capacities are calculated from real demand, routes are coordinated in the model, and every system is tested to a written procedure.</p><ul><li>Electrical and cooling load calculations based on your operating profile, with headroom for expansion</li><li>MEP shop drawings (construction-ready working drawings) coordinated with the structure in a BIM model to remove clashes</li><li>Medium- and low-voltage power: transformers, switchboards, generators, earthing and lightning protection</li><li>HVAC (air conditioning and ventilation), clean water, wastewater and wastewater treatment</li><li>Fire protection: hydrants, sprinklers, fire alarms and fire pumps to the applicable standards</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda menerima sistem yang berjalan sesuai desain sejak hari pertama, dengan hasil testing dan commissioning yang tercatat untuk setiap panel, pompa, dan unit tata udara.</p><p>Tim fasilitas Anda dilatih langsung oleh teknisi yang memasang sistemnya, dan menerima manual operasi, jadwal perawatan, serta as-built drawing yang sesuai dengan kondisi terpasang.</p>',
            'en' => '<p>You get systems that run as designed from day one, with testing and commissioning results recorded for every panel, pump and air-handling unit.</p><p>Your facilities team is trained by the technicians who installed the systems, and receives operating manuals, maintenance schedules and as-built drawings that match what is actually in the building.</p>',
        ],
        'industries' => [
            'id' => ['Manufaktur', 'Makanan & Minuman', 'Gedung Perkantoran', 'Logistik & Cold Chain', 'Elektronik'],
            'en' => ['Manufacturing', 'Food & Beverage', 'Office Buildings', 'Logistics & Cold Chain', 'Electronics'],
        ],
        'deliverables' => [
            'id' => [
                'Perhitungan beban listrik dan pendinginan',
                'Shop drawing MEP terkoordinasi di model BIM',
                'Instalasi listrik TM/TR, genset, dan penangkal petir',
                'Sistem HVAC, plumbing, dan pengolahan air limbah',
                'Sistem proteksi kebakaran dan laporan testing & commissioning',
                'Manual O&M, jadwal perawatan, dan pelatihan operator',
            ],
            'en' => [
                'Electrical and cooling load calculations',
                'MEP shop drawings coordinated in a BIM model',
                'MV/LV power, generators and lightning protection',
                'HVAC, plumbing and wastewater treatment systems',
                'Fire protection systems and testing & commissioning reports',
                'O&M manuals, maintenance schedules and operator training',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Hitung', 'text' => 'Beban listrik, pendinginan, air, dan kebutuhan proteksi kebakaran dihitung dari cara bangunan akan dipakai.'],
                ['title' => 'Koordinasi', 'text' => 'Jalur instalasi dimodelkan bersama struktur. Benturan diselesaikan di model sebelum shop drawing disetujui.'],
                ['title' => 'Pasang', 'text' => 'Instalasi mengikuti shop drawing, dengan inspeksi dan uji tekanan atau uji isolasi di setiap tahap.'],
                ['title' => 'Uji & Latih', 'text' => 'Testing dan commissioning per sistem, lalu pelatihan operator dan penyerahan manual serta as-built drawing.'],
            ],
            'en' => [
                ['title' => 'Calculate', 'text' => 'Power, cooling, water and fire protection demands are calculated from how the building will actually be used.'],
                ['title' => 'Coordinate', 'text' => 'Service routes are modelled with the structure. Clashes are resolved in the model before shop drawings are approved.'],
                ['title' => 'Install', 'text' => 'Installation follows the shop drawings, with inspections and pressure or insulation tests at every stage.'],
                ['title' => 'Test & Train', 'text' => 'System-by-system testing and commissioning, then operator training and handover of manuals and as-built drawings.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 70, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'paket pekerjaan MEP diserahkan', 'en' => 'MEP packages handed over']],
            ['value' => 38, 'prefix' => '', 'suffix' => ' MVA', 'decimals' => 0, 'label' => ['id' => 'kapasitas listrik terpasang di proyek kami', 'en' => 'of electrical capacity installed on our projects']],
            ['value' => 1900, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'benturan diselesaikan di model BIM pada satu gedung kantor', 'en' => 'clashes resolved in the BIM model on one office building']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Bisakah Rangka mengerjakan MEP saja, sementara struktur dikerjakan kontraktor lain?',
                    'en' => 'Can Rangka take on MEP only, with another contractor doing the structure?',
                ],
                'answer' => [
                    'id' => 'Bisa, baik sebagai kontraktor langsung Anda maupun sebagai subkontraktor kontraktor utama. Yang terpenting adalah batas pekerjaan yang jelas: siapa membuat bukaan di dinding dan pelat, siapa menyediakan fondasi peralatan, dan bagaimana jadwal kedua pihak disatukan. Semua itu kami tuliskan dalam matriks antarmuka sebelum pekerjaan dimulai.',
                    'en' => 'Yes, either directly for you or as a subcontractor to the main contractor. What matters is a clear boundary of work: who forms the openings in walls and slabs, who provides equipment plinths, and how the two schedules fit together. We set all of that out in an interface matrix before work begins.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apa itu testing dan commissioning, dan mengapa penting?',
                    'en' => 'What is testing and commissioning, and why does it matter?',
                ],
                'answer' => [
                    'id' => 'Testing memastikan setiap komponen terpasang dengan benar, misalnya uji tekanan pipa atau uji tahanan isolasi kabel. Commissioning memastikan sistem bekerja bersama sesuai desain dalam kondisi operasi nyata, misalnya pompa kebakaran menyala otomatis saat tekanan turun. Tanpa keduanya, masalah baru muncul setelah gedung dipakai, saat perbaikannya paling mengganggu.',
                    'en' => 'Testing confirms each component is installed correctly, for example pressure-testing pipework or insulation-testing cables. Commissioning confirms the systems work together as designed under real operating conditions, for example the fire pump starting automatically when pressure drops. Skip either and problems surface after occupation, when fixing them is most disruptive.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah sistem proteksi kebakaran Anda siap untuk pemeriksaan instansi terkait?',
                    'en' => 'Will your fire protection systems be ready for inspection by the authorities?',
                ],
                'answer' => [
                    'id' => 'Kami merancang dan memasang hydrant, sprinkler, dan alarm kebakaran mengacu pada SNI dan ketentuan daerah setempat, lalu menyiapkan gambar, hasil uji, dan dokumen yang biasanya diminta saat pemeriksaan. Tim kami juga mendampingi saat inspeksi berlangsung. Keputusan akhir tetap berada pada instansi pemeriksa, sehingga catatan apa pun dari mereka kami tindak lanjuti sampai selesai.',
                    'en' => 'We design and install hydrants, sprinklers and fire alarms with reference to Indonesian national standards (SNI) and local requirements, then prepare the drawings, test results and documents typically requested at inspection. Our team also attends the inspection itself. The final decision rests with the authority, so we follow up any findings they raise until they are closed.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah ada layanan perawatan setelah masa pemeliharaan berakhir?',
                    'en' => 'Do you offer maintenance after the defects period ends?',
                ],
                'answer' => [
                    'id' => 'Ada. Kami menawarkan kontrak perawatan preventif untuk sistem listrik, HVAC, pompa, dan proteksi kebakaran, dengan jadwal kunjungan rutin dan layanan panggilan darurat. Banyak klien memakai tim yang sama yang memasang sistemnya, sehingga riwayat instalasi tidak hilang.',
                    'en' => 'Yes. We offer preventive maintenance contracts for electrical, HVAC, pumping and fire protection systems, with scheduled visits and an emergency call-out service. Many clients keep the same team that installed the systems, so the installation history is never lost.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Kontraktor MEP: Listrik, HVAC, Plumbing, dan Proteksi Kebakaran',
                'en' => 'MEP Contractor: Electrical, HVAC, Plumbing and Fire Protection',
            ],
            'description' => [
                'id' => 'Instalasi MEP yang dikoordinasikan di model BIM, diuji lewat testing dan commissioning, dan diserahkan lengkap dengan as-built drawing serta pelatihan operator.',
                'en' => 'MEP installation coordinated in BIM, proven through testing and commissioning, and handed over with as-built drawings and operator training.',
            ],
        ],
    ],

    [
        'key' => 'civil',
        'icon' => 'Route',
        'featured' => false,
        'title' => [
            'id' => 'Infrastruktur Kawasan',
            'en' => 'Site & Estate Infrastructure',
        ],
        'slug' => [
            'id' => 'infrastruktur-kawasan',
            'en' => 'site-and-estate-infrastructure',
        ],
        'excerpt' => [
            'id' => 'Pematangan lahan, jalan kawasan, drainase, dan jaringan utilitas untuk kawasan industri dan pergudangan, dikerjakan berdasarkan data survei dan uji pemadatan, bukan perkiraan.',
            'en' => 'Land preparation, estate roads, drainage and utility networks for industrial and logistics estates, built on survey data and compaction tests rather than guesswork.',
        ],
        'problem' => [
            'id' => '<p>Lahan kawasan yang luas jarang rata dan seragam. Kontur naik turun, sebagian tanah lunak, dan sebagian lagi tergenang saat hujan. Bila volume galian dan timbunan (cut and fill) hanya diperkirakan, biaya bisa melonjak jauh di atas anggaran.</p><p>Jalan yang tanah dasarnya tidak dipadatkan dengan benar mulai retak setelah beberapa bulan dilalui truk bermuatan penuh. Saluran yang terlalu kecil membuat kavling banjir, dan utilitas yang dipasang belakangan memaksa jalan yang masih baru dibongkar lagi.</p>',
            'en' => '<p>Large estate sites are rarely flat or uniform. Levels rise and fall, some ground is soft, and some floods when it rains. If cut and fill volumes are only estimated, costs can run far past the budget.</p><p>Roads built on a poorly compacted subgrade start cracking after a few months of fully loaded trucks. Undersized drains flood the plots, and utilities laid as an afterthought mean brand-new roads get dug up again.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami mengukur dulu, baru menghitung. Survei drone dan topografi menghasilkan model digital permukaan tanah, sehingga volume cut and fill, kebutuhan material, dan urutan kerja alat berat dihitung dari data, bukan dari asumsi.</p><ul><li>Survei topografi dan drone, ditambah penyelidikan tanah di titik-titik kritis</li><li>Optimasi cut and fill agar tanah galian sebanyak mungkin dipakai ulang sebagai timbunan di lokasi yang sama</li><li>Pemadatan berlapis dengan uji kepadatan dan CBR (daya dukung tanah dasar) sebelum perkerasan</li><li>Jalan beton (rigid pavement) untuk lalu lintas truk berat, dengan tebal yang dihitung dari beban sumbu kendaraan</li><li>Drainase berdasarkan analisis curah hujan, termasuk saluran, gorong-gorong, dan kolam retensi, serta ducting utilitas yang dipasang sebelum jalan dicor</li></ul>',
            'en' => '<p>We measure first, then calculate. Drone and topographic surveys produce a digital terrain model, so cut and fill volumes, material needs and the sequence of heavy equipment are worked out from data, not assumptions.</p><ul><li>Topographic and drone surveys, plus soil investigation at critical points</li><li>Cut and fill optimisation, so as much excavated soil as possible is reused as fill on the same site</li><li>Layered compaction with density and CBR (subgrade bearing capacity) tests before paving</li><li>Concrete roads (rigid pavement) for heavy truck traffic, with thickness designed from axle loads</li><li>Drainage designed from rainfall analysis, including channels, culverts and retention ponds, with utility ducts laid before the roads are poured</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan kawasan yang kavlingnya siap dibangun, jalannya siap dilalui truk berat, dan drainasenya sudah diuji pada musim hujan pertama.</p><p>Pekerjaan bisa diserahkan bertahap per blok, sehingga kavling pertama dapat dipasarkan atau dibangun sementara tahap berikutnya masih dikerjakan. As-built survey memberi Anda data posisi dan elevasi setiap saluran dan utilitas.</p>',
            'en' => '<p>You get an estate with plots ready to build on, roads ready for heavy trucks, and drainage that has already been through its first rainy season.</p><p>Work can be handed over block by block, so the first plots can be marketed or built on while later phases continue. An as-built survey gives you the position and level of every drain and utility line.</p>',
        ],
        'industries' => [
            'id' => ['Kawasan Industri', 'Logistik & Pergudangan', 'Pengembang Properti', 'Manufaktur Skala Besar', 'Energi & Utilitas'],
            'en' => ['Industrial Estates', 'Logistics & Warehousing', 'Property Developers', 'Large-Scale Manufacturing', 'Energy & Utilities'],
        ],
        'deliverables' => [
            'id' => [
                'Survei topografi dan model digital permukaan tanah',
                'Rencana cut and fill dan pematangan lahan',
                'Jalan beton kawasan dan perkerasan area truk',
                'Saluran drainase, gorong-gorong, dan kolam retensi',
                'Ducting utilitas dan jaringan air bersih',
                'Laporan uji pemadatan dan as-built survey',
            ],
            'en' => [
                'Topographic survey and digital terrain model',
                'Cut and fill and land preparation plan',
                'Concrete estate roads and truck yard paving',
                'Drainage channels, culverts and retention ponds',
                'Utility ducts and clean water network',
                'Compaction test reports and as-built survey',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Ukur', 'text' => 'Survei drone, topografi, dan penyelidikan tanah menghasilkan data elevasi dan daya dukung tanah seluruh lahan.'],
                ['title' => 'Rencanakan', 'text' => 'Elevasi rencana, keseimbangan cut and fill, jalur jalan, dan sistem drainase dihitung lalu ditetapkan bersama Anda.'],
                ['title' => 'Matangkan', 'text' => 'Lahan digali, ditimbun, dan dipadatkan berlapis. Setiap lapisan diuji sebelum lapisan berikutnya dikerjakan.'],
                ['title' => 'Bangun & Serahkan', 'text' => 'Utilitas, drainase, dan jalan dikerjakan per blok, lalu diserahkan bertahap bersama as-built survey.'],
            ],
            'en' => [
                ['title' => 'Measure', 'text' => 'Drone, topographic and soil surveys give us levels and bearing capacity across the whole site.'],
                ['title' => 'Plan', 'text' => 'Design levels, the cut and fill balance, road alignments and drainage are calculated, then agreed with you.'],
                ['title' => 'Prepare', 'text' => 'The land is cut, filled and compacted in layers. Each layer is tested before the next one goes on.'],
                ['title' => 'Build & Hand Over', 'text' => 'Utilities, drainage and roads are built block by block, then handed over in phases with an as-built survey.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 380, 'prefix' => '', 'suffix' => ' ha', 'decimals' => 0, 'label' => ['id' => 'lahan kawasan dimatangkan', 'en' => 'of estate land prepared']],
            ['value' => 46, 'prefix' => '', 'suffix' => ' km', 'decimals' => 0, 'label' => ['id' => 'jalan kawasan dibangun', 'en' => 'of estate roads built']],
            ['value' => 12, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'hingga blok pertama siap diserahkan, rata-rata', 'en' => 'on average until the first block is ready to hand over']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Kami sudah punya peta lahan. Mengapa perlu survei ulang?',
                    'en' => 'We already have a site map. Why survey again?',
                ],
                'answer' => [
                    'id' => 'Peta lama sering dibuat untuk keperluan lain dan kerapatan titiknya tidak cukup untuk menghitung volume tanah. Selisih elevasi beberapa puluh sentimeter di lahan puluhan hektare bisa berarti ratusan ribu meter kubik tanah. Survei drone dan topografi relatif cepat dan murah dibanding risiko salah hitung volume.',
                    'en' => 'Older maps are often made for other purposes and do not have enough points to calculate earth volumes. A level difference of a few dozen centimetres across tens of hectares can mean hundreds of thousands of cubic metres of soil. A drone and topographic survey is quick and inexpensive compared with the risk of getting volumes wrong.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Jalan kawasan sebaiknya beton atau aspal?',
                    'en' => 'Should estate roads be concrete or asphalt?',
                ],
                'answer' => [
                    'id' => 'Untuk kawasan industri dengan lalu lintas truk berat dan area manuver, jalan beton umumnya lebih tahan lama dan lebih murah dirawat, meski biaya awalnya lebih tinggi. Aspal bisa tepat untuk jalan lingkungan dengan beban ringan atau bila Anda membutuhkan pembukaan lebih cepat. Kami membandingkan keduanya dari sisi biaya seumur pakai, bukan hanya harga awal.',
                    'en' => 'For industrial estates with heavy trucks and turning areas, concrete roads usually last longer and cost less to maintain, even though they cost more up front. Asphalt can suit lightly loaded internal roads or cases where you need to open sooner. We compare the two on whole-life cost, not just the initial price.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Siapa yang mengurus dokumen lingkungan dan perizinan kawasan?',
                    'en' => 'Who handles environmental documents and estate permits?',
                ],
                'answer' => [
                    'id' => 'Dokumen lingkungan seperti AMDAL atau UKL-UPL umumnya diurus pemilik kawasan bersama konsultan lingkungan. Kami menyediakan data teknis yang dibutuhkan, lalu menjalankan pengelolaan lingkungan selama konstruksi sesuai dokumen tersebut, misalnya pengendalian debu, sedimen, dan lalu lintas alat berat.',
                    'en' => 'Environmental documents such as an AMDAL or UKL-UPL are usually obtained by the estate owner with an environmental consultant. We supply the technical data they need, then carry out environmental management during construction in line with those documents, such as controlling dust, sediment and heavy equipment traffic.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah kawasan diserahkan bertahap?',
                    'en' => 'Can the estate be handed over in phases?',
                ],
                'answer' => [
                    'id' => 'Bisa, dan untuk kawasan yang luas kami menyarankannya. Kami membagi pekerjaan per blok yang masing-masing sudah memiliki akses jalan, drainase, dan utilitas yang berfungsi. Dengan begitu, blok pertama bisa dipasarkan atau mulai dibangun pembeli kavling sementara blok berikutnya masih dikerjakan.',
                    'en' => 'Yes, and on large sites we recommend it. We split the work into blocks, each with working road access, drainage and utilities. That way the first block can be marketed, or plot buyers can start building, while the next blocks are still in progress.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Kontraktor Infrastruktur Kawasan Industri: Pematangan Lahan, Jalan, Drainase',
                'en' => 'Industrial Estate Infrastructure Contractor: Earthworks, Roads, Drainage',
            ],
            'description' => [
                'id' => 'Pematangan lahan, jalan beton kawasan, drainase, dan utilitas berdasarkan survei drone dan uji pemadatan, dengan serah terima bertahap per blok.',
                'en' => 'Land preparation, concrete estate roads, drainage and utilities based on drone surveys and compaction tests, handed over block by block.',
            ],
        ],
    ],

    [
        'key' => 'retrofit',
        'icon' => 'Hammer',
        'featured' => false,
        'title' => [
            'id' => 'Perkuatan Struktur & Renovasi',
            'en' => 'Structural Retrofit & Renovation',
        ],
        'slug' => [
            'id' => 'perkuatan-struktur-dan-renovasi',
            'en' => 'structural-retrofit-and-renovation',
        ],
        'excerpt' => [
            'id' => 'Bangunan lama dinilai dengan data uji, diperkuat untuk beban atau fungsi baru, dan direnovasi sementara operasi Anda tetap berjalan.',
            'en' => 'Existing buildings assessed with test data, strengthened for new loads or uses, and renovated while your operation keeps running.',
        ],
        'problem' => [
            'id' => '<p>Banyak pabrik dan gedung dirancang untuk beban dan aturan pada zamannya. Kini Anda ingin memasang mesin yang lebih berat, menambah lantai mezanin, memasang panel surya di atap, atau mengubah fungsi bangunan, sementara gambar aslinya sudah tidak lengkap.</p><p>Membongkar dan membangun ulang mahal dan menghentikan operasi berbulan-bulan. Namun menambah beban hanya berdasarkan perkiraan juga berbahaya. Retak, karat tulangan, dan lendutan yang dibiarkan cenderung makin parah dan makin mahal untuk diperbaiki.</p>',
            'en' => '<p>Many factories and buildings were designed for the loads and rules of their day. Now you want heavier machines, a mezzanine floor, solar panels on the roof or a change of use, and the original drawings are incomplete or long gone.</p><p>Demolishing and rebuilding is expensive and stops operations for months. But adding load on the strength of a guess is dangerous. Cracks, corroding rebar and sagging members left alone tend to get worse and more expensive to repair.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami menilai bangunan dengan data, bukan dengan dugaan. Kondisi nyata struktur diuji, dianalisis terhadap beban baru dan standar yang berlaku, lalu dipilih metode perkuatan yang paling sedikit mengganggu operasi Anda.</p><ul><li>Survei visual, hammer test, core drill (pengambilan sampel beton), dan pemindaian tulangan untuk mengetahui mutu dan kondisi struktur</li><li>Analisis struktur terhadap beban baru, termasuk evaluasi ketahanan gempa</li><li>Pilihan metode perkuatan: CFRP (lembaran serat karbon yang dilekatkan pada beton), selubung baja, pembesaran penampang beton, atau fondasi tambahan</li><li>Metode kerja bertahap dengan penopang sementara (shoring), pengendalian debu dan bising, serta jadwal di luar jam produksi bila perlu</li><li>Uji beban setelah perkuatan bila dibutuhkan, untuk membuktikan kapasitas baru</li></ul>',
            'en' => '<p>We assess buildings with data, not hunches. The actual condition of the structure is tested, analysed against the new loads and current standards, and then we choose the strengthening method that disturbs your operation the least.</p><ul><li>Visual survey, rebound hammer tests, concrete core sampling and rebar scanning to establish material strength and condition</li><li>Structural analysis against the new loads, including a seismic check</li><li>A choice of strengthening methods: CFRP (carbon-fibre sheets bonded to concrete), steel jacketing, concrete section enlargement or additional foundations</li><li>A phased method with temporary shoring, dust and noise control, and work outside production hours where needed</li><li>A load test after strengthening where required, to prove the new capacity</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan bangunan yang kapasitasnya diketahui dan terdokumentasi, sehingga mesin baru atau fungsi baru bisa masuk dengan dasar perhitungan yang jelas.</p><p>Biaya perkuatan umumnya jauh lebih rendah daripada membangun ulang, dan operasi Anda hanya berhenti pada jendela waktu singkat yang sudah disepakati sejak awal.</p>',
            'en' => '<p>You end up with a building whose capacity is known and documented, so new machinery or a new use can move in on the basis of clear calculations.</p><p>Strengthening usually costs far less than rebuilding, and your operation only pauses during short windows agreed at the outset.</p>',
        ],
        'industries' => [
            'id' => ['Tekstil & Garmen', 'Manufaktur', 'Gedung Perkantoran Lama', 'Pergudangan', 'Pendidikan & Fasilitas Publik'],
            'en' => ['Textiles & Garments', 'Manufacturing', 'Older Office Buildings', 'Warehousing', 'Education & Public Facilities'],
        ],
        'deliverables' => [
            'id' => [
                'Laporan penilaian kondisi struktur',
                'Hasil uji material: hammer test, core drill, dan pemindaian tulangan',
                'Analisis struktur dan desain perkuatan',
                'Metode kerja bertahap dan rencana shoring',
                'Pekerjaan perkuatan dan renovasi',
                'Laporan uji beban dan as-built drawing',
            ],
            'en' => [
                'Structural condition assessment report',
                'Material test results: rebound hammer, cores and rebar scans',
                'Structural analysis and strengthening design',
                'Phased method statement and shoring plan',
                'Strengthening and renovation works',
                'Load test report and as-built drawings',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Nilai', 'text' => 'Survei lapangan dan uji material memetakan mutu beton, posisi tulangan, dan kerusakan yang ada.'],
                ['title' => 'Analisis', 'text' => 'Struktur dihitung ulang terhadap beban baru. Hasilnya bagian mana yang aman, mana yang perlu diperkuat, dan pilihan metodenya.'],
                ['title' => 'Perkuat', 'text' => 'Pekerjaan berjalan bertahap dengan shoring dan zona kerja yang dipisahkan dari area produksi.'],
                ['title' => 'Buktikan', 'text' => 'Uji beban bila diperlukan, as-built drawing, dan laporan kapasitas akhir untuk arsip dan perizinan Anda.'],
            ],
            'en' => [
                ['title' => 'Assess', 'text' => 'Site surveys and material tests map concrete strength, rebar positions and existing damage.'],
                ['title' => 'Analyse', 'text' => 'The structure is recalculated for the new loads, showing what is safe, what needs strengthening and the options for doing it.'],
                ['title' => 'Strengthen', 'text' => 'Work proceeds in phases, with shoring and work zones kept separate from production areas.'],
                ['title' => 'Prove', 'text' => 'A load test where needed, as-built drawings and a final capacity report for your records and permits.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 45, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'bangunan diperkuat atau direnovasi', 'en' => 'buildings strengthened or renovated']],
            ['value' => 4, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'dari survei hingga laporan penilaian struktur', 'en' => 'from site survey to structural assessment report']],
            ['value' => 55, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'rata-rata biaya perkuatan dibanding estimasi bangun ulang', 'en' => 'average retrofit cost relative to a rebuild estimate']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Bagaimana kami tahu bangunan kami perlu diperkuat?',
                    'en' => 'How do we know whether our building needs strengthening?',
                ],
                'answer' => [
                    'id' => 'Tanda yang perlu diperiksa antara lain retak pada balok atau kolom, beton yang terkelupas hingga tulangan terlihat, lantai yang melendut, dan karat pada rangka baja. Selain itu, setiap rencana menambah beban, seperti mesin baru, mezanin, atau panel surya, sebaiknya didahului penilaian struktur meskipun bangunan tampak baik-baik saja.',
                    'en' => 'Warning signs include cracks in beams or columns, spalling concrete with exposed rebar, sagging floors and rust on steel frames. Beyond that, any plan to add load, such as new machinery, a mezzanine or rooftop solar, should start with a structural assessment, even if the building looks fine.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah perkuatan dikerjakan tanpa menghentikan produksi?',
                    'en' => 'Can strengthening be done without stopping production?',
                ],
                'answer' => [
                    'id' => 'Sebagian besar pekerjaan bisa. Kami membagi area menjadi zona kerja yang dipisahkan dari jalur produksi, memasang shoring, dan mengendalikan debu serta getaran. Pekerjaan yang benar-benar memerlukan area kosong dijadwalkan pada hari libur atau masa perawatan mesin yang sudah Anda rencanakan, sehingga waktu henti bisa ditekan seminimal mungkin.',
                    'en' => 'Most of it can. We divide the building into work zones separated from production lines, install shoring and control dust and vibration. Anything that truly needs an empty area is scheduled for holidays or planned machine shutdowns, keeping downtime as short as possible.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah perkuatan atau perubahan fungsi memerlukan izin?',
                    'en' => 'Do strengthening works or a change of use need a permit?',
                ],
                'answer' => [
                    'id' => 'Perubahan struktur atau fungsi bangunan umumnya memerlukan penyesuaian PBG dan pembaruan SLF. Di awal proyek, kami memeriksa dokumen bangunan Anda yang ada, lalu menyiapkan gambar dan perhitungan struktur yang dibutuhkan untuk pengajuan. Persyaratan rinci bisa berbeda antardaerah, sehingga kami memastikannya dengan dinas setempat.',
                    'en' => 'Changes to a building\'s structure or use generally require an amended PBG and an updated SLF. At the start we review your existing building documents, then prepare the drawings and structural calculations needed for the application. Detailed requirements can vary between regions, so we confirm them with the local office.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apa itu CFRP, dan kapan dipakai?',
                    'en' => 'What is CFRP, and when is it used?',
                ],
                'answer' => [
                    'id' => 'CFRP (carbon fibre reinforced polymer) adalah lembaran atau pelat serat karbon yang dilekatkan pada permukaan beton dengan perekat epoksi untuk menambah kekuatan lentur atau geser. Bahannya tipis dan ringan sehingga hampir tidak menambah beban atau mengurangi ruang, dan pemasangannya cepat. CFRP cocok untuk balok, pelat, dan kolom yang mutu betonnya masih memadai; untuk kerusakan berat, metode lain sering lebih tepat.',
                    'en' => 'CFRP (carbon fibre reinforced polymer) is a carbon-fibre sheet or strip bonded to the concrete surface with epoxy to add bending or shear strength. It is thin and light, so it adds almost no load and takes up almost no space, and it goes on quickly. CFRP suits beams, slabs and columns whose concrete is still sound; for heavy damage, other methods are often a better fit.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Perkuatan Struktur dan Renovasi Bangunan Pabrik dan Gedung',
                'en' => 'Structural Strengthening and Renovation for Factories and Buildings',
            ],
            'description' => [
                'id' => 'Penilaian struktur berbasis uji material, desain perkuatan (CFRP, selubung baja, fondasi tambahan), dan renovasi bertahap tanpa menghentikan operasi.',
                'en' => 'Test-based structural assessment, strengthening design (CFRP, steel jacketing, extra foundations) and phased renovation without shutting down operations.',
            ],
        ],
    ],
];
