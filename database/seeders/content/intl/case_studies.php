<?php

/*
 * Konten contoh edisi internasional (Saka Tax Advisors LLC, Chicago). Struktur sama dengan ../case_studies.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'vat-refund',
        'featured' => true,
        'client_name' => 'Kestrel Drivetrain, Inc.',
        'industry' => ['id' => 'Manufaktur Komponen Otomotif', 'en' => 'Automotive Components Manufacturing'],
        'year' => 2025,
        'duration' => ['id' => '9 bulan', 'en' => '9 months'],
        'title' => [
            'id' => 'Refund pajak penjualan $2,4 juta cair tanpa koreksi',
            'en' => '$2.4 million sales tax refund paid with zero adjustments',
        ],
        'slug' => ['id' => 'refund-pajak-penjualan-tanpa-koreksi', 'en' => 'sales-tax-refund-zero-adjustments'],
        'summary' => [
            'id' => 'Produsen komponen otomotif ini dua kali melihat klaim refund pajak penjualannya dipangkas. Dengan peninjauan faktur sebelum pengajuan, klaim $2,4 juta berikutnya dibayar penuh dalam sembilan bulan.',
            'en' => 'This automotive parts manufacturer had seen its sales tax refund claims cut twice. With the invoice review done before filing, its next $2.4 million claim was paid in full within nine months.',
        ],
        'challenge' => [
            'id' => '<p>Kestrel menjalankan tiga pabrik di Michigan, Ohio, dan Indiana. Sebagian besar mesin, perkakas, dan bahan yang dipakai langsung dalam produksi dapat dibebaskan dari pajak penjualan di negara-negara bagian itu, tetapi pemasok tetap menagihkan pajaknya dan bagian pembayaran terus membayar. Lebih bayar menjadi hal biasa, bukan pengecualian.</p>'
                .'<p>Dua klaim refund sebelumnya dipangkas sekitar 18%. Penyebabnya berulang: faktur yang tidak menjelaskan kegunaan barang, dan sertifikat pembebasan yang tersebar di tiga departemen. Sementara itu, kas yang seharusnya mendanai lini perkakas baru tetap tertahan.</p>',
            'en' => '<p>Kestrel runs three plants in Michigan, Ohio and Indiana. Most machinery, tooling and materials used directly in production can be exempt from sales tax in those states, yet vendors kept charging it and accounts payable kept paying. Overpaying was the norm, not the exception.</p>'
                .'<p>Its two previous refund claims had been cut by about 18%. The causes kept repeating: invoices that did not say what an item was used for, and exemption certificates scattered across three departments. Meanwhile, cash that should have funded a new tooling line sat locked up.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami membalik urutan kerja: berkas pemeriksaan disiapkan lebih dulu, klaim diajukan belakangan.</p>'
                .'<ul>'
                .'<li>Meninjau lebih dari 41.000 faktur pembelian terhadap aturan pembebasan di tiga negara bagian.</li>'
                .'<li>Bekerja dengan 63 pemasok untuk memperbaiki faktur dan memperbarui sertifikat pembebasan yang hilang atau kedaluwarsa.</li>'
                .'<li>Menghubungkan setiap barang yang diklaim dengan lini produksi, pesanan pembelian, dan bukti pembayarannya.</li>'
                .'<li>Mendampingi klien selama seluruh pemeriksaan refund, hingga pertemuan penutup.</li>'
                .'</ul>',
            'en' => '<p>We reversed the usual order: build the audit file first, file the claim second.</p>'
                .'<ul>'
                .'<li>Reviewed more than 41,000 purchase invoices against the exemption rules of three states.</li>'
                .'<li>Worked with 63 vendors to correct invoices and renew missing or expired exemption certificates.</li>'
                .'<li>Tied every claimed item to a production line, a purchase order and proof of payment.</li>'
                .'<li>Supported the client through the whole refund audit, up to the closing meeting.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Mengapa refund sebelumnya selalu terpotong</h2>'
                .'<p>Pemeriksaan refund pajak penjualan pada dasarnya menguji satu hal: apakah setiap dolar yang diklaim memang dibayar atas pembelian yang dibebaskan. Di Kestrel, masalahnya bukan niat, melainkan data. Bagian pembelian memegang pesanan, pabrik tahu kegunaan tiap barang, dan bagian keuangan menyimpan bukti pembayaran. Tidak ada yang melihat ketiganya sekaligus.</p>'
                .'<p>Akibatnya, setiap pemeriksaan refund berubah menjadi perburuan dokumen. Pemeriksa meminta sampel, tim mencari, dan setiap celah berakhir sebagai koreksi. Dua klaim sebelumnya kehilangan sekitar 18% nilainya dengan cara ini, dan uangnya pun datang lebih lambat.</p>'
                .'<h2>Minggu 1–6: menyusun berkas sebelum mengajukan</h2>'
                .'<p>Tim kami, dipimpin Senior Manager Refund dan Kredit, menarik tiga tahun data pembelian dan mengurutkannya menurut barang, kegunaan, dan negara bagian. 2,1% nilai faktur tidak dapat didukung, sebagian besar perkakas yang juga dipakai di luar produksi. Kami tidak menunggu pemeriksa menemukannya. Pemasok dihubungi satu per satu, dan faktur yang tidak bisa diperbaiki sengaja dikeluarkan dari klaim.</p>'
                .'<h2>Minggu 7–10: satu barang, satu berkas</h2>'
                .'<p>Kami menyusun indeks yang menghubungkan setiap barang yang diklaim dengan faktur, sertifikat pembebasan, dan tempatnya di lantai pabrik. Ketika pemeriksa meminta sampel, berkas lengkap tiba dalam hitungan jam, bukan minggu.</p>'
                .'<h2>Bulan 3–9: pemeriksaan tanpa drama</h2>'
                .'<p>Klaim diajukan pada bulan ketiga. Selama pemeriksaan, setiap permintaan data dijawab dalam dua hari kerja dan salah satu partner kami hadir di setiap pertemuan. Tidak ada temuan yang perlu diperdebatkan. Jumlah yang disetujui sama dengan jumlah yang diklaim, dan $2,4 juta masuk ke rekening perusahaan pada bulan kesembilan.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Refund yang lancar ditentukan jauh sebelum klaim diajukan. Kestrel kini memeriksa pajak yang ditagihkan pemasok setiap bulan, sehingga sebagian besar lebih bayar berhenti sebelum uangnya keluar.</p>',
            'en' => '<h2>Why earlier refunds kept getting cut</h2>'
                .'<p>A sales tax refund audit really tests one thing: whether every dollar claimed was paid on a purchase that qualifies for exemption. At Kestrel, the problem was never intent. It was data. Purchasing held the orders, the plants knew what each item was for and finance had the proof of payment. Nobody saw all three at once.</p>'
                .'<p>Every refund audit therefore turned into a document hunt. The auditor asked for samples, the team went searching, and every gap ended up as an adjustment. The two previous claims lost about 18% of their value this way, and the cash arrived later too.</p>'
                .'<h2>Weeks 1–6: build the file before filing</h2>'
                .'<p>Our team, led by our Senior Manager for Refunds and Credits, pulled three years of purchasing data and sorted it by item, use and state. 2.1% of invoice value could not be supported, mostly tools that were also used outside production. We did not wait for the auditor to find them. We contacted vendors one by one, and invoices that could not be fixed were deliberately left out of the claim.</p>'
                .'<h2>Weeks 7–10: one item, one file</h2>'
                .'<p>We built an index linking every claimed item to its invoice, its exemption certificate and its place on the shop floor. When the auditor asked for samples, complete sets arrived within hours rather than weeks.</p>'
                .'<h2>Months 3–9: an uneventful audit</h2>'
                .'<p>The claim went in during the third month. Throughout the audit, every data request was answered within two business days and one of our partners attended every meeting. There were no findings to argue over. The amount approved matched the amount claimed, and $2.4 million reached the company\'s account in month nine.</p>'
                .'<h2>What we learned</h2>'
                .'<p>A smooth refund is decided long before the claim is filed. Kestrel now checks the tax its vendors charge every month, so most overpayments stop before the money leaves.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 2.4,
                'prefix' => '$',
                'suffix' => ['id' => ' juta', 'en' => 'M'],
                'decimals' => 1,
                'label' => ['id' => 'refund pajak penjualan dibayarkan', 'en' => 'sales tax refund paid out'],
            ],
            [
                'value' => 100,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => ['id' => 'nilai klaim disetujui', 'en' => 'of the claim approved'],
            ],
            [
                'value' => 9,
                'prefix' => '',
                'suffix' => ['id' => ' bulan', 'en' => ' months'],
                'decimals' => 0,
                'label' => ['id' => 'dari awal kerja hingga dana cair', 'en' => 'from kickoff to cash in the bank'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Untuk pertama kalinya, pemeriksaan refund kami terasa membosankan. Semua yang diminta pemeriksa sudah ada di folder yang tepat.',
                'en' => 'For the first time, our refund audit was boring. Everything the auditor asked for was already in the right folder.',
            ],
            'author_name' => 'Laura Benedetti',
            'author_role' => [
                'id' => 'Chief Financial Officer, Kestrel Drivetrain, Inc.',
                'en' => 'Chief Financial Officer, Kestrel Drivetrain, Inc.',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Refund Pajak $2,4 Juta Tanpa Koreksi | Saka',
                'en' => 'Case Study: $2.4M Sales Tax Refund, Zero Adjustments',
            ],
            'description' => [
                'id' => 'Bagaimana produsen komponen otomotif mendapatkan refund pajak penjualan $2,4 juta dalam sembilan bulan tanpa koreksi, berkat peninjauan faktur di awal.',
                'en' => 'How an automotive parts manufacturer recovered a $2.4 million sales tax refund in nine months with no adjustments, by reviewing its invoices before filing.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'audit',
        'featured' => true,
        'client_name' => 'Lakemont Distributors',
        'industry' => ['id' => 'Distribusi Barang Konsumsi', 'en' => 'Consumer Goods Distribution'],
        'year' => 2024,
        'duration' => ['id' => '14 bulan', 'en' => '14 months'],
        'title' => [
            'id' => 'Usulan tagihan pajak $5,8 juta dipangkas 86% di tahap banding',
            'en' => 'A proposed $5.8 million tax bill cut by 86% at appeals',
        ],
        'slug' => ['id' => 'usulan-tagihan-pajak-dipangkas-86-persen', 'en' => 'proposed-tax-bill-cut-86-percent'],
        'summary' => [
            'id' => 'Pemeriksaan IRS menghasilkan usulan pajak dan denda $5,8 juta, sebagian besar dari biaya promosi yang dinilai tak berdasar. Dengan bukti yang disusun ulang, 86% dibatalkan tanpa perlu ke pengadilan.',
            'en' => 'An IRS audit proposed $5.8 million in tax and penalties, mostly from promotional costs deemed unsupported. With the evidence rebuilt, 86% of it was removed without going to court.',
        ],
        'challenge' => [
            'id' => '<p>Lakemont mendistribusikan barang konsumsi ke lebih dari 9.000 toko di wilayah Midwest. Potongan dagang dan biaya promosi untuk toko-toko itu adalah inti bisnisnya, tetapi dicatat di berbagai program penjualan yang tidak seragam.</p>'
                .'<p>Pemeriksa menolak sebagian besar biaya ini karena dianggap tidak punya bukti memadai. Ditambah denda, jumlah yang diusulkan mencapai $5,8 juta, hampir setara laba bersih dua tahun.</p>',
            'en' => '<p>Lakemont distributes consumer goods to more than 9,000 stores across the Midwest. Trade discounts and promotional spend for those stores are core to its business, but they were recorded across a patchwork of sales programs.</p>'
                .'<p>The examiner disallowed most of these costs as lacking adequate evidence. Together with penalties, the proposed amount came to $5.8 million, close to two years of net profit.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami masuk setelah pemeriksaan berakhir, ketika tenggat protes sudah berjalan.</p>'
                .'<ul>'
                .'<li>Memetakan setiap koreksi menurut dasar hukum, nilai, dan peluang berhasilnya.</li>'
                .'<li>Menyusun ulang 1.840 dokumen: perjanjian distribusi, program promosi, dan catatan pembayaran per toko.</li>'
                .'<li>Memisahkan potongan harga yang menjadi bagian penjualan dari biaya promosi yang perlu bukti tersendiri.</li>'
                .'<li>Mewakili klien di setiap pertemuan dengan petugas banding sampai penyelesaian ditandatangani.</li>'
                .'</ul>',
            'en' => '<p>We came in after the audit had closed, with the protest deadline already running.</p>'
                .'<ul>'
                .'<li>Mapped every adjustment by legal basis, amount and likelihood of success.</li>'
                .'<li>Rebuilt 1,840 documents: distribution agreements, promotion programs and payment records per store.</li>'
                .'<li>Separated price discounts that form part of the sale from promotional costs that need their own evidence.</li>'
                .'<li>Represented the client in every conference with the appeals officer until the settlement was signed.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Titik awal: laporan pemeriksaan sudah keluar</h2>'
                .'<p>Lakemont menghubungi kami dua minggu setelah menerima laporan pemeriksaan dan surat yang memberi waktu 30 hari untuk menanggapi. Pemeriksaannya sudah selesai, dan langkah berikutnya adalah protes tertulis ke IRS Independent Office of Appeals. Pekerjaan pertama kami adalah hal mendasar: mendapatkan perpanjangan tenggat secara tertulis, sehingga protes tidak disusun terburu-buru.</p>'
                .'<h2>Minggu 1–3: memilih yang layak diperjuangkan</h2>'
                .'<p>Tidak semua koreksi layak dilawan. Kami memetakan 23 koreksi ke dalam tiga kelompok: kuat, bisa dimenangkan dengan bukti tambahan, dan sebaiknya diterima. Dewan direksi menerimanya dalam satu halaman, termasuk biaya dan risiko bila berlanjut ke pengadilan. Keputusan untuk maju diambil dengan angka di depan mata.</p>'
                .'<h2>Minggu 4–10: argumen yang dibangun dari bukti</h2>'
                .'<p>Koreksi terbesar menyangkut potongan dagang. Kami menunjukkan bahwa sebagian besar potongan itu bagian dari harga jual dan tercantum di faktur, jadi mengurangi penjualan, bukan biaya promosi. Untuk sisanya, tim menyusun catatan per toko dari data transfer bank dan dokumen program penjualan.</p>'
                .'<h2>Bulan 3–14: proses banding</h2>'
                .'<p>Protes diajukan dalam tenggat yang sudah diperpanjang. Selama peninjauan, partner sengketa kami, yang dulu pemeriksa IRS, hadir di setiap pertemuan dan menjawab permintaan data dalam hitungan hari. Penyelesaiannya menghapus 86% dari jumlah yang diusulkan. Karena sisanya sebagian besar memang kami sarankan untuk diterima, klien memilih tidak membawa kasus ini ke pengadilan.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Sengketa dimenangkan dengan dokumen, bukan retorika. Lakemont kini mencatat biaya promosi per program, sehingga pemeriksaan berikutnya dimulai dari posisi yang jauh lebih kuat.</p>'
                .'<p>Memilih untuk tidak ke pengadilan juga bagian dari strategi. Perkara di US Tax Court bisa berjalan bertahun-tahun, dan nilai yang masih dipersoalkan kecil dibanding biaya dan ketidakpastiannya. Dewan direksi memilih menutup persoalan ini dan mencurahkan tenaga untuk membenahi prosesnya.</p>',
            'en' => '<h2>Starting point: the audit report was already out</h2>'
                .'<p>Lakemont called us two weeks after receiving the audit report and a letter giving it 30 days to respond. The audit was over, and the next step was a written protest to the IRS Independent Office of Appeals. Our first job was the basics: getting an extension of the deadline in writing, so the protest would not be rushed.</p>'
                .'<h2>Weeks 1–3: deciding what was worth fighting</h2>'
                .'<p>Not every adjustment deserves a fight. We mapped all 23 adjustments into three groups: strong, winnable with more evidence, and best accepted. The board received this on a single page, including the cost and risk of going on to court. The decision to proceed was made with the numbers in front of them.</p>'
                .'<h2>Weeks 4–10: arguments built on evidence</h2>'
                .'<p>The largest adjustment concerned trade discounts. We showed that most of them were part of the selling price and appeared on the invoices, so they reduced sales and were not promotional costs at all. For the remainder, the team built store-by-store records from bank transfers and sales program documents.</p>'
                .'<h2>Months 3–14: the appeal</h2>'
                .'<p>The protest was filed inside the extended deadline. Throughout the review, our controversy partner, himself a former IRS revenue agent, attended every conference and turned data requests around in days. The settlement removed 86% of the proposed amount. Because what remained was largely what we had advised accepting, the client chose not to take the case to court.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Disputes are won with documents, not rhetoric. Lakemont now records promotional spend program by program, so its next audit starts from a much stronger position.</p>'
                .'<p>Choosing not to go to court was part of the strategy too. A case in the US Tax Court can take years, and the amount still at stake was small relative to the cost and uncertainty. The board chose to close the matter and put its energy into fixing the process.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 86,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => ['id' => 'usulan pajak dan denda dihapus', 'en' => 'of the proposed amount removed'],
            ],
            [
                'value' => 5.0,
                'prefix' => '$',
                'suffix' => ['id' => ' juta', 'en' => 'M'],
                'decimals' => 1,
                'label' => ['id' => 'pajak dan denda yang tidak lagi ditagih', 'en' => 'in tax and penalties no longer owed'],
            ],
            [
                'value' => 1840,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'dokumen pendukung disusun ulang', 'en' => 'supporting documents rebuilt'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Saka tidak pernah menjanjikan menang di semua poin. Mereka menunjukkan mana yang layak diperjuangkan, dan hasilnya persis seperti yang mereka petakan di minggu ketiga.',
                'en' => 'Saka never promised to win every point. They showed us which ones were worth fighting, and the outcome was exactly what they mapped out in week three.',
            ],
            'author_name' => 'Greg Sutherland',
            'author_role' => ['id' => 'Presiden, Lakemont Distributors', 'en' => 'President, Lakemont Distributors'],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Usulan Pajak $5,8 Juta Dipangkas 86% | Saka',
                'en' => 'Case Study: $5.8M IRS Tax Bill Cut by 86% | Saka',
            ],
            'description' => [
                'id' => 'Distributor barang konsumsi menghadapi usulan pajak $5,8 juta dari IRS. Dengan bukti yang disusun ulang, 86% dihapus di tahap banding.',
                'en' => 'A consumer goods distributor faced a proposed $5.8 million IRS tax bill. With its evidence rebuilt, 86% of the amount was removed at the appeals stage.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'transfer-pricing',
        'featured' => true,
        'client_name' => 'Orvale Pharma',
        'industry' => ['id' => 'Farmasi', 'en' => 'Pharmaceuticals'],
        'year' => 2025,
        'duration' => ['id' => '11 minggu', 'en' => '11 weeks'],
        'title' => [
            'id' => 'Empat entitas, satu cerita transfer pricing dalam 11 minggu',
            'en' => 'Four entities, one coherent transfer pricing story in 11 weeks',
        ],
        'slug' => [
            'id' => 'dokumentasi-transfer-pricing-empat-entitas-farmasi',
            'en' => 'transfer-pricing-documentation-four-pharma-entities',
        ],
        'summary' => [
            'id' => 'Grup farmasi milik keluarga ini belum pernah menyusun dokumentasi transfer pricing ketika otoritas pajak Kanada menanyakan biaya manajemen. Dalam 11 minggu, grup ini memiliki Master File dan local file untuk empat entitas, semuanya dengan cerita yang sama.',
            'en' => 'This family-owned pharma group had never prepared transfer pricing documentation when the Canadian tax authority asked about management fees. In 11 weeks, it had a Master File and local files for four entities, all telling the same story.',
        ],
        'challenge' => [
            'id' => '<p>Grup Orvale terdiri atas pabrik dan induk usaha di New Jersey yang juga memberikan jasa manajemen, distributor di Kanada, unit pemasaran di Inggris, dan perusahaan pengadaan di Irlandia yang membeli bahan aktif farmasi. Transaksi antarperusahaan mencapai ratusan juta dolar setahun, tetapi harganya ditetapkan karena kebiasaan, bukan kebijakan.</p>'
                .'<p>Surat pertama meminta distributor Kanada menjelaskan biaya manajemen yang dibayarnya ke induk usaha. Bagian keuangan tidak punya bukti bahwa jasa itu memberi manfaat, dan perjanjian antarperusahaan belum diperbarui sejak 2017.</p>',
            'en' => '<p>The Orvale group comprises a manufacturer and parent company in New Jersey that also provides management services, a distributor in Canada, a marketing unit in the UK and an Irish procurement company that buys active pharmaceutical ingredients. Intercompany flows run to hundreds of millions of dollars a year, but prices were set by habit rather than policy.</p>'
                .'<p>The first letter asked the Canadian distributor to explain the management fees it paid to its parent. Finance had no evidence that the services delivered a benefit, and the intercompany agreements had not been updated since 2017.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami menjalankan tanggapan surat dan dokumentasi tahunan sebagai satu proyek, sehingga ceritanya tidak pernah saling bertentangan.</p>'
                .'<ul>'
                .'<li>Wawancara fungsional dengan 14 orang senior untuk memetakan fungsi, aset, dan risiko tiap entitas.</li>'
                .'<li>Menyusun berkas manfaat jasa manajemen: laporan kegiatan, notulen, dan alokasi biaya yang tahan uji.</li>'
                .'<li>Analisis kesebandingan untuk distribusi, jasa pemasaran, dan pengadaan bahan.</li>'
                .'<li>Memperbarui perjanjian antarperusahaan dan menulis kebijakan transfer pricing grup.</li>'
                .'</ul>',
            'en' => '<p>We ran the response to the letter and the annual documentation as one project, so the story would never contradict itself.</p>'
                .'<ul>'
                .'<li>Functional interviews with 14 senior people to map the functions, assets and risks of each entity.</li>'
                .'<li>Built a benefit file for management services: activity reports, minutes and a cost allocation that stands up to testing.</li>'
                .'<li>Comparability analysis for distribution, marketing services and ingredient procurement.</li>'
                .'<li>Updated the intercompany agreements and wrote a group transfer pricing policy.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Masalahnya cerita, bukan harga</h2>'
                .'<p>Sebagian besar harga antarperusahaan grup Orvale sebenarnya wajar. Yang tidak ada adalah penjelasan tertulis mengapa harga itu wajar. Bila setiap entitas menjawab pertanyaan pajak dengan versinya sendiri, ketidakkonsistenan itulah risiko yang sebenarnya.</p>'
                .'<p>Risikonya nyata. Tanpa dokumentasi, pemeriksa akan menguji setiap transaksi afiliasi menurut caranya sendiri, dan perusahaan berada di posisi bertahan. Bagi grup dengan transaksi afiliasi ratusan juta dolar setahun, selisih margin beberapa persen berarti koreksi bernilai jutaan.</p>'
                .'<h2>Minggu 1–2: menjawab surat dengan hati-hati</h2>'
                .'<p>Kami menyusun tanggapan dengan satu aturan sederhana: jangan mengatakan apa pun yang nantinya dibantah oleh dokumentasi tahunan. Kami menjelaskan jasa yang benar-benar diterima distributor, siapa yang mengerjakannya, dan bagaimana biayanya dialokasikan. Pertanyaan itu ditutup tanpa naik menjadi pemeriksaan.</p>'
                .'<h2>Minggu 3–7: memetakan grup</h2>'
                .'<p>Partner Transfer Pricing kami mewawancarai kepala produksi, pemasaran, pengadaan, dan keuangan. Hasilnya peta fungsional yang menunjukkan siapa yang menanggung risiko persediaan, siapa yang membangun merek, dan apa yang sebenarnya dilakukan perusahaan Irlandia itu. Peta tersebut menjadi tulang punggung Master File.</p>'
                .'<h2>Minggu 8–11: angka dan dokumen</h2>'
                .'<p>Analisis pembanding menunjukkan satu transaksi di luar rentang wajar: margin distributor terlalu tipis karena menanggung biaya promosi yang seharusnya menjadi beban induk usaha. Kebijakan harga diperbaiki untuk tahun berjalan, dan local file keempat entitas selesai di minggu ke-11, jauh sebelum tenggat ketersediaannya.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Dokumentasi transfer pricing paling berguna bila ditulis sebagai kebijakan, bukan laporan tahunan. Orvale kini meninjau harga antarperusahaan setiap kuartal, sehingga selisih kecil tidak pernah tumbuh menjadi sengketa besar. Dokumen yang sama kini memandu tim keuangan saat menyusun anggaran tahun depan.</p>',
            'en' => '<h2>The problem was the story, not the prices</h2>'
                .'<p>Most of the Orvale group\'s intercompany prices were actually reasonable. What was missing was a written explanation of why they were arm\'s length. If each entity answered tax questions with its own version, that inconsistency would be the real danger.</p>'
                .'<p>The risk was real. Without documentation, an examiner will test every related-party transaction on their own terms, leaving the company on the back foot. For a group with hundreds of millions of dollars in related-party flows each year, a margin gap of a few percentage points means adjustments worth millions.</p>'
                .'<h2>Weeks 1–2: answering the letter carefully</h2>'
                .'<p>We drafted the response on one simple rule: say nothing that the annual documentation would later contradict. We set out the services the distributor actually received, who performed them and how the costs were allocated. The request was closed without escalating to an audit.</p>'
                .'<h2>Weeks 3–7: mapping the group</h2>'
                .'<p>Our Transfer Pricing Partner interviewed the heads of production, marketing, procurement and finance. The result was a functional map showing who bears inventory risk, who builds the brands and what the Irish company really does. That map became the backbone of the Master File.</p>'
                .'<h2>Weeks 8–11: numbers and documents</h2>'
                .'<p>Benchmarking showed one transaction outside the arm\'s length range: the distributor\'s margin was too thin because it was carrying promotional costs that belonged to the parent. The pricing policy was corrected for the current year, and local files for all four entities were finished in week 11, well ahead of the deadline for having them in place.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Transfer pricing documentation is most valuable when it is written as a policy, not an annual report. Orvale now reviews intercompany prices every quarter, so small gaps never grow into large disputes. The same documents now guide the finance team when it builds next year\'s budget.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 4,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'entitas dengan local file lengkap', 'en' => 'entities with a complete local file'],
            ],
            [
                'value' => 11,
                'prefix' => '',
                'suffix' => ['id' => ' minggu', 'en' => ' weeks'],
                'decimals' => 0,
                'label' => ['id' => 'dari wawancara pertama hingga dokumen final', 'en' => 'from first interview to final documents'],
            ],
            [
                'value' => 410,
                'prefix' => '$',
                'suffix' => ['id' => ' juta', 'en' => 'M'],
                'decimals' => 0,
                'label' => ['id' => 'transaksi afiliasi setahun terdokumentasi', 'en' => 'of annual related-party transactions documented'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Untuk pertama kalinya, dewan direksi kami bisa membaca dokumen transfer pricing kami dan memahaminya. Itu sebabnya kebijakan barunya benar-benar dijalankan.',
                'en' => 'For the first time, our board could read our transfer pricing documents and understand them. That is why the new policy is actually being followed.',
            ],
            'author_name' => 'Helen Marchetti',
            'author_role' => ['id' => 'Direktur Keuangan Grup, Orvale Pharma', 'en' => 'Group Finance Director, Orvale Pharma'],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Transfer Pricing Grup Farmasi | Saka',
                'en' => 'Case Study: Transfer Pricing for a Pharma Group | Saka',
            ],
            'description' => [
                'id' => 'Grup farmasi menengah menyelesaikan Master File dan empat local file dalam 11 minggu, dan menjawab pertanyaan biaya manajemen tanpa pemeriksaan.',
                'en' => 'A mid-sized pharma group completed its Master File and four local files in 11 weeks, and closed a query on management fees without triggering an audit.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'coretax',
        'featured' => true,
        'client_name' => 'Harrow Metalworks, Inc.',
        'industry' => ['id' => 'Manufaktur Logam', 'en' => 'Metal Manufacturing'],
        'year' => 2025,
        'duration' => ['id' => '5 bulan', 'en' => '5 months'],
        'title' => [
            'id' => 'Tiga entitas di satu mesin pajak, tutup buku dari 9 ke 4 hari',
            'en' => 'Three entities on one tax engine, month-end close from 9 days to 4',
        ],
        'slug' => ['id' => 'otomasi-pajak-tiga-entitas-manufaktur', 'en' => 'tax-automation-three-manufacturing-entities'],
        'summary' => [
            'id' => 'Produsen logam dengan tiga entitas dan sekitar 12.000 faktur per bulan ini berhenti menghitung pajak penjualan secara manual. Pajak kini dihitung langsung di ERP, dan tutup buku bulanan turun dari sembilan menjadi empat hari kerja.',
            'en' => 'A metal manufacturer with three entities and around 12,000 invoices a month stopped working out sales tax by hand. Tax is now calculated inside the ERP, and the monthly close has dropped from nine business days to four.',
        ],
        'challenge' => [
            'id' => '<p>Setiap bulan, tim pajak Harrow yang beranggotakan tiga orang mengekspor data penjualan dari ERP, merapikannya di spreadsheet, dan mencari tarif pajak satu per satu. Sembilan hari pertama setiap bulan habis untuk administrasi.</p>'
                .'<p>Penjualan ke 22 negara bagian mengubah kerepotan itu menjadi risiko. Ribuan data pelanggan tidak punya alamat yang valid atau sertifikat pembebasan yang masih berlaku, dan tidak ada yang tahu siapa berwenang menyetujui laporan pajak mana.</p>',
            'en' => '<p>Harrow\'s three-person tax team spent every month exporting sales data from the ERP, tidying it in spreadsheets and looking up tax rates one by one. The first nine days of each month went on admin.</p>'
                .'<p>Selling into 22 states turned that chore into a risk. Thousands of customer records had no validated address or no current exemption certificate, and nobody could say for certain who was authorized to approve which return.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami memperlakukan otomasi sebagai proyek data dan proses, bukan sekadar pemasangan perangkat lunak.</p>'
                .'<ul>'
                .'<li>Membersihkan 8.600 data pelanggan dan pemasok, termasuk alamat, nomor identitas pajak, dan sertifikat pembebasan.</li>'
                .'<li>Memetakan peran dan hak akses: siapa yang menyiapkan, siapa yang mereview, siapa yang mengajukan.</li>'
                .'<li>Bekerja dengan vendor ERP untuk menghubungkan penagihan langsung ke mesin pajak.</li>'
                .'<li>Menjalankan uji paralel dua bulan, lalu mendampingi langsung selama tiga periode lapor pertama.</li>'
                .'</ul>',
            'en' => '<p>We treated automation as a data and process project, not just a software installation.</p>'
                .'<ul>'
                .'<li>Cleaned 8,600 customer and supplier records, including addresses, tax IDs and exemption certificates.</li>'
                .'<li>Mapped roles and access rights: who prepares, who reviews, who files.</li>'
                .'<li>Worked with the ERP vendor to connect invoicing directly to the tax engine.</li>'
                .'<li>Ran a two-month parallel test, then gave hands-on support for the first three filing periods.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Otomasi pajak adalah masalah data</h2>'
                .'<p>Saat proyek dimulai, Harrow mengira mesin pajak hanyalah perangkat lunak baru yang perlu dipelajari. Diagnosis dua minggu menunjukkan hal lain: 31% data pelanggan dan pemasok akan menghasilkan pajak yang salah karena alamat, kode, atau sertifikatnya tidak lengkap. Tanpa membenahi data, otomasi apa pun tidak akan berjalan.</p>'
                .'<p>Masalah kedua adalah akses. Beberapa orang berbagi satu login ke portal pajak negara bagian. Laporan dan pembayaran elektronik menuntut peran yang jelas bagi setiap pengguna, jadi soal siapa boleh melakukan apa harus beres sebelum hari pertama, bukan di minggu tenggat lapor.</p>'
                .'<h2>Bulan 1–2: data master dan peran</h2>'
                .'<p>Tim teknologi pajak kami bekerja dengan bagian penjualan untuk memperbarui 8.600 data. Pada saat yang sama, kami menyusun matriks peran untuk ketiga entitas: siapa pemilik tiap pendaftaran pajak, siapa yang menyiapkan laporan, dan siapa yang menyetujui pembayaran.</p>'
                .'<h2>Bulan 3: integrasi ERP</h2>'
                .'<p>Bersama vendor ERP klien, kami memetakan setiap kolom faktur ke mesin pajak. Aturan validasi dipasang di ERP, sehingga faktur dengan data yang kurang dihentikan sebelum terkirim, bukan dikoreksi sesudahnya.</p>'
                .'<h2>Bulan 4–5: uji paralel dan go-live</h2>'
                .'<p>Uji paralel dua bulan memunculkan 17 skenario yang perlu dibenahi, termasuk uang muka, retur, dan pengiriman langsung dari pemasok. Setelah go-live, tim kami siaga setiap hari kerja di minggu lapor. Sejak periode lapor ketiga, 99,4% faktur dihitung pajaknya dengan benar tanpa koreksi manual.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Kesiapan otomasi diukur dari mutu data dan kejelasan peran, bukan jam pelatihan. Tim pajak Harrow kini memakai lima hari yang kembali setiap bulan untuk menganalisis, bukan mengetik.</p>',
            'en' => '<h2>Tax automation is a data problem</h2>'
                .'<p>When the project started, Harrow assumed a tax engine was simply new software to learn. The two-week diagnosis showed otherwise: 31% of customer and supplier records would produce the wrong tax because an address, code or certificate was incomplete. Without fixing the data, no automation would work.</p>'
                .'<p>The second problem was access. Several people had been sharing a single login to the state tax portals. Electronic filing and payment call for clear roles for each user, so the question of who may do what had to be settled before day one, not in the week of a filing deadline.</p>'
                .'<h2>Months 1–2: master data and roles</h2>'
                .'<p>Our tax technology team worked with sales to update 8,600 records. In parallel, we drew up a role matrix for all three entities: who owns each tax registration, who prepares the returns and who approves the payments.</p>'
                .'<h2>Month 3: ERP integration</h2>'
                .'<p>With the client\'s ERP vendor, we mapped every invoice field to the tax engine. Validation rules were built into the ERP, so invoices with missing data are stopped before they go out rather than corrected afterwards.</p>'
                .'<h2>Months 4–5: parallel run and go-live</h2>'
                .'<p>Two months of parallel testing surfaced 17 scenarios that needed fixing, including down payments, returns and drop shipments. After go-live, our team was on call every business day of the filing week. From the third filing period on, 99.4% of invoices were taxed correctly with no manual correction.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Readiness for automation is measured in data quality and clear roles, not hours of training. Harrow\'s tax team now spends the five days it gets back each month analyzing, not typing.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 4,
                'prefix' => '',
                'suffix' => ['id' => ' hari', 'en' => ' days'],
                'decimals' => 0,
                'label' => ['id' => 'tutup buku bulanan, sebelumnya 9 hari', 'en' => 'month-end close, down from 9'],
            ],
            [
                'value' => 12000,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => [
                    'id' => 'faktur sebulan dihitung pajaknya langsung di ERP',
                    'en' => 'invoices a month taxed straight from the ERP',
                ],
            ],
            [
                'value' => 99.4,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 1,
                'label' => [
                    'id' => 'faktur berpajak benar tanpa koreksi manual',
                    'en' => 'of invoices taxed right with no manual correction',
                ],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Saka tidak datang membawa slide tentang perangkat lunak. Mereka datang dengan daftar 2.700 data pelanggan dan pemasok yang akan dikenai pajak keliru, beserta rencana memperbaikinya.',
                'en' => 'Saka didn\'t turn up with a slide deck about software. They turned up with a list of 2,700 customer and supplier records that would be taxed wrongly, and a plan to fix them.',
            ],
            'author_name' => 'Priscilla Yoon',
            'author_role' => ['id' => 'Tax Manager, Harrow Metalworks, Inc.', 'en' => 'Tax Manager, Harrow Metalworks, Inc.'],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Otomasi Pajak untuk Tiga Entitas | Saka',
                'en' => 'Case Study: Tax Automation for Three Entities | Saka',
            ],
            'description' => [
                'id' => 'Produsen logam memindahkan tiga entitas ke satu mesin pajak, menghitung pajak 12.000 faktur sebulan di ERP, dan memangkas tutup buku dari 9 ke 4 hari.',
                'en' => 'A metal manufacturer moved three entities to one tax engine, now taxes 12,000 invoices a month in its ERP, and cut its month-end close from nine days to four.',
            ],
        ],
    ],
    // REPLACE: klien, angka, dan testimoni fiktif.
    [
        'service' => 'planning',
        'featured' => false,
        'client_name' => 'Halvorsen Grain Co.',
        'industry' => ['id' => 'Agribisnis Biji-bijian', 'en' => 'Grain & Agribusiness'],
        'year' => 2024,
        'duration' => ['id' => '5 bulan', 'en' => '5 months'],
        'title' => [
            'id' => 'Eksposur pajak $14 juta terpetakan sebelum investor datang',
            'en' => '$14 million of tax exposure mapped before the investor arrived',
        ],
        'slug' => ['id' => 'tax-due-diligence-sebelum-investor-masuk', 'en' => 'tax-due-diligence-before-investor-entry'],
        'summary' => [
            'id' => 'Grup biji-bijian milik keluarga di Iowa bersiap menjual 35% sahamnya ke investor. Due diligence pajak dari sisi penjual memetakan eksposur $14 juta lebih dulu, sehingga negosiasi tidak dikendalikan temuan pihak lain.',
            'en' => 'A family-owned grain group in Iowa was preparing to sell a 35% stake to an investor. A sell-side tax due diligence mapped $14 million of exposure first, so the negotiation was not driven by someone else\'s findings.',
        ],
        'challenge' => [
            'id' => '<p>Grup Halvorsen terdiri atas perusahaan silo dan perusahaan pengolahan yang saling memperjualbelikan jagung dan kedelai setiap hari. Selama lebih dari 20 tahun, strukturnya tumbuh mengikuti kebutuhan operasional, bukan pajak.</p>'
                .'<p>Investor memberi waktu tiga minggu untuk due diligence. Dewan direksi tahu ada risiko tetapi tidak tahu besarnya, dan khawatir penasihat investor akan memakai setiap temuan untuk memangkas valuasi.</p>',
            'en' => '<p>The Halvorsen group consists of a grain elevator company and a processing company that trade corn and soybeans with each other every day. Over more than 20 years, the structure grew around operational needs rather than tax.</p>'
                .'<p>The investor allowed three weeks for due diligence. The board knew there were risks but not their size, and worried the investor\'s advisors would use every finding to cut the valuation.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami bekerja untuk penjual: temukan masalahnya lebih dulu, beri angka, lalu putuskan mana yang dibenahi dan mana yang diungkapkan.</p>'
                .'<ul>'
                .'<li>Due diligence pajak atas tiga tahun pajak yang masih terbuka untuk kedua entitas.</li>'
                .'<li>Kuantifikasi eksposur per isu, termasuk denda dan kemungkinannya.</li>'
                .'<li>Laporan pajak yang dibetulkan, pengungkapan sukarela ke negara bagian, dan dokumentasi harga transaksi biji-bijian.</li>'
                .'<li>Masukan pajak untuk klausul ganti rugi dan mekanisme escrow dalam perjanjian pembelian saham.</li>'
                .'</ul>',
            'en' => '<p>We worked for the seller: find the issues first, put a number on them, then decide what to fix and what to disclose.</p>'
                .'<ul>'
                .'<li>Tax due diligence across the three open tax years for both entities.</li>'
                .'<li>Quantified exposure issue by issue, including penalties and likelihood.</li>'
                .'<li>Amended returns, voluntary disclosures to states and pricing documentation for the grain transactions.</li>'
                .'<li>Tax input on the indemnity clauses and escrow mechanism in the stock purchase agreement.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Siapa yang lebih dulu menemukan masalah</h2>'
                .'<p>Dalam transaksi investasi, eksposur pajak hampir selalu ditemukan. Pertanyaannya hanya siapa yang menemukannya lebih dulu. Bila penasihat investor yang menemukan, angkanya cenderung dihitung dengan skenario terburuk dan langsung menjadi potongan harga.</p>'
                .'<h2>Minggu 1–3: due diligence untuk penjual</h2>'
                .'<p>Tim kami meninjau laporan pajak, data penggajian, dan transaksi antarperusahaan selama tiga tahun pajak terakhir. Kami menemukan tujuh isu dengan total eksposur $14 juta. Yang terbesar: harga biji-bijian antarperusahaan yang tidak terdokumentasi, dan penjualan ke negara bagian tempat grup ini belum pernah mendaftar.</p>'
                .'<p>Setiap isu kami beri tiga angka: pajaknya sendiri, potensi dendanya, dan kemungkinan isu itu benar-benar dipersoalkan. Dewan direksi tidak menerima daftar temuan yang menakutkan. Mereka menerima tabel prioritas yang bisa langsung ditindaklanjuti.</p>'
                .'<h2>Bulan 2–3: membenahi yang bisa dibenahi</h2>'
                .'<p>Untuk posisi yang sudah jelas, klien membetulkan laporan pajaknya secara sukarela dan mendatangi negara bagian terkait sebelum mereka yang menghubungi. Untuk harga biji-bijian, kami menyusun dokumentasi dan pembanding berdasarkan harga pasar yang dipublikasikan. Eksposur lain yang masih bisa diperdebatkan diungkapkan dalam laporan yang terukur.</p>'
                .'<h2>Bulan 4–5: dari laporan ke perjanjian</h2>'
                .'<p>Karena investor menerima peta eksposur yang lengkap dan terbuka, negosiasi bergeser dari potongan harga ke mekanisme perlindungan. Bersama mitra hukum kami, kami memberi masukan pajak untuk ganti rugi dengan batas per isu dan escrow bagi sisa eksposur. Investor menyelesaikan due diligence-nya sendiri tanpa temuan pajak baru, dan transaksi ditandatangani sesuai jadwal.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Due diligence sisi penjual bukan biaya tambahan. Itu alat negosiasi. Makin awal eksposur dipetakan, makin besar kendali pemilik atas harga. Bagi grup keluarga ini, itu juga pertama kalinya ada yang melihat posisi pajaknya secara utuh.</p>',
            'en' => '<h2>Who finds the problem first</h2>'
                .'<p>In an investment deal, tax exposure is almost always found. The only question is who finds it first. If the investor\'s advisors do, the number tends to be calculated on a worst-case basis and goes straight into a price cut.</p>'
                .'<h2>Weeks 1–3: due diligence for the seller</h2>'
                .'<p>Our team reviewed returns, payroll data and intercompany transactions across the last three tax years. We found seven issues worth a combined $14 million of exposure. The largest: undocumented intercompany pricing for grain, and sales into states where the group had never registered.</p>'
                .'<p>We gave every issue three numbers: the tax itself, the potential penalties and the likelihood of it actually being challenged. The board did not get a frightening list of findings. It got a priority table it could act on right away.</p>'
                .'<h2>Months 2–3: fixing what could be fixed</h2>'
                .'<p>Where the position was clear, the client amended its returns voluntarily and approached the states before they made contact. For grain pricing, we prepared documentation and a benchmark based on published market prices. The remaining, arguable exposures were disclosed in a measured report.</p>'
                .'<h2>Months 4–5: from report to agreement</h2>'
                .'<p>Because the investor received a complete and candid exposure map, the negotiation moved from price cuts to protection mechanisms. With our legal partner, we gave tax input on indemnities capped issue by issue and an escrow for the remaining exposure. The investor completed its own due diligence with no new tax findings, and the deal was signed on schedule.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Sell-side due diligence is not an extra cost. It is a negotiating tool. The earlier the exposure is mapped, the more control the owners keep over the price. For this family group, it was also the first time anyone had seen its tax position as a whole.</p>',
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'results' => [
            [
                'value' => 14,
                'prefix' => '$',
                'suffix' => ['id' => ' juta', 'en' => 'M'],
                'decimals' => 0,
                'label' => ['id' => 'eksposur dipetakan sebelum negosiasi', 'en' => 'of exposure mapped before negotiations'],
            ],
            [
                'value' => 3,
                'prefix' => '',
                'suffix' => ['id' => ' minggu', 'en' => ' weeks'],
                'decimals' => 0,
                'label' => ['id' => 'untuk due diligence dua entitas', 'en' => 'to complete due diligence on two entities'],
            ],
            [
                'value' => 0,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'temuan pajak baru dari pihak investor', 'en' => 'new tax findings from the investor\'s side'],
            ],
        ],
        'testimonial' => [
            'quote' => [
                'id' => 'Kami masuk ke meja negosiasi dengan angka kami sendiri. Itu mengubah seluruh dinamika transaksi.',
                'en' => 'We came to the table with our own numbers. That changed the whole dynamic of the deal.',
            ],
            'author_name' => 'Erik Halvorsen',
            'author_role' => ['id' => 'Chief Financial Officer, Halvorsen Grain Co.', 'en' => 'Chief Financial Officer, Halvorsen Grain Co.'],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Due Diligence Pajak Sisi Penjual | Saka',
                'en' => 'Case Study: Sell-Side Tax Due Diligence, Grain | Saka',
            ],
            'description' => [
                'id' => 'Grup biji-bijian milik keluarga memetakan eksposur pajak $14 juta sebelum investor masuk, membenahi yang bisa dibenahi, dan menutup transaksi tepat jadwal.',
                'en' => 'A family-owned grain group mapped $14 million of tax exposure before an investor came in, fixed what it could first, and signed the deal on schedule.',
            ],
        ],
    ],
];
