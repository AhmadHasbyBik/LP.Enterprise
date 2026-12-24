<?php

/*
 * Seed content: services (6 items, bilingual id/en) for Arus (PT Arus Logistik Nusantara),
 * a fictional B2B integrated logistics provider (3PL).
 * All statistics, client names, fleet and warehouse figures and outcomes are fictional sample content.
 */

return [
    [
        'key' => 'freight',
        'icon' => 'Truck',
        'featured' => true,
        'title' => [
            'id' => 'Angkutan Darat (FTL & LTL)',
            'en' => 'Road Freight',
        ],
        'slug' => [
            'id' => 'angkutan-darat',
            'en' => 'road-freight',
        ],
        'excerpt' => [
            'id' => 'Truk FTL (satu truk penuh khusus untuk Anda) dan LTL (muatan digabung dengan pengirim lain) ke 34 kota tujuan langsung, dengan posisi armada dan bukti terima digital di satu dasbor.',
            'en' => 'FTL (a dedicated full truck) and LTL (your load shares a truck with others) to 34 direct destination cities, with fleet positions and digital proof of delivery in one dashboard.',
        ],
        'problem' => [
            'id' => '<p>Distribusi darat jarang gagal karena jaraknya. Ia gagal di titik-titik kecil: truk terlambat masuk dock pabrik, muatan tidak sesuai surat jalan, sopir tidak bisa dihubungi, dan bukti terima kertas baru kembali dua minggu kemudian.</p><p>Akibatnya tim Anda menelepon vendor satu per satu untuk menanyakan posisi barang, toko kehabisan stok padahal barang tercatat "dalam perjalanan", dan penagihan ke pelanggan tertunda karena dokumen belum lengkap. Tarif per kilogram terlihat murah, tetapi biaya totalnya tidak.</p>',
            'en' => '<p>Road distribution rarely fails because of distance. It fails at the small points: a truck that misses its slot at the factory dock, a load that does not match the delivery note, a driver nobody can reach, and paper proof of delivery that comes back two weeks later.</p><p>Your team ends up phoning vendors one by one to ask where the goods are, stores run out of stock while the shipment is still listed as "in transit", and invoicing your customers stalls because the paperwork is incomplete. The rate per kilo looks cheap; the total cost does not.</p>',
        ],
        'approach' => [
            'id' => '<p>Setiap kiriman direncanakan di TMS (Transport Management System), sistem yang mengatur muatan, rute, dan jadwal armada. Jenis truk dipilih dari berat, volume, dan jam terima gudang tujuan, bukan dari truk yang kebetulan sedang kosong.</p><ul><li>FTL untuk muatan besar dari satu asal ke satu tujuan, dari truk engkel hingga tronton dan trailer, termasuk wingbox yang bisa dibongkar dari samping</li><li>LTL untuk kiriman kecil dan rutin yang dikonsolidasikan di hub kami, sehingga Anda membayar sesuai berat atau volume yang benar-benar dipakai</li><li>GPS di setiap armada dengan pembaruan posisi berkala dan peringatan otomatis bila truk berhenti di luar rencana</li><li>ePOD (electronic proof of delivery): foto barang, tanda tangan penerima, dan waktu terima dikirim langsung dari lokasi tujuan</li><li>Tanpa muatan berlebih (ODOL), pemeriksaan kendaraan sebelum berangkat, dan batas jam mengemudi untuk setiap sopir</li></ul>',
            'en' => '<p>Every shipment is planned in our TMS (Transport Management System), the software that assigns loads, routes and fleet schedules. The truck type is chosen from the weight, the volume and the receiving hours at the destination, not from whichever truck happens to be free.</p><ul><li>FTL for large loads from one origin to one destination, from light trucks up to tri-axle rigids and trailers, including wingbox bodies that unload from the side</li><li>LTL for smaller, regular shipments consolidated at our hubs, so you pay for the weight or volume you actually use</li><li>GPS on every vehicle with regular position updates and automatic alerts when a truck stops somewhere it should not</li><li>ePOD (electronic proof of delivery): a photo of the goods, the receiver\'s signature and the time of receipt, sent straight from the destination</li><li>No overloading or over-dimension loads, a vehicle check before every departure, and driving-hour limits for every driver</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda tahu di mana barang Anda tanpa harus menelepon siapa pun. OTIF (on time in full, yaitu kiriman yang tiba tepat waktu dan lengkap) diukur per rute dan dilaporkan setiap minggu, sehingga masalah terlihat sebelum menjadi pola.</p><p>Bukti terima digital tersedia di hari pengiriman, sehingga tim keuangan Anda bisa menagih lebih cepat, dan setiap selisih barang bisa ditelusuri ke titik kejadiannya.</p>',
            'en' => '<p>You know where your goods are without calling anyone. OTIF (on time in full: shipments that arrive on time and complete) is measured per route and reported every week, so problems show up before they become a pattern.</p><p>Digital proof of delivery is available on the day of delivery, so your finance team can invoice sooner, and any shortage can be traced to the point where it happened.</p>',
        ],
        'industries' => [
            'id' => ['FMCG & Makanan', 'Manufaktur', 'Distribusi & Ritel Modern', 'Material Bangunan', 'Otomotif & Suku Cadang'],
            'en' => ['FMCG & Food', 'Manufacturing', 'Distribution & Modern Retail', 'Building Materials', 'Automotive & Spare Parts'],
        ],
        'deliverables' => [
            'id' => [
                'Rencana rute dan pemilihan jenis armada',
                'Penjemputan terjadwal dari pabrik atau gudang Anda',
                'Pelacakan GPS real-time di dasbor Arus',
                'ePOD dengan foto dan tanda tangan penerima',
                'Laporan OTIF mingguan per rute dan per pelanggan',
                'Satu tagihan bulanan dengan rincian per kiriman',
            ],
            'en' => [
                'Route plan and choice of vehicle type',
                'Scheduled pick-ups from your factory or warehouse',
                'Real-time GPS tracking in the Arus dashboard',
                'ePOD with a photo and the receiver\'s signature',
                'Weekly OTIF report by route and by customer',
                'One monthly invoice itemised per shipment',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Rencanakan', 'text' => 'Kami memetakan asal, tujuan, volume, dan jam terima gudang pelanggan Anda, lalu menyusun rute dan jadwal di TMS.'],
                ['title' => 'Jemput', 'text' => 'Truk tiba di dock sesuai slot. Muatan dicocokkan dengan surat jalan, difoto, dan disegel sebelum berangkat.'],
                ['title' => 'Pantau', 'text' => 'Pusat kendali memantau posisi dan jadwal 24/7, dan menghubungi Anda lebih dulu bila ada potensi keterlambatan.'],
                ['title' => 'Serahkan', 'text' => 'Penerima menandatangani ePOD di lokasi. Data OTIF dan selisih barang masuk ke laporan mingguan Anda.'],
            ],
            'en' => [
                ['title' => 'Plan', 'text' => 'We map origins, destinations, volumes and your customers\' receiving hours, then build routes and schedules in the TMS.'],
                ['title' => 'Collect', 'text' => 'The truck arrives at the dock in its slot. The load is checked against the delivery note, photographed and sealed before departure.'],
                ['title' => 'Monitor', 'text' => 'Our control tower tracks position and schedule 24/7, and calls you first if a delay looks likely.'],
                ['title' => 'Deliver', 'text' => 'The receiver signs the ePOD on site. OTIF and any shortages flow into your weekly report.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 1.2, 'prefix' => '', 'suffix' => ['id' => ' juta', 'en' => ' million'], 'decimals' => 1, 'label' => ['id' => 'kiriman darat per tahun', 'en' => 'road shipments a year']],
            ['value' => 620, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'unit armada milik sendiri dan mitra terverifikasi', 'en' => 'vehicles, owned and from vetted partners']],
            ['value' => 15, 'prefix' => '', 'suffix' => ['id' => ' menit', 'en' => ' min'], 'decimals' => 0, 'label' => ['id' => 'interval pembaruan posisi GPS di dasbor', 'en' => 'between GPS position updates in the dashboard']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Kapan sebaiknya memakai FTL, dan kapan LTL?',
                    'en' => 'When should we use FTL, and when LTL?',
                ],
                'answer' => [
                    'id' => 'FTL cocok bila muatan Anda mengisi sebagian besar truk atau barang tidak boleh dibongkar-muat di tengah jalan: truk berangkat langsung dari gudang Anda ke tujuan. LTL lebih hemat untuk kiriman kecil yang rutin, karena biaya truk dibagi dengan pengirim lain, dengan konsekuensi waktu tempuh sedikit lebih lama karena barang melewati hub. Tim kami akan menghitung titik impasnya dari data kiriman Anda.',
                    'en' => 'FTL suits loads that fill most of a truck, or goods that should not be handled again mid-journey: the truck goes straight from your warehouse to the destination. LTL is cheaper for small, regular shipments because the cost of the truck is shared with other shippers, at the price of a slightly longer transit time as the goods pass through a hub. We will work out the break-even point from your own shipment data.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah seluruh armada milik Arus?',
                    'en' => 'Is the whole fleet owned by Arus?',
                ],
                'answer' => [
                    'id' => 'Sebagian besar rute inti dilayani armada milik sendiri. Untuk lonjakan musiman dan rute tertentu, kami memakai mitra transporter yang sudah lolos verifikasi dokumen, kondisi kendaraan, dan pelatihan K3 sopir. Semua armada, milik sendiri maupun mitra, memakai GPS dan ePOD yang sama, dan tanggung jawab atas kiriman Anda tetap ada di Arus.',
                    'en' => 'Our core routes run mostly on our own fleet. For seasonal peaks and some routes we use partner hauliers who have passed checks on their documents, vehicle condition and driver safety training. Every vehicle, owned or partner, runs the same GPS and ePOD, and Arus remains accountable for your shipment.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apa yang terjadi bila truk terlambat atau barang tiba tidak lengkap?',
                    'en' => 'What happens if a truck is late or goods arrive short?',
                ],
                'answer' => [
                    'id' => 'Pusat kendali biasanya melihat potensi keterlambatan lebih dulu dari GPS dan langsung memberi tahu Anda beserta perkiraan waktu tiba yang baru. Selisih jumlah atau kerusakan dicatat penerima di ePOD dengan foto, lalu kami investigasi dan laporkan penyebabnya. Penyelesaian klaim dan target OTIF mengikuti SLA yang disepakati di kontrak.',
                    'en' => 'Our control tower usually spots a likely delay first from GPS, and tells you straight away with a new estimated arrival time. Shortages or damage are recorded by the receiver on the ePOD with photos, then we investigate and report the cause. Claims settlement and OTIF targets follow the SLA agreed in your contract.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana pengiriman saat musim Lebaran dan pembatasan angkutan barang?',
                    'en' => 'How do shipments work around Eid and holiday truck restrictions?',
                ],
                'answer' => [
                    'id' => 'Pemerintah biasanya membatasi operasional truk barang di jalan tol dan jalur utama pada periode libur panjang seperti Lebaran dan akhir tahun. Kami membagikan kalender pembatasan begitu diumumkan, lalu menyusun bersama Anda rencana kirim lebih awal (pre-stocking) ke gudang atau toko tujuan, sehingga stok tetap cukup selama periode pembatasan.',
                    'en' => 'The government usually restricts goods trucks on toll roads and main routes during long holidays such as Eid and the year end. We share the restriction calendar as soon as it is announced, then plan early deliveries (pre-stocking) with you to the destination warehouses or stores, so stock holds up through the restricted period.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Jasa Angkutan Darat FTL dan LTL dengan Pelacakan Real-time',
                'en' => 'FTL and LTL Road Freight with Real-time Tracking',
            ],
            'description' => [
                'id' => 'Truk FTL dan LTL ke 34 kota tujuan langsung, direncanakan di TMS, dilacak GPS 24/7, dengan ePOD dan laporan OTIF mingguan per rute.',
                'en' => 'FTL and LTL trucking to 34 direct destination cities, planned in a TMS, GPS-tracked 24/7, with ePOD and weekly OTIF reports by route.',
            ],
        ],
    ],

    [
        'key' => 'sea',
        'icon' => 'Ship',
        'featured' => true,
        'title' => [
            'id' => 'Kargo Laut & Antarpulau',
            'en' => 'Sea & Inter-island Freight',
        ],
        'slug' => [
            'id' => 'kargo-laut-dan-antarpulau',
            'en' => 'sea-and-inter-island-freight',
        ],
        'excerpt' => [
            'id' => 'Kontainer FCL dan LCL serta kargo proyek dari Jakarta dan Surabaya ke Kalimantan, Sulawesi, hingga Papua, door-to-door dengan satu nomor pelacakan.',
            'en' => 'FCL and LCL containers and project cargo from Jakarta and Surabaya to Kalimantan, Sulawesi and as far as Papua, door to door under one tracking number.',
        ],
        'problem' => [
            'id' => '<p>Satu kiriman antarpulau melibatkan banyak pihak: truk ke pelabuhan muat, pelayaran, bongkar di pelabuhan tujuan, lalu truk lagi ke lokasi. Setiap serah terima adalah titik di mana informasi bisa hilang.</p><p>Jadwal kapal bergeser, kontainer tertahan di pelabuhan, dan biaya penumpukan serta demurrage (denda karena kontainer melewati batas waktu bebas) muncul di tagihan tanpa diduga. Untuk kargo proyek, satu barang yang tidak muat di jalan akses bisa menghentikan seluruh pekerjaan di lokasi.</p>',
            'en' => '<p>One inter-island shipment involves many parties: a truck to the port of loading, the shipping line, discharge at the destination port, then another truck to site. Every handover is a point where information can get lost.</p><p>Vessel schedules slip, containers sit at the port, and storage and demurrage charges (fees for keeping a container past its free time) appear on the invoice without warning. For project cargo, one piece that does not fit the access road can stop work on an entire site.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami memegang seluruh rantai dari gudang asal hingga lokasi tujuan, sehingga Anda hanya berurusan dengan satu pihak dan satu nomor pelacakan.</p><ul><li>FCL (Full Container Load, satu kontainer untuk Anda) 20 kaki dan 40 kaki, serta LCL (Less than Container Load, berbagi kontainer) untuk volume kecil</li><li>Ruang kapal dipesan pada beberapa pelayaran domestik, sehingga selalu ada alternatif bila jadwal bergeser</li><li>Kargo proyek dan breakbulk (barang di luar kontainer): survei rute, rencana lashing (pengikatan muatan), flat rack, hingga sewa tongkang</li><li>Batas waktu bebas setiap kontainer dipantau sejak sandar, dan truk tujuan disiapkan sebelum kapal tiba</li><li>Asuransi pengangkutan laut (marine cargo) sebagai opsi untuk setiap kiriman</li></ul>',
            'en' => '<p>We run the whole chain from the origin warehouse to the destination site, so you deal with one party and one tracking number.</p><ul><li>FCL (Full Container Load, a container just for you) in 20-foot and 40-foot sizes, plus LCL (Less than Container Load, a shared container) for smaller volumes</li><li>Space booked with several domestic shipping lines, so there is always an alternative when a schedule slips</li><li>Project cargo and breakbulk (goods shipped outside containers): route surveys, lashing plans, flat racks and barge charters</li><li>Free time on every container tracked from berthing, with destination trucks lined up before the vessel arrives</li><li>Marine cargo insurance available as an option on every shipment</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda melihat status kapal dan kontainer di dasbor yang sama dengan kiriman darat Anda, dan tahu lebih awal bila jadwal berubah. Biaya pelabuhan yang tadinya muncul sebagai kejutan menjadi angka yang terkendali.</p><p>Barang tiba di lokasi, bukan sekadar di pelabuhan, dengan foto kondisi muatan saat dimuat dan saat dibongkar sebagai dasar bila ada klaim.</p>',
            'en' => '<p>You see vessel and container status in the same dashboard as your road shipments, and learn early when a schedule changes. Port charges that used to arrive as surprises become a number you control.</p><p>Goods arrive at the site, not just at the port, with photos of the load at loading and at discharge as the basis for any claim.</p>',
        ],
        'industries' => [
            'id' => ['Material & Konstruksi', 'FMCG & Distribusi', 'Pertambangan & Energi', 'Agribisnis', 'Manufaktur'],
            'en' => ['Materials & Construction', 'FMCG & Distribution', 'Mining & Energy', 'Agribusiness', 'Manufacturing'],
        ],
        'deliverables' => [
            'id' => [
                'Pemesanan ruang kapal dan jadwal keberangkatan',
                'Truk dari gudang asal ke pelabuhan muat',
                'Pemuatan, lashing, dan foto kondisi muatan',
                'Pelacakan status kapal dan kontainer di dasbor Arus',
                'Bongkar, pengeluaran dari pelabuhan, dan antar ke lokasi',
                'Laporan perjalanan dan dokumen pengiriman lengkap',
            ],
            'en' => [
                'Vessel space booking and sailing schedule',
                'Trucking from the origin warehouse to the port of loading',
                'Loading, lashing and photos of the load',
                'Vessel and container tracking in the Arus dashboard',
                'Discharge, port release and delivery to site',
                'Voyage report and complete shipping documents',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Rencanakan', 'text' => 'Volume, dimensi, dan tanggal butuh di lokasi Anda menentukan pilihan FCL, LCL, atau kargo proyek, serta pelayaran dan jadwalnya.'],
                ['title' => 'Muat', 'text' => 'Barang dijemput, dimuat, dan diikat sesuai rencana lashing. Kondisi muatan difoto sebelum kontainer disegel.'],
                ['title' => 'Berlayar', 'text' => 'Posisi kapal dan perkiraan sandar dipantau, dan perubahan jadwal langsung diteruskan kepada Anda.'],
                ['title' => 'Bongkar & Antar', 'text' => 'Kontainer dikeluarkan dari pelabuhan dalam batas waktu bebas, lalu diantar dan dibongkar di lokasi Anda.'],
            ],
            'en' => [
                ['title' => 'Plan', 'text' => 'Your volumes, dimensions and required-on-site date decide between FCL, LCL or project cargo, and the line and sailing.'],
                ['title' => 'Load', 'text' => 'Goods are collected, loaded and secured to the lashing plan. The load is photographed before the container is sealed.'],
                ['title' => 'Sail', 'text' => 'Vessel position and estimated berthing are tracked, and any schedule change is passed to you straight away.'],
                ['title' => 'Discharge & Deliver', 'text' => 'The container is released from the port within its free time, then delivered and unloaded at your site.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 8500, 'prefix' => '', 'suffix' => ' TEU', 'decimals' => 0, 'label' => ['id' => 'kontainer antarpulau per tahun (TEU = setara kontainer 20 kaki)', 'en' => 'of inter-island containers a year (TEU = twenty-foot equivalent unit)']],
            ['value' => 22, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'pelabuhan tujuan yang kami layani rutin', 'en' => 'destination ports served on a regular schedule']],
            ['value' => 96, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'kontainer keluar pelabuhan tujuan dalam 3 hari setelah sandar', 'en' => 'of containers out of the destination port within 3 days of berthing']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Kapan memakai FCL, dan kapan LCL?',
                    'en' => 'When should we use FCL, and when LCL?',
                ],
                'answer' => [
                    'id' => 'FCL umumnya lebih ekonomis bila muatan Anda mengisi lebih dari separuh kontainer, dan barang tidak tercampur dengan milik pengirim lain. LCL cocok untuk volume kecil atau kiriman percobaan, dengan biaya per meter kubik tetapi waktu tempuh lebih panjang karena barang harus dikonsolidasikan dan dipisahkan lagi di gudang. Kami membandingkan keduanya untuk rute dan volume Anda.',
                    'en' => 'FCL is usually more economical once your goods fill more than half a container, and your cargo is not mixed with anyone else\'s. LCL suits small volumes or trial shipments, priced per cubic metre but with a longer transit time because goods must be consolidated and then split again at a warehouse. We compare the two for your route and volume.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Berapa lama pengiriman laut ke Indonesia Timur?',
                    'en' => 'How long does sea freight to Eastern Indonesia take?',
                ],
                'answer' => [
                    'id' => 'Tergantung rute dan jadwal kapal. Sebagai gambaran, Surabaya ke Makassar umumnya beberapa hari pelayaran, sedangkan ke kota-kota di Papua bisa satu hingga dua minggu, ditambah waktu tunggu kapal dan pengeluaran di pelabuhan. Perkiraan door-to-door yang realistis untuk rute Anda kami berikan bersama penawaran, dan diperbarui di dasbor setiap kali jadwal kapal berubah.',
                    'en' => 'It depends on the route and the sailing schedule. As a guide, Surabaya to Makassar is usually a few days at sea, while cities in Papua can take one to two weeks, plus waiting time for the vessel and port release. We give a realistic door-to-door estimate for your route with our quotation, and update it in the dashboard whenever the vessel schedule changes.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah Arus mengirim alat berat atau kargo proyek berukuran besar?',
                    'en' => 'Can Arus ship heavy equipment or oversized project cargo?',
                ],
                'answer' => [
                    'id' => 'Bisa. Untuk kargo proyek kami melakukan survei rute lebih dulu, termasuk jalan akses, jembatan, dan fasilitas bongkar di pelabuhan tujuan, lalu menentukan moda yang paling aman: flat rack, kapal kargo umum, atau tongkang. Rencana lashing, kebutuhan crane, dan izin pengawalan bila diperlukan dituangkan dalam rencana pengiriman yang Anda setujui sebelum muat.',
                    'en' => 'Yes. For project cargo we survey the route first, including access roads, bridges and unloading facilities at the destination port, then pick the safest option: flat racks, a general cargo vessel or a barge. The lashing plan, crane requirements and any escort permits go into a shipping plan you approve before loading.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana Arus menekan biaya demurrage?',
                    'en' => 'How does Arus keep demurrage costs down?',
                ],
                'answer' => [
                    'id' => 'Demurrage paling sering terjadi karena kontainer menunggu dokumen, truk, atau kesiapan gudang penerima. Kami memantau batas waktu bebas setiap kontainer sejak kapal sandar, menyiapkan dokumen dan truk sebelum kapal tiba, dan mengonfirmasi jadwal bongkar dengan penerima lebih awal. Bila ada risiko terlampaui, Anda diberi tahu sebelum biaya mulai berjalan.',
                    'en' => 'Demurrage usually builds up because a container is waiting on documents, a truck or the receiver\'s warehouse. We track free time on every container from berthing, prepare documents and trucks before the vessel arrives, and confirm the unloading schedule with the receiver early. If free time is at risk, you hear about it before charges start.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Jasa Kargo Laut Antarpulau FCL, LCL, dan Kargo Proyek',
                'en' => 'Inter-island Sea Freight: FCL, LCL and Project Cargo',
            ],
            'description' => [
                'id' => 'Pengiriman kontainer dan kargo proyek antarpulau door-to-door ke Kalimantan, Sulawesi, dan Papua, dengan pemantauan kapal dan batas waktu bebas kontainer.',
                'en' => 'Door-to-door inter-island container and project cargo shipping to Kalimantan, Sulawesi and Papua, with vessel tracking and container free-time monitoring.',
            ],
        ],
    ],

    [
        'key' => 'warehouse',
        'icon' => 'Warehouse',
        'featured' => true,
        'title' => [
            'id' => 'Pergudangan & Fulfillment',
            'en' => 'Warehousing & Fulfilment',
        ],
        'slug' => [
            'id' => 'pergudangan-dan-fulfillment',
            'en' => 'warehousing-and-fulfilment',
        ],
        'excerpt' => [
            'id' => 'Gudang 142.000 m² di Jakarta, Cikarang, Surabaya, dan Makassar dengan WMS yang terhubung ke sistem Anda: stok akurat, pesanan dikirim tepat waktu, dan laporan yang bisa diaudit.',
            'en' => '142,000 m² of warehousing in Jakarta, Cikarang, Surabaya and Makassar, run on a WMS that connects to your systems: accurate stock, orders out on time, and reports you can audit.',
        ],
        'problem' => [
            'id' => '<p>Gudang yang dikelola seadanya mahal dengan cara yang tidak terlihat di tagihan sewa. Stok di sistem tidak sama dengan isi rak, barang kedaluwarsa karena yang lama tertimbun di belakang, dan pesanan salah kirim baru ketahuan saat pelanggan mengeluh.</p><p>Saat kampanye belanja, volume pesanan bisa berlipat dalam semalam. Gudang sendiri tidak bisa menambah orang dan ruang secepat itu, sehingga pesanan menumpuk, rating toko turun, dan biaya lembur membengkak.</p>',
            'en' => '<p>A loosely run warehouse is expensive in ways the rent invoice does not show. System stock does not match what is on the shelves, products expire because older stock is buried at the back, and wrong shipments only come to light when customers complain.</p><p>During shopping campaigns, order volumes can multiply overnight. An in-house warehouse cannot add people and space that quickly, so orders pile up, store ratings drop and overtime costs balloon.</p>',
        ],
        'approach' => [
            'id' => '<p>Seluruh gudang kami berjalan di WMS (Warehouse Management System), sistem yang mencatat setiap barang saat diterima, disimpan, diambil, dan dikirim lewat pemindaian barcode. Tidak ada pergerakan stok tanpa jejak.</p><ul><li>Penerimaan barang dengan pengecekan jumlah dan kondisi, lalu penempatan ke lokasi rak yang ditentukan sistem</li><li>FEFO (first expired, first out) untuk barang berkedaluwarsa dan FIFO untuk barang lainnya, dijalankan otomatis oleh WMS</li><li>Integrasi API dengan ERP, marketplace, dan toko daring Anda, sehingga pesanan masuk dan status kirim tersinkron tanpa input manual</li><li>Pick, pack, dan ship untuk pesanan B2B maupun e-commerce, termasuk kemasan sesuai ketentuan marketplace</li><li>Cycle count (penghitungan stok bergilir) setiap hari tanpa menghentikan operasi, serta layanan tambahan seperti pelabelan, bundling, dan kitting</li></ul>',
            'en' => '<p>All our warehouses run on a WMS (Warehouse Management System), which records every item as it is received, stored, picked and shipped through barcode scans. No stock moves without a trace.</p><ul><li>Goods-in with quantity and condition checks, then put-away to the rack location the system assigns</li><li>FEFO (first expired, first out) for dated products and FIFO for everything else, enforced automatically by the WMS</li><li>API integration with your ERP, marketplaces and online store, so orders come in and shipping status goes back without manual entry</li><li>Pick, pack and ship for B2B and e-commerce orders, including packaging that meets marketplace requirements</li><li>Daily cycle counts (rolling stock counts) without stopping operations, plus value-added services such as labelling, bundling and kitting</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda melihat stok per SKU, per lokasi, dan per tanggal kedaluwarsa secara real-time, dan angka itu cocok dengan isi rak. Pesanan yang masuk sebelum batas waktu dikirim di hari yang sama sesuai SLA.</p><p>Saat kampanye, kapasitas orang dan ruang ditambah dari jaringan gudang kami, sehingga Anda membayar lonjakan hanya saat terjadi, bukan sepanjang tahun.</p>',
            'en' => '<p>You see stock by SKU, location and expiry date in real time, and the numbers match what is on the racks. Orders received before cut-off ship the same day, as set out in the SLA.</p><p>During campaigns, people and space are added from our warehouse network, so you pay for peaks only when they happen, not all year round.</p>',
        ],
        'industries' => [
            'id' => ['E-commerce & D2C', 'FMCG', 'Kosmetik & Perawatan Diri', 'Elektronik', 'Suku Cadang'],
            'en' => ['E-commerce & D2C', 'FMCG', 'Cosmetics & Personal Care', 'Electronics', 'Spare Parts'],
        ],
        'deliverables' => [
            'id' => [
                'Desain alur dan tata letak penyimpanan',
                'WMS dengan akses dasbor stok real-time',
                'Integrasi API dengan ERP dan marketplace',
                'Pick, pack, dan ship B2B serta e-commerce',
                'Cycle count dan laporan akurasi inventaris',
                'Laporan bulanan stok, umur barang, dan kedaluwarsa',
            ],
            'en' => [
                'Flow design and storage layout',
                'WMS with real-time stock dashboard access',
                'API integration with your ERP and marketplaces',
                'B2B and e-commerce pick, pack and ship',
                'Cycle counts and inventory accuracy reports',
                'Monthly stock, ageing and expiry reports',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Profil', 'text' => 'Kami mempelajari jumlah SKU, dimensi, pola pesanan harian, dan puncak musiman Anda untuk menentukan ruang dan tata letak.'],
                ['title' => 'Pindahkan', 'text' => 'Integrasi sistem diuji, stok awal dihitung bersama, lalu barang dipindahkan bertahap tanpa menghentikan penjualan.'],
                ['title' => 'Operasikan', 'text' => 'Penerimaan, penyimpanan, dan pengiriman berjalan di WMS dengan cycle count harian dan dasbor yang bisa Anda akses kapan saja.'],
                ['title' => 'Tinjau', 'text' => 'Setiap bulan kami membahas akurasi stok, ketepatan kirim, dan biaya bersama Anda, lalu menyesuaikan tata letak bila perlu.'],
            ],
            'en' => [
                ['title' => 'Profile', 'text' => 'We study your SKU count, dimensions, daily order pattern and seasonal peaks to size the space and layout.'],
                ['title' => 'Move In', 'text' => 'System integration is tested, opening stock is counted together, then goods move over in stages without stopping sales.'],
                ['title' => 'Operate', 'text' => 'Receiving, storage and dispatch run on the WMS, with daily cycle counts and a dashboard you can open any time.'],
                ['title' => 'Review', 'text' => 'Each month we go through stock accuracy, dispatch performance and cost with you, and adjust the layout where needed.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 142, 'prefix' => '', 'suffix' => ['id' => ' ribu m²', 'en' => 'k m²'], 'decimals' => 0, 'label' => ['id' => 'luas gudang di empat kota', 'en' => 'of warehouse space in four cities']],
            ['value' => 99.8, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'rata-rata akurasi inventaris dari cycle count', 'en' => 'average inventory accuracy from cycle counts']],
            ['value' => 25000, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'pesanan per hari pada puncak kampanye satu klien e-commerce', 'en' => 'orders a day at the campaign peak for one e-commerce client']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apakah ada minimum ruang atau volume?',
                    'en' => 'Is there a minimum space or volume?',
                ],
                'answer' => [
                    'id' => 'Tidak ada minimum luas yang kaku. Untuk kebutuhan kecil, biaya penyimpanan dihitung per posisi palet atau per meter kubik, ditambah biaya penanganan per pesanan. Untuk kebutuhan besar dan stabil, ruang khusus (dedicated) dengan tim sendiri bisa lebih ekonomis. Kami merekomendasikan model yang sesuai setelah melihat profil SKU dan pesanan Anda.',
                    'en' => 'There is no fixed minimum area. For smaller needs, storage is charged per pallet position or per cubic metre, plus a handling fee per order. For large, steady volumes, a dedicated space with its own team can work out cheaper. We recommend a model once we have seen your SKU and order profile.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana Arus menangani lonjakan pesanan saat kampanye seperti 12.12?',
                    'en' => 'How does Arus handle order spikes during campaigns such as 12.12?',
                ],
                'answer' => [
                    'id' => 'Perencanaannya dimulai beberapa minggu sebelumnya. Anda berbagi perkiraan volume dan daftar produk unggulan, lalu kami menyiapkan tenaga tambahan, memindahkan produk terlaris ke dekat area packing, dan menyiapkan kemasan lebih awal. Selama kampanye, pusat kendali memantau antrean pesanan per jam dan menggeser tenaga dari gudang lain bila perlu.',
                    'en' => 'Planning starts several weeks ahead. You share a volume forecast and your hero products, then we line up extra staff, move best sellers close to the packing area and stage packaging in advance. During the campaign, the control tower watches the order queue hour by hour and moves staff over from other sites if needed.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana stok kami dilindungi dari selisih dan kehilangan?',
                    'en' => 'How is our stock protected against shrinkage and loss?',
                ],
                'answer' => [
                    'id' => 'Setiap pergerakan barang tercatat di WMS beserta petugas dan waktunya, area gudang diawasi CCTV, dan akses ke zona barang bernilai tinggi dibatasi. Cycle count harian menemukan selisih dalam hitungan hari, bukan saat stock opname akhir tahun. Batas toleransi selisih dan mekanisme penggantiannya ditetapkan dalam SLA.',
                    'en' => 'Every stock movement is logged in the WMS with the person and time, the warehouse is covered by CCTV, and access to high-value zones is restricted. Daily cycle counts surface discrepancies within days, not at the year-end stocktake. Tolerance limits and how losses are compensated are set out in the SLA.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Berapa lama proses pindah gudang ke Arus?',
                    'en' => 'How long does it take to move our warehouse to Arus?',
                ],
                'answer' => [
                    'id' => 'Untuk operasi B2B sederhana, umumnya tiga sampai empat minggu. Bila perlu integrasi API dengan ERP atau beberapa marketplace, siapkan enam sampai delapan minggu termasuk pengujian. Perpindahan stok dijadwalkan bertahap dan di luar periode puncak penjualan Anda, dengan stok awal dihitung bersama sebagai dasar tanggung jawab kami.',
                    'en' => 'For a straightforward B2B operation, usually three to four weeks. If you need API integration with an ERP or several marketplaces, allow six to eight weeks including testing. Stock is moved in stages outside your sales peaks, with an opening count done together as the baseline for our responsibility.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Jasa Pergudangan dan Fulfillment E-commerce dengan WMS',
                'en' => 'Warehousing and E-commerce Fulfilment on a WMS',
            ],
            'description' => [
                'id' => 'Gudang 142.000 m² dengan WMS, FEFO, cycle count harian, dan integrasi API ke ERP dan marketplace. Kapasitas siap menghadapi lonjakan kampanye.',
                'en' => '142,000 m² of WMS-run warehousing with FEFO, daily cycle counts and API integration to your ERP and marketplaces, with capacity ready for campaign peaks.',
            ],
        ],
    ],

    [
        'key' => 'air',
        'icon' => 'Plane',
        'featured' => false,
        'title' => [
            'id' => 'Kargo Udara',
            'en' => 'Air Cargo',
        ],
        'slug' => [
            'id' => 'kargo-udara',
            'en' => 'air-cargo',
        ],
        'excerpt' => [
            'id' => 'Kiriman mendesak dan bernilai tinggi lewat udara dari gateway Jakarta, Surabaya, dan Makassar, bandara ke bandara atau door-to-door.',
            'en' => 'Urgent and high-value shipments by air from our Jakarta, Surabaya and Makassar gateways, airport to airport or door to door.',
        ],
        'problem' => [
            'id' => '<p>Kargo udara dipakai saat waktu paling mahal: suku cadang untuk mesin yang berhenti, produk yang harus ada di rak saat peluncuran, atau obat yang ditunggu rumah sakit. Justru di situ kiriman sering tertahan.</p><p>Kemasan ditolak di bandara, barang berbahaya seperti baterai lithium atau aerosol tidak dideklarasikan, berat volume ternyata jauh di atas perkiraan, dan ruang kargo di penerbangan yang diinginkan sudah penuh. Satu hari tertunda bisa menghapus seluruh alasan memilih udara.</p>',
            'en' => '<p>Air freight is used when time is most expensive: spare parts for a stopped machine, products that must be on shelf for a launch, or medicines a hospital is waiting for. That is exactly when shipments tend to get stuck.</p><p>Packaging is rejected at the airport, dangerous goods such as lithium batteries or aerosols are not declared, the volumetric weight turns out far higher than expected, and the flight you wanted is already full. One day lost can wipe out the whole reason for flying.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami menyelesaikan masalah sebelum barang sampai di bandara. Kemasan, dokumen, dan klasifikasi barang diperiksa di gudang kami, sehingga yang dibawa ke terminal kargo sudah siap terbang.</p><ul><li>Ruang kargo dipesan pada beberapa maskapai, dengan opsi penerbangan berikutnya yang tersedia (next flight out) untuk kiriman paling mendesak</li><li>Pemeriksaan kemasan, label, dan berat volume sebelum barang berangkat ke bandara</li><li>Identifikasi dan deklarasi barang berbahaya (dangerous goods) mengacu pada ketentuan IATA, termasuk baterai lithium</li><li>Pemeriksaan keamanan kargo melalui regulated agent (agen yang ditunjuk untuk memeriksa kargo udara) sebelum dimuat</li><li>Penjemputan di asal dan pengantaran dari bandara tujuan ke alamat penerima</li></ul>',
            'en' => '<p>We solve problems before the goods reach the airport. Packaging, documents and classification are checked at our warehouse, so what arrives at the cargo terminal is ready to fly.</p><ul><li>Space booked with several airlines, with a next-flight-out option for the most urgent shipments</li><li>Packaging, labelling and volumetric weight checked before goods leave for the airport</li><li>Dangerous goods identified and declared with reference to IATA rules, including lithium batteries</li><li>Security screening through a regulated agent (an approved air cargo screening company) before loading</li><li>Collection at origin and delivery from the destination airport to the receiver\'s address</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Kiriman Anda terbang di penerbangan yang direncanakan, bukan tertahan di gudang bandara. Status AWB (air waybill, dokumen angkut udara) dan penerbangan tampil di dasbor Arus yang sama dengan kiriman lainnya.</p><p>Biaya bisa diperkirakan sejak awal karena berat volume dihitung sebelum berangkat, dan tidak ada lagi tagihan tambahan karena kemasan atau deklarasi yang salah.</p>',
            'en' => '<p>Your shipment flies on the planned flight instead of waiting in an airport shed. AWB (air waybill, the air transport document) and flight status appear in the same Arus dashboard as your other shipments.</p><p>Costs are predictable from the start because volumetric weight is calculated before departure, and there are no more surcharges for wrong packaging or declarations.</p>',
        ],
        'industries' => [
            'id' => ['Otomotif & Suku Cadang', 'Elektronik', 'Farmasi & Alat Kesehatan', 'Fesyen & Ritel', 'Minyak, Gas & Pertambangan'],
            'en' => ['Automotive & Spare Parts', 'Electronics', 'Pharma & Medical Devices', 'Fashion & Retail', 'Oil, Gas & Mining'],
        ],
        'deliverables' => [
            'id' => [
                'Pemesanan ruang kargo dan konfirmasi penerbangan',
                'Penjemputan dan pemeriksaan kemasan',
                'Deklarasi dan penanganan barang berbahaya',
                'Nomor AWB dan pelacakan status penerbangan',
                'Antar dari bandara tujuan ke alamat penerima',
                'Bukti terima digital dan laporan waktu tempuh',
            ],
            'en' => [
                'Cargo space booking and flight confirmation',
                'Collection and packaging check',
                'Dangerous goods declaration and handling',
                'AWB number and flight status tracking',
                'Delivery from the destination airport to the receiver',
                'Digital proof of delivery and transit time report',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Pesan', 'text' => 'Anda mengirim detail barang dan tenggat. Kami mengonfirmasi penerbangan, tarif, dan batas waktu serah barang.'],
                ['title' => 'Siapkan', 'text' => 'Barang dijemput, ditimbang, diukur, dan diperiksa kemasan serta klasifikasinya sebelum diantar ke terminal kargo.'],
                ['title' => 'Terbang', 'text' => 'Setelah pemeriksaan keamanan, barang dimuat. Status penerbangan dan perubahan jadwal tampil di dasbor Anda.'],
                ['title' => 'Antar', 'text' => 'Barang diambil di bandara tujuan dan diantar ke penerima, lengkap dengan bukti terima digital.'],
            ],
            'en' => [
                ['title' => 'Book', 'text' => 'You send the shipment details and deadline. We confirm the flight, rate and cargo acceptance cut-off.'],
                ['title' => 'Prepare', 'text' => 'Goods are collected, weighed, measured and checked for packaging and classification before going to the cargo terminal.'],
                ['title' => 'Fly', 'text' => 'After security screening the goods are loaded. Flight status and schedule changes appear in your dashboard.'],
                ['title' => 'Deliver', 'text' => 'Goods are collected at the destination airport and delivered to the receiver, with digital proof of delivery.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 1900, 'prefix' => '', 'suffix' => ['id' => ' ton', 'en' => ' t'], 'decimals' => 0, 'label' => ['id' => 'kargo udara ditangani per tahun', 'en' => 'of air cargo handled a year']],
            ['value' => 3, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'gateway bandara: Jakarta, Surabaya, dan Makassar', 'en' => 'airport gateways: Jakarta, Surabaya and Makassar']],
            ['value' => 24, 'prefix' => '', 'suffix' => ['id' => ' jam', 'en' => ' hrs'], 'decimals' => 0, 'label' => ['id' => 'umumnya, bandara ke bandara antarkota besar', 'en' => 'typical airport-to-airport time between major cities']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Bagaimana tarif kargo udara dihitung?',
                    'en' => 'How are air cargo rates calculated?',
                ],
                'answer' => [
                    'id' => 'Tarif dikenakan atas berat yang lebih besar antara berat aktual dan berat volume. Berat volume umumnya dihitung dari panjang × lebar × tinggi dalam sentimeter dibagi 6.000. Artinya barang yang ringan tetapi besar, seperti busa atau produk berkemasan tebal, bisa ditagih jauh di atas berat timbangannya. Kami sering bisa menekan biaya dengan menyarankan kemasan yang lebih ringkas.',
                    'en' => 'You pay on whichever is greater: the actual weight or the volumetric weight. Volumetric weight is usually length × width × height in centimetres divided by 6,000. That means light but bulky goods, such as foam or heavily packaged products, can be charged well above their scale weight. We can often cut the cost by suggesting more compact packaging.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Barang apa yang perlu penanganan khusus lewat udara?',
                    'en' => 'Which goods need special handling by air?',
                ],
                'answer' => [
                    'id' => 'Barang berbahaya seperti baterai lithium, aerosol, parfum, cat, dan bahan kimia tertentu tetap bisa dikirim lewat udara, tetapi wajib dikemas, dilabeli, dan dideklarasikan sesuai ketentuan, dan sebagian hanya boleh diangkut pesawat kargo. Beberapa barang tidak bisa diterbangkan sama sekali. Kirimkan lembar data keselamatan (SDS) produk Anda dan kami akan memastikan sebelum pemesanan.',
                    'en' => 'Dangerous goods such as lithium batteries, aerosols, perfumes, paints and some chemicals can still go by air, but they must be packed, labelled and declared to the rules, and some may only travel on freighter aircraft. A few items cannot fly at all. Send us your product safety data sheet (SDS) and we will confirm before booking.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Seberapa cepat kiriman udara bisa tiba?',
                    'en' => 'How fast can an air shipment arrive?',
                ],
                'answer' => [
                    'id' => 'Antarkota besar yang punya penerbangan langsung, bandara ke bandara umumnya dalam 24 jam setelah barang diserahkan sebelum batas penerimaan. Tujuan yang memerlukan transit atau pengantaran lanjutan ke daerah memerlukan waktu lebih lama. Ketersediaan ruang dan jadwal maskapai bisa berubah, sehingga perkiraan waktu tiba kami konfirmasi per kiriman.',
                    'en' => 'Between major cities with direct flights, airport to airport usually takes under 24 hours once goods are handed over before the acceptance cut-off. Destinations that need a transit or onward delivery to regional areas take longer. Airline space and schedules can change, so we confirm the estimated arrival for each shipment.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah kargo udara Arus juga untuk impor dan ekspor?',
                    'en' => 'Does Arus air cargo cover imports and exports?',
                ],
                'answer' => [
                    'id' => 'Ya. Untuk kiriman internasional, kargo udara kami digabung dengan layanan Kepabeanan & PPJK, sehingga pemesanan ruang, dokumen pabean, dan pengantaran ke gudang Anda ditangani satu tim. Untuk impor, dokumen sebaiknya kami terima sebelum pesawat mendarat agar barang tidak menunggu lama di gudang bandara.',
                    'en' => 'Yes. For international shipments our air cargo is combined with our Customs Brokerage service, so space booking, customs documents and delivery to your warehouse are handled by one team. For imports, it helps to send us the documents before the flight lands, so goods do not wait long in the airport warehouse.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Jasa Kargo Udara Domestik dan Internasional',
                'en' => 'Domestic and International Air Cargo',
            ],
            'description' => [
                'id' => 'Kargo udara mendesak dari Jakarta, Surabaya, dan Makassar: pemesanan multi-maskapai, pemeriksaan kemasan dan barang berbahaya, hingga antar ke penerima.',
                'en' => 'Urgent air cargo from Jakarta, Surabaya and Makassar: multi-airline booking, packaging and dangerous goods checks, and delivery to the receiver.',
            ],
        ],
    ],

    [
        'key' => 'customs',
        'icon' => 'FileCheck2',
        'featured' => false,
        'title' => [
            'id' => 'Kepabeanan & PPJK',
            'en' => 'Customs Brokerage',
        ],
        'slug' => [
            'id' => 'kepabeanan-dan-ppjk',
            'en' => 'customs-brokerage',
        ],
        'excerpt' => [
            'id' => 'Pengurusan dokumen impor dan ekspor oleh tim PPJK kami: klasifikasi HS, perhitungan bea dan pajak, pendampingan pemeriksaan, hingga barang keluar pelabuhan.',
            'en' => 'Import and export clearance handled by our licensed customs brokerage team: HS classification, duty and tax calculation, inspection support and port release.',
        ],
        'problem' => [
            'id' => '<p>Barang impor lebih sering tertahan karena dokumen daripada karena kapalnya. Kode HS (klasifikasi barang untuk tarif bea) keliru, izin lartas (larangan dan pembatasan, yaitu barang yang memerlukan izin instansi teknis) belum terbit, atau nilai pabean dipertanyakan petugas.</p><p>Setiap hari tertahan menambah biaya penumpukan dan demurrage, sementara lini produksi menunggu bahan baku. Koreksi kode HS atau nilai juga bisa berarti tambahan bea dan pajak, bahkan sanksi administrasi.</p>',
            'en' => '<p>Imported goods are held up by paperwork more often than by ships. The HS code (the product classification that sets the duty rate) is wrong, a restricted-goods permit from the relevant ministry has not been issued, or customs questions the declared value.</p><p>Every day held adds storage and demurrage charges while the production line waits for materials. A correction to the HS code or value can also mean extra duty and tax, or even administrative penalties.</p>',
        ],
        'approach' => [
            'id' => '<p>Sebagai PPJK (Pengusaha Pengurusan Jasa Kepabeanan, badan usaha yang mengurus dokumen pabean atas kuasa importir atau eksportir), kami memeriksa dokumen sebelum kapal atau pesawat tiba, bukan setelah barang tertahan.</p><ul><li>Klasifikasi kode HS dan pengecekan ketentuan lartas sejak tahap pembelian, sebelum barang dikirim dari negara asal</li><li>Penyusunan dan pengajuan PIB (Pemberitahuan Impor Barang) dan PEB (Pemberitahuan Ekspor Barang) secara elektronik</li><li>Simulasi bea masuk, PPN impor, dan PPh Pasal 22 impor sebelum barang tiba, sehingga dana Anda siap</li><li>Pendampingan saat pemeriksaan dokumen (jalur kuning) atau pemeriksaan fisik (jalur merah)</li><li>Koordinasi pengeluaran barang dan truk dari pelabuhan atau bandara langsung ke gudang Anda</li></ul>',
            'en' => '<p>As a licensed customs broker (PPJK, a company authorised to handle customs filings on behalf of importers and exporters), we check documents before the ship or plane arrives, not after the goods are held.</p><ul><li>HS classification and restricted-goods checks at the purchasing stage, before goods leave the country of origin</li><li>Preparation and electronic filing of import declarations (PIB) and export declarations (PEB)</li><li>A simulation of import duty, import VAT and Article 22 import income tax before arrival, so your funds are ready</li><li>Support during document checks (yellow channel) or physical inspection (red channel)</li><li>Port or airport release coordinated with trucking straight to your warehouse</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Waktu clearance menjadi lebih pendek dan, yang tak kalah penting, bisa diperkirakan. Tim produksi Anda tahu kapan bahan baku tiba, dan tim keuangan tahu berapa bea dan pajak yang harus disiapkan.</p><p>Setiap dokumen pabean tersimpan dalam arsip digital per kiriman, siap ditunjukkan saat audit kepabeanan atau pemeriksaan pajak.</p>',
            'en' => '<p>Clearance becomes shorter and, just as important, predictable. Your production team knows when materials will arrive, and your finance team knows how much duty and tax to set aside.</p><p>Every customs document is kept in a digital archive per shipment, ready to show in a customs audit or tax review.</p>',
        ],
        'industries' => [
            'id' => ['Elektronik', 'Manufaktur & Bahan Baku', 'Otomotif & Suku Cadang', 'Kimia', 'Ritel & Barang Konsumen'],
            'en' => ['Electronics', 'Manufacturing & Raw Materials', 'Automotive & Spare Parts', 'Chemicals', 'Retail & Consumer Goods'],
        ],
        'deliverables' => [
            'id' => [
                'Pemeriksaan dokumen dan klasifikasi kode HS',
                'Pengecekan ketentuan lartas dan izin terkait',
                'Penyusunan dan pengajuan PIB/PEB',
                'Simulasi bea masuk dan pajak dalam rangka impor',
                'Pendampingan pemeriksaan dan pengeluaran barang',
                'Arsip digital dokumen kepabeanan per kiriman',
            ],
            'en' => [
                'Document review and HS code classification',
                'Restricted-goods and permit checks',
                'Preparation and filing of PIB/PEB declarations',
                'Simulation of import duty and import taxes',
                'Inspection support and goods release',
                'Digital archive of customs documents per shipment',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Periksa', 'text' => 'Invoice, packing list, dan dokumen angkut dicek terhadap kode HS dan ketentuan lartas sebelum barang tiba.'],
                ['title' => 'Ajukan', 'text' => 'PIB atau PEB disusun dan diajukan secara elektronik, setelah bea dan pajak dibayar sesuai hasil simulasi.'],
                ['title' => 'Dampingi', 'text' => 'Bila ditetapkan jalur kuning atau merah, tim kami mendampingi pemeriksaan dan menjawab pertanyaan petugas.'],
                ['title' => 'Keluarkan', 'text' => 'Setelah persetujuan keluar terbit, barang langsung diangkut ke gudang Anda dan dokumennya diarsipkan.'],
            ],
            'en' => [
                ['title' => 'Check', 'text' => 'The invoice, packing list and transport document are checked against the HS code and restricted-goods rules before arrival.'],
                ['title' => 'File', 'text' => 'The PIB or PEB is prepared and filed electronically once duty and tax are paid in line with the simulation.'],
                ['title' => 'Support', 'text' => 'If the shipment is routed to the yellow or red channel, our team attends the inspection and answers officers\' questions.'],
                ['title' => 'Release', 'text' => 'Once the release approval is issued, goods go straight to your warehouse and the documents are archived.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 11000, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'dokumen PIB dan PEB diproses per tahun', 'en' => 'import and export declarations filed a year']],
            ['value' => 99.2, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'dokumen diterima tanpa perbaikan data', 'en' => 'of declarations accepted without data corrections']],
            ['value' => 4, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'kantor pabean utama di pelabuhan dan bandara yang kami layani', 'en' => 'main customs offices served at ports and airports']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apa itu PPJK, dan apakah importir wajib memakainya?',
                    'en' => 'What is a PPJK, and do importers have to use one?',
                ],
                'answer' => [
                    'id' => 'PPJK adalah badan usaha yang mendapat izin untuk mengurus pemenuhan kewajiban pabean atas kuasa importir atau eksportir. Importir boleh mengurus sendiri bila punya tim dan sistem yang siap, tetapi banyak perusahaan memilih PPJK karena aturan klasifikasi dan lartas sering berubah. Tanggung jawab atas kebenaran data barang tetap ada pada importir, sehingga kami bekerja dari dokumen dan informasi yang Anda berikan.',
                    'en' => 'A PPJK is a company licensed to handle customs obligations on behalf of importers or exporters. Importers may do it themselves if they have the team and systems, but many choose a broker because classification and restricted-goods rules change often. Responsibility for the accuracy of the goods data stays with the importer, so we work from the documents and information you provide.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Dokumen apa yang perlu kami siapkan untuk impor?',
                    'en' => 'Which documents do we need to prepare for an import?',
                ],
                'answer' => [
                    'id' => 'Umumnya commercial invoice, packing list, bill of lading atau air waybill, polis asuransi bila ada, dan izin usaha serta identitas kepabeanan perusahaan Anda. Barang tertentu juga memerlukan izin atau sertifikat dari instansi teknis. Kirimkan spesifikasi produk sejak tahap pembelian, dan kami akan memberi daftar dokumen yang tepat untuk barang Anda.',
                    'en' => 'Usually a commercial invoice, packing list, bill of lading or air waybill, the insurance policy if any, and your company\'s business licence and customs registration. Some goods also need a permit or certificate from a technical ministry or agency. Send us the product specifications at the purchasing stage and we will give you the exact document list for your goods.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah Arus menjamin barang kami masuk jalur hijau?',
                    'en' => 'Can Arus guarantee our goods go through the green channel?',
                ],
                'answer' => [
                    'id' => 'Tidak ada pihak yang bisa menjaminnya. Penjaluran ditetapkan oleh Bea Cukai berdasarkan profil risiko importir dan barang. Yang bisa kami lakukan adalah memastikan dokumen lengkap, konsisten, dan diklasifikasikan dengan benar, sehingga tidak ada alasan tambahan bagi pemeriksaan, dan mendampingi dengan cepat bila barang tetap masuk jalur kuning atau merah.',
                    'en' => 'Nobody can guarantee that. Channel assignment is decided by Customs based on the risk profile of the importer and the goods. What we can do is make sure documents are complete, consistent and correctly classified, so there is no added reason for inspection, and respond quickly if goods are still routed to the yellow or red channel.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana bila Bea Cukai mengoreksi kode HS atau nilai pabean?',
                    'en' => 'What if Customs corrects the HS code or customs value?',
                ],
                'answer' => [
                    'id' => 'Kami menjelaskan dasar koreksi dan dampaknya terhadap bea dan pajak, lalu membantu menyiapkan data pendukung seperti spesifikasi teknis, kontrak pembelian, atau bukti pembayaran. Bila Anda tidak sepakat dengan koreksi, ada mekanisme keberatan sesuai ketentuan kepabeanan, yang bisa kami bantu siapkan bersama konsultan hukum atau pajak Anda.',
                    'en' => 'We explain the basis of the correction and its effect on duty and tax, then help prepare supporting evidence such as technical specifications, purchase contracts or proof of payment. If you disagree with the correction, customs law provides an objection procedure, which we can help prepare together with your legal or tax adviser.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Jasa PPJK dan Pengurusan Kepabeanan Impor Ekspor',
                'en' => 'Customs Brokerage for Imports and Exports in Indonesia',
            ],
            'description' => [
                'id' => 'Tim PPJK untuk klasifikasi HS, pengecekan lartas, pengajuan PIB/PEB, simulasi bea dan pajak impor, serta pendampingan pemeriksaan hingga barang keluar.',
                'en' => 'Customs brokerage for HS classification, restricted-goods checks, PIB/PEB filing, duty and tax simulation, and inspection support through to release.',
            ],
        ],
    ],

    [
        'key' => 'cold-chain',
        'icon' => 'Snowflake',
        'featured' => false,
        'title' => [
            'id' => 'Rantai Dingin',
            'en' => 'Cold Chain',
        ],
        'slug' => [
            'id' => 'rantai-dingin',
            'en' => 'cold-chain',
        ],
        'excerpt' => [
            'id' => 'Penyimpanan dan pengiriman bersuhu terkendali, dari beku −25 °C hingga sejuk +15 °C, dengan suhu tercatat setiap lima menit dari gudang sampai penerima.',
            'en' => 'Temperature-controlled storage and transport, from −25 °C frozen to +15 °C cool, with temperatures logged every five minutes from warehouse to receiver.',
        ],
        'problem' => [
            'id' => '<p>Beberapa jam di luar rentang suhu bisa membuat vaksin, obat, atau es krim tidak layak dijual. Penyebabnya jarang mesin pendingin yang rusak. Ekskursi suhu (suhu keluar dari rentang yang ditetapkan) paling sering terjadi di titik serah terima: pintu dock dibiarkan terbuka, truk mengantre di bawah matahari, atau kotak transit menunggu di pelabuhan.</p><p>Tanpa data suhu yang utuh, tidak ada yang bisa membuktikan barang tetap aman. Akibatnya satu batch dimusnahkan karena ragu, atau lebih buruk, tetap dijual tanpa kepastian mutunya.</p>',
            'en' => '<p>A few hours outside the temperature range can make vaccines, medicines or ice cream unfit for sale. The cause is rarely a broken refrigeration unit. Temperature excursions (readings outside the specified range) happen most often at handovers: a dock door left open, a truck queuing in the sun, or a transit box waiting at a port.</p><p>Without a complete temperature record, nobody can prove the goods stayed safe. A whole batch gets destroyed out of doubt or, worse, is sold with its quality unknown.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami merancang rantai dingin dari profil produk Anda: rentang suhu, toleransi waktu, dan rute. Setiap titik serah terima direncanakan agar barang tidak pernah menunggu di suhu ruang.</p><ul><li>Gudang berpendingin dengan zona beku (hingga −25 °C), dingin (2–8 °C), dan sejuk (hingga +15 °C), serta dock bersegel</li><li>Armada reefer (truk berpendingin) yang didinginkan lebih dulu sebelum muat</li><li>Data logger dan sensor suhu yang mencatat setiap lima menit, dengan alarm ke pusat kendali bila suhu mendekati batas</li><li>Untuk produk farmasi, prosedur mengacu pada prinsip CDOB (Cara Distribusi Obat yang Baik), termasuk pemetaan suhu (temperature mapping) gudang dan kendaraan</li><li>Kemasan pasif tervalidasi (kotak insulasi dan gel pack) untuk rute laut atau udara ke Indonesia Timur</li></ul>',
            'en' => '<p>We design the cold chain from your product profile: temperature range, time tolerance and route. Every handover is planned so goods never sit at room temperature.</p><ul><li>Refrigerated warehousing with frozen (down to −25 °C), chilled (2–8 °C) and cool (up to +15 °C) zones, plus sealed docks</li><li>A reefer fleet (refrigerated trucks) pre-cooled before loading</li><li>Data loggers and sensors recording every five minutes, with alerts to the control tower when temperatures near a limit</li><li>For pharmaceuticals, procedures that follow the principles of CDOB (Indonesia\'s Good Distribution Practice for medicines), including temperature mapping of warehouses and vehicles</li><li>Validated passive packaging (insulated boxes and gel packs) for sea or air routes to Eastern Indonesia</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Setiap kiriman punya catatan suhu yang utuh dari gudang hingga penerima, siap dilampirkan untuk tim mutu, auditor, atau pelanggan Anda. Bila terjadi penyimpangan, Anda tahu kapan, di mana, dan berapa lama.</p><p>Keputusan rilis atau karantina batch bisa diambil dengan data, bukan dugaan, dan produk dingin bisa menjangkau pasar yang lebih jauh dengan risiko yang terukur.</p>',
            'en' => '<p>Every shipment has an unbroken temperature record from warehouse to receiver, ready to attach for your quality team, auditors or customers. If a deviation happens, you know when, where and for how long.</p><p>Decisions to release or quarantine a batch are made on data, not guesswork, and chilled products can reach more distant markets with a measured level of risk.</p>',
        ],
        'industries' => [
            'id' => ['Farmasi & Alat Kesehatan', 'Makanan Beku & Olahan Daging', 'Produk Susu & Es Krim', 'Hortikultura & Hasil Laut', 'Restoran & Waralaba'],
            'en' => ['Pharma & Medical Devices', 'Frozen Food & Processed Meat', 'Dairy & Ice Cream', 'Fresh Produce & Seafood', 'Restaurants & Franchises'],
        ],
        'deliverables' => [
            'id' => [
                'Penyimpanan di zona suhu sesuai profil produk',
                'Armada reefer dengan pra-pendinginan',
                'Data logger dan pemantauan suhu real-time',
                'Kemasan pasif tervalidasi untuk rute jarak jauh',
                'Laporan suhu per kiriman untuk audit mutu',
                'Prosedur penanganan dan investigasi ekskursi suhu',
            ],
            'en' => [
                'Storage in temperature zones matched to your products',
                'Pre-cooled reefer fleet',
                'Data loggers and real-time temperature monitoring',
                'Validated passive packaging for long routes',
                'Per-shipment temperature report for quality audits',
                'Excursion handling and investigation procedure',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Profil Produk', 'text' => 'Rentang suhu, toleransi waktu di luar rentang, dan rute dipetakan bersama tim mutu Anda.'],
                ['title' => 'Siapkan', 'text' => 'Zona gudang, armada reefer, atau kemasan pasif dipilih dan divalidasi untuk rute tersebut sebelum kiriman pertama.'],
                ['title' => 'Kirim & Pantau', 'text' => 'Suhu tercatat setiap lima menit. Pusat kendali bertindak saat alarm muncul, sebelum batas terlewati.'],
                ['title' => 'Laporkan', 'text' => 'Catatan suhu lengkap dikirim bersama bukti terima, dan setiap penyimpangan diinvestigasi hingga akar masalahnya.'],
            ],
            'en' => [
                ['title' => 'Product Profile', 'text' => 'Temperature range, time allowed outside it and the route are mapped out with your quality team.'],
                ['title' => 'Prepare', 'text' => 'Warehouse zones, reefer trucks or passive packaging are chosen and validated for that route before the first shipment.'],
                ['title' => 'Ship & Monitor', 'text' => 'Temperatures are logged every five minutes. The control tower acts on alerts before a limit is crossed.'],
                ['title' => 'Report', 'text' => 'The full temperature record comes with the proof of delivery, and every deviation is investigated to its root cause.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 120, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'unit armada reefer berpendingin', 'en' => 'refrigerated reefer trucks']],
            ['value' => 9, 'prefix' => '', 'suffix' => ['id' => ' ribu m²', 'en' => 'k m²'], 'decimals' => 0, 'label' => ['id' => 'gudang berpendingin, −25 °C hingga +15 °C', 'en' => 'of temperature-controlled storage, −25 °C to +15 °C']],
            ['value' => 5, 'prefix' => '', 'suffix' => ['id' => ' menit', 'en' => ' min'], 'decimals' => 0, 'label' => ['id' => 'interval pencatatan suhu dari gudang hingga penerima', 'en' => 'between temperature readings, warehouse to receiver']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Rentang suhu apa saja yang bisa ditangani?',
                    'en' => 'Which temperature ranges can you handle?',
                ],
                'answer' => [
                    'id' => 'Kami melayani tiga rentang utama: beku (sekitar −25 °C hingga −18 °C) untuk makanan beku dan es krim, dingin (2–8 °C) untuk obat, vaksin, dan produk susu, serta sejuk (hingga +15 °C, atau 15–25 °C sesuai label produk) untuk cokelat, kosmetik, dan obat tertentu. Rentang khusus di luar itu bisa dibahas per proyek.',
                    'en' => 'We cover three main ranges: frozen (around −25 °C to −18 °C) for frozen food and ice cream, chilled (2–8 °C) for medicines, vaccines and dairy, and cool (up to +15 °C, or 15–25 °C as the product label requires) for chocolate, cosmetics and some medicines. Special ranges outside these can be discussed per project.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apa yang terjadi bila suhu keluar dari rentang selama perjalanan?',
                    'en' => 'What happens if the temperature goes out of range in transit?',
                ],
                'answer' => [
                    'id' => 'Alarm masuk ke pusat kendali sebelum batas terlewati, dan sopir atau petugas gudang langsung dihubungi untuk tindakan korektif. Bila ekskursi tetap terjadi, kami memberi tahu Anda dengan data lengkap: durasi, suhu tertinggi atau terendah, dan lokasinya. Keputusan rilis atau karantina barang tetap ada di tim mutu Anda, dan kami menyerahkan laporan investigasi beserta tindakan pencegahannya.',
                    'en' => 'An alert reaches the control tower before a limit is crossed, and the driver or warehouse team is contacted straight away to correct it. If an excursion still happens, we notify you with the full data: duration, highest or lowest temperature and location. The decision to release or quarantine the goods stays with your quality team, and we provide an investigation report with preventive actions.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah layanan Arus memenuhi syarat CDOB untuk distribusi obat?',
                    'en' => 'Does Arus meet CDOB (Good Distribution Practice) requirements for medicines?',
                ],
                'answer' => [
                    'id' => 'Gudang, armada, dan prosedur rantai dingin kami disiapkan mengikuti prinsip CDOB, termasuk pemetaan suhu, kalibrasi alat ukur, dan pelatihan personel. Kewajiban perizinan distribusi obat tetap berada pada pemegang izinnya, sehingga kami bekerja sebagai mitra logistik Anda dan menyediakan dokumen yang dibutuhkan untuk audit internal maupun inspeksi.',
                    'en' => 'Our cold chain warehouses, fleet and procedures are set up to follow CDOB principles, including temperature mapping, instrument calibration and staff training. Distribution licensing obligations stay with the licence holder, so we work as your logistics partner and supply the documents needed for internal audits and inspections.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah produk dingin dikirim ke Indonesia Timur?',
                    'en' => 'Can chilled products be shipped to Eastern Indonesia?',
                ],
                'answer' => [
                    'id' => 'Bisa. Untuk rute panjang kami menggabungkan kontainer reefer di jalur laut atau kemasan pasif tervalidasi di jalur udara, lalu reefer atau kemasan yang sama untuk pengantaran terakhir. Setiap rute diuji lebih dulu dengan data logger sebelum dipakai untuk kiriman komersial, dan durasi tahan suhu kemasan ditetapkan dengan margin terhadap waktu tempuh terlama.',
                    'en' => 'Yes. For long routes we combine reefer containers by sea or validated passive packaging by air, then reefer trucks or the same packaging for the last mile. Every route is trialled with data loggers before it carries commercial shipments, and the packaging hold time is set with a margin over the longest expected transit.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Logistik Rantai Dingin: Gudang Berpendingin dan Truk Reefer',
                'en' => 'Cold Chain Logistics: Refrigerated Storage and Reefer Trucks',
            ],
            'description' => [
                'id' => 'Penyimpanan dan pengiriman −25 °C hingga +15 °C dengan pencatatan suhu setiap lima menit, prosedur mengacu prinsip CDOB, dan rute teruji ke Indonesia Timur.',
                'en' => 'Storage and transport from −25 °C to +15 °C with temperatures logged every five minutes, CDOB-based procedures and trialled routes to Eastern Indonesia.',
            ],
        ],
    ],
];
