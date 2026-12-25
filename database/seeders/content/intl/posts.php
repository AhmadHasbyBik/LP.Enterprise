<?php

/*
 * Konten contoh edisi internasional (Arus Logistics, Inc., Atlanta). Struktur sama dengan ../posts.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    // REPLACE: artikel contoh.
    'categories' => [
        [
            'key' => 'operasi',
            'name' => ['id' => 'Operasi & Armada', 'en' => 'Operations & Fleet'],
            'slug' => ['id' => 'operasi-dan-armada', 'en' => 'operations-and-fleet'],
            'description' => [
                'id' => 'Angkutan darat, pergudangan, dan pengelolaan armada: cara memindahkan barang lebih tepat waktu dengan biaya yang bisa dijelaskan.',
                'en' => 'Road freight, warehousing and fleet management: how to move goods on time at a cost you can explain.',
            ],
        ],
        [
            'key' => 'rantai-pasok',
            'name' => ['id' => 'Rantai Pasok', 'en' => 'Supply Chain'],
            'slug' => ['id' => 'rantai-pasok', 'en' => 'supply-chain'],
            'description' => [
                'id' => 'Metrik, data, dan keputusan perencanaan yang menentukan apakah barang tiba lengkap di tempat yang tepat.',
                'en' => 'The metrics, data and planning decisions that decide whether goods arrive complete and in the right place.',
            ],
        ],
        [
            'key' => 'kepabeanan',
            'name' => ['id' => 'Kepabeanan & Regulasi', 'en' => 'Customs & Regulation'],
            'slug' => ['id' => 'kepabeanan-dan-regulasi', 'en' => 'customs-and-regulation'],
            'description' => [
                'id' => 'Dokumen impor dan ekspor, klasifikasi barang, dan kebiasaan yang membuat kiriman lintas negara tidak tertahan di pelabuhan.',
                'en' => 'Import and export documents, goods classification and the habits that keep cross-border shipments from getting stuck at port.',
            ],
        ],
    ],
    // REPLACE: artikel contoh.
    'posts' => [
        // REPLACE: artikel contoh.
        [
            'category' => 'operasi',
            'author' => 'Renee Caldwell, CSCP',
            'featured' => true,
            'published_days_ago' => 6,
            'title' => [
                'id' => 'FTL atau LTL: cara menghitung yang lebih hemat',
                'en' => 'FTL or LTL: how to work out which is cheaper',
            ],
            'slug' => ['id' => 'ftl-atau-ltl-cara-menghitung-yang-lebih-hemat', 'en' => 'ftl-or-ltl-how-to-work-out-which-is-cheaper'],
            'excerpt' => [
                'id' => 'Menyewa satu truk penuh atau berbagi ruang dengan muatan lain? Tarif per pon hanya separuh jawabannya. Ini cara menghitung titik impas, termasuk biaya yang tidak tercantum di penawaran.',
                'en' => 'Book a whole truck or share space with other loads? The rate per pound is only half the answer. Here is how to find the break-even point, including the costs that never appear on a quote.',
            ],
            'body' => [
                'id' => '<p>Hampir setiap tim pengadaan yang kami temui menanyakan hal yang sama di rapat pertama: lebih hemat mengirim dengan satu truk penuh, atau menggabungkan barang dengan muatan pelanggan lain? Jawabannya sering diputuskan berdasarkan kebiasaan, misalnya "kalau di bawah 10.000 pon, pakai LTL". Aturan praktis seperti itu kadang benar, tetapi sering meleset jauh, terutama untuk barang yang ringan dan memakan tempat.</p>'
                    .'<p>Artikel ini menjelaskan cara kami menghitungnya untuk pelanggan, langkah demi langkah. Semua angka di bawah adalah contoh ilustratif, bukan tarif Arus, karena tarif nyata bergantung pada rute, jenis truk, dan pola kiriman Anda.</p>'
                    .'<h2>Dua cara membayar ruang di truk</h2>'
                    .'<p><strong>FTL</strong> (<em>full truckload</em>) berarti Anda menyewa satu truk utuh untuk satu perjalanan. Harganya dihitung per truk per rute, tidak peduli truk itu terisi penuh atau setengah. Barang dimuat di gudang Anda dan dibongkar langsung di tujuan, tanpa singgah.</p>'
                    .'<p><strong>LTL</strong> (<em>less than truckload</em>) berarti Anda hanya membayar ruang yang dipakai. Barang Anda dijemput, dibawa ke hub, digabung dengan kiriman lain yang searah, lalu dibongkar lagi di hub tujuan sebelum diantar ke penerima. Harganya dihitung per pon, tetapi dengan satu catatan penting: berat yang ditagih adalah yang lebih besar antara berat aktual dan berat dimensional.</p>'
                    .'<h3>Berat dimensional, sumber kejutan paling umum</h3>'
                    .'<p>Truk bisa penuh sebelum mencapai batas beratnya. Karena itu penyedia LTL memperhitungkan kepadatan, baik lewat kelas muatan (freight class) maupun berat minimum per kaki kubik. Aturannya berbeda di setiap penyedia. Dalam contoh ini kami memakai minimum 10 pon per kaki kubik. Artinya, satu kaki kubik keripik yang beratnya hanya 4 pon tetap ditagih sebagai 10 pon.</p>'
                    .'<h2>Menghitung titik impas</h2>'
                    .'<p>Ambil contoh rute Atlanta–Dallas dengan angka ilustratif berikut:</p>'
                    .'<ul>'
                    .'<li>FTL dengan dry van 53 kaki, ruang muat sekitar 3.800 kaki kubik: $2.100 per perjalanan.</li>'
                    .'<li>LTL: $0,28 per pon berat tertagih.</li>'
                    .'</ul>'
                    .'<p>Titik impasnya adalah $2.100 dibagi $0,28, yaitu 7.500 pon berat tertagih. Untuk barang ringan, angka itu setara dengan 7.500 dibagi 10, atau 750 kaki kubik. Dengan kata lain, begitu kiriman Anda memakan sekitar seperlima ruang trailer, FTL sudah mulai bersaing dari sisi tarif.</p>'
                    .'<p>Dua contoh memperlihatkan mengapa aturan "di bawah 10.000 pon" menyesatkan:</p>'
                    .'<ol>'
                    .'<li><strong>Makanan ringan, 1.000 kaki kubik, berat aktual 5.500 pon.</strong> Berat dimensionalnya 10.000 pon, sehingga tagihan LTL mencapai $2.800. FTL seharga $2.100 lebih murah $700, padahal berat aktualnya jauh di bawah 10.000 pon.</li>'
                    .'<li><strong>Suku cadang, 400 kaki kubik, berat aktual 3.600 pon.</strong> Berat dimensionalnya 4.000 pon, sehingga tagihan LTL $1.120. Di sini LTL lebih murah $980 dibanding FTL.</li>'
                    .'</ol>'
                    .'<h2>Biaya yang tidak tercantum di penawaran</h2>'
                    .'<p>Tarif hanya separuh cerita. Untuk membandingkan secara adil, tambahkan empat komponen berikut ke setiap opsi.</p>'
                    .'<h3>1. Waktu transit tambahan</h3>'
                    .'<p>LTL melewati konsolidasi di hub asal dan tujuan, sehingga umumnya butuh 1 sampai 3 hari lebih lama dibanding FTL langsung. Selama itu barang Anda adalah modal yang tertahan di jalan. Rumus sederhananya: nilai barang dikali biaya modal tahunan dikali jumlah hari tambahan dibagi 365.</p>'
                    .'<p>Untuk suku cadang senilai $50.000 dengan biaya modal 10% per tahun dan 2 hari tambahan, biayanya sekitar $27, kecil. Untuk elektronik senilai $600.000 dengan 3 hari tambahan, angkanya sudah mendekati $500 per kiriman.</p>'
                    .'<h3>2. Jumlah sentuhan</h3>'
                    .'<p>Kiriman FTL biasanya dimuat sekali dan dibongkar sekali. Kiriman LTL bisa dipindahkan empat kali atau lebih. Setiap perpindahan menambah peluang kerusakan, kekurangan, atau salah kirim. Jika riwayat klaim Anda untuk LTL 0,3% dari nilai barang dan untuk FTL 0,1%, selisih 0,2% pada barang senilai $50.000 adalah $100.</p>'
                    .'<h3>3. Biaya minimum dan biaya tambahan</h3>'
                    .'<p>Banyak tarif LTL punya berat tagih minimum per kiriman, ditambah biaya liftgate, pengantaran ke alamat perumahan, atau lokasi dengan akses terbatas. Untuk kiriman kecil yang sering, komponen ini bisa lebih besar dari tarif dasarnya.</p>'
                    .'<h3>4. Konsekuensi di sisi penerima</h3>'
                    .'<p>Distributor dan peritel modern sering punya jendela bongkar yang ketat dan denda untuk kiriman terlambat atau tidak lengkap. Jika satu keterlambatan berarti truk ditolak dan harus dijadwalkan ulang, biaya itu harus masuk perhitungan, bukan dicatat sebagai "nasib buruk".</p>'
                    .'<blockquote>Tarif per pon hanya separuh cerita. Separuh lainnya ada di hari transit, jumlah sentuhan, dan siapa yang menunggu barang Anda di ujung rute.</blockquote>'
                    .'<h2>Kapan LTL lebih tepat</h2>'
                    .'<ul>'
                    .'<li>Kiriman kecil dan padat, jauh di bawah titik impas volume maupun berat.</li>'
                    .'<li>Barang bernilai rendah sampai menengah yang tahan terhadap beberapa kali bongkar muat.</li>'
                    .'<li>Penerima punya jendela waktu yang longgar, misalnya gudang sendiri atau toko yang menerima barang kapan saja di jam kerja.</li>'
                    .'<li>Volume tidak teratur, sehingga sulit mengisi truk secara konsisten.</li>'
                    .'</ul>'
                    .'<h2>Kapan FTL lebih tepat</h2>'
                    .'<ul>'
                    .'<li>Barang ringan dan memakan tempat, karena berat dimensional membuat LTL mahal.</li>'
                    .'<li>Barang bernilai tinggi, mudah rusak, atau memerlukan suhu terkendali.</li>'
                    .'<li>Penerima menuntut jendela bongkar ketat dengan denda keterlambatan.</li>'
                    .'<li>Volume rutin di rute yang sama, sehingga truk bisa dijadwalkan tetap.</li>'
                    .'</ul>'
                    .'<h2>Jalan tengah yang sering lebih hemat</h2>'
                    .'<p>Pilihannya tidak selalu satu atau yang lain. Dua pendekatan yang sering memberi hasil terbaik:</p>'
                    .'<ul>'
                    .'<li><strong>FTL multi-stop.</strong> Satu truk penuh dengan beberapa titik bongkar dalam satu rute, misalnya tiga distributor di Texas Utara. Anda mendapat kecepatan dan sentuhan minimal FTL tanpa harus mengisi truk untuk satu penerima.</li>'
                    .'<li><strong>Konsolidasi terencana.</strong> Alih-alih mengirim setiap hari dalam jumlah kecil, pesanan untuk satu wilayah dikumpulkan dan dikirim pada hari tetap, misalnya Senin dan Kamis. Pelanggan Anda tahu kapan barang datang, dan truk berangkat lebih penuh.</li>'
                    .'</ul>'
                    .'<h2>Bagaimana dengan kiriman laut?</h2>'
                    .'<p>Logika yang sama berlaku untuk kargo laut, hanya istilahnya berbeda: FCL (<em>full container load</em>) untuk satu kontainer utuh, dan LCL (<em>less than container load</em>) untuk berbagi kontainer dengan pengirim lain. Bedanya, jadwal konsolidasi LCL biasanya mengikuti jadwal kapal, sehingga barang bisa menunggu beberapa hari di gudang konsolidasi sebelum dimuat. Untuk tujuan seperti Hawaii atau Puerto Riko, tambahan waktu ini sering lebih menentukan daripada selisih tarifnya, jadi masukkan ke perhitungan biaya modal seperti contoh di atas.</p>'
                    .'<h2>Lima data yang perlu Anda siapkan</h2>'
                    .'<ol>'
                    .'<li>Berat dan volume setiap kiriman selama minimal tiga bulan terakhir, per rute.</li>'
                    .'<li>Dimensi kemasan dan apakah barang bisa ditumpuk.</li>'
                    .'<li>Frekuensi kiriman dan pola harinya.</li>'
                    .'<li>Jendela bongkar dan aturan denda dari penerima utama.</li>'
                    .'<li>Nilai barang rata-rata per kiriman dan riwayat klaim kerusakan.</li>'
                    .'</ol>'
                    .'<p>Dengan data itu, perbandingan FTL dan LTL berubah dari perdebatan menjadi perhitungan. Hasilnya hampir selalu campuran: beberapa rute lebih hemat dengan FTL, beberapa dengan LTL, dan beberapa dengan konsolidasi terjadwal.</p>'
                    .'<p>Ingin tahu titik impas di rute Anda sendiri? Kirimkan data pengiriman tiga bulan terakhir, dan tim kami akan menghitung perbandingan per rute tanpa kewajiban apa pun. <a href="/id/kontak">Minta analisis biaya pengiriman</a>.</p>',
                'en' => '<p>Almost every procurement team we meet asks the same question in the first meeting: is it cheaper to send a full truck, or to combine our goods with other customers\' loads? The answer is often settled by habit, such as "under 10,000 pounds, use LTL". Rules of thumb like that are sometimes right, but they are often well off the mark, especially for goods that are light and bulky.</p>'
                    .'<p>This article walks through how we work it out for customers, step by step. All figures below are illustrative examples, not Arus rates, because real rates depend on the lane, the truck type and your shipping pattern.</p>'
                    .'<h2>Two ways to pay for space on a truck</h2>'
                    .'<p><strong>FTL</strong> (full truckload) means you hire a whole truck for one trip. You pay per truck per lane, whether the truck is full or half empty. Goods are loaded at your warehouse and unloaded straight at the destination, with no stops in between.</p>'
                    .'<p><strong>LTL</strong> (less than truckload) means you pay only for the space you use. Your goods are collected, taken to a hub, combined with other shipments heading the same way, then unloaded again at the destination hub before final delivery. You pay per pound, with one important catch: the billable weight is often the greater of the actual weight and the dimensional weight.</p>'
                    .'<h3>Dimensional weight, the most common surprise</h3>'
                    .'<p>A truck can fill up long before it reaches its weight limit. That is why LTL providers price for density, either through a freight class or a minimum weight per cubic foot. The rules differ from one carrier to the next. In this example we use a minimum of 10 lb per cubic foot. So one cubic foot of potato chips that weighs only 4 lb is still billed as 10 lb.</p>'
                    .'<h2>Finding the break-even point</h2>'
                    .'<p>Take an Atlanta to Dallas lane with these illustrative figures:</p>'
                    .'<ul>'
                    .'<li>FTL in a 53-foot dry van with about 3,800 cubic feet of load space: $2,100 per trip.</li>'
                    .'<li>LTL: $0.28 per billable pound.</li>'
                    .'</ul>'
                    .'<p>The break-even point is $2,100 divided by $0.28, or 7,500 lb of billable weight. For light goods, that equals 7,500 divided by 10, or 750 cubic feet. In other words, once your shipment takes up about a fifth of the trailer, FTL is already competitive on rate alone.</p>'
                    .'<p>Two examples show why the "under 10,000 pounds" rule misleads:</p>'
                    .'<ol>'
                    .'<li><strong>Snack foods, 1,000 cubic feet, actual weight 5,500 lb.</strong> The dimensional weight is 10,000 lb, so the LTL bill comes to $2,800. FTL at $2,100 is $700 cheaper, even though the actual weight is well under 10,000 lb.</li>'
                    .'<li><strong>Spare parts, 400 cubic feet, actual weight 3,600 lb.</strong> The dimensional weight is 4,000 lb, so the LTL bill is $1,120. Here LTL is $980 cheaper than FTL.</li>'
                    .'</ol>'
                    .'<h2>The costs that never appear on a quote</h2>'
                    .'<p>The rate is only half the story. To compare fairly, add these four components to each option.</p>'
                    .'<h3>1. Extra transit time</h3>'
                    .'<p>LTL goes through consolidation at the origin and destination hubs, so it usually takes one to three days longer than a direct FTL run. During that time your goods are capital sitting on the road. The simple formula: goods value times annual cost of capital times extra days, divided by 365.</p>'
                    .'<p>For $50,000 of spare parts at a 10% annual cost of capital and two extra days, that comes to about $27, which is small. For $600,000 of electronics with three extra days, it is already close to $500 per shipment.</p>'
                    .'<h3>2. Number of touches</h3>'
                    .'<p>An FTL shipment is usually loaded once and unloaded once. An LTL shipment can be moved four times or more. Every move adds a chance of damage, shortage or misdelivery. If your claims history shows 0.3% of goods value for LTL and 0.1% for FTL, the 0.2% difference on $50,000 of goods is $100.</p>'
                    .'<h3>3. Minimum charges and surcharges</h3>'
                    .'<p>Many LTL tariffs carry a minimum billable weight per shipment, plus charges for liftgate service, residential delivery or limited-access sites. For small, frequent shipments these can add up to more than the base rate.</p>'
                    .'<h3>4. What happens at the receiving end</h3>'
                    .'<p>Distributors and large retailers often have tight unloading windows and penalties for late or incomplete deliveries. If one late arrival means the truck is turned away and has to be rebooked, that cost belongs in the calculation, not in a column marked "bad luck".</p>'
                    .'<blockquote>The rate per pound is only half the story. The other half is in transit days, the number of touches, and who is waiting for your goods at the end of the lane.</blockquote>'
                    .'<h2>When LTL is the better choice</h2>'
                    .'<ul>'
                    .'<li>Small, dense shipments well below the break-even point on both volume and weight.</li>'
                    .'<li>Low to mid-value goods that can handle being loaded and unloaded several times.</li>'
                    .'<li>Consignees with flexible receiving hours, such as your own warehouse or shops that accept goods any time during business hours.</li>'
                    .'<li>Irregular volumes that make it hard to fill a truck consistently.</li>'
                    .'</ul>'
                    .'<h2>When FTL is the better choice</h2>'
                    .'<ul>'
                    .'<li>Light, bulky goods, where dimensional weight makes LTL expensive.</li>'
                    .'<li>High-value, fragile or temperature-controlled goods.</li>'
                    .'<li>Consignees with strict unloading windows and late-delivery penalties.</li>'
                    .'<li>Regular volumes on the same lane, so trucks can run on a fixed schedule.</li>'
                    .'</ul>'
                    .'<h2>The middle routes that often save the most</h2>'
                    .'<p>The choice is not always one or the other. Two approaches often give the best result:</p>'
                    .'<ul>'
                    .'<li><strong>Multi-stop FTL.</strong> One full truck with several unloading points on a single route, for example three distributors in North Texas. You get the speed and minimal handling of FTL without having to fill a truck for a single consignee.</li>'
                    .'<li><strong>Planned consolidation.</strong> Instead of sending small quantities every day, orders for one region are pooled and shipped on fixed days, such as Monday and Thursday. Your customers know when goods will arrive, and trucks leave fuller.</li>'
                    .'</ul>'
                    .'<h2>What about ocean shipments?</h2>'
                    .'<p>The same logic applies to sea freight, only the terms change: FCL (full container load) for a whole container, and LCL (less than container load) for sharing a container with other shippers. The difference is that LCL consolidation usually follows the vessel schedule, so goods can wait several days in a consolidation warehouse before loading. For destinations such as Hawaii or Puerto Rico, that extra time often matters more than the rate difference, so build it into the cost-of-capital calculation shown above.</p>'
                    .'<h2>Five sets of data to prepare</h2>'
                    .'<ol>'
                    .'<li>Weight and volume of every shipment for at least the last three months, by lane.</li>'
                    .'<li>Packaging dimensions and whether goods can be stacked.</li>'
                    .'<li>Shipment frequency and which days they go out.</li>'
                    .'<li>Unloading windows and penalty rules from your main consignees.</li>'
                    .'<li>Average goods value per shipment and your damage claims history.</li>'
                    .'</ol>'
                    .'<p>With that data, comparing FTL and LTL stops being a debate and becomes a calculation. The answer is almost always a mix: some lanes are cheaper by FTL, some by LTL, and some by scheduled consolidation.</p>'
                    .'<p>Want to know the break-even point on your own lanes? Send us your last three months of shipment data and our team will work out a lane-by-lane comparison, with no obligation. <a href="/contact">Request a freight cost analysis</a>.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'FTL atau LTL: Cara Menghitung yang Lebih Hemat | Arus',
                    'en' => 'FTL or LTL: How to Work Out Which Is Cheaper | Arus',
                ],
                'description' => [
                    'id' => 'Cara menghitung titik impas FTL dan LTL, termasuk berat dimensional, waktu transit, risiko kerusakan, dan denda penerima yang tidak tercantum di penawaran tarif.',
                    'en' => 'How to find the FTL versus LTL break-even point, including dimensional weight, transit time, damage risk and consignee penalties that never appear on a rate quote.',
                ],
            ],
        ],
        // REPLACE: artikel contoh.
        [
            'category' => 'rantai-pasok',
            'author' => 'Priya Raman, M.S.',
            'featured' => false,
            'published_days_ago' => 21,
            'title' => [
                'id' => 'Mengukur OTIF dengan benar: empat keputusan sebelum angka pertama',
                'en' => 'Measuring OTIF properly: four decisions before the first number',
            ],
            'slug' => ['id' => 'mengukur-otif-dengan-benar', 'en' => 'measuring-otif-properly'],
            'excerpt' => [
                'id' => 'Dua perusahaan bisa sama-sama melaporkan OTIF 95% padahal kinerjanya jauh berbeda. Penyebabnya ada di definisi. Ini empat keputusan yang perlu disepakati sebelum OTIF bisa dipercaya.',
                'en' => 'Two companies can both report 95% OTIF while performing very differently. The cause is in the definition. Here are four decisions to agree before OTIF can be trusted.',
            ],
            'body' => [
                'id' => '<p>OTIF (<em>on time in full</em>) adalah metrik pengiriman yang paling sering muncul di kontrak logistik dan rapat direksi. Masalahnya, angka yang sama bisa berarti hal yang sangat berbeda. Kami pernah melihat dua pemasok yang sama-sama melaporkan OTIF 95% kepada satu pelanggan. Setelah dihitung ulang dengan definisi yang sama, salah satunya ternyata berada di 88%.</p>'
                    .'<p>Artikel ini menjelaskan cara menyusun definisi OTIF yang jujur dan berguna, berdasarkan pengalaman kami membangun pelaporan untuk pelanggan manufaktur, barang konsumsi, dan e-commerce.</p>'
                    .'<h2>Apa yang sebenarnya diukur OTIF</h2>'
                    .'<p>Sebuah pesanan dihitung berhasil hanya jika dua syarat terpenuhi sekaligus: tiba dalam jendela waktu yang disepakati, dan lengkap sesuai jumlah dan jenis barang yang dipesan. Gagal salah satu, pesanan itu gagal OTIF.</p>'
                    .'<p>Karena itu OTIF tidak sama dengan persentase tepat waktu dikali persentase lengkap. Contohnya, dari 1.000 pesanan dalam sebulan:</p>'
                    .'<ul>'
                    .'<li>25 pesanan terlambat tetapi lengkap.</li>'
                    .'<li>15 pesanan tepat waktu tetapi kurang.</li>'
                    .'<li>15 pesanan terlambat sekaligus kurang.</li>'
                    .'</ul>'
                    .'<p>Tingkat tepat waktu adalah 96% dan tingkat kelengkapan 97%. Namun pesanan yang gagal OTIF berjumlah 55, sehingga OTIF-nya 94,5%. Melaporkan dua angka terpisah tanpa angka gabungan membuat kinerja tampak lebih baik dari kenyataannya.</p>'
                    .'<h2>Empat keputusan definisi</h2>'
                    .'<h3>1. Satuan ukur: pesanan, baris, atau unit</h3>'
                    .'<p>OTIF bisa dihitung per pesanan, per baris pesanan (satu jenis barang dalam pesanan), atau per unit. Pesanan berisi 10 baris dengan satu baris kurang dihitung gagal di tingkat pesanan, tetapi 90% di tingkat baris, dan mungkin 99% di tingkat unit. Ketiganya sah, tetapi hanya satu yang mencerminkan pengalaman penerima. Untuk peritel yang menolak seluruh pesanan jika ada barang kurang, gunakan tingkat pesanan.</p>'
                    .'<h3>2. Arti "tepat waktu"</h3>'
                    .'<p>Tepat waktu terhadap apa? Tanggal yang diminta pelanggan, tanggal yang dijanjikan saat pesanan dikonfirmasi, atau jendela jam bongkar di gudang penerima? Lalu, apakah tiba lebih awal dihitung berhasil? Banyak pusat distribusi menolak truk yang datang di luar jadwal, sehingga tiba terlalu awal sama merugikannya dengan terlambat. Tuliskan toleransinya secara eksplisit, misalnya tiba dalam jendela jam yang dijadwalkan, tanpa toleransi lebih awal.</p>'
                    .'<h3>3. Arti "lengkap"</h3>'
                    .'<p>Apakah kekurangan satu karton dari 500 masih dihitung lengkap? Bagaimana dengan barang pengganti yang disetujui, atau barang yang tiba rusak? Kami menyarankan definisi yang ketat: lengkap berarti jumlah yang diterima dalam kondisi baik sama dengan jumlah yang dipesan, kecuali ada perubahan tertulis dari pelanggan sebelum barang dikirim.</p>'
                    .'<h3>4. Titik pengukuran</h3>'
                    .'<p>Kapan waktu tiba dicatat: saat truk masuk gerbang, saat bongkar selesai, atau saat penerima menandatangani bukti serah terima (POD)? Selisihnya bisa berjam-jam di gudang yang padat. Pilih titik yang bisa dibuktikan dengan data, idealnya POD elektronik dengan stempel waktu dan lokasi.</p>'
                    .'<blockquote>OTIF yang tinggi tetapi tidak bisa dijelaskan sama tidak bergunanya dengan OTIF yang rendah. Nilai sebenarnya ada pada kode alasan di balik setiap pesanan yang gagal.</blockquote>'
                    .'<h2>Kode alasan: dari angka rapor menjadi alat perbaikan</h2>'
                    .'<p>Angka OTIF memberi tahu seberapa sering Anda gagal. Kode alasan memberi tahu mengapa. Setiap pesanan yang gagal sebaiknya diberi satu kode utama dari daftar yang pendek dan disepakati. Contoh pengelompokan yang kami pakai:</p>'
                    .'<ul>'
                    .'<li><strong>Gudang:</strong> stok tidak tersedia, salah ambil, pemuatan terlambat.</li>'
                    .'<li><strong>Transportasi:</strong> truk terlambat berangkat, kendala di jalan, kerusakan armada.</li>'
                    .'<li><strong>Penerima:</strong> gudang penerima penuh, jadwal bongkar berubah, penerima tidak ada di tempat.</li>'
                    .'<li><strong>Data dan pesanan:</strong> alamat salah, pesanan diubah setelah batas waktu, jumlah di sistem tidak sesuai.</li>'
                    .'</ul>'
                    .'<p>Setelah tiga bulan, pola biasanya terlihat jelas. Di salah satu pelanggan barang konsumsi kami, lebih dari separuh kegagalan ternyata berasal dari pesanan yang diubah setelah batas waktu, bukan dari armada. Perbaikannya adalah aturan batas waktu yang lebih jelas, bukan truk tambahan.</p>'
                    .'<h2>Data yang Anda butuhkan</h2>'
                    .'<p>OTIF yang andal membutuhkan tiga sumber data yang bisa dihubungkan satu sama lain:</p>'
                    .'<ol>'
                    .'<li><strong>Data pesanan</strong> dari ERP atau sistem pesanan: apa yang dipesan, kapan, dan untuk kapan.</li>'
                    .'<li><strong>Data gudang</strong> dari WMS (warehouse management system): apa yang diambil, dikemas, dan dimuat.</li>'
                    .'<li><strong>Data transportasi</strong> dari TMS (transport management system) dan aplikasi pengemudi: kapan berangkat, kapan tiba, dan apa yang diterima.</li>'
                    .'</ol>'
                    .'<p>Jika ketiganya tidak memakai nomor pesanan yang sama, sebagian besar waktu analis akan habis untuk mencocokkan data, bukan untuk memperbaiki kinerja.</p>'
                    .'<h2>Lima kesalahan yang sering kami temui</h2>'
                    .'<ul>'
                    .'<li><strong>Mengecualikan kegagalan "di luar kendali".</strong> Badai salju dan penutupan jalan memang terjadi, tetapi bagi penerima barang tetap tidak datang. Laporkan angka mentah dan angka setelah pengecualian berdampingan.</li>'
                    .'<li><strong>Menggeser tanggal janji.</strong> Jika tanggal dijanjikan boleh diubah setelah pesanan dikonfirmasi, OTIF akan selalu tampak baik.</li>'
                    .'<li><strong>Mengukur per truk, bukan per pesanan.</strong> Satu truk terlambat yang membawa 40 pesanan adalah 40 kegagalan, bukan satu.</li>'
                    .'<li><strong>Hanya melapor bulanan.</strong> Masalah yang baru terlihat di akhir bulan sudah terlambat untuk diperbaiki.</li>'
                    .'<li><strong>Definisi berbeda di setiap pihak.</strong> Pemasok, penyedia logistik, dan pelanggan menghitung dengan cara masing-masing, lalu berdebat soal angka, bukan soal perbaikan.</li>'
                    .'</ul>'
                    .'<h2>Jangan mengejar 100% di semua pesanan</h2>'
                    .'<p>Setiap kenaikan satu poin OTIF di atas 95% biasanya lebih mahal dari poin sebelumnya: stok pengaman yang lebih besar, truk cadangan, atau jadwal bongkar yang lebih longgar. Karena itu target sebaiknya dibedakan menurut akibat kegagalannya. Pesanan ke pusat distribusi peritel dengan denda keterlambatan layak mendapat target tertinggi. Pengisian ulang stok ke gudang sendiri mungkin cukup dengan target yang lebih rendah, asalkan konsisten dan bisa direncanakan. Yang penting, target dan biayanya diputuskan bersama, bukan ditetapkan sepihak.</p>'
                    .'<h2>Cara kami melaporkannya</h2>'
                    .'<p>Di Arus, definisi OTIF ditulis di SLA (<em>service level agreement</em>) setiap pelanggan sebelum kiriman pertama: satuan ukur, jendela waktu, toleransi, titik pengukuran, dan daftar kode alasan. Angka OTIF 98,6% yang kami laporkan dihitung per pesanan berdasarkan definisi masing-masing SLA itu. Pelanggan bisa melihat dasbor harian per rute dan per gudang, dan kami meninjau kegagalan pekan sebelumnya dalam rapat 30 menit setiap minggu.</p>'
                    .'<h2>Memulai dalam lima langkah</h2>'
                    .'<ol>'
                    .'<li>Sepakati satuan ukur dan titik pengukuran dengan pelanggan utama Anda.</li>'
                    .'<li>Tuliskan definisi tepat waktu dan lengkap, termasuk toleransinya.</li>'
                    .'<li>Susun daftar kode alasan yang pendek, maksimal 12 kode.</li>'
                    .'<li>Hubungkan data pesanan, gudang, dan transportasi dengan satu nomor pesanan.</li>'
                    .'<li>Tinjau kegagalan setiap minggu, bukan hanya angka rata-rata setiap bulan.</li>'
                    .'</ol>'
                    .'<p>Sedang menyusun SLA dengan penyedia logistik, atau ingin memeriksa apakah angka OTIF Anda sekarang bisa dipercaya? <a href="/id/kontak">Diskusikan definisi OTIF dan SLA Anda</a> dengan tim kami.</p>',
                'en' => '<p>OTIF (on time in full) is the delivery metric that shows up most often in logistics contracts and board meetings. The trouble is that the same number can mean very different things. We once saw two suppliers both report 95% OTIF to the same customer. Recalculated on a common definition, one of them turned out to be at 88%.</p>'
                    .'<p>This article explains how to build an OTIF definition that is honest and useful, based on our experience setting up reporting for manufacturing, consumer goods and e-commerce customers.</p>'
                    .'<h2>What OTIF actually measures</h2>'
                    .'<p>An order counts as a success only if two conditions are met together: it arrives within the agreed time window, and it is complete in the quantity and items ordered. Miss either one and the order fails OTIF.</p>'
                    .'<p>That is why OTIF is not the on-time rate multiplied by the in-full rate. Take 1,000 orders in a month:</p>'
                    .'<ul>'
                    .'<li>25 orders arrived late but complete.</li>'
                    .'<li>15 orders arrived on time but short.</li>'
                    .'<li>15 orders arrived both late and short.</li>'
                    .'</ul>'
                    .'<p>The on-time rate is 96% and the in-full rate is 97%. But 55 orders failed OTIF, so OTIF is 94.5%. Reporting two separate figures without the combined one makes performance look better than it is.</p>'
                    .'<h2>Four definition decisions</h2>'
                    .'<h3>1. Unit of measure: order, line or unit</h3>'
                    .'<p>OTIF can be measured per order, per order line (one item within an order), or per unit. An order of ten lines with one line short fails at order level, scores 90% at line level, and perhaps 99% at unit level. All three are valid, but only one reflects what the consignee experiences. For a retailer that rejects the whole order if anything is missing, measure at order level.</p>'
                    .'<h3>2. What "on time" means</h3>'
                    .'<p>On time against what? The date the customer requested, the date promised when the order was confirmed, or the unloading slot at the receiving warehouse? And does arriving early count as a success? Many distribution centers turn away trucks that show up outside their slot, so arriving too early can hurt as much as arriving late. Write the tolerance down explicitly, for example arrival within the booked slot with no early tolerance.</p>'
                    .'<h3>3. What "in full" means</h3>'
                    .'<p>Is one case short out of 500 still complete? What about an approved substitute, or goods that arrive damaged? We recommend a strict definition: in full means the quantity received in good condition equals the quantity ordered, unless the customer changed the order in writing before dispatch.</p>'
                    .'<h3>4. Point of measurement</h3>'
                    .'<p>When is arrival recorded: when the truck enters the gate, when unloading finishes, or when the consignee signs the proof of delivery (POD)? The gap can be hours at a busy warehouse. Choose a point you can prove with data, ideally an electronic POD with a time and location stamp. Whichever you choose, use the same point for every customer and every lane, so the numbers can be compared.</p>'
                    .'<blockquote>A high OTIF that cannot be explained is as useless as a low one. The real value lies in the reason code behind every failed order.</blockquote>'
                    .'<h2>Reason codes: from report card to improvement tool</h2>'
                    .'<p>The OTIF figure tells you how often you fail. Reason codes tell you why. Every failed order should carry one main code from a short, agreed list. Here is the grouping we use:</p>'
                    .'<ul>'
                    .'<li><strong>Warehouse:</strong> stock not available, wrong pick, late loading.</li>'
                    .'<li><strong>Transport:</strong> late departure, problems on the road, vehicle breakdown.</li>'
                    .'<li><strong>Consignee:</strong> receiving warehouse full, unloading slot changed, nobody available to receive.</li>'
                    .'<li><strong>Data and orders:</strong> wrong address, order changed after cutoff, system quantities out of line.</li>'
                    .'</ul>'
                    .'<p>After three months the pattern is usually clear. At one of our consumer goods customers, more than half of all failures turned out to come from orders changed after cutoff, not from the fleet. The fix was a clearer cutoff rule, not more trucks.</p>'
                    .'<h2>The data you need</h2>'
                    .'<p>Reliable OTIF depends on three data sources that can be linked to one another:</p>'
                    .'<ol>'
                    .'<li><strong>Order data</strong> from your ERP or order system: what was ordered, when, and for when.</li>'
                    .'<li><strong>Warehouse data</strong> from the WMS (warehouse management system): what was picked, packed and loaded.</li>'
                    .'<li><strong>Transport data</strong> from the TMS (transport management system) and driver app: when the truck left, when it arrived, and what was received.</li>'
                    .'</ol>'
                    .'<p>If all three do not share the same order number, most of your analysts\' time goes into matching data rather than improving performance.</p>'
                    .'<h2>Five mistakes we see often</h2>'
                    .'<ul>'
                    .'<li><strong>Excluding failures "beyond our control".</strong> Snowstorms and road closures do happen, but for the consignee the goods still did not arrive. Report the raw figure and the adjusted figure side by side.</li>'
                    .'<li><strong>Moving the promise date.</strong> If the promised date can be changed after the order is confirmed, OTIF will always look good.</li>'
                    .'<li><strong>Measuring per truck instead of per order.</strong> One late truck carrying 40 orders is 40 failures, not one.</li>'
                    .'<li><strong>Reporting only monthly.</strong> A problem that only shows up at month end is already too late to fix.</li>'
                    .'<li><strong>Different definitions on each side.</strong> Supplier, logistics provider and customer each count their own way, then argue about the numbers instead of the fixes.</li>'
                    .'</ul>'
                    .'<h2>Do not chase 100% on every order</h2>'
                    .'<p>Every extra point of OTIF above 95% usually costs more than the one before it: bigger safety stock, standby trucks or looser unloading schedules. That is why targets should vary with the consequence of failure. Orders into a retailer\'s distribution center with late-delivery penalties deserve the highest target. Stock replenishment into your own warehouse may be fine with a lower target, as long as it is consistent and predictable. What matters is that the target and its cost are agreed together, not set by one side.</p>'
                    .'<h2>How we report it</h2>'
                    .'<p>At Arus, the OTIF definition is written into each customer\'s SLA (service level agreement) before the first shipment: unit of measure, time window, tolerances, point of measurement and the list of reason codes. The 98.6% OTIF figure we report is calculated per order against each of those SLA definitions. Customers see a daily dashboard by lane and by warehouse, and we review the previous week\'s failures in a 30-minute meeting every week.</p>'
                    .'<h2>Getting started in five steps</h2>'
                    .'<ol>'
                    .'<li>Agree on the unit of measure and the point of measurement with your main customers.</li>'
                    .'<li>Write down what on time and in full mean, including tolerances.</li>'
                    .'<li>Draw up a short list of reason codes, no more than twelve.</li>'
                    .'<li>Link order, warehouse and transport data through a single order number.</li>'
                    .'<li>Review failures every week, not just the monthly average.</li>'
                    .'</ol>'
                    .'<p>Drafting an SLA with a logistics provider, or want to check whether your current OTIF figure can be trusted? <a href="/contact">Discuss your OTIF definition and SLA</a> with our team.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Mengukur OTIF dengan Benar: Definisi dan Kode Alasan | Arus',
                    'en' => 'Measuring OTIF Properly: Definitions and Reason Codes | Arus',
                ],
                'description' => [
                    'id' => 'Empat keputusan definisi OTIF, cara menghitungnya per pesanan, kode alasan kegagalan, dan kesalahan umum yang membuat angka OTIF tampak lebih baik dari kenyataan.',
                    'en' => 'Four OTIF definition decisions, how to calculate it per order, failure reason codes, and the common mistakes that make OTIF look better than reality.',
                ],
            ],
        ],
        // REPLACE: artikel contoh.
        [
            'category' => 'kepabeanan',
            'author' => 'Teresa Quintero',
            'featured' => false,
            'published_days_ago' => 38,
            'title' => [
                'id' => 'Mempercepat clearance impor: dokumen yang paling sering bermasalah',
                'en' => 'Faster import clearance: the documents that most often cause trouble',
            ],
            'slug' => ['id' => 'mempercepat-clearance-impor-dokumen-bermasalah', 'en' => 'faster-import-clearance-problem-documents'],
            'excerpt' => [
                'id' => 'Kiriman impor jarang tertahan karena satu masalah besar. Biasanya penyebabnya dokumen kecil yang tidak cocok satu sama lain. Ini enam dokumen yang paling sering bermasalah dan cara memeriksanya sebelum kapal berangkat.',
                'en' => 'Import shipments rarely get held because of one big problem. Usually it is small documents that do not match each other. Here are the six documents that cause the most trouble and how to check them before the vessel sails.',
            ],
            'body' => [
                'id' => '<p>Ketika kontainer impor tertahan lebih lama dari perkiraan, reaksi pertama biasanya menyalahkan pelabuhan atau petugas. Dari pengalaman tim kami menangani ribuan dokumen impor setiap tahun, penyebab yang paling sering justru lebih sederhana: dokumen yang tidak saling cocok, informasi yang terlalu umum, atau izin yang belum siap saat barang tiba.</p>'
                    .'<p>Artikel ini membahas dokumen yang paling sering menimbulkan masalah dan kebiasaan yang membantu mencegahnya. Artikel ini berfokus pada impor ke Amerika Serikat. Ketentuan dan tarif kepabeanan dapat berubah dan berbeda untuk setiap jenis barang, jadi gunakan sebagai panduan umum dan selalu periksa ketentuan terbaru bersama broker kepabeanan Anda.</p>'
                    .'<h2>Alur clearance impor secara garis besar</h2>'
                    .'<p>Secara sederhana, clearance impor berjalan dalam beberapa tahap:</p>'
                    .'<ol>'
                    .'<li>Untuk kargo laut, data keamanan importir (ISF) diajukan sebelum barang dimuat di luar negeri, dan kedatangannya tercatat dalam manifes pengangkut.</li>'
                    .'<li>Importir atau broker kepabeanan mengajukan dokumen impor beserta data pendukung melalui sistem elektronik.</li>'
                    .'<li>Bea cukai, dan instansi lain yang berwenang atas barang itu, menilai risikonya. Sebagian kiriman langsung dilepas, sebagian perlu pemeriksaan dokumen, dan sebagian perlu pemindaian X-ray atau pemeriksaan fisik.</li>'
                    .'<li>Setelah kiriman dilepas, barang bisa keluar dari pelabuhan atau bandara.</li>'
                    .'<li>Ringkasan dokumen impor (entry summary) diajukan, lalu bea dan biaya dibayar dalam batas waktu yang berlaku.</li>'
                    .'</ol>'
                    .'<p>Hampir semua penundaan terjadi di tahap kedua dan ketiga: dokumen yang tidak lengkap atau tidak konsisten memicu pertanyaan, koreksi, atau pemeriksaan yang lebih dalam.</p>'
                    .'<h2>Enam dokumen yang paling sering bermasalah</h2>'
                    .'<h3>1. Commercial invoice</h3>'
                    .'<p>Masalah paling umum adalah deskripsi barang yang terlalu umum, misalnya "spare parts" atau "accessories", tanpa jenis, bahan, atau fungsi. Deskripsi seperti itu menyulitkan klasifikasi dan sering memicu permintaan penjelasan. Masalah lain adalah nilai yang tidak sesuai dengan bukti pembayaran, atau syarat penyerahan (incoterms) yang tidak tercantum sehingga komponen biaya angkut dan asuransi tidak jelas.</p>'
                    .'<h3>2. Packing list</h3>'
                    .'<p>Jumlah koli, berat kotor, dan berat bersih di packing list harus sama dengan yang tercantum di invoice dan dokumen angkut. Selisih kecil, misalnya 120 koli di packing list dan 118 di bill of lading, cukup untuk menimbulkan pertanyaan. Untuk kiriman campuran, packing list sebaiknya merinci isi setiap koli.</p>'
                    .'<h3>3. Bill of lading atau airway bill</h3>'
                    .'<p>Nama dan alamat penerima di dokumen angkut harus sama persis dengan data importir yang terdaftar. Perbedaan singkatan, ejaan, atau nama perusahaan lama yang belum diperbarui sering menjadi sumber koreksi. Pastikan juga nomor kontainer dan segel sesuai dengan yang tercatat.</p>'
                    .'<h3>4. Klasifikasi tarif (kode HTS)</h3>'
                    .'<p>Klasifikasi menentukan tarif bea masuk, tarif tambahan yang berlaku, dan apakah instansi lain harus meninjau barang. Barang baru yang belum pernah diimpor, barang multifungsi, dan barang dalam bentuk set paling rawan salah klasifikasi. Kesalahan bisa berujung pada tagihan kekurangan bayar, denda, atau barang tertahan karena data instansi yang ternyata diperlukan.</p>'
                    .'<h3>5. Izin dan data instansi terkait</h3>'
                    .'<p>Sejumlah jenis barang, seperti makanan, alat kesehatan, dan sebagian elektronik, memerlukan data, izin, atau persetujuan dari instansi seperti FDA sebelum dilepas. Masalah yang paling sering bukan izin yang ditolak, melainkan izin yang belum terbit ketika barang sudah tiba, atau izin yang data barangnya tidak sama dengan invoice.</p>'
                    .'<h3>6. Surat keterangan asal (certificate of origin)</h3>'
                    .'<p>Jika Anda ingin memanfaatkan tarif preferensi dari perjanjian perdagangan, surat keterangan asal harus memuat data dan memenuhi ketentuan waktu dari perjanjian itu. Dokumen yang terlambat, tidak lengkap, atau datanya berbeda dengan invoice dapat membuat tarif preferensi tidak bisa digunakan, sehingga bea masuk dihitung dengan tarif umum.</p>'
                    .'<blockquote>Petugas tidak membaca dokumen Anda satu per satu; ia membandingkannya. Satu angka yang tidak cocok cukup untuk menahan seluruh kiriman.</blockquote>'
                    .'<h2>Pola yang sama: konsistensi lintas dokumen</h2>'
                    .'<p>Jika diperhatikan, sebagian besar masalah di atas bukan soal dokumen yang hilang, melainkan dokumen yang tidak sepakat satu sama lain. Sebelum pengajuan, tim kami selalu mencocokkan lima hal di semua dokumen:</p>'
                    .'<ul>'
                    .'<li>Nama dan alamat importir serta pemasok.</li>'
                    .'<li>Deskripsi barang dan pos tarifnya.</li>'
                    .'<li>Jumlah koli, berat kotor, dan berat bersih.</li>'
                    .'<li>Nilai barang, mata uang, dan syarat penyerahan.</li>'
                    .'<li>Negara asal barang.</li>'
                    .'</ul>'
                    .'<h2>Periksa sebelum kapal berangkat, bukan setelah tiba</h2>'
                    .'<p>Kebiasaan paling efektif yang kami terapkan adalah meminta draf dokumen dari pemasok sebelum barang dikapalkan. Dengan begitu, koreksi masih bisa dilakukan di sumbernya dengan satu email, bukan dengan surat perbaikan setelah barang tertahan. Langkahnya:</p>'
                    .'<ol>'
                    .'<li>Minta draf invoice, packing list, dan dokumen angkut minimal tiga hari sebelum keberangkatan.</li>'
                    .'<li>Cocokkan kelima hal di atas dan kirim daftar koreksi ke pemasok.</li>'
                    .'<li>Untuk barang baru, tetapkan klasifikasi pos tarif dan kebutuhan izin sebelum pesanan pembelian dikonfirmasi.</li>'
                    .'<li>Simpan kalender masa berlaku izin dan kuota, agar tidak ada izin yang kedaluwarsa di tengah jalan.</li>'
                    .'<li>Pastikan dana untuk bea masuk dan biaya sudah siap serta jaminan pabean (customs bond) mencukupi sebelum barang tiba.</li>'
                    .'</ol>'
                    .'<h2>Jika kiriman terkena pemeriksaan fisik</h2>'
                    .'<p>Pemeriksaan fisik bukan tanda kesalahan; kadang kiriman terpilih karena profil risiko atau jenis barangnya. Yang bisa Anda kendalikan adalah seberapa cepat pemeriksaan selesai. Packing list yang merinci isi setiap koli memungkinkan petugas langsung membuka koli yang relevan. Kemasan yang mudah dibuka dan ditutup kembali mempercepat proses. Siapkan juga brosur, lembar spesifikasi, atau foto produk untuk barang yang fungsinya tidak jelas dari tampilannya, dan pastikan broker Anda memantau jadwal pemeriksaan.</p>'
                    .'<h2>Berapa biaya satu hari tertahan</h2>'
                    .'<p>Biaya keterlambatan clearance jarang terlihat dalam satu tagihan. Ada biaya penumpukan di terminal, biaya keterlambatan pengembalian kontainer kepada pelayaran, dan biaya angkutan yang harus dijadwalkan ulang. Biaya terbesar sering kali justru tidak tertagih sama sekali: lini produksi yang menunggu bahan baku, atau rak toko yang kosong saat kampanye penjualan.</p>'
                    .'<p>Untuk salah satu pelanggan kami, importir elektronik, kombinasi pemeriksaan draf sebelum keberangkatan dan klasifikasi barang baru sejak awal memangkas rata-rata waktu clearance dari sekitar 6 hari menjadi 2,5 hari. Hasil setiap importir akan berbeda, tergantung jenis barang, profil risiko, dan kesiapan pemasok.</p>'
                    .'<h2>Daftar periksa untuk tim pembelian</h2>'
                    .'<ul>'
                    .'<li>Apakah deskripsi barang di invoice cukup rinci untuk diklasifikasikan tanpa penjelasan tambahan?</li>'
                    .'<li>Apakah jumlah koli dan berat sama di invoice, packing list, dan dokumen angkut?</li>'
                    .'<li>Apakah nama penerima di dokumen angkut sama persis dengan data importir?</li>'
                    .'<li>Apakah barang ini memerlukan izin, dan apakah izinnya sudah terbit dan masih berlaku?</li>'
                    .'<li>Jika memakai tarif preferensi, apakah surat keterangan asal sudah diterima dan lengkap datanya?</li>'
                    .'</ul>'
                    .'<p>Punya kiriman impor yang sering tertahan, atau akan mengimpor barang baru? Tim kepabeanan kami bisa meninjau satu set dokumen Anda dan menandai titik rawannya. <a href="/id/kontak">Minta tinjauan dokumen impor</a>.</p>',
                'en' => '<p>When an import container is held longer than expected, the first instinct is to blame the port or the officers. From our team\'s experience handling thousands of import filings every year, the most common cause is simpler: documents that do not match one another, descriptions that are too vague, or permits that are not ready when the cargo lands.</p>'
                    .'<p>This article covers the documents that cause the most trouble and the habits that help prevent it. It focuses on imports into the United States. Customs rules and tariffs change and differ by type of goods, so treat this as general guidance and always check the current requirements with your customs broker.</p>'
                    .'<h2>The import clearance flow in outline</h2>'
                    .'<p>Put simply, import clearance runs through a few stages:</p>'
                    .'<ol>'
                    .'<li>For ocean freight, importer security data (the ISF) is filed before the goods are loaded overseas, and the arrival is recorded on the carrier\'s manifest.</li>'
                    .'<li>The importer or customs broker files the customs entry and supporting data through the electronic system.</li>'
                    .'<li>Customs, and any other agency with authority over the goods, assesses the risk. Some shipments are released right away, some need a document check, and some need an X-ray scan or a physical exam.</li>'
                    .'<li>Once the shipment is released, the goods can leave the port or airport.</li>'
                    .'<li>The entry summary is filed, and duties and fees are paid within the applicable deadline.</li>'
                    .'</ol>'
                    .'<p>Almost all delays happen at stages two and three: incomplete or inconsistent documents trigger questions, corrections or a deeper inspection.</p>'
                    .'<h2>The six documents that cause the most trouble</h2>'
                    .'<h3>1. Commercial invoice</h3>'
                    .'<p>The most common problem is a description that is too general, such as "spare parts" or "accessories", with no type, material or function. Descriptions like that make classification difficult and often lead to requests for clarification. Other issues include a value that does not match the payment records, or missing delivery terms (Incoterms), which leaves freight and insurance costs unclear.</p>'
                    .'<h3>2. Packing list</h3>'
                    .'<p>The number of packages, gross weight and net weight on the packing list must match the invoice and the transport document. A small gap, such as 120 packages on the packing list and 118 on the bill of lading, is enough to raise questions. For mixed shipments, the packing list should detail the contents of each package.</p>'
                    .'<h3>3. Bill of lading or air waybill</h3>'
                    .'<p>The consignee\'s name and address on the transport document must match the registered importer data exactly. Differences in abbreviations, spelling or an old company name that was never updated are a frequent source of corrections. Also make sure container and seal numbers match the records.</p>'
                    .'<h3>4. Tariff classification (HTS code)</h3>'
                    .'<p>Classification decides the duty rate, any additional tariffs and whether another agency has to review the goods. New products that have never been imported, multi-function goods and goods sold as sets are the most likely to be misclassified. Mistakes can lead to underpayment bills, penalties, or goods held because agency data turned out to be required.</p>'
                    .'<h3>5. Agency permits and data</h3>'
                    .'<p>Some categories of goods, such as food, medical devices and some electronics, need data, a permit or an approval for an agency such as the FDA before they are released. The most common problem is not a refused permit, but a permit that has not been issued by the time the goods arrive, or one whose product details do not match the invoice.</p>'
                    .'<h3>6. Certification of origin</h3>'
                    .'<p>If you want to use a preferential tariff under a trade agreement, the certification of origin must carry the data and meet the timing rules that agreement sets. A certification that is late, incomplete or inconsistent with the invoice can mean the preferential rate cannot be applied, and duty is charged at the general rate.</p>'
                    .'<blockquote>Officers do not read your documents one by one; they compare them. One figure that does not match is enough to hold the entire shipment.</blockquote>'
                    .'<h2>The common pattern: consistency across documents</h2>'
                    .'<p>Look closely and most of the problems above are not about missing documents but about documents that disagree with each other. Before filing, our team always checks five things across every document:</p>'
                    .'<ul>'
                    .'<li>The names and addresses of the importer and the supplier.</li>'
                    .'<li>The description of the goods and its tariff code.</li>'
                    .'<li>The number of packages, gross weight and net weight.</li>'
                    .'<li>The value, currency and delivery terms.</li>'
                    .'<li>The country of origin.</li>'
                    .'</ul>'
                    .'<h2>Check before the vessel sails, not after it lands</h2>'
                    .'<p>The most effective habit we use is asking the supplier for draft documents before the goods are shipped. That way, corrections can still be made at source with one email, rather than through a formal amendment after the cargo is held. The steps:</p>'
                    .'<ol>'
                    .'<li>Request draft invoices, packing lists and transport documents at least three days before departure.</li>'
                    .'<li>Check the five items above and send the supplier a list of corrections.</li>'
                    .'<li>For new products, settle the tariff classification and any permit needs before the purchase order is confirmed.</li>'
                    .'<li>Keep a calendar of permit and quota expiry dates, so nothing lapses mid-shipment.</li>'
                    .'<li>Make sure funds for duties are ready and your customs bond is sufficient before the goods arrive.</li>'
                    .'</ol>'
                    .'<h2>If your shipment is selected for physical inspection</h2>'
                    .'<p>A physical inspection is not a sign that something is wrong; sometimes a shipment is selected because of its risk profile or the type of goods. What you can control is how quickly the inspection is finished. A packing list that details the contents of each package lets officers open the relevant packages right away. Packaging that is easy to open and reseal speeds things up. Have brochures, specification sheets or product photos ready for goods whose function is not obvious from their appearance, and make sure your broker is following the exam schedule.</p>'
                    .'<h2>What one day on hold really costs</h2>'
                    .'<p>The cost of a clearance delay rarely shows up on a single invoice. There are terminal storage charges, fees for returning containers late to the shipping line, and trucking that has to be rebooked. The biggest cost is often never invoiced at all: a production line waiting for raw materials, or empty shelves in the middle of a sales campaign.</p>'
                    .'<p>For one of our customers, an electronics importer, combining pre-departure draft checks with early classification of new products cut average clearance time from about six days to two and a half. Results will differ for every importer, depending on the goods, the risk profile and how ready the suppliers are.</p>'
                    .'<h2>A checklist for your purchasing team</h2>'
                    .'<ul>'
                    .'<li>Is the description on the invoice detailed enough to classify the goods without further explanation?</li>'
                    .'<li>Do package counts and weights match across the invoice, packing list and transport document?</li>'
                    .'<li>Does the consignee name on the transport document match the importer data exactly?</li>'
                    .'<li>Do these goods need a permit, and has it been issued and is it still valid?</li>'
                    .'<li>If you are claiming a preferential tariff, has the certification of origin arrived and is it complete?</li>'
                    .'</ul>'
                    .'<p>Do your import shipments keep getting held, or are you about to import a new product? Our customs team can review a set of your documents and mark the weak points. <a href="/contact">Request an import document review</a>.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Mempercepat Clearance Impor: Dokumen yang Sering Bermasalah | Arus',
                    'en' => 'Faster Import Clearance: Documents That Cause Trouble | Arus',
                ],
                'description' => [
                    'id' => 'Enam dokumen impor yang paling sering membuat kiriman tertahan, pola ketidaksesuaian di antaranya, dan cara memeriksanya sebelum kapal berangkat.',
                    'en' => 'The six import documents that most often get shipments held, the mismatches between them, and how to check them before the vessel sails.',
                ],
            ],
        ],
    ],
];
