<?php

/*
 * Seed content: services (6 items, bilingual id/en).
 * All statistics, client names and outcomes are fictional sample content.
 */

return [
    [
        'key' => 'compliance',
        'icon' => 'ClipboardCheck',
        'featured' => true,
        'title' => [
            'id' => 'Kepatuhan Pajak Korporat',
            'en' => 'Corporate Tax Compliance',
        ],
        'slug' => [
            'id' => 'kepatuhan-pajak-korporat',
            'en' => 'corporate-tax-compliance',
        ],
        'excerpt' => [
            'id' => 'SPT Masa dan Tahunan disiapkan, direview partner, dan dilaporkan tepat waktu. Tim Anda fokus pada bisnis, bukan pada tenggat.',
            'en' => 'Monthly and annual returns prepared, partner-reviewed and filed on time, so your finance team runs the business instead of chasing deadlines.',
        ],
        'problem' => [
            'id' => '<p>Setiap bulan tim pajak Anda berpacu dengan tenggat: PPh 21, PPh 23/26, PPh 4(2), PPN, dan e-Faktur, sambil menutup buku. Rekonsiliasi sering tertunda, dan selisih kecil baru terlihat ketika SP2DK datang.</p><p>Tim internal dua orang tidak punya waktu untuk mengikuti setiap perubahan aturan. Satu kesalahan pemotongan atau satu faktur yang terlambat bisa berujung sanksi, koreksi, dan pertanyaan dari auditor laporan keuangan.</p>',
            'en' => '<p>Every month your tax team races the calendar: employee withholding, PPh 23/26, final tax, VAT and e-Faktur, all while closing the books. Reconciliations slip, and small differences only surface when a clarification letter (SP2DK) arrives.</p><p>A two-person in-house team has no time to keep up with every rule change. One withholding error or one late invoice can turn into penalties, adjustments and awkward questions from your statutory auditor.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami memasang kalender kepatuhan per entitas, menyiapkan atau mereview setiap SPT, dan merekonsiliasi angka pajak dengan pembukuan sebelum dilaporkan. Partner yang sama menandatangani review setiap bulan, sehingga konteks bisnis Anda tidak hilang di tengah jalan.</p><ul><li>Kalender tenggat per entitas, dengan pengingat H-7 dan H-3</li><li>Rekonsiliasi bulanan PPN dan PPh potong pungut terhadap buku besar</li><li>Review SPT Tahunan PPh Badan, termasuk koreksi fiskal dan kredit pajak</li><li>Ekualisasi tahunan: peredaran usaha terhadap PPN, biaya terhadap objek PPh potong pungut</li></ul>',
            'en' => '<p>We set up a compliance calendar for each entity, prepare or review every return, and reconcile the tax figures to your ledger before anything is filed. The same partner signs off the review every month, so the context of your business is never lost along the way.</p><ul><li>An entity-by-entity deadline calendar with reminders seven and three days out</li><li>Monthly reconciliation of VAT and withholding taxes to the general ledger</li><li>Review of the annual corporate income tax return, including fiscal adjustments and tax credits</li><li>Year-end equalisation: turnover against VAT, expenses against withholding tax bases</li></ul>',
        ],
        'outcome' => [
            'id' => '<p>Anda mendapatkan kepatuhan yang dapat diprediksi: setiap SPT dilaporkan sebelum tenggat, setiap angka punya kertas kerja, dan setiap selisih ditutup sebelum ditanyakan DJP.</p><p>Ketika SP2DK atau pemeriksaan datang, dokumen pendukung sudah tersusun, sehingga respons Anda cepat dan konsisten.</p>',
            'en' => '<p>You get compliance you can predict: every return filed ahead of the deadline, every number backed by a working paper, and every difference explained before the tax office asks.</p><p>When a clarification letter or an audit notice arrives, the supporting documents are already in order, so your response is fast and consistent.</p>',
        ],
        'industries' => [
            'id' => ['Manufaktur', 'Distribusi & Perdagangan', 'Logistik', 'Farmasi & Kesehatan', 'Teknologi'],
            'en' => ['Manufacturing', 'Distribution & Trading', 'Logistics', 'Pharmaceuticals & Healthcare', 'Technology'],
        ],
        'deliverables' => [
            'id' => [
                'Kalender kepatuhan per entitas',
                'SPT Masa PPh dan PPN siap lapor',
                'SPT Tahunan PPh Badan beserta koreksi fiskal',
                'Kertas kerja rekonsiliasi bulanan',
                'Laporan ekualisasi tahunan',
                'Ringkasan risiko kuartalan untuk direksi',
            ],
            'en' => [
                'Compliance calendar for each entity',
                'Monthly income tax and VAT returns, ready to file',
                'Annual corporate income tax return with fiscal adjustments',
                'Monthly reconciliation working papers',
                'Year-end equalisation report',
                'Quarterly risk summary for the board',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Diagnosis', 'text' => 'Kami mereview SPT 12 bulan terakhir dan mencari selisih terhadap laporan keuangan. Hasilnya daftar prioritas perbaikan.'],
                ['title' => 'Desain', 'text' => 'Kalender, pembagian peran, dan format data dari ERP disepakati bersama tim Anda.'],
                ['title' => 'Eksekusi', 'text' => 'SPT disiapkan atau direview setiap bulan, direkonsiliasi, lalu dilaporkan sebelum tenggat.'],
                ['title' => 'Kawal', 'text' => 'Ekualisasi tahunan, ringkasan risiko kuartalan, dan pembaruan regulasi yang relevan bagi bisnis Anda.'],
            ],
            'en' => [
                ['title' => 'Diagnose', 'text' => 'We review the last 12 months of returns against your financial statements and list the gaps to fix first.'],
                ['title' => 'Design', 'text' => 'We agree the calendar, the division of roles and the data format from your ERP with your team.'],
                ['title' => 'Deliver', 'text' => 'Every month, returns are prepared or reviewed, reconciled and filed ahead of the deadline.'],
                ['title' => 'Safeguard', 'text' => 'Year-end equalisation, a quarterly risk summary and the regulatory updates that actually affect you.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 1200, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'SPT ditangani setiap tahun', 'en' => 'returns handled every year']],
            ['value' => 100, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'SPT klien retainer dilaporkan sebelum tenggat', 'en' => 'of retainer clients\' returns filed before the deadline']],
            ['value' => 3, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 0, 'label' => ['id' => 'SPT Masa siap direview sebelum tenggat', 'en' => 'monthly returns ready for review before the deadline']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apakah Saka mengambil alih seluruh pelaporan, atau hanya mereview?',
                    'en' => 'Does Saka take over all filings, or only review them?',
                ],
                'answer' => [
                    'id' => 'Keduanya bisa. Banyak klien memakai model review: tim internal menyiapkan, kami memeriksa dan memberi catatan sebelum dilaporkan. Untuk entitas tanpa staf pajak, kami menyiapkan dan melaporkan atas kuasa Anda. Model dan batas tanggung jawabnya ditetapkan di surat perikatan.',
                    'en' => 'Either. Many clients use a review model: the in-house team prepares, and we check and comment before filing. For entities without tax staff, we prepare and file on your behalf under a power of attorney. The model and the limits of responsibility are set out in the engagement letter.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apa itu ekualisasi dan mengapa penting?',
                    'en' => 'What is equalisation and why does it matter?',
                ],
                'answer' => [
                    'id' => 'Ekualisasi mencocokkan angka antar-jenis pajak dan laporan keuangan, misalnya DPP PPN Keluaran dengan peredaran usaha, atau biaya jasa dengan objek PPh 23. Selisih yang tidak dapat dijelaskan adalah salah satu pemicu SP2DK yang paling umum. Kami menyusunnya setiap tahun sebelum SPT Tahunan dilaporkan, lengkap dengan penjelasan per selisih.',
                    'en' => 'Equalisation reconciles figures across tax types and the financial statements, for example the output VAT base against turnover, or service expenses against the PPh 23 withholding base. Unexplained differences are one of the most common triggers for a clarification letter. We prepare it every year before the annual return is filed, with an explanation for each difference.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana jika kami menemukan kesalahan pada SPT periode lalu?',
                    'en' => 'What if we find an error in a past return?',
                ],
                'answer' => [
                    'id' => 'SPT dapat dibetulkan selama DJP belum memulai pemeriksaan atas periode tersebut, dengan sanksi administrasi atas kekurangan bayar yang timbul. Kami menghitung dampaknya terlebih dahulu, lalu menyarankan apakah pembetulan perlu dilakukan dan kapan waktu yang tepat. Pembetulan atas inisiatif sendiri umumnya jauh lebih murah daripada koreksi hasil pemeriksaan.',
                    'en' => 'A return can be amended as long as the tax office has not started an audit of that period, with administrative penalties on any resulting underpayment. We quantify the impact first, then advise whether to amend and when. A voluntary amendment is usually far cheaper than an audit adjustment.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Data apa yang perlu kami kirim setiap bulan?',
                    'en' => 'What data do we need to send each month?',
                ],
                'answer' => [
                    'id' => 'Umumnya buku besar, daftar pembayaran ke vendor dan karyawan, data faktur keluaran dan masukan, serta bukti potong yang Anda terima. Kami menyepakati format ekspor dari ERP Anda sejak awal agar tidak ada input ulang. Batas kirim data ditetapkan beberapa hari sebelum tenggat lapor.',
                    'en' => 'Typically the general ledger, payment listings for vendors and employees, output and input invoice data, and the withholding slips you have received. We agree an export format from your ERP at the start, so nothing is keyed in twice. The data cut-off is set a few days before each filing deadline.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Kepatuhan Pajak Korporat untuk Perusahaan Menengah',
                'en' => 'Corporate Tax Compliance for Mid-Sized Companies',
            ],
            'description' => [
                'id' => 'SPT Masa dan Tahunan disiapkan, direkonsiliasi, dan direview partner sebelum tenggat. Kepatuhan pajak yang dapat diprediksi untuk perusahaan menengah.',
                'en' => 'Monthly and annual tax returns prepared, reconciled and partner-reviewed before every deadline. Predictable tax compliance for mid-sized companies.',
            ],
        ],
    ],

    [
        'key' => 'audit',
        'icon' => 'Scale',
        'featured' => true,
        'title' => [
            'id' => 'Pendampingan Pemeriksaan & Sengketa',
            'en' => 'Tax Audit & Dispute Resolution',
        ],
        'slug' => [
            'id' => 'pendampingan-pemeriksaan-sengketa-pajak',
            'en' => 'tax-audit-dispute-resolution',
        ],
        'excerpt' => [
            'id' => 'Dari SP2DK hingga Pengadilan Pajak, partner kami memimpin setiap tahap. Argumen disusun dari data, bukan dari asumsi.',
            'en' => 'From the first clarification letter to the Tax Court, a partner leads every stage. Arguments are built on evidence, not assumptions.',
        ],
        'problem' => [
            'id' => '<p>Surat dari KPP datang dengan tenggat yang ketat: SP2DK, pemberitahuan pemeriksaan, atau SPHP berisi koreksi bernilai miliaran. Tim Anda harus menyiapkan dokumen beberapa tahun ke belakang sambil tetap menjalankan operasional.</p><p>Yang paling mengganggu bukan nilai koreksinya, melainkan ketidakpastiannya: argumen mana yang kuat, berapa eksposur terburuk, dan apakah perlu sampai keberatan atau banding.</p>',
            'en' => '<p>A letter from the tax office lands with a tight deadline: a clarification request, an audit notice, or a notice of audit findings with adjustments running into billions of rupiah. Your team has to pull together years of records while keeping the business running.</p><p>What keeps you up at night is not the amount, but the uncertainty. Which arguments will hold, what is the worst case, and is it worth going to objection or appeal?</p>',
        ],
        'approach' => [
            'id' => '<p>Partner yang memimpin perkara Anda pernah duduk di sisi pemeriksa. Kami memetakan setiap koreksi, menilai kekuatan argumennya, dan menyusun strategi sebelum pertemuan pertama dengan pemeriksa.</p><ul><li>Pemetaan koreksi beserta estimasi eksposur terburuk dan terbaik</li><li>Tanggapan tertulis atas SP2DK, SPHP, dan risalah pembahasan akhir</li><li>Pendampingan pada pembahasan akhir hasil pemeriksaan dan forum quality assurance</li><li>Keberatan, banding, dan representasi di Pengadilan Pajak oleh kuasa hukum berizin</li></ul>',
            'en' => '<p>The partner leading your case has sat on the auditor\'s side of the table. We map every adjustment, test the strength of each argument and agree a strategy before the first meeting with the audit team.</p><ul><li>An adjustment map with best- and worst-case exposure</li><li>Written responses to clarification letters, audit findings and closing-conference minutes</li><li>Representation at the closing conference and the quality assurance review</li><li>Objections, appeals and Tax Court representation by a licensed tax attorney</li></ul>',
        ],
        // GANTI: hasil perkara contoh (fiktif)
        'outcome' => [
            'id' => '<p>Anda tahu posisi Anda sejak minggu pertama: koreksi mana yang patut diterima, mana yang harus dilawan, dan berapa biayanya. Setiap tanggapan didukung dokumen yang dapat diuji.</p><p>Pada salah satu perkara terbaru, ketetapan Rp27,8 miliar berkurang 86% di tahap keberatan, tanpa perlu banding.</p>',
            'en' => '<p>You know where you stand from week one: which adjustments to accept, which to contest, and what each path will cost. Every response is backed by documents that stand up to scrutiny.</p><p>In a recent case, an IDR 27.8 bn assessment was cut by 86% at objection, with no need to appeal.</p>',
        ],
        'industries' => [
            'id' => ['Distribusi & Perdagangan', 'Manufaktur', 'Properti & Konstruksi', 'Perkebunan & Agribisnis'],
            'en' => ['Distribution & Trading', 'Manufacturing', 'Property & Construction', 'Plantations & Agribusiness'],
        ],
        'deliverables' => [
            'id' => [
                'Peta koreksi dan estimasi eksposur',
                'Tanggapan tertulis atas SP2DK dan SPHP',
                'Indeks dokumen pendukung dan kertas kerja',
                'Surat keberatan dan memori banding',
                'Representasi di Pengadilan Pajak',
            ],
            'en' => [
                'Adjustment map and exposure estimate',
                'Written responses to clarification letters and audit findings',
                'Supporting document index and working papers',
                'Objection letter and appeal brief',
                'Tax Court representation',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Diagnosis', 'text' => 'Kami membaca surat, memetakan koreksi, dan menghitung eksposur awal dalam lima hari kerja.'],
                ['title' => 'Desain', 'text' => 'Strategi argumen, daftar dokumen, dan batas posisi tawar disepakati dengan direksi.'],
                ['title' => 'Eksekusi', 'text' => 'Tanggapan tertulis disusun dan partner hadir di setiap pertemuan dengan pemeriksa.'],
                ['title' => 'Kawal', 'text' => 'Bila perlu, perkara dilanjutkan ke keberatan atau banding hingga putusan dan pengembalian dana.'],
            ],
            'en' => [
                ['title' => 'Diagnose', 'text' => 'We read the letter, map the adjustments and estimate the initial exposure within five working days.'],
                ['title' => 'Design', 'text' => 'We agree the line of argument, the document list and your negotiating limits with the board.'],
                ['title' => 'Deliver', 'text' => 'We draft the written responses, and a partner attends every meeting with the auditors.'],
                ['title' => 'Safeguard', 'text' => 'Where needed, we take the case to objection or appeal, through to the decision and any refund.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 260, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'perkara pemeriksaan dan sengketa sejak 2012', 'en' => 'audits and disputes handled since 2012']],
            ['value' => 71, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'keberatan dikabulkan sebagian atau seluruhnya', 'en' => 'of objections upheld in part or in full']],
            ['value' => 5, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 0, 'label' => ['id' => 'hingga peta koreksi dan eksposur awal', 'en' => 'to a first adjustment and exposure map']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apa beda SP2DK dengan pemeriksaan?',
                    'en' => 'How is an SP2DK different from a tax audit?',
                ],
                'answer' => [
                    'id' => 'SP2DK adalah permintaan penjelasan atas data atau keterangan yang dimiliki DJP. Ini bagian dari pengawasan, bukan pemeriksaan. Tanggapan yang lengkap dan konsisten sering menutup persoalan di tahap ini. Jika penjelasan dinilai tidak memadai, KPP dapat mengusulkan pemeriksaan.',
                    'en' => 'An SP2DK is a request to explain data the tax office holds about you. It is part of routine supervision, not an audit. A complete, consistent response often closes the matter at this stage. If the explanation is judged inadequate, the tax office may propose an audit.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah kami harus membayar ketetapan sebelum mengajukan keberatan?',
                    'en' => 'Do we have to pay the assessment before filing an objection?',
                ],
                'answer' => [
                    'id' => 'Jumlah yang telah Anda setujui dalam pembahasan akhir hasil pemeriksaan wajib dilunasi sebelum keberatan diajukan. Pembayaran atas bagian yang disengketakan dapat ditunda sampai keputusan keberatan terbit, tetapi ada sanksi denda bila keberatan ditolak atau hanya dikabulkan sebagian. Kami menghitung skenario ini sebelum Anda memutuskan.',
                    'en' => 'Any amount you agreed at the closing conference must be paid before the objection is filed. Payment of the disputed portion can be deferred until the objection decision, but a penalty applies if the objection is rejected or only partly granted. We model these scenarios before you decide.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Berapa lama proses keberatan dan banding?',
                    'en' => 'How long do objections and appeals take?',
                ],
                'answer' => [
                    'id' => 'Keberatan diajukan paling lama tiga bulan sejak tanggal ketetapan, dan DJP wajib memutusnya paling lama 12 bulan sejak surat keberatan diterima. Banding di Pengadilan Pajak umumnya berlangsung lebih lama, bergantung pada jadwal persidangan. Kami menyusun linimasa realistis beserta dampaknya ke arus kas sejak awal.',
                    'en' => 'An objection must be filed within three months of the assessment date, and the tax authority must decide it within 12 months of receipt. Appeals at the Tax Court generally take longer, depending on the hearing schedule. We set out a realistic timeline and its cash-flow impact from the start.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Siapa yang mewakili kami di Pengadilan Pajak?',
                    'en' => 'Who represents us at the Tax Court?',
                ],
                'answer' => [
                    'id' => 'Kuasa hukum di Pengadilan Pajak harus memiliki izin kuasa hukum yang berlaku. Partner Tax Dispute kami memegang izin tersebut dan menangani persidangan sendiri, didukung tim yang menyusun berkas. Anda tetap dapat diminta hadir untuk memberikan keterangan faktual bila majelis memerlukannya.',
                    'en' => 'Representatives at the Tax Court must hold a valid tax attorney licence. Our Tax Dispute partner holds one and argues the hearings personally, supported by the team that prepares the file. You may still be asked to attend to give factual testimony if the panel requires it.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Pendampingan Pemeriksaan & Sengketa Pajak',
                'en' => 'Tax Audit & Dispute Resolution in Indonesia',
            ],
            'description' => [
                'id' => 'Pendampingan SP2DK, pemeriksaan, keberatan, hingga banding di Pengadilan Pajak, dipimpin partner yang pernah di sisi pemeriksa. Eksposur jelas sejak awal.',
                'en' => 'Support from SP2DK and tax audits through objection and Tax Court appeal, led by a partner who has been on the auditor\'s side. Clear exposure from day one.',
            ],
        ],
    ],

    [
        'key' => 'transfer-pricing',
        'icon' => 'Network',
        'featured' => true,
        'title' => [
            'id' => 'Transfer Pricing',
            'en' => 'Transfer Pricing',
        ],
        'slug' => [
            'id' => 'transfer-pricing',
            'en' => 'transfer-pricing',
        ],
        'excerpt' => [
            'id' => 'Master File, Local File, dan kebijakan harga antarperusahaan yang konsisten, siap sebelum pemeriksa menanyakannya.',
            'en' => 'Master File, Local File and a consistent intercompany pricing policy, ready before the auditor asks for them.',
        ],
        'problem' => [
            'id' => '<p>Grup Anda tumbuh: ada pabrik, entitas distribusi, mungkin induk di luar negeri. Penjualan barang, jasa manajemen, royalti, dan pinjaman antarperusahaan terjadi setiap bulan, tetapi harganya ditetapkan berdasarkan kebiasaan, bukan analisis.</p><p>Transfer pricing adalah salah satu sumber koreksi terbesar dalam pemeriksaan. Tanpa dokumentasi yang siap saat diminta, perusahaan kehilangan posisi tawar sejak hari pertama.</p>',
            'en' => '<p>Your group is growing: a factory, a distribution company, perhaps a parent overseas. Goods, management services, royalties and loans flow between entities every month, but the prices were set by habit rather than analysis.</p><p>Transfer pricing is one of the largest sources of audit adjustments. Without documentation ready on request, you lose your negotiating position on day one.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami memulai dari model bisnis, bukan dari template. Fungsi, aset, dan risiko setiap entitas dipetakan melalui wawancara dengan pengelola operasional, lalu diuji dengan data pembanding yang dapat dipertanggungjawabkan.</p><ul><li>Uji kewajiban dokumentasi per entitas setiap tahun</li><li>Analisis fungsi, aset, dan risiko (FAR) serta karakterisasi entitas</li><li>Analisis kesebandingan dengan basis data pembanding komersial</li><li>Kebijakan transfer pricing grup dan penyesuaian harga sebelum tutup buku</li></ul>',
            'en' => '<p>We start from the business model, not a template. We map each entity\'s functions, assets and risks through interviews with the people who run operations, then test the results against defensible comparable data.</p><ul><li>An annual test of documentation obligations for every entity</li><li>Functional analysis (functions, assets, risks) and entity characterisation</li><li>Comparability analysis using commercial benchmarking databases</li><li>A group transfer pricing policy, with price adjustments made before year-end close</li></ul>',
        ],
        // GANTI: hasil perikatan contoh (fiktif)
        'outcome' => [
            'id' => '<p>Anda memiliki Master File dan Local File yang siap diserahkan saat diminta, kebijakan harga yang dipahami tim keuangan, serta angka yang konsisten antara dokumen, SPT, dan laporan keuangan.</p><p>Untuk grup PT Kirana Medika Farma, dokumentasi empat entitas selesai dalam 11 minggu.</p>',
            'en' => '<p>You hold a Master File and Local File ready to hand over on request, a pricing policy your finance team understands, and figures that match across the documentation, the tax return and the financial statements.</p><p>For the PT Kirana Medika Farma group, documentation for four entities was completed in 11 weeks.</p>',
        ],
        'industries' => [
            'id' => ['Manufaktur', 'Farmasi & Kesehatan', 'Distribusi & Perdagangan', 'Perkebunan & Agribisnis', 'Teknologi'],
            'en' => ['Manufacturing', 'Pharmaceuticals & Healthcare', 'Distribution & Trading', 'Plantations & Agribusiness', 'Technology'],
        ],
        'deliverables' => [
            'id' => [
                'Uji kewajiban dokumentasi per entitas',
                'Master File dan Local File',
                'Pemenuhan kewajiban CbCR bila grup memenuhi kriteria',
                'Analisis FAR dan benchmarking',
                'Kebijakan transfer pricing grup',
                'Draf perjanjian transaksi afiliasi',
            ],
            'en' => [
                'Documentation obligation test for each entity',
                'Master File and Local File',
                'CbCR compliance where the group meets the criteria',
                'Functional analysis and benchmarking',
                'Group transfer pricing policy',
                'Draft intercompany agreements',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Diagnosis', 'text' => 'Kami memetakan seluruh transaksi afiliasi dan menguji kewajiban dokumentasi setiap entitas.'],
                ['title' => 'Desain', 'text' => 'Analisis FAR, pemilihan metode, dan pencarian pembanding disepakati sebelum dokumen ditulis.'],
                ['title' => 'Eksekusi', 'text' => 'Master File dan Local File disusun, direview partner, dan diselaraskan dengan SPT Tahunan.'],
                ['title' => 'Kawal', 'text' => 'Margin dipantau setiap kuartal agar penyesuaian harga dilakukan sebelum tutup buku, bukan sesudahnya.'],
            ],
            'en' => [
                ['title' => 'Diagnose', 'text' => 'We map every related-party transaction and test each entity\'s documentation obligations.'],
                ['title' => 'Design', 'text' => 'We agree the functional analysis, method and comparable search before a single page is written.'],
                ['title' => 'Deliver', 'text' => 'We draft the Master File and Local File, have them partner-reviewed and align them with the annual return.'],
                ['title' => 'Safeguard', 'text' => 'We monitor margins quarterly, so price adjustments happen before year-end close, not after.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 45, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'Local File disusun setiap tahun', 'en' => 'Local Files prepared each year']],
            ['value' => 18, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'grup usaha didampingi secara berkelanjutan', 'en' => 'business groups on ongoing engagements']],
            ['value' => 11, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'dokumentasi empat entitas selesai', 'en' => 'to document four entities']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Kapan perusahaan wajib menyusun dokumentasi transfer pricing?',
                    'en' => 'When is a company required to prepare transfer pricing documentation?',
                ],
                'answer' => [
                    'id' => 'Kewajiban ditentukan oleh nilai peredaran bruto dan nilai transaksi afiliasi pada tahun sebelumnya, serta lokasi pihak afiliasi, misalnya di yurisdiksi bertarif pajak lebih rendah. Ambang batasnya dapat berubah, jadi kami mengujinya ulang setiap tahun untuk setiap entitas. Perusahaan yang tidak wajib dokumentasi tetap harus menerapkan prinsip kewajaran dan kelaziman usaha.',
                    'en' => 'The obligation depends on the prior year\'s gross turnover and related-party transaction values, and on where the counterparties are, for example in lower-tax jurisdictions. Thresholds can change, so we retest every entity every year. Companies below the thresholds must still price their transactions at arm\'s length.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Kapan dokumen harus sudah tersedia?',
                    'en' => 'When must the documentation be ready?',
                ],
                'answer' => [
                    'id' => 'Master File dan Local File harus tersedia paling lambat empat bulan setelah akhir tahun pajak dan diserahkan ketika diminta DJP. Ikhtisarnya juga dilampirkan pada SPT Tahunan PPh Badan. Karena itu kami menyarankan penyusunan dimulai segera setelah tutup buku, bukan menjelang tenggat SPT.',
                    'en' => 'The Master File and Local File must be available no later than four months after the end of the tax year, and handed over when the tax office requests them. A summary is also attached to the annual corporate income tax return. That is why we recommend starting right after year-end close, not just before the filing deadline.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah transaksi dengan afiliasi dalam negeri juga perlu didokumentasikan?',
                    'en' => 'Do domestic related-party transactions need documenting too?',
                ],
                'answer' => [
                    'id' => 'Ya. Kewajiban dokumentasi tidak terbatas pada transaksi lintas negara. Transaksi antarentitas di dalam negeri tetap harus wajar, dan menjadi perhatian pemeriksa terutama bila ada perbedaan perlakuan pajak, misalnya salah satu pihak menikmati fasilitas atau memiliki rugi fiskal.',
                    'en' => 'Yes. Documentation is not limited to cross-border dealings. Transactions between Indonesian entities must still be at arm\'s length, and auditors look closely at them where the parties are taxed differently, for instance when one enjoys an incentive or carries tax losses.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apa itu CbCR dan apakah grup kami terkena?',
                    'en' => 'What is CbCR and does it apply to our group?',
                ],
                'answer' => [
                    'id' => 'Laporan per negara (Country-by-Country Report) diwajibkan bagi grup usaha multinasional dengan peredaran bruto konsolidasi di atas ambang tertentu, terutama jika induknya berkedudukan di Indonesia. Sebagian besar grup menengah domestik tidak terkena, tetapi status kewajiban dan pemberitahuannya tetap perlu dicek setiap tahun. Kami memeriksanya sebagai bagian dari uji kewajiban dokumentasi.',
                    'en' => 'The Country-by-Country Report is required of multinational groups whose consolidated revenue exceeds a set threshold, particularly where the ultimate parent is Indonesian. Most domestic mid-sized groups fall outside it, but the obligation and any notification requirement should still be checked every year. We cover this in our annual documentation test.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Dokumentasi Transfer Pricing: Master File & Local File',
                'en' => 'Transfer Pricing Documentation in Indonesia',
            ],
            'description' => [
                'id' => 'Master File, Local File, dan kebijakan transfer pricing grup yang disusun dari model bisnis Anda. Dokumen siap diserahkan saat diminta pemeriksa pajak.',
                'en' => 'Master File, Local File and a group transfer pricing policy built from your business model, ready to hand over the moment a tax auditor asks for them.',
            ],
        ],
    ],

    [
        'key' => 'vat-refund',
        'icon' => 'ReceiptText',
        'featured' => true,
        'title' => [
            'id' => 'Restitusi PPN',
            'en' => 'VAT Refund',
        ],
        'slug' => [
            'id' => 'restitusi-ppn',
            'en' => 'vat-refund',
        ],
        'excerpt' => [
            'id' => 'Lebih bayar PPN adalah kas Anda yang tertahan. Kami menyiapkan berkas restitusi yang lolos pemeriksaan dan mempercepat pencairannya.',
            'en' => 'Overpaid VAT is your own cash, locked up. We build refund files that survive the audit and get the money back sooner.',
        ],
        'problem' => [
            'id' => '<p>Eksportir dan perusahaan dengan investasi besar sering berada dalam posisi lebih bayar PPN setiap bulan. Miliaran rupiah tertahan, sementara modal kerja dibiayai pinjaman bank.</p><p>Banyak perusahaan memilih mengkompensasikan lebih bayar ke masa berikutnya karena khawatir restitusi memicu pemeriksaan. Kekhawatiran itu wajar bila faktur masukan dan dokumen ekspor belum rapi.</p>',
            'en' => '<p>Exporters and companies with heavy capital spending often sit in a VAT overpayment position month after month. Billions of rupiah are locked up while working capital is funded by bank loans.</p><p>Many companies simply carry the overpayment forward, worried that a refund claim will trigger an audit. That worry is justified when input invoices and export documents are not in order.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami menguji kelayakan sebelum mengajukan. Setiap Faktur Pajak Masukan dicocokkan dengan data lawan transaksi, dan setiap ekspor dicocokkan dengan dokumen pabean serta bukti penerimaan, sehingga pemeriksa menemukan berkas yang sudah lengkap.</p><ul><li>Uji kelayakan jalur pengembalian pendahuluan atau restitusi melalui pemeriksaan</li><li>Validasi Faktur Pajak Masukan terhadap status pelaporan penjual</li><li>Rekonsiliasi ekspor dengan PEB, invoice, dan bukti penerimaan devisa</li><li>Pendampingan penelitian atau pemeriksaan hingga SKPLB terbit dan dana cair</li></ul>',
            'en' => '<p>We test eligibility before we file. Every input VAT invoice is matched to the supplier\'s data, and every export is matched to customs documents and proof of payment, so the auditor finds a file that is already complete.</p><ul><li>An assessment of eligibility for the expedited (preliminary) refund route or a refund via audit</li><li>Validation of input VAT invoices against each supplier\'s filing status</li><li>Reconciliation of exports to export declarations, invoices and receipts</li><li>Support through the review or audit until the overpayment assessment is issued and the cash is paid</li></ul>',
        ],
        // GANTI: hasil perikatan contoh (fiktif)
        'outcome' => [
            'id' => '<p>Kas kembali ke perusahaan dengan koreksi seminimal mungkin. Anda juga mendapat prosedur internal agar permohonan berikutnya bisa diajukan lebih cepat dan dengan risiko lebih rendah.</p><p>PT Arunika Komponen Otomotif menerima restitusi PPN Rp12,4 miliar dalam 9 bulan, tanpa koreksi.</p>',
            'en' => '<p>Cash comes back to the business with as few adjustments as possible. You also get an internal procedure, so the next claim goes in faster and with less risk.</p><p>PT Arunika Komponen Otomotif received an IDR 12.4 bn VAT refund within nine months, with no adjustments.</p>',
        ],
        'industries' => [
            'id' => ['Manufaktur Berorientasi Ekspor', 'Komponen Otomotif', 'Perkebunan & Pengolahan Sawit', 'Perikanan & Pangan Olahan'],
            'en' => ['Export Manufacturing', 'Automotive Components', 'Palm Oil Plantations & Processing', 'Fisheries & Processed Food'],
        ],
        'deliverables' => [
            'id' => [
                'Analisis kelayakan dan pilihan jalur restitusi',
                'Daftar validasi Faktur Pajak Masukan',
                'Rekonsiliasi ekspor dan dokumen pabean',
                'Berkas permohonan restitusi',
                'Tanggapan pemeriksaan dan pembahasan akhir',
                'Prosedur internal untuk restitusi berulang',
            ],
            'en' => [
                'Eligibility analysis and choice of refund route',
                'Input VAT invoice validation schedule',
                'Export and customs document reconciliation',
                'Refund application file',
                'Audit responses and closing-conference support',
                'Internal procedure for recurring refunds',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Diagnosis', 'text' => 'Kami menghitung nilai lebih bayar yang layak diajukan dan menandai faktur atau transaksi yang berisiko.'],
                ['title' => 'Desain', 'text' => 'Jalur restitusi dipilih dan berkas disusun per masa, lengkap dengan indeks dokumen.'],
                ['title' => 'Eksekusi', 'text' => 'Permohonan diajukan, dan setiap permintaan pemeriksa dijawab dalam hitungan hari, bukan minggu.'],
                ['title' => 'Kawal', 'text' => 'Kami memantau hingga SKPLB terbit dan dana cair, lalu menyusun prosedur untuk permohonan berikutnya.'],
            ],
            'en' => [
                ['title' => 'Diagnose', 'text' => 'We calculate the refundable overpayment and flag the invoices and transactions that carry risk.'],
                ['title' => 'Design', 'text' => 'We choose the refund route and build the file period by period, with a full document index.'],
                ['title' => 'Deliver', 'text' => 'We file the claim and answer every auditor request in days, not weeks.'],
                ['title' => 'Safeguard', 'text' => 'We follow through until the assessment is issued and the cash lands, then write the procedure for the next claim.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 186, 'prefix' => 'Rp', 'suffix' => ['id' => ' M', 'en' => ' bn'], 'decimals' => 0, 'label' => ['id' => 'restitusi diamankan untuk klien sejak 2012', 'en' => 'in refunds secured for clients since 2012']],
            ['value' => 96, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => ['id' => 'rata-rata nilai permohonan yang dikabulkan', 'en' => 'average share of claimed amounts granted']],
            ['value' => 9, 'prefix' => '', 'suffix' => ['id' => ' bulan', 'en' => ' months'], 'decimals' => 0, 'label' => ['id' => 'restitusi Rp12,4 M cair tanpa koreksi', 'en' => 'to release an IDR 12.4 bn refund, no adjustments']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Kapan lebih bayar PPN dapat dimintakan restitusi?',
                    'en' => 'When can a VAT overpayment be refunded?',
                ],
                'answer' => [
                    'id' => 'Pada prinsipnya lebih bayar PPN dikompensasikan ke masa berikutnya dan baru dapat dimintakan kembali pada akhir tahun buku. Pengusaha Kena Pajak tertentu, misalnya eksportir barang atau jasa kena pajak, dapat mengajukannya setiap masa. Kami memastikan dulu kategori mana yang berlaku bagi Anda.',
                    'en' => 'As a rule, excess input VAT is carried forward and can only be reclaimed at the end of the financial year. Certain VAT-registered businesses, such as exporters of goods or taxable services, may claim it every period. We first confirm which category applies to you.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah permohonan restitusi pasti memicu pemeriksaan?',
                    'en' => 'Does a refund claim always trigger an audit?',
                ],
                'answer' => [
                    'id' => 'Permohonan restitusi umumnya ditindaklanjuti dengan pemeriksaan. Namun wajib pajak yang memenuhi kriteria tertentu, misalnya ditetapkan berisiko rendah, dapat memperoleh pengembalian pendahuluan melalui penelitian yang lebih ringkas. Bila jalurnya pemeriksaan, kami memastikan seluruh data pendukung periode itu siap diuji, bukan hanya faktur masukan.',
                    'en' => 'A refund claim is usually followed by an audit. Taxpayers that meet certain criteria, such as low-risk status, can obtain an expedited preliminary refund after a lighter review. Where an audit is likely, we make sure all supporting data for the period is ready for testing, not just the input invoices.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Berapa lama hingga dana cair?',
                    'en' => 'How long until the cash is paid?',
                ],
                'answer' => [
                    'id' => 'Untuk restitusi melalui pemeriksaan, DJP wajib menerbitkan ketetapan paling lama 12 bulan sejak permohonan lengkap diterima. Jalur pengembalian pendahuluan jauh lebih cepat. Dalam pengalaman kami, berkas yang lengkap sejak hari pertama adalah faktor terbesar yang memangkas waktu tunggu.',
                    'en' => 'For refunds via audit, the tax authority must issue its assessment within 12 months of receiving a complete application. The expedited route is much quicker. In our experience, a complete file on day one is the single biggest factor in shortening the wait.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana jika ada Faktur Pajak Masukan dari vendor yang tidak melaporkannya?',
                    'en' => 'What if a supplier has not reported the VAT invoice it issued to us?',
                ],
                'answer' => [
                    'id' => 'Pajak masukan dari faktur yang tidak dilaporkan penjual berisiko tidak dapat dikreditkan. Kami memvalidasi setiap faktur sebelum permohonan diajukan dan memisahkan faktur bermasalah agar tidak menahan seluruh nilai restitusi. Bila perlu, kami membantu Anda meminta vendor melakukan pembetulan.',
                    'en' => 'Input VAT on invoices the supplier has not reported is at risk of being disallowed. We validate every invoice before filing and ring-fence the problem ones, so they do not hold up the whole refund. Where needed, we help you ask the supplier to correct its return.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Restitusi PPN: Cairkan Lebih Bayar Tanpa Koreksi',
                'en' => 'VAT Refund Support for Indonesian Companies',
            ],
            'description' => [
                'id' => 'Pendampingan restitusi PPN dari uji kelayakan, validasi Faktur Pajak Masukan, hingga SKPLB dan pencairan. Kas yang tertahan kembali ke perusahaan Anda.',
                'en' => 'VAT refund support from eligibility testing and input invoice validation through to the overpayment assessment and payout. Get your locked-up cash back.',
            ],
        ],
    ],

    [
        'key' => 'planning',
        'icon' => 'Compass',
        'featured' => false,
        'title' => [
            'id' => 'Perencanaan & Restrukturisasi Pajak',
            'en' => 'Tax Planning & Restructuring',
        ],
        'slug' => [
            'id' => 'perencanaan-restrukturisasi-pajak',
            'en' => 'tax-planning-restructuring',
        ],
        'excerpt' => [
            'id' => 'Ekspansi, akuisisi, masuknya investor, atau suksesi. Kami menguji dampak pajaknya sebelum Anda menandatangani, termasuk tax due diligence.',
            'en' => 'Expansion, acquisition, a new investor or succession. We test the tax impact before you sign, including full tax due diligence.',
        ],
        'problem' => [
            'id' => '<p>Keputusan besar sering diambil cepat: membentuk anak usaha baru, mengakuisisi pesaing, atau membuka pintu bagi investor. Konsekuensi pajaknya baru terlihat bertahun-tahun kemudian, sering kali dalam bentuk koreksi.</p><p>Investor dan bank kini melakukan due diligence pajak sebelum menyuntikkan dana. Eksposur yang tidak terungkap menurunkan valuasi atau membuat transaksi tertahan di menit terakhir.</p>',
            'en' => '<p>Big decisions are often made fast: setting up a new subsidiary, buying a competitor, letting an investor in. The tax consequences surface years later, usually as an audit adjustment.</p><p>Investors and lenders now run tax due diligence before committing capital. Exposures nobody spotted drag down the valuation or stall the deal at the last minute.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami bekerja dengan bahasa keputusan: skenario, angka, dan risiko. Setiap rekomendasi diuji terhadap substansi bisnisnya, karena struktur yang hanya mengejar penghematan pajak tidak bertahan dalam pemeriksaan. Kami menolak skema agresif.</p><ul><li>Pemodelan skenario struktur grup beserta dampaknya ke arus kas</li><li>Tax due diligence di sisi pembeli, maupun vendor due diligence untuk menyiapkan penjualan</li><li>Analisis pajak atas merger, akuisisi, pemekaran usaha, dan pengalihan aset</li><li>Perencanaan suksesi kepemilikan dan kebijakan dividen bisnis keluarga</li></ul>',
            'en' => '<p>We speak the language of decisions: scenarios, numbers and risk. Every recommendation is tested against its commercial substance, because a structure built only to save tax will not survive an audit. We turn down aggressive schemes.</p><ul><li>Scenario modelling of group structures and their cash-flow impact</li><li>Buy-side tax due diligence, and vendor due diligence to prepare a sale</li><li>Tax analysis of mergers, acquisitions, demergers and asset transfers</li><li>Ownership succession and dividend planning for family businesses</li></ul>',
        ],
        // GANTI: hasil perikatan contoh (fiktif)
        'outcome' => [
            'id' => '<p>Direksi menerima memo keputusan, bukan tumpukan pasal: pilihan struktur, dampak pajak per skenario, dan langkah implementasinya. Dalam transaksi, Anda tahu eksposurnya sebelum harga disepakati.</p><p>Dalam due diligence untuk PT Samudra Agro Nusantara, kami mengidentifikasi eksposur Rp41 miliar yang diselesaikan sebelum investor masuk.</p>',
            'en' => '<p>The board receives a decision memo, not a pile of statutes: the structural options, the tax impact of each scenario and the steps to implement it. In a transaction, you know the exposure before the price is agreed.</p><p>In due diligence for PT Samudra Agro Nusantara, we identified IDR 41 bn of exposure, which was resolved before the investor came in.</p>',
        ],
        'industries' => [
            'id' => ['Bisnis Keluarga', 'Perkebunan & Agribisnis', 'Properti', 'Manufaktur', 'Teknologi'],
            'en' => ['Family Businesses', 'Plantations & Agribusiness', 'Property', 'Manufacturing', 'Technology'],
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
                ['title' => 'Diagnosis', 'text' => 'Kami memahami tujuan bisnis, struktur saat ini, dan tenggat transaksi sebelum menyentuh angka.'],
                ['title' => 'Desain', 'text' => 'Dua hingga tiga skenario dimodelkan, lengkap dengan dampak pajak, arus kas, dan risikonya.'],
                ['title' => 'Eksekusi', 'text' => 'Due diligence atau implementasi dijalankan bersama notaris, advokat, dan auditor Anda.'],
                ['title' => 'Kawal', 'text' => 'Setelah transaksi, kami memastikan kewajiban pajak lanjutan dan integrasi entitas berjalan tertib.'],
            ],
            'en' => [
                ['title' => 'Diagnose', 'text' => 'We understand the business objective, the current structure and the deal timetable before touching the numbers.'],
                ['title' => 'Design', 'text' => 'We model two or three scenarios, each with its tax, cash-flow and risk profile.'],
                ['title' => 'Deliver', 'text' => 'We run the due diligence or the implementation alongside your notary, lawyers and auditors.'],
                ['title' => 'Safeguard', 'text' => 'After closing, we make sure follow-on tax obligations and entity integration are handled properly.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 41, 'prefix' => 'Rp', 'suffix' => ['id' => ' M', 'en' => ' bn'], 'decimals' => 0, 'label' => ['id' => 'eksposur terungkap sebelum investor masuk', 'en' => 'of exposure uncovered before an investor came in']],
            ['value' => 30, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => ['id' => 'transaksi dan restrukturisasi didampingi', 'en' => 'transactions and restructurings supported']],
            ['value' => 3, 'prefix' => '', 'suffix' => ['id' => ' minggu', 'en' => ' weeks'], 'decimals' => 0, 'label' => ['id' => 'rata-rata waktu tax due diligence', 'en' => 'typical tax due diligence turnaround']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apa saja cakupan tax due diligence?',
                    'en' => 'What does tax due diligence cover?',
                ],
                'answer' => [
                    'id' => 'Umumnya tahun-tahun pajak yang masih dapat diperiksa, mencakup PPh Badan, PPh potong pungut, PPN, dan transfer pricing. Kami menilai kepatuhan formal, posisi pajak yang berisiko, serta sengketa yang sedang berjalan. Hasilnya berupa eksposur terkuantifikasi yang dapat dipakai dalam negosiasi harga dan klausul ganti rugi.',
                    'en' => 'Typically all tax years still open to audit, covering corporate income tax, withholding taxes, VAT and transfer pricing. We assess formal compliance, risky tax positions and any disputes in progress. The output is a quantified exposure you can use in price negotiations and indemnity clauses.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah merger atau pemekaran usaha bisa dilakukan tanpa beban pajak?',
                    'en' => 'Can a merger or demerger be done tax-neutrally?',
                ],
                'answer' => [
                    'id' => 'Pengalihan harta dalam rangka penggabungan, peleburan, atau pemekaran usaha dapat menggunakan nilai buku bila memenuhi persyaratan, termasuk uji tujuan bisnis, dan prosedur yang ditetapkan DJP. Tanpa itu, pengalihan dinilai pada nilai pasar dan dapat menimbulkan pajak. Kami menyiapkan analisis dan argumentasi tujuan bisnisnya sejak tahap desain.',
                    'en' => 'Assets transferred in a merger, consolidation or demerger can move at book value if the requirements, including a business purpose test, and the prescribed procedures are met. Otherwise the transfer is valued at market price and may be taxable. We build the analysis and the business purpose case from the design stage.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Kapan sebaiknya konsultan pajak dilibatkan dalam transaksi?',
                    'en' => 'When should a tax adviser join a transaction?',
                ],
                'answer' => [
                    'id' => 'Sebelum term sheet ditandatangani. Struktur transaksi, misalnya membeli saham atau membeli aset, menentukan siapa yang menanggung eksposur masa lalu dan pajak atas pengalihan. Mengubah struktur setelah harga disepakati jauh lebih sulit dan mahal.',
                    'en' => 'Before the term sheet is signed. Whether you buy shares or assets determines who carries historic exposures and the tax on the transfer. Changing the structure once the price is agreed is far harder and more expensive.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah Saka menawarkan skema penghematan pajak?',
                    'en' => 'Does Saka offer tax-saving schemes?',
                ],
                'answer' => [
                    'id' => 'Kami menawarkan perencanaan yang berdiri di atas substansi bisnis: memanfaatkan fasilitas yang memang tersedia, memilih struktur yang efisien, dan menghindari pajak berganda. Kami tidak merancang skema yang tujuan utamanya menghindari pajak. Struktur seperti itu berisiko tinggi dalam pemeriksaan dan merusak kepercayaan investor.',
                    'en' => 'We offer planning grounded in commercial substance: using incentives that genuinely apply, choosing efficient structures and avoiding double taxation. We do not design schemes whose main purpose is to avoid tax. Those structures are high-risk in an audit and erode investor confidence.',
                ],
            ],
        ],
        'seo' => [
            'title' => [
                'id' => 'Perencanaan Pajak & Tax Due Diligence | Saka',
                'en' => 'Tax Planning, Restructuring & Due Diligence',
            ],
            'description' => [
                'id' => 'Uji dampak pajak sebelum ekspansi, akuisisi, atau masuknya investor. Tax due diligence dan restrukturisasi grup yang bertumpu pada substansi bisnis.',
                'en' => 'Test the tax impact before you expand, acquire or bring in an investor. Tax due diligence and group restructuring grounded in commercial substance.',
            ],
        ],
    ],

    [
        'key' => 'coretax',
        'icon' => 'Cpu',
        'featured' => false,
        'title' => [
            'id' => 'Kesiapan Coretax & Teknologi Pajak',
            'en' => 'Coretax Readiness & Tax Technology',
        ],
        'slug' => [
            'id' => 'kesiapan-coretax-teknologi-pajak',
            'en' => 'coretax-readiness-tax-technology',
        ],
        'excerpt' => [
            'id' => 'Coretax mengubah cara faktur dibuat, bukti potong diterbitkan, dan SPT dilaporkan. Kami menyiapkan data, sistem, dan tim Anda.',
            'en' => 'Coretax changes how invoices are issued, withholding slips are produced and returns are filed. We get your data, systems and people ready.',
        ],
        'problem' => [
            'id' => '<p>Coretax DJP menyatukan banyak aplikasi lama: pembuatan faktur, bukti potong, dan pelaporan SPT kini berada dalam satu sistem. Data master yang tidak rapi, seperti NPWP lawan transaksi atau kode barang, langsung berujung pada faktur yang gagal dibuat.</p><p>Tim pajak harus mempelajari alur kerja baru sambil tetap mengejar tenggat. Sementara itu, ERP perusahaan belum tentu menghasilkan format data yang diterima Coretax.</p>',
            'en' => '<p>The tax authority\'s Coretax system replaces a stack of older applications: e-invoicing, withholding slips and return filing now live in one platform. Messy master data, such as customer tax IDs or item codes, turns straight into invoices that fail to upload.</p><p>Your tax team has to learn new workflows while still hitting every deadline. Meanwhile, your ERP may not produce data in a format Coretax will accept.</p>',
        ],
        'approach' => [
            'id' => '<p>Kami menyatukan tiga disiplin: pajak, akuntansi, dan sistem. Transisi dipetakan per proses, diuji dengan data nyata, dan dijalankan bersama tim TI Anda.</p><ul><li>Pembersihan data master: NPWP 16 digit, NITKU cabang, serta kode barang dan jasa</li><li>Matriks peran, hak akses, dan sertifikat elektronik di Coretax</li><li>Template impor faktur dan bukti potong dari ERP, termasuk uji coba massal</li><li>Pelatihan tim berbasis skenario dan panduan kerja tertulis</li></ul>',
            'en' => '<p>We bring three disciplines together: tax, accounting and systems. The transition is mapped process by process, tested with live data and run alongside your IT team.</p><ul><li>Master data clean-up: 16-digit tax IDs, branch identifiers (NITKU) and goods and services codes</li><li>A matrix of roles, access rights and electronic certificates in Coretax</li><li>ERP import templates for invoices and withholding slips, with bulk testing</li><li>Scenario-based team training and written work instructions</li></ul>',
        ],
        // GANTI: hasil perikatan contoh (fiktif)
        'outcome' => [
            'id' => '<p>Faktur dan bukti potong terbit tanpa input ulang, tim memahami alur kerja baru, dan tutup buku bulanan tidak lagi tersandera administrasi pajak.</p><p>Di PT Prima Logam Sentosa, tiga entitas dengan sekitar 12.000 e-Faktur per bulan beralih ke Coretax, dan tutup buku bulanan turun dari 9 menjadi 4 hari kerja.</p>',
            'en' => '<p>Invoices and withholding slips are issued without rekeying, your team is fluent in the new workflows, and the monthly close is no longer held hostage by tax admin.</p><p>At PT Prima Logam Sentosa, three entities issuing around 12,000 e-invoices a month moved to Coretax, and the monthly close fell from nine working days to four.</p>',
        ],
        'industries' => [
            'id' => ['Manufaktur', 'Distribusi & Ritel', 'Logistik', 'Farmasi & Kesehatan'],
            'en' => ['Manufacturing', 'Distribution & Retail', 'Logistics', 'Pharmaceuticals & Healthcare'],
        ],
        'deliverables' => [
            'id' => [
                'Asesmen kesiapan Coretax per entitas',
                'Data master yang telah dibersihkan',
                'Spesifikasi dan template impor dari ERP',
                'Matriks peran dan hak akses',
                'Panduan kerja dan pelatihan tim',
                'Dasbor pemantauan kepatuhan bulanan',
            ],
            'en' => [
                'Coretax readiness assessment for each entity',
                'Cleansed master data',
                'ERP import specification and templates',
                'Roles and access matrix',
                'Work instructions and team training',
                'Monthly compliance monitoring dashboard',
            ],
        ],
        'process' => [
            'id' => [
                ['title' => 'Diagnosis', 'text' => 'Kami mengukur kesiapan data, sistem, dan tim di setiap entitas, lalu menandai hambatan terbesar.'],
                ['title' => 'Desain', 'text' => 'Alur kerja baru, matriks akses, dan spesifikasi impor dari ERP disusun bersama tim TI Anda.'],
                ['title' => 'Eksekusi', 'text' => 'Data dibersihkan, template diuji dengan transaksi nyata, dan tim dilatih sebelum masa pelaporan.'],
                ['title' => 'Kawal', 'text' => 'Tiga bulan pendampingan intensif setelah go-live, lalu pemantauan kepatuhan bulanan.'],
            ],
            'en' => [
                ['title' => 'Diagnose', 'text' => 'We measure data, system and team readiness in each entity and flag the biggest blockers.'],
                ['title' => 'Design', 'text' => 'We design the new workflows, access matrix and ERP import specification with your IT team.'],
                ['title' => 'Deliver', 'text' => 'We clean the data, test the templates on real transactions and train the team before the filing period.'],
                ['title' => 'Safeguard', 'text' => 'Three months of hands-on hypercare after go-live, then monthly compliance monitoring.'],
            ],
        ],
        // GANTI: statistik contoh (fiktif)
        'highlights' => [
            ['value' => 35, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'entitas didampingi beralih ke Coretax', 'en' => 'entities guided onto Coretax']],
            ['value' => 12000, 'prefix' => '', 'suffix' => '', 'decimals' => 0, 'label' => ['id' => 'e-Faktur per bulan diterbitkan lewat impor ERP', 'en' => 'e-invoices a month issued via ERP import']],
            ['value' => 4, 'prefix' => '', 'suffix' => ['id' => ' hari', 'en' => ' days'], 'decimals' => 0, 'label' => ['id' => 'tutup buku bulanan, sebelumnya 9 hari', 'en' => 'monthly close, down from nine']],
        ],
        'faqs' => [
            [
                'question' => [
                    'id' => 'Apa yang paling sering menghambat transisi ke Coretax?',
                    'en' => 'What most often holds up the move to Coretax?',
                ],
                'answer' => [
                    'id' => 'Data master. NPWP lawan transaksi yang belum valid, NITKU cabang yang belum terdaftar, dan kode barang yang tidak seragam membuat faktur gagal dibuat atau diunggah. Kendala teknis sistem memang ada, tetapi sebagian besar hambatan dapat dicegah dengan membersihkan data sebelum migrasi.',
                    'en' => 'Master data. Invalid customer tax IDs, unregistered branch identifiers (NITKU) and inconsistent item codes cause invoices to fail on creation or upload. System glitches do happen, but most blockers can be prevented by cleaning the data before migration.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Apakah ERP kami perlu diganti?',
                    'en' => 'Do we need to replace our ERP?',
                ],
                'answer' => [
                    'id' => 'Hampir tidak pernah. Yang biasanya dibutuhkan adalah laporan atau modul ekspor yang menghasilkan format impor yang diterima Coretax, ditambah beberapa kolom data. Kami menyusun spesifikasinya, lalu tim TI atau vendor ERP Anda yang membangunnya.',
                    'en' => 'Almost never. What is usually needed is a report or export module that produces a Coretax-compatible import file, plus a few extra data fields. We write the specification; your IT team or ERP vendor builds it.',
                ],
            ],
            [
                'question' => [
                    'id' => 'Bagaimana mengatur hak akses dan keamanan akun di Coretax?',
                    'en' => 'How should access rights and account security be managed in Coretax?',
                ],
                'answer' => [
                    'id' => 'Coretax mengatur siapa yang dapat bertindak atas nama perusahaan, termasuk penanggung jawab dan pihak yang diberi kuasa. Kami membantu menyusun matriks akses agar tidak ada satu orang yang memegang semua wewenang, berikut prosedur ketika karyawan kunci keluar. Kredensial tidak pernah kami simpan di luar sistem yang Anda setujui.',
                    'en' => 'Coretax controls who can act on the company\'s behalf, including the responsible officer and any authorised representatives. We help you design an access matrix so no single person holds every right, plus a procedure for when key staff leave. We never store credentials outside systems you have approved.',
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
            'title' => [
                'id' => 'Kesiapan Coretax DJP untuk Perusahaan Menengah',
                'en' => 'Coretax Readiness & Tax Technology | Saka',
            ],
            'description' => [
                'id' => 'Siapkan data master, integrasi ERP, hak akses, dan tim Anda untuk Coretax DJP. Faktur dan bukti potong terbit tanpa input ulang, tutup buku lebih cepat.',
                'en' => 'Get your master data, ERP integration, access rights and team ready for Coretax. Issue invoices and withholding slips without rekeying, and close faster.',
            ],
        ],
    ],
];
