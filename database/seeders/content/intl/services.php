<?php

/*
 * Konten contoh edisi internasional (Saka Tax Advisors LLC, Chicago). Struktur sama dengan ../services.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    // REPLACE: layanan contoh; seluruh statistik fiktif.
    [
        'key' => 'compliance',
        'icon' => 'ClipboardCheck',
        'featured' => true,
        'title' => ['id' => 'Kepatuhan Pajak Korporat', 'en' => 'Corporate Tax Compliance'],
        'slug' => ['id' => 'kepatuhan-pajak-korporat', 'en' => 'corporate-tax-compliance'],
        'excerpt' => [
            'id' => 'Laporan pajak penghasilan dan pajak penjualan disiapkan, direview partner, dan diajukan tepat waktu. Tim keuangan Anda fokus pada bisnis, bukan pada tenggat.',
            'en' => 'Income and sales tax returns prepared, partner-reviewed and filed on time, so your finance team runs the business instead of chasing deadlines.',
        ],
        'problem' => [
            'id' => '<p>Setiap bulan tim pajak Anda berpacu dengan kalender: pajak penjualan di belasan negara bagian, setoran pajak gaji, dan estimasi pajak kuartalan, sambil menutup buku. Rekonsiliasi tertunda, dan selisih kecil baru terlihat ketika surat dari otoritas pajak datang.</p>'
                .'<p>Tim internal dua orang tidak punya waktu untuk mengikuti setiap perubahan aturan federal dan negara bagian. Satu pendaftaran yang terlewat atau satu setoran yang terlambat bisa berujung denda, bunga, dan pertanyaan sulit dari auditor laporan keuangan Anda.</p>',
            'en' => '<p>Every month your tax team races the calendar: sales tax in a dozen states, payroll deposits and quarterly estimates, all while closing the books. Reconciliations slip, and small differences only surface when a notice arrives.</p>'
                .'<p>A two-person in-house team has no time to keep up with every federal and state rule change. One missed registration or one late deposit can turn into penalties, interest and awkward questions from your financial statement auditor.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami memasang kalender kepatuhan untuk setiap entitas dan negara bagian, menyiapkan atau mereview setiap laporan pajak, dan merekonsiliasi angkanya dengan buku besar sebelum diajukan. Partner yang sama menandatangani setiap review, sehingga konteks bisnis Anda tidak hilang di tengah jalan.</p>'
                .'<ul>'
                .'<li>Kalender tenggat per entitas dan negara bagian, dengan pengingat tujuh dan tiga hari sebelumnya</li>'
                .'<li>Rekonsiliasi bulanan pajak penjualan dan pajak gaji terhadap buku besar</li>'
                .'<li>Review laporan pajak penghasilan federal dan negara bagian, termasuk selisih komersial-fiskal dan kredit pajak</li>'
                .'<li>Tinjauan nexus tahunan: di mana Anda berjualan, mempekerjakan orang, dan menyimpan barang, serta di mana Anda wajib lapor</li>'
                .'</ul>',
            'en' => '<p>We set up a compliance calendar for each entity and state, prepare or review every return, and reconcile the tax figures to your ledger before anything is filed. The same partner signs off every review, so the context of your business is never lost along the way.</p>'
                .'<ul>'
                .'<li>A deadline calendar by entity and state, with reminders seven and three days out</li>'
                .'<li>Monthly reconciliation of sales and payroll taxes to the general ledger</li>'
                .'<li>Review of federal and state income tax returns, including book-tax differences and tax credits</li>'
                .'<li>An annual nexus review: where you sell, employ and store goods, and where that means you must file</li>'
                .'</ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan kepatuhan yang dapat diprediksi: setiap laporan pajak diajukan sebelum tenggat, setiap angka punya kertas kerja, dan setiap selisih dijelaskan sebelum ada yang bertanya.</p>'
                .'<p>Ketika surat atau pemberitahuan pemeriksaan datang, dokumen pendukung sudah tersusun, sehingga respons Anda cepat dan konsisten.</p>',
            'en' => '<p>You get compliance you can predict: every return filed ahead of the deadline, every number backed by a working paper, and every difference explained before anyone asks.</p>'
                .'<p>When a notice or an audit letter arrives, the supporting documents are already in order, so your response is fast and consistent.</p>',
        ],
        'industries' => [
            'id' => [
                'Manufaktur',
                'Distribusi & Perdagangan',
                'Logistik',
                'Farmasi & Kesehatan',
                'Teknologi',
            ],
            'en' => [
                'Manufacturing',
                'Distribution & Trading',
                'Logistics',
                'Pharmaceuticals & Healthcare',
                'Technology',
            ],
        ],
        'deliverables' => [
            'id' => [
                'Kalender kepatuhan per entitas dan negara bagian',
                'Laporan pajak penjualan bulanan siap diajukan',
                'Laporan pajak penghasilan federal dan negara bagian',
                'Kertas kerja rekonsiliasi bulanan',
                'Laporan nexus tahunan',
                'Ringkasan risiko kuartalan untuk direksi',
            ],
            'en' => [
                'Compliance calendar by entity and state',
                'Monthly sales tax returns, ready to file',
                'Federal and state income tax returns with working papers',
                'Monthly reconciliation working papers',
                'Annual nexus report',
                'Quarterly risk summary for the board',
            ],
        ],
        'process' => [
            'id' => [
                [
                    'title' => 'Diagnosis',
                    'text' => 'Kami mereview laporan pajak 12 bulan terakhir terhadap laporan keuangan Anda dan mendaftar celah yang perlu dibereskan lebih dulu.',
                ],
                [
                    'title' => 'Desain',
                    'text' => 'Kalender, pembagian peran, dan format data dari ERP disepakati bersama tim Anda.',
                ],
                [
                    'title' => 'Eksekusi',
                    'text' => 'Laporan pajak disiapkan atau direview, direkonsiliasi, lalu diajukan sebelum setiap tenggat.',
                ],
                [
                    'title' => 'Kawal',
                    'text' => 'Tinjauan nexus tahunan, ringkasan risiko kuartalan, dan pembaruan aturan yang benar-benar berdampak bagi Anda.',
                ],
            ],
            'en' => [
                [
                    'title' => 'Diagnose',
                    'text' => 'We review the last 12 months of returns against your financial statements and list the gaps to fix first.',
                ],
                [
                    'title' => 'Design',
                    'text' => 'We agree on the calendar, the division of roles and the data format from your ERP with your team.',
                ],
                [
                    'title' => 'Deliver',
                    'text' => 'Returns are prepared or reviewed, reconciled and filed ahead of every deadline.',
                ],
                [
                    'title' => 'Safeguard',
                    'text' => 'An annual nexus review, a quarterly risk summary and the rule changes that actually affect you.',
                ],
            ],
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'highlights' => [
            [
                'value' => 1200,
                'prefix' => '',
                'suffix' => '+',
                'decimals' => 0,
                'label' => ['id' => 'laporan pajak ditangani setiap tahun', 'en' => 'returns handled every year'],
            ],
            [
                'value' => 100,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => [
                    'id' => 'laporan klien retainer diajukan sebelum tenggat',
                    'en' => 'of retainer clients\' returns filed before the deadline',
                ],
            ],
            [
                'value' => 5,
                'prefix' => '',
                'suffix' => ['id' => ' hari', 'en' => ' days'],
                'decimals' => 0,
                'label' => [
                    'id' => 'sebelum tenggat, laporan bulanan sudah siap direview',
                    'en' => 'before each deadline, monthly returns are ready for review',
                ],
            ],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apakah Saka mengambil alih seluruh pelaporan, atau hanya mereview?',
                    'en' => 'Does Saka take over all filings, or only review them?',
                ],
                'answer' => [
                    'id' => 'Keduanya bisa. Banyak klien memakai model review: tim internal menyiapkan, lalu kami memeriksa dan memberi catatan sebelum diajukan. Untuk entitas tanpa staf pajak, kami menyiapkan laporan pajaknya dan mengajukannya secara elektronik dengan otorisasi Anda. Model dan batas tanggung jawabnya ditetapkan di surat perikatan.',
                    'en' => 'Either. Many clients use a review model: the in-house team prepares, and we check and comment before filing. For entities without tax staff, we prepare the returns and e-file them with your authorization. The model and the limits of responsibility are set out in the engagement letter.',
                ],
            ],
            [
                'question' => ['id' => 'Apa itu nexus dan mengapa penting?', 'en' => 'What is nexus and why does it matter?'],
                'answer' => [
                    'id' => 'Nexus adalah keterkaitan yang memberi suatu negara bagian hak untuk mewajibkan Anda lapor dan membayar pajak. Nexus bisa timbul dari kantor, karyawan yang bekerja jarak jauh, persediaan di gudang, atau sekadar volume penjualan ke negara bagian itu. Aturannya berbeda di tiap negara bagian dan tiap jenis pajak, jadi kami memeriksanya ulang setiap tahun dan memberi tahu di mana Anda perlu mendaftar.',
                    'en' => 'Nexus is the connection that gives a state the right to make you file and pay tax. It can come from an office, a remote employee, inventory in a warehouse or simply the volume of sales into the state. The rules differ by state and by tax, so we retest them every year and tell you where registration is due.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana jika kami menemukan kesalahan di laporan pajak lama?',
                    'en' => 'What if we find an error in a past return?',
                ],
                'answer' => [
                    'id' => 'Kebanyakan laporan pajak bisa dibetulkan. Laporan pajak penghasilan federal umumnya dapat diubah untuk mengklaim refund dalam tiga tahun sejak diajukan, dan kekurangan bayar sebaiknya dibetulkan lebih cepat. Kami menghitung dampaknya lebih dulu, lalu menyarankan apakah perlu dibetulkan dan kapan. Membetulkan kesalahan sebelum otoritas pajak menghubungi Anda biasanya jauh lebih murah daripada koreksi hasil pemeriksaan.',
                    'en' => 'Most returns can be amended. A federal income tax return can generally be amended to claim a refund within three years of filing, and an underpayment is best corrected sooner. We quantify the impact first, then advise whether to amend and when. Fixing an error before the tax authority contacts you is usually far cheaper than an audit adjustment.',
                ],
            ],
            [
                'question' => ['id' => 'Data apa yang perlu kami kirim setiap bulan?', 'en' => 'What data do we need to send each month?'],
                'answer' => [
                    'id' => 'Umumnya buku besar, data penjualan per negara bagian, faktur pembelian, laporan penggajian, dan sertifikat pembebasan yang Anda terima dari pelanggan. Kami menyepakati format ekspor dari ERP Anda sejak awal, sehingga tidak ada data yang diketik dua kali. Batas kirim data ditetapkan beberapa hari sebelum setiap tenggat lapor.',
                    'en' => 'Typically the general ledger, sales by state, purchase invoices, payroll reports and the exemption certificates you have received from customers. We agree on an export format from your ERP at the start, so nothing is keyed in twice. The data cutoff is set a few days before each filing deadline.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Kepatuhan Pajak Korporat untuk Perusahaan Menengah',
                'en' => 'Corporate Tax Compliance for Mid-Sized Companies',
            ],
            'description' => [
                'id' => 'Laporan pajak penghasilan dan penjualan disiapkan, direkonsiliasi, dan direview partner sebelum setiap tenggat. Kepatuhan yang dapat diprediksi.',
                'en' => 'Income and sales tax returns prepared, reconciled and partner-reviewed before every deadline. Predictable tax compliance for mid-sized companies.',
            ],
        ],
    ],
    // REPLACE: layanan contoh; seluruh statistik fiktif.
    [
        'key' => 'audit',
        'icon' => 'Scale',
        'featured' => true,
        'title' => ['id' => 'Pendampingan Pemeriksaan & Sengketa', 'en' => 'Tax Audit & Dispute Resolution'],
        'slug' => ['id' => 'pendampingan-pemeriksaan-sengketa-pajak', 'en' => 'tax-audit-dispute-resolution'],
        'excerpt' => [
            'id' => 'Dari surat pertama hingga US Tax Court, partner kami memimpin setiap tahap. Argumen disusun dari bukti, bukan dari asumsi.',
            'en' => 'From the first notice to the US Tax Court, a partner leads every stage. Arguments are built on evidence, not assumptions.',
        ],
        'problem' => [
            'id' => '<p>Surat dari otoritas pajak datang dengan tenggat yang ketat: pemberitahuan pemeriksaan, permintaan informasi, atau laporan berisi usulan koreksi bernilai jutaan dolar. Tim Anda harus mengumpulkan catatan beberapa tahun ke belakang sambil tetap menjalankan bisnis.</p>'
                .'<p>Yang membuat Anda sulit tidur bukan nilainya, melainkan ketidakpastiannya: argumen mana yang kuat, apa skenario terburuknya, dan apakah layak dibawa ke tahap banding atau pengadilan.</p>',
            'en' => '<p>A letter from the tax authority lands with a tight deadline: an audit notice, an information request, or a report proposing adjustments that run into the millions. Your team has to pull together years of records while keeping the business running.</p>'
                .'<p>What keeps you up at night is not the amount, but the uncertainty. Which arguments will hold, what is the worst case, and is it worth going to appeals or to court?</p>',
        ],
        'approach' => [
            'id' => '<p>Partner yang memimpin kasus Anda pernah duduk di sisi meja pemeriksa. Kami memetakan setiap koreksi, menguji kekuatan tiap argumen, dan menyepakati strategi sebelum pertemuan pertama dengan tim pemeriksa.</p>'
                .'<ul>'
                .'<li>Peta koreksi beserta eksposur terbaik dan terburuk</li>'
                .'<li>Tanggapan tertulis atas surat, permintaan informasi, dan usulan koreksi</li>'
                .'<li>Pendampingan di setiap pertemuan dengan pemeriksa dan atasannya</li>'
                .'<li>Protes, banding administratif, dan perwakilan di US Tax Court oleh praktisi yang terdaftar</li>'
                .'</ul>',
            'en' => '<p>The partner leading your case has sat on the examiner\'s side of the table. We map every adjustment, test the strength of each argument and agree on a strategy before the first meeting with the audit team.</p>'
                .'<ul>'
                .'<li>An adjustment map with best- and worst-case exposure</li>'
                .'<li>Written responses to notices, information requests and proposed adjustments</li>'
                .'<li>Representation in every meeting with the examiner and their manager</li>'
                .'<li>Protests, administrative appeals and US Tax Court representation by an admitted practitioner</li>'
                .'</ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda tahu posisi Anda sejak minggu pertama: koreksi mana yang diterima, mana yang dilawan, dan berapa biaya tiap jalur. Setiap tanggapan didukung dokumen yang tahan uji.</p>'
                .'<p>Dalam satu kasus baru-baru ini, usulan tagihan $5,8 juta dipangkas 86% di IRS Appeals, tanpa perlu ke pengadilan.</p>',
            'en' => '<p>You know where you stand from week one: which adjustments to accept, which to contest, and what each path will cost. Every response is backed by documents that stand up to scrutiny.</p>'
                .'<p>In a recent case, a proposed $5.8 million assessment was cut by 86% at IRS Appeals, with no need to go to court.</p>',
        ],
        'industries' => [
            'id' => [
                'Distribusi & Perdagangan',
                'Manufaktur',
                'Properti & Konstruksi',
                'Pertanian & Agribisnis',
            ],
            'en' => [
                'Distribution & Trading',
                'Manufacturing',
                'Real Estate & Construction',
                'Farming & Agribusiness',
            ],
        ],
        'deliverables' => [
            'id' => [
                'Peta koreksi dan estimasi eksposur',
                'Tanggapan tertulis atas surat dan permintaan informasi',
                'Indeks dokumen pendukung dan kertas kerja',
                'Surat protes dan berkas banding',
                'Perwakilan di US Tax Court',
            ],
            'en' => [
                'Adjustment map and exposure estimate',
                'Written responses to notices and information requests',
                'Supporting document index and working papers',
                'Protest letter and appeals brief',
                'US Tax Court representation',
            ],
        ],
        'process' => [
            'id' => [
                [
                    'title' => 'Diagnosis',
                    'text' => 'Kami membaca suratnya, memetakan koreksi, dan memperkirakan eksposur awal dalam lima hari kerja.',
                ],
                [
                    'title' => 'Desain',
                    'text' => 'Strategi argumen, daftar dokumen, dan batas posisi tawar disepakati dengan direksi.',
                ],
                [
                    'title' => 'Eksekusi',
                    'text' => 'Kami menyusun tanggapan tertulis, dan partner hadir di setiap pertemuan dengan pemeriksa.',
                ],
                [
                    'title' => 'Kawal',
                    'text' => 'Bila perlu, kami membawa kasus ke banding atau pengadilan, sampai keputusan dan refund-nya selesai.',
                ],
            ],
            'en' => [
                [
                    'title' => 'Diagnose',
                    'text' => 'We read the letter, map the adjustments and estimate the initial exposure within five business days.',
                ],
                [
                    'title' => 'Design',
                    'text' => 'We agree on the line of argument, the document list and your negotiating limits with the board.',
                ],
                [
                    'title' => 'Deliver',
                    'text' => 'We draft the written responses, and a partner attends every meeting with the examiners.',
                ],
                [
                    'title' => 'Safeguard',
                    'text' => 'Where needed, we take the case to appeals or to court, through to the decision and any refund.',
                ],
            ],
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'highlights' => [
            [
                'value' => 260,
                'prefix' => '',
                'suffix' => '+',
                'decimals' => 0,
                'label' => ['id' => 'perkara pemeriksaan dan sengketa sejak 2012', 'en' => 'audits and disputes handled since 2012'],
            ],
            [
                'value' => 71,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => [
                    'id' => 'koreksi yang dilawan berhasil dikurangi atau dibatalkan',
                    'en' => 'of contested adjustments reduced or removed',
                ],
            ],
            [
                'value' => 5,
                'prefix' => '',
                'suffix' => ['id' => ' hari', 'en' => ' days'],
                'decimals' => 0,
                'label' => ['id' => 'hingga peta koreksi dan eksposur awal', 'en' => 'to a first adjustment and exposure map'],
            ],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apa bedanya surat IRS dengan pemeriksaan pajak?',
                    'en' => 'How is an IRS notice different from a tax audit?',
                ],
                'answer' => [
                    'id' => 'Banyak surat bukan pemeriksaan. Surat bisa berisi permintaan klarifikasi, usulan pembetulan, atau penjelasan saldo terutang, dan jawaban yang lengkap serta konsisten sering kali menutup persoalan. Pemeriksaan adalah penelaahan resmi atas satu atau beberapa laporan pajak, dan diawali surat yang secara jelas menyatakan hal itu.',
                    'en' => 'Many notices are not audits. A notice may ask you to clarify an item, propose a correction or explain a balance due, and a complete, consistent reply often closes the matter. An audit is a formal examination of one or more returns, and it starts with a letter that says so.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah kami harus membayar usulan pajak sebelum melawannya?',
                    'en' => 'Do we have to pay the proposed tax before contesting it?',
                ],
                'answer' => [
                    'id' => 'Untuk pajak penghasilan federal, umumnya tidak. Anda bisa mengajukan banding di dalam IRS, dan setelah notice of deficiency terbit, membawa kasus ke US Tax Court sebelum membayar. Bunga terus berjalan atas jumlah yang akhirnya terutang, jadi sebagian klien memilih menyetor deposit. Aturan negara bagian berbeda-beda. Kami memodelkan skenarionya sebelum Anda memutuskan.',
                    'en' => 'For federal income tax, generally not. You can appeal within the IRS and, once a notice of deficiency is issued, take the case to the US Tax Court before paying. Interest keeps running on whatever is finally owed, so some clients choose to make a deposit. State rules vary. We model these scenarios before you decide.',
                ],
            ],
            [
                'question' => ['id' => 'Berapa lama proses banding?', 'en' => 'How long do appeals take?'],
                'answer' => [
                    'id' => 'Tenggat untuk bertindak singkat: surat yang mengusulkan koreksi biasanya memberi waktu 30 hari untuk mengajukan protes, dan notice of deficiency umumnya memberi 90 hari untuk mengajukan petisi ke US Tax Court. Penyelesaiannya lebih lama, sering kali berbulan-bulan di Appeals dan lebih lama lagi di pengadilan. Sejak awal kami menyusun jadwal realistis beserta dampak arus kasnya.',
                    'en' => 'The deadlines to act are short: a letter proposing adjustments usually gives you 30 days to protest, and a notice of deficiency generally gives you 90 days to petition the US Tax Court. Resolution takes longer, often many months at Appeals and more in court. We set out a realistic timeline and its cash-flow impact from the start.',
                ],
            ],
            [
                'question' => ['id' => 'Siapa yang mewakili kami di US Tax Court?', 'en' => 'Who represents us at the US Tax Court?'],
                'answer' => [
                    'id' => 'Hanya praktisi yang terdaftar di pengadilan tersebut yang dapat mewakili Anda. Partner sengketa kami terdaftar dan menangani persidangannya sendiri, didukung tim yang menyiapkan berkas. Orang-orang Anda mungkin tetap diminta memberikan kesaksian tentang fakta bila kasusnya sampai ke persidangan, meskipun sebagian besar kasus selesai sebelum itu.',
                    'en' => 'Only practitioners admitted to the court can represent you there. Our controversy partner is admitted and argues the cases personally, supported by the team that prepares the file. Your own people may still need to testify about the facts if the case goes to trial, although most cases settle before that point.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Pendampingan Pemeriksaan & Sengketa Pajak', 'en' => 'Corporate Tax Audit & Dispute Resolution'],
            'description' => [
                'id' => 'Pendampingan dari surat pertama hingga banding IRS dan US Tax Court, dipimpin partner yang pernah menjadi pemeriksa. Eksposur jelas sejak awal.',
                'en' => 'Support from the first notice through IRS Appeals and the US Tax Court, led by a partner who has been on the examiner\'s side. Clear exposure from day one.',
            ],
        ],
    ],
    // REPLACE: layanan contoh; seluruh statistik fiktif.
    [
        'key' => 'transfer-pricing',
        'icon' => 'Network',
        'featured' => true,
        'title' => ['id' => 'Transfer Pricing', 'en' => 'Transfer Pricing'],
        'slug' => ['id' => 'transfer-pricing', 'en' => 'transfer-pricing'],
        'excerpt' => [
            'id' => 'Master File, local file, dan kebijakan harga antarperusahaan yang konsisten, siap sebelum pemeriksa memintanya.',
            'en' => 'Master File, local files and a consistent intercompany pricing policy, ready before an examiner asks for them.',
        ],
        'problem' => [
            'id' => '<p>Grup Anda bertumbuh: sebuah pabrik, perusahaan distribusi, mungkin anak perusahaan di luar negeri. Barang, jasa manajemen, royalti, dan pinjaman mengalir antar-entitas setiap bulan, tetapi harganya ditetapkan karena kebiasaan, bukan analisis.</p>'
                .'<p>Transfer pricing adalah salah satu sumber koreksi pemeriksaan terbesar bagi grup internasional. Tanpa dokumentasi yang siap saat diminta, Anda kehilangan posisi tawar di hari pertama.</p>',
            'en' => '<p>Your group is growing: a factory, a distribution company, perhaps a subsidiary overseas. Goods, management services, royalties and loans flow between entities every month, but the prices were set by habit rather than analysis.</p>'
                .'<p>Transfer pricing is one of the largest sources of audit adjustments for international groups. Without documentation ready on request, you lose your negotiating position on day one.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami mulai dari model bisnis, bukan templat. Kami memetakan fungsi, aset, dan risiko tiap entitas lewat wawancara dengan orang yang menjalankan operasional, lalu menguji hasilnya dengan data pembanding yang bisa dipertahankan.</p>'
                .'<ul>'
                .'<li>Uji tahunan kewajiban dokumentasi di setiap negara</li>'
                .'<li>Analisis fungsional (fungsi, aset, risiko) dan karakterisasi entitas</li>'
                .'<li>Analisis kesebandingan memakai basis data pembanding komersial</li>'
                .'<li>Kebijakan transfer pricing grup, dengan penyesuaian harga sebelum tutup buku tahunan</li>'
                .'</ul>',
            'en' => '<p>We start from the business model, not a template. We map each entity\'s functions, assets and risks through interviews with the people who run operations, then test the results against defensible comparable data.</p>'
                .'<ul>'
                .'<li>An annual test of documentation obligations in every country</li>'
                .'<li>Functional analysis (functions, assets, risks) and entity characterization</li>'
                .'<li>Comparability analysis using commercial benchmarking databases</li>'
                .'<li>A group transfer pricing policy, with price adjustments made before year-end close</li>'
                .'</ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda memegang Master File dan local file yang siap diserahkan saat diminta, kebijakan harga yang dipahami tim keuangan, dan angka yang cocok antara dokumentasi, laporan pajak, dan laporan keuangan.</p>'
                .'<p>Untuk grup Orvale Pharma, dokumentasi empat entitas selesai dalam 11 minggu.</p>',
            'en' => '<p>You hold a Master File and local files ready to hand over on request, a pricing policy your finance team understands, and figures that match across the documentation, the tax returns and the financial statements.</p>'
                .'<p>For the Orvale Pharma group, documentation for four entities was completed in 11 weeks.</p>',
        ],
        'industries' => [
            'id' => [
                'Manufaktur',
                'Farmasi & Kesehatan',
                'Distribusi & Perdagangan',
                'Pertanian & Agribisnis',
                'Teknologi',
            ],
            'en' => [
                'Manufacturing',
                'Pharmaceuticals & Healthcare',
                'Distribution & Trading',
                'Farming & Agribusiness',
                'Technology',
            ],
        ],
        'deliverables' => [
            'id' => [
                'Uji kewajiban dokumentasi per negara',
                'Master File dan local file',
                'Pelaporan CbCR bila grup memenuhi kriteria',
                'Analisis fungsional dan pembanding',
                'Kebijakan transfer pricing grup',
                'Draf perjanjian antarperusahaan',
            ],
            'en' => [
                'Documentation obligation test by country',
                'Master File and local files',
                'CbCR reporting where the group meets the criteria',
                'Functional analysis and benchmarking',
                'Group transfer pricing policy',
                'Draft intercompany agreements',
            ],
        ],
        'process' => [
            'id' => [
                [
                    'title' => 'Diagnosis',
                    'text' => 'Kami memetakan seluruh transaksi afiliasi dan menguji kewajiban dokumentasi setiap entitas.',
                ],
                [
                    'title' => 'Desain',
                    'text' => 'Analisis FAR, pemilihan metode, dan pencarian pembanding disepakati sebelum dokumen ditulis.',
                ],
                [
                    'title' => 'Eksekusi',
                    'text' => 'Kami menyusun Master File dan local file, mereviewnya di tingkat partner, dan menyelaraskannya dengan laporan pajak.',
                ],
                [
                    'title' => 'Kawal',
                    'text' => 'Margin dipantau setiap kuartal agar penyesuaian harga dilakukan sebelum tutup buku, bukan sesudahnya.',
                ],
            ],
            'en' => [
                [
                    'title' => 'Diagnose',
                    'text' => 'We map every related-party transaction and test each entity\'s documentation obligations.',
                ],
                [
                    'title' => 'Design',
                    'text' => 'We agree on the functional analysis, method and comparable search before a single page is written.',
                ],
                [
                    'title' => 'Deliver',
                    'text' => 'We draft the Master File and local files, have them partner-reviewed and align them with the tax returns.',
                ],
                [
                    'title' => 'Safeguard',
                    'text' => 'We monitor margins quarterly, so price adjustments happen before year-end close, not after.',
                ],
            ],
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'highlights' => [
            [
                'value' => 45,
                'prefix' => '',
                'suffix' => '+',
                'decimals' => 0,
                'label' => ['id' => 'local file disusun setiap tahun', 'en' => 'local files prepared each year'],
            ],
            [
                'value' => 18,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'grup usaha dengan kerja sama berkelanjutan', 'en' => 'business groups on ongoing engagements'],
            ],
            [
                'value' => 11,
                'prefix' => '',
                'suffix' => ['id' => ' minggu', 'en' => ' weeks'],
                'decimals' => 0,
                'label' => ['id' => 'dokumentasi empat entitas selesai', 'en' => 'to document four entities'],
            ],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Kapan perusahaan perlu menyiapkan dokumentasi transfer pricing?',
                    'en' => 'When does a company need transfer pricing documentation?',
                ],
                'answer' => [
                    'id' => 'Setiap kali perusahaan bertransaksi dengan pihak afiliasi di luar negeri, harganya harus wajar. Di Amerika Serikat, dokumentasi adalah perlindungan utama terhadap denda transfer pricing. Banyak negara lain mewajibkannya secara langsung, dengan ambang batas berdasarkan omzet atau nilai transaksi. Ambang itu bisa berubah, jadi kami menguji ulang setiap entitas setiap tahun.',
                    'en' => 'Whenever it deals with related parties abroad, its prices must be at arm\'s length. In the United States, documentation is the main protection against transfer pricing penalties. Many other countries require it outright, with thresholds based on revenue or transaction values. Thresholds can change, so we retest every entity every year.',
                ],
            ],
            [
                'question' => ['id' => 'Kapan dokumen harus sudah tersedia?', 'en' => 'When must the documentation be ready?'],
                'answer' => [
                    'id' => 'Untuk perlindungan dari denda di Amerika Serikat, dokumentasi harus sudah ada saat laporan pajak diajukan dan diserahkan dalam 30 hari sejak IRS memintanya. Negara lain punya tanggal sendiri, dan sebagian menghendaki berkas siap bersama laporan pajak lokal. Karena itu kami menyarankan mulai tepat setelah tutup buku tahunan, bukan menjelang tenggat lapor.',
                    'en' => 'For US penalty protection, documentation must exist when the tax return is filed and be handed over within 30 days of an IRS request. Other countries set their own dates, some expecting the file to be ready with the local return. That is why we recommend starting right after year-end close, not just before the filing deadline.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah transaksi afiliasi di dalam negeri juga penting?',
                    'en' => 'Do domestic related-party transactions matter too?',
                ],
                'answer' => [
                    'id' => 'Bisa jadi. Negara bagian memajaki entitas dalam grup dengan cara berbeda: sebagian memakai pelaporan gabungan, sebagian lagi laporan terpisah, sehingga harga antarperusahaan memindahkan laba dari satu negara bagian ke negara bagian lain. Pemeriksa juga menelaah biaya jasa, royalti, dan bunga antar-afiliasi. Kebijakan tertulis dan perjanjian yang ditandatangani adalah perlindungan minimum.',
                    'en' => 'They can. States tax group entities in different ways: some use combined reporting, others separate returns, where intercompany prices shift profit from one state to another. Examiners also look at service fees, royalties and interest between affiliates. A written policy and signed agreements are the minimum protection.',
                ],
            ],
            [
                'question' => ['id' => 'Apa itu CbCR dan apakah grup kami terkena?', 'en' => 'What is CbCR and does it apply to our group?'],
                'answer' => [
                    'id' => 'Country-by-Country Report diwajibkan bagi grup multinasional dengan pendapatan konsolidasi yang sangat besar: $850 juta atau lebih bagi grup dengan induk di Amerika Serikat, dan umumnya €750 juta di negara lain. Sebagian besar grup menengah tidak terkena, tetapi kewajiban ini dan pemberitahuan lokalnya tetap perlu dicek setiap tahun. Kami memasukkannya dalam uji dokumentasi tahunan.',
                    'en' => 'The Country-by-Country Report is required of multinational groups with very large consolidated revenue: $850 million or more for US-parented groups, and generally €750 million elsewhere. Most mid-sized groups fall outside it, but the obligation and any local notification should still be checked every year. We cover this in our annual documentation test.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Dokumentasi & Kebijakan Transfer Pricing', 'en' => 'Transfer Pricing Documentation & Policy'],
            'description' => [
                'id' => 'Master File, local file, dan kebijakan transfer pricing grup yang disusun dari model bisnis Anda, siap diserahkan begitu pemeriksa memintanya.',
                'en' => 'Master File, local files and a group transfer pricing policy built from your business model, ready to hand over the moment a tax examiner asks for them.',
            ],
        ],
    ],
    // REPLACE: layanan contoh; seluruh statistik fiktif.
    [
        'key' => 'vat-refund',
        'icon' => 'ReceiptText',
        'featured' => true,
        'title' => ['id' => 'Refund & Kredit Pajak', 'en' => 'Refunds & Credits'],
        'slug' => ['id' => 'refund-dan-kredit-pajak', 'en' => 'tax-refunds-and-credits'],
        'excerpt' => [
            'id' => 'Pajak yang lebih dibayar adalah kas Anda sendiri yang tertahan. Kami menyusun berkas klaim yang tahan pemeriksaan agar uangnya kembali lebih cepat.',
            'en' => 'Overpaid tax is your own cash, locked up. We build refund files that survive the audit and get the money back sooner.',
        ],
        'problem' => [
            'id' => '<p>Produsen dan perusahaan dengan belanja modal besar sering membayar pajak penjualan atas mesin, bahan, dan energi yang sebenarnya dibebaskan. Yang lain tidak pernah mengklaim kredit riset yang menjadi hak mereka. Jutaan dolar tertahan sementara modal kerja dibiayai pinjaman bank.</p>'
                .'<p>Banyak perusahaan membiarkannya karena khawatir klaim refund akan memicu pemeriksaan. Kekhawatiran itu beralasan bila faktur dan sertifikat pembebasannya belum rapi.</p>',
            'en' => '<p>Manufacturers and companies with heavy capital spending often pay sales tax on machinery, materials and energy that should have been exempt. Others never claim the research credits they have earned. Millions are locked up while working capital is funded by bank loans.</p>'
                .'<p>Many companies simply let it go, worried that a refund claim will trigger an audit. That worry is justified when invoices and exemption certificates are not in order.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami menguji kelayakan sebelum mengajukan. Setiap faktur pembelian dicocokkan dengan aturan pembebasan di negara bagian terkait, dan setiap klaim kredit dihubungkan dengan proyek, orang, dan biayanya, sehingga pemeriksa menerima berkas yang sudah lengkap.</p>'
                .'<ul>'
                .'<li>Penilaian klaim mana yang layak diajukan, di yurisdiksi mana, dan tahun mana yang masih terbuka</li>'
                .'<li>Validasi faktur pembelian terhadap aturan pembebasan dan tarif tiap negara bagian</li>'
                .'<li>Rekonsiliasi pajak yang dibayar ke pemasok, pajak pemakaian yang dihitung sendiri, dan laporan yang diajukan</li>'
                .'<li>Pendampingan selama peninjauan atau pemeriksaan sampai refund disetujui dan uangnya dibayarkan</li>'
                .'</ul>',
            'en' => '<p>We test eligibility before we file. Every purchase invoice is matched to the exemption rules of the state involved, and every credit claim is tied to projects, people and costs, so the examiner finds a file that is already complete.</p>'
                .'<ul>'
                .'<li>An assessment of which claims are worth filing, in which jurisdictions and for which open years</li>'
                .'<li>Validation of purchase invoices against each state\'s exemptions and rates</li>'
                .'<li>Reconciliation of tax paid to vendors, self-assessed use tax and the returns as filed</li>'
                .'<li>Support through the review or audit until the refund is approved and the cash is paid</li>'
                .'</ul>',
        ],
        'outcome' => [
            'id' => '<p>Kas kembali ke bisnis dengan koreksi sesedikit mungkin. Anda juga mendapat prosedur internal, sehingga pajak tidak lagi lebih dibayar dan klaim berikutnya lebih cepat diajukan.</p>'
                .'<p>Kestrel Drivetrain, Inc. menerima refund pajak penjualan $2,4 juta dalam sembilan bulan, tanpa koreksi.</p>',
            'en' => '<p>Cash comes back to the business with as few adjustments as possible. You also get an internal procedure, so the overpayments stop and the next claim goes in faster.</p>'
                .'<p>Kestrel Drivetrain, Inc. received a $2.4 million sales tax refund within nine months, with no adjustments.</p>',
        ],
        'industries' => [
            'id' => [
                'Manufaktur',
                'Komponen Otomotif',
                'Pertanian & Pengolahan Hasil Tani',
                'Makanan Olahan & Kemasan',
            ],
            'en' => [
                'Manufacturing',
                'Automotive Components',
                'Farming & Grain Processing',
                'Processed Food & Packaging',
            ],
        ],
        'deliverables' => [
            'id' => [
                'Analisis kelayakan dan pilihan jalur klaim',
                'Daftar validasi faktur pembelian',
                'Tinjauan sertifikat pembebasan',
                'Berkas pengajuan refund',
                'Tanggapan pemeriksaan dan pendampingan rapat penutup',
                'Prosedur internal pencegahan lebih bayar',
            ],
            'en' => [
                'Eligibility analysis and choice of refund route',
                'Purchase invoice validation schedule',
                'Exemption certificate review',
                'Refund application file',
                'Audit responses and closing-meeting support',
                'Internal procedure to prevent overpayments',
            ],
        ],
        'process' => [
            'id' => [
                [
                    'title' => 'Diagnosis',
                    'text' => 'Kami menghitung pajak yang bisa diminta kembali dan menandai faktur serta transaksi yang berisiko.',
                ],
                [
                    'title' => 'Desain',
                    'text' => 'Kami memilih jalur refund dan menyusun berkas periode demi periode, dengan indeks dokumen lengkap.',
                ],
                [
                    'title' => 'Eksekusi',
                    'text' => 'Kami mengajukan klaim dan menjawab setiap permintaan pemeriksa dalam hitungan hari, bukan minggu.',
                ],
                [
                    'title' => 'Kawal',
                    'text' => 'Kami mengawal sampai refund disetujui dan kas masuk, lalu menulis prosedur untuk ke depannya.',
                ],
            ],
            'en' => [
                [
                    'title' => 'Diagnose',
                    'text' => 'We calculate the refundable overpayment and flag the invoices and transactions that carry risk.',
                ],
                [
                    'title' => 'Design',
                    'text' => 'We choose the refund route and build the file period by period, with a full document index.',
                ],
                ['title' => 'Deliver', 'text' => 'We file the claim and answer every examiner\'s request in days, not weeks.'],
                [
                    'title' => 'Safeguard',
                    'text' => 'We follow through until the refund is approved and the cash lands, then write the procedure for the future.',
                ],
            ],
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'highlights' => [
            [
                'value' => 64,
                'prefix' => '$',
                'suffix' => ['id' => ' juta', 'en' => 'M'],
                'decimals' => 0,
                'label' => [
                    'id' => 'refund dan kredit didapatkan untuk klien sejak 2012',
                    'en' => 'in refunds and credits secured since 2012',
                ],
            ],
            [
                'value' => 96,
                'prefix' => '',
                'suffix' => '%',
                'decimals' => 0,
                'label' => ['id' => 'rata-rata nilai permohonan yang dikabulkan', 'en' => 'average share of claimed amounts granted'],
            ],
            [
                'value' => 9,
                'prefix' => '',
                'suffix' => ['id' => ' bulan', 'en' => ' months'],
                'decimals' => 0,
                'label' => [
                    'id' => 'sampai refund $2,4 juta cair, tanpa koreksi',
                    'en' => 'to release a $2.4 million refund, no adjustments',
                ],
            ],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Kapan pajak penjualan yang lebih dibayar bisa diminta kembali?',
                    'en' => 'When can overpaid sales tax be refunded?',
                ],
                'answer' => [
                    'id' => 'Biasanya ketika pajak dipungut atas pembelian yang dibebaskan, dengan tarif yang salah, atau dibayar dua kali. Setiap negara bagian menetapkan tenggat sendiri, umumnya sekitar tiga atau empat tahun, serta caranya: sebagian menerima klaim langsung dari pembeli, sebagian mengharuskannya lewat pemasok. Kami memastikan aturan mana yang berlaku sebelum mulai bekerja.',
                    'en' => 'Typically when tax was charged on an exempt purchase, at the wrong rate or twice. Each state sets its own deadline, commonly around three or four years, and its own route: some accept a claim directly from the buyer, others require it to go through the vendor. We first confirm which rules apply to you.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah klaim refund selalu memicu pemeriksaan?',
                    'en' => 'Does a refund claim always trigger an audit?',
                ],
                'answer' => [
                    'id' => 'Tidak selalu, tetapi perkirakan akan ada peninjauan. Klaim kecil sering diperiksa di atas meja, sementara klaim besar dapat memicu pemeriksaan penuh atas periode yang diklaim. Karena itu kami juga memeriksa kekurangan bayar di tahun yang sama sebelum mengajukan, dan memastikan seluruh data pendukung siap diuji, bukan hanya fakturnya.',
                    'en' => 'Not always, but expect a review. Small claims are often checked at a desk, while larger ones can lead to a full audit of the periods involved. That is why we also look for underpayments in the same years before filing, and make sure all supporting data is ready for testing, not just the invoices.',
                ],
            ],
            [
                'question' => ['id' => 'Berapa lama hingga dana cair?', 'en' => 'How long until the cash is paid?'],
                'answer' => [
                    'id' => 'Tergantung otoritas pajaknya. Peninjauan sederhana bisa selesai dalam beberapa bulan, sementara klaim besar atau rumit bisa memakan waktu setahun atau lebih. Beberapa yurisdiksi membayar bunga atas refund yang terlambat. Dari pengalaman kami, berkas yang lengkap di hari pertama adalah faktor terbesar untuk mempersingkat penantian.',
                    'en' => 'It depends on the tax authority. A simple review can be over in a few months, while a large or complex claim may take a year or more. Some jurisdictions pay interest on late refunds. In our experience, a complete file on day one is the single biggest factor in shortening the wait.',
                ],
            ],
            [
                'question' => ['id' => 'Apakah kami juga bisa mengklaim kredit riset?', 'en' => 'Can we claim research credits as well?'],
                'answer' => [
                    'id' => 'Mungkin, bila tim Anda merancang atau menyempurnakan produk, proses, atau perangkat lunak dan pekerjaannya mengatasi ketidakpastian teknis. Kredit riset federal, dan versi negara bagian di banyak wilayah, bergantung pada catatan proyek yang baik. Kami menguji beberapa proyek lebih dulu dan akan mengatakannya bila manfaatnya tidak sebanding dengan usahanya.',
                    'en' => 'Possibly, if your people design or improve products, processes or software and the work resolves technical uncertainty. The federal research credit, and state versions in many places, depend on good project records. We test a few projects first and tell you if the benefit does not justify the effort.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Klaim Refund & Kredit Pajak Perusahaan', 'en' => 'Tax Refund & Credit Claims for Companies'],
            'description' => [
                'id' => 'Pendampingan refund pajak penjualan dan kredit pajak, dari uji kelayakan dan validasi faktur hingga persetujuan dan pencairan dana Anda.',
                'en' => 'Sales tax refunds and tax credits, from eligibility testing and invoice validation through to approval and payout. Get your locked-up cash back.',
            ],
        ],
    ],
    // REPLACE: layanan contoh; seluruh statistik fiktif.
    [
        'key' => 'planning',
        'icon' => 'Compass',
        'featured' => false,
        'title' => ['id' => 'Perencanaan & Restrukturisasi Pajak', 'en' => 'Tax Planning & Restructuring'],
        'slug' => ['id' => 'perencanaan-restrukturisasi-pajak', 'en' => 'tax-planning-restructuring'],
        'excerpt' => [
            'id' => 'Ekspansi, akuisisi, investor baru, atau suksesi. Kami menguji dampak pajaknya sebelum Anda tanda tangan, termasuk due diligence pajak penuh.',
            'en' => 'Expansion, acquisition, a new investor or succession. We test the tax impact before you sign, including full tax due diligence.',
        ],
        'problem' => [
            'id' => '<p>Keputusan besar sering diambil cepat: membentuk anak usaha baru, mengakuisisi pesaing, atau membuka pintu bagi investor. Konsekuensi pajaknya baru terlihat bertahun-tahun kemudian, sering kali dalam bentuk koreksi.</p>'
                .'<p>Investor dan bank kini melakukan due diligence pajak sebelum menyuntikkan dana. Eksposur yang tidak terungkap menurunkan valuasi atau membuat transaksi tertahan di menit terakhir.</p>',
            'en' => '<p>Big decisions are often made fast: setting up a new subsidiary, buying a competitor, letting an investor in. The tax consequences surface years later, usually as an audit adjustment.</p>'
                .'<p>Investors and lenders now run tax due diligence before committing capital. Exposures nobody spotted drag down the valuation or stall the deal at the last minute.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami berbicara dalam bahasa keputusan: skenario, angka, dan risiko. Setiap rekomendasi diuji terhadap substansi komersialnya, karena struktur yang dibuat hanya untuk menghemat pajak tidak akan bertahan dalam pemeriksaan. Kami menolak skema agresif.</p>'
                .'<ul>'
                .'<li>Pemodelan skenario struktur grup dan dampaknya pada arus kas</li>'
                .'<li>Due diligence pajak sisi pembeli, dan sisi penjual untuk menyiapkan penjualan</li>'
                .'<li>Analisis pajak atas merger, akuisisi, pemisahan usaha, dan pengalihan aset</li>'
                .'<li>Perencanaan suksesi kepemilikan dan dividen untuk perusahaan keluarga</li>'
                .'</ul>',
            'en' => '<p>We speak the language of decisions: scenarios, numbers and risk. Every recommendation is tested against its commercial substance, because a structure built only to save tax will not survive an audit. We turn down aggressive schemes.</p>'
                .'<ul>'
                .'<li>Scenario modeling of group structures and their cash-flow impact</li>'
                .'<li>Buy-side tax due diligence, and sell-side due diligence to prepare a sale</li>'
                .'<li>Tax analysis of mergers, acquisitions, spin-offs and asset transfers</li>'
                .'<li>Ownership succession and dividend planning for family businesses</li>'
                .'</ul>',
        ],
        'outcome' => [
            'id' => '<p>Dewan direksi menerima memo keputusan, bukan tumpukan pasal: opsi struktur, dampak pajak tiap skenario, dan langkah pelaksanaannya. Dalam transaksi, Anda tahu eksposurnya sebelum harga disepakati.</p>'
                .'<p>Dalam due diligence untuk Halvorsen Grain Co., kami menemukan eksposur $14 juta yang ditangani sebelum investor masuk.</p>',
            'en' => '<p>The board receives a decision memo, not a pile of statutes: the structural options, the tax impact of each scenario and the steps to implement it. In a transaction, you know the exposure before the price is agreed.</p>'
                .'<p>In due diligence for Halvorsen Grain Co., we identified $14 million of exposure, which was dealt with before the investor came in.</p>',
        ],
        'industries' => [
            'id' => [
                'Perusahaan Keluarga',
                'Pertanian & Agribisnis',
                'Properti',
                'Manufaktur',
                'Teknologi',
            ],
            'en' => [
                'Family Businesses',
                'Farming & Agribusiness',
                'Real Estate',
                'Manufacturing',
                'Technology',
            ],
        ],
        'deliverables' => [
            'id' => [
                'Memo skenario struktur untuk direksi',
                'Laporan tax due diligence',
                'Kuantifikasi eksposur dan rekomendasi mitigasi',
                'Masukan pajak untuk perjanjian jual beli',
                'Peta jalan implementasi restrukturisasi',
            ],
            'en' => [
                'Structuring scenario memo for the board',
                'Tax due diligence report',
                'Quantified exposures and mitigation plan',
                'Tax input for the sale and purchase agreement',
                'Restructuring implementation roadmap',
            ],
        ],
        'process' => [
            'id' => [
                [
                    'title' => 'Diagnosis',
                    'text' => 'Kami memahami tujuan bisnis, struktur saat ini, dan tenggat transaksi sebelum menyentuh angka.',
                ],
                [
                    'title' => 'Desain',
                    'text' => 'Dua hingga tiga skenario dimodelkan, lengkap dengan dampak pajak, arus kas, dan risikonya.',
                ],
                [
                    'title' => 'Eksekusi',
                    'text' => 'Kami menjalankan due diligence atau pelaksanaannya bersama pengacara, bankir, dan auditor Anda.',
                ],
                [
                    'title' => 'Kawal',
                    'text' => 'Setelah transaksi, kami memastikan kewajiban pajak lanjutan dan integrasi entitas berjalan tertib.',
                ],
            ],
            'en' => [
                [
                    'title' => 'Diagnose',
                    'text' => 'We understand the business objective, the current structure and the deal timetable before touching the numbers.',
                ],
                [
                    'title' => 'Design',
                    'text' => 'We model two or three scenarios, each with its tax, cash-flow and risk profile.',
                ],
                [
                    'title' => 'Deliver',
                    'text' => 'We run the due diligence or the implementation alongside your lawyers, bankers and auditors.',
                ],
                [
                    'title' => 'Safeguard',
                    'text' => 'After closing, we make sure follow-on tax obligations and entity integration are handled properly.',
                ],
            ],
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'highlights' => [
            [
                'value' => 14,
                'prefix' => '$',
                'suffix' => ['id' => ' juta', 'en' => 'M'],
                'decimals' => 0,
                'label' => ['id' => 'eksposur terungkap sebelum investor masuk', 'en' => 'of exposure uncovered before an investor came in'],
            ],
            [
                'value' => 30,
                'prefix' => '',
                'suffix' => '+',
                'decimals' => 0,
                'label' => ['id' => 'transaksi dan restrukturisasi didampingi', 'en' => 'transactions and restructurings supported'],
            ],
            [
                'value' => 3,
                'prefix' => '',
                'suffix' => ['id' => ' minggu', 'en' => ' weeks'],
                'decimals' => 0,
                'label' => ['id' => 'rata-rata waktu tax due diligence', 'en' => 'typical tax due diligence turnaround'],
            ],
        ],
        'faqs' => [
            [
                'question' => ['id' => 'Apa saja cakupan tax due diligence?', 'en' => 'What does tax due diligence cover?'],
                'answer' => [
                    'id' => 'Biasanya semua tahun pajak yang masih bisa diperiksa, mencakup pajak penghasilan federal dan negara bagian, pajak penjualan, pajak gaji, dan transfer pricing. Kami menilai kepatuhan formal, posisi pajak yang berisiko, dan sengketa yang sedang berjalan. Hasilnya eksposur dalam angka yang bisa Anda pakai untuk negosiasi harga dan klausul ganti rugi.',
                    'en' => 'Typically all tax years still open to audit, covering federal and state income tax, sales tax, payroll tax and transfer pricing. We assess formal compliance, risky tax positions and any disputes in progress. The output is a quantified exposure you can use in price negotiations and indemnity clauses.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bisakah merger atau pemisahan usaha dilakukan tanpa pajak?',
                    'en' => 'Can a merger or spin-off be done tax-free?',
                ],
                'answer' => [
                    'id' => 'Reorganisasi tertentu dapat berjalan tanpa pajak langsung bila syarat hukumnya terpenuhi, termasuk tujuan bisnis yang nyata, kelanjutan usaha, dan jenis imbalan yang tepat. Pajaknya umumnya ditangguhkan, bukan dihapus. Bila tidak memenuhi syarat, pengalihan itu dapat dikenai pajak. Kami menyusun analisis dan alasan bisnisnya sejak tahap desain.',
                    'en' => 'Certain reorganizations can go ahead without immediate tax if they meet the legal requirements, including a real business purpose, continuity of the business and the right kind of consideration. The tax is generally deferred, not erased. Otherwise the transfer may be taxable. We build the analysis and the business purpose case from the design stage.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Kapan penasihat pajak perlu dilibatkan dalam transaksi?',
                    'en' => 'When should a tax advisor join a transaction?',
                ],
                'answer' => [
                    'id' => 'Sebelum letter of intent ditandatangani. Membeli saham atau aset menentukan siapa yang menanggung eksposur masa lalu, dasar pajak yang diperoleh pembeli, dan pajak yang dibayar penjual. Mengubah struktur setelah harga disepakati jauh lebih sulit dan mahal.',
                    'en' => 'Before the letter of intent is signed. Whether you buy stock or assets determines who carries historic exposures, the tax basis the buyer gets and the tax the seller pays. Changing the structure once the price is agreed is far harder and more expensive.',
                ],
            ],
            [
                'question' => ['id' => 'Apakah Saka menawarkan skema penghematan pajak?', 'en' => 'Does Saka offer tax-saving schemes?'],
                'answer' => [
                    'id' => 'Kami menawarkan perencanaan yang berdiri di atas substansi bisnis: memanfaatkan fasilitas yang memang tersedia, memilih struktur yang efisien, dan menghindari pajak berganda. Kami tidak merancang skema yang tujuan utamanya menghindari pajak. Struktur seperti itu berisiko tinggi dalam pemeriksaan dan merusak kepercayaan investor.',
                    'en' => 'We offer planning grounded in commercial substance: using incentives that genuinely apply, choosing efficient structures and avoiding double taxation. We do not design schemes whose main purpose is to avoid tax. Those structures are high-risk in an audit and erode investor confidence.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Perencanaan Pajak & Tax Due Diligence | Saka', 'en' => 'Tax Planning, Restructuring & Due Diligence'],
            'description' => [
                'id' => 'Uji dampak pajak sebelum ekspansi, akuisisi, atau masuknya investor. Tax due diligence dan restrukturisasi grup yang bertumpu pada substansi bisnis.',
                'en' => 'Test the tax impact before you expand, acquire or bring in an investor. Tax due diligence and group restructuring grounded in commercial substance.',
            ],
        ],
    ],
    // REPLACE: layanan contoh; seluruh statistik fiktif.
    [
        'key' => 'coretax',
        'icon' => 'Cpu',
        'featured' => false,
        'title' => ['id' => 'Teknologi & Otomasi Pajak', 'en' => 'Tax Technology & Automation'],
        'slug' => ['id' => 'teknologi-dan-otomasi-pajak', 'en' => 'tax-technology-and-automation'],
        'excerpt' => [
            'id' => 'Mesin pajak, sertifikat pembebasan, dan pelaporan elektronik hanya sebaik data di belakangnya. Kami menyiapkan data, sistem, dan tim Anda.',
            'en' => 'Tax engines, exemption certificates and e-filing only work as well as the data behind them. We get your data, systems and people ready.',
        ],
        'problem' => [
            'id' => '<p>Tarif dan aturan pajak penjualan berbeda di ribuan yurisdiksi, dan makin banyak otoritas menghendaki data digital, bukan formulir. Data master yang berantakan, seperti alamat pelanggan, kode produk, atau sertifikat kedaluwarsa, langsung berubah menjadi faktur dengan pajak yang salah.</p>'
                .'<p>Tim pajak Anda harus mempelajari alur kerja baru sambil tetap memenuhi setiap tenggat. Sementara itu, ERP Anda mungkin belum menghasilkan data dalam format yang diterima mesin pajak.</p>',
            'en' => '<p>Sales tax rates and rules differ across thousands of jurisdictions, and more authorities now want digital data instead of forms. Messy master data, such as customer addresses, product codes or expired certificates, turns straight into invoices with the wrong tax.</p>'
                .'<p>Your tax team has to learn new workflows while still hitting every deadline. Meanwhile, your ERP may not produce data in a format a tax engine will accept.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami menyatukan tiga disiplin: pajak, akuntansi, dan sistem. Peralihan dipetakan proses demi proses, diuji dengan data nyata, dan dijalankan bersama tim TI Anda.</p>'
                .'<ul>'
                .'<li>Pembersihan data master: alamat, nomor identitas pajak, kode pajak produk, dan sertifikat pembebasan</li>'
                .'<li>Matriks peran, hak akses, dan persetujuan di sistem pajak dan pelaporan Anda</li>'
                .'<li>Integrasi ERP dengan mesin pajak, dengan pengujian massal faktur dan nota kredit</li>'
                .'<li>Pelatihan tim berbasis skenario dan instruksi kerja tertulis</li>'
                .'</ul>',
            'en' => '<p>We bring three disciplines together: tax, accounting and systems. The transition is mapped process by process, tested with live data and run alongside your IT team.</p>'
                .'<ul>'
                .'<li>Master data clean-up: addresses, tax IDs, product tax codes and exemption certificates</li>'
                .'<li>A matrix of roles, access rights and approvals across your tax and filing systems</li>'
                .'<li>ERP integration with your tax engine, with bulk testing of invoices and credit memos</li>'
                .'<li>Scenario-based team training and written work instructions</li>'
                .'</ul>',
        ],
        'outcome' => [
            'id' => '<p>Faktur terbit dengan pajak yang benar tanpa diketik ulang, tim Anda lancar dengan alur kerja baru, dan tutup buku bulanan tidak lagi tersandera administrasi pajak.</p>'
                .'<p>Di Harrow Metalworks, Inc., tiga entitas dengan sekitar 12.000 faktur per bulan beralih ke satu mesin pajak, dan tutup buku bulanan turun dari sembilan menjadi empat hari kerja.</p>',
            'en' => '<p>Invoices go out with the right tax and no rekeying, your team is fluent in the new workflows, and the monthly close is no longer held hostage by tax admin.</p>'
                .'<p>At Harrow Metalworks, Inc., three entities issuing around 12,000 invoices a month moved to a single tax engine, and the monthly close fell from nine business days to four.</p>',
        ],
        'industries' => [
            'id' => ['Manufaktur', 'Distribusi & Ritel', 'Logistik', 'Farmasi & Kesehatan'],
            'en' => ['Manufacturing', 'Distribution & Retail', 'Logistics', 'Pharmaceuticals & Healthcare'],
        ],
        'deliverables' => [
            'id' => [
                'Penilaian kesiapan teknologi per entitas',
                'Data master yang sudah dibersihkan',
                'Spesifikasi integrasi ERP dan templat',
                'Matriks peran dan akses',
                'Instruksi kerja dan pelatihan tim',
                'Dasbor pemantauan kepatuhan bulanan',
            ],
            'en' => [
                'Technology readiness assessment for each entity',
                'Cleansed master data',
                'ERP integration specification and templates',
                'Roles and access matrix',
                'Work instructions and team training',
                'Monthly compliance monitoring dashboard',
            ],
        ],
        'process' => [
            'id' => [
                [
                    'title' => 'Diagnosis',
                    'text' => 'Kami mengukur kesiapan data, sistem, dan tim di setiap entitas, lalu menandai hambatan terbesar.',
                ],
                [
                    'title' => 'Desain',
                    'text' => 'Kami merancang alur kerja baru, matriks akses, dan spesifikasi integrasi ERP bersama tim TI Anda.',
                ],
                [
                    'title' => 'Eksekusi',
                    'text' => 'Kami membersihkan data, menguji integrasi dengan transaksi nyata, dan melatih tim sebelum periode lapor pertama.',
                ],
                [
                    'title' => 'Kawal',
                    'text' => 'Tiga bulan pendampingan intensif setelah go-live, lalu pemantauan kepatuhan bulanan.',
                ],
            ],
            'en' => [
                [
                    'title' => 'Diagnose',
                    'text' => 'We measure data, system and team readiness in each entity and flag the biggest blockers.',
                ],
                [
                    'title' => 'Design',
                    'text' => 'We design the new workflows, access matrix and ERP integration specification with your IT team.',
                ],
                [
                    'title' => 'Deliver',
                    'text' => 'We clean the data, test the integration on real transactions and train the team before the first filing period.',
                ],
                [
                    'title' => 'Safeguard',
                    'text' => 'Three months of hands-on hypercare after go-live, then monthly compliance monitoring.',
                ],
            ],
        ],
        // REPLACE: contoh (fiktif), ganti dengan data asli.
        'highlights' => [
            [
                'value' => 35,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => ['id' => 'entitas beralih ke pajak otomatis', 'en' => 'entities moved to automated tax'],
            ],
            [
                'value' => 12000,
                'prefix' => '',
                'suffix' => '',
                'decimals' => 0,
                'label' => [
                    'id' => 'faktur per bulan dihitung pajaknya langsung dari ERP',
                    'en' => 'invoices a month taxed straight from the ERP',
                ],
            ],
            [
                'value' => 4,
                'prefix' => '',
                'suffix' => ['id' => ' hari', 'en' => ' days'],
                'decimals' => 0,
                'label' => ['id' => 'tutup buku bulanan, sebelumnya 9 hari', 'en' => 'monthly close, down from nine'],
            ],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apa yang paling sering menghambat proyek otomasi pajak?',
                    'en' => 'What most often holds up a tax automation project?',
                ],
                'answer' => [
                    'id' => 'Data master. Alamat yang tidak lengkap, sertifikat pembebasan yang hilang, dan kode produk yang tidak konsisten membuat mesin pajak menerapkan aturan yang salah. Gangguan perangkat lunak memang terjadi, tetapi sebagian besar hambatan bisa dicegah dengan membersihkan data sebelum beralih.',
                    'en' => 'Master data. Incomplete addresses, missing exemption certificates and inconsistent product codes cause a tax engine to apply the wrong rule. Software glitches do happen, but most blockers can be prevented by cleaning the data before you switch over.',
                ],
            ],
            [
                'question' => ['id' => 'Apakah ERP kami perlu diganti?', 'en' => 'Do we need to replace our ERP?'],
                'answer' => [
                    'id' => 'Hampir tidak pernah. Yang biasanya dibutuhkan adalah konektor atau modul ekspor yang mengirim data transaksi ke mesin pajak, ditambah beberapa kolom data. Kami menulis spesifikasinya; tim TI atau vendor ERP Anda yang membangunnya.',
                    'en' => 'Almost never. What is usually needed is a connector or export module that sends transaction data to the tax engine, plus a few extra data fields. We write the specification; your IT team or ERP vendor builds it.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana sebaiknya hak akses dan keamanan akun dikelola?',
                    'en' => 'How should access rights and account security be managed?',
                ],
                'answer' => [
                    'id' => 'Portal pajak dan alat pelaporan mengatur siapa yang boleh bertindak atas nama perusahaan, termasuk membayar dan menandatangani laporan pajak. Kami membantu merancang matriks akses agar tidak ada satu orang yang memegang semua hak, ditambah prosedur ketika staf kunci keluar. Kami tidak pernah menyimpan kredensial di luar sistem yang Anda setujui.',
                    'en' => 'Tax portals and filing tools control who can act on the company\'s behalf, including who can pay and who can sign a return. We help you design an access matrix so no single person holds every right, plus a procedure for when key staff leave. We never store credentials outside systems you have approved.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah pelatihan bisa diberikan untuk tim di beberapa kota?',
                    'en' => 'Can you train teams in several cities?',
                ],
                'answer' => [
                    'id' => 'Bisa. Kami mengadakan sesi daring untuk seluruh cabang dan sesi praktik di kantor Anda untuk tim inti. Materi disusun dari transaksi nyata perusahaan Anda, bukan slide umum, dan dilengkapi rekaman untuk karyawan baru.',
                    'en' => 'Yes. We run online sessions for every branch and hands-on sessions at your office for the core team. The material is built from your own transactions, not generic slides, and recorded for new joiners.',
                ],
            ],
        ],
        'seo' => [
            'title' => ['id' => 'Teknologi & Otomasi Pajak | Saka', 'en' => 'Tax Technology & Automation | Saka'],
            'description' => [
                'id' => 'Siapkan data master, integrasi ERP, hak akses, dan tim untuk pajak otomatis. Terbitkan faktur dengan pajak yang benar dan tutup buku lebih cepat.',
                'en' => 'Get your master data, ERP integration, access rights and team ready for automated tax. Issue correct invoices without rekeying, and close faster.',
            ],
        ],
    ],
];
