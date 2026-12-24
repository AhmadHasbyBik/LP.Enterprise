<?php

// GANTI: seluruh studi kasus di bawah ini fiktif (nama klien, angka, kutipan, dan narasi).
// Ganti dengan studi kasus asli yang sudah disetujui klien sebelum situs dipublikasikan.

return [
    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'freight',
        'featured' => true,
        'client_name' => 'PT Sari Rasa Pangan',
        'industry' => [
            'id' => 'Makanan Kemasan (FMCG)',
            'en' => 'Packaged Food (FMCG)',
        ],
        'year' => 2025,
        'duration' => ['id' => '9 bulan', 'en' => '9 months'],
        'title' => [
            'id' => 'Distribusi ke 1.200 toko di Jawa–Bali, OTIF naik dari 91% ke 98%',
            'en' => 'Delivering to 1,200 stores across Java and Bali, OTIF up from 91% to 98%',
        ],
        'slug' => [
            'id' => 'distribusi-fmcg-1200-toko-jawa-bali-otif-98',
            'en' => 'fmcg-distribution-1200-stores-java-bali-otif-98',
        ],
        'summary' => [
            'id' => 'Produsen makanan kemasan ini mengirim ke 1.200 toko lewat sembilan transporter berbeda, tanpa satu pun gambaran utuh. Setelah angkutan darat disatukan dalam satu kontrak, satu sistem pelacakan, dan satu manajer akun, OTIF (on time in full: tepat waktu dan lengkap) naik dari 91% ke 98% dalam sembilan bulan.',
            'en' => 'This packaged-food maker shipped to 1,200 stores through nine different hauliers, with no single view of any of it. Once road freight was brought under one contract, one tracking system and one account manager, OTIF (on time in full) rose from 91% to 98% in nine months.',
        ],
        'challenge' => [
            'id' => '<p>Sari Rasa mengirim camilan dan bumbu ke 1.200 toko modern dan grosir di Jawa dan Bali. Pengirimannya dibagi ke sembilan transporter lokal, masing-masing dengan format laporan, tarif, dan jam kerja sendiri. Tim distribusi baru tahu ada kiriman terlambat ketika toko menelepon.</p>'
                .'<p>Akibatnya, OTIF tertahan di 91%. Hampir sepersepuluh pesanan tiba terlambat atau tidak lengkap, dan dua jaringan ritel mulai mengenakan denda keterlambatan. Biaya angkut per karton juga sulit ditekan karena banyak truk berangkat setengah kosong.</p>',
            'en' => '<p>Sari Rasa ships snacks and seasonings to 1,200 modern-trade and wholesale stores across Java and Bali. Deliveries were split between nine local hauliers, each with its own report format, rates and working hours. The distribution team only learned a delivery was late when a store phoned.</p>'
                .'<p>As a result, OTIF was stuck at 91%. Almost one order in ten arrived late or short, and two retail chains had started charging late-delivery penalties. Cost per carton was hard to bring down, too, because many trucks left half empty.</p>',
        ],
        'solution' => [
            'id' => '<p>Satu kontrak angkutan darat, satu dasbor pelacakan, dan satu manajer akun untuk seluruh rute Jawa–Bali.</p>'
                .'<ul>'
                .'<li>Pemetaan ulang 1.200 titik kirim, lengkap dengan jam terima barang dan batas ukuran truk di setiap toko.</li>'
                .'<li>FTL (full truck load, satu truk untuk satu pengirim) dari pabrik ke cross-dock Arus di Surabaya dan Denpasar, lalu LTL (less than truck load, muatan gabungan) dengan rute milk-run ke toko.</li>'
                .'<li>Perencanaan rute di TMS (transport management system) dan bukti terima elektronik (ePOD) berfoto di setiap toko.</li>'
                .'<li>Pusat kendali 24/7 yang memantau setiap truk dan memberi peringatan sebelum jendela kirim terlewat.</li>'
                .'</ul>',
            'en' => '<p>One road freight contract, one tracking dashboard and one account manager for every route in Java and Bali.</p>'
                .'<ul>'
                .'<li>All 1,200 delivery points re-mapped, including receiving hours and truck size limits at each store.</li>'
                .'<li>FTL (full truck load, one truck for one shipper) from the factory to Arus cross-docks in Surabaya and Denpasar, then LTL (less than truck load, shared loads) on milk-run routes to stores.</li>'
                .'<li>Route planning in our TMS (transport management system) and photo-based electronic proof of delivery (ePOD) at every store.</li>'
                .'<li>A 24/7 control tower watching every truck and raising an alert before a delivery window is missed.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Sembilan transporter, sembilan versi laporan</h2>'
                .'<p>Masalah Sari Rasa bukan kekurangan truk. Masalahnya adalah tidak ada yang melihat seluruh perjalanan barang. Setiap transporter melaporkan dengan caranya sendiri, sebagian lewat pesan WhatsApp, sebagian lewat rekap mingguan. Ketika ada keterlambatan, sulit menentukan apakah penyebabnya pemuatan di pabrik, kemacetan di jalan, atau antrean bongkar di toko.</p>'
                .'<h2>Bulan 1–2: memetakan 1.200 titik kirim</h2>'
                .'<p>Tim kami mendatangi atau menelepon setiap toko untuk mencatat jam terima barang, akses jalan, dan ukuran truk yang diizinkan. Ternyata 140 toko hanya menerima barang sebelum pukul 10.00, dan 60 toko di pusat kota tidak bisa dimasuki truk engkel. Data ini masuk ke TMS sebagai aturan rute, bukan catatan di kepala sopir.</p>'
                .'<h2>Bulan 3–5: cross-dock dan rute milk-run</h2>'
                .'<p>Barang dari pabrik di Jawa Barat kini berangkat FTL ke cross-dock Arus di Surabaya dan Denpasar. Di sana muatan dipecah dan digabung dengan kiriman lain ke arah yang sama, lalu diantar LTL dengan rute milk-run: satu truk mampir ke beberapa toko dalam satu putaran. Tingkat isi truk naik dari rata-rata 64% ke 87%, dan biaya angkut per karton turun 14%.</p>'
                .'<h2>Control tower: masalah terlihat sebelum toko menelepon</h2>'
                .'<p>Setiap truk memakai GPS yang terhubung ke pusat kendali 24/7 kami. Bila sebuah truk diperkirakan terlambat lebih dari 30 menit dari jendela kirim, petugas langsung menghubungi sopir dan toko, lalu menyiapkan jalur alternatif. Toko menerima pemberitahuan lebih dulu, sehingga keterlambatan berubah dari kejutan menjadi informasi.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Pada bulan kesembilan, OTIF stabil di 98% selama tiga bulan berturut-turut, dan denda keterlambatan dari jaringan ritel turun ke hampir nol. Tim distribusi Sari Rasa kini membaca satu laporan, bukan sembilan.</p>',
            'en' => '<h2>Nine hauliers, nine versions of the truth</h2>'
                .'<p>Sari Rasa did not lack trucks. What it lacked was anyone who could see the whole journey of its goods. Each haulier reported its own way, some by WhatsApp message, some in a weekly recap. When a delivery ran late, it was hard to tell whether the cause was loading at the factory, traffic on the road or a queue to unload at the store.</p>'
                .'<h2>Months 1–2: mapping 1,200 delivery points</h2>'
                .'<p>Our team visited or phoned every store to record receiving hours, road access and permitted truck size. It turned out 140 stores only accepted goods before 10:00, and 60 city-centre stores could not take even a small rigid truck. That data went into the TMS as routing rules, not as notes in a driver\'s head.</p>'
                .'<h2>Months 3–5: cross-docks and milk-run routes</h2>'
                .'<p>Goods from the West Java factory now travel FTL to Arus cross-docks in Surabaya and Denpasar. There, loads are broken down and combined with other shipments heading the same way, then delivered LTL on milk-run routes: one truck calls at several stores in a single loop. Average truck fill rose from 64% to 87%, and cost per carton fell 14%.</p>'
                .'<h2>Control tower: problems seen before the store calls</h2>'
                .'<p>Every truck carries GPS linked to our 24/7 control tower. If a truck is forecast to miss its delivery window by more than 30 minutes, the team contacts the driver and the store at once and lines up an alternative. Stores hear about it first, so a delay becomes information rather than a surprise.</p>'
                .'<h2>The outcome</h2>'
                .'<p>By month nine, OTIF had held at 98% for three months in a row, and late-delivery penalties from retail chains had fallen to almost zero. The Sari Rasa distribution team now reads one report instead of nine.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 98, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'OTIF, sebelumnya 91%', 'en' => 'OTIF, up from 91%']],
            ['value' => 1200, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'toko terlayani di Jawa dan Bali', 'en' => 'stores served across Java and Bali']],
            ['value' => 14, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'biaya angkut per karton lebih rendah', 'en' => 'lower freight cost per carton']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Dulu kami tahu ada kiriman terlambat dari telepon toko. Sekarang pusat kendali Arus yang mengabari kami lebih dulu, lengkap dengan rencana penggantinya.',
                'en' => 'We used to find out about late deliveries when a store called us. Now the Arus control tower tells us first, with a fallback plan already in place.',
            ],
            'author_name' => 'Dian Puspitasari',
            'author_role' => [
                'id' => 'Kepala Distribusi Nasional, PT Sari Rasa Pangan',
                'en' => 'Head of National Distribution, PT Sari Rasa Pangan',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Distribusi FMCG ke 1.200 Toko Jawa–Bali, OTIF 98% | Arus',
                'en' => 'Case Study: FMCG Distribution to 1,200 Java–Bali Stores at 98% OTIF',
            ],
            'description' => [
                'id' => 'Bagaimana penyatuan angkutan darat, cross-dock, rute milk-run, dan pusat kendali 24/7 menaikkan OTIF produsen makanan kemasan dari 91% ke 98%.',
                'en' => 'How consolidated road freight, cross-docking, milk-run routes and a 24/7 control tower lifted a packaged-food maker\'s OTIF from 91% to 98%.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'warehouse',
        'featured' => true,
        'client_name' => 'PT Toko Kilat Indonesia',
        'industry' => [
            'id' => 'E-commerce',
            'en' => 'E-commerce',
        ],
        'year' => 2025,
        'duration' => ['id' => '4 bulan', 'en' => '4 months'],
        'title' => [
            'id' => 'Fulfillment 25.000 pesanan per hari saat kampanye 12.12',
            'en' => 'Fulfilling 25,000 orders a day through the 12.12 campaign',
        ],
        'slug' => [
            'id' => 'fulfillment-25000-pesanan-per-hari-kampanye-12-12',
            'en' => 'fulfilment-25000-orders-a-day-12-12-campaign',
        ],
        'summary' => [
            'id' => 'Setahun sebelumnya, kampanye 12.12 meninggalkan tumpukan 40.000 pesanan yang baru terkirim tiga hari kemudian. Dengan WMS yang terhubung langsung ke sistem pesanan, penataan ulang rak, dan tenaga musiman yang dilatih lebih awal, gudang Arus di Cikarang memproses 25.000 pesanan per hari di puncak kampanye.',
            'en' => 'A year earlier, the 12.12 campaign had left a backlog of 40,000 orders that took three days to clear. With a WMS linked directly to the order system, re-slotted racking and seasonal staff trained well in advance, the Arus warehouse in Cikarang processed 25,000 orders a day at the campaign peak.',
        ],
        'challenge' => [
            'id' => '<p>Toko Kilat menjual peralatan rumah tangga dan produk kecantikan di beberapa marketplace dan situsnya sendiri. Di hari biasa, volumenya sekitar 4.000 pesanan per hari. Di kampanye 12.12, angka itu melonjak enam kali lipat dalam 72 jam.</p>'
                .'<p>Gudang internal mereka tahun sebelumnya kewalahan: pesanan diambil satu per satu, barang laris tersimpan di rak paling belakang, dan tenaga tambahan baru direkrut seminggu sebelum kampanye. Rating toko turun dan biaya kompensasi ke pelanggan membengkak.</p>',
            'en' => '<p>Toko Kilat sells homeware and beauty products on several marketplaces and its own site. On a normal day it handles about 4,000 orders. During the 12.12 campaign, that figure jumps sixfold within 72 hours.</p>'
                .'<p>The year before, its in-house warehouse was overwhelmed: orders were picked one at a time, fast sellers sat on the back racks, and extra staff were only hired a week before the campaign. Store ratings dropped and compensation payouts to customers ballooned.</p>',
        ],
        'solution' => [
            'id' => '<p>Area fulfillment khusus seluas 9.000 m² di gudang Arus Cikarang, disiapkan empat bulan sebelum kampanye.</p>'
                .'<ul>'
                .'<li>WMS (warehouse management system) Arus dihubungkan lewat API ke sistem pesanan Toko Kilat, sehingga pesanan masuk ke antrean gudang dalam hitungan menit.</li>'
                .'<li>Slotting ulang berdasarkan kecepatan jual: 300 SKU terlaris dipindah ke zona depan yang paling dekat dengan area pengemasan.</li>'
                .'<li>Wave picking dan zone picking menggantikan pengambilan satu per satu.</li>'
                .'<li>320 tenaga musiman direkrut dan dilatih dua minggu sebelum kampanye, ditambah uji beban dengan volume simulasi.</li>'
                .'</ul>',
            'en' => '<p>A dedicated 9,000 m² fulfilment area in the Arus Cikarang warehouse, set up four months before the campaign.</p>'
                .'<ul>'
                .'<li>The Arus WMS (warehouse management system) connected by API to the Toko Kilat order system, so orders reach the warehouse queue within minutes.</li>'
                .'<li>Re-slotting by sales velocity: the 300 fastest-selling SKUs moved to the front zone nearest the packing area.</li>'
                .'<li>Wave picking and zone picking in place of one-order-at-a-time picking.</li>'
                .'<li>320 seasonal staff hired and trained two weeks before the campaign, plus a load test at simulated volume.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Belajar dari 12.12 tahun sebelumnya</h2>'
                .'<p>Kami mulai dengan membaca data kampanye tahun sebelumnya baris demi baris. Pola yang terlihat jelas: 80% pesanan hanya berisi 300 SKU, tetapi SKU itu tersebar di seluruh gudang. Seorang picker bisa berjalan lebih dari 15 km per shift hanya untuk mengambil barang yang sama berulang-ulang.</p>'
                .'<h2>Bulan 1–2: integrasi WMS dan slotting ulang</h2>'
                .'<p>Integrasi API diuji dengan 50.000 pesanan uji sebelum ada satu barang pun yang pindah. Setelah itu, stok Toko Kilat dipindahkan bertahap ke gudang Arus selama tiga akhir pekan agar penjualan tidak berhenti. Barang dikelompokkan menurut kecepatan jual, bukan menurut kategori, sehingga rute picker untuk satu gelombang pesanan menjadi jauh lebih pendek.</p>'
                .'<h2>Bulan 3: tenaga musiman yang siap sebelum hari-H</h2>'
                .'<p>Tenaga musiman paling berisiko bila baru masuk di minggu kampanye. Kami merekrut 320 orang dua minggu lebih awal, melatih mereka dengan pemindai dan aturan pengemasan Toko Kilat, lalu menjalankan dua kali uji beban dengan volume 20.000 pesanan simulasi. Dari uji itu, kami menambah satu meja pengemasan untuk produk cair yang butuh bungkus ekstra.</p>'
                .'<h2>72 jam puncak</h2>'
                .'<p>Gudang beroperasi tiga shift penuh. Pesanan dikelompokkan per kurir sejak tahap pengambilan, sehingga paket langsung disortir ke truk masing-masing kurir. Pusat kendali memantau antrean setiap jam, dan bila satu zona tertinggal, picker dari zona lain dipindahkan saat itu juga.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Di hari puncak, 25.000 pesanan diproses dengan akurasi pengambilan 99,8%, dan 97% pesanan yang masuk sebelum pukul 14.00 diserahkan ke kurir pada hari yang sama. Tidak ada tumpukan pesanan yang terbawa ke hari ketiga setelah kampanye.</p>',
            'en' => '<h2>Learning from the previous 12.12</h2>'
                .'<p>We started by reading last year\'s campaign data line by line. The pattern was clear: 80% of orders contained just 300 SKUs, yet those SKUs were spread across the whole warehouse. A picker could walk more than 15 km a shift just to fetch the same items over and over.</p>'
                .'<h2>Months 1–2: WMS integration and re-slotting</h2>'
                .'<p>The API integration was tested with 50,000 test orders before a single item moved. Toko Kilat stock was then transferred to the Arus warehouse in stages over three weekends so sales never stopped. Items were grouped by sales velocity rather than category, which made the picker route for each order wave far shorter.</p>'
                .'<h2>Month 3: seasonal staff ready before the day</h2>'
                .'<p>Seasonal staff are the biggest risk when they start in campaign week. We hired 320 people two weeks early, trained them on scanners and Toko Kilat packing rules, then ran two load tests at 20,000 simulated orders. Those tests led us to add a packing station for liquid products that need extra wrapping.</p>'
                .'<h2>The 72-hour peak</h2>'
                .'<p>The warehouse ran three full shifts. Orders were grouped by courier from the picking stage, so parcels were sorted straight onto each courier\'s truck. The control tower checked the queue every hour, and whenever a zone fell behind, pickers from other zones were moved across on the spot.</p>'
                .'<h2>The outcome</h2>'
                .'<p>On peak day, 25,000 orders were processed at 99.8% picking accuracy, and 97% of orders received before 14:00 were handed to couriers the same day. No backlog carried over into the third day after the campaign.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 25000, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'pesanan per hari di puncak 12.12', 'en' => 'orders a day at the 12.12 peak']],
            ['value' => 99.8, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'akurasi pengambilan barang (picking)', 'en' => 'picking accuracy']],
            ['value' => 97, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'pesanan diserahkan ke kurir di hari yang sama', 'en' => 'of orders handed to couriers the same day']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Tahun lalu kami menghabiskan tiga hari setelah 12.12 untuk meminta maaf ke pelanggan. Tahun ini, hari setelah kampanye terasa seperti hari biasa.',
                'en' => 'Last year we spent three days after 12.12 apologising to customers. This year, the day after the campaign felt like any other day.',
            ],
            'author_name' => 'Kevin Pratama',
            'author_role' => [
                'id' => 'VP Operasional, PT Toko Kilat Indonesia',
                'en' => 'VP of Operations, PT Toko Kilat Indonesia',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Fulfillment 25.000 Pesanan per Hari saat 12.12 | Arus',
                'en' => 'Case Study: Fulfilling 25,000 Orders a Day at 12.12',
            ],
            'description' => [
                'id' => 'Bagaimana integrasi WMS, slotting ulang, wave picking, dan tenaga musiman yang dilatih lebih awal membuat e-commerce memproses 25.000 pesanan per hari saat 12.12.',
                'en' => 'How WMS integration, re-slotting, wave picking and seasonal staff trained early let an e-commerce seller process 25,000 orders a day during 12.12.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'cold-chain',
        'featured' => true,
        'client_name' => 'PT Medika Farma Utama',
        'industry' => [
            'id' => 'Farmasi',
            'en' => 'Pharmaceuticals',
        ],
        'year' => 2024,
        'duration' => ['id' => '12 bulan', 'en' => '12 months'],
        'title' => [
            'id' => 'Rantai dingin 2–8 °C ke Indonesia Timur, nol ekskursi suhu tercatat',
            'en' => 'A 2–8 °C cold chain to Eastern Indonesia with zero recorded temperature excursions',
        ],
        'slug' => [
            'id' => 'rantai-dingin-farmasi-2-8-c-indonesia-timur',
            'en' => 'pharma-cold-chain-2-8-c-eastern-indonesia',
        ],
        'summary' => [
            'id' => 'Produk biologis dan vaksin Medika Farma harus tetap di 2–8 °C dari Jakarta hingga Jayapura, melewati transit laut dan udara. Dengan kemasan tervalidasi, hub dingin di Makassar, dan data logger yang dipantau langsung, tidak ada ekskursi suhu yang tercatat sepanjang 12 bulan pertama.',
            'en' => 'Medika Farma\'s biologics and vaccines have to stay at 2–8 °C from Jakarta to Jayapura, through sea and air transit. With validated packaging, a cold hub in Makassar and live-monitored data loggers, not a single temperature excursion was recorded in the first 12 months.',
        ],
        'challenge' => [
            'id' => '<p>Medika Farma mendistribusikan vaksin, insulin, dan produk biologis ke rumah sakit dan pedagang besar farmasi di 11 kota di Sulawesi, Maluku, dan Papua. Perjalanan bisa memakan tiga sampai enam hari, dengan beberapa kali pindah moda.</p>'
                .'<p>Satu kali penyimpangan suhu (ekskursi) berarti seluruh batch harus dikarantina dan sering kali dimusnahkan. Tahun sebelumnya, nilai produk yang dimusnahkan karena suhu mencapai Rp2,4 miliar, dan sebagian besar terjadi saat barang menunggu di bandara atau pelabuhan transit.</p>',
            'en' => '<p>Medika Farma distributes vaccines, insulin and biologics to hospitals and pharmaceutical wholesalers in 11 cities across Sulawesi, Maluku and Papua. A journey can take three to six days, with several changes of mode.</p>'
                .'<p>A single temperature excursion means the whole batch has to be quarantined and is often destroyed. The previous year, product worth IDR 2.4 bn was written off because of temperature, most of it while goods waited at a transit airport or port.</p>',
        ],
        'solution' => [
            'id' => '<p>Rantai dingin yang dirancang dari titik terlemahnya, yaitu waktu tunggu di titik transit.</p>'
                .'<ul>'
                .'<li>Kemasan pasif tervalidasi yang menjaga 2–8 °C hingga 96 jam, dipilih berdasarkan profil suhu setiap rute.</li>'
                .'<li>Kontainer reefer aktif untuk muatan besar lewat laut, dengan genset cadangan di pelabuhan transit.</li>'
                .'<li>Ruang dingin di hub Arus Makassar yang sudah dipetakan suhunya (temperature mapping) sebagai titik transit dan konsolidasi.</li>'
                .'<li>Data logger real-time di setiap kiriman, terhubung ke pusat kendali dengan batas peringatan sebelum suhu keluar rentang.</li>'
                .'</ul>',
            'en' => '<p>A cold chain designed around its weakest link: waiting time at transit points.</p>'
                .'<ul>'
                .'<li>Validated passive packaging holding 2–8 °C for up to 96 hours, chosen against the temperature profile of each route.</li>'
                .'<li>Active reefer containers for large sea shipments, with backup gensets at transit ports.</li>'
                .'<li>A temperature-mapped cold room at the Arus Makassar hub serving as the transit and consolidation point.</li>'
                .'<li>Real-time data loggers on every shipment, linked to the control tower with alert thresholds set before the temperature leaves range.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Mengapa Indonesia Timur sulit</h2>'
                .'<p>Jarak bukan satu-satunya masalah. Penerbangan ke beberapa kota hanya ada dua atau tiga kali seminggu, kapal bisa tertunda karena cuaca, dan suhu siang di apron bandara bisa melewati 35 °C. Setiap jam menunggu di titik transit menggerus cadangan dingin di dalam kemasan.</p>'
                .'<h2>Kemasan tervalidasi, bukan es batu</h2>'
                .'<p>Kami bersama tim mutu Medika Farma menyusun profil suhu untuk setiap rute, lalu memilih kemasan yang sudah diuji untuk profil itu: 48 jam untuk rute udara langsung, 96 jam untuk rute dengan transit. Setiap kotak dirakit dengan prosedur tertulis, termasuk lama pengondisian gel pack, agar hasilnya sama siapa pun yang merakit.</p>'
                .'<h2>Hub Makassar sebagai titik transit</h2>'
                .'<p>Daripada membiarkan barang menunggu di bandara, kiriman ke Maluku dan Papua kini singgah di ruang dingin hub Arus Makassar. Ruang ini dipetakan suhunya di 15 titik selama 72 jam, memiliki genset cadangan, dan dikelola sesuai pedoman CDOB (Cara Distribusi Obat yang Baik). Dari sana barang dikemas ulang bila perlu dan dikirim dengan penerbangan atau kapal berikutnya.</p>'
                .'<h2>Data logger yang dibaca, bukan hanya dipasang</h2>'
                .'<p>Data logger biasa baru dibaca setelah barang tiba, ketika semuanya sudah terlambat. Logger yang kami pakai mengirim data setiap 10 menit. Bila suhu menyentuh 7 °C atau 3 °C, pusat kendali menerima peringatan dan petugas di lokasi terdekat diminta bertindak, misalnya memindahkan kotak ke ruang dingin atau mengganti gel pack.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Selama 12 bulan pertama, tidak ada ekskursi suhu yang tercatat di 2.900 kiriman. Peringatan dini muncul 41 kali, dan semuanya tertangani sebelum suhu keluar rentang. Setiap kiriman kini disertai laporan suhu lengkap untuk keperluan rilis produk oleh apoteker penanggung jawab.</p>',
            'en' => '<h2>Why Eastern Indonesia is hard</h2>'
                .'<p>Distance is not the only problem. Some cities have only two or three flights a week, ships can be delayed by weather, and daytime temperatures on an airport apron can pass 35 °C. Every hour spent waiting at a transit point eats into the cold reserve inside the packaging.</p>'
                .'<h2>Validated packaging, not ice blocks</h2>'
                .'<p>Together with the Medika Farma quality team, we built a temperature profile for each route, then chose packaging already tested against that profile: 48 hours for direct air routes, 96 hours for routes with transit. Every box is packed to a written procedure, including gel-pack conditioning time, so the result is the same whoever packs it.</p>'
                .'<h2>Makassar as the transit point</h2>'
                .'<p>Instead of leaving goods waiting at the airport, shipments to Maluku and Papua now stop at the cold room in the Arus Makassar hub. The room was mapped at 15 points over 72 hours, has a backup genset and is run to CDOB (Indonesian good distribution practice for medicines) guidelines. From there, goods are repacked if needed and sent on the next flight or sailing.</p>'
                .'<h2>Data loggers that are read, not just fitted</h2>'
                .'<p>Ordinary data loggers are only read after the goods arrive, when it is already too late. The loggers we use send data every 10 minutes. If the temperature touches 7 °C or 3 °C, the control tower is alerted and staff at the nearest location are asked to act, for example by moving the box into a cold room or swapping gel packs.</p>'
                .'<h2>The outcome</h2>'
                .'<p>In the first 12 months, no temperature excursion was recorded across 2,900 shipments. Early warnings were raised 41 times, and every one was handled before the temperature left range. Each shipment now comes with a full temperature report for product release by the responsible pharmacist.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 0, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'ekskursi suhu tercatat dalam 12 bulan', 'en' => 'temperature excursions recorded in 12 months']],
            ['value' => 2900, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'kiriman 2–8 °C ke Indonesia Timur', 'en' => '2–8 °C shipments to Eastern Indonesia']],
            ['value' => 11, 'prefix' => '', 'suffix' => ['id' => ' kota', 'en' => ' cities'], 'decimals' => 0, 'label' => ['id' => 'tujuan di Sulawesi, Maluku, dan Papua', 'en' => 'served in Sulawesi, Maluku and Papua']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Setiap kiriman datang dengan laporan suhu lengkap dari gudang kami sampai rumah sakit. Untuk pertama kalinya, saya bisa merilis produk di Jayapura tanpa ragu.',
                'en' => 'Every shipment arrives with a complete temperature record from our warehouse to the hospital. For the first time, I can release product in Jayapura without second thoughts.',
            ],
            'author_name' => 'Rini Kartikasari, Apt.',
            'author_role' => [
                'id' => 'Apoteker Penanggung Jawab, PT Medika Farma Utama',
                'en' => 'Responsible Pharmacist, PT Medika Farma Utama',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Rantai Dingin Farmasi 2–8 °C ke Indonesia Timur | Arus',
                'en' => 'Case Study: A 2–8 °C Pharma Cold Chain to Eastern Indonesia',
            ],
            'description' => [
                'id' => 'Bagaimana kemasan tervalidasi, hub dingin Makassar, dan data logger real-time menjaga vaksin dan produk biologis di 2–8 °C hingga Papua tanpa ekskursi suhu tercatat.',
                'en' => 'How validated packaging, a Makassar cold hub and real-time data loggers kept vaccines and biologics at 2–8 °C all the way to Papua with no recorded excursions.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'sea',
        'featured' => false,
        'client_name' => 'PT Baja Lestari Konstruksi',
        'industry' => [
            'id' => 'Material Bangunan',
            'en' => 'Building Materials',
        ],
        'year' => 2024,
        'duration' => ['id' => '10 bulan', 'en' => '10 months'],
        'title' => [
            'id' => 'Kargo proyek 38.000 ton ke Kalimantan dan Sulawesi, tepat mengikuti jadwal lapangan',
            'en' => '38,000 tonnes of project cargo to Kalimantan and Sulawesi, in step with the site schedule',
        ],
        'slug' => [
            'id' => 'kargo-proyek-antarpulau-kalimantan-sulawesi',
            'en' => 'inter-island-project-cargo-kalimantan-sulawesi',
        ],
        'summary' => [
            'id' => 'Baja profil sepanjang 18 m, besi beton, dan beton pracetak harus tiba di lokasi proyek yang pelabuhannya tidak punya crane. Dengan pemilihan moda per rute, lashing yang disurvei, dan jadwal yang mengikuti pasang surut, 38.000 ton material tiba tanpa satu hari kerja proyek terhenti karena material terlambat.',
            'en' => 'Steel sections up to 18 m long, rebar and precast concrete had to reach project sites served by ports with no cranes. By choosing the mode route by route, surveying every lashing plan and scheduling around the tides, 38,000 tonnes of material arrived without a single project day lost to late material.',
        ],
        'challenge' => [
            'id' => '<p>Baja Lestari memasok material untuk dua proyek sekaligus: jembatan di Kalimantan Timur dan kawasan industri di Sulawesi Tengah. Pelabuhan tujuan terdekat kecil, sebagian hanya dermaga tongkang tanpa alat bongkar, dan satu lokasi hanya bisa dicapai lewat sungai.</p>'
                .'<p>Material panjang dan berat tidak bisa masuk kontainer biasa. Kontraktor di lapangan juga tidak punya lahan untuk menimbun stok besar, sehingga material harus datang sesuai urutan pemasangan, bukan sekaligus.</p>',
            'en' => '<p>Baja Lestari was supplying two projects at once: a bridge in East Kalimantan and an industrial estate in Central Sulawesi. The nearest destination ports were small, some no more than barge landings without unloading gear, and one site could only be reached by river.</p>'
                .'<p>Long, heavy material does not fit in a standard container. The site contractors also had no room to stockpile, so material had to arrive in erection sequence rather than all at once.</p>',
        ],
        'solution' => [
            'id' => '<p>Satu rencana kargo proyek yang menggabungkan kapal, tongkang, dan truk, dikelola oleh satu tim.</p>'
                .'<ul>'
                .'<li>Survei rute dan pelabuhan sebelum kontrak: kedalaman alur, kapasitas dermaga, dan akses jalan ke lokasi.</li>'
                .'<li>Kapal kargo umum dengan crane sendiri untuk rute pelabuhan besar, tongkang LCT untuk dermaga tanpa alat bongkar dan rute sungai.</li>'
                .'<li>Flat rack untuk profil panjang, dengan rencana lashing yang diperiksa surveyor independen dan asuransi kargo per pelayaran.</li>'
                .'<li>Stockyard sementara di Balikpapan dan Palu agar material bisa dikirim ke lokasi sesuai urutan pemasangan.</li>'
                .'</ul>',
            'en' => '<p>One project cargo plan combining ships, barges and trucks, run by one team.</p>'
                .'<ul>'
                .'<li>Route and port surveys before contract: channel depth, quay capacity and road access to each site.</li>'
                .'<li>Geared general cargo vessels on routes to larger ports, LCT barges for landings without unloading gear and for the river route.</li>'
                .'<li>Flat racks for long sections, with lashing plans checked by an independent surveyor and cargo insurance per sailing.</li>'
                .'<li>Temporary stockyards in Balikpapan and Palu so material could go to site in erection sequence.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Material panjang, pelabuhan tanpa crane</h2>'
                .'<p>Kargo proyek berbeda dari kiriman rutin. Setiap rute punya batasnya sendiri: kedalaman alur, panjang dermaga, daya dukung jalan. Satu kesalahan perhitungan, misalnya tongkang yang terlalu dalam untuk sungai saat surut, bisa menahan material berhari-hari sementara puluhan pekerja di lokasi menunggu.</p>'
                .'<h2>Memilih moda per rute</h2>'
                .'<p>Untuk Sulawesi Tengah, material dikirim dengan kapal kargo umum yang membawa crane sendiri, karena dermaga tujuan cukup dalam tetapi tidak punya alat bongkar. Untuk jembatan di Kalimantan Timur, material diturunkan di Balikpapan, lalu dibawa tongkang LCT menyusuri sungai sampai titik terdekat dengan lokasi. Dua rute, dua solusi, satu jadwal induk.</p>'
                .'<h2>Muat, ikat, dan asuransi</h2>'
                .'<p>Profil baja sepanjang 18 m dimuat di flat rack dan geladak kapal dengan rencana lashing tertulis. Setiap rencana diperiksa surveyor independen sebelum kapal berangkat, dan setiap pelayaran diasuransikan dengan nilai yang tercatat. Kondisi muatan difoto saat muat dan bongkar, sehingga klaim, bila ada, bisa diselesaikan dengan bukti.</p>'
                .'<h2>Jadwal yang mengikuti pasang surut</h2>'
                .'<p>Rute sungai hanya aman dilewati tongkang bermuatan penuh saat air pasang. Tim kami menyusun jadwal keberangkatan berdasarkan tabel pasang surut dan jadwal pemasangan di lokasi, lalu memperbaruinya setiap minggu bersama kontraktor. Stockyard di Balikpapan dan Palu menjadi penyangga bila cuaca menunda pelayaran.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Dalam 10 bulan, 38.000 ton material dikirim dalam 46 pelayaran. Tidak ada hari kerja proyek yang terhenti karena material terlambat, dan klaim kerusakan muatan di bawah 0,1% dari nilai kargo.</p>',
            'en' => '<h2>Long material, ports without cranes</h2>'
                .'<p>Project cargo is not routine freight. Every route has its own limits: channel depth, quay length, road bearing capacity. One miscalculation, such as a barge drawing too much water for the river at low tide, can hold material up for days while dozens of workers on site wait.</p>'
                .'<h2>Choosing the mode route by route</h2>'
                .'<p>For Central Sulawesi, material went on geared general cargo vessels, because the destination quay was deep enough but had no unloading gear. For the East Kalimantan bridge, material was discharged in Balikpapan and then taken upriver by LCT barge to the closest point to site. Two routes, two solutions, one master schedule.</p>'
                .'<h2>Loading, lashing and insurance</h2>'
                .'<p>Steel sections up to 18 m long were loaded on flat racks and on deck with written lashing plans. Each plan was checked by an independent surveyor before sailing, and every voyage was insured at a declared value. Cargo condition was photographed at loading and discharge, so any claim could be settled on evidence.</p>'
                .'<h2>A schedule that follows the tides</h2>'
                .'<p>The river route is only safe for a fully laden barge at high water. Our team built the sailing schedule from tide tables and the site erection programme, then updated it weekly with the contractors. The Balikpapan and Palu stockyards acted as a buffer whenever weather delayed a sailing.</p>'
                .'<h2>The outcome</h2>'
                .'<p>Over 10 months, 38,000 tonnes of material moved in 46 sailings. No project working day was lost to late material, and cargo damage claims came to less than 0.1% of cargo value.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 38000, 'prefix' => '', 'suffix' => ['id' => ' ton', 'en' => ' t'], 'decimals' => 0, 'label' => ['id' => 'material proyek dikirim antarpulau', 'en' => 'of project material shipped inter-island']],
            ['value' => 46, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'pelayaran kapal dan tongkang', 'en' => 'vessel and barge sailings']],
            ['value' => 0, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'hari kerja proyek terhenti karena material terlambat', 'en' => 'project days lost to late material']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Yang kami butuhkan bukan kapal tercepat, tetapi material yang datang sesuai urutan pemasangan. Arus menyusun jadwalnya bersama kontraktor kami setiap minggu.',
                'en' => 'We did not need the fastest ship. We needed material arriving in erection order, and Arus planned that with our contractors every week.',
            ],
            'author_name' => 'Bambang Wicaksono',
            'author_role' => [
                'id' => 'Manajer Pengadaan & Logistik Proyek, PT Baja Lestari Konstruksi',
                'en' => 'Procurement & Project Logistics Manager, PT Baja Lestari Konstruksi',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Kargo Proyek 38.000 Ton ke Kalimantan & Sulawesi | Arus',
                'en' => 'Case Study: 38,000 Tonnes of Project Cargo to Kalimantan & Sulawesi',
            ],
            'description' => [
                'id' => 'Bagaimana kombinasi kapal kargo umum, tongkang LCT, lashing yang disurvei, dan jadwal pasang surut mengirim 38.000 ton material proyek antarpulau tanpa hari kerja hilang.',
                'en' => 'How geared vessels, LCT barges, surveyed lashing and tide-based scheduling moved 38,000 tonnes of project material inter-island without losing a working day.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'customs',
        'featured' => false,
        'client_name' => 'PT Elektronika Sinar Jaya',
        'industry' => [
            'id' => 'Elektronik Konsumen (Importir)',
            'en' => 'Consumer Electronics (Importer)',
        ],
        'year' => 2025,
        'duration' => ['id' => '6 bulan', 'en' => '6 months'],
        'title' => [
            'id' => 'Waktu clearance impor turun dari 6 hari ke 2,5 hari',
            'en' => 'Import clearance time cut from 6 days to 2.5',
        ],
        'slug' => [
            'id' => 'clearance-impor-elektronik-6-hari-jadi-2-5-hari',
            'en' => 'electronics-import-clearance-6-days-to-2-5-days',
        ],
        'summary' => [
            'id' => 'Importir elektronik ini rata-rata menunggu enam hari sejak kontainer dibongkar hingga barang keluar pelabuhan, dengan biaya penumpukan yang terus naik. Dengan pustaka kode HS, dokumen yang disiapkan sebelum kapal tiba, dan pemantauan izin Lartas, waktu clearance turun ke rata-rata 2,5 hari.',
            'en' => 'This electronics importer waited six days on average from container discharge to release from the port, with storage charges climbing all the while. With an HS code library, documents prepared before the vessel arrived and Lartas permit tracking, average clearance time fell to 2.5 days.',
        ],
        'challenge' => [
            'id' => '<p>Elektronika Sinar Jaya mengimpor peralatan rumah tangga dan perangkat audio dari tiga negara, sekitar 60 kontainer per bulan lewat Tanjung Priok dan Tanjung Perak. Banyak produknya terkena Lartas (larangan dan pembatasan), sehingga butuh izin dan sertifikat tambahan sebelum bisa keluar pelabuhan.</p>'
                .'<p>Dokumen dari pemasok sering datang terlambat atau tidak konsisten, klasifikasi kode HS berbeda antar pengiriman untuk barang yang sama, dan beberapa sertifikat kedaluwarsa tanpa disadari. Hasilnya, rata-rata enam hari tertahan di pelabuhan dan biaya demurrage serta penumpukan yang tidak terduga.</p>',
            'en' => '<p>Elektronika Sinar Jaya imports home appliances and audio devices from three countries, around 60 containers a month through Tanjung Priok and Tanjung Perak. Many of its products fall under Lartas (Indonesian import restrictions), so they need extra permits and certificates before they can leave the port.</p>'
                .'<p>Supplier documents often arrived late or did not match, the same product was classified under different HS codes from one shipment to the next, and some certificates expired unnoticed. The result was an average of six days held at port and unpredictable demurrage and storage charges.</p>',
        ],
        'solution' => [
            'id' => '<p>Layanan PPJK (Pengusaha Pengurusan Jasa Kepabeanan) Arus yang bekerja sebelum kapal tiba, bukan setelahnya.</p>'
                .'<ul>'
                .'<li>Pustaka kode HS untuk 860 SKU, ditinjau bersama tim kepatuhan klien, agar barang yang sama selalu diklasifikasikan sama.</li>'
                .'<li>Pre-alert dokumen dari pemasok paling lambat lima hari sebelum kapal tiba, diperiksa silang dengan packing list dan invoice.</li>'
                .'<li>PIB (Pemberitahuan Impor Barang) diajukan lebih awal sehingga proses kepabeanan bisa berjalan begitu kontainer dibongkar.</li>'
                .'<li>Pelacak izin Lartas dengan pengingat 60 hari sebelum sertifikat kedaluwarsa.</li>'
                .'</ul>',
            'en' => '<p>Arus customs brokerage (PPJK, a licensed customs broker) that does its work before the vessel arrives, not after.</p>'
                .'<ul>'
                .'<li>An HS code library for 860 SKUs, reviewed with the client compliance team, so the same item is always classified the same way.</li>'
                .'<li>Supplier document pre-alerts at least five days before arrival, cross-checked against the packing list and invoice.</li>'
                .'<li>The import declaration (PIB) lodged early so customs processing can start as soon as the container is discharged.</li>'
                .'<li>A Lartas permit tracker with reminders 60 days before any certificate expires.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Di mana enam hari itu hilang</h2>'
                .'<p>Kami memulai dengan menelusuri 120 pengiriman terakhir. Hanya sebagian kecil waktu tunggu yang disebabkan pemeriksaan fisik. Sebagian besar habis untuk hal administratif: menunggu dokumen asli, memperbaiki kode HS yang tidak konsisten, atau mengurus ulang sertifikat yang ternyata sudah kedaluwarsa.</p>'
                .'<h2>Pustaka kode HS untuk 860 SKU</h2>'
                .'<p>Tim kepabeanan kami meninjau setiap SKU, mencocokkan spesifikasi teknis dengan Buku Tarif Kepabeanan Indonesia, dan mendokumentasikan dasar klasifikasinya. Hasilnya adalah satu pustaka yang dipakai untuk setiap pengiriman. Klasifikasi yang konsisten mengurangi risiko koreksi nilai dan pemeriksaan tambahan, meski keputusan jalur tetap sepenuhnya wewenang Bea Cukai.</p>'
                .'<h2>Dokumen sebelum kapal tiba</h2>'
                .'<p>Pemasok kini mengirim salinan invoice, packing list, dan bill of lading paling lambat lima hari sebelum kapal tiba. Tim kami memeriksa kesesuaiannya, meminta koreksi bila perlu, dan menyiapkan PIB. Begitu kontainer dibongkar, dokumen sudah lengkap dan konsisten.</p>'
                .'<h2>Lartas yang dipantau tanggal kedaluwarsanya</h2>'
                .'<p>Setiap izin dan sertifikat Lartas dicatat dengan nomor, cakupan produk, dan tanggal berlakunya. Sistem mengingatkan tim klien 60 hari sebelum kedaluwarsa, cukup waktu untuk memperpanjang tanpa menahan kiriman. Dari pelabuhan, kontainer langsung diangkut truk Arus ke gudang klien.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Enam bulan setelah layanan berjalan, rata-rata waktu clearance turun dari 6 hari ke 2,5 hari, dan biaya demurrage serta penumpukan turun 64%. Tim impor klien kini merencanakan stok dengan waktu tunggu yang bisa diperkirakan.</p>',
            'en' => '<h2>Where the six days went</h2>'
                .'<p>We started by tracing the last 120 shipments. Only a small share of the waiting time was down to physical inspection. Most of it went on paperwork: waiting for original documents, fixing inconsistent HS codes, or re-applying for certificates that turned out to have expired.</p>'
                .'<h2>An HS code library for 860 SKUs</h2>'
                .'<p>Our customs team reviewed every SKU, matched its technical specification against the Indonesian customs tariff book and documented the basis for each classification. The result is one library used for every shipment. Consistent classification reduces the risk of value corrections and extra inspections, although lane decisions remain entirely with Customs.</p>'
                .'<h2>Documents before the vessel arrives</h2>'
                .'<p>Suppliers now send copies of the invoice, packing list and bill of lading at least five days before arrival. Our team checks that they match, asks for corrections where needed and prepares the PIB. By the time the container is discharged, the paperwork is complete and consistent.</p>'
                .'<h2>Lartas permits tracked by expiry date</h2>'
                .'<p>Every Lartas permit and certificate is logged with its number, product scope and validity dates. The system reminds the client team 60 days before expiry, enough time to renew without holding a shipment. From the port, containers go straight onto Arus trucks to the client warehouse.</p>'
                .'<h2>The outcome</h2>'
                .'<p>Six months into the service, average clearance time had dropped from 6 days to 2.5, and demurrage and storage charges were down 64%. The client import team now plans stock around lead times it can predict.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 2.5, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 1, 'label' => ['id' => 'rata-rata waktu clearance, sebelumnya 6 hari', 'en' => 'average clearance time, down from 6 days']],
            ['value' => 64, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'biaya demurrage dan penumpukan lebih rendah', 'en' => 'lower demurrage and storage charges']],
            ['value' => 860, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'SKU dengan klasifikasi kode HS terdokumentasi', 'en' => 'SKUs with documented HS classification']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Masalah kami ternyata bukan di pelabuhan, tetapi di dokumen yang datang terlambat. Arus membereskannya sebelum kapal bersandar.',
                'en' => 'Our problem turned out not to be the port but paperwork arriving late. Arus sorts it out before the ship berths.',
            ],
            'author_name' => 'Wilson Tjandra',
            'author_role' => [
                'id' => 'Manajer Impor & Kepatuhan, PT Elektronika Sinar Jaya',
                'en' => 'Import & Compliance Manager, PT Elektronika Sinar Jaya',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Clearance Impor Elektronik dari 6 ke 2,5 Hari | Arus',
                'en' => 'Case Study: Electronics Import Clearance Cut from 6 to 2.5 Days',
            ],
            'description' => [
                'id' => 'Bagaimana pustaka kode HS, pre-alert dokumen, PIB lebih awal, dan pemantauan izin Lartas memangkas waktu clearance impor elektronik dari 6 hari ke 2,5 hari.',
                'en' => 'How an HS code library, document pre-alerts, early PIB lodgement and Lartas permit tracking cut electronics import clearance from 6 days to 2.5.',
            ],
        ],
    ],
];
