<?php

/*
 * Konten contoh: kategori dan artikel Wawasan.
 * Penulis (`author`) harus sama persis dengan `name` di team.php.
 */

return [
    'categories' => [
        [
            'key' => 'regulasi',
            'name' => ['id' => 'Regulasi', 'en' => 'Regulation'],
            'slug' => ['id' => 'regulasi', 'en' => 'regulation'],
            'description' => [
                'id' => 'Perubahan aturan pajak dan dampaknya bagi operasional perusahaan, dijelaskan dengan bahasa bisnis.',
                'en' => 'Changes to tax rules and what they mean for your operations, explained in business terms.',
            ],
        ],
        [
            'key' => 'strategi',
            'name' => ['id' => 'Strategi Fiskal', 'en' => 'Tax Strategy'],
            'slug' => ['id' => 'strategi-fiskal', 'en' => 'tax-strategy'],
            'description' => [
                'id' => 'Perencanaan, restrukturisasi, dan transfer pricing untuk keputusan bisnis yang lebih pasti.',
                'en' => 'Planning, restructuring and transfer pricing for business decisions you can stand behind.',
            ],
        ],
        [
            'key' => 'teknologi',
            'name' => ['id' => 'Teknologi Pajak', 'en' => 'Tax Technology'],
            'slug' => ['id' => 'teknologi-pajak', 'en' => 'tax-technology'],
            'description' => [
                'id' => 'Coretax, faktur elektronik, dan otomasi pajak: cara menyiapkan sistem dan tim Anda.',
                'en' => 'Coretax, e-invoicing and tax automation: how to prepare your systems and your team.',
            ],
        ],
    ],

    'posts' => [
        // GANTI: artikel contoh; penulis adalah anggota tim fiktif dari team.php.
        [
            'category' => 'teknologi',
            'author' => 'Teuku Fikri Ramadhan',
            'featured' => true,
            'published_days_ago' => 5,
            'title' => [
                'id' => 'Panduan Coretax untuk perusahaan menengah: apa yang berubah dan cara menyiapkan tim',
                'en' => 'A Coretax guide for mid-sized companies: what has changed and how to prepare your team',
            ],
            'slug' => [
                'id' => 'panduan-coretax-perusahaan-menengah',
                'en' => 'coretax-guide-for-mid-sized-companies',
            ],
            'excerpt' => [
                'id' => 'Coretax mengubah cara faktur dibuat, bukti potong diterbitkan, dan SPT dilaporkan. Ini yang perlu disiapkan tim keuangan Anda, dari akses PIC sampai rekonsiliasi bulanan.',
                'en' => 'Coretax changes how invoices are issued, withholding slips are produced and returns are filed. Here is what your finance team needs in place, from PIC access to monthly reconciliation.',
            ],
            'body' => [
                'id' => '<p>Sejak 1 Januari 2025, Direktorat Jenderal Pajak (DJP) menjalankan Coretax, sistem inti administrasi perpajakan yang menyatukan pendaftaran, pembuatan faktur, bukti potong, pembayaran, dan pelaporan dalam satu portal. Bagi perusahaan menengah, perubahan ini tidak berhenti di layar login. Coretax mengubah siapa yang memegang akses, data apa yang harus rapi sejak awal, dan bagaimana tim pajak bekerja setiap bulan.</p>'
                    .'<p>Panduan ini merangkum pengalaman kami mendampingi perusahaan dengan satu sampai lima entitas melewati masa transisi. Fokusnya praktis: apa yang berubah, di mana risiko muncul, dan langkah apa yang bisa Anda mulai minggu ini.</p>'
                    .'<h2>Mengapa Coretax bukan sekadar aplikasi baru</h2>'
                    .'<p>Sebelumnya, perusahaan memakai beberapa aplikasi terpisah: e-Faktur untuk PPN, e-Bupot untuk bukti potong, DJP Online untuk pelaporan, dan sistem billing untuk pembayaran. Setiap aplikasi menyimpan datanya sendiri. Ketidakcocokan antaraplikasi sering baru terlihat saat pemeriksaan.</p>'
                    .'<p>Coretax membalik logika itu. Semua transaksi perpajakan tercatat dalam satu akun wajib pajak, termasuk riwayat pembayaran, kewajiban, dan kelebihan bayar. Artinya, DJP melihat gambaran yang lebih utuh tentang perusahaan Anda, dan lebih cepat. Data yang tidak konsisten antara faktur, bukti potong, dan SPT kini lebih mudah terdeteksi, sering kali sebelum ada surat yang dikirim.</p>'
                    .'<p>Konsekuensinya sederhana: kerapian data bukan lagi pekerjaan akhir tahun. Ia harus terjadi setiap bulan.</p>'
                    .'<h2>Lima perubahan yang paling terasa</h2>'
                    .'<h3>1. Identitas wajib pajak yang baru</h3>'
                    .'<p>NPWP badan kini memakai format 16 digit, dan setiap cabang atau tempat kegiatan usaha diidentifikasi dengan NITKU. Data lawan transaksi di sistem akuntansi Anda perlu menyesuaikan. Faktur dan bukti potong dengan identitas yang tidak valid bisa ditolak, atau pajak masukannya tidak dapat dikreditkan oleh pembeli.</p>'
                    .'<h3>2. Faktur pajak dibuat di dalam Coretax</h3>'
                    .'<p>Pembuatan faktur keluaran pindah ke Coretax, baik melalui input langsung, unggah berkas, maupun integrasi melalui penyedia jasa aplikasi perpajakan. Perusahaan dengan volume faktur tinggi perlu memastikan format ekspor dari ERP sesuai dengan templat terbaru, lalu mengujinya jauh sebelum tanggal penting.</p>'
                    .'<h3>3. Bukti potong terpusat</h3>'
                    .'<p>Bukti potong PPh 21, PPh 23, PPh 26, dan PPh Pasal 4 ayat (2) diterbitkan dari Coretax. Bukti potong yang Anda terbitkan langsung terlihat oleh penerima penghasilan, sehingga kesalahan tarif atau identitas cepat menjadi masalah dua pihak.</p>'
                    .'<h3>4. SPT yang terisi sebagian secara otomatis</h3>'
                    .'<p>Sebagian data SPT Masa terisi dari faktur dan bukti potong yang sudah ada di sistem. Ini menghemat waktu, tetapi juga berarti angka di SPT hanya sebaik data sumbernya. Tim tetap harus merekonsiliasi dengan buku besar sebelum menyetujui.</p>'
                    .'<h3>5. Akun wajib pajak sebagai buku besar</h3>'
                    .'<p>Coretax menampilkan saldo kewajiban dan pembayaran per jenis pajak. Pembayaran yang salah kode atau salah masa akan terlihat sebagai kurang bayar di satu sisi dan lebih bayar di sisi lain. Rekonsiliasi akun ini sebaiknya masuk ke penutupan buku bulanan.</p>'
                    .'<h2>Peran dan akses: siapa memegang kunci</h2>'
                    .'<p>Di Coretax, perusahaan diwakili oleh pengurus yang terdaftar sebagai penanggung jawab (PIC). Pegawai lain mengakses akun perusahaan menggunakan akun pribadinya, lalu diberi peran sesuai tugas. Penandatanganan dokumen memakai sertifikat elektronik atau kode otorisasi DJP.</p>'
                    .'<p>Desain ini lebih aman, tetapi menimbulkan pertanyaan tata kelola yang sering terlewat:</p>'
                    .'<ul>'
                    .'<li>Siapa anggota direksi yang menjadi PIC, dan apa rencananya jika ia berhalangan atau mengundurkan diri?</li>'
                    .'<li>Siapa yang boleh membuat faktur, siapa yang boleh menyetujui SPT, dan apakah kedua tugas itu dipisahkan?</li>'
                    .'<li>Bagaimana akses dicabut saat staf pajak berpindah tugas?</li>'
                    .'<li>Apakah konsultan atau kuasa diberi akses terbatas, dan siapa yang meninjaunya secara berkala?</li>'
                    .'</ul>'
                    .'<p>Kami menyarankan matriks peran tertulis yang disetujui direksi, ditinjau setiap kuartal, dan disimpan bersama dokumen pengendalian internal lainnya.</p>'
                    .'<h2>Data master: pekerjaan yang paling sering diremehkan</h2>'
                    .'<p>Sebagian besar masalah transisi yang kami tangani tidak berasal dari Coretax, melainkan dari data master di ERP. Contohnya: NPWP pelanggan yang masih berformat lama, alamat cabang yang tidak sesuai NITKU, atau kode barang dan jasa yang belum dipetakan.</p>'
                    .'<p>Lakukan pembersihan dalam tiga lapis:</p>'
                    .'<ol>'
                    .'<li><strong>Pelanggan dan pemasok.</strong> Validasi NPWP 16 digit, NIK untuk orang pribadi, dan NITKU untuk lawan transaksi yang memiliki cabang.</li>'
                    .'<li><strong>Entitas dan cabang sendiri.</strong> Pastikan setiap lokasi yang menerbitkan faktur atau memotong pajak terdaftar dengan benar.</li>'
                    .'<li><strong>Kode transaksi.</strong> Petakan jenis transaksi, fasilitas PPN, dan objek PPh di ERP ke kode yang dipakai Coretax.</li>'
                    .'</ol>'
                    .'<p>Pada perusahaan dengan ribuan pelanggan, pekerjaan ini bisa memakan beberapa minggu. Mulailah dari 20% pelanggan yang menyumbang sebagian besar omzet.</p>'
                    .'<h2>Ritme bulanan baru untuk tim pajak</h2>'
                    .'<p>Coretax menguntungkan tim yang bekerja konsisten setiap minggu, bukan yang berlari di hari terakhir. Ritme yang kami terapkan pada klien terlihat seperti ini:</p>'
                    .'<ol>'
                    .'<li><strong>Minggu pertama:</strong> rekonsiliasi faktur masukan bulan lalu dengan data di Coretax, lalu tindak lanjuti faktur pemasok yang belum muncul.</li>'
                    .'<li><strong>Minggu kedua:</strong> tinjau bukti potong yang diterbitkan dan diterima, lalu cocokkan dengan buku besar beban dan pendapatan.</li>'
                    .'<li><strong>Minggu ketiga:</strong> siapkan draf SPT Masa, tinjau angka yang terisi otomatis, dan buat kode billing.</li>'
                    .'<li><strong>Minggu keempat:</strong> setujui SPT, rekonsiliasi akun wajib pajak, dan dokumentasikan selisih yang belum selesai.</li>'
                    .'</ol>'
                    .'<p>Ritme ini membuat penutupan bulanan lebih tenang, dan setiap angka punya jejak yang bisa ditunjukkan saat diminta.</p>'
                    .'<h2>Kesalahan umum yang kami temui</h2>'
                    .'<ul>'
                    .'<li>Menunggu tanggal jatuh tempo untuk mencoba fitur baru pertama kali.</li>'
                    .'<li>Mengandalkan satu orang yang memahami seluruh alur, tanpa dokumentasi.</li>'
                    .'<li>Menganggap data yang terisi otomatis pasti benar.</li>'
                    .'<li>Tidak menyimpan bukti unggah dan bukti penerimaan secara terstruktur.</li>'
                    .'<li>Membiarkan selisih kecil di akun wajib pajak sampai menumpuk menjadi besar.</li>'
                    .'</ul>'
                    .'<blockquote>Coretax tidak membuat kepatuhan menjadi lebih sulit. Ia membuat ketidakrapian lebih cepat terlihat.</blockquote>'
                    .'<p>Perusahaan yang sudah tertib sebelum Coretax umumnya merasakan pekerjaan menjadi lebih ringan setelah masa adaptasi. Yang paling terdampak adalah perusahaan yang selama ini menambal selisih di akhir tahun.</p>'
                    .'<h2>Daftar periksa 30 hari untuk direktur keuangan</h2>'
                    .'<p>Jika Anda hanya punya waktu sebulan untuk memperkuat kesiapan, fokuskan pada lima hal ini:</p>'
                    .'<ul>'
                    .'<li>Tetapkan PIC beserta cadangannya, lalu dokumentasikan matriks peran.</li>'
                    .'<li>Bersihkan data master untuk pelanggan dan pemasok terbesar.</li>'
                    .'<li>Uji ekspor faktur dari ERP dengan sampel transaksi nyata.</li>'
                    .'<li>Jadwalkan rekonsiliasi akun wajib pajak sebagai bagian penutupan bulanan.</li>'
                    .'<li>Latih minimal dua orang untuk setiap proses kritis: faktur, bukti potong, dan SPT.</li>'
                    .'</ul>'
                    .'<p>Pekerjaan ini tidak menarik, tetapi justru di sinilah risiko terbesar dikendalikan.</p>'
                    .'<p>Ingin tahu seberapa siap tim Anda? Kami menjalankan diagnosis kesiapan Coretax dalam dua minggu, lengkap dengan peta risiko dan rencana kerja. <a href="/kontak">Jadwalkan konsultasi 30 menit</a> dengan tim kami.</p>',
                'en' => '<p>Since 1 January 2025, the Directorate General of Taxes (DGT) has run Coretax, its new core tax administration system. Registration, invoicing, withholding slips, payments and returns now sit in a single portal. For mid-sized companies, the change goes well beyond a new login screen. Coretax changes who holds access, which data must be clean from day one, and how your tax team works each month.</p>'
                    .'<p>This guide draws on our work taking companies with one to five entities through the transition. It is deliberately practical: what has changed, where the risks sit, and what you can start on this week.</p>'
                    .'<h2>Why Coretax is more than a new application</h2>'
                    .'<p>Until recently, companies juggled separate tools: e-Faktur for VAT, e-Bupot for withholding slips, DJP Online for filing and a billing system for payments. Each tool kept its own data, and mismatches between them often surfaced only during a tax audit.</p>'
                    .'<p>Coretax reverses that logic. Every tax transaction is recorded in a single taxpayer account, including payment history, liabilities and overpayments. The DGT now sees a fuller picture of your company, and sees it sooner. Inconsistencies between invoices, withholding slips and returns are easier to detect, often before any letter is sent.</p>'
                    .'<p>The implication is simple: clean data is no longer a year-end exercise. It has to happen every month.</p>'
                    .'<h2>Five changes you will feel most</h2>'
                    .'<h3>1. A new taxpayer identity</h3>'
                    .'<p>Corporate tax ID numbers (NPWP) now use a 16-digit format, and each branch or place of business is identified by its own NITKU. Counterparty data in your accounting system has to follow suit. Invoices and withholding slips carrying invalid identifiers may be rejected, or your customers may be unable to credit the input VAT.</p>'
                    .'<h3>2. Tax invoices are issued inside Coretax</h3>'
                    .'<p>Output VAT invoices are now created in Coretax, by direct entry, file upload or integration through an authorised tax application provider. High-volume issuers need to check that their ERP exports match the latest templates, and test them well before any critical date.</p>'
                    .'<h3>3. Centralised withholding slips</h3>'
                    .'<p>Withholding slips for Article 21, 23 and 26 income tax, and for final tax under Article 4(2), are issued from Coretax. The recipient sees them straight away, so a wrong rate or identifier quickly becomes a problem for both parties.</p>'
                    .'<h3>4. Partly pre-filled returns</h3>'
                    .'<p>Monthly returns are partly populated from invoices and slips already in the system. That saves time, but it also means a return is only as good as its source data. Your team still needs to reconcile it against the general ledger before signing off.</p>'
                    .'<h3>5. The taxpayer account as a ledger</h3>'
                    .'<p>Coretax shows balances of liabilities and payments for each tax type. A payment made under the wrong code or period appears as an underpayment in one place and an overpayment in another. Reconciling this account belongs in your monthly close.</p>'
                    .'<h2>Roles and access: who holds the keys</h2>'
                    .'<p>In Coretax, a company is represented by a registered officer acting as its person in charge (PIC). Other employees reach the company account through their own personal accounts and are given roles that match their duties. Documents are signed with an electronic certificate or a DGT authorisation code.</p>'
                    .'<p>The design is more secure, but it raises governance questions that are easy to miss:</p>'
                    .'<ul>'
                    .'<li>Which director is the PIC, and what happens if they are unavailable or step down?</li>'
                    .'<li>Who may issue invoices, who may approve returns, and are those duties kept separate?</li>'
                    .'<li>How is access revoked when someone in the tax team changes role?</li>'
                    .'<li>Do advisers or proxies have limited access, and who reviews it regularly?</li>'
                    .'</ul>'
                    .'<p>We recommend a written role matrix, approved by the board of directors, reviewed every quarter and kept alongside your other internal control documents.</p>'
                    .'<h2>Master data: the most underestimated workstream</h2>'
                    .'<p>Most of the transition problems we handle do not originate in Coretax. They start in ERP master data: customer tax IDs still in the old format, branch addresses that do not match the NITKU, or goods and service codes that were never mapped.</p>'
                    .'<p>Clean up in three layers:</p>'
                    .'<ol>'
                    .'<li><strong>Customers and suppliers.</strong> Validate 16-digit NPWPs, national ID numbers (NIK) for individuals, and NITKUs for counterparties with branches.</li>'
                    .'<li><strong>Your own entities and branches.</strong> Make sure every location that issues invoices or withholds tax is registered correctly.</li>'
                    .'<li><strong>Transaction codes.</strong> Map the transaction types, VAT facilities and income tax objects in your ERP to the codes Coretax uses.</li>'
                    .'</ol>'
                    .'<p>For a company with thousands of customers, this can take several weeks. Start with the 20% of customers that generate most of your revenue.</p>'
                    .'<h2>A new monthly rhythm for the tax team</h2>'
                    .'<p>Coretax rewards teams that work steadily each week rather than sprinting on the last day. The rhythm we put in place for clients looks like this:</p>'
                    .'<ol>'
                    .'<li><strong>Week one:</strong> reconcile last month\'s input invoices with the data in Coretax and chase supplier invoices that have not yet appeared.</li>'
                    .'<li><strong>Week two:</strong> review withholding slips issued and received, and match them to the expense and revenue ledgers.</li>'
                    .'<li><strong>Week three:</strong> prepare draft monthly returns, review the pre-filled figures and generate billing codes.</li>'
                    .'<li><strong>Week four:</strong> approve the returns, reconcile the taxpayer account and document any open differences.</li>'
                    .'</ol>'
                    .'<p>The result is a calmer month-end, with every figure backed by a trail you can produce when asked.</p>'
                    .'<h2>Common mistakes we see</h2>'
                    .'<ul>'
                    .'<li>Trying a new feature for the first time on the filing deadline.</li>'
                    .'<li>Relying on one person who understands the whole process, with nothing written down.</li>'
                    .'<li>Assuming pre-filled data must be correct.</li>'
                    .'<li>Failing to keep upload and receipt evidence in a structured way.</li>'
                    .'<li>Letting small differences in the taxpayer account pile up until they become large ones.</li>'
                    .'</ul>'
                    .'<blockquote>Coretax does not make compliance harder. It makes untidiness visible sooner.</blockquote>'
                    .'<p>Companies that were already disciplined before Coretax usually find the work lighter once the adjustment period is over. The hardest hit are those that used to patch over differences at year-end.</p>'
                    .'<h2>A 30-day checklist for finance directors</h2>'
                    .'<p>If you only have a month to strengthen your readiness, focus on these five things:</p>'
                    .'<ul>'
                    .'<li>Appoint the PIC and a back-up, then document the role matrix.</li>'
                    .'<li>Clean the master data for your largest customers and suppliers.</li>'
                    .'<li>Test invoice exports from your ERP using real transaction samples.</li>'
                    .'<li>Schedule taxpayer account reconciliation as part of the monthly close.</li>'
                    .'<li>Train at least two people on every critical process: invoices, withholding slips and returns.</li>'
                    .'</ul>'
                    .'<p>None of this is glamorous, but this is exactly where the biggest risks are brought under control.</p>'
                    .'<p>Want to know how ready your team really is? We run a two-week Coretax readiness diagnostic, complete with a risk map and a work plan. <a href="/en/contact">Book a 30-minute consultation</a> with our team.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Panduan Coretax untuk Perusahaan Menengah | Saka',
                    'en' => 'Coretax Guide for Mid-Sized Companies | Saka',
                ],
                'description' => [
                    'id' => 'Apa yang berubah dengan Coretax DJP dan cara menyiapkan tim pajak Anda: akses PIC, data master, ritme kerja bulanan, dan daftar periksa 30 hari.',
                    'en' => 'What Coretax changes for mid-sized companies in Indonesia and how to prepare your tax team: PIC access, master data, a monthly rhythm, 30-day checklist.',
                ],
            ],
        ],

        // GANTI: artikel contoh; penulis adalah anggota tim fiktif dari team.php.
        [
            'category' => 'regulasi',
            'author' => 'Benedictus Tarigan',
            'featured' => false,
            'published_days_ago' => 19,
            'title' => [
                'id' => 'Menerima SP2DK? 7 langkah tenang agar tidak berujung pemeriksaan',
                'en' => 'Received an SP2DK? Seven calm steps to keep it from becoming a tax audit',
            ],
            'slug' => [
                'id' => 'menerima-sp2dk-7-langkah-tenang',
                'en' => 'received-an-sp2dk-seven-calm-steps',
            ],
            'excerpt' => [
                'id' => 'SP2DK bukan ketetapan pajak, tetapi cara Anda menanggapinya menentukan apakah urusan selesai atau berlanjut ke pemeriksaan. Tujuh langkah praktis dari mantan pemeriksa pajak.',
                'en' => 'An SP2DK is not a tax assessment, but how you respond decides whether the matter closes or moves to an audit. Seven practical steps from a former tax auditor.',
            ],
            'body' => [
                'id' => '<p>Surat Permintaan Penjelasan atas Data dan/atau Keterangan, atau SP2DK, termasuk surat DJP yang paling sering diterima perusahaan menengah. Banyak direktur keuangan membacanya sebagai tanda pemeriksaan sudah dimulai. Itu keliru. SP2DK adalah undangan untuk menjelaskan. Namun, tanggapan yang terburu-buru, tidak lengkap, atau defensif bisa mendorong Account Representative (AR) mengusulkan pemeriksaan.</p>'
                    .'<p>Sebelum ikut mendirikan Saka, saya bertahun-tahun bekerja sebagai pemeriksa pajak. Dari sisi meja itu, pola yang sama terus berulang: perusahaan yang menjawab dengan data rapi dan penjelasan singkat jarang berlanjut ke tahap berikutnya. Berikut cara kami membantu klien sampai di sana.</p>'
                    .'<h2>Apa sebenarnya SP2DK</h2>'
                    .'<p>SP2DK diterbitkan ketika DJP memiliki data atau keterangan yang menunjukkan kemungkinan kewajiban perpajakan belum dipenuhi sepenuhnya. Data itu bisa berasal dari SPT Anda sendiri, faktur pajak lawan transaksi, bukti potong, data instansi lain, atau pertukaran informasi keuangan.</p>'
                    .'<p>Secara status, SP2DK bukan ketetapan pajak. Belum ada pajak terutang yang ditetapkan, dan belum ada sanksi yang dijatuhkan. Hasil akhirnya biasanya salah satu dari empat kemungkinan:</p>'
                    .'<ul>'
                    .'<li>penjelasan diterima dan permintaan dinyatakan selesai;</li>'
                    .'<li>wajib pajak melakukan pembetulan SPT secara sukarela;</li>'
                    .'<li>AR mengusulkan pemeriksaan;</li>'
                    .'<li>dalam kasus tertentu, diusulkan pemeriksaan bukti permulaan.</li>'
                    .'</ul>'
                    .'<p>Tujuan Anda jelas: berada di dua kemungkinan pertama, dengan biaya serendah mungkin.</p>'
                    .'<h2>Pemicu SP2DK yang paling sering kami temui</h2>'
                    .'<ul>'
                    .'<li>Selisih antara omzet di SPT Tahunan PPh Badan dan total penyerahan di SPT Masa PPN.</li>'
                    .'<li>Pajak masukan yang dikreditkan dari pemasok yang tidak melaporkan fakturnya.</li>'
                    .'<li>Biaya jasa yang tidak diikuti bukti potong PPh 23 atau PPh 26.</li>'
                    .'<li>Pembayaran ke pihak afiliasi di luar negeri tanpa dokumentasi yang memadai.</li>'
                    .'<li>Rasio laba atau margin yang jauh di bawah perusahaan sejenis.</li>'
                    .'<li>Aset atau transaksi yang terlihat dari data pihak ketiga tetapi tidak tercermin di SPT.</li>'
                    .'</ul>'
                    .'<p>Dengan Coretax, pencocokan data semacam ini makin cepat. Jumlah SP2DK yang diterima perusahaan belum tentu bertambah, tetapi jarak waktu antara transaksi dan pertanyaan cenderung makin pendek.</p>'
                    .'<h2>Tujuh langkah menanggapi SP2DK</h2>'
                    .'<h3>1. Catat tanggal dan tenggat sejak hari pertama</h3>'
                    .'<p>Perhatikan tanggal surat dan jangka waktu tanggapan yang tercantum di dalamnya, umumnya 14 hari. Jika data yang diminta banyak, ajukan permohonan perpanjangan secara tertulis sebelum tenggat lewat. Diam adalah pilihan terburuk.</p>'
                    .'<h3>2. Pahami persis apa yang ditanyakan</h3>'
                    .'<p>Baca lampiran SP2DK baris demi baris. Pisahkan pertanyaan per jenis pajak dan per masa. Sering kali satu surat berisi beberapa temuan sekaligus dengan bobot yang sangat berbeda.</p>'
                    .'<h3>3. Rekonsiliasi sebelum menjelaskan</h3>'
                    .'<p>Susun rekonsiliasi antara data DJP dan pembukuan Anda. Untuk selisih omzet, misalnya, uraikan perbedaan karena uang muka, retur, penyerahan yang tidak terutang PPN, atau perbedaan waktu pengakuan. Angka yang bisa ditelusuri jauh lebih meyakinkan daripada narasi panjang.</p>'
                    .'<h3>4. Kumpulkan bukti pendukung yang relevan saja</h3>'
                    .'<p>Lampirkan kontrak, faktur, rekening koran, atau bukti potong yang langsung menjawab pertanyaan. Mengirim seluruh arsip justru membuka pertanyaan baru dan memperlambat penyelesaian.</p>'
                    .'<h3>5. Tentukan posisi untuk setiap temuan</h3>'
                    .'<p>Untuk setiap temuan, putuskan apakah Anda setuju, setuju sebagian, atau tidak setuju. Temuan yang memang benar lebih baik diselesaikan dengan pembetulan. Temuan yang keliru dijelaskan dengan dasar hukum dan bukti.</p>'
                    .'<h3>6. Tanggapi secara tertulis, lalu siapkan pertemuan</h3>'
                    .'<p>Kirim tanggapan tertulis yang ringkas, terstruktur per temuan, dan ditandatangani pihak yang berwenang. Jika AR mengundang Anda ke pertemuan atau melakukan kunjungan, hadirlah dengan orang yang memahami angka, bukan hanya yang memahami prosedur. Mintalah salinan berita acara dan pastikan isinya sesuai dengan pembicaraan.</p>'
                    .'<h3>7. Dokumentasikan dan tindak lanjuti</h3>'
                    .'<p>Simpan seluruh korespondensi, bukti kirim, dan berita acara dalam satu berkas. Tanyakan status secara sopan jika tidak ada kabar. Pelajari akar masalahnya agar pertanyaan yang sama tidak muncul tahun depan.</p>'
                    .'<h2>Siapa yang sebaiknya terlibat</h2>'
                    .'<p>SP2DK jarang bisa dijawab oleh tim pajak sendirian. Data yang diminta biasanya tersebar di beberapa fungsi, dan setiap fungsi punya tenggatnya masing-masing. Bentuk tim kecil dengan peran yang jelas:</p>'
                    .'<ul>'
                    .'<li><strong>Direktur keuangan</strong> sebagai pengambil keputusan atas posisi setiap temuan dan penandatangan tanggapan.</li>'
                    .'<li><strong>Tax manager</strong> sebagai koordinator, penyusun rekonsiliasi, dan satu-satunya pintu komunikasi dengan AR.</li>'
                    .'<li><strong>Akuntansi, penjualan, atau pengadaan</strong> sebagai penyedia data dan dokumen sumber sesuai temuan.</li>'
                    .'<li><strong>Konsultan atau kuasa</strong> untuk menguji argumen, terutama jika temuan menyentuh transfer pricing atau nilai yang material.</li>'
                    .'</ul>'
                    .'<p>Satu pintu komunikasi mencegah penjelasan yang saling bertentangan, masalah yang paling sering memperpanjang proses.</p>'
                    .'<h2>Kapan sebaiknya melakukan pembetulan SPT</h2>'
                    .'<p>Pembetulan bukan pengakuan kalah. Ini keputusan bisnis. Pembetulan sukarela pada tahap SP2DK umumnya menimbulkan sanksi administrasi yang lebih ringan daripada ketetapan hasil pemeriksaan, dan menutup temuan dengan cepat.</p>'
                    .'<p>Pertimbangkan pembetulan jika:</p>'
                    .'<ul>'
                    .'<li>temuan didukung data yang jelas dan Anda tidak memiliki bukti sebaliknya;</li>'
                    .'<li>nilai pajaknya kecil dibanding biaya waktu dan risiko pemeriksaan;</li>'
                    .'<li>temuan bersifat teknis, misalnya salah kode atau salah masa.</li>'
                    .'</ul>'
                    .'<p>Sebaliknya, jangan membetulkan SPT hanya agar urusan cepat selesai jika posisi Anda kuat. Pembetulan yang tidak perlu bisa menjadi preseden untuk tahun-tahun berikutnya.</p>'
                    .'<h2>Hal-hal yang sebaiknya tidak dilakukan</h2>'
                    .'<ul>'
                    .'<li>Mengabaikan surat atau menunggu sampai tenggat hampir habis.</li>'
                    .'<li>Menjawab dengan nada defensif atau menyalahkan sistem.</li>'
                    .'<li>Memberikan penjelasan lisan yang berbeda dengan tanggapan tertulis.</li>'
                    .'<li>Menyerahkan dokumen yang tidak diminta dan belum ditinjau.</li>'
                    .'<li>Menyerahkan seluruh urusan kepada staf junior tanpa pengawasan.</li>'
                    .'</ul>'
                    .'<blockquote>Dari sisi pemeriksa, tanggapan yang rapi dan konsisten adalah sinyal bahwa perusahaan memiliki pengendalian yang baik. Sinyal itu sering lebih menentukan daripada besarnya angka.</blockquote>'
                    .'<h2>Setelah SP2DK selesai</h2>'
                    .'<p>Penyelesaian SP2DK adalah kesempatan untuk memperbaiki proses. Kami biasanya menutup setiap pendampingan dengan tiga hal: catatan akar masalah, perbaikan rekonsiliasi bulanan, dan daftar risiko serupa di jenis pajak lain. Perusahaan yang melakukan ini jarang menerima pertanyaan yang sama dua kali.</p>'
                    .'<p>Jika SP2DK tetap berlanjut ke pemeriksaan, pekerjaan yang sudah Anda siapkan tidak sia-sia. Rekonsiliasi, bukti, dan posisi per temuan menjadi fondasi pembelaan di tahap pemeriksaan, keberatan, hingga banding.</p>'
                    .'<p>Baru menerima SP2DK? Kirimkan salinannya kepada kami. Dalam 1×24 jam kerja, partner kami memberi penilaian awal atas risiko dan langkah yang perlu diambil. <a href="/kontak">Jadwalkan konsultasi 30 menit</a>.</p>',
                'en' => '<p>An SP2DK, a formal request for an explanation of data or information, is one of the letters mid-sized companies most often receive from the Directorate General of Taxes (DGT). Many finance directors read it as a sign that a tax audit has already begun. It has not. An SP2DK is an invitation to explain. Even so, a rushed, incomplete or defensive reply can push the Account Representative (AR) to recommend an audit.</p>'
                    .'<p>Before co-founding Saka, I spent years working as a tax auditor. From that side of the table, the same pattern repeated itself: companies that replied with clean data and a short, clear explanation rarely went any further. This is how we help clients get there.</p>'
                    .'<h2>What an SP2DK actually is</h2>'
                    .'<p>The DGT issues an SP2DK when it holds data or information suggesting that a tax obligation may not have been met in full. That data can come from your own returns, your counterparties\' tax invoices, withholding slips, other government agencies or the exchange of financial information.</p>'
                    .'<p>In status terms, an SP2DK is not a tax assessment. No tax has been assessed and no penalty imposed. The outcome is usually one of four things:</p>'
                    .'<ul>'
                    .'<li>the explanation is accepted and the request is closed;</li>'
                    .'<li>the taxpayer voluntarily amends the return;</li>'
                    .'<li>the AR recommends a tax audit;</li>'
                    .'<li>in certain cases, a preliminary criminal investigation is proposed.</li>'
                    .'</ul>'
                    .'<p>Your objective is clear: land in one of the first two outcomes, at the lowest possible cost.</p>'
                    .'<h2>The triggers we see most often</h2>'
                    .'<ul>'
                    .'<li>A gap between turnover in the annual corporate income tax return and total deliveries in the monthly VAT returns.</li>'
                    .'<li>Input VAT credited on invoices from suppliers who never reported them.</li>'
                    .'<li>Service fees paid without the corresponding Article 23 or Article 26 withholding slips.</li>'
                    .'<li>Payments to overseas affiliates without adequate documentation.</li>'
                    .'<li>Profit ratios or margins well below those of comparable businesses.</li>'
                    .'<li>Assets or transactions visible in third-party data but missing from the return.</li>'
                    .'</ul>'
                    .'<p>With Coretax, this kind of data matching happens faster. Companies are not necessarily receiving more SP2DKs, but the gap between a transaction and the question about it is getting shorter.</p>'
                    .'<h2>Seven steps to respond</h2>'
                    .'<h3>1. Log the dates and the deadline on day one</h3>'
                    .'<p>Note the date of the letter and the response period stated in it, usually 14 days. If a lot of data is requested, apply in writing for an extension before the deadline passes. Silence is the worst option.</p>'
                    .'<h3>2. Understand exactly what is being asked</h3>'
                    .'<p>Read the SP2DK attachment line by line. Separate the questions by tax type and by period. A single letter often contains several findings of very different weight.</p>'
                    .'<h3>3. Reconcile before you explain</h3>'
                    .'<p>Build a reconciliation between the DGT\'s data and your books. For a turnover gap, for example, break the difference down into advance payments, returns, deliveries not subject to VAT and timing differences in revenue recognition. Figures that can be traced are far more persuasive than long narratives.</p>'
                    .'<h3>4. Gather only the evidence that matters</h3>'
                    .'<p>Attach the contracts, invoices, bank statements or withholding slips that answer the question directly. Sending your entire archive only invites new questions and slows everything down.</p>'
                    .'<h3>5. Take a position on each finding</h3>'
                    .'<p>For every finding, decide whether you agree, partly agree or disagree. Findings that are correct are best resolved through an amended return. Findings that are wrong should be answered with the legal basis and supporting evidence.</p>'
                    .'<h3>6. Reply in writing, then prepare for the meeting</h3>'
                    .'<p>Send a concise written response, structured finding by finding and signed by an authorised officer. If the AR invites you to a meeting or makes a site visit, bring people who understand the numbers, not just the procedure. Ask for a copy of the minutes and make sure they reflect what was actually said.</p>'
                    .'<h3>7. Document everything and follow up</h3>'
                    .'<p>Keep all correspondence, proof of delivery and meeting minutes in a single file. If you hear nothing, follow up politely on the status. Then find the root cause so that the same question does not come back next year.</p>'
                    .'<h2>Who should be involved</h2>'
                    .'<p>An SP2DK can rarely be answered by the tax team alone. The data requested is usually spread across several functions, each with its own deadlines. Form a small team with clear roles:</p>'
                    .'<ul>'
                    .'<li><strong>The finance director</strong>, who decides the position on each finding and signs the response.</li>'
                    .'<li><strong>The tax manager</strong>, who coordinates, builds the reconciliations and acts as the single point of contact with the AR.</li>'
                    .'<li><strong>Accounting, sales or procurement</strong>, who supply the source data and documents for each finding.</li>'
                    .'<li><strong>An adviser or authorised proxy</strong>, to stress-test the arguments, especially where findings touch transfer pricing or material amounts.</li>'
                    .'</ul>'
                    .'<p>A single point of contact prevents contradictory explanations, the problem that most often drags the process out.</p>'
                    .'<h2>When an amended return makes sense</h2>'
                    .'<p>Amending a return is not an admission of defeat. It is a business decision. A voluntary amendment at the SP2DK stage generally attracts lighter administrative penalties than an assessment issued after an audit, and it closes the finding quickly.</p>'
                    .'<p>Consider amending when:</p>'
                    .'<ul>'
                    .'<li>the finding is supported by clear data and you have no evidence to the contrary;</li>'
                    .'<li>the tax at stake is small compared with the time and risk of an audit;</li>'
                    .'<li>the finding is technical, such as a wrong code or the wrong period.</li>'
                    .'</ul>'
                    .'<p>On the other hand, do not amend simply to make the matter go away if your position is strong. An unnecessary amendment can set a precedent for the years that follow.</p>'
                    .'<h2>What not to do</h2>'
                    .'<ul>'
                    .'<li>Ignore the letter, or wait until the deadline is almost up.</li>'
                    .'<li>Reply defensively or blame the system.</li>'
                    .'<li>Give a verbal explanation that differs from your written response.</li>'
                    .'<li>Hand over documents that were not requested and have not been reviewed.</li>'
                    .'<li>Leave the whole matter to junior staff without supervision.</li>'
                    .'</ul>'
                    .'<blockquote>From an auditor\'s seat, a tidy and consistent response signals that a company has good controls. That signal often matters more than the size of the numbers.</blockquote>'
                    .'<h2>After the SP2DK is closed</h2>'
                    .'<p>Closing an SP2DK is a chance to fix the underlying process. We usually end every engagement with three things: a root-cause note, improvements to the monthly reconciliation, and a list of similar risks across other tax types. Companies that do this rarely receive the same question twice.</p>'
                    .'<p>If the SP2DK does move to an audit, the work you have done is not wasted. Your reconciliations, evidence and position on each finding become the foundation of your defence through the audit, objection and, if needed, appeal stages.</p>'
                    .'<p>Just received an SP2DK? Send us a copy. Within one working day, one of our partners will give you an initial view of the risk and the steps to take. <a href="/en/contact">Book a 30-minute consultation</a>.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Menerima SP2DK? 7 Langkah Menanggapinya | Saka',
                    'en' => 'Received an SP2DK? Seven Steps to Respond | Saka',
                ],
                'description' => [
                    'id' => 'SP2DK bukan ketetapan pajak. Tujuh langkah praktis dari mantan pemeriksa pajak agar tanggapan Anda menutup permintaan, bukan membuka pemeriksaan.',
                    'en' => 'An SP2DK is not a tax assessment. Seven practical steps from a former tax auditor to make sure your response closes the request rather than opening an audit.',
                ],
            ],
        ],

        // GANTI: artikel contoh; penulis adalah anggota tim fiktif dari team.php.
        [
            'category' => 'strategi',
            'author' => 'Ayu Laksmi Pradnyani',
            'featured' => false,
            'published_days_ago' => 40,
            'title' => [
                'id' => 'Dokumentasi transfer pricing untuk grup usaha menengah: kapan wajib dan bagaimana menyusunnya',
                'en' => 'Transfer pricing documentation for mid-sized groups: when it is required and how to prepare it',
            ],
            'slug' => [
                'id' => 'dokumentasi-transfer-pricing-grup-usaha-menengah',
                'en' => 'transfer-pricing-documentation-mid-sized-groups',
            ],
            'excerpt' => [
                'id' => 'Grup usaha menengah makin sering diminta menunjukkan Master File dan Local File. Kenali pemicu kewajibannya, isi minimalnya, dan cara menyusunnya tanpa membebani tim.',
                'en' => 'Mid-sized groups are increasingly asked to produce a Master File and Local File. Learn what triggers the obligation, what they must contain and how to prepare them efficiently.',
            ],
            'body' => [
                'id' => '<p>Transfer pricing dulu dianggap urusan perusahaan multinasional besar. Kenyataannya, banyak grup usaha keluarga yang memiliki pabrik, distributor, dan perusahaan jasa dalam satu kepemilikan sudah masuk radar. Setiap kali ada penjualan barang antarentitas, biaya manajemen, sewa aset, atau pinjaman pemegang saham, ada harga yang ditetapkan. DJP berhak menguji apakah harga itu wajar.</p>'
                    .'<p>Dokumentasi transfer pricing adalah cara Anda menunjukkan bahwa harga tersebut sesuai dengan prinsip kewajaran dan kelaziman usaha (<em>arm\'s length principle</em>). Tanpa dokumen yang memadai, pemeriksa dapat menentukan harga wajar menurut analisisnya sendiri, dan beban untuk membantahnya ada di pihak Anda.</p>'
                    .'<h2>Mengapa grup menengah tidak bisa lagi menunda</h2>'
                    .'<p>Ada tiga alasan. Pertama, transaksi afiliasi kini lebih mudah dipetakan melalui lampiran SPT Tahunan dan data administrasi DJP yang makin terintegrasi. Kedua, koreksi transfer pricing termasuk sengketa bernilai besar karena langsung menambah penghasilan kena pajak, dan dapat diikuti penyesuaian lanjutan atas pihak yang menerima manfaat. Ketiga, investor dan bank makin sering meminta bukti bahwa kebijakan harga intragrup dapat dipertanggungjawabkan.</p>'
                    .'<p>Bagi grup yang sedang menyiapkan masuknya investor, dokumentasi yang kuat juga mempercepat <em>due diligence</em> dan mengurangi potongan valuasi akibat risiko pajak yang tidak terukur.</p>'
                    .'<h2>Tiga lapis dokumentasi</h2>'
                    .'<p>Indonesia menerapkan pendekatan tiga lapis yang sejalan dengan standar OECD/G20 BEPS Action 13.</p>'
                    .'<h3>Master File</h3>'
                    .'<p>Gambaran grup secara keseluruhan: struktur kepemilikan, kegiatan usaha, aset tak berwujud, kebijakan pendanaan intragrup, laporan keuangan konsolidasi, serta kebijakan transfer pricing grup.</p>'
                    .'<h3>Local File</h3>'
                    .'<p>Fokus pada entitas Indonesia: profil usaha, rincian transaksi afiliasi, analisis fungsi, aset, dan risiko, pemilihan metode, data pembanding, dan kesimpulan kewajaran. Inilah dokumen yang paling sering diuji pemeriksa.</p>'
                    .'<h3>Laporan per negara (CbCR)</h3>'
                    .'<p>Alokasi pendapatan, laba, pajak, dan aktivitas usaha per yurisdiksi. Kewajiban ini hanya berlaku bagi grup yang peredaran bruto konsolidasinya melampaui batas tertentu yang sangat tinggi, sehingga sebagian besar grup menengah domestik tidak terkena. Namun, anak usaha dari grup multinasional besar tetap perlu memastikan posisinya, termasuk kewajiban notifikasi.</p>'
                    .'<h2>Kapan Anda wajib menyusunnya</h2>'
                    .'<p>Kewajiban menyelenggarakan Master File dan Local File dipicu oleh kombinasi ukuran usaha dan transaksi afiliasi. Secara garis besar, periksa apakah:</p>'
                    .'<ul>'
                    .'<li>peredaran bruto tahun pajak sebelumnya melampaui batas yang ditetapkan;</li>'
                    .'<li>nilai transaksi afiliasi, baik barang berwujud maupun jasa, bunga, royalti, dan transaksi lain, melampaui batas tertentu;</li>'
                    .'<li>terdapat transaksi dengan pihak afiliasi di yurisdiksi yang tarif pajaknya lebih rendah daripada Indonesia.</li>'
                    .'</ul>'
                    .'<p>Satu kriteria saja cukup untuk memicu kewajiban. Karena batasnya dapat berubah, kami menyarankan pengecekan setiap tahun berdasarkan angka final laporan keuangan, bukan perkiraan. Perlu diingat juga: walaupun tidak wajib menyusun dokumentasi, setiap transaksi afiliasi tetap harus memenuhi prinsip kewajaran.</p>'
                    .'<p>Dari sisi waktu, dokumen harus sudah tersedia paling lambat empat bulan setelah tahun pajak berakhir, ikhtisarnya dilampirkan pada SPT Tahunan PPh Badan, dan dokumen lengkap diserahkan dalam waktu singkat setelah diminta DJP. Menyusun dokumen setelah surat permintaan datang hampir selalu menghasilkan kualitas yang lebih rendah.</p>'
                    .'<h2>Menyusun Local File langkah demi langkah</h2>'
                    .'<ol>'
                    .'<li><strong>Petakan transaksi afiliasi.</strong> Daftar semua transaksi, nilai, pihak lawan, dan dasar kontraknya. Cocokkan dengan buku besar, bukan hanya dengan ingatan manajemen.</li>'
                    .'<li><strong>Wawancarai pemilik proses.</strong> Analisis fungsi, aset, dan risiko (FAR) memerlukan cerita nyata: siapa memutuskan harga, siapa menanggung risiko persediaan, siapa mengelola pelanggan.</li>'
                    .'<li><strong>Karakterisasi entitas.</strong> Tentukan apakah entitas Anda manufaktur penuh, manufaktur kontrak, distributor dengan risiko terbatas, atau penyedia jasa. Karakterisasi menentukan tingkat laba yang wajar.</li>'
                    .'<li><strong>Pilih metode yang paling tepat.</strong> Pertimbangkan metode perbandingan harga antarpihak independen (CUP), harga penjualan kembali, biaya-plus, pembagian laba, atau metode laba bersih transaksional (TNMM), sesuai ketersediaan data.</li>'
                    .'<li><strong>Lakukan analisis pembanding.</strong> Cari pembanding independen yang relevan, dokumentasikan kriteria seleksi dan alasan penolakan, lalu hitung rentang kewajaran.</li>'
                    .'<li><strong>Siapkan data keuangan tersegmentasi.</strong> Jika entitas melakukan transaksi afiliasi dan independen sekaligus, pisahkan laba per segmen dengan dasar alokasi yang dapat dijelaskan.</li>'
                    .'<li><strong>Tulis kesimpulan yang dapat dibela.</strong> Hubungkan fakta, analisis, dan angka dalam argumen yang konsisten dengan kontrak dan praktik sehari-hari.</li>'
                    .'</ol>'
                    .'<h2>Transaksi yang paling sering dipersoalkan</h2>'
                    .'<h3>Jasa intragrup dan biaya manajemen</h3>'
                    .'<p>Pemeriksa akan menanyakan apakah jasa benar-benar diterima dan memberi manfaat. Siapkan bukti konkret: laporan, notulen, korespondensi, dan daftar personel yang terlibat. Kontrak saja tidak cukup.</p>'
                    .'<h3>Royalti dan penggunaan merek</h3>'
                    .'<p>Pembayaran royalti kepada pemilik merek dalam grup harus didukung analisis tentang siapa yang mengembangkan dan memelihara nilai merek, serta manfaat ekonomis yang diterima pembayar.</p>'
                    .'<h3>Pinjaman pemegang saham dan afiliasi</h3>'
                    .'<p>Selain tingkat bunga yang wajar, perhatikan ketentuan perbandingan utang dan modal, kemampuan membayar kembali, dan apakah pinjaman tersebut memang berkarakter utang, bukan modal terselubung.</p>'
                    .'<h2>Kesalahan yang membuat dokumentasi lemah</h2>'
                    .'<ul>'
                    .'<li>Menyalin dokumen tahun lalu tanpa memperbarui fakta dan angka.</li>'
                    .'<li>Analisis FAR yang tidak sesuai dengan kontrak atau praktik nyata.</li>'
                    .'<li>Pembanding yang tidak sebanding dari sisi industri, fungsi, atau skala.</li>'
                    .'<li>Tidak ada rekonsiliasi antara angka di dokumen dan laporan keuangan.</li>'
                    .'<li>Kebijakan harga yang baru dirumuskan setelah tahun buku berakhir.</li>'
                    .'</ul>'
                    .'<blockquote>Dokumentasi transfer pricing yang baik tidak dimulai dari laporan. Ia dimulai dari kebijakan harga yang ditetapkan sebelum transaksi terjadi.</blockquote>'
                    .'<p>Kami sering menemukan grup dengan dokumen tebal yang tetap kalah di pemeriksaan karena isinya bertentangan dengan email dan notulen internal. Konsistensi lebih penting daripada ketebalan.</p>'
                    .'<h2>Menjadikan dokumentasi alat manajemen</h2>'
                    .'<p>Dokumentasi yang disusun dengan benar memberi manfaat di luar kepatuhan. Direksi mendapat peta yang jelas tentang di mana laba grup tercipta. Tim keuangan memiliki kebijakan harga yang bisa diterapkan setiap bulan, bukan disesuaikan di akhir tahun. Investor melihat risiko yang terukur.</p>'
                    .'<p>Untuk grup menengah, kami menyarankan siklus tahunan sederhana: tinjau kebijakan harga di awal tahun, pantau margin aktual setiap kuartal, dan lakukan penyesuaian sebelum tutup buku, bukan sesudahnya.</p>'
                    .'<p>Siklus ini juga memudahkan penyesuaian harga di akhir tahun (<em>year-end adjustment</em>) bila margin aktual keluar dari rentang kewajaran. Penyesuaian yang dilakukan sebelum laporan keuangan final, didukung kebijakan tertulis dan faktur yang benar, jauh lebih mudah dipertahankan daripada koreksi yang baru dibuat setelah pemeriksa bertanya. Dokumentasikan setiap penyesuaian beserta dasar perhitungannya.</p>'
                    .'<p>Belum yakin apakah grup Anda wajib menyusun dokumentasi transfer pricing tahun ini? Kami bisa memetakan kewajiban dan risikonya dalam satu sesi. <a href="/kontak">Jadwalkan konsultasi 30 menit</a> dengan partner transfer pricing kami.</p>',
                'en' => '<p>Transfer pricing used to be seen as a concern for large multinationals. In practice, many family-owned groups with a factory, a distributor and a service company under common ownership are already on the radar. Every sale of goods between entities, every management fee, asset lease or shareholder loan involves a price that someone has set. The Directorate General of Taxes (DGT) is entitled to test whether that price is fair.</p>'
                    .'<p>Transfer pricing documentation is how you show that those prices follow the <em>arm\'s length principle</em>. Without adequate documents, an auditor can determine an arm\'s length price based on their own analysis, and the burden of disproving it falls on you.</p>'
                    .'<h2>Why mid-sized groups can no longer wait</h2>'
                    .'<p>There are three reasons. First, related-party transactions are now easier to map through the attachments to the annual return and the DGT\'s increasingly integrated data. Second, transfer pricing adjustments tend to be high-value disputes because they add directly to taxable income, and they can be followed by secondary adjustments on the party that benefited. Third, investors and lenders increasingly ask for evidence that intragroup pricing policies can be defended.</p>'
                    .'<p>For groups preparing for an investor, solid documentation also speeds up due diligence and reduces the valuation discount that unquantified tax risk tends to attract.</p>'
                    .'<h2>Three tiers of documentation</h2>'
                    .'<p>Indonesia follows a three-tier approach in line with the OECD/G20 BEPS Action 13 standard.</p>'
                    .'<h3>Master File</h3>'
                    .'<p>An overview of the group as a whole: ownership structure, business activities, intangible assets, intragroup financing, consolidated financial statements and the group\'s transfer pricing policy.</p>'
                    .'<h3>Local File</h3>'
                    .'<p>A focus on the Indonesian entity: business profile, details of related-party transactions, functional, asset and risk analysis, choice of method, comparables and the arm\'s length conclusion. This is the document auditors test most often.</p>'
                    .'<h3>Country-by-Country Report (CbCR)</h3>'
                    .'<p>An allocation of revenue, profit, tax and business activity by jurisdiction. The obligation applies only to groups whose consolidated revenue exceeds a very high threshold, so most domestic mid-sized groups are not caught. Indonesian subsidiaries of large multinational groups, however, still need to confirm their position, including any notification requirement.</p>'
                    .'<h2>When you are required to prepare it</h2>'
                    .'<p>The obligation to maintain a Master File and Local File is triggered by a combination of business size and related-party activity. Broadly, check whether:</p>'
                    .'<ul>'
                    .'<li>gross revenue in the previous tax year exceeded the prescribed threshold;</li>'
                    .'<li>the value of related-party transactions, whether tangible goods or services, interest, royalties and other transactions, exceeded set thresholds;</li>'
                    .'<li>you transact with affiliates in jurisdictions whose tax rate is lower than Indonesia\'s.</li>'
                    .'</ul>'
                    .'<p>Meeting any single criterion is enough. Because the thresholds can change, we recommend checking every year against final financial statement figures rather than estimates. Bear in mind, too, that even where documentation is not mandatory, every related-party transaction must still be priced at arm\'s length.</p>'
                    .'<p>On timing, the documents must be in place no later than four months after the end of the tax year, a summary must be attached to the annual corporate income tax return, and the full documents must be handed over at short notice when the DGT asks. Documentation written after a request arrives is almost always weaker.</p>'
                    .'<h2>Building a Local File step by step</h2>'
                    .'<ol>'
                    .'<li><strong>Map related-party transactions.</strong> List every transaction, its value, the counterparty and the contractual basis. Reconcile the list to the general ledger, not to management\'s memory.</li>'
                    .'<li><strong>Interview the process owners.</strong> A functional, asset and risk (FAR) analysis needs the real story: who sets prices, who bears inventory risk, who manages customers.</li>'
                    .'<li><strong>Characterise the entity.</strong> Decide whether your entity is a fully fledged manufacturer, a contract manufacturer, a limited-risk distributor or a service provider. Characterisation drives the level of profit that is appropriate.</li>'
                    .'<li><strong>Select the most appropriate method.</strong> Consider the comparable uncontrolled price (CUP), resale price, cost plus, profit split or transactional net margin method (TNMM), depending on the data available.</li>'
                    .'<li><strong>Run the comparability analysis.</strong> Find relevant independent comparables, document your selection and rejection criteria, and calculate the arm\'s length range.</li>'
                    .'<li><strong>Prepare segmented financials.</strong> If the entity deals with both related and independent parties, separate profit by segment using an allocation basis you can explain.</li>'
                    .'<li><strong>Write a conclusion you can defend.</strong> Connect facts, analysis and numbers in an argument that is consistent with your contracts and day-to-day practice.</li>'
                    .'</ol>'
                    .'<h2>The transactions most often challenged</h2>'
                    .'<h3>Intragroup services and management fees</h3>'
                    .'<p>Auditors will ask whether the services were actually received and whether they delivered a benefit. Prepare concrete evidence: reports, minutes, correspondence and a list of the people involved. A contract alone is not enough.</p>'
                    .'<h3>Royalties and brand use</h3>'
                    .'<p>Royalties paid to a brand owner within the group must be supported by an analysis of who develops and maintains the value of the brand, and of the economic benefit the payer receives.</p>'
                    .'<h3>Shareholder and affiliate loans</h3>'
                    .'<p>Beyond an arm\'s length interest rate, look at debt-to-equity rules, the borrower\'s capacity to repay and whether the loan genuinely behaves like debt rather than disguised equity.</p>'
                    .'<h2>Mistakes that weaken documentation</h2>'
                    .'<ul>'
                    .'<li>Copying last year\'s document without updating the facts and figures.</li>'
                    .'<li>A FAR analysis that contradicts the contracts or actual practice.</li>'
                    .'<li>Comparables that differ in industry, function or scale.</li>'
                    .'<li>No reconciliation between the figures in the document and the financial statements.</li>'
                    .'<li>A pricing policy that is written only after the financial year has closed.</li>'
                    .'</ul>'
                    .'<blockquote>Good transfer pricing documentation does not start with a report. It starts with a pricing policy set before the transactions take place.</blockquote>'
                    .'<p>We regularly meet groups with thick binders that still lose at audit because the contents contradict their own emails and board minutes. Consistency matters more than volume.</p>'
                    .'<h2>Turning documentation into a management tool</h2>'
                    .'<p>Properly prepared documentation pays off beyond compliance. The board gets a clear map of where the group actually earns its profit. The finance team has a pricing policy it can apply every month instead of adjusting at year-end. Investors see risk that has been measured.</p>'
                    .'<p>For mid-sized groups, we recommend a simple annual cycle: review pricing policies at the start of the year, monitor actual margins every quarter, and make adjustments before the books close, not after.</p>'
                    .'<p>This cycle also makes year-end price adjustments easier when actual margins drift outside the arm\'s length range. An adjustment made before the financial statements are final, backed by a written policy and correct invoicing, is far easier to defend than a correction made only after an auditor starts asking. Document every adjustment and how it was calculated.</p>'
                    .'<p>Not sure whether your group needs transfer pricing documentation this year? We can map your obligations and exposure in a single session. <a href="/en/contact">Book a 30-minute consultation</a> with our transfer pricing partner.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Dokumentasi Transfer Pricing Grup Menengah | Saka',
                    'en' => 'Transfer Pricing Documentation for Mid-Sized Groups',
                ],
                'description' => [
                    'id' => 'Kapan grup usaha menengah wajib menyusun Master File dan Local File, apa isinya, dan cara menyusunnya agar tahan uji saat pemeriksaan pajak oleh DJP.',
                    'en' => 'When mid-sized groups in Indonesia must prepare a Master File and Local File, what they must contain, and how to build documentation that stands up at audit.',
                ],
            ],
        ],
    ],
];
