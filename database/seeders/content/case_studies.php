<?php

// GANTI: seluruh studi kasus di bawah ini fiktif (nama klien, angka, kutipan, dan narasi).
// Ganti dengan studi kasus asli yang sudah disetujui klien sebelum situs dipublikasikan.

return [
    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'vat-refund',
        'featured' => true,
        'client_name' => 'PT Arunika Komponen Otomotif',
        'industry' => [
            'id' => 'Manufaktur Komponen Otomotif',
            'en' => 'Automotive Components Manufacturing',
        ],
        'year' => 2025,
        'duration' => ['id' => '9 bulan', 'en' => '9 months'],
        'title' => [
            'id' => 'Restitusi PPN Rp12,4 miliar cair tanpa koreksi',
            'en' => 'IDR 12.4 bn VAT refund released with zero adjustments',
        ],
        'slug' => [
            'id' => 'restitusi-ppn-12-miliar-tanpa-koreksi',
            'en' => 'vat-refund-12-billion-zero-adjustments',
        ],
        'summary' => [
            'id' => 'Eksportir komponen otomotif ini dua kali menerima koreksi atas restitusi PPN-nya. Dengan rekonsiliasi sebelum pengajuan, klaim Rp12,4 miliar berikutnya cair penuh dalam 9 bulan.',
            'en' => 'This automotive parts exporter had seen its VAT refund claims cut twice. With the reconciliation done before filing, its next IDR 12.4 bn claim was paid in full within nine months.',
        ],
        'challenge' => [
            'id' => '<p>Sekitar 70% penjualan Arunika diekspor ke Thailand dan Jepang, sehingga PPN keluarannya kecil sementara PPN masukan atas bahan baku terus menumpuk. Lebih bayar adalah kondisi tetap, bukan kejadian sesekali.</p>'
                .'<p>Dua permohonan restitusi sebelumnya dikoreksi sekitar 18%. Penyebabnya berulang: faktur masukan dari pemasok yang tidak cocok dengan data DJP, dan dokumen ekspor yang tersebar di tiga departemen. Sementara itu, kas sebesar dua bulan biaya produksi tertahan.</p>',
            'en' => '<p>Around 70% of Arunika\'s sales are exported to Thailand and Japan, so its output VAT is small while input VAT on raw materials keeps building up. Being in a VAT overpayment position is the norm, not the exception.</p>'
                .'<p>Its two previous refund claims had been cut by about 18%. The causes kept repeating: input invoices from suppliers that did not match the tax office\'s data, and export documents scattered across three departments. Meanwhile, the equivalent of two months\' production costs sat locked up.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami membalik urutan kerja: berkas pemeriksaan disiapkan lebih dulu, permohonan diajukan belakangan.</p>'
                .'<ul>'
                .'<li>Rekonsiliasi lebih dari 41.000 faktur pajak masukan terhadap data pemasok di Coretax.</li>'
                .'<li>Menghubungi 63 pemasok untuk membetulkan faktur yang belum dilaporkan atau salah identitas.</li>'
                .'<li>Mencocokkan setiap PEB dengan invoice ekspor, dokumen pengapalan, dan bukti penerimaan bank.</li>'
                .'<li>Mendampingi seluruh rangkaian pemeriksaan restitusi hingga pembahasan akhir.</li>'
                .'</ul>',
            'en' => '<p>We reversed the usual order: build the audit file first, file the claim second.</p>'
                .'<ul>'
                .'<li>Reconciled more than 41,000 input VAT invoices against supplier data in Coretax.</li>'
                .'<li>Worked with 63 suppliers to correct invoices that were unreported or carried the wrong details.</li>'
                .'<li>Matched every export declaration (PEB) to its commercial invoice, shipping documents and bank receipt.</li>'
                .'<li>Supported the client through the whole refund audit, up to the closing discussion.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Mengapa restitusi sebelumnya selalu terpotong</h2>'
                .'<p>Pemeriksaan restitusi PPN pada dasarnya menguji satu hal: apakah setiap rupiah PPN masukan didukung faktur yang sah dan dilaporkan oleh penjualnya. Di Arunika, masalahnya bukan niat, tetapi data. Faktur masukan dicatat bagian pembelian, dokumen ekspor dipegang bagian logistik, dan bukti bank ada di bagian keuangan. Tidak ada satu orang pun yang melihat ketiganya bersamaan.</p>'
                .'<p>Akibatnya, setiap pemeriksaan restitusi berubah menjadi perburuan dokumen. Pemeriksa meminta sampel, tim mencari, dan setiap kekurangan berakhir sebagai koreksi. Dua klaim sebelumnya kehilangan sekitar 18% nilainya dengan cara ini, dan dananya pun cair lebih lambat.</p>'
                .'<h2>Minggu 1–6: membangun berkas sebelum mengajukan</h2>'
                .'<p>Tim kami, dipimpin Senior Manager PPN dan Restitusi, menarik seluruh data PPN masukan 12 masa pajak dan mencocokkannya dengan data yang dilaporkan pemasok. Hasilnya: 2,1% nilai faktur bermasalah, sebagian besar dari pemasok kecil yang terlambat melapor. Kami tidak menunggu pemeriksa menemukannya. Pemasok dihubungi satu per satu, dan faktur yang tidak bisa dibetulkan dikeluarkan dari klaim secara sadar.</p>'
                .'<h2>Minggu 7–10: satu ekspor, satu berkas</h2>'
                .'<p>Untuk sisi ekspor, kami menyusun indeks di mana setiap PEB terhubung dengan invoice, bill of lading, dan bukti penerimaan devisa. Pemeriksa yang meminta sampel bisa menerima dokumen lengkap dalam hitungan jam, bukan minggu.</p>'
                .'<h2>Bulan 3–9: pemeriksaan yang membosankan</h2>'
                .'<p>Permohonan diajukan pada bulan ketiga. Selama pemeriksaan, setiap permintaan data dijawab dalam dua hari kerja dan partner kami hadir di setiap pertemuan. Tidak ada temuan yang perlu diperdebatkan. Surat ketetapan terbit sesuai nilai yang diajukan, dan dana Rp12,4 miliar masuk ke rekening perusahaan pada bulan kesembilan.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Restitusi yang lancar ditentukan jauh sebelum permohonan diajukan. Arunika kini menjalankan rekonsiliasi faktur masukan setiap bulan, sehingga klaim berikutnya bisa disiapkan dalam hitungan minggu.</p>',
            'en' => '<h2>Why earlier refunds kept getting cut</h2>'
                .'<p>A VAT refund audit really tests one thing: whether every rupiah of input VAT is backed by a valid invoice that the seller has actually reported. At Arunika, the problem was never intent. It was data. Purchasing recorded the input invoices, logistics held the export documents and finance had the bank evidence. Nobody saw all three at once.</p>'
                .'<p>Every refund audit therefore turned into a document hunt. The auditor asked for samples, the team went searching, and every gap ended up as an adjustment. The two previous claims lost about 18% of their value this way, and the cash arrived later too.</p>'
                .'<h2>Weeks 1–6: build the file before filing</h2>'
                .'<p>Our team, led by our Senior Manager for VAT and Refunds, pulled input VAT data for 12 tax periods and matched it against what suppliers had reported. 2.1% of invoice value had problems, mostly from small suppliers who reported late. We did not wait for the auditor to find them. We contacted suppliers one by one, and invoices that could not be fixed were deliberately left out of the claim.</p>'
                .'<h2>Weeks 7–10: one export, one file</h2>'
                .'<p>On the export side, we built an index linking every export declaration to its invoice, bill of lading and proof of foreign currency receipt. When the auditor asked for samples, complete sets arrived within hours rather than weeks.</p>'
                .'<h2>Months 3–9: an uneventful audit</h2>'
                .'<p>The claim went in during the third month. Throughout the audit, every data request was answered within two working days and one of our partners attended every meeting. There were no findings to argue over. The assessment matched the amount claimed, and IDR 12.4 bn reached the company\'s account in month nine.</p>'
                .'<h2>What we learned</h2>'
                .'<p>A smooth refund is decided long before the claim is filed. Arunika now reconciles its input invoices every month, so the next claim can be ready in weeks.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 12.4, 'prefix' => 'Rp', 'suffix' => ['id' => ' M', 'en' => ' bn'], 'decimals' => 1, 'label' => ['id' => 'restitusi PPN dicairkan', 'en' => 'VAT refund released']],
            ['value' => 100, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'nilai klaim disetujui', 'en' => 'of the claim approved']],
            ['value' => 9, 'prefix' => '', 'suffix' => ['id' => ' bulan', 'en' => ' months'], 'decimals' => 0, 'label' => ['id' => 'dari pengajuan hingga dana cair', 'en' => 'from filing to cash in the bank']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Untuk pertama kalinya, pemeriksaan restitusi kami terasa membosankan. Semua yang diminta pemeriksa sudah ada di map yang tepat.',
                'en' => 'For the first time, our refund audit was boring. Everything the auditor asked for was already in the right folder.',
            ],
            'author_name' => 'Rina Susanti',
            'author_role' => [
                'id' => 'Direktur Keuangan, PT Arunika Komponen Otomotif',
                'en' => 'Finance Director, PT Arunika Komponen Otomotif',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Restitusi PPN Rp12,4 M Tanpa Koreksi | Saka',
                'en' => 'Case Study: IDR 12.4 bn VAT Refund, Zero Adjustments',
            ],
            'description' => [
                'id' => 'Bagaimana eksportir komponen otomotif mencairkan restitusi PPN Rp12,4 miliar dalam 9 bulan tanpa koreksi, berkat rekonsiliasi faktur sebelum pengajuan.',
                'en' => 'How an automotive parts exporter recovered an IDR 12.4 bn VAT refund in nine months with no adjustments, by reconciling its invoices before filing.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'audit',
        'featured' => true,
        'client_name' => 'PT Bahtera Niaga Distribusindo',
        'industry' => [
            'id' => 'Distribusi Barang Konsumsi',
            'en' => 'Consumer Goods Distribution',
        ],
        'year' => 2024,
        'duration' => ['id' => '14 bulan', 'en' => '14 months'],
        'title' => [
            'id' => 'Ketetapan pajak Rp27,8 miliar dipangkas 86% di tahap keberatan',
            'en' => 'An IDR 27.8 bn tax assessment cut by 86% at objection',
        ],
        'slug' => [
            'id' => 'ketetapan-pajak-27-miliar-dipangkas-86-persen',
            'en' => 'tax-assessment-27-billion-cut-86-percent',
        ],
        'summary' => [
            'id' => 'Pemeriksaan menghasilkan ketetapan Rp27,8 miliar, sebagian besar dari biaya promosi yang dianggap tak berdasar. Dengan bukti yang disusun ulang, 86% koreksi dibatalkan tanpa perlu banding.',
            'en' => 'An audit produced an IDR 27.8 bn assessment, mostly from promotional costs deemed unsupported. With the evidence rebuilt, 86% of the adjustments were overturned without going to appeal.',
        ],
        'challenge' => [
            'id' => '<p>Bahtera mendistribusikan barang konsumsi ke lebih dari 9.000 toko di Jawa dan Bali. Potongan dagang dan biaya promosi untuk toko adalah bagian inti bisnisnya, tetapi pencatatannya tersebar di program penjualan yang berbeda-beda.</p>'
                .'<p>Pemeriksa mengoreksi sebagian besar biaya tersebut karena dianggap tidak didukung daftar nominatif dan bukti yang memadai. Ditambah koreksi PPN dan sanksi, ketetapan mencapai Rp27,8 miliar, hampir setara laba bersih dua tahun.</p>',
            'en' => '<p>Bahtera distributes consumer goods to more than 9,000 shops across Java and Bali. Trade discounts and promotional spend for those shops are core to its business, but they were recorded across a patchwork of sales programmes.</p>'
                .'<p>The auditor disallowed most of these costs as unsupported by a nominative list and adequate evidence. Together with VAT adjustments and penalties, the assessment came to IDR 27.8 bn, close to two years of net profit.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami masuk setelah pembahasan akhir, dengan tenggat keberatan yang terus berjalan.</p>'
                .'<ul>'
                .'<li>Memetakan setiap pos koreksi menurut dasar hukum, nilai, dan peluang menangnya.</li>'
                .'<li>Menyusun ulang 1.840 dokumen: perjanjian distribusi, program promosi, dan bukti transfer per toko.</li>'
                .'<li>Membedakan potongan harga yang melekat pada transaksi dari biaya promosi yang wajib dinominatifkan.</li>'
                .'<li>Mendampingi pembahasan dengan penelaah keberatan hingga keputusan terbit.</li>'
                .'</ul>',
            'en' => '<p>We came in after the closing conference, with the objection deadline already running.</p>'
                .'<ul>'
                .'<li>Mapped every adjustment by legal basis, amount and likelihood of success.</li>'
                .'<li>Rebuilt 1,840 documents: distribution agreements, promotion programmes and transfer records per shop.</li>'
                .'<li>Separated price discounts that form part of the sale from promotional costs that require a nominative list.</li>'
                .'<li>Represented the client in every discussion with the objection reviewer until the decision was issued.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Titik awal: ketetapan sudah terbit</h2>'
                .'<p>Bahtera menghubungi kami dua minggu setelah surat ketetapan diterima. Pada tahap itu, pemeriksaan sudah selesai dan ruang untuk berargumen hanya tersisa di keberatan. Langkah pertama kami adalah memastikan hal mendasar: jumlah yang disetujui dalam pembahasan akhir dilunasi tepat waktu, agar keberatan memenuhi syarat formal.</p>'
                .'<h2>Minggu 1–3: memilah yang layak diperjuangkan</h2>'
                .'<p>Tidak semua koreksi pantas dilawan. Kami memetakan 23 pos koreksi dan membaginya menjadi tiga kelompok: kuat, bisa diperjuangkan dengan bukti tambahan, dan sebaiknya diterima. Direksi menerima peta ini dalam satu halaman, lengkap dengan risiko sanksi jika keberatan ditolak. Keputusan untuk melanjutkan diambil dengan angka di depan mata.</p>'
                .'<h2>Minggu 4–10: argumen berbasis bukti</h2>'
                .'<p>Koreksi terbesar menyangkut potongan dagang. Kami menunjukkan bahwa sebagian besar potongan tersebut melekat pada harga jual dan tercantum di faktur, sehingga bukan biaya promosi yang wajib dinominatifkan. Untuk sisanya, tim menyusun daftar nominatif per toko dari data transfer bank dan dokumen program penjualan.</p>'
                .'<h2>Bulan 3–14: proses keberatan</h2>'
                .'<p>Surat keberatan diajukan sebelum tenggat tiga bulan. Selama penelaahan, partner sengketa kami, mantan pemeriksa pajak, hadir di setiap pertemuan dan menjawab permintaan data dalam hitungan hari. Keputusan keberatan membatalkan 86% nilai koreksi. Karena sisa koreksi termasuk pos yang memang kami sarankan untuk diterima, klien memilih tidak melanjutkan ke banding.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Sengketa dimenangkan dengan dokumen, bukan dengan retorika. Bahtera kini memiliki prosedur pencatatan promosi per program, sehingga pemeriksaan berikutnya dimulai dari posisi yang lebih kuat.</p>'
                .'<p>Keputusan untuk tidak banding juga bagian dari strategi. Banding bisa memakan waktu bertahun-tahun di Pengadilan Pajak, sementara nilai yang tersisa kecil dibandingkan biaya dan ketidakpastiannya. Direksi memilih menutup perkara dan memusatkan energi pada perbaikan proses.</p>',
            'en' => '<h2>Starting point: the assessment was already out</h2>'
                .'<p>Bahtera called us two weeks after receiving the tax assessment. By then the audit was over, and the only room left to argue was an objection. Our first step was the basics: making sure the amount agreed at the closing conference was paid on time, so the objection would meet the formal requirements.</p>'
                .'<h2>Weeks 1–3: deciding what was worth fighting</h2>'
                .'<p>Not every adjustment deserves a fight. We mapped all 23 adjustments into three groups: strong, winnable with more evidence, and best accepted. The board received this on a single page, including the penalty risk if the objection failed. The decision to proceed was made with the numbers in front of them.</p>'
                .'<h2>Weeks 4–10: arguments built on evidence</h2>'
                .'<p>The largest adjustment concerned trade discounts. We showed that most of them were part of the selling price and appeared on the invoices, so they were not promotional costs requiring a nominative list. For the remainder, the team built a per-shop nominative list from bank transfer records and sales programme documents.</p>'
                .'<h2>Months 3–14: the objection</h2>'
                .'<p>The objection was filed inside the three-month window. Throughout the review, our disputes partner, himself a former tax auditor, attended every meeting and turned data requests around in days. The objection decision overturned 86% of the adjusted amount. Because what remained was largely what we had advised accepting, the client chose not to appeal.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Disputes are won with documents, not rhetoric. Bahtera now records promotional spend programme by programme, so its next audit starts from a much stronger position.</p>'
                .'<p>Choosing not to appeal was part of the strategy too. An appeal could have taken years at the Tax Court, and the amount still at stake was small relative to the cost and uncertainty. The board chose to close the matter and put its energy into fixing the process.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 86, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'nilai koreksi dibatalkan', 'en' => 'of adjustments overturned']],
            ['value' => 23.9, 'prefix' => 'Rp', 'suffix' => ['id' => ' M', 'en' => ' bn'], 'decimals' => 1, 'label' => ['id' => 'tagihan pajak yang tidak perlu dibayar', 'en' => 'in tax the client no longer owes']],
            ['value' => 1840, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'dokumen pendukung disusun ulang', 'en' => 'supporting documents rebuilt']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Saka tidak menjanjikan menang di semua pos. Mereka menunjukkan mana yang layak dilawan, dan hasilnya persis seperti yang mereka petakan di minggu ketiga.',
                'en' => 'Saka never promised to win every point. They showed us which ones were worth fighting, and the outcome was exactly what they mapped out in week three.',
            ],
            'author_name' => 'Hendra Gunawan Lim',
            'author_role' => [
                'id' => 'Direktur Utama, PT Bahtera Niaga Distribusindo',
                'en' => 'President Director, PT Bahtera Niaga Distribusindo',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Ketetapan Pajak Rp27,8 M Turun 86% | Saka',
                'en' => 'Case Study: IDR 27.8 bn Assessment Cut 86% | Saka',
            ],
            'description' => [
                'id' => 'Distributor barang konsumsi menghadapi ketetapan pajak Rp27,8 miliar. Dengan bukti yang disusun ulang, 86% koreksi dibatalkan di tahap keberatan.',
                'en' => 'A consumer goods distributor faced an IDR 27.8 bn tax assessment. With its evidence rebuilt, 86% of the adjustments were overturned at objection stage.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'transfer-pricing',
        'featured' => true,
        'client_name' => 'PT Kirana Medika Farma',
        'industry' => [
            'id' => 'Farmasi',
            'en' => 'Pharmaceuticals',
        ],
        'year' => 2025,
        'duration' => ['id' => '11 minggu', 'en' => '11 weeks'],
        'title' => [
            'id' => 'Empat entitas, satu dokumentasi transfer pricing dalam 11 minggu',
            'en' => 'Four entities, one coherent transfer pricing story in 11 weeks',
        ],
        'slug' => [
            'id' => 'dokumentasi-transfer-pricing-empat-entitas-farmasi',
            'en' => 'transfer-pricing-documentation-four-pharma-entities',
        ],
        'summary' => [
            'id' => 'Grup farmasi keluarga ini belum pernah memiliki dokumentasi transfer pricing, lalu menerima SP2DK soal biaya jasa manajemen. Dalam 11 minggu, Master File dan Local File empat entitas selesai dengan satu narasi yang konsisten.',
            'en' => 'This family-owned pharma group had never prepared transfer pricing documentation when an SP2DK letter arrived about management fees. In 11 weeks, it had a Master File and Local Files for four entities, all telling the same story.',
        ],
        'challenge' => [
            'id' => '<p>Grup Kirana terdiri atas pabrik, distributor, perusahaan induk yang memberikan jasa manajemen, dan unit pemasaran, ditambah perusahaan pengadaan bahan baku obat di Singapura. Transaksi antarentitas bernilai ratusan miliar rupiah per tahun, tetapi harganya ditetapkan dengan kebiasaan, bukan kebijakan.</p>'
                .'<p>SP2DK pertama meminta penjelasan atas biaya jasa manajemen yang dibayar pabrik kepada induk. Tim keuangan tidak memiliki bukti manfaat jasa, dan perjanjian antarperusahaan belum diperbarui sejak 2017.</p>',
            'en' => '<p>The Kirana group comprises a manufacturer, a distributor, a holding company providing management services and a marketing unit, plus a Singapore procurement company that buys active pharmaceutical ingredients. Intercompany flows run to hundreds of billions of rupiah a year, but prices were set by habit rather than policy.</p>'
                .'<p>The first SP2DK letter asked the manufacturer to explain the management fees it paid to the holding company. Finance had no evidence that the services delivered a benefit, and the intercompany agreements had not been updated since 2017.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami menangani tanggapan SP2DK dan dokumentasi tahunan sebagai satu proyek, agar ceritanya tidak saling bertentangan.</p>'
                .'<ul>'
                .'<li>Wawancara fungsional dengan 14 pimpinan untuk memetakan fungsi, aset, dan risiko tiap entitas.</li>'
                .'<li>Menyusun bukti manfaat jasa manajemen: laporan kegiatan, notulen, dan alokasi biaya yang dapat diuji.</li>'
                .'<li>Analisis kesebandingan untuk distribusi, manufaktur kontrak, dan pengadaan bahan baku.</li>'
                .'<li>Memperbarui perjanjian antarperusahaan dan menyusun kebijakan harga transfer grup.</li>'
                .'</ul>',
            'en' => '<p>We ran the SP2DK response and the annual documentation as one project, so the story would never contradict itself.</p>'
                .'<ul>'
                .'<li>Functional interviews with 14 senior people to map the functions, assets and risks of each entity.</li>'
                .'<li>Built a benefit file for management services: activity reports, minutes and a cost allocation that stands up to testing.</li>'
                .'<li>Comparability analysis for distribution, contract manufacturing and ingredient procurement.</li>'
                .'<li>Updated the intercompany agreements and wrote a group transfer pricing policy.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Masalahnya bukan harga, tetapi cerita</h2>'
                .'<p>Sebagian besar harga antarentitas di grup Kirana sebenarnya masuk akal. Yang tidak ada adalah penjelasan tertulis mengapa harga itu wajar. Ketika SP2DK datang, setiap entitas menjawab dengan versinya sendiri, dan di situlah risiko terbesar muncul.</p>'
                .'<p>Risikonya nyata. Tanpa dokumentasi, pemeriksa akan menguji kewajaran setiap transaksi afiliasi dengan pendekatannya sendiri, dan perusahaan berada di posisi bertahan. Untuk grup dengan transaksi afiliasi ratusan miliar rupiah per tahun, selisih margin beberapa persen saja sudah berarti koreksi bernilai miliaran.</p>'
                .'<h2>Minggu 1–2: menjawab SP2DK dengan hati-hati</h2>'
                .'<p>Tanggapan SP2DK kami susun dengan prinsip sederhana: tidak ada pernyataan yang nanti bertentangan dengan dokumentasi tahunan. Kami melampirkan uraian jasa yang benar-benar diterima pabrik, siapa yang mengerjakannya, dan dasar alokasi biayanya. Permintaan keterangan ditutup tanpa berlanjut ke pemeriksaan.</p>'
                .'<h2>Minggu 3–7: memetakan grup</h2>'
                .'<p>Partner Transfer Pricing kami mewawancarai pimpinan produksi, pemasaran, pengadaan, dan keuangan. Hasilnya adalah peta fungsi yang menjelaskan siapa menanggung risiko persediaan, siapa membangun merek, dan apa yang sebenarnya dilakukan perusahaan di Singapura. Peta ini menjadi tulang punggung Master File.</p>'
                .'<h2>Minggu 8–11: angka dan dokumen</h2>'
                .'<p>Analisis pembanding menunjukkan satu transaksi di luar rentang wajar: margin distributor terlalu tipis karena menanggung biaya promosi yang seharusnya milik pabrik. Kebijakan harga diperbaiki untuk tahun berjalan, dan Local File keempat entitas selesai pada minggu kesebelas, jauh sebelum batas waktu ketersediaannya.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Dokumentasi transfer pricing paling berharga saat disusun sebagai kebijakan, bukan sebagai laporan tahunan. Kirana kini meninjau harga antarentitasnya setiap kuartal, sehingga koreksi kecil tidak menumpuk menjadi sengketa besar. Dokumen yang sama kini juga menjadi acuan tim keuangan saat menyusun anggaran tahun berikutnya.</p>',
            'en' => '<h2>The problem was the story, not the prices</h2>'
                .'<p>Most of the Kirana group\'s intercompany prices were actually reasonable. What was missing was a written explanation of why they were arm\'s length. When the SP2DK letter arrived, each entity answered with its own version, and that inconsistency was the real risk.</p>'
                .'<p>The risk was real. Without documentation, an auditor will test every related-party transaction on their own terms, leaving the company on the back foot. For a group with hundreds of billions of rupiah in related-party flows each year, a margin gap of a few percentage points means adjustments worth billions.</p>'
                .'<h2>Weeks 1–2: answering the SP2DK carefully</h2>'
                .'<p>We drafted the response on one simple rule: say nothing that the annual documentation would later contradict. We set out the services the manufacturer actually received, who performed them and how the costs were allocated. The request was closed without escalating to an audit.</p>'
                .'<h2>Weeks 3–7: mapping the group</h2>'
                .'<p>Our Transfer Pricing Partner interviewed the heads of production, marketing, procurement and finance. The result was a functional map showing who bears inventory risk, who builds the brands and what the Singapore company really does. That map became the backbone of the Master File.</p>'
                .'<h2>Weeks 8–11: numbers and documents</h2>'
                .'<p>Benchmarking showed one transaction outside the arm\'s length range: the distributor\'s margin was too thin because it was carrying promotional costs that belonged to the manufacturer. The pricing policy was corrected for the current year, and Local Files for all four entities were finished in week 11, well ahead of the deadline for having them in place.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Transfer pricing documentation is most valuable when it is written as a policy, not an annual report. Kirana now reviews intercompany prices every quarter, so small gaps never grow into large disputes. The same documents now guide the finance team when it builds next year\'s budget.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 4, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'entitas dengan Local File lengkap', 'en' => 'entities with a complete Local File']],
            ['value' => 11, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'dari wawancara pertama hingga dokumen final', 'en' => 'from first interview to final documents']],
            ['value' => 640, 'prefix' => 'Rp', 'suffix' => ['id' => ' M', 'en' => ' bn'], 'decimals' => 0, 'label' => ['id' => 'transaksi afiliasi per tahun terdokumentasi', 'en' => 'of annual related-party transactions documented']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Untuk pertama kalinya, direksi bisa membaca dokumen transfer pricing kami dan mengerti isinya. Itu yang membuat kebijakan barunya benar-benar dijalankan.',
                'en' => 'For the first time, our board could read our transfer pricing documents and understand them. That is why the new policy is actually being followed.',
            ],
            'author_name' => 'Fransiska Dewi Halim',
            'author_role' => [
                'id' => 'Direktur Keuangan Grup, PT Kirana Medika Farma',
                'en' => 'Group Finance Director, PT Kirana Medika Farma',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Transfer Pricing Grup Farmasi | Saka',
                'en' => 'Case Study: Transfer Pricing for a Pharma Group | Saka',
            ],
            'description' => [
                'id' => 'Grup farmasi menengah menyusun Master File dan Local File untuk empat entitas dalam 11 minggu, sekaligus menutup SP2DK soal jasa manajemen tanpa pemeriksaan.',
                'en' => 'A mid-sized pharma group completed its Master File and four Local Files in 11 weeks, and closed an SP2DK on management fees without triggering an audit.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'coretax',
        'featured' => true,
        'client_name' => 'PT Prima Logam Sentosa',
        'industry' => [
            'id' => 'Manufaktur Logam',
            'en' => 'Metal Manufacturing',
        ],
        'year' => 2025,
        'duration' => ['id' => '5 bulan', 'en' => '5 months'],
        'title' => [
            'id' => 'Tiga entitas pindah ke Coretax, tutup buku dari 9 jadi 4 hari',
            'en' => 'Three entities onto Coretax, month-end close from 9 days to 4',
        ],
        'slug' => [
            'id' => 'migrasi-coretax-tiga-entitas-manufaktur',
            'en' => 'coretax-migration-three-manufacturing-entities',
        ],
        'summary' => [
            'id' => 'Produsen logam dengan tiga entitas dan sekitar 12.000 faktur per bulan ini bersiap pindah ke Coretax. Hasilnya, faktur terbit langsung dari ERP dan tutup buku bulanan turun dari 9 menjadi 4 hari kerja.',
            'en' => 'A metal manufacturer with three entities and around 12,000 invoices a month needed to get ready for Coretax. Invoices now flow straight from the ERP, and the monthly close has dropped from nine working days to four.',
        ],
        'challenge' => [
            'id' => '<p>Tim pajak Prima Logam terdiri atas tiga orang yang setiap bulan mengekspor data penjualan dari ERP, merapikannya di spreadsheet, lalu mengunggah faktur secara manual. Sembilan hari pertama setiap bulan habis untuk administrasi.</p>'
                .'<p>Peralihan ke Coretax mengubah format data, identitas lawan transaksi, dan pengaturan akses pengguna sekaligus. Ribuan data pelanggan belum memakai NPWP 16 digit atau NIK, dan belum ada yang tahu siapa yang berwenang menandatangani apa di sistem baru.</p>',
            'en' => '<p>Prima Logam\'s three-person tax team spent every month exporting sales data from the ERP, tidying it in spreadsheets and uploading invoices by hand. The first nine days of each month went on admin.</p>'
                .'<p>The move to Coretax changed data formats, counterparty identifiers and user access all at once. Thousands of customer records did not yet use the 16-digit tax ID or national ID number, and nobody knew who would be authorised to sign what in the new system.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami memperlakukan Coretax sebagai proyek data dan proses, bukan sekadar pelatihan aplikasi.</p>'
                .'<ul>'
                .'<li>Membersihkan 8.600 data induk pelanggan dan pemasok, termasuk NPWP 16 digit, NIK, dan NITKU cabang.</li>'
                .'<li>Memetakan peran dan hak akses: siapa menyiapkan, siapa meninjau, siapa menandatangani.</li>'
                .'<li>Bersama vendor ERP, membangun ekspor faktur langsung ke format impor Coretax.</li>'
                .'<li>Uji paralel dua bulan dan pendampingan intensif di tiga masa pajak pertama.</li>'
                .'</ul>',
            'en' => '<p>We treated Coretax as a data and process project, not just software training.</p>'
                .'<ul>'
                .'<li>Cleaned 8,600 customer and supplier master records, including 16-digit tax IDs, national ID numbers and branch identifiers (NITKU).</li>'
                .'<li>Mapped roles and access rights: who prepares, who reviews, who signs.</li>'
                .'<li>Worked with the ERP vendor to export invoices directly into Coretax\'s import format.</li>'
                .'<li>Ran a two-month parallel test, then gave hands-on support for the first three tax periods.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Coretax adalah masalah data</h2>'
                .'<p>Saat proyek dimulai, Prima Logam mengira Coretax hanyalah aplikasi baru yang perlu dipelajari. Diagnosis dua minggu pertama menunjukkan hal lain: 31% data induk pelanggan dan pemasok akan ditolak sistem karena identitasnya tidak lengkap atau tidak sesuai. Tanpa perbaikan data, otomatisasi apa pun akan gagal.</p>'
                .'<p>Masalah kedua adalah akses. Selama ini, satu akun dipakai bergantian oleh beberapa orang. Coretax menuntut peran dan otorisasi yang jelas untuk setiap pengguna, sehingga pertanyaan siapa boleh melakukan apa harus terjawab sebelum hari pertama, bukan di minggu tenggat pelaporan.</p>'
                .'<h2>Bulan 1–2: data induk dan peran</h2>'
                .'<p>Tim teknologi pajak kami bekerja bersama bagian penjualan untuk memperbarui 8.600 data induk. Pada saat yang sama, kami menyusun matriks peran untuk tiga entitas: siapa yang menjadi penanggung jawab di Coretax, siapa yang boleh menyiapkan faktur, dan siapa yang menandatangani dengan sertifikat elektronik.</p>'
                .'<h2>Bulan 3: integrasi ERP</h2>'
                .'<p>Bersama vendor ERP klien, kami memetakan setiap kolom faktur ke format impor Coretax. Aturan validasi dipasang di ERP, sehingga faktur yang datanya tidak lengkap tertahan sebelum diunggah, bukan ditolak sesudahnya.</p>'
                .'<h2>Bulan 4–5: uji paralel dan masa awal</h2>'
                .'<p>Dua bulan uji paralel menemukan 17 skenario yang perlu diperbaiki, antara lain uang muka, retur, dan faktur pengganti. Pada masa awal Coretax yang belum sepenuhnya stabil, tim kami siaga setiap hari kerja di minggu pelaporan. Sejak masa pajak ketiga, 99,4% faktur lolos validasi pada unggahan pertama.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Kesiapan Coretax diukur dari kualitas data dan kejelasan peran, bukan jumlah jam pelatihan. Tim pajak Prima Logam kini memakai lima hari yang kembali setiap bulan untuk menganalisis, bukan mengetik.</p>',
            'en' => '<h2>Coretax is a data problem</h2>'
                .'<p>When the project started, Prima Logam assumed Coretax was simply new software to learn. The two-week diagnosis showed otherwise: 31% of customer and supplier records would be rejected because their identifiers were incomplete or wrong. Without fixing the data, no automation would work.</p>'
                .'<p>The second problem was access. Several people had been sharing a single login. Coretax expects clear roles and authorisations for each user, so the question of who may do what had to be settled before day one, not in the week of a filing deadline.</p>'
                .'<h2>Months 1–2: master data and roles</h2>'
                .'<p>Our tax technology team worked with sales to update 8,600 master records. In parallel, we drew up a role matrix for all three entities: who acts as the responsible person in Coretax, who may prepare invoices and who signs them with the electronic certificate.</p>'
                .'<h2>Month 3: ERP integration</h2>'
                .'<p>With the client\'s ERP vendor, we mapped every invoice field to Coretax\'s import format. Validation rules were built into the ERP, so invoices with missing data are stopped before upload rather than rejected afterwards.</p>'
                .'<h2>Months 4–5: parallel run and go-live</h2>'
                .'<p>Two months of parallel testing surfaced 17 scenarios that needed fixing, including down payments, returns and replacement invoices. While Coretax was still settling in after launch, our team was on call every working day of the filing week. From the third tax period on, 99.4% of invoices passed validation on first upload.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Coretax readiness is measured in data quality and clear roles, not hours of training. Prima Logam\'s tax team now spends the five days it gets back each month analysing, not typing.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 4, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 0, 'label' => ['id' => 'tutup buku bulanan, sebelumnya 9 hari', 'en' => 'month-end close, down from 9']],
            ['value' => 12000, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'e-Faktur per bulan terbit langsung dari ERP', 'en' => 'e-invoices a month issued straight from the ERP']],
            ['value' => 99.4, 'prefix' => '', 'suffix' => '%', 'decimals' => 1, 'label' => ['id' => 'faktur lolos validasi pada unggahan pertama', 'en' => 'of invoices pass validation on first upload']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Saka tidak datang dengan presentasi tentang Coretax. Mereka datang dengan daftar 2.700 data pelanggan dan pemasok yang akan ditolak sistem, dan rencana untuk memperbaikinya.',
                'en' => 'Saka didn\'t turn up with a slide deck about Coretax. They turned up with a list of 2,700 customer and supplier records the system would reject, and a plan to fix them.',
            ],
            'author_name' => 'Dimas Aryo Nugroho',
            'author_role' => [
                'id' => 'Tax Manager, PT Prima Logam Sentosa',
                'en' => 'Tax Manager, PT Prima Logam Sentosa',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Migrasi Coretax Tiga Entitas | Saka',
                'en' => 'Case Study: Coretax Migration for Three Entities | Saka',
            ],
            'description' => [
                'id' => 'Produsen logam memindahkan tiga entitas ke Coretax, menerbitkan 12.000 faktur per bulan langsung dari ERP, dan memangkas tutup buku dari 9 menjadi 4 hari.',
                'en' => 'A metal manufacturer moved three entities onto Coretax, now issues 12,000 invoices a month from its ERP, and cut its month-end close from nine days to four.',
            ],
        ],
    ],

    // GANTI: klien fiktif, angka fiktif, testimoni fiktif.
    [
        'service' => 'planning',
        'featured' => false,
        'client_name' => 'PT Samudra Agro Nusantara',
        'industry' => [
            'id' => 'Agribisnis Kelapa Sawit',
            'en' => 'Palm Oil Agribusiness',
        ],
        'year' => 2024,
        'duration' => ['id' => '5 bulan', 'en' => '5 months'],
        'title' => [
            'id' => 'Eksposur pajak Rp41 miliar dipetakan sebelum investor masuk',
            'en' => 'IDR 41 bn of tax exposure mapped before the investor arrived',
        ],
        'slug' => [
            'id' => 'tax-due-diligence-sebelum-investor-masuk',
            'en' => 'tax-due-diligence-before-investor-entry',
        ],
        'summary' => [
            'id' => 'Grup sawit keluarga di Sumatera Utara bersiap menerima investor untuk 35% saham. Due diligence pajak dari sisi penjual memetakan eksposur Rp41 miliar lebih dulu, sehingga negosiasi tidak dikendalikan temuan pihak lain.',
            'en' => 'A family-owned palm oil group in North Sumatra was preparing to sell a 35% stake to an investor. A vendor-side tax due diligence mapped IDR 41 bn of exposure first, so the negotiation was not driven by someone else\'s findings.',
        ],
        'challenge' => [
            'id' => '<p>Grup Samudra terdiri atas perusahaan perkebunan dan perusahaan pabrik kelapa sawit yang saling bertransaksi tandan buah segar setiap hari. Selama 20 tahun, struktur ini tumbuh mengikuti kebutuhan operasional, bukan pertimbangan pajak.</p>'
                .'<p>Investor memberi waktu due diligence tiga minggu. Direksi tahu ada risiko, tetapi tidak tahu besarnya, dan khawatir temuan konsultan investor akan langsung dipakai untuk memotong valuasi.</p>',
            'en' => '<p>The Samudra group consists of a plantation company and a palm oil mill company that trade fresh fruit bunches with each other every day. Over 20 years, the structure grew around operational needs rather than tax.</p>'
                .'<p>The investor allowed three weeks for due diligence. The board knew there were risks but not their size, and worried the investor\'s advisers would use every finding to cut the valuation.</p>',
        ],
        'solution' => [
            'id' => '<p>Kami bekerja dari sisi penjual: temukan lebih dulu, kuantifikasi, lalu putuskan mana yang dibereskan dan mana yang diungkapkan.</p>'
                .'<ul>'
                .'<li>Tax due diligence atas tiga tahun pajak yang masih terbuka untuk kedua entitas.</li>'
                .'<li>Kuantifikasi eksposur per isu, lengkap dengan sanksi dan peluang terjadinya.</li>'
                .'<li>Pembetulan SPT dan penyusunan dokumentasi transfer pricing untuk transaksi tandan buah segar.</li>'
                .'<li>Masukan pajak untuk klausul ganti rugi dan mekanisme escrow dalam perjanjian jual beli saham.</li>'
                .'</ul>',
            'en' => '<p>We worked for the seller: find the issues first, put a number on them, then decide what to fix and what to disclose.</p>'
                .'<ul>'
                .'<li>Tax due diligence across the three open tax years for both entities.</li>'
                .'<li>Quantified exposure issue by issue, including penalties and likelihood.</li>'
                .'<li>Amended returns and transfer pricing documentation for the fresh fruit bunch transactions.</li>'
                .'<li>Tax input on the indemnity clauses and escrow mechanism in the share purchase agreement.</li>'
                .'</ul>',
        ],
        'body' => [
            'id' => '<h2>Siapa yang menemukan masalah lebih dulu</h2>'
                .'<p>Dalam transaksi investasi, eksposur pajak hampir selalu ditemukan. Pertanyaannya hanya siapa yang menemukannya lebih dulu. Jika konsultan investor yang menemukan, angkanya cenderung dihitung dengan skenario terburuk dan langsung masuk ke potongan harga.</p>'
                .'<h2>Minggu 1–3: due diligence dari sisi penjual</h2>'
                .'<p>Tim kami meninjau SPT, data pemotongan, dan transaksi antarentitas untuk tiga tahun pajak terakhir. Kami menemukan tujuh isu dengan total eksposur Rp41 miliar. Yang terbesar: harga tandan buah segar antarentitas yang tidak terdokumentasi, serta pemotongan PPh atas jasa kontraktor dan sewa alat berat yang tidak konsisten.</p>'
                .'<p>Setiap isu kami beri tiga angka: pokok pajak, potensi sanksi, dan peluang isu itu benar-benar dipersoalkan. Direksi tidak menerima daftar temuan yang menakutkan, tetapi tabel prioritas yang bisa langsung diputuskan.</p>'
                .'<h2>Bulan 2–3: membereskan yang bisa dibereskan</h2>'
                .'<p>Untuk isu yang jelas, klien membetulkan SPT secara sukarela, sebelum ada pemeriksaan. Untuk harga tandan buah segar, kami menyusun dokumentasi transfer pricing dan analisis pembanding berdasarkan harga acuan pasar. Sisa eksposur yang masih bisa diperdebatkan kami ungkapkan dalam laporan yang terukur.</p>'
                .'<h2>Bulan 4–5: dari laporan ke perjanjian</h2>'
                .'<p>Karena investor menerima peta eksposur yang lengkap dan jujur, negosiasi bergeser dari potongan harga ke mekanisme perlindungan. Bersama mitra hukum, kami memberi masukan pajak untuk klausul ganti rugi yang dibatasi per isu dan escrow untuk eksposur yang tersisa. Investor menuntaskan due diligence-nya tanpa temuan pajak baru, dan transaksi ditandatangani sesuai jadwal.</p>'
                .'<h2>Pelajaran</h2>'
                .'<p>Due diligence dari sisi penjual bukan biaya tambahan, melainkan alat negosiasi. Semakin awal eksposur dipetakan, semakin besar kendali pemilik atas harga. Bagi grup keluarga ini, prosesnya juga menjadi kesempatan pertama melihat posisi pajak grup secara utuh.</p>',
            'en' => '<h2>Who finds the problem first</h2>'
                .'<p>In an investment deal, tax exposure is almost always found. The only question is who finds it first. If the investor\'s advisers do, the number tends to be calculated on a worst-case basis and goes straight into a price cut.</p>'
                .'<h2>Weeks 1–3: due diligence for the seller</h2>'
                .'<p>Our team reviewed returns, withholding data and intercompany transactions across the last three tax years. We found seven issues worth a combined IDR 41 bn of exposure. The largest: undocumented intercompany pricing for fresh fruit bunches, and inconsistent withholding on contractor services and heavy equipment rental.</p>'
                .'<p>We gave every issue three numbers: the tax itself, the potential penalties and the likelihood of it actually being challenged. The board did not get a frightening list of findings. It got a priority table it could act on straight away.</p>'
                .'<h2>Months 2–3: fixing what could be fixed</h2>'
                .'<p>Where the position was clear, the client amended its returns voluntarily, before any audit. For fresh fruit bunch pricing, we prepared transfer pricing documentation and a benchmark based on market reference prices. The remaining, arguable exposures were disclosed in a measured report.</p>'
                .'<h2>Months 4–5: from report to agreement</h2>'
                .'<p>Because the investor received a complete and candid exposure map, the negotiation moved from price cuts to protection mechanisms. With our legal partner, we gave tax input on indemnities capped issue by issue and an escrow for the remaining exposure. The investor completed its own due diligence with no new tax findings, and the deal was signed on schedule.</p>'
                .'<h2>What we learned</h2>'
                .'<p>Vendor due diligence is not an extra cost. It is a negotiating tool. The earlier the exposure is mapped, the more control the owners keep over the price. For this family group, it was also the first time anyone had seen its tax position as a whole.</p>',
        ],
        'results' => [
            // GANTI: angka hasil fiktif.
            ['value' => 41, 'prefix' => 'Rp', 'suffix' => ['id' => ' M', 'en' => ' bn'], 'decimals' => 0, 'label' => ['id' => 'eksposur dipetakan sebelum negosiasi', 'en' => 'of exposure mapped before negotiations']],
            ['value' => 3, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'untuk due diligence dua entitas', 'en' => 'to complete due diligence on two entities']],
            ['value' => 0, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'temuan pajak baru dari pihak investor', 'en' => 'new tax findings from the investor\'s side']],
        ],
        // GANTI: testimoni fiktif.
        'testimonial' => [
            'quote' => [
                'id' => 'Kami masuk ke meja negosiasi dengan angka kami sendiri. Itu mengubah seluruh dinamika transaksi.',
                'en' => 'We came to the table with our own numbers. That changed the whole dynamic of the deal.',
            ],
            'author_name' => 'Martinus Sihombing',
            'author_role' => [
                'id' => 'Chief Financial Officer, PT Samudra Agro Nusantara',
                'en' => 'Chief Financial Officer, PT Samudra Agro Nusantara',
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus: Tax Due Diligence Grup Sawit | Saka',
                'en' => 'Case Study: Vendor Tax Due Diligence, Palm Oil | Saka',
            ],
            'description' => [
                'id' => 'Grup sawit keluarga memetakan eksposur pajak Rp41 miliar sebelum investor masuk, membereskannya lebih dulu, dan menandatangani transaksi sesuai jadwal.',
                'en' => 'A family-owned palm oil group mapped IDR 41 bn of tax exposure before an investor came in, fixed what it could first, and signed the deal on schedule.',
            ],
        ],
    ],
];
