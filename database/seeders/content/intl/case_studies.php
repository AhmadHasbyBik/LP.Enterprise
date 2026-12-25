<?php

/*
 * Konten contoh edisi internasional (Arus Logistics, Inc., Atlanta). Struktur sama dengan ../case_studies.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'freight',
        'featured' => true,
        'client_name' => 'Harvest Lane Foods',
        'industry' => ['id' => 'Makanan Kemasan', 'en' => 'Packaged Food (CPG)'],
        'year' => 2025,
        'duration' => ['id' => '9 bulan', 'en' => '9 months'],
        'title' => [
            'id' => 'Distribusi ke 1.200 toko di Tenggara dan Texas, OTIF naik dari 91% ke 98%',
            'en' => 'Delivering to 1,200 stores across the Southeast and Texas, OTIF up from 91% to 98%',
        ],
        'slug' => [
            'id' => 'distribusi-makanan-1200-toko-tenggara-texas-otif-98',
            'en' => 'food-distribution-1200-stores-southeast-texas-otif-98',
        ],
        'summary' => [
            'id' => 'Produsen makanan kemasan ini mengirim ke 1.200 toko lewat sembilan perusahaan truk berbeda, tanpa satu pun gambaran utuh. Setelah angkutan darat disatukan dalam satu kontrak, satu sistem pelacakan, dan satu manajer akun, OTIF (on time in full: tepat waktu dan lengkap) naik dari 91% ke 98% dalam sembilan bulan.',
            'en' => 'This packaged-food maker shipped to 1,200 stores through nine different carriers, with no single view of any of it. Once road freight was brought under one contract, one tracking system and one account manager, OTIF (on time in full) rose from 91% to 98% in nine months.',
        ],
        'challenge' => [
            'id' => '<p>Harvest Lane mengirim camilan dan bumbu ke 1.200 supermarket dan toko grosir di wilayah Tenggara dan Texas. Pengirimannya dibagi ke sembilan perusahaan truk regional, masing-masing dengan format laporan, tarif, dan jam kerja sendiri. Tim distribusi baru tahu ada kiriman terlambat ketika toko menelepon.</p>'
                .'<p>Akibatnya, OTIF tertahan di 91%. Hampir sepersepuluh pesanan tiba terlambat atau tidak lengkap, dan dua jaringan ritel mulai mengenakan denda keterlambatan. Biaya angkut per karton juga sulit ditekan karena banyak trailer berangkat setengah kosong.</p>',
            'en' => '<p>Harvest Lane ships snacks and seasonings to 1,200 grocery and wholesale stores across the Southeast and Texas. Deliveries were split between nine regional carriers, each with its own report format, rates and working hours. The distribution team only learned a delivery was late when a store called.</p>'
                .'<p>As a result, OTIF was stuck at 91%. Almost one order in ten arrived late or short, and two retail chains had started charging late-delivery penalties. Cost per case was hard to bring down, too, because many trailers left half empty.</p>',
        ],
        'solution' => [
            'id' => '<p>Satu kontrak angkutan darat, satu dasbor pelacakan, dan satu manajer akun untuk seluruh rute di Tenggara dan Texas.</p>'
                .'<ul>'
                .'<li>Pemetaan ulang 1.200 titik kirim, lengkap dengan jam terima barang dan batas ukuran truk di setiap toko.</li>'
                .'<li>FTL (full truckload, satu truk untuk satu pengirim) dari pabrik ke cross-dock Arus di Atlanta dan Dallas, lalu LTL (less than truckload, muatan gabungan) dengan rute milk-run ke toko.</li>'
                .'<li>Perencanaan rute di TMS (transport management system) dan bukti terima elektronik (ePOD) berfoto di setiap toko.</li>'
                .'<li>Pusat kendali 24/7 yang memantau setiap truk dan memberi peringatan sebelum jendela kirim terlewat.</li>'
                .'</ul>',
            'en' => '<p>One road freight contract, one tracking dashboard and one account manager for every lane in the Southeast and Texas.</p>'
                .'<ul>'
                .'<li>All 1,200 delivery points re-mapped, including receiving hours and truck size limits at each store.</li>'
                .'<li>FTL (full truckload, one truck for one shipper) from the plant to Arus cross-docks in Atlanta and Dallas, then LTL (less than truckload, shared loads) on milk-run routes to stores.</li>'
                .'<li>Route planning in our TMS (transport management system) and photo-based electronic proof of delivery (ePOD) at every store.</li>'
                .'<li>A 24/7 control tower watching every truck and raising an alert before a delivery window is missed.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Sembilan perusahaan truk, sembilan versi kenyataan</h2>'
                .'<p>Harvest Lane tidak kekurangan truk. Yang kurang adalah seseorang yang bisa melihat seluruh perjalanan barangnya. Setiap perusahaan truk melapor dengan caranya sendiri, ada yang lewat pesan singkat, ada yang lewat rekap mingguan. Ketika kiriman terlambat, sulit menentukan apakah penyebabnya pemuatan di pabrik, kemacetan di jalan, atau antrean bongkar di toko.</p>'
                .'<h2>Bulan 1–2: memetakan 1.200 titik kirim</h2>'
                .'<p>Tim kami mendatangi atau menelepon setiap toko untuk mencatat jam terima, akses jalan, dan ukuran truk yang diizinkan. Ternyata 140 toko hanya menerima barang sebelum pukul 10.00, dan 60 toko di pusat kota tidak bisa dimasuki trailer 53 kaki. Data itu masuk ke TMS sebagai aturan rute, bukan sebagai catatan di kepala sopir.</p>'
                .'<h2>Bulan 3–5: cross-dock dan rute milk-run</h2>'
                .'<p>Barang dari pabrik di Alabama kini dikirim FTL ke cross-dock Arus di Atlanta dan Dallas. Di sana muatan dipecah dan digabung dengan kiriman lain yang searah, lalu diantar LTL dengan rute milk-run: satu truk mampir ke beberapa toko dalam satu putaran. Rata-rata keterisian trailer naik dari 64% ke 87%, dan biaya angkut per karton turun 14%.</p>'
                .'<h2>Pusat kendali: masalah terlihat sebelum toko menelepon</h2>'
                .'<p>Setiap truk dilengkapi GPS yang terhubung ke pusat kendali 24/7 kami. Jika sebuah truk diperkirakan melewati jendela kirim lebih dari 30 menit, tim langsung menghubungi sopir dan toko, lalu menyiapkan alternatif. Toko mendapat kabar lebih dulu, sehingga keterlambatan berubah menjadi informasi, bukan kejutan.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Pada bulan kesembilan, OTIF bertahan di 98% selama tiga bulan berturut-turut, dan denda keterlambatan dari jaringan ritel turun hampir ke nol. Tim distribusi Harvest Lane kini membaca satu laporan, bukan sembilan.</p>',
            'en' => '<h2>Nine carriers, nine versions of the truth</h2>'
                .'<p>Harvest Lane did not lack trucks. What it lacked was anyone who could see the whole journey of its goods. Each carrier reported its own way, some by text message, some in a weekly recap. When a delivery ran late, it was hard to tell whether the cause was loading at the plant, traffic on the road or a queue to unload at the store.</p>'
                .'<h2>Months 1–2: mapping 1,200 delivery points</h2>'
                .'<p>Our team visited or called every store to record receiving hours, road access and permitted truck size. It turned out 140 stores only accepted goods before 10:00 AM, and 60 downtown stores could not take a 53-foot trailer. That data went into the TMS as routing rules, not as notes in a driver\'s head.</p>'
                .'<h2>Months 3–5: cross-docks and milk-run routes</h2>'
                .'<p>Goods from the Alabama plant now travel FTL to Arus cross-docks in Atlanta and Dallas. There, loads are broken down and combined with other shipments heading the same way, then delivered LTL on milk-run routes: one truck calls at several stores in a single loop. Average trailer fill rose from 64% to 87%, and freight cost per case fell 14%.</p>'
                .'<h2>Control tower: problems seen before the store calls</h2>'
                .'<p>Every truck carries GPS linked to our 24/7 control tower. If a truck is forecast to miss its delivery window by more than 30 minutes, the team contacts the driver and the store at once and lines up an alternative. Stores hear about it first, so a delay becomes information rather than a surprise.</p>'
                .'<h2>The outcome</h2>'
                .'<p>By month nine, OTIF had held at 98% for three months in a row, and late-delivery penalties from retail chains had fallen to almost zero. The Harvest Lane distribution team now reads one report instead of nine.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 98,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => ['id' => 'OTIF, sebelumnya 91%', 'en' => 'OTIF, up from 91%'],
            ],
            [
                'value' => 1200,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'toko terlayani di Tenggara dan Texas', 'en' => 'stores served in the Southeast and Texas'],
            ],
            [
                'value' => 14,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => ['id' => 'biaya angkut per karton lebih rendah', 'en' => 'lower freight cost per case'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Dulu kami tahu ada kiriman terlambat dari telepon toko. Sekarang pusat kendali Arus yang mengabari kami lebih dulu, lengkap dengan rencana penggantinya.',
                'en' => 'We used to find out about late deliveries when a store called us. Now the Arus control tower tells us first, with a fallback plan already in place.',
            ],
            'author_name' => 'Dana Prescott',
            'author_role' => ['id' => 'VP Distribusi, Harvest Lane Foods', 'en' => 'VP of Distribution, Harvest Lane Foods'],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Distribusi Makanan ke 1.200 Toko dengan OTIF 98%',
                'en' => 'Case Study: Food Distribution to 1,200 Stores at 98% OTIF',
            ],
            'description' => [
                'id' => 'Bagaimana konsolidasi angkutan darat, cross-dock, rute milk-run, dan pusat kendali 24/7 menaikkan OTIF produsen makanan kemasan dari 91% ke 98%.',
                'en' => 'How consolidated road freight, cross-docking, milk-run routes and a 24/7 control tower lifted a packaged-food maker\'s OTIF from 91% to 98%.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'warehouse',
        'featured' => true,
        'client_name' => 'Quickshelf Commerce',
        'industry' => ['id' => 'E-commerce', 'en' => 'E-commerce'],
        'year' => 2025,
        'duration' => ['id' => '4 bulan', 'en' => '4 months'],
        'title' => [
            'id' => 'Memproses 25.000 pesanan per hari selama Cyber Week',
            'en' => 'Fulfilling 25,000 orders a day through Cyber Week',
        ],
        'slug' => ['id' => 'fulfillment-25000-pesanan-per-hari-cyber-week', 'en' => 'fulfillment-25000-orders-a-day-cyber-week'],
        'summary' => [
            'id' => 'Setahun sebelumnya, Cyber Week meninggalkan tumpukan 40.000 pesanan yang butuh tiga hari untuk diselesaikan. Dengan WMS yang terhubung langsung ke sistem pesanan, penataan ulang rak, dan staf musiman yang dilatih jauh hari, gudang Arus di Savannah memproses 25.000 pesanan per hari di puncak musim.',
            'en' => 'A year earlier, Cyber Week had left a backlog of 40,000 orders that took three days to clear. With a WMS linked directly to the order system, re-slotted racking and seasonal staff trained well in advance, the Arus warehouse in Savannah processed 25,000 orders a day at the seasonal peak.',
        ],
        'challenge' => [
            'id' => '<p>Quickshelf menjual perlengkapan rumah dan produk kecantikan di beberapa marketplace dan situsnya sendiri. Di hari biasa, ia menangani sekitar 4.000 pesanan. Sejak Black Friday, angka itu melonjak enam kali lipat dalam 72 jam.</p>'
                .'<p>Tahun sebelumnya, gudang internalnya kewalahan: pesanan diambil satu per satu, barang terlaris ada di rak paling belakang, dan staf tambahan baru direkrut seminggu sebelum puncak. Rating toko turun dan pengembalian dana ke pelanggan membengkak.</p>',
            'en' => '<p>Quickshelf sells homeware and beauty products on several marketplaces and its own site. On a normal day it handles about 4,000 orders. From Black Friday, that figure jumps sixfold within 72 hours.</p>'
                .'<p>The year before, its in-house warehouse was overwhelmed: orders were picked one at a time, fast sellers sat on the back racks, and extra staff were only hired a week before the peak. Store ratings dropped and refunds to customers ballooned.</p>',
        ],
        'solution' => [
            'id' => '<p>Area fulfillment khusus seluas 90.000 kaki persegi di gudang Arus Savannah, disiapkan empat bulan sebelum puncak musim.</p>'
                .'<ul>'
                .'<li>WMS (warehouse management system) Arus terhubung lewat API ke sistem pesanan Quickshelf, sehingga pesanan masuk ke antrean gudang dalam hitungan menit.</li>'
                .'<li>Penataan ulang rak berdasarkan kecepatan penjualan: 300 SKU terlaris dipindah ke zona depan yang paling dekat dengan area pengemasan.</li>'
                .'<li>Wave picking dan zone picking menggantikan pengambilan pesanan satu per satu.</li>'
                .'<li>320 staf musiman direkrut dan dilatih dua minggu sebelum Black Friday, ditambah uji beban dengan volume simulasi.</li>'
                .'</ul>',
            'en' => '<p>A dedicated 90,000 sq ft fulfillment area in the Arus Savannah warehouse, set up four months before the peak.</p>'
                .'<ul>'
                .'<li>The Arus WMS (warehouse management system) connected by API to the Quickshelf order system, so orders reach the warehouse queue within minutes.</li>'
                .'<li>Re-slotting by sales velocity: the 300 fastest-selling SKUs moved to the front zone nearest the packing area.</li>'
                .'<li>Wave picking and zone picking in place of one-order-at-a-time picking.</li>'
                .'<li>320 seasonal staff hired and trained two weeks before Black Friday, plus a load test at simulated volume.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Belajar dari Cyber Week sebelumnya</h2>'
                .'<p>Kami mulai dengan membaca data puncak musim tahun lalu baris demi baris. Polanya jelas: 80% pesanan hanya berisi 300 SKU, tetapi SKU itu tersebar di seluruh gudang. Seorang picker bisa berjalan lebih dari sembilan mil dalam satu shift hanya untuk mengambil barang yang sama berulang kali.</p>'
                .'<h2>Bulan 1–2: integrasi WMS dan penataan ulang rak</h2>'
                .'<p>Integrasi API diuji dengan 50.000 pesanan uji sebelum satu barang pun dipindahkan. Stok Quickshelf kemudian dipindahkan ke gudang Arus secara bertahap selama tiga akhir pekan agar penjualan tidak berhenti. Barang dikelompokkan berdasarkan kecepatan jual, bukan kategori, sehingga rute picker untuk setiap gelombang pesanan jauh lebih pendek.</p>'
                .'<h2>Bulan 3: staf musiman siap sebelum hari-H</h2>'
                .'<p>Staf musiman adalah risiko terbesar bila baru mulai bekerja di minggu puncak. Kami merekrut 320 orang dua minggu lebih awal, melatih mereka memakai pemindai dan aturan kemasan Quickshelf, lalu menjalankan dua uji beban dengan 20.000 pesanan simulasi. Dari uji itu kami menambah satu stasiun pengemasan untuk produk cair yang butuh pembungkus ekstra.</p>'
                .'<h2>72 jam puncak</h2>'
                .'<p>Gudang berjalan tiga shift penuh. Pesanan dikelompokkan per kurir sejak tahap picking, sehingga paket langsung disortir ke truk kurir masing-masing. Pusat kendali memeriksa antrean setiap jam, dan bila ada zona yang tertinggal, picker dari zona lain langsung dipindahkan saat itu juga.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Di hari puncak, 25.000 pesanan diproses dengan akurasi picking 99,8%, dan 97% pesanan yang masuk sebelum pukul 14.00 diserahkan ke kurir di hari yang sama. Tidak ada tumpukan yang terbawa ke hari ketiga setelah Cyber Monday.</p>',
            'en' => '<h2>Learning from the previous Cyber Week</h2>'
                .'<p>We started by reading last year\'s peak data line by line. The pattern was clear: 80% of orders contained just 300 SKUs, yet those SKUs were spread across the whole warehouse. A picker could walk more than nine miles a shift just to fetch the same items over and over.</p>'
                .'<h2>Months 1–2: WMS integration and re-slotting</h2>'
                .'<p>The API integration was tested with 50,000 test orders before a single item moved. Quickshelf stock was then transferred to the Arus warehouse in stages over three weekends so sales never stopped. Items were grouped by sales velocity rather than category, which made the picker route for each order wave far shorter.</p>'
                .'<h2>Month 3: seasonal staff ready before the day</h2>'
                .'<p>Seasonal staff are the biggest risk when they start in peak week. We hired 320 people two weeks early, trained them on scanners and Quickshelf packing rules, then ran two load tests at 20,000 simulated orders. Those tests led us to add a packing station for liquid products that need extra wrapping.</p>'
                .'<h2>The 72-hour peak</h2>'
                .'<p>The warehouse ran three full shifts. Orders were grouped by parcel carrier from the picking stage, so packages were sorted straight onto each carrier\'s truck. The control tower checked the queue every hour, and whenever a zone fell behind, pickers from other zones were moved across on the spot.</p>'
                .'<h2>The outcome</h2>'
                .'<p>On peak day, 25,000 orders were processed at 99.8% picking accuracy, and 97% of orders received before 2:00 PM were handed to carriers the same day. No backlog carried over into the third day after Cyber Monday.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 25000,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'pesanan per hari di puncak Cyber Week', 'en' => 'orders a day at the Cyber Week peak'],
            ],
            [
                'value' => 99.8,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 1,
                'label' => ['id' => 'akurasi pengambilan barang (picking)', 'en' => 'picking accuracy'],
            ],
            [
                'value' => 97,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => ['id' => 'pesanan diserahkan ke kurir di hari yang sama', 'en' => 'of orders handed to carriers the same day'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Tahun lalu kami tiga hari meminta maaf ke pelanggan setelah Cyber Monday. Tahun ini, keesokan harinya terasa seperti hari biasa.',
                'en' => 'Last year we spent three days after Cyber Monday apologizing to customers. This year, the day after felt like any other day.',
            ],
            'author_name' => 'Kevin Marsh',
            'author_role' => ['id' => 'VP Operasi, Quickshelf Commerce', 'en' => 'VP of Operations, Quickshelf Commerce'],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: 25.000 Pesanan per Hari di Cyber Week',
                'en' => 'Case Study: 25,000 Orders a Day in Cyber Week',
            ],
            'description' => [
                'id' => 'Bagaimana integrasi WMS, penataan ulang rak, wave picking, dan staf musiman yang dilatih lebih awal membuat toko daring memproses 25.000 pesanan per hari.',
                'en' => 'How WMS integration, re-slotting, wave picking and seasonal staff trained early let an e-commerce seller process 25,000 orders a day during Cyber Week.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'cold-chain',
        'featured' => true,
        'client_name' => 'Corvane Pharma',
        'industry' => ['id' => 'Farmasi', 'en' => 'Pharmaceuticals'],
        'year' => 2024,
        'duration' => ['id' => '12 bulan', 'en' => '12 months'],
        'title' => [
            'id' => 'Rantai dingin 2–8 °C ke Mountain West tanpa satu pun ekskursi suhu tercatat',
            'en' => 'A 2–8 °C cold chain to the Mountain West with zero recorded temperature excursions',
        ],
        'slug' => ['id' => 'rantai-dingin-farmasi-2-8-c-mountain-west', 'en' => 'pharma-cold-chain-2-8-c-mountain-west'],
        'summary' => [
            'id' => 'Produk biologis dan vaksin Corvane harus tetap di 2–8 °C dari Atlanta hingga Montana, melewati transit darat dan udara. Dengan kemasan tervalidasi, hub dingin di Dallas, dan data logger yang dipantau langsung, tidak satu pun ekskursi suhu tercatat dalam 12 bulan pertama.',
            'en' => 'Corvane\'s biologics and vaccines have to stay at 2–8 °C from Atlanta to Montana, through road and air transit. With validated packaging, a cold hub in Dallas and live-monitored data loggers, not a single temperature excursion was recorded in the first 12 months.',
        ],
        'challenge' => [
            'id' => '<p>Corvane mendistribusikan vaksin, insulin, dan produk biologis ke rumah sakit dan apotek di 11 kota di Montana, Idaho, dan Wyoming. Satu perjalanan bisa memakan dua sampai empat hari, dengan beberapa kali pergantian moda.</p>'
                .'<p>Satu ekskursi suhu berarti seluruh batch harus dikarantina dan sering kali dimusnahkan. Tahun sebelumnya, produk senilai $480.000 dihapusbukukan karena suhu, sebagian besar saat barang menunggu di bandara atau terminal transit.</p>',
            'en' => '<p>Corvane distributes vaccines, insulin and biologics to hospitals and pharmacies in 11 cities across Montana, Idaho and Wyoming. A journey can take two to four days, with several changes of mode.</p>'
                .'<p>A single temperature excursion means the whole batch has to be quarantined and is often destroyed. The previous year, product worth $480,000 was written off because of temperature, most of it while goods waited at a transit airport or terminal.</p>',
        ],
        'solution' => [
            'id' => '<p>Rantai dingin yang dirancang dari titik terlemahnya: waktu tunggu di titik transit.</p>'
                .'<ul>'
                .'<li>Kemasan pasif tervalidasi yang menjaga 2–8 °C hingga 96 jam, dipilih sesuai profil suhu setiap rute.</li>'
                .'<li>Trailer reefer aktif untuk kiriman darat bervolume besar, dengan unit pendingin cadangan di terminal transit.</li>'
                .'<li>Ruang dingin dengan pemetaan suhu di hub Arus Dallas sebagai titik transit dan konsolidasi.</li>'
                .'<li>Data logger real-time di setiap kiriman, terhubung ke pusat kendali dengan ambang peringatan sebelum suhu keluar rentang.</li>'
                .'</ul>',
            'en' => '<p>A cold chain designed around its weakest link: waiting time at transit points.</p>'
                .'<ul>'
                .'<li>Validated passive packaging holding 2–8 °C for up to 96 hours, chosen against the temperature profile of each route.</li>'
                .'<li>Active reefer trailers for large road shipments, with backup refrigeration units at transit terminals.</li>'
                .'<li>A temperature-mapped cold room at the Arus Dallas hub serving as the transit and consolidation point.</li>'
                .'<li>Real-time data loggers on every shipment, linked to the control tower with alert thresholds set before the temperature leaves range.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Mengapa Mountain West sulit</h2>'
                .'<p>Jarak bukan satu-satunya masalah. Beberapa kota hanya punya dua atau tiga penerbangan kargo per hari, salju bisa menutup jalan pegunungan, dan suhu di apron bandara bisa melewati 100 °F di musim panas atau turun di bawah 0 °F di musim dingin. Setiap jam menunggu di titik transit menggerus cadangan suhu di dalam kemasan.</p>'
                .'<h2>Kemasan tervalidasi, bukan es batu</h2>'
                .'<p>Bersama tim mutu Corvane, kami menyusun profil suhu musim panas dan musim dingin untuk setiap rute, lalu memilih kemasan yang sudah diuji terhadap profil itu: 48 jam untuk rute udara langsung, 96 jam untuk rute dengan transit. Setiap kotak dikemas sesuai prosedur tertulis, termasuk waktu pengondisian gel pack, sehingga hasilnya sama siapa pun yang mengemas.</p>'
                .'<h2>Dallas sebagai titik transit</h2>'
                .'<p>Alih-alih membiarkan barang menunggu di bandara, kiriman ke Montana, Idaho, dan Wyoming kini singgah di ruang dingin hub Arus Dallas. Ruang itu dipetakan di 15 titik selama 72 jam, punya genset cadangan, dan dijalankan sesuai pedoman GDP (good distribution practice, cara distribusi obat yang baik). Dari sana, barang dikemas ulang bila perlu dan diteruskan dengan penerbangan atau truk reefer berikutnya.</p>'
                .'<h2>Data logger yang dibaca, bukan sekadar dipasang</h2>'
                .'<p>Data logger biasa baru dibaca setelah barang tiba, saat semuanya sudah terlambat. Logger yang kami pakai mengirim data setiap lima menit. Bila suhu menyentuh 7 °C atau 3 °C, pusat kendali mendapat peringatan dan petugas di lokasi terdekat diminta bertindak, misalnya memindahkan kotak ke ruang dingin atau mengganti gel pack.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Dalam 12 bulan pertama, tidak ada ekskursi suhu yang tercatat di 2.900 kiriman. Peringatan dini muncul 41 kali, dan semuanya ditangani sebelum suhu keluar rentang. Setiap kiriman kini disertai laporan suhu lengkap untuk pelepasan produk oleh tim mutu.</p>',
            'en' => '<h2>Why the Mountain West is hard</h2>'
                .'<p>Distance is not the only problem. Some cities have only two or three cargo flights a day, snow can close mountain passes, and temperatures on an airport apron can pass 100 °F in summer or drop below 0 °F in winter. Every hour spent waiting at a transit point eats into the thermal reserve inside the packaging.</p>'
                .'<h2>Validated packaging, not ice blocks</h2>'
                .'<p>Together with the Corvane quality team, we built summer and winter temperature profiles for each route, then chose packaging already tested against them: 48 hours for direct air routes, 96 hours for routes with transit. Every box is packed to a written procedure, including gel-pack conditioning time, so the result is the same whoever packs it.</p>'
                .'<h2>Dallas as the transit point</h2>'
                .'<p>Instead of leaving goods waiting at the airport, shipments to Montana, Idaho and Wyoming now stop at the cold room in the Arus Dallas hub. The room was mapped at 15 points over 72 hours, has a backup generator and is run to GDP (good distribution practice) guidelines. From there, goods are repacked if needed and sent on the next flight or reefer truck.</p>'
                .'<h2>Data loggers that are read, not just fitted</h2>'
                .'<p>Ordinary data loggers are only read after the goods arrive, when it is already too late. The loggers we use send data every five minutes. If the temperature touches 7 °C or 3 °C, the control tower is alerted and staff at the nearest location are asked to act, for example by moving the box into a cold room or swapping gel packs.</p>'
                .'<h2>The outcome</h2>'
                .'<p>In the first 12 months, no temperature excursion was recorded across 2,900 shipments. Early warnings were raised 41 times, and every one was handled before the temperature left range. Each shipment now comes with a full temperature report for product release by the quality team.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 0,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'ekskursi suhu tercatat dalam 12 bulan', 'en' => 'temperature excursions recorded in 12 months'],
            ],
            [
                'value' => 2900,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'kiriman 2–8 °C ke Mountain West', 'en' => '2–8 °C shipments to the Mountain West'],
            ],
            [
                'value' => 11,
                'prefix' => '',
                'suffix' => ['id' => ' kota', 'en' => ' cities'],
                'decimals' => 0,
                'label' => ['id' => 'tujuan di Montana, Idaho, dan Wyoming', 'en' => 'served in Montana, Idaho and Wyoming'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Setiap kiriman tiba dengan catatan suhu lengkap dari gudang kami hingga rumah sakit. Untuk pertama kalinya, saya bisa melepas produk di Montana tanpa ragu.',
                'en' => 'Every shipment arrives with a complete temperature record from our warehouse to the hospital. For the first time, I can release product in Montana without second thoughts.',
            ],
            'author_name' => 'Laura Kim, PharmD',
            'author_role' => ['id' => 'Direktur Mutu, Corvane Pharma', 'en' => 'Director of Quality, Corvane Pharma'],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Rantai Dingin Farmasi 2–8 °C ke Mountain West',
                'en' => 'Case Study: A 2–8 °C Pharma Cold Chain to the Mountain West',
            ],
            'description' => [
                'id' => 'Bagaimana kemasan tervalidasi, hub dingin Dallas, dan data logger real-time menjaga vaksin dan produk biologis di 2–8 °C hingga Montana tanpa ekskursi tercatat.',
                'en' => 'How validated packaging, a Dallas cold hub and real-time data loggers kept vaccines and biologics at 2–8 °C all the way to Montana with no recorded excursions.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'sea',
        'featured' => false,
        'client_name' => 'Ironcrest Building Supply',
        'industry' => ['id' => 'Material Bangunan', 'en' => 'Building Materials'],
        'year' => 2024,
        'duration' => ['id' => '10 bulan', 'en' => '10 months'],
        'title' => [
            'id' => '38.000 ton kargo proyek ke Puerto Riko dan pesisir Georgia, sesuai jadwal lokasi',
            'en' => '38,000 tons of project cargo to Puerto Rico and coastal Georgia, in step with the site schedule',
        ],
        'slug' => ['id' => 'kargo-proyek-puerto-riko-pesisir-georgia', 'en' => 'project-cargo-puerto-rico-coastal-georgia'],
        'summary' => [
            'id' => 'Profil baja hingga 60 kaki, besi beton, dan beton pracetak harus sampai ke lokasi proyek yang dilayani dermaga tanpa derek. Dengan memilih moda per rute, memeriksa setiap rencana lashing, dan menjadwalkan sesuai pasang surut, 38.000 ton material tiba tanpa satu hari proyek pun hilang karena material terlambat.',
            'en' => 'Steel sections up to 60 feet long, rebar and precast concrete had to reach project sites served by docks with no cranes. By choosing the mode route by route, surveying every lashing plan and scheduling around the tides, 38,000 tons of material arrived without a single project day lost to late material.',
        ],
        'challenge' => [
            'id' => '<p>Ironcrest memasok dua proyek sekaligus: sebuah jembatan di pesisir Georgia dan sebuah kawasan industri di Puerto Riko bagian selatan. Dermaga terdekat berukuran kecil, sebagian hanya tempat sandar tongkang tanpa alat bongkar, dan salah satu lokasi hanya bisa dicapai lewat sungai.</p>'
                .'<p>Material panjang dan berat tidak muat di kontainer standar. Kontraktor di lokasi juga tidak punya ruang penumpukan, sehingga material harus tiba sesuai urutan pemasangan, bukan sekaligus.</p>',
            'en' => '<p>Ironcrest was supplying two projects at once: a bridge in coastal Georgia and an industrial park in southern Puerto Rico. The nearest docks were small, some no more than barge landings without unloading gear, and one site could only be reached by river.</p>'
                .'<p>Long, heavy material does not fit in a standard container. The site contractors also had no room to stockpile, so material had to arrive in erection sequence rather than all at once.</p>',
        ],
        'solution' => [
            'id' => '<p>Satu rencana kargo proyek yang menggabungkan kapal, tongkang, dan truk, dijalankan satu tim.</p>'
                .'<ul>'
                .'<li>Survei rute dan pelabuhan sebelum kontrak: kedalaman alur, kapasitas dermaga, dan akses jalan ke setiap lokasi.</li>'
                .'<li>Kapal breakbulk berderek sendiri untuk rute Puerto Riko, tongkang dek untuk tempat sandar tanpa alat bongkar dan rute sungai.</li>'
                .'<li>Flat rack untuk profil panjang, dengan rencana lashing yang diperiksa surveyor independen dan asuransi kargo per pelayaran.</li>'
                .'<li>Lapangan penumpukan sementara di Savannah dan Ponce agar material masuk ke lokasi sesuai urutan pemasangan.</li>'
                .'</ul>',
            'en' => '<p>One project cargo plan combining ships, barges and trucks, run by one team.</p>'
                .'<ul>'
                .'<li>Route and port surveys before contract: channel depth, dock capacity and road access to each site.</li>'
                .'<li>Geared breakbulk vessels on the Puerto Rico route, deck barges for landings without unloading gear and for the river route.</li>'
                .'<li>Flat racks for long sections, with lashing plans checked by an independent surveyor and cargo insurance per sailing.</li>'
                .'<li>Temporary laydown yards in Savannah and Ponce so material could go to site in erection sequence.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Material panjang, dermaga tanpa derek</h2>'
                .'<p>Kargo proyek bukan pengiriman rutin. Setiap rute punya batasannya sendiri: kedalaman alur, panjang dermaga, daya dukung jalan. Satu salah hitung, misalnya tongkang yang terlalu dalam untuk sungai saat surut, bisa menahan material berhari-hari sementara puluhan pekerja di lokasi menunggu.</p>'
                .'<h2>Memilih moda per rute</h2>'
                .'<p>Untuk Puerto Riko, material diangkut kapal breakbulk berbendera Amerika yang memiliki derek sendiri, karena dermaga tujuan cukup dalam tetapi tanpa alat bongkar. Untuk jembatan di pesisir Georgia, material dikumpulkan di Savannah lalu dibawa ke hulu dengan tongkang dek sampai titik terdekat ke lokasi. Dua rute, dua solusi, satu jadwal induk.</p>'
                .'<h2>Pemuatan, lashing, dan asuransi</h2>'
                .'<p>Profil baja hingga 60 kaki dimuat di flat rack dan di atas dek dengan rencana lashing tertulis. Setiap rencana diperiksa surveyor independen sebelum berlayar, dan setiap pelayaran diasuransikan sesuai nilai yang dideklarasikan. Kondisi kargo difoto saat muat dan bongkar, sehingga klaim bisa diselesaikan berdasarkan bukti.</p>'
                .'<h2>Jadwal yang mengikuti pasang surut</h2>'
                .'<p>Rute sungai hanya aman untuk tongkang bermuatan penuh saat air pasang. Tim kami menyusun jadwal pelayaran dari tabel pasang surut dan jadwal pemasangan di lokasi, lalu memperbaruinya setiap minggu bersama kontraktor. Lapangan penumpukan di Savannah dan Ponce menjadi penyangga saat cuaca menunda pelayaran.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Dalam 10 bulan, 38.000 ton material bergerak dalam 46 pelayaran. Tidak ada hari kerja proyek yang hilang karena material terlambat, dan klaim kerusakan kargo di bawah 0,1% dari nilai barang.</p>',
            'en' => '<h2>Long material, docks without cranes</h2>'
                .'<p>Project cargo is not routine freight. Every route has its own limits: channel depth, dock length, road bearing capacity. One miscalculation, such as a barge drawing too much water for the river at low tide, can hold material up for days while dozens of workers on site wait.</p>'
                .'<h2>Choosing the mode route by route</h2>'
                .'<p>For Puerto Rico, material went on US-flag breakbulk vessels with their own cranes, because the destination dock was deep enough but had no unloading gear. For the bridge in coastal Georgia, material was staged in Savannah and then taken upriver by deck barge to the closest point to site. Two routes, two solutions, one master schedule.</p>'
                .'<h2>Loading, lashing and insurance</h2>'
                .'<p>Steel sections up to 60 feet long were loaded on flat racks and on deck with written lashing plans. Each plan was checked by an independent surveyor before sailing, and every voyage was insured at a declared value. Cargo condition was photographed at loading and discharge, so any claim could be settled on evidence.</p>'
                .'<h2>A schedule that follows the tides</h2>'
                .'<p>The river route is only safe for a fully laden barge at high water. Our team built the sailing schedule from tide tables and the site erection program, then updated it weekly with the contractors. The Savannah and Ponce laydown yards acted as a buffer whenever weather delayed a sailing.</p>'
                .'<h2>The outcome</h2>'
                .'<p>Over 10 months, 38,000 tons of material moved in 46 sailings. No project working day was lost to late material, and cargo damage claims came to less than 0.1% of cargo value.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 38000,
                'prefix' => '',
                'suffix' => ['id' => ' ton', 'en' => ' tons'],
                'decimals' => 0,
                'label' => ['id' => 'material proyek dikirim lewat laut dan sungai', 'en' => 'of project material shipped by sea and river'],
            ],
            [
                'value' => 46,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'pelayaran kapal dan tongkang', 'en' => 'vessel and barge sailings'],
            ],
            [
                'value' => 0,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'hari kerja proyek terhenti karena material terlambat', 'en' => 'project days lost to late material'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Yang kami butuhkan bukan kapal tercepat, tetapi material yang datang sesuai urutan pemasangan. Arus menyusun jadwalnya bersama kontraktor kami setiap minggu.',
                'en' => 'We did not need the fastest ship. We needed material arriving in erection order, and Arus planned that with our contractors every week.',
            ],
            'author_name' => 'Bryan Kowalski',
            'author_role' => [
                'id' => 'Manajer Pengadaan & Logistik Proyek, Ironcrest Building Supply',
                'en' => 'Procurement & Project Logistics Manager, Ironcrest Building Supply',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: 38.000 Ton Kargo Proyek ke Puerto Riko dan Georgia',
                'en' => 'Case Study: 38,000 Tons of Project Cargo to Puerto Rico and Georgia',
            ],
            'description' => [
                'id' => 'Bagaimana kapal berderek, tongkang dek, lashing yang diperiksa, dan jadwal pasang surut memindahkan 38.000 ton material proyek tanpa kehilangan satu hari kerja.',
                'en' => 'How geared vessels, deck barges, surveyed lashing and tide-based scheduling moved 38,000 tons of project material without losing a working day.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'customs',
        'featured' => false,
        'client_name' => 'Lumora Electronics',
        'industry' => ['id' => 'Elektronik Konsumen (Importir)', 'en' => 'Consumer Electronics (Importer)'],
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
            'id' => 'Importir elektronik ini rata-rata menunggu enam hari sejak kontainer dibongkar hingga keluar pelabuhan, dan biaya penumpukan terus berjalan. Dengan pustaka kode HTS, dokumen yang siap sebelum kapal tiba, dan pelacakan sertifikat produk, rata-rata waktu clearance turun menjadi 2,5 hari.',
            'en' => 'This electronics importer waited six days on average from container discharge to release from the port, with storage charges climbing all the while. With an HTS code library, documents prepared before the vessel arrived and product certificate tracking, average clearance time fell to 2.5 days.',
        ],
        'challenge' => [
            'id' => '<p>Lumora mengimpor peralatan rumah tangga dan perangkat audio dari tiga negara, sekitar 60 kontainer per bulan lewat Los Angeles dan Savannah. Banyak produknya tunduk pada persyaratan instansi untuk keselamatan, frekuensi radio, atau efisiensi energi, sehingga data dan sertifikat yang tepat harus siap sebelum diajukan.</p>'
                .'<p>Dokumen pemasok sering datang terlambat atau tidak cocok, produk yang sama diklasifikasikan dengan kode tarif berbeda antar-kiriman, dan sebagian sertifikat kedaluwarsa tanpa disadari. Hasilnya, rata-rata enam hari tertahan di pelabuhan serta biaya demurrage dan penumpukan yang sulit diprediksi.</p>',
            'en' => '<p>Lumora imports home appliances and audio devices from three countries, around 60 containers a month through Los Angeles and Savannah. Many of its products fall under agency requirements for safety, radio frequency or energy efficiency, so the right data and certificates have to be ready before filing.</p>'
                .'<p>Supplier documents often arrived late or did not match, the same product was classified under different tariff codes from one shipment to the next, and some certificates expired unnoticed. The result was an average of six days held at port and unpredictable demurrage and storage charges.</p>',
        ],
        'solution' => [
            'id' => '<p>Jasa broker kepabeanan berlisensi Arus yang bekerja sebelum kapal tiba, bukan sesudahnya.</p>'
                .'<ul>'
                .'<li>Pustaka kode HTS untuk 860 SKU yang ditinjau bersama tim kepatuhan klien, sehingga barang yang sama selalu diklasifikasikan dengan cara yang sama.</li>'
                .'<li>Pra-pemberitahuan dokumen pemasok minimal lima hari sebelum kedatangan, dicocokkan silang dengan packing list dan invoice.</li>'
                .'<li>Dokumen impor diajukan lebih awal agar pemrosesan bisa dimulai sebelum kontainer dibongkar.</li>'
                .'<li>Pelacak sertifikat produk dengan pengingat 60 hari sebelum masa berlaku habis.</li>'
                .'</ul>',
            'en' => '<p>Arus customs brokerage, run by licensed brokers, that does its work before the vessel arrives, not after.</p>'
                .'<ul>'
                .'<li>An HTS code library for 860 SKUs, reviewed with the client compliance team, so the same item is always classified the same way.</li>'
                .'<li>Supplier document pre-alerts at least five days before arrival, cross-checked against the packing list and invoice.</li>'
                .'<li>The customs entry filed early so processing can start before the container is discharged.</li>'
                .'<li>A product certificate tracker with reminders 60 days before any document expires.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Ke mana enam hari itu pergi</h2>'
                .'<p>Kami mulai dengan menelusuri 120 kiriman terakhir. Hanya sebagian kecil waktu tunggu yang disebabkan pemeriksaan fisik. Sebagian besar habis untuk dokumen: menunggu berkas asli, memperbaiki kode tarif yang tidak konsisten, atau mengurus ulang sertifikat yang ternyata sudah kedaluwarsa.</p>'
                .'<h2>Pustaka kode HTS untuk 860 SKU</h2>'
                .'<p>Tim kepabeanan kami meninjau setiap SKU, mencocokkan spesifikasi teknisnya dengan Harmonized Tariff Schedule Amerika Serikat, dan mendokumentasikan dasar setiap klasifikasi. Hasilnya satu pustaka yang dipakai untuk setiap kiriman. Klasifikasi yang konsisten mengurangi risiko pertanyaan dan koreksi, walaupun keputusan pemeriksaan tetap sepenuhnya di tangan bea cukai.</p>'
                .'<h2>Dokumen sebelum kapal tiba</h2>'
                .'<p>Pemasok kini mengirim salinan invoice, packing list, dan bill of lading minimal lima hari sebelum kedatangan. Tim kami memeriksa kecocokannya, meminta koreksi bila perlu, dan menyiapkan dokumen impor. Saat kontainer dibongkar, berkasnya sudah lengkap dan konsisten.</p>'
                .'<h2>Sertifikat dilacak dari tanggal kedaluwarsa</h2>'
                .'<p>Setiap sertifikat dan laporan uji dicatat dengan nomor, cakupan produk, dan masa berlakunya. Sistem mengingatkan tim klien 60 hari sebelum masa berlaku habis, cukup waktu untuk memperpanjang tanpa menahan kiriman. Dari pelabuhan, kontainer langsung dibawa truk Arus ke gudang klien.</p>'
                .'<h2>Hasil</h2>'
                .'<p>Enam bulan setelah layanan berjalan, rata-rata waktu clearance turun dari 6 hari menjadi 2,5 hari, dan biaya demurrage serta penumpukan turun 64%. Tim impor klien kini menyusun rencana stok dengan lead time yang bisa diperkirakan.</p>',
            'en' => '<h2>Where the six days went</h2>'
                .'<p>We started by tracing the last 120 shipments. Only a small share of the waiting time was down to physical inspection. Most of it went on paperwork: waiting for original documents, fixing inconsistent tariff codes, or renewing certificates that turned out to have expired.</p>'
                .'<h2>An HTS code library for 860 SKUs</h2>'
                .'<p>Our customs team reviewed every SKU, matched its technical specification against the US Harmonized Tariff Schedule and documented the basis for each classification. The result is one library used for every shipment. Consistent classification reduces the risk of questions and corrections, although exam decisions remain entirely with customs.</p>'
                .'<h2>Documents before the vessel arrives</h2>'
                .'<p>Suppliers now send copies of the invoice, packing list and bill of lading at least five days before arrival. Our team checks that they match, asks for corrections where needed and prepares the customs entry. By the time the container is discharged, the paperwork is complete and consistent.</p>'
                .'<h2>Certificates tracked by expiry date</h2>'
                .'<p>Every certificate and test report is logged with its number, product scope and validity dates. The system reminds the client team 60 days before expiry, enough time to renew without holding a shipment. From the port, containers go straight onto Arus trucks to the client warehouse.</p>'
                .'<h2>The outcome</h2>'
                .'<p>Six months into the service, average clearance time had dropped from 6 days to 2.5, and demurrage and storage charges were down 64%. The client import team now plans stock around lead times it can predict.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 2.5,
                'prefix' => '',
                'suffix' => ['id' => ' hari', 'en' => ' days'],
                'decimals' => 1,
                'label' => ['id' => 'rata-rata waktu clearance, sebelumnya 6 hari', 'en' => 'average clearance time, down from 6 days'],
            ],
            [
                'value' => 64,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => ['id' => 'biaya demurrage dan penumpukan lebih rendah', 'en' => 'lower demurrage and storage charges'],
            ],
            [
                'value' => 860,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'SKU dengan klasifikasi tarif terdokumentasi', 'en' => 'SKUs with documented tariff classification'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Masalah kami ternyata bukan di pelabuhan, tetapi di dokumen yang datang terlambat. Arus membereskannya sebelum kapal bersandar.',
                'en' => 'Our problem turned out not to be the port but paperwork arriving late. Arus sorts it out before the ship docks.',
            ],
            'author_name' => 'Wesley Tran',
            'author_role' => [
                'id' => 'Manajer Impor & Kepatuhan, Lumora Electronics',
                'en' => 'Import & Compliance Manager, Lumora Electronics',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Clearance Impor Elektronik dari 6 ke 2,5 Hari | Arus',
                'en' => 'Case Study: Electronics Import Clearance Cut from 6 to 2.5 Days',
            ],
            'description' => [
                'id' => 'Bagaimana pustaka kode HTS, pra-pemberitahuan dokumen, pengajuan lebih awal, dan pelacakan sertifikat memangkas clearance impor elektronik dari 6 hari ke 2,5.',
                'en' => 'How an HTS code library, document pre-alerts, early entry filing and certificate tracking cut electronics import clearance from 6 days to 2.5.',
            ],
        ],
    ],
];
