<?php

/*
 * Konten contoh edisi internasional (Saka Tax Advisors LLC, Chicago). Struktur sama dengan ../posts.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    // REPLACE: artikel contoh.
    'categories' => [
        [
            'key' => 'regulasi',
            'name' => ['id' => 'Regulasi', 'en' => 'Regulation'],
            'slug' => ['id' => 'regulasi', 'en' => 'regulation'],
            'description' => [
                'id' => 'Perubahan aturan pajak dan dampaknya bagi operasional Anda, dijelaskan dengan bahasa bisnis.',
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
                'id' => 'Mesin pajak, faktur elektronik, dan otomasi: cara menyiapkan sistem dan tim Anda.',
                'en' => 'Tax engines, e-invoicing and automation: how to prepare your systems and your team.',
            ],
        ],
    ],
    // REPLACE: artikel contoh.
    'posts' => [
        // REPLACE: artikel contoh.
        [
            'category' => 'teknologi',
            'author' => 'Marcus Adeyemi',
            'featured' => true,
            'published_days_ago' => 5,
            'title' => [
                'id' => 'Panduan otomasi pajak untuk perusahaan menengah: apa yang berubah dan cara menyiapkan tim',
                'en' => 'A tax automation guide for mid-sized companies: what has changed and how to prepare your team',
            ],
            'slug' => ['id' => 'panduan-otomasi-pajak-perusahaan-menengah', 'en' => 'tax-automation-guide-for-mid-sized-companies'],
            'excerpt' => [
                'id' => 'Otomasi mengubah cara pajak dihitung, didokumentasikan, dan dilaporkan. Inilah yang perlu disiapkan tim keuangan Anda, dari data master hingga rekonsiliasi bulanan.',
                'en' => 'Automation changes how tax is calculated, documented and filed. Here is what your finance team needs in place, from clean master data to monthly reconciliation.',
            ],
            'body' => [
                'id' => '<p>Pajak penjualan dulu mengikuti tempat perusahaan berkantor. Sejak putusan Mahkamah Agung Amerika Serikat dalam perkara <em>South Dakota v. Wayfair</em> pada 2018, negara bagian dapat mewajibkan penjual memungut pajak semata-mata karena volume penjualannya ke wilayah itu. Di luar negeri, makin banyak otoritas pajak menghendaki data faktur elektronik saat transaksi terjadi, atau tak lama setelahnya. Bagi perusahaan menengah, kebutuhannya jauh lebih besar daripada tabel tarif yang lebih baik.</p>'
                    .'<p>Panduan ini berangkat dari pekerjaan kami mendampingi perusahaan dengan satu hingga lima entitas menjalani peralihan ini. Isinya sengaja praktis: apa yang berubah, di mana risikonya, dan apa yang bisa Anda mulai minggu ini.</p>'
                    .'<h2>Mengapa otomasi lebih dari sekadar perangkat lunak baru</h2>'
                    .'<p>Banyak perusahaan masih mengandalkan alat yang terpisah-pisah: tabel tarif di ERP, folder berisi sertifikat pembebasan, spreadsheet untuk pajak pemakaian, dan login portal untuk setiap negara bagian. Tiap alat menyimpan datanya sendiri, dan ketidakcocokan sering baru muncul saat pemeriksaan.</p>'
                    .'<p>Sistem yang terhubung membalik logika itu. Setiap transaksi diputuskan sekali, dengan satu kumpulan aturan, dan catatan yang sama mengisi faktur, laporan pajak, dan buku besar. Kesalahan menjadi lebih mudah dilihat, tetapi juga lebih cepat menyebar bila data di baliknya keliru.</p>'
                    .'<p>Artinya sederhana: data yang bersih bukan lagi pekerjaan akhir tahun. Itu harus dilakukan setiap bulan.</p>'
                    .'<h2>Lima perubahan yang paling terasa</h2>'
                    .'<h3>1. Lokasi pelanggan menentukan pajaknya</h3>'
                    .'<p>Dalam banyak penjualan, tarif bergantung pada tempat pelanggan menerima barang, sampai tingkat kota atau distrik. Kode pos saja sering tidak cukup. Alamat perlu divalidasi saat pelanggan didaftarkan, bukan saat faktur sudah dipersoalkan.</p>'
                    .'<h3>2. Pajak dihitung saat faktur dibuat</h3>'
                    .'<p>Mesin pajak mengembalikan tarif dan aturannya dalam sepersekian detik, langsung di dalam ERP. Penerbit faktur bervolume tinggi perlu memeriksa apakah kode produk dan kolom pengiriman sudah lengkap, dan mengujinya jauh sebelum go-live.</p>'
                    .'<h3>3. Sertifikat pembebasan butuh sistem</h3>'
                    .'<p>Penjualan tanpa pajak hanya aman bila sertifikat di baliknya aman. Sertifikat bisa kedaluwarsa, berganti nama, atau hanya berlaku di sebagian negara bagian. Berkas yang bisa dicari dengan pengingat perpanjangan mencegah tagihan mendadak bertahun-tahun kemudian.</p>'
                    .'<h3>4. Laporan pajak terisi sebagian secara otomatis</h3>'
                    .'<p>Perangkat pelaporan dapat mengisi laporan pajak penjualan dari data transaksi. Itu menghemat waktu, tetapi laporan pajak hanya sebaik data sumbernya. Tim Anda tetap perlu merekonsiliasinya dengan buku besar sebelum menyetujui.</p>'
                    .'<h3>5. Faktur elektronik di luar negeri</h3>'
                    .'<p>Bila grup Anda punya entitas di Eropa atau Amerika Latin, aturan setempat mungkin mengharuskan faktur elektronik terstruktur, kadang dengan persetujuan otoritas pajak lebih dulu. Tanggal dan formatnya berbeda di tiap negara, jadi periksalah entitas demi entitas dan simpan dalam satu kalender.</p>'
                    .'<h2>Peran dan akses: siapa yang memegang kunci</h2>'
                    .'<p>Mesin pajak, alat pelaporan, dan portal negara bagian semuanya bertindak atas nama perusahaan. Seseorang bisa mendaftarkan entitas, mengubah aturan pajak, mengajukan laporan, atau memindahkan uang. Di perusahaan menengah, sering kali semuanya dipegang satu orang dengan satu kata sandi.</p>'
                    .'<p>Tata kelola yang baik dimulai dari pertanyaan yang mudah terlewat:</p>'
                    .'<ul>'
                    .'<li>Siapa pemilik tiap pendaftaran pajak, dan apa yang terjadi bila orang itu keluar?</li>'
                    .'<li>Siapa yang boleh mengubah aturan pajak, siapa yang menyetujui laporan, dan apakah tugas itu terpisah?</li>'
                    .'<li>Bagaimana akses dicabut ketika seseorang di tim pajak berganti peran?</li>'
                    .'<li>Apakah penasihat luar punya akses terbatas, dan siapa yang meninjaunya secara berkala?</li>'
                    .'</ul>'
                    .'<p>Kami menyarankan matriks peran tertulis, disetujui oleh direktur keuangan, ditinjau setiap kuartal, dan disimpan bersama dokumen pengendalian internal lainnya.</p>'
                    .'<h2>Data master: pekerjaan yang paling diremehkan</h2>'
                    .'<p>Sebagian besar masalah peralihan yang kami tangani tidak berasal dari mesin pajak. Asalnya dari data master ERP: alamat tanpa nomor unit, pelanggan yang ditandai bebas pajak tanpa sertifikat, atau produk yang tidak pernah dipetakan ke kode pajak.</p>'
                    .'<p>Bersihkan dalam tiga lapis:</p>'
                    .'<ol>'
                    .'<li><strong>Pelanggan dan pemasok.</strong> Validasi alamat, pastikan nomor identitas pajak, dan lampirkan sertifikat yang berlaku pada setiap akun bebas pajak.</li>'
                    .'<li><strong>Entitas dan lokasi Anda sendiri.</strong> Pastikan setiap kantor, gudang, dan karyawan jarak jauh tercermin dalam pendaftaran pajak Anda.</li>'
                    .'<li><strong>Produk dan jasa.</strong> Petakan setiap barang ke kode pajak, dan tulis alasan di balik kode yang meragukan.</li>'
                    .'</ol>'
                    .'<p>Bagi perusahaan dengan ribuan pelanggan, ini bisa memakan waktu beberapa minggu. Mulailah dari 20% pelanggan yang menghasilkan sebagian besar pendapatan Anda.</p>'
                    .'<h2>Ritme bulanan baru untuk tim pajak</h2>'
                    .'<p>Otomasi menguntungkan tim yang bekerja teratur setiap minggu, bukan yang berlari di hari terakhir. Ritme yang kami terapkan untuk klien kurang lebih seperti ini:</p>'
                    .'<ol>'
                    .'<li><strong>Minggu pertama:</strong> rekonsiliasi pajak yang dipungut bulan lalu dengan buku besar dan kejar sertifikat yang belum ada.</li>'
                    .'<li><strong>Minggu kedua:</strong> tinjau faktur pembelian untuk pajak yang ditagih keliru atau tidak ditagih, dan hitung pajak pemakaiannya.</li>'
                    .'<li><strong>Minggu ketiga:</strong> siapkan draf laporan pajak, tinjau angka yang terisi otomatis, dan jadwalkan pembayaran.</li>'
                    .'<li><strong>Minggu keempat:</strong> setujui laporan, cocokkan akun pajak, dan dokumentasikan selisih yang masih terbuka.</li>'
                    .'</ol>'
                    .'<p>Hasilnya akhir bulan yang lebih tenang, dengan jejak bukti di balik setiap angka yang bisa Anda tunjukkan saat diminta.</p>'
                    .'<h2>Kesalahan yang sering kami temui</h2>'
                    .'<ul>'
                    .'<li>Mencoba fitur baru untuk pertama kali tepat di hari tenggat lapor.</li>'
                    .'<li>Mengandalkan satu orang yang memahami seluruh proses, tanpa catatan tertulis.</li>'
                    .'<li>Menganggap mesin pajak pasti benar karena mahal.</li>'
                    .'<li>Tidak menyimpan bukti pelaporan dan pembayaran secara terstruktur.</li>'
                    .'<li>Membiarkan selisih kecil menumpuk sampai menjadi selisih besar.</li>'
                    .'</ul>'
                    .'<blockquote>Otomasi tidak membuat kepatuhan lebih sulit. Ia membuat ketidakrapian lebih cepat terlihat.</blockquote>'
                    .'<p>Perusahaan yang sudah disiplin sejak awal biasanya merasa pekerjaannya lebih ringan setelah masa penyesuaian selesai. Yang paling berat adalah perusahaan yang dulu terbiasa menambal selisih di akhir tahun.</p>'
                    .'<h2>Daftar 30 hari untuk direktur keuangan</h2>'
                    .'<p>Bila Anda hanya punya satu bulan untuk memperkuat kesiapan, fokuslah pada lima hal ini:</p>'
                    .'<ul>'
                    .'<li>Tunjuk pemilik proses dan penggantinya, lalu dokumentasikan matriks peran.</li>'
                    .'<li>Bersihkan data master pelanggan dan pemasok terbesar Anda.</li>'
                    .'<li>Daftar setiap negara bagian tempat Anda berjualan dan bandingkan dengan tempat Anda terdaftar.</li>'
                    .'<li>Uji perhitungan pajak dengan sampel transaksi nyata.</li>'
                    .'<li>Latih sedikitnya dua orang untuk setiap proses penting: penagihan, sertifikat, dan laporan pajak.</li>'
                    .'</ul>'
                    .'<p>Tidak ada yang glamor dari semua ini, tetapi justru di sinilah risiko terbesar dikendalikan.</p>'
                    .'<p>Ingin tahu seberapa siap tim Anda sebenarnya? Kami menjalankan diagnosis kesiapan otomasi selama dua minggu, lengkap dengan peta risiko dan rencana kerja. <a href="/id/kontak">Jadwalkan konsultasi 30 menit</a> dengan tim kami.</p>',
                'en' => '<p>Sales tax used to follow the places where a company had an office. Since the US Supreme Court\'s 2018 decision in <em>South Dakota v. Wayfair</em>, states can require a seller to collect tax simply because of how much it sells there. Abroad, more and more tax authorities want electronic invoice data as a sale happens, or soon after. For mid-sized companies, the change goes well beyond a better rate table.</p>'
                    .'<p>This guide draws on our work taking companies with one to five entities through the transition. It is deliberately practical: what has changed, where the risks sit, and what you can start on this week.</p>'
                    .'<h2>Why automation is more than new software</h2>'
                    .'<p>Many companies still juggle separate tools: a rate table in the ERP, a folder of exemption certificates, a spreadsheet for use tax and a portal login for every state. Each tool keeps its own data, and mismatches between them often surface only during an audit.</p>'
                    .'<p>A connected setup reverses that logic. Every transaction is decided once, by one set of rules, and the same record feeds the invoice, the return and the ledger. Errors are easier to see, but they also travel faster when the data behind them is wrong.</p>'
                    .'<p>The implication is simple: clean data is no longer a year-end exercise. It has to happen every month.</p>'
                    .'<h2>Five changes you will feel most</h2>'
                    .'<h3>1. The customer\'s location drives the tax</h3>'
                    .'<p>For many sales, the rate depends on where the customer receives the goods, down to the city or district. A ZIP code alone is often not enough. Addresses need to be validated when a customer is set up, not when an invoice is already in dispute.</p>'
                    .'<h3>2. Tax is calculated as the invoice is created</h3>'
                    .'<p>A tax engine returns the rate and the rule in a fraction of a second, inside your ERP. High-volume issuers need to check that product codes and ship-to fields are complete, and test them well before go-live.</p>'
                    .'<h3>3. Exemption certificates need a system</h3>'
                    .'<p>A tax-free sale is only as safe as the certificate behind it. Certificates expire, change names or cover only some states. A searchable file with renewal reminders prevents a surprise bill years later.</p>'
                    .'<h3>4. Partly pre-filled returns</h3>'
                    .'<p>Filing tools can populate sales tax returns from transaction data. That saves time, but a return is only as good as its source data. Your team still needs to reconcile it against the general ledger before signing off.</p>'
                    .'<h3>5. E-invoicing abroad</h3>'
                    .'<p>If your group has entities in Europe or Latin America, local rules may require structured electronic invoices, sometimes cleared by the tax authority first. Dates and formats differ by country, so check entity by entity and keep the answers in one calendar.</p>'
                    .'<h2>Roles and access: who holds the keys</h2>'
                    .'<p>Tax engines, filing tools and state portals all act on the company\'s behalf. Someone can register an entity, change a tax rule, submit a return or move money. In a mid-sized company, that is often one person with one password.</p>'
                    .'<p>Good governance starts with questions that are easy to miss:</p>'
                    .'<ul>'
                    .'<li>Who owns each tax registration, and what happens if that person leaves?</li>'
                    .'<li>Who may change tax rules, who may approve returns, and are those duties kept separate?</li>'
                    .'<li>How is access revoked when someone in the tax team changes role?</li>'
                    .'<li>Do outside advisors have limited access, and who reviews it regularly?</li>'
                    .'</ul>'
                    .'<p>We recommend a written role matrix, approved by the CFO, reviewed every quarter and kept alongside your other internal control documents.</p>'
                    .'<h2>Master data: the most underestimated workstream</h2>'
                    .'<p>Most of the transition problems we handle do not originate in the tax engine. They start in ERP master data: addresses without a suite number, customers marked exempt with no certificate, or products that were never mapped to a tax code.</p>'
                    .'<p>Clean up in three layers:</p>'
                    .'<ol>'
                    .'<li><strong>Customers and suppliers.</strong> Validate addresses, confirm tax IDs and attach a current certificate to every exempt account.</li>'
                    .'<li><strong>Your own entities and locations.</strong> Make sure every office, warehouse and remote employee is reflected in your tax registrations.</li>'
                    .'<li><strong>Products and services.</strong> Map every item to a tax code, and write down the reasoning behind the doubtful ones.</li>'
                    .'</ol>'
                    .'<p>For a company with thousands of customers, this can take several weeks. Start with the 20% of customers that generate most of your revenue.</p>'
                    .'<h2>A new monthly rhythm for the tax team</h2>'
                    .'<p>Automation rewards teams that work steadily each week rather than sprinting on the last day. The rhythm we put in place for clients looks like this:</p>'
                    .'<ol>'
                    .'<li><strong>Week one:</strong> reconcile last month\'s tax collected to the ledger and chase any missing certificates.</li>'
                    .'<li><strong>Week two:</strong> review purchase invoices for tax charged in error or not charged at all, and accrue use tax.</li>'
                    .'<li><strong>Week three:</strong> prepare draft returns, review the pre-filled figures and schedule the payments.</li>'
                    .'<li><strong>Week four:</strong> approve the returns, reconcile the tax accounts and document any open differences.</li>'
                    .'</ol>'
                    .'<p>The result is a calmer month-end, with every figure backed by a trail you can produce when asked.</p>'
                    .'<h2>Common mistakes we see</h2>'
                    .'<ul>'
                    .'<li>Trying a new feature for the first time on the filing deadline.</li>'
                    .'<li>Relying on one person who understands the whole process, with nothing written down.</li>'
                    .'<li>Assuming the tax engine must be right because it was expensive.</li>'
                    .'<li>Failing to keep filing and payment confirmations in a structured way.</li>'
                    .'<li>Letting small differences pile up until they become large ones.</li>'
                    .'</ul>'
                    .'<blockquote>Automation does not make compliance harder. It makes untidiness visible sooner.</blockquote>'
                    .'<p>Companies that were already disciplined usually find the work lighter once the adjustment period is over. The hardest hit are those that used to patch over differences at year-end.</p>'
                    .'<h2>A 30-day checklist for finance directors</h2>'
                    .'<p>If you only have a month to strengthen your readiness, focus on these five things:</p>'
                    .'<ul>'
                    .'<li>Appoint a process owner and a back-up, then document the role matrix.</li>'
                    .'<li>Clean the master data for your largest customers and suppliers.</li>'
                    .'<li>List every state you sell into and compare it with where you are registered.</li>'
                    .'<li>Test the tax calculation on real transaction samples.</li>'
                    .'<li>Train at least two people on every critical process: invoicing, certificates and returns.</li>'
                    .'</ul>'
                    .'<p>None of this is glamorous, but this is exactly where the biggest risks are brought under control.</p>'
                    .'<p>Want to know how ready your team really is? We run a two-week automation readiness diagnostic, complete with a risk map and a work plan. <a href="/contact">Book a 30-minute consultation</a> with our team.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Panduan Otomasi Pajak Perusahaan Menengah | Saka',
                    'en' => 'Tax Automation Guide for Mid-Sized Companies | Saka',
                ],
                'description' => [
                    'id' => 'Apa yang diubah otomasi pajak bagi perusahaan menengah dan cara menyiapkan tim: akses, data master, ritme bulanan, dan daftar periksa 30 hari.',
                    'en' => 'What tax automation changes for mid-sized companies and how to prepare your team: access rights, master data, a monthly rhythm and a 30-day checklist.',
                ],
            ],
        ],
        // REPLACE: artikel contoh.
        [
            'category' => 'regulasi',
            'author' => 'Thomas Brannigan',
            'featured' => false,
            'published_days_ago' => 19,
            'title' => [
                'id' => 'Menerima surat dari IRS? Tujuh langkah tenang agar tidak berujung pemeriksaan',
                'en' => 'Received an IRS notice? Seven calm steps to keep it from becoming a tax audit',
            ],
            'slug' => ['id' => 'menerima-surat-irs-tujuh-langkah-tenang', 'en' => 'received-an-irs-notice-seven-calm-steps'],
            'excerpt' => [
                'id' => 'Sebagian besar surat IRS bukan pemeriksaan, tetapi cara Anda menanggapi ikut menentukan apakah persoalan ditutup atau membesar. Tujuh langkah praktis dari mantan pemeriksa IRS.',
                'en' => 'Most IRS notices are not audits, but how you respond helps decide whether the matter closes or grows. Seven practical steps from a former IRS revenue agent.',
            ],
            'body' => [
                'id' => '<p>Amplop dari Internal Revenue Service bisa merusak pagi seorang direktur keuangan. Banyak yang mengartikannya sebagai tanda bahwa pemeriksaan pajak sudah dimulai. Biasanya tidak. Sebagian besar surat hanya membahas satu persoalan spesifik: angka yang tidak cocok, pembayaran yang tidak tercatat, formulir yang hilang. Meski begitu, jawaban yang tergesa-gesa, tidak lengkap, atau defensif bisa mengubah pertanyaan kecil menjadi persoalan yang lebih besar.</p>'
                    .'<p>Sebelum ikut mendirikan Saka, saya bekerja sembilan tahun sebagai pemeriksa pajak di IRS. Dari sisi meja itu, polanya selalu berulang: perusahaan yang menjawab dengan data rapi dan penjelasan singkat yang jelas jarang berlanjut lebih jauh. Beginilah cara kami membantu klien sampai ke titik itu.</p>'
                    .'<h2>Apa sebenarnya surat IRS itu</h2>'
                    .'<p>IRS mengirim surat ketika laporan pajak, pembayaran, atau dokumen pihak ketiga tidak cocok dengan catatannya, atau ketika mereka membutuhkan informasi lebih lanjut. Setiap surat punya nomor, tercetak di salah satu sudutnya, yang menunjukkan jenis persoalannya.</p>'
                    .'<p>Surat biasa bukan pemeriksaan. Pemeriksaan dimulai dengan surat yang menyatakan laporan pajak Anda telah dipilih untuk diperiksa. Untuk surat biasa, hasilnya umumnya salah satu dari empat hal berikut:</p>'
                    .'<ul>'
                    .'<li>penjelasan Anda diterima dan persoalan ditutup;</li>'
                    .'<li>Anda setuju, lalu membayar atau membetulkan laporan pajaknya;</li>'
                    .'<li>IRS menagih jumlah yang diusulkannya, dan Anda perlu menempuh hak banding;</li>'
                    .'<li>persoalan tidak terselesaikan dan dilanjutkan untuk ditelaah lebih jauh.</li>'
                    .'</ul>'
                    .'<p>Tujuan Anda jelas: berakhir di salah satu dari dua hasil pertama, dengan biaya serendah mungkin.</p>'
                    .'<h2>Pemicu yang paling sering kami lihat</h2>'
                    .'<ul>'
                    .'<li>Pendapatan di laporan pajak yang tidak cocok dengan formulir yang dilaporkan pelanggan atau bank.</li>'
                    .'<li>Laporan pajak gaji yang tidak sejalan dengan formulir upah tahunan.</li>'
                    .'<li>Pembayaran yang dicatat pada tahun, kuartal, atau jenis pajak yang salah.</li>'
                    .'<li>Formulir yang hilang atau terlambat untuk pemilik dan afiliasi asing.</li>'
                    .'<li>Kredit atau kerugian yang diklaim tanpa lampiran pendukungnya.</li>'
                    .'<li>Nomor identitas pajak yang tidak cocok di formulir yang Anda kirim ke pemasok.</li>'
                    .'</ul>'
                    .'<p>Sebagian besar pencocokan ini dilakukan komputer. Satu perbedaan sudah cukup untuk menerbitkan surat, meskipun pajak Anda benar, dan justru karena itu jawaban yang rapi sangat ampuh.</p>'
                    .'<h2>Tujuh langkah untuk menanggapi</h2>'
                    .'<h3>1. Catat tanggal dan tenggat di hari pertama</h3>'
                    .'<p>Catat tanggal surat dan tenggat tanggapan yang tercetak di dalamnya, sering kali 30 hari. Bila Anda butuh waktu lebih, mintalah sebelum tenggat lewat dan catat jawabannya. Perlu diingat bahwa sebagian tenggat ditetapkan undang-undang dan tidak bisa diperpanjang, termasuk waktu untuk mengajukan petisi ke US Tax Court. Diam adalah pilihan terburuk.</p>'
                    .'<h3>2. Pahami persis apa yang ditanyakan</h3>'
                    .'<p>Baca surat itu baris demi baris. Pastikan nama perusahaan, jenis pajak, dan periodenya. Pastikan pula surat itu asli: gunakan detail kontak di situs web IRS, bukan tautan dalam pesan yang mencurigakan.</p>'
                    .'<h3>3. Rekonsiliasi sebelum menjelaskan</h3>'
                    .'<p>Susun rekonsiliasi antara angka IRS dan pembukuan Anda. Untuk selisih pendapatan, misalnya, uraikan perbedaannya menjadi uang muka, retur, beda waktu pengakuan, dan jumlah yang dilaporkan dengan nomor identitas pajak yang salah. Angka yang bisa ditelusuri jauh lebih meyakinkan daripada narasi panjang.</p>'
                    .'<h3>4. Kumpulkan hanya bukti yang relevan</h3>'
                    .'<p>Lampirkan laporan pajak, faktur, rekening koran, atau bukti pembayaran yang langsung menjawab pertanyaannya. Mengirim seluruh arsip hanya mengundang pertanyaan baru dan memperlambat semuanya.</p>'
                    .'<h3>5. Tentukan posisi untuk setiap poin</h3>'
                    .'<p>Untuk setiap poin, putuskan apakah Anda setuju, setuju sebagian, atau tidak setuju. Poin yang benar sebaiknya diselesaikan dengan pembayaran atau pembetulan. Poin yang salah perlu dijawab dengan dasar hukum dan bukti pendukung.</p>'
                    .'<h3>6. Jawab secara tertulis, lewat jalur yang benar</h3>'
                    .'<p>Kirim tanggapan ringkas, tersusun poin demi poin dan ditandatangani orang yang berwenang, ke alamat, faks, atau portal yang disebut dalam surat. Bila ada yang menelepon IRS, catat tanggal, nama, dan nomor petugasnya, serta apa yang disepakati.</p>'
                    .'<h3>7. Dokumentasikan semuanya dan tindak lanjuti</h3>'
                    .'<p>Simpan seluruh korespondensi, bukti pengiriman, dan catatan telepon dalam satu berkas. Bila tidak ada kabar, tanyakan statusnya, karena jawaban bisa memakan waktu berbulan-bulan. Lalu cari akar masalahnya agar pertanyaan yang sama tidak datang lagi tahun depan.</p>'
                    .'<h2>Siapa yang perlu dilibatkan</h2>'
                    .'<p>Surat jarang bisa dijawab tim pajak sendirian. Data yang diminta biasanya tersebar di beberapa bagian, masing-masing dengan tenggatnya sendiri. Bentuk tim kecil dengan peran yang jelas:</p>'
                    .'<ul>'
                    .'<li><strong>Direktur keuangan</strong>, yang memutuskan posisi untuk tiap poin dan menandatangani tanggapan.</li>'
                    .'<li><strong>Tax manager</strong>, yang mengoordinasi, menyusun rekonsiliasi, dan menjadi satu-satunya titik kontak dengan IRS.</li>'
                    .'<li><strong>Akuntansi, penggajian, atau pengadaan</strong>, yang menyediakan data sumber dan dokumen untuk tiap poin.</li>'
                    .'<li><strong>Perwakilan yang berwenang</strong>, seperti CPA, enrolled agent, atau pengacara dengan surat kuasa, untuk menguji argumen, terutama bila nilainya material.</li>'
                    .'</ul>'
                    .'<p>Satu titik kontak mencegah penjelasan yang saling bertentangan, masalah yang paling sering membuat proses berlarut-larut.</p>'
                    .'<h2>Kapan membetulkan laporan pajak masuk akal</h2>'
                    .'<p>Membetulkan laporan pajak bukan pengakuan kalah. Itu keputusan bisnis. Membetulkan kesalahan sejak awal umumnya menekan bunga dan bisa mengurangi atau menghindari denda, terutama bila dilakukan sebelum IRS menghubungi Anda tentang pemeriksaan. Bila surat hanya mengusulkan perubahan yang Anda setujui, menandatangani dan mengembalikannya mungkin sudah cukup.</p>'
                    .'<p>Pertimbangkan pembetulan bila:</p>'
                    .'<ul>'
                    .'<li>poinnya didukung data yang jelas dan Anda tidak punya bukti sebaliknya;</li>'
                    .'<li>pajak yang dipersoalkan kecil dibanding waktu dan risiko sengketa;</li>'
                    .'<li>kesalahan yang sama juga memengaruhi tahun lain atau laporan pajak negara bagian.</li>'
                    .'</ul>'
                    .'<p>Sebaliknya, jangan membetulkan hanya supaya persoalan cepat hilang bila posisi Anda kuat. Pembetulan yang tidak perlu bisa menjadi preseden untuk tahun-tahun berikutnya.</p>'
                    .'<h2>Yang sebaiknya tidak dilakukan</h2>'
                    .'<ul>'
                    .'<li>Mengabaikan surat, atau menunggu sampai tenggat hampir habis.</li>'
                    .'<li>Menjawab dengan defensif atau menyalahkan perangkat lunak.</li>'
                    .'<li>Memberi penjelasan lewat telepon yang berbeda dari jawaban tertulis.</li>'
                    .'<li>Menyerahkan dokumen yang tidak diminta dan belum diperiksa.</li>'
                    .'<li>Menyerahkan seluruh urusan kepada staf junior tanpa pengawasan.</li>'
                    .'</ul>'
                    .'<blockquote>Dari kursi pemeriksa, tanggapan yang rapi dan konsisten menandakan perusahaan punya pengendalian yang baik. Sinyal itu sering lebih penting daripada besarnya angka.</blockquote>'
                    .'<h2>Setelah surat ditutup</h2>'
                    .'<p>Menutup surat adalah kesempatan memperbaiki proses di baliknya. Kami biasanya mengakhiri setiap pendampingan dengan tiga hal: catatan akar masalah, perbaikan rekonsiliasi bulanan, dan daftar risiko serupa di jenis pajak lain. Perusahaan yang melakukannya jarang menerima pertanyaan yang sama dua kali.</p>'
                    .'<p>Bila persoalannya tetap berlanjut ke pemeriksaan, pekerjaan Anda tidak sia-sia. Rekonsiliasi, bukti, dan posisi untuk tiap poin menjadi fondasi pembelaan Anda selama pemeriksaan, banding, dan, bila perlu, di pengadilan.</p>'
                    .'<p>Baru menerima surat dari IRS? Hubungi kami. Dalam satu hari kerja, salah satu partner kami akan memberi pandangan awal tentang risiko dan langkah yang perlu diambil. <a href="/id/kontak">Jadwalkan konsultasi 30 menit</a>.</p>',
                'en' => '<p>An envelope from the Internal Revenue Service can ruin a finance director\'s morning. Many read it as a sign that a tax audit has already begun. Usually it has not. Most notices deal with one specific issue: a figure that does not match, a payment that was not recorded, a form that is missing. Even so, a rushed, incomplete or defensive reply can turn a small question into a larger one.</p>'
                    .'<p>Before co-founding Saka, I spent nine years as an IRS revenue agent. From that side of the table, the same pattern repeated itself: companies that replied with clean data and a short, clear explanation rarely went any further. This is how we help clients get there.</p>'
                    .'<h2>What an IRS notice actually is</h2>'
                    .'<p>The IRS sends a notice when a return, a payment or a third-party form does not agree with its records, or when it needs more information. Every notice carries a number, printed in one of its corners, that tells you what kind of issue it is.</p>'
                    .'<p>A routine notice is not an audit. An audit starts with a letter saying that your return has been selected for examination. With a routine notice, the outcome is usually one of four things:</p>'
                    .'<ul>'
                    .'<li>your explanation is accepted and the matter is closed;</li>'
                    .'<li>you agree, and pay or correct the return;</li>'
                    .'<li>the IRS bills the amount it proposed, and you need to use your appeal rights;</li>'
                    .'<li>the issue stays unresolved and is passed on for a closer look.</li>'
                    .'</ul>'
                    .'<p>Your objective is clear: land in one of the first two outcomes, at the lowest possible cost.</p>'
                    .'<h2>The triggers we see most often</h2>'
                    .'<ul>'
                    .'<li>Income on the return that does not match the forms filed by customers or banks.</li>'
                    .'<li>Payroll tax returns that do not agree with annual wage statements.</li>'
                    .'<li>Payments posted to the wrong year, quarter or type of tax.</li>'
                    .'<li>Missing or late information forms for foreign owners and affiliates.</li>'
                    .'<li>Credits or losses claimed without the supporting schedule.</li>'
                    .'<li>Taxpayer ID numbers that do not match on the forms you issue to vendors.</li>'
                    .'</ul>'
                    .'<p>Much of this matching is done by computer. A difference is enough to produce a letter, even when your tax is right, which is exactly why a tidy answer works so well.</p>'
                    .'<h2>Seven steps to respond</h2>'
                    .'<h3>1. Log the dates and the deadline on day one</h3>'
                    .'<p>Note the date of the notice and the response deadline printed on it, often 30 days. If you need more time, ask before the deadline passes and record the answer. Be aware that some deadlines are set by law and cannot be extended, including the time to petition the US Tax Court. Silence is the worst option.</p>'
                    .'<h3>2. Understand exactly what is being asked</h3>'
                    .'<p>Read the notice line by line. Confirm the company name, the type of tax and the period. Check that it is genuine too: use the contact details on the IRS website, not a link in a suspicious message.</p>'
                    .'<h3>3. Reconcile before you explain</h3>'
                    .'<p>Build a reconciliation between the IRS figure and your books. For an income gap, for example, break the difference down into customer deposits, returns, timing differences and amounts reported under the wrong taxpayer ID. Figures that can be traced are far more persuasive than long narratives.</p>'
                    .'<h3>4. Gather only the evidence that matters</h3>'
                    .'<p>Attach the returns, invoices, bank statements or payment confirmations that answer the question directly. Sending your entire archive only invites new questions and slows everything down.</p>'
                    .'<h3>5. Take a position on each item</h3>'
                    .'<p>For every item, decide whether you agree, partly agree or disagree. Items that are correct are best resolved by paying or correcting. Items that are wrong should be answered with the legal basis and supporting evidence.</p>'
                    .'<h3>6. Reply in writing, through the right channel</h3>'
                    .'<p>Send a concise response, structured item by item and signed by an authorized person, to the address, fax number or portal named in the notice. If someone calls the IRS, note the date, the agent\'s name and ID number, and what was agreed.</p>'
                    .'<h3>7. Document everything and follow up</h3>'
                    .'<p>Keep all correspondence, proof of delivery and call notes in a single file. If you hear nothing, follow up on the status, because replies can take months. Then find the root cause so that the same question does not come back next year.</p>'
                    .'<h2>Who should be involved</h2>'
                    .'<p>A notice can rarely be answered by the tax team alone. The data requested is usually spread across several functions, each with its own deadlines. Form a small team with clear roles:</p>'
                    .'<ul>'
                    .'<li><strong>The finance director</strong>, who decides the position on each item and signs the response.</li>'
                    .'<li><strong>The tax manager</strong>, who coordinates, builds the reconciliations and acts as the single point of contact with the IRS.</li>'
                    .'<li><strong>Accounting, payroll or procurement</strong>, who supply the source data and documents for each item.</li>'
                    .'<li><strong>An authorized representative</strong>, such as a CPA, enrolled agent or attorney with a power of attorney, to stress-test the arguments, especially where the amounts are material.</li>'
                    .'</ul>'
                    .'<p>A single point of contact prevents contradictory explanations, the problem that most often drags the process out.</p>'
                    .'<h2>When correcting the return makes sense</h2>'
                    .'<p>Correcting a return is not an admission of defeat. It is a business decision. Fixing an error early generally limits interest and can reduce or avoid penalties, above all when it happens before the IRS contacts you about an audit. If the notice only proposes a change you agree with, signing and returning it may be all you need to do.</p>'
                    .'<p>Consider a correction when:</p>'
                    .'<ul>'
                    .'<li>the item is supported by clear data and you have no evidence to the contrary;</li>'
                    .'<li>the tax at stake is small compared with the time and risk of a dispute;</li>'
                    .'<li>the same error also affects other years or your state returns.</li>'
                    .'</ul>'
                    .'<p>On the other hand, do not amend simply to make the matter go away if your position is strong. An unnecessary amendment can set a precedent for the years that follow.</p>'
                    .'<h2>What not to do</h2>'
                    .'<ul>'
                    .'<li>Ignore the letter, or wait until the deadline is almost up.</li>'
                    .'<li>Reply defensively or blame the software.</li>'
                    .'<li>Give an explanation by phone that differs from your written response.</li>'
                    .'<li>Hand over documents that were not requested and have not been reviewed.</li>'
                    .'<li>Leave the whole matter to junior staff without supervision.</li>'
                    .'</ul>'
                    .'<blockquote>From an examiner\'s seat, a tidy and consistent response signals that a company has good controls. That signal often matters more than the size of the numbers.</blockquote>'
                    .'<h2>After the notice is closed</h2>'
                    .'<p>Closing a notice is a chance to fix the underlying process. We usually end every engagement with three things: a root-cause note, improvements to the monthly reconciliation, and a list of similar risks across other taxes. Companies that do this rarely receive the same question twice.</p>'
                    .'<p>If the matter does move to an audit, the work you have done is not wasted. Your reconciliations, evidence and position on each item become the foundation of your defense through the audit, the appeal and, if needed, court.</p>'
                    .'<p>Just received an IRS notice? Get in touch. Within one business day, one of our partners will give you an initial view of the risk and the steps to take. <a href="/contact">Book a 30-minute consultation</a>.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Menerima Surat IRS? Tujuh Langkah Menanggapi | Saka',
                    'en' => 'Received an IRS Notice? Seven Steps to Respond | Saka',
                ],
                'description' => [
                    'id' => 'Sebagian besar surat IRS bukan pemeriksaan. Tujuh langkah praktis dari mantan pemeriksa agar jawaban Anda menutup persoalan, bukan membukanya.',
                    'en' => 'Most IRS notices are not audits. Seven practical steps from a former revenue agent to make sure your response closes the matter rather than opening an audit.',
                ],
            ],
        ],
        // REPLACE: artikel contoh.
        [
            'category' => 'strategi',
            'author' => 'Anita Raghavan',
            'featured' => false,
            'published_days_ago' => 40,
            'title' => [
                'id' => 'Dokumentasi transfer pricing untuk grup menengah: kapan diperlukan dan cara menyiapkannya',
                'en' => 'Transfer pricing documentation for mid-sized groups: when you need it and how to prepare it',
            ],
            'slug' => [
                'id' => 'dokumentasi-transfer-pricing-grup-usaha-menengah',
                'en' => 'transfer-pricing-documentation-mid-sized-groups',
            ],
            'excerpt' => [
                'id' => 'Grup menengah makin sering diminta menunjukkan Master File dan local file. Pelajari pemicunya, apa isinya, dan cara menyiapkannya secara efisien.',
                'en' => 'Mid-sized groups are increasingly asked to produce a Master File and local files. Learn what triggers the need, what they must contain and how to prepare them efficiently.',
            ],
            'body' => [
                'id' => '<p>Transfer pricing dulu dianggap urusan perusahaan multinasional besar. Kenyataannya, banyak grup milik keluarga dengan pabrik di satu negara dan distributor atau perusahaan jasa di negara lain sudah masuk radar. Setiap penjualan barang antar-entitas, setiap biaya manajemen, sewa aset, atau pinjaman pemegang saham memuat harga yang ditetapkan seseorang. Otoritas pajak di kedua sisi berhak menguji apakah harga itu wajar.</p>'
                    .'<p>Dokumentasi transfer pricing adalah cara Anda menunjukkan bahwa harga tersebut mengikuti <em>arm\'s length principle</em>, yaitu prinsip kewajaran seperti antara pihak independen. Tanpa dokumen yang memadai, pemeriksa dapat menetapkan harga berdasarkan analisisnya sendiri, dan Anda yang harus membuktikan bahwa analisis itu keliru.</p>'
                    .'<h2>Mengapa grup menengah tidak bisa lagi menunggu</h2>'
                    .'<p>Ada tiga alasan. Pertama, transaksi afiliasi kini lebih mudah dilihat, lewat formulir yang dilampirkan pada laporan pajak dan pertukaran informasi antarnegara. Kedua, koreksi transfer pricing cenderung bernilai besar karena langsung menambah penghasilan kena pajak, dan laba yang sama bisa dipajaki dua kali bila negara lain tidak setuju. Ketiga, investor dan pemberi pinjaman makin sering meminta bukti bahwa kebijakan harga antarperusahaan bisa dipertahankan.</p>'
                    .'<p>Bagi grup yang bersiap menerima investor, dokumentasi yang kuat juga mempercepat due diligence dan mengurangi potongan valuasi yang biasanya muncul akibat risiko pajak yang tidak terukur.</p>'
                    .'<h2>Tiga tingkat dokumentasi</h2>'
                    .'<p>Banyak negara mengikuti pendekatan tiga tingkat dari standar OECD/G20 BEPS Action 13. Amerika Serikat memakai aturan dokumentasinya sendiri, yang mencakup sebagian besar hal yang sama.</p>'
                    .'<h3>Master File</h3>'
                    .'<p>Gambaran grup secara keseluruhan: struktur kepemilikan, kegiatan usaha, aset tidak berwujud, pendanaan antarperusahaan, laporan keuangan konsolidasi, dan kebijakan transfer pricing grup.</p>'
                    .'<h3>Local file</h3>'
                    .'<p>Fokus pada satu entitas: profil usaha, rincian transaksi afiliasi, analisis fungsi, aset, dan risiko, pilihan metode, pembanding, dan kesimpulan kewajarannya. Inilah dokumen yang paling sering diuji pemeriksa.</p>'
                    .'<h3>Country-by-Country Report (CbCR)</h3>'
                    .'<p>Alokasi pendapatan, laba, pajak, dan kegiatan usaha per yurisdiksi. Kewajibannya hanya berlaku bagi grup dengan pendapatan konsolidasi di atas ambang yang sangat tinggi, sehingga sebagian besar grup menengah tidak terkena. Namun, anak usaha dari grup multinasional besar tetap perlu memastikan posisinya, termasuk kewajiban pemberitahuan di negara setempat.</p>'
                    .'<h2>Kapan Anda memerlukannya</h2>'
                    .'<p>Jawabannya bergantung pada tempat entitas Anda berada. Secara umum, periksa apakah:</p>'
                    .'<ul>'
                    .'<li>pendapatan atau total aset suatu entitas, atau seluruh grup, melampaui ambang batas setempat;</li>'
                    .'<li>nilai transaksi afiliasi, baik barang, jasa, bunga, royalti, maupun transaksi lain, melampaui batas tertentu;</li>'
                    .'<li>Anda bertransaksi dengan afiliasi di yurisdiksi bertarif rendah, yang sering mendapat perhatian khusus.</li>'
                    .'</ul>'
                    .'<p>Di banyak negara, memenuhi satu kriteria saja sudah cukup. Karena ambang batas bisa berubah, kami menyarankan memeriksanya setiap tahun dengan angka final, bukan perkiraan. Ingat pula bahwa sekalipun dokumentasi tidak wajib, setiap transaksi afiliasi tetap harus wajar.</p>'
                    .'<p>Soal waktu, di Amerika Serikat dokumentasi harus sudah ada saat laporan pajak diajukan agar melindungi dari denda, dan harus diserahkan dalam 30 hari sejak IRS memintanya. Negara lain menetapkan tanggalnya sendiri. Dokumentasi yang ditulis setelah permintaan datang hampir selalu lebih lemah.</p>'
                    .'<h2>Menyusun local file langkah demi langkah</h2>'
                    .'<ol>'
                    .'<li><strong>Petakan transaksi afiliasi.</strong> Daftar setiap transaksi, nilainya, lawan transaksi, dan dasar perjanjiannya. Cocokkan daftar itu dengan buku besar, bukan dengan ingatan manajemen.</li>'
                    .'<li><strong>Wawancarai pemilik proses.</strong> Analisis fungsi, aset, dan risiko (FAR) membutuhkan cerita nyata: siapa yang menetapkan harga, siapa yang menanggung risiko persediaan, siapa yang mengelola pelanggan.</li>'
                    .'<li><strong>Tentukan karakter entitas.</strong> Putuskan apakah entitas Anda produsen penuh, produsen kontrak, distributor berisiko terbatas, atau penyedia jasa. Karakterisasi menentukan tingkat laba yang pantas.</li>'
                    .'<li><strong>Pilih metode yang paling sesuai.</strong> Pertimbangkan perbandingan harga, harga jual kembali, biaya-plus, pembagian laba, atau metode berbasis margin laba, bergantung pada data yang tersedia dan aturan setempat.</li>'
                    .'<li><strong>Jalankan analisis kesebandingan.</strong> Cari pembanding independen yang relevan, dokumentasikan kriteria pemilihan dan penolakannya, lalu hitung rentang wajarnya.</li>'
                    .'<li><strong>Siapkan laporan keuangan tersegmentasi.</strong> Bila entitas bertransaksi dengan pihak afiliasi dan independen, pisahkan laba per segmen dengan dasar alokasi yang bisa Anda jelaskan.</li>'
                    .'<li><strong>Tulis kesimpulan yang bisa dipertahankan.</strong> Hubungkan fakta, analisis, dan angka dalam argumen yang konsisten dengan kontrak dan praktik sehari-hari.</li>'
                    .'</ol>'
                    .'<h2>Transaksi yang paling sering dipersoalkan</h2>'
                    .'<h3>Jasa antarperusahaan dan biaya manajemen</h3>'
                    .'<p>Pemeriksa akan bertanya apakah jasanya benar-benar diterima dan apakah memberi manfaat. Siapkan bukti konkret: laporan, notulen, korespondensi, dan daftar orang yang terlibat. Kontrak saja tidak cukup.</p>'
                    .'<h3>Royalti dan penggunaan merek</h3>'
                    .'<p>Royalti yang dibayar ke pemilik merek di dalam grup harus didukung analisis tentang siapa yang membangun dan menjaga nilai merek, serta manfaat ekonomi yang diterima pembayarnya.</p>'
                    .'<h3>Pinjaman pemegang saham dan afiliasi</h3>'
                    .'<p>Selain tingkat bunga yang wajar, perhatikan aturan yang membatasi pengurangan bunga, kemampuan peminjam untuk membayar kembali, dan apakah pinjaman itu benar-benar berperilaku sebagai utang, bukan modal terselubung.</p>'
                    .'<h2>Kesalahan yang melemahkan dokumentasi</h2>'
                    .'<ul>'
                    .'<li>Menyalin dokumen tahun lalu tanpa memperbarui fakta dan angkanya.</li>'
                    .'<li>Analisis FAR yang bertentangan dengan kontrak atau praktik sebenarnya.</li>'
                    .'<li>Pembanding yang berbeda industri, fungsi, atau skala.</li>'
                    .'<li>Tidak ada rekonsiliasi antara angka di dokumen dan laporan keuangan.</li>'
                    .'<li>Kebijakan harga yang baru ditulis setelah tahun buku ditutup.</li>'
                    .'</ul>'
                    .'<blockquote>Dokumentasi transfer pricing yang baik tidak dimulai dari laporan. Ia dimulai dari kebijakan harga yang ditetapkan sebelum transaksi terjadi.</blockquote>'
                    .'<p>Kami sering bertemu grup dengan berkas tebal yang tetap kalah dalam pemeriksaan karena isinya bertentangan dengan email dan notulen rapat mereka sendiri. Konsistensi lebih penting daripada ketebalan.</p>'
                    .'<h2>Menjadikan dokumentasi alat manajemen</h2>'
                    .'<p>Dokumentasi yang disusun dengan benar memberi manfaat di luar kepatuhan. Dewan direksi mendapat peta yang jelas tentang di mana grup sebenarnya menghasilkan laba. Tim keuangan punya kebijakan harga yang bisa diterapkan setiap bulan, bukan disesuaikan di akhir tahun. Investor melihat risiko yang sudah diukur.</p>'
                    .'<p>Untuk grup menengah, kami menyarankan siklus tahunan yang sederhana: tinjau kebijakan harga di awal tahun, pantau margin aktual setiap kuartal, dan lakukan penyesuaian sebelum buku ditutup, bukan sesudahnya.</p>'
                    .'<p>Siklus ini juga memudahkan penyesuaian akhir tahun ketika margin aktual keluar dari rentang wajar. Penyesuaian yang dibuat sebelum laporan keuangan final, dengan kebijakan tertulis dan penagihan yang benar, jauh lebih mudah dipertahankan daripada koreksi yang baru dibuat setelah pemeriksa bertanya. Dokumentasikan setiap penyesuaian dan cara menghitungnya, dan periksa dampaknya pada nilai pabean barang impor.</p>'
                    .'<p>Belum yakin apakah grup Anda memerlukan dokumentasi transfer pricing tahun ini? Kami bisa memetakan kewajiban dan eksposur Anda dalam satu sesi. <a href="/id/kontak">Jadwalkan konsultasi 30 menit</a> dengan partner transfer pricing kami.</p>',
                'en' => '<p>Transfer pricing used to be seen as a concern for large multinationals. In practice, many family-owned groups with a factory in one country and a distributor or service company in another are already on the radar. Every sale of goods between entities, every management fee, asset lease or shareholder loan involves a price that someone has set. The tax authorities on both sides are entitled to test whether that price is fair.</p>'
                    .'<p>Transfer pricing documentation is how you show that those prices follow the <em>arm\'s length principle</em>. Without adequate documents, an examiner can set a price based on their own analysis, and the burden of disproving it falls on you.</p>'
                    .'<h2>Why mid-sized groups can no longer wait</h2>'
                    .'<p>There are three reasons. First, related-party transactions are now easier to see, through the forms attached to tax returns and the exchange of information between countries. Second, transfer pricing adjustments tend to be high-value disputes because they add directly to taxable income, and the same profit can be taxed twice if the other country does not agree. Third, investors and lenders increasingly ask for evidence that intercompany pricing policies can be defended.</p>'
                    .'<p>For groups preparing for an investor, solid documentation also speeds up due diligence and reduces the valuation discount that unquantified tax risk tends to attract.</p>'
                    .'<h2>Three tiers of documentation</h2>'
                    .'<p>Many countries follow the three-tier approach of the OECD/G20 BEPS Action 13 standard. The United States applies its own documentation rules, which cover much of the same ground.</p>'
                    .'<h3>Master File</h3>'
                    .'<p>An overview of the group as a whole: ownership structure, business activities, intangible assets, intercompany financing, consolidated financial statements and the group\'s transfer pricing policy.</p>'
                    .'<h3>Local file</h3>'
                    .'<p>A focus on one entity: business profile, details of related-party transactions, functional, asset and risk analysis, choice of method, comparables and the arm\'s length conclusion. This is the document examiners test most often.</p>'
                    .'<h3>Country-by-Country Report (CbCR)</h3>'
                    .'<p>An allocation of revenue, profit, tax and business activity by jurisdiction. The obligation applies only to groups whose consolidated revenue exceeds a very high threshold, so most mid-sized groups are not caught. Subsidiaries of large multinational groups, however, still need to confirm their position, including any local notification requirement.</p>'
                    .'<h2>When you need it</h2>'
                    .'<p>The answer depends on where your entities are. Broadly, check whether:</p>'
                    .'<ul>'
                    .'<li>the revenue or total assets of an entity, or of the whole group, exceed the local threshold;</li>'
                    .'<li>the value of related-party transactions, whether goods, services, interest, royalties or other transactions, exceeds set limits;</li>'
                    .'<li>you transact with affiliates in low-tax jurisdictions, which often attract special attention.</li>'
                    .'</ul>'
                    .'<p>In many countries, meeting any single criterion is enough. Because the thresholds can change, we recommend checking every year against final figures rather than estimates. Bear in mind, too, that even where documentation is not mandatory, every related-party transaction must still be priced at arm\'s length.</p>'
                    .'<p>On timing, US documentation must exist when the tax return is filed if it is to protect you from penalties, and it must be handed over within 30 days of an IRS request. Other countries set their own dates. Documentation written after a request arrives is almost always weaker.</p>'
                    .'<h2>Building a local file step by step</h2>'
                    .'<ol>'
                    .'<li><strong>Map related-party transactions.</strong> List every transaction, its value, the counterparty and the contractual basis. Reconcile the list to the general ledger, not to management\'s memory.</li>'
                    .'<li><strong>Interview the process owners.</strong> A functional, asset and risk (FAR) analysis needs the real story: who sets prices, who bears inventory risk, who manages customers.</li>'
                    .'<li><strong>Characterize the entity.</strong> Decide whether your entity is a fully fledged manufacturer, a contract manufacturer, a limited-risk distributor or a service provider. Characterization drives the level of profit that is appropriate.</li>'
                    .'<li><strong>Select the most appropriate method.</strong> Consider comparable prices, resale price, cost plus, profit split or a method based on profit margins, depending on the data available and the local rules.</li>'
                    .'<li><strong>Run the comparability analysis.</strong> Find relevant independent comparables, document your selection and rejection criteria, and calculate the arm\'s length range.</li>'
                    .'<li><strong>Prepare segmented financials.</strong> If the entity deals with both related and independent parties, separate profit by segment using an allocation basis you can explain.</li>'
                    .'<li><strong>Write a conclusion you can defend.</strong> Connect facts, analysis and numbers in an argument that is consistent with your contracts and day-to-day practice.</li>'
                    .'</ol>'
                    .'<h2>The transactions most often challenged</h2>'
                    .'<h3>Intercompany services and management fees</h3>'
                    .'<p>Examiners will ask whether the services were actually received and whether they delivered a benefit. Prepare concrete evidence: reports, minutes, correspondence and a list of the people involved. A contract alone is not enough.</p>'
                    .'<h3>Royalties and brand use</h3>'
                    .'<p>Royalties paid to a brand owner within the group must be supported by an analysis of who develops and maintains the value of the brand, and of the economic benefit the payer receives.</p>'
                    .'<h3>Shareholder and affiliate loans</h3>'
                    .'<p>Beyond an arm\'s length interest rate, look at the rules that limit interest deductions, the borrower\'s capacity to repay and whether the loan genuinely behaves like debt rather than disguised equity.</p>'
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
                    .'<p>This cycle also makes year-end price adjustments easier when actual margins drift outside the arm\'s length range. An adjustment made before the financial statements are final, backed by a written policy and correct invoicing, is far easier to defend than a correction made only after an examiner starts asking. Document every adjustment and how it was calculated, and check its effect on the customs value of imported goods.</p>'
                    .'<p>Not sure whether your group needs transfer pricing documentation this year? We can map your obligations and exposure in a single session. <a href="/contact">Book a 30-minute consultation</a> with our transfer pricing partner.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Dokumentasi Transfer Pricing Grup Menengah | Saka',
                    'en' => 'Transfer Pricing Documentation for Mid-Sized Groups',
                ],
                'description' => [
                    'id' => 'Kapan grup menengah perlu menyiapkan Master File dan local file, apa isinya, dan cara menyusun dokumentasi yang bertahan saat diperiksa.',
                    'en' => 'When mid-sized groups need a Master File and local files, what they must contain, and how to build documentation that stands up in a tax audit.',
                ],
            ],
        ],
    ],
];
