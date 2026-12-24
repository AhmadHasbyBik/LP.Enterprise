<?php

/*
 * Konten halaman statis (pages). Setiap halaman memiliki title, subtitle, seo,
 * dan content per bahasa dengan struktur kunci yang identik untuk 'id' dan 'en'.
 * Semua angka, tahun, dan fakta perusahaan bersifat contoh (fiktif).
 */

return [

    'home' => [
        'title' => ['id' => 'Beranda', 'en' => 'Home'],
        'subtitle' => [
            'id' => 'Konsultan pajak yang dipimpin partner untuk perusahaan menengah Indonesia: mutu setara firma global, dengan kecepatan dan biaya yang masuk akal.',
            'en' => 'A partner-led tax practice for Indonesia\'s mid-sized companies: global-firm quality, with the speed and fees of a firm that knows your name.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Saka — Konsultan Pajak untuk Perusahaan Menengah',
                'en' => 'Saka — Tax Advisers to Indonesian Mid-Sized Companies',
            ],
            'description' => [
                'id' => 'Kepatuhan, pemeriksaan, transfer pricing, dan restitusi PPN untuk perusahaan menengah. Dipimpin partner, biaya tetap, respons 1×24 jam kerja.',
                'en' => 'Compliance, tax audits, transfer pricing and VAT refunds for Indonesian mid-sized companies. Partner-led, fixed fees, replies within one working day.',
            ],
        ],
        'content' => [
            'id' => [
                'hero' => [
                    'eyebrow' => 'Konsultan pajak untuk perusahaan menengah',
                    'headline' => ['Kepastian fiskal,', 'dirancang.'],
                    // GANTI: jumlah klien aktif
                    'lead' => 'Kami mengurus kepatuhan, pemeriksaan, transfer pricing, dan restitusi PPN untuk lebih dari 140 perusahaan menengah. Satu partner senior memegang perikatan Anda dari awal sampai berkas diterima.',
                    'primary_cta' => 'Jadwalkan konsultasi',
                    'secondary_cta' => 'Lihat studi kasus',
                ],
                'intro' => [
                    'eyebrow' => 'Mengapa Saka',
                    'title' => 'Pajak bukan urusan akhir bulan. Pajak menentukan arus kas, valuasi, dan ketenangan direksi Anda.',
                    'text' => 'Saka dibangun untuk perusahaan yang terlalu kompleks bagi konsultan perorangan, tetapi tidak perlu membayar tarif firma global. Kami bekerja dengan biaya tetap, tenggat tertulis, dan angka yang bisa Anda periksa sendiri.',
                ],
                'value_props' => [
                    [
                        'title' => 'Partner turun tangan',
                        'text' => 'Partner yang Anda temui di rapat pertama adalah partner yang meninjau SPT dan menandatangani surat keberatan Anda. Bukan hanya hadir saat presentasi.',
                    ],
                    [
                        'title' => 'Biaya tetap, tanpa argo jam',
                        'text' => 'Lingkup dan biaya disepakati di depan. Jika pemeriksaan melebar, Anda mengetahui biaya tambahannya sebelum kami mulai, bukan saat tagihan datang.',
                    ],
                    [
                        'title' => 'Respons 1×24 jam kerja',
                        'text' => 'Setiap pertanyaan dijawab dalam satu hari kerja, termasuk ketika SP2DK tiba pada Jumat sore. Anda cukup menghubungi satu nama.',
                    ],
                ],
                'stats' => [
                    // GANTI: statistik contoh
                    ['value' => 1200, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => 'SPT dilaporkan setiap tahun'],
                    // GANTI: statistik contoh
                    ['value' => 186, 'prefix' => 'Rp', 'suffix' => ' M', 'decimals' => 0, 'label' => 'restitusi diamankan untuk klien'],
                    // GANTI: statistik contoh
                    ['value' => 94, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => 'klien memperpanjang perikatan'],
                    // GANTI: dihitung dari tahun berdiri (2012)
                    ['value' => 14, 'prefix' => '', 'suffix' => ' tahun', 'decimals' => 0, 'label' => 'mendampingi perusahaan menengah'],
                ],
                'process' => [
                    'eyebrow' => 'Cara kami bekerja',
                    'title' => 'Empat tahap. Tanpa kejutan.',
                    'steps' => [
                        [
                            'title' => 'Diagnosis',
                            'text' => 'Dalam dua minggu pertama kami membaca SPT tiga tahun terakhir, rekonsiliasi PPN, dan korespondensi Anda dengan KPP. Hasilnya peta risiko dengan nilai rupiah, bukan daftar temuan umum.',
                        ],
                        [
                            'title' => 'Desain',
                            'text' => 'Kami menyusun rencana kerja: apa yang diperbaiki, siapa yang mengerjakan, kapan selesai, dan berapa biayanya. Direksi menyetujui satu dokumen, bukan sepuluh email.',
                        ],
                        [
                            'title' => 'Eksekusi',
                            'text' => 'Tim kami mengerjakan pelaporan, dokumentasi, atau pembetulan bersama tim keuangan Anda. Setiap berkas ditinjau partner sebelum dikirim ke DJP.',
                        ],
                        [
                            'title' => 'Kawal',
                            'text' => 'Kami mendampingi sampai berkas diterima, restitusi cair, atau putusan keluar. Setiap bulan Anda menerima ringkasan status satu halaman.',
                        ],
                    ],
                ],
                'cases' => [
                    'eyebrow' => 'Studi kasus',
                    'title' => 'Hasil yang bisa dihitung.',
                    'text' => 'Restitusi yang cair, koreksi yang dibatalkan, dokumentasi yang lolos pemeriksaan. Setiap kasus kami sajikan dengan angka, durasi, dan pelajaran yang bisa Anda pakai.',
                ],
                'services' => [
                    'eyebrow' => 'Layanan',
                    'title' => 'Enam layanan. Satu titik kontak.',
                    'text' => 'Dari SPT Masa bulanan sampai sengketa di Pengadilan Pajak, semua ditangani tim yang sama. Anda tidak perlu menjelaskan bisnis Anda dua kali.',
                ],
                'clients' => [
                    'eyebrow' => 'Dipercaya oleh',
                ],
                'testimonials' => [
                    'eyebrow' => 'Kata klien',
                    'title' => 'Dari mereka yang menandatangani SPT.',
                ],
                'insights' => [
                    'eyebrow' => 'Wawasan',
                    'title' => 'Regulasi berubah cepat. Kami menuliskannya dengan jelas.',
                ],
                'cta' => [
                    'eyebrow' => 'Mulai dari satu percakapan',
                    'title' => 'Ceritakan situasi pajak Anda. Kami jawab dalam satu hari kerja.',
                    'text' => 'Konsultasi awal 30 menit tanpa biaya, langsung dengan partner. Anda pulang dengan gambaran risiko dan langkah pertama yang jelas.',
                    'button' => 'Jadwalkan konsultasi 30 menit',
                    'whatsapp' => 'Bicara di WhatsApp',
                ],
            ],
            'en' => [
                'hero' => [
                    'eyebrow' => 'Tax advisers to mid-sized companies',
                    'headline' => ['Fiscal certainty,', 'by design.'],
                    // GANTI: active client count
                    'lead' => 'We handle compliance, tax audits, transfer pricing and VAT refunds for more than 140 mid-sized companies. One senior partner owns your engagement from first call to final acceptance.',
                    'primary_cta' => 'Book a consultation',
                    'secondary_cta' => 'See our case studies',
                ],
                'intro' => [
                    'eyebrow' => 'Why Saka',
                    'title' => 'Tax is not a month-end chore. It shapes your cash flow, your valuation and how well your board sleeps.',
                    'text' => 'Saka was built for companies too complex for a sole practitioner, yet with no need to pay global-firm rates. We work to fixed fees, written deadlines and numbers you can check for yourself.',
                ],
                'value_props' => [
                    [
                        'title' => 'Partners do the work',
                        'text' => 'The partner you meet in the first meeting is the one who reviews your returns and signs your objection letter. Not just the one who turns up for the pitch.',
                    ],
                    [
                        'title' => 'Fixed fees, no meter running',
                        'text' => 'Scope and fees are agreed up front. If an audit widens, you see the cost of the extra work before we start, not when the invoice lands.',
                    ],
                    [
                        'title' => 'A reply within one working day',
                        'text' => 'Every question is answered within one working day, including the SP2DK letter that arrives late on a Friday. You only ever need one name.',
                    ],
                ],
                'stats' => [
                    // GANTI: sample statistic
                    ['value' => 1200, 'prefix' => '', 'suffix' => '+', 'decimals' => 0, 'label' => 'tax returns filed every year'],
                    // GANTI: sample statistic
                    ['value' => 186, 'prefix' => 'IDR ', 'suffix' => ' bn', 'decimals' => 0, 'label' => 'in refunds secured for clients'],
                    // GANTI: sample statistic
                    ['value' => 94, 'prefix' => '', 'suffix' => '%', 'decimals' => 0, 'label' => 'of clients renew their engagement'],
                    // GANTI: calculated from founding year (2012)
                    ['value' => 14, 'prefix' => '', 'suffix' => ' years', 'decimals' => 0, 'label' => 'advising mid-sized companies'],
                ],
                'process' => [
                    'eyebrow' => 'How we work',
                    'title' => 'Four stages. No surprises.',
                    'steps' => [
                        [
                            'title' => 'Diagnose',
                            'text' => 'In the first two weeks we read your last three years of returns, your VAT reconciliations and your correspondence with the tax office. You get a risk map priced in rupiah, not a list of generic findings.',
                        ],
                        [
                            'title' => 'Design',
                            'text' => 'We draw up a work plan: what gets fixed, who does it, when it is done and what it costs. Your board signs off one document, not ten emails.',
                        ],
                        [
                            'title' => 'Deliver',
                            'text' => 'Our team prepares the filings, documentation or amendments alongside your finance team. A partner reviews every submission before it goes to the tax authority.',
                        ],
                        [
                            'title' => 'Defend',
                            'text' => 'We stay with you until the filing is accepted, the refund is paid or the ruling is issued. Each month you receive a one-page status summary.',
                        ],
                    ],
                ],
                'cases' => [
                    'eyebrow' => 'Case studies',
                    'title' => 'Results you can count.',
                    'text' => 'Refunds released, assessments overturned, documentation that held up under audit. Every case comes with the numbers, the timeline and the lessons you can apply.',
                ],
                'services' => [
                    'eyebrow' => 'Services',
                    'title' => 'Six services. One point of contact.',
                    'text' => 'From monthly returns to disputes before the Tax Court, the same team handles it all. You never have to explain your business twice.',
                ],
                'clients' => [
                    'eyebrow' => 'Trusted by',
                ],
                'testimonials' => [
                    'eyebrow' => 'Client voices',
                    'title' => 'From the people who sign the returns.',
                ],
                'insights' => [
                    'eyebrow' => 'Insights',
                    'title' => 'Regulation moves fast. We write it up clearly.',
                ],
                'cta' => [
                    'eyebrow' => 'Start with one conversation',
                    'title' => 'Tell us where your tax position stands. We will reply within one working day.',
                    'text' => 'A free 30-minute first consultation, directly with a partner. You leave with a clear view of your risks and a concrete first step.',
                    'button' => 'Book a 30-minute consultation',
                    'whatsapp' => 'Chat on WhatsApp',
                ],
            ],
        ],
    ],

    'about' => [
        'title' => ['id' => 'Tentang Saka', 'en' => 'About Saka'],
        'subtitle' => [
            'id' => 'Didirikan pada 2012 oleh dua praktisi yang pernah duduk di dua sisi meja pemeriksaan pajak.',
            'en' => 'Founded in 2012 by two practitioners who have sat on both sides of the tax audit table.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Tentang Saka — Firma Pajak yang Dipimpin Partner',
                'en' => 'About Saka — A Partner-Led Tax Practice',
            ],
            'description' => [
                'id' => 'Sejak 2012, Saka mendampingi perusahaan menengah dari Jakarta, Surabaya, dan Medan. Kenali cerita, nilai, dan partner di balik setiap perikatan.',
                'en' => 'Since 2012, Saka has advised mid-sized companies from Jakarta, Surabaya and Medan. Meet the story, the values and the partners behind every engagement.',
            ],
        ],
        'content' => [
            'id' => [
                'story' => [
                    'eyebrow' => 'Cerita kami',
                    'title' => 'Dibangun oleh orang yang pernah memeriksa, dan pernah diperiksa.',
                    // GANTI: cerita pendiri bersifat fiktif
                    'body' => '<p>Saka berdiri di Jakarta pada 2012. Ratna Kusumawardhani datang dari sepuluh tahun di sebuah firma global, menangani grup multinasional. Benedictus Tarigan menghabiskan sembilan tahun sebagai pemeriksa pajak di Direktorat Jenderal Pajak. Keduanya melihat celah yang sama: perusahaan menengah membutuhkan mutu firma besar, tetapi yang datang ke kantor mereka sering kali staf junior dengan tarif senior.</p><p>Nama Saka diambil dari <em>saka guru</em>, empat tiang utama rumah joglo yang menopang seluruh atap. Kami ingin menjadi tiang itu bagi keputusan keuangan klien: tidak mencolok, tetapi membuat semuanya berdiri tegak. Sejak hari pertama, setiap perikatan dipegang langsung oleh partner.</p><p>Hari ini Saka melayani lebih dari 140 perusahaan dari kantor Jakarta, Surabaya, dan Medan. Kami menambah praktik transfer pricing, sengketa, dan teknologi pajak, tetapi cara kerjanya tetap sama: biaya disepakati di depan, risiko disampaikan apa adanya, dan pekerjaan selesai sampai berkas diterima.</p>',
                ],
                'vision' => 'Menjadi tiang kepastian fiskal bagi 1.000 perusahaan menengah Indonesia pada 2030.',
                'mission' => [
                    'Membuat kepatuhan pajak dapat diprediksi, terdokumentasi, dan bebas kejutan.',
                    'Menempatkan partner senior di setiap perikatan, bukan hanya di tahap penjualan.',
                    'Menerjemahkan regulasi yang berubah cepat, dari Coretax hingga transfer pricing, menjadi langkah praktis.',
                ],
                'values' => [
                    [
                        'title' => 'Lurus',
                        'text' => 'Kami menolak skema agresif yang tidak sanggup kami pertahankan di depan pemeriksa. Setiap rekomendasi harus bisa dibela dengan dokumen.',
                    ],
                    [
                        'title' => 'Terang',
                        'text' => 'Biaya, risiko, dan peluang menang kami sampaikan apa adanya, termasuk ketika jawabannya bukan yang ingin Anda dengar.',
                    ],
                    [
                        'title' => 'Tuntas',
                        'text' => 'Pekerjaan kami selesai saat berkas diterima, restitusi cair, atau putusan keluar. Bukan saat laporan terkirim.',
                    ],
                    [
                        'title' => 'Dekat',
                        'text' => 'Respons 1×24 jam kerja dan satu partner sebagai titik kontak. Anda tidak perlu mencari siapa yang memegang berkas Anda.',
                    ],
                ],
                'milestones' => [
                    // GANTI: seluruh tonggak sejarah bersifat fiktif
                    ['year' => '2012', 'title' => 'Saka berdiri', 'text' => 'Dua pendiri membuka kantor pertama di Jakarta dengan empat orang dan sebelas klien.'],
                    ['year' => '2014', 'title' => 'Kemenangan pertama di Pengadilan Pajak', 'text' => 'Banding atas koreksi biaya royalti dikabulkan seluruhnya untuk klien manufaktur.'],
                    ['year' => '2016', 'title' => 'Praktik transfer pricing', 'text' => 'Ayu Laksmi Pradnyani bergabung dan membangun praktik dokumentasi serta sengketa transfer pricing.'],
                    ['year' => '2018', 'title' => 'Kantor Surabaya', 'text' => 'Kantor kedua dibuka untuk melayani klien manufaktur dan distribusi di Jawa Timur.'],
                    ['year' => '2022', 'title' => 'Kantor Medan', 'text' => 'Hadir di Sumatra Utara untuk mendampingi perusahaan agribisnis dan perkebunan.'],
                    ['year' => '2024', 'title' => 'Sertifikasi ISO/IEC 27001:2022', 'text' => 'Sistem manajemen keamanan informasi kami tersertifikasi untuk melindungi data keuangan klien.'],
                    ['year' => '2025', 'title' => 'Praktik kesiapan Coretax', 'text' => 'Tim teknologi pajak dibentuk menjelang Coretax DJP, dan Saka menyambut klien aktif ke-140.'],
                ],
                'team' => [
                    'eyebrow' => 'Tim kepemimpinan',
                    'title' => 'Partner yang Anda temui adalah partner yang bekerja.',
                    'text' => 'Mantan pemeriksa pajak, kuasa hukum Pengadilan Pajak, ahli transfer pricing, dan praktisi sistem ERP. Setiap klien mengenal partner-nya dengan nama.',
                ],
                'recognition' => [
                    'eyebrow' => 'Pengakuan',
                    'title' => 'Sertifikasi, keanggotaan, dan penghargaan.',
                ],
            ],
            'en' => [
                'story' => [
                    'eyebrow' => 'Our story',
                    'title' => 'Built by people who have run tax audits, and been through them.',
                    // GANTI: founder story is fictional
                    'body' => '<p>Saka opened in Jakarta in 2012. Ratna Kusumawardhani had spent ten years at a global firm advising multinational groups. Benedictus Tarigan had spent nine years as a tax auditor at the Directorate General of Taxes. Both had noticed the same gap: mid-sized companies needed big-firm quality, yet the people who turned up at their offices were often junior staff billed at senior rates.</p><p>The name comes from <em>saka guru</em>, the four main pillars of a Javanese joglo house that carry the entire roof. We wanted to be that pillar for our clients\' financial decisions: never showy, but the reason everything stands straight. From day one, every engagement has been led by a partner.</p><p>Today Saka advises more than 140 companies from offices in Jakarta, Surabaya and Medan. We have added transfer pricing, dispute resolution and tax technology practices, but the way we work has not changed: fees agreed up front, risks stated plainly, and the job finished only when the filing is accepted.</p>',
                ],
                'vision' => 'To be the pillar of fiscal certainty for 1,000 Indonesian mid-sized companies by 2030.',
                'mission' => [
                    'Make tax compliance predictable, well documented and free of surprises.',
                    'Put a senior partner on every engagement, not just in the sales meeting.',
                    'Turn fast-moving regulation, from Coretax to transfer pricing, into practical next steps.',
                ],
                'values' => [
                    [
                        'title' => 'Upright',
                        'text' => 'We turn down aggressive schemes we could not defend in front of an auditor. Every recommendation must stand up on paper.',
                    ],
                    [
                        'title' => 'Clear',
                        'text' => 'We state fees, risks and the odds of winning as they are, including when the answer is not the one you hoped for.',
                    ],
                    [
                        'title' => 'Thorough',
                        'text' => 'Our work is done when the filing is accepted, the refund is paid or the ruling is issued. Not when the report is sent.',
                    ],
                    [
                        'title' => 'Close',
                        'text' => 'A reply within one working day and one partner as your point of contact. You never have to chase who holds your file.',
                    ],
                ],
                'milestones' => [
                    // GANTI: all milestones are fictional
                    ['year' => '2012', 'title' => 'Saka is founded', 'text' => 'Two founders open the first office in Jakarta with a team of four and eleven clients.'],
                    ['year' => '2014', 'title' => 'First Tax Court win', 'text' => 'An appeal against a royalty expense adjustment is granted in full for a manufacturing client.'],
                    ['year' => '2016', 'title' => 'Transfer pricing practice', 'text' => 'Ayu Laksmi Pradnyani joins to build our transfer pricing documentation and dispute practice.'],
                    ['year' => '2018', 'title' => 'Surabaya office', 'text' => 'A second office opens to serve manufacturing and distribution clients across East Java.'],
                    ['year' => '2022', 'title' => 'Medan office', 'text' => 'We open in North Sumatra to support agribusiness and plantation companies.'],
                    ['year' => '2024', 'title' => 'ISO/IEC 27001:2022 certification', 'text' => 'Our information security management system is certified to protect client financial data.'],
                    ['year' => '2025', 'title' => 'Coretax readiness practice', 'text' => 'A dedicated tax technology team forms ahead of Coretax, and Saka welcomes its 140th active client.'],
                ],
                'team' => [
                    'eyebrow' => 'Leadership',
                    'title' => 'The partner you meet is the partner who does the work.',
                    'text' => 'Former tax auditors, Tax Court attorneys, transfer pricing specialists and ERP practitioners. Every client knows their partner by name.',
                ],
                'recognition' => [
                    'eyebrow' => 'Recognition',
                    'title' => 'Certifications, memberships and awards.',
                ],
            ],
        ],
    ],

    'services' => [
        'title' => ['id' => 'Layanan', 'en' => 'Services'],
        'subtitle' => [
            'id' => 'Enam layanan pajak untuk perusahaan menengah, dari kepatuhan bulanan sampai sengketa di Pengadilan Pajak. Semua dipimpin partner, semua dengan biaya tetap.',
            'en' => 'Six tax services for mid-sized companies, from monthly compliance to disputes before the Tax Court. All partner-led, all on fixed fees.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Layanan Konsultan Pajak Korporat | Saka',
                'en' => 'Corporate Tax Advisory Services | Saka',
            ],
            'description' => [
                'id' => 'Kepatuhan pajak, pendampingan pemeriksaan, transfer pricing, restitusi PPN, perencanaan pajak, dan kesiapan Coretax untuk perusahaan menengah.',
                'en' => 'Tax compliance, audit and dispute support, transfer pricing, VAT refunds, tax planning and Coretax readiness for Indonesian mid-sized companies.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Mulai dari masalah yang paling mendesak. Kami tangani sisanya.',
                'intro_text' => 'Sebagian klien datang karena SP2DK atau restitusi yang tertahan. Sebagian lagi karena ingin tidur nyenyak menjelang pemeriksaan. Apa pun titik awalnya, Anda mendapat satu partner, satu rencana kerja, dan biaya yang disepakati sebelum pekerjaan dimulai.',
                'industries_title' => 'Industri yang kami pahami dari dalam',
            ],
            'en' => [
                'intro_title' => 'Start with the most pressing problem. We will handle the rest.',
                'intro_text' => 'Some clients come to us over an SP2DK letter or a stalled VAT refund. Others simply want to be ready before the auditors arrive. Wherever you start, you get one partner, one work plan and a fee agreed before any work begins.',
                'industries_title' => 'Industries we know from the inside',
            ],
        ],
    ],

    'cases' => [
        'title' => ['id' => 'Studi Kasus', 'en' => 'Case Studies'],
        'subtitle' => [
            'id' => 'Angka nyata dari perikatan nyata: berapa yang dipulihkan, berapa lama, dan apa yang kami pelajari.',
            'en' => 'Real numbers from real engagements: how much was recovered, how long it took and what we learnt along the way.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Studi Kasus Pajak Perusahaan Menengah | Saka',
                'en' => 'Tax Case Studies for Mid-Sized Companies | Saka',
            ],
            'description' => [
                'id' => 'Restitusi PPN yang cair, sengketa yang dimenangkan, dan dokumentasi transfer pricing yang lolos pemeriksaan. Lihat angka di balik pekerjaan Saka.',
                'en' => 'VAT refunds released, disputes won and transfer pricing files that held up under audit. See the numbers behind Saka\'s work for mid-sized companies.',
            ],
        ],
        'content' => [
            'id' => [
                'intro_title' => 'Setiap kasus dimulai dari angka yang membuat direksi khawatir.',
                'intro_text' => 'Kami menuliskan konteks, langkah demi langkah, dan hasilnya dalam rupiah. Nama dan detail tertentu disamarkan atas permintaan klien, tetapi angkanya tidak kami poles.',
            ],
            'en' => [
                'intro_title' => 'Every case starts with a number that worried the board.',
                'intro_text' => 'We set out the context, the steps we took and the result in rupiah. Some names and details are withheld at the client\'s request, but the numbers are never dressed up.',
            ],
        ],
    ],

    'insights' => [
        'title' => ['id' => 'Wawasan', 'en' => 'Insights'],
        'subtitle' => [
            'id' => 'Analisis regulasi, strategi fiskal, dan teknologi pajak, ditulis oleh partner yang menangani kasusnya setiap hari.',
            'en' => 'Analysis of regulation, tax strategy and tax technology, written by the partners who handle these issues every day.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Wawasan Pajak: Coretax, SP2DK, Transfer Pricing | Saka',
                'en' => 'Tax Insights: Coretax, SP2DK, Transfer Pricing | Saka',
            ],
            'description' => [
                'id' => 'Panduan praktis tentang Coretax, SP2DK, pemeriksaan, dan transfer pricing untuk CFO dan tim pajak perusahaan menengah. Ringkas, akurat, bisa dipakai.',
                'en' => 'Practical guides to Coretax, SP2DK letters, tax audits and transfer pricing for CFOs and tax teams at mid-sized companies. Concise, accurate, usable.',
            ],
        ],
        'content' => [
            'id' => [
                'newsletter_title' => 'Ringkasan regulasi, sebulan sekali.',
                'newsletter_text' => 'Satu email di awal bulan: aturan baru yang relevan, apa dampaknya bagi perusahaan Anda, dan tenggat yang perlu dicatat. Tanpa promosi, berhenti kapan saja.',
            ],
            'en' => [
                'newsletter_title' => 'A regulatory briefing, once a month.',
                'newsletter_text' => 'One email at the start of each month: the new rules that matter, what they mean for your company and the deadlines to diarise. No sales pitch, unsubscribe at any time.',
            ],
        ],
    ],

    'careers' => [
        'title' => ['id' => 'Karier', 'en' => 'Careers'],
        'subtitle' => [
            'id' => 'Bergabunglah dengan tim kecil yang menangani perkara besar. Anda belajar langsung dari partner, bukan dari tumpukan template.',
            'en' => 'Join a small team that handles big matters. You learn directly from partners, not from a stack of templates.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Karier di Saka — Konsultan Pajak Jakarta',
                'en' => 'Careers at Saka — Tax Consulting in Jakarta',
            ],
            'description' => [
                'id' => 'Lowongan konsultan pajak, transfer pricing, dan program lulusan di Saka Fiskal. Mentor partner, sertifikasi dibiayai, dan kerja hybrid di Jakarta.',
                'en' => 'Openings for tax consultants, transfer pricing specialists and graduates at Saka. Partner mentoring, funded certification and hybrid working in Jakarta.',
            ],
        ],
        'content' => [
            'id' => [
                'culture' => [
                    'eyebrow' => 'Budaya kerja',
                    'title' => 'Belajar langsung dari partner, sejak minggu pertama.',
                    'text' => 'Di Saka, associate ikut rapat klien, membaca berkas pemeriksaan yang sebenarnya, dan menerima umpan balik tertulis dari partner. Tim kami sengaja dibuat kecil: Anda dikenal karena kualitas pekerjaan Anda, bukan karena nomor karyawan.',
                ],
                'benefits' => [
                    [
                        'title' => 'Sertifikasi dibiayai',
                        'text' => 'Biaya pelatihan dan ujian sertifikasi konsultan pajak, CA, atau ACCA kami tanggung, termasuk cuti belajar menjelang ujian.',
                        'icon' => 'GraduationCap',
                    ],
                    [
                        'title' => 'Mentor partner',
                        'text' => 'Setiap anggota tim punya satu partner sebagai mentor, dengan sesi satu lawan satu setiap bulan.',
                        'icon' => 'Users',
                    ],
                    [
                        'title' => 'Kelas Kamis',
                        'text' => 'Satu jam setiap Kamis untuk membedah regulasi baru dan putusan Pengadilan Pajak bersama seluruh tim.',
                        'icon' => 'BookOpen',
                    ],
                    [
                        'title' => 'Kerja hybrid',
                        'text' => 'Tiga hari di kantor, dua hari dari mana saja, di luar masa puncak pelaporan. Laptop dan perangkat kerja disediakan.',
                        'icon' => 'Laptop',
                    ],
                    [
                        'title' => 'Asuransi kesehatan keluarga',
                        'text' => 'Rawat inap dan rawat jalan untuk Anda, pasangan, dan anak, sebagai pelengkap BPJS Kesehatan dan BPJS Ketenagakerjaan.',
                        'icon' => 'HeartPulse',
                    ],
                    [
                        'title' => 'Cuti yang benar-benar diambil',
                        'text' => 'Cuti tahunan 15 hari, ditambah dua hari pemulihan setelah musim SPT Tahunan Badan selesai.',
                        'icon' => 'CalendarDays',
                    ],
                ],
                'values_title' => 'Nilai yang kami pegang setiap hari',
                'openings_title' => 'Lowongan terbuka',
                'empty_text' => 'Saat ini belum ada posisi terbuka. Kirim CV Anda ke karier@sakafiskal.co.id; kami menyimpannya selama 12 bulan dan menghubungi Anda saat ada peran yang cocok.',
                'process' => [
                    [
                        'title' => 'Kirim lamaran',
                        'text' => 'Isi formulir dan unggah CV Anda. Tim kami membaca setiap lamaran dan membalas dalam 5 hari kerja.',
                    ],
                    [
                        'title' => 'Studi kasus',
                        'text' => 'Anda menerima satu kasus pajak sederhana untuk dikerjakan di rumah dalam 3 hari. Kami menilai cara berpikir, bukan hafalan pasal.',
                    ],
                    [
                        'title' => 'Wawancara partner',
                        'text' => 'Diskusi 60 menit dengan dua partner tentang kasus Anda, pengalaman Anda, dan apa yang ingin Anda pelajari.',
                    ],
                    [
                        'title' => 'Penawaran',
                        'text' => 'Keputusan disampaikan paling lambat satu minggu setelah wawancara, lengkap dengan rincian paket dan tanggal mulai.',
                    ],
                ],
            ],
            'en' => [
                'culture' => [
                    'eyebrow' => 'How we work',
                    'title' => 'Learn directly from partners, from your first week.',
                    'text' => 'At Saka, associates sit in on client meetings, read real audit files and receive written feedback from partners. We keep the team small on purpose: you are known for the quality of your work, not by an employee number.',
                ],
                'benefits' => [
                    [
                        'title' => 'Funded certification',
                        'text' => 'We cover training and exam fees for tax consultant certification, CA or ACCA, plus study leave before your exams.',
                        'icon' => 'GraduationCap',
                    ],
                    [
                        'title' => 'A partner as mentor',
                        'text' => 'Everyone on the team is paired with a partner mentor, with a one-to-one session every month.',
                        'icon' => 'Users',
                    ],
                    [
                        'title' => 'Thursday sessions',
                        'text' => 'One hour every Thursday when the whole team takes apart new regulations and recent Tax Court rulings.',
                        'icon' => 'BookOpen',
                    ],
                    [
                        'title' => 'Hybrid working',
                        'text' => 'Three days in the office, two from wherever suits you, outside peak filing season. Laptop and equipment provided.',
                        'icon' => 'Laptop',
                    ],
                    [
                        'title' => 'Family health cover',
                        'text' => 'Inpatient and outpatient cover for you, your partner and your children, on top of the national BPJS schemes.',
                        'icon' => 'HeartPulse',
                    ],
                    [
                        'title' => 'Leave you actually take',
                        'text' => '15 days of annual leave, plus two recovery days once the corporate annual return season is over.',
                        'icon' => 'CalendarDays',
                    ],
                ],
                'values_title' => 'The values we work by every day',
                'openings_title' => 'Open roles',
                'empty_text' => 'There are no open roles right now. Send your CV to karier@sakafiskal.co.id; we keep it on file for 12 months and will get in touch when a suitable role opens.',
                'process' => [
                    [
                        'title' => 'Apply',
                        'text' => 'Fill in the form and upload your CV. We read every application and reply within 5 working days.',
                    ],
                    [
                        'title' => 'Case exercise',
                        'text' => 'You receive a short tax case to work on at home over 3 days. We assess how you think, not how many articles you can recite.',
                    ],
                    [
                        'title' => 'Partner interview',
                        'text' => 'A 60-minute conversation with two partners about your case, your experience and what you want to learn.',
                    ],
                    [
                        'title' => 'Offer',
                        'text' => 'You hear our decision within a week of the interview, with full package details and a start date.',
                    ],
                ],
            ],
        ],
    ],

    'contact' => [
        'title' => ['id' => 'Kontak', 'en' => 'Contact'],
        'subtitle' => [
            'id' => 'Ceritakan situasi pajak Anda dalam beberapa kalimat. Partner yang relevan akan menghubungi Anda dalam satu hari kerja.',
            'en' => 'Tell us about your tax situation in a few sentences. The right partner will contact you within one working day.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Hubungi Saka — Jadwalkan Konsultasi Pajak',
                'en' => 'Contact Saka — Book a Tax Consultation',
            ],
            'description' => [
                'id' => 'Jadwalkan konsultasi 30 menit dengan partner Saka atau hubungi kami lewat WhatsApp. Kantor di Jakarta, Surabaya, dan Medan. Balasan 1×24 jam kerja.',
                'en' => 'Book a 30-minute consultation with a Saka partner or reach us on WhatsApp. Offices in Jakarta, Surabaya and Medan. Replies within one working day.',
            ],
        ],
        'content' => [
            'id' => [
                'form_title' => 'Kirim kebutuhan Anda',
                'form_text' => 'Tiga langkah singkat, sekitar dua menit. Mohon tidak melampirkan dokumen pajak di tahap ini; kami akan meminta berkas yang diperlukan melalui jalur aman setelah perikatan disepakati.',
                'response_promise' => 'Kami membalas dalam 1×24 jam kerja',
                'branches_title' => 'Kantor kami',
                'thank_you_title' => 'Terima kasih. Pesan Anda sudah kami terima.',
                'thank_you_text' => 'Salinan ringkasan kebutuhan Anda telah dikirim ke email Anda. Jika ada yang mendesak, misalnya tenggat SP2DK dalam beberapa hari, hubungi kami langsung lewat WhatsApp.',
                'thank_you_next' => [
                    'Partner yang relevan membaca kebutuhan Anda dan menghubungi Anda dalam 1×24 jam kerja.',
                    'Kami menjadwalkan konsultasi 30 menit, daring atau di kantor Anda, pada waktu yang Anda pilih.',
                    'Setelah konsultasi, Anda menerima ringkasan risiko dan usulan lingkup kerja dengan biaya tetap, tanpa kewajiban apa pun.',
                ],
            ],
            'en' => [
                'form_title' => 'Tell us what you need',
                'form_text' => 'Three short steps, about two minutes. Please do not attach tax documents at this stage; once an engagement is agreed, we will request what we need through a secure channel.',
                'response_promise' => 'We reply within one working day',
                'branches_title' => 'Our offices',
                'thank_you_title' => 'Thank you. We have received your message.',
                'thank_you_text' => 'A copy of your request summary is on its way to your inbox. If something is urgent, such as an SP2DK deadline only days away, message us directly on WhatsApp.',
                'thank_you_next' => [
                    'The relevant partner reads your request and contacts you within one working day.',
                    'We book a 30-minute consultation, online or at your office, at a time that suits you.',
                    'After the call, you receive a summary of your risks and a fixed-fee scope proposal, with no obligation.',
                ],
            ],
        ],
    ],

    'privacy' => [
        'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy'],
        'subtitle' => [
            'id' => 'Cara kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.',
            'en' => 'How we collect, use and protect your personal data in line with Indonesian Law No. 27 of 2022 on Personal Data Protection.',
        ],
        'seo' => [
            'title' => [
                'id' => 'Kebijakan Privasi | Saka Fiskal Nusantara',
                'en' => 'Privacy Policy | Saka Fiskal Nusantara',
            ],
            'description' => [
                'id' => 'Kebijakan privasi PT Saka Fiskal Nusantara: data yang kami kumpulkan, cookie dan analitik, dasar pemrosesan, retensi, serta hak Anda menurut UU PDP.',
                'en' => 'PT Saka Fiskal Nusantara privacy policy: the data we collect, cookies and analytics, legal bases, retention, and your rights under Indonesia\'s PDP Law.',
            ],
        ],
        // GANTI: kebijakan privasi ini adalah contoh dan wajib ditinjau penasihat hukum sebelum dipublikasikan.
        'content' => [
            'id' => [
                'body' => '<p><strong>Terakhir diperbarui: 1 Desember 2026.</strong></p><p>Kebijakan ini menjelaskan bagaimana PT Saka Fiskal Nusantara ("Saka", "kami") memproses data pribadi Anda saat Anda mengunjungi situs ini, mengirim formulir, atau melamar pekerjaan. Kami bertindak sebagai Pengendali Data Pribadi sebagaimana dimaksud dalam Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi ("UU PDP").</p><h2>1. Data yang kami kumpulkan</h2><h3>Data yang Anda berikan</h3><ul><li><strong>Formulir konsultasi:</strong> nama, email, nomor telepon, nama perusahaan, jabatan, ukuran perusahaan, layanan yang diminati, perkiraan anggaran dan jadwal, serta pesan Anda.</li><li><strong>Lamaran kerja:</strong> nama, kontak, profil LinkedIn, portofolio, surat lamaran, dan CV beserta riwayat pendidikan dan pekerjaan di dalamnya.</li><li><strong>Buletin:</strong> alamat email dan preferensi bahasa.</li></ul><p>Mohon tidak mengirim dokumen pajak, nomor identitas, atau data keuangan melalui formulir situs. Dokumen semacam itu kami minta melalui jalur aman setelah perikatan disepakati.</p><h3>Data yang terkumpul otomatis</h3><p>Alamat IP, jenis peramban dan perangkat, halaman yang dikunjungi, halaman perujuk, parameter kampanye (UTM), serta waktu kunjungan. Data ini kami gunakan untuk keamanan, pencegahan penyalahgunaan formulir, dan, jika Anda setuju, analitik.</p><h2>2. Cookie dan analitik</h2><p>Kami menggunakan dua jenis cookie:</p><ul><li><strong>Cookie esensial</strong> untuk sesi, keamanan formulir, dan pilihan bahasa. Cookie ini diperlukan agar situs berfungsi dan selalu aktif.</li><li><strong>Cookie analitik dan pemasaran</strong>, yaitu Google Analytics 4 dan Meta Pixel. Keduanya <strong>hanya dimuat setelah Anda memberikan persetujuan</strong> melalui banner cookie.</li></ul><p>Anda dapat menarik persetujuan kapan saja melalui tautan "Pengaturan cookie" di bagian bawah setiap halaman. Penarikan persetujuan tidak memengaruhi keabsahan pemrosesan yang telah dilakukan sebelumnya.</p><h2>3. Tujuan dan dasar pemrosesan</h2><ul><li><strong>Menjawab permintaan konsultasi dan menyiapkan penawaran:</strong> berdasarkan persetujuan Anda dan langkah yang Anda minta sebelum perjanjian.</li><li><strong>Menjalankan perikatan dengan klien:</strong> berdasarkan pemenuhan kewajiban perjanjian.</li><li><strong>Proses rekrutmen:</strong> berdasarkan persetujuan Anda dan langkah sebelum perjanjian kerja.</li><li><strong>Mengirim buletin:</strong> berdasarkan persetujuan Anda, yang dapat ditarik melalui tautan berhenti berlangganan.</li><li><strong>Analitik dan pengukuran iklan:</strong> berdasarkan persetujuan Anda melalui banner cookie.</li><li><strong>Keamanan situs dan pencegahan penipuan:</strong> berdasarkan kepentingan yang sah.</li><li><strong>Kepatuhan pada peraturan perundang-undangan</strong>, termasuk kewajiban penyimpanan dokumen: berdasarkan kewajiban hukum.</li></ul><h2>4. Berapa lama data disimpan</h2><ul><li>Data permintaan konsultasi yang tidak berlanjut menjadi perikatan: 24 bulan sejak komunikasi terakhir.</li><li>Data lamaran kerja: 12 bulan sejak proses seleksi selesai, kecuali Anda setuju disimpan lebih lama untuk peluang berikutnya.</li><li>Data perikatan klien: selama jangka waktu yang diwajibkan peraturan perpajakan dan kearsipan.</li><li>Data analitik: paling lama 14 bulan, sesuai pengaturan retensi pada alat analitik.</li></ul><p>Setelah masa retensi berakhir, data dihapus atau dianonimkan.</p><h2>5. Dengan siapa data dibagikan</h2><p>Kami <strong>tidak menjual</strong> data pribadi Anda. Data hanya dibagikan kepada:</p><ul><li>Prosesor data yang membantu operasional kami, seperti penyedia hosting, layanan email, dan sistem pengelolaan pelanggan, di bawah perjanjian tertulis yang mewajibkan kerahasiaan dan keamanan.</li><li>Google dan Meta, khusus untuk data analitik dan hanya jika Anda telah memberi persetujuan.</li><li>Instansi pemerintah atau aparat penegak hukum, apabila diwajibkan oleh peraturan perundang-undangan.</li></ul><p>Sebagian penyedia layanan dapat menyimpan data di luar wilayah Indonesia. Dalam hal ini, kami memastikan negara atau penerima data memiliki tingkat pelindungan data yang setara atau lebih tinggi, atau menerapkan pelindungan yang memadai sesuai UU PDP.</p><h2>6. Hak Anda sebagai subjek data</h2><p>Sesuai UU PDP, Anda berhak untuk:</p><ul><li>memperoleh informasi tentang pemrosesan data dan mengakses salinan data Anda;</li><li>memperbarui atau memperbaiki data yang keliru atau tidak lengkap;</li><li>meminta penghapusan atau pemusnahan data, serta mengakhiri pemrosesan;</li><li>menarik kembali persetujuan yang telah diberikan;</li><li>menunda atau membatasi pemrosesan;</li><li>mengajukan keberatan atas keputusan yang hanya didasarkan pada pemrosesan otomatis;</li><li>memperoleh dan menggunakan data Anda dalam format yang umum dan dapat dibaca sistem;</li><li>menggugat dan menerima ganti rugi atas pelanggaran pemrosesan data pribadi.</li></ul><p>Ajukan permintaan ke alamat di bagian 8. Kami akan memverifikasi identitas Anda dan menanggapi dalam jangka waktu yang ditetapkan UU PDP.</p><h2>7. Keamanan data</h2><p>Sistem manajemen keamanan informasi kami tersertifikasi ISO/IEC 27001:2022. Langkah pengamanan meliputi enkripsi saat transmisi dan penyimpanan, kontrol akses berbasis peran, autentikasi dua faktor untuk panel admin, pencatatan aktivitas, serta perjanjian kerahasiaan bagi seluruh karyawan.</p><p>Jika terjadi kegagalan pelindungan data pribadi, kami akan memberi tahu Anda dan lembaga yang berwenang secara tertulis paling lambat 3×24 jam, sesuai ketentuan UU PDP.</p><h2>8. Hubungi kami</h2><p>Pertanyaan atau permintaan terkait data pribadi dapat dikirim kepada Petugas Pelindungan Data Pribadi kami melalui <a href="mailto:privasi@sakafiskal.co.id">privasi@sakafiskal.co.id</a> atau dengan surat ke Kantor Pusat Jakarta (alamat lengkap tersedia di halaman <a href="/kontak">Kontak</a>).</p><h2>9. Perubahan kebijakan</h2><p>Kami dapat memperbarui kebijakan ini mengikuti perubahan regulasi atau layanan. Tanggal pembaruan selalu tercantum di bagian atas halaman. Untuk perubahan yang material, kami akan memberi tahu melalui situs ini atau email bila Anda berlangganan buletin.</p>',
            ],
            'en' => [
                'body' => '<p><strong>Last updated: 1 December 2026.</strong></p><p>This policy explains how PT Saka Fiskal Nusantara ("Saka", "we") processes your personal data when you visit this website, submit a form or apply for a job. We act as the Personal Data Controller within the meaning of Indonesian Law No. 27 of 2022 on Personal Data Protection (the "PDP Law").</p><h2>1. The data we collect</h2><h3>Data you give us</h3><ul><li><strong>Consultation form:</strong> name, email, phone number, company name, job title, company size, the service you are interested in, indicative budget and timeline, and your message.</li><li><strong>Job applications:</strong> name, contact details, LinkedIn profile, portfolio, cover letter and CV, including the education and employment history it contains.</li><li><strong>Newsletter:</strong> email address and language preference.</li></ul><p>Please do not send tax documents, identity numbers or financial data through the website forms. We will request such documents through a secure channel once an engagement is agreed.</p><h3>Data collected automatically</h3><p>IP address, browser and device type, pages visited, referring page, campaign parameters (UTM) and time of visit. We use this data for security, to prevent form abuse and, if you consent, for analytics.</p><h2>2. Cookies and analytics</h2><p>We use two types of cookie:</p><ul><li><strong>Essential cookies</strong> for sessions, form security and your language choice. These are needed for the site to work and are always on.</li><li><strong>Analytics and marketing cookies</strong>, namely Google Analytics 4 and Meta Pixel. Both are <strong>loaded only after you give consent</strong> through the cookie banner.</li></ul><p>You can withdraw consent at any time via the "Cookie settings" link at the foot of every page. Withdrawing consent does not affect the lawfulness of processing carried out before you withdrew it.</p><h2>3. Why we process data, and on what basis</h2><ul><li><strong>Responding to consultation requests and preparing proposals:</strong> your consent and steps you ask us to take before entering into a contract.</li><li><strong>Delivering client engagements:</strong> performance of a contract.</li><li><strong>Recruitment:</strong> your consent and steps taken before an employment contract.</li><li><strong>Sending our newsletter:</strong> your consent, which you can withdraw through the unsubscribe link.</li><li><strong>Analytics and advertising measurement:</strong> your consent via the cookie banner.</li><li><strong>Website security and fraud prevention:</strong> our legitimate interests.</li><li><strong>Compliance with the law</strong>, including document retention duties: legal obligation.</li></ul><h2>4. How long we keep data</h2><ul><li>Consultation requests that do not become an engagement: 24 months from our last contact.</li><li>Job applications: 12 months after the selection process ends, unless you agree to a longer period for future openings.</li><li>Client engagement records: for the period required by tax and archiving regulations.</li><li>Analytics data: no more than 14 months, in line with the retention settings of our analytics tools.</li></ul><p>When the retention period ends, data is deleted or anonymised.</p><h2>5. Who we share data with</h2><p>We <strong>never sell</strong> your personal data. We share it only with:</p><ul><li>Data processors that support our operations, such as hosting, email and customer relationship management providers, under written agreements that require confidentiality and security.</li><li>Google and Meta, for analytics data only and only where you have consented.</li><li>Government bodies or law enforcement authorities, where the law requires it.</li></ul><p>Some service providers may store data outside Indonesia. Where this happens, we make sure the destination country or recipient offers an equal or higher level of protection, or we put adequate safeguards in place as required by the PDP Law.</p><h2>6. Your rights as a data subject</h2><p>Under the PDP Law, you have the right to:</p><ul><li>be informed about how your data is processed and obtain a copy of it;</li><li>update or correct data that is inaccurate or incomplete;</li><li>ask us to delete or destroy your data and to end its processing;</li><li>withdraw consent you have given;</li><li>suspend or restrict processing;</li><li>object to decisions based solely on automated processing;</li><li>obtain and reuse your data in a common, machine-readable format;</li><li>bring a claim and receive compensation for breaches in the processing of your personal data.</li></ul><p>Send your request to the address in section 8. We will verify your identity and respond within the time limits set by the PDP Law.</p><h2>7. Security</h2><p>Our information security management system is certified to ISO/IEC 27001:2022. Safeguards include encryption in transit and at rest, role-based access control, two-factor authentication for the admin panel, activity logging and confidentiality agreements for every employee.</p><p>If a personal data protection failure occurs, we will notify you and the competent authority in writing within 72 hours (3×24 hours), as the PDP Law requires.</p><h2>8. Contact us</h2><p>Questions or requests about your personal data can be sent to our Data Protection Officer at <a href="mailto:privasi@sakafiskal.co.id">privasi@sakafiskal.co.id</a> or by post to our Jakarta Head Office (full address on our <a href="/en/contact">Contact</a> page).</p><h2>9. Changes to this policy</h2><p>We may update this policy as regulations or our services change. The date of the latest update always appears at the top of this page. For material changes, we will give notice on this website, or by email if you subscribe to our newsletter.</p>',
            ],
        ],
    ],

];
