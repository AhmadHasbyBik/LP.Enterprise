<?php

/*
 * Konten contoh: kategori dan artikel Wawasan.
 * Penulis (`author`) harus sama persis dengan `name` di team.php.
 */

return [
    'categories' => [
        [
            'key' => 'proyek',
            'name' => ['id' => 'Manajemen Proyek', 'en' => 'Project Delivery'],
            'slug' => ['id' => 'manajemen-proyek', 'en' => 'project-delivery'],
            'description' => [
                'id' => 'Model kontrak, jadwal, dan pengendalian biaya: cara membangun pabrik dan gedung tanpa kejutan di tengah jalan.',
                'en' => 'Contract models, scheduling and cost control: how to build factories and buildings without surprises halfway through.',
            ],
        ],
        [
            'key' => 'teknik',
            'name' => ['id' => 'Teknik', 'en' => 'Engineering'],
            'slug' => ['id' => 'teknik', 'en' => 'engineering'],
            'description' => [
                'id' => 'Struktur, lantai industri, MEP, dan detail teknis yang menentukan umur bangunan, dijelaskan untuk pemilik proyek.',
                'en' => 'Structures, industrial floors, MEP and the technical details that decide how long a building lasts, explained for owners.',
            ],
        ],
        [
            'key' => 'k3',
            'name' => ['id' => 'K3 & Mutu', 'en' => 'Safety & Quality'],
            'slug' => ['id' => 'k3-dan-mutu', 'en' => 'safety-and-quality'],
            'description' => [
                'id' => 'Keselamatan kerja, pengendalian mutu, dan kebiasaan lapangan yang membuat proyek selesai tanpa korban.',
                'en' => 'Site safety, quality control and the daily habits that get projects finished without anyone getting hurt.',
            ],
        ],
    ],

    'posts' => [
        // GANTI: artikel contoh; penulis adalah anggota tim fiktif dari team.php.
        [
            'category' => 'proyek',
            'author' => 'Bonifasius Sinaga, S.T., MBA',
            'featured' => true,
            'published_days_ago' => 6,
            'title' => [
                'id' => 'Rancang-bangun atau tender terpisah: mana yang tepat untuk pabrik Anda?',
                'en' => 'Design-build or a separate tender: which is right for your factory?',
            ],
            'slug' => [
                'id' => 'rancang-bangun-atau-tender-terpisah',
                'en' => 'design-build-or-separate-tender',
            ],
            'excerpt' => [
                'id' => 'Pilihan model kontrak menentukan siapa menanggung risiko desain, kapan harga terkunci, dan berapa bulan sampai pabrik beroperasi. Ini cara menimbangnya sebelum Anda menunjuk siapa pun.',
                'en' => 'Your choice of contract model decides who carries design risk, when the price is fixed and how many months pass before the plant runs. Here is how to weigh it before you appoint anyone.',
            ],
            'body' => [
                'id' => '<p>Setiap pemilik pabrik yang akan membangun menghadapi pertanyaan yang sama sebelum gambar pertama dibuat: apakah desain dan konstruksi diserahkan ke satu pihak, atau desain dikerjakan konsultan perencana lalu konstruksinya ditenderkan terpisah? Kedua jalur sama-sama lazim dan sama-sama bisa berhasil. Bedanya ada pada siapa yang menanggung risiko, kapan Anda tahu harga akhirnya, dan berapa lama sampai mesin pertama bisa dipasang.</p>'
                    .'<p>Artikel ini merangkum pengalaman kami di lebih dari seratus proyek pabrik dan gudang, baik sebagai kontraktor rancang-bangun maupun sebagai kontraktor pelaksana hasil tender. Tujuannya bukan meyakinkan Anda memilih satu model, melainkan membantu Anda memilih dengan sadar.</p>'
                    .'<h2>Dua model dalam dua paragraf</h2>'
                    .'<p><strong>Tender terpisah</strong> (sering disebut <em>design-bid-build</em>) berjalan berurutan. Anda menunjuk konsultan perencana untuk menyusun desain rinci (DED), gambar kerja, spesifikasi teknis, dan daftar kuantitas. Dokumen itu ditenderkan ke beberapa kontraktor, lalu pemenang membangun sesuai gambar. Selama konstruksi, Anda berdiri di tengah: kontraktor bertanggung jawab atas mutu pelaksanaan, perencana bertanggung jawab atas desain.</p>'
                    .'<p><strong>Rancang-bangun</strong> (<em>design-build</em>) menyatukan keduanya dalam satu kontrak. Anda menetapkan kebutuhan, misalnya luas bangunan, tinggi bebas, beban lantai, kapasitas dok bongkar muat, dan target suhu ruang, lalu satu kontraktor bertanggung jawab merancang sekaligus membangun hingga serah terima. Jika ada kesalahan desain, tidak ada pihak lain yang bisa disalahkan.</p>'
                    .'<h2>Di mana risiko berpindah</h2>'
                    .'<p>Perbedaan terpenting kedua model bukan harga, melainkan alokasi risiko. Ada tiga risiko yang paling sering menjadi sengketa:</p>'
                    .'<h3>1. Risiko desain yang tidak lengkap</h3>'
                    .'<p>Pada tender terpisah, kontraktor menawar berdasarkan gambar. Setiap gambar yang kurang, berubah, atau saling bertentangan menjadi pekerjaan tambah, dan pekerjaan tambah hampir selalu lebih mahal daripada jika dihitung sejak awal. Pada rancang-bangun, kelengkapan desain adalah tanggung jawab kontraktor. Gambar yang kurang tidak otomatis menjadi tagihan baru, selama kebutuhan Anda tidak berubah.</p>'
                    .'<h3>2. Risiko koordinasi antardisiplin</h3>'
                    .'<p>Pabrik adalah pertemuan struktur, arsitektur, mekanikal, elektrikal, plambing, dan sering kali utilitas proses. Benturan antara balok dan jalur ducting, atau antara pondasi mesin dan saluran drainase, biasanya baru terlihat di lapangan. Pada tender terpisah, menyelesaikan benturan itu berarti rapat tiga pihak dan sering kali biaya tambahan. Pada rancang-bangun, benturan diselesaikan di dalam satu tim, idealnya di model BIM sebelum besi pertama dipotong.</p>'
                    .'<h3>3. Risiko harga</h3>'
                    .'<p>Tender terpisah memberi Anda harga kompetitif untuk lingkup yang sama, tetapi harga itu baru diketahui setelah desain selesai, biasanya 4 sampai 8 bulan setelah proyek dimulai. Rancang-bangun memungkinkan harga dikunci lebih awal, umumnya setelah desain konsep dan kriteria kinerja disepakati. Konsekuensinya, kontraktor memasukkan cadangan risiko ke dalam harga, dan Anda perlu cara untuk memeriksa bahwa cadangan itu wajar.</p>'
                    .'<h2>Jadwal: tumpang tindih yang tidak bisa dilakukan model berurutan</h2>'
                    .'<p>Keunggulan rancang-bangun yang paling terukur adalah waktu. Karena desain dan konstruksi berada di tangan yang sama, pekerjaan bisa dimulai bertahap. Pematangan lahan dan uji tanah berjalan saat desain struktur atas masih difinalkan. Pondasi dicor saat fabrikasi baja dipesan. Desain MEP diselesaikan saat rangka atap dipasang.</p>'
                    .'<p>Pada proyek gudang dan pabrik yang kami tangani, tumpang tindih ini umumnya memangkas 2 sampai 4 bulan dibanding jalur berurutan untuk bangunan yang sama. Angka itu bergantung pada ukuran proyek, kesiapan perizinan, dan seberapa cepat pemilik mengambil keputusan, sehingga perlakukan sebagai kisaran, bukan janji.</p>'
                    .'<h2>Kapan tender terpisah lebih tepat</h2>'
                    .'<p>Rancang-bangun bukan jawaban untuk semua proyek. Kami sendiri menyarankan tender terpisah jika:</p>'
                    .'<ul>'
                    .'<li>Organisasi Anda terikat aturan pengadaan yang mewajibkan tender terbuka atas dokumen desain lengkap.</li>'
                    .'<li>Anda memiliki tim teknik internal yang kuat dan ingin mengendalikan setiap detail desain sendiri.</li>'
                    .'<li>Desain sangat ditentukan oleh proses atau citra merek, misalnya ruang bersih farmasi dengan spesifikasi prinsipal, atau gedung kantor dengan arsitektur ikonik.</li>'
                    .'<li>Desain sudah selesai dan matang, misalnya bangunan tipikal yang pernah Anda bangun di lokasi lain.</li>'
                    .'<li>Prioritas utama Anda adalah perbandingan harga apel-ke-apel dari banyak penawar, dan jadwal tidak terlalu ketat.</li>'
                    .'</ul>'
                    .'<h2>Kapan rancang-bangun lebih tepat</h2>'
                    .'<ul>'
                    .'<li>Pabrik harus beroperasi pada tanggal tertentu, misalnya mengikuti kontrak pasokan atau jadwal kedatangan mesin.</li>'
                    .'<li>Kebutuhan Anda jelas pada tingkat kinerja, tetapi Anda tidak ingin mengelola konsultan perencana dan kontraktor secara terpisah.</li>'
                    .'<li>Tim proyek internal Anda kecil, dan Anda membutuhkan satu titik tanggung jawab.</li>'
                    .'<li>Anggaran perlu dikunci sejak awal untuk persetujuan investasi direksi atau pemberi pinjaman.</li>'
                    .'</ul>'
                    .'<h2>Kelemahan rancang-bangun dan cara menutupnya</h2>'
                    .'<p>Kekhawatiran yang paling sering kami dengar adalah wajar: jika kontraktor juga mendesain, apa yang mencegahnya memilih spesifikasi paling murah? Ada empat pengaman yang kami sarankan, dan kami terapkan sendiri di kontrak kami:</p>'
                    .'<ol>'
                    .'<li><strong>Dokumen kebutuhan pemilik yang tertulis.</strong> Tetapkan kriteria kinerja yang terukur: beban lantai dalam kN/m², kerataan lantai, umur rencana atap, tingkat kebisingan, suhu dan kelembapan ruang, serta merek atau standar minimum untuk peralatan utama.</li>'
                    .'<li><strong>Gerbang tinjauan desain.</strong> Sepakati titik persetujuan, misalnya desain konsep, desain rinci 60%, dan 90%, dengan hak Anda untuk menolak sebelum pekerjaan terkait dimulai.</li>'
                    .'<li><strong>Pengawas independen.</strong> Tunjuk konsultan pengawas atau <em>owner\'s engineer</em> yang bekerja untuk Anda, bukan untuk kontraktor. Biayanya kecil dibanding nilai proyek.</li>'
                    .'<li><strong>Harga terbuka.</strong> Pertimbangkan harga maksimum yang disepakati dengan RAB terbuka, di mana penghematan di bawah batas dibagi antara Anda dan kontraktor. Model ini membuat kedua pihak punya kepentingan yang sama.</li>'
                    .'</ol>'
                    .'<blockquote>Model kontrak tidak membuat proyek berhasil. Yang menentukan adalah seberapa jelas risiko dibagi sebelum kontrak ditandatangani.</blockquote>'
                    .'<h2>Jalan tengah yang sering terlupakan</h2>'
                    .'<p>Pilihannya tidak selalu hitam-putih. Dua varian yang sering cocok untuk pabrik menengah:</p>'
                    .'<ul>'
                    .'<li><strong>Rancang-bangun dengan desain awal dari pemilik.</strong> Konsultan Anda menyusun desain konsep dan kriteria teknis, lalu kontraktor rancang-bangun ditenderkan untuk menyelesaikan desain rinci dan membangun. Anda tetap mendapat perbandingan harga, tetapi tanggung jawab desain rinci berada di satu pihak.</li>'
                    .'<li><strong>Keterlibatan kontraktor sejak dini.</strong> Pada tender terpisah, kontraktor diundang memberi masukan metode kerja dan biaya saat desain masih berjalan. Ini mengurangi gambar yang sulit dibangun dan pekerjaan tambah di kemudian hari.</li>'
                    .'</ul>'
                    .'<h2>Lima pertanyaan sebelum Anda memutuskan</h2>'
                    .'<ol>'
                    .'<li>Seberapa pasti kebutuhan Anda hari ini, dan seberapa besar kemungkinan berubah dalam enam bulan?</li>'
                    .'<li>Tanggal operasi berapa yang benar-benar tidak bisa digeser, dan apa biaya setiap bulan keterlambatan?</li>'
                    .'<li>Siapa di tim Anda yang mampu memeriksa gambar dan perhitungan teknis?</li>'
                    .'<li>Aturan pengadaan atau persyaratan pemberi pinjaman apa yang mengikat Anda?</li>'
                    .'<li>Seberapa dalam Anda ingin terlibat dalam detail desain, dibanding hanya menyetujui hasil?</li>'
                    .'</ol>'
                    .'<p>Jika jawaban Anda condong ke kepastian jadwal dan satu titik tanggung jawab, rancang-bangun layak dipertimbangkan serius. Jika condong ke kendali desain penuh dan persaingan harga, tender terpisah sering lebih tepat. Yang penting, putuskan sebelum menunjuk konsultan atau kontraktor, karena berpindah model di tengah jalan hampir selalu mahal.</p>'
                    .'<p>Masih ragu model mana yang cocok? Kami bisa memetakan kebutuhan, jadwal, dan risiko proyek Anda dalam satu sesi, tanpa kewajiban menunjuk kami. <a href="/kontak">Jadwalkan diskusi 60 menit</a> dengan tim proyek kami.</p>',
                'en' => '<p>Every factory owner planning a build faces the same question before the first drawing exists: hand design and construction to one party, or have a design consultant prepare the drawings and tender the construction separately? Both routes are common and both can succeed. The difference lies in who carries the risk, when you learn the final price, and how long it takes before the first machine goes in.</p>'
                    .'<p>This article draws on more than a hundred factory and warehouse projects, some delivered as design-build contractor and some as the main contractor after a tender. The aim is not to talk you into one model, but to help you choose with your eyes open.</p>'
                    .'<h2>Two models in two paragraphs</h2>'
                    .'<p><strong>A separate tender</strong> (design-bid-build) runs in sequence. You appoint a design consultant to produce detailed design, working drawings, specifications and a bill of quantities. Those documents go out to tender, and the winning contractor builds to the drawings. During construction you sit in the middle: the contractor answers for workmanship, the designer for the design.</p>'
                    .'<p><strong>Design-build</strong> puts both into one contract. You set out what you need, such as floor area, clear height, floor loading, loading dock capacity and room temperature targets, and a single contractor designs and builds through to handover. If the design is wrong, there is nobody else to point at.</p>'
                    .'<h2>Where the risk moves</h2>'
                    .'<p>The most important difference between the two models is not price but how risk is allocated. Three risks cause most disputes:</p>'
                    .'<h3>1. Incomplete design</h3>'
                    .'<p>In a separate tender, contractors price the drawings. Every missing, changed or conflicting drawing becomes a variation, and variations almost always cost more than work priced at the outset. In design-build, completing the design is the contractor\'s job. A missing drawing does not automatically become a new invoice, as long as your requirements have not changed.</p>'
                    .'<h3>2. Coordination between disciplines</h3>'
                    .'<p>A factory is where structure, architecture, mechanical, electrical, plumbing and often process utilities meet. Clashes between a beam and a duct run, or between a machine foundation and a drain, usually show up on site. In a separate tender, resolving them means a three-way meeting and often extra cost. In design-build they are solved within one team, ideally in the BIM model before any steel is cut.</p>'
                    .'<h3>3. Price</h3>'
                    .'<p>A separate tender gives you competitive prices for an identical scope, but you only see them once design is finished, typically four to eight months into the project. Design-build lets you fix the price earlier, usually once the concept design and performance criteria are agreed. The trade-off is that the contractor prices in a risk allowance, and you need a way to check that allowance is reasonable.</p>'
                    .'<h2>Schedule: the overlap a sequential model cannot offer</h2>'
                    .'<p>The most measurable advantage of design-build is time. Because design and construction sit with the same team, work can start in stages. Site preparation and soil investigation run while the superstructure design is being finalised. Foundations are poured while steel is ordered for fabrication. MEP design is completed while the roof frame goes up.</p>'
                    .'<p>On the warehouses and factories we have delivered, this overlap typically saves two to four months against a sequential route for the same building. The figure depends on project size, how ready the permits are and how quickly the owner makes decisions, so treat it as a range, not a promise.</p>'
                    .'<h2>When a separate tender is the better choice</h2>'
                    .'<p>Design-build is not the answer for every project. We recommend a separate tender ourselves when:</p>'
                    .'<ul>'
                    .'<li>Your organisation is bound by procurement rules that require an open tender on complete design documents.</li>'
                    .'<li>You have a strong in-house engineering team that wants to control every design detail.</li>'
                    .'<li>The design is driven by process or brand, such as a pharmaceutical cleanroom built to a licensor\'s specification, or an office building with signature architecture.</li>'
                    .'<li>The design is already complete and proven, for example a standard building you have built elsewhere.</li>'
                    .'<li>Your top priority is a like-for-like price comparison across many bidders, and the schedule has some slack.</li>'
                    .'</ul>'
                    .'<h2>When design-build is the better choice</h2>'
                    .'<ul>'
                    .'<li>The plant must run by a fixed date, for instance to meet a supply contract or the arrival of equipment.</li>'
                    .'<li>Your requirements are clear at a performance level, but you do not want to manage a designer and a contractor separately.</li>'
                    .'<li>Your in-house project team is small and you need one point of responsibility.</li>'
                    .'<li>The budget has to be fixed early for board investment approval or for lenders.</li>'
                    .'</ul>'
                    .'<h2>The weaknesses of design-build, and how to cover them</h2>'
                    .'<p>The concern we hear most is a fair one: if the contractor also designs, what stops it from picking the cheapest specification? We recommend four safeguards, and we use them in our own contracts:</p>'
                    .'<ol>'
                    .'<li><strong>Written owner\'s requirements.</strong> Set measurable performance criteria: floor loading in kN/m², floor flatness, roof design life, noise levels, room temperature and humidity, and minimum brands or standards for major equipment.</li>'
                    .'<li><strong>Design review gates.</strong> Agree approval points, such as concept design and detailed design at 60% and 90%, with your right to reject before the related work starts.</li>'
                    .'<li><strong>An independent reviewer.</strong> Appoint a supervising consultant or owner\'s engineer who works for you, not for the contractor. The fee is small relative to the project value.</li>'
                    .'<li><strong>Open-book pricing.</strong> Consider a guaranteed maximum price with an open cost breakdown, where savings below the cap are shared between you and the contractor. It gives both sides the same interest.</li>'
                    .'</ol>'
                    .'<blockquote>A contract model does not make a project succeed. What matters is how clearly risk is divided before the contract is signed.</blockquote>'
                    .'<h2>The middle routes people forget</h2>'
                    .'<p>The choice is not always black and white. Two variants often suit mid-sized factories:</p>'
                    .'<ul>'
                    .'<li><strong>Design-build on an owner\'s concept.</strong> Your consultant prepares the concept design and technical criteria, then design-build contractors are tendered to complete the detailed design and build. You still get a price comparison, but detailed design responsibility sits with one party.</li>'
                    .'<li><strong>Early contractor involvement.</strong> In a separate tender, a contractor is brought in to advise on construction methods and cost while design is still under way. It reduces hard-to-build details and variations later.</li>'
                    .'</ul>'
                    .'<h2>Five questions to answer before you decide</h2>'
                    .'<ol>'
                    .'<li>How certain are your requirements today, and how likely are they to change in the next six months?</li>'
                    .'<li>Which operating date truly cannot move, and what does each month of delay cost you?</li>'
                    .'<li>Who on your team can review drawings and engineering calculations?</li>'
                    .'<li>Which procurement rules or lender requirements apply to you?</li>'
                    .'<li>How involved do you want to be in design detail, as opposed to approving outcomes?</li>'
                    .'</ol>'
                    .'<p>If your answers lean towards schedule certainty and a single point of responsibility, design-build deserves serious consideration. If they lean towards full design control and price competition, a separate tender is often the better fit. Either way, decide before you appoint a consultant or contractor, because switching models midway is almost always expensive.</p>'
                    .'<p>Still unsure which model fits? We can map your requirements, schedule and risks in a single session, with no obligation to appoint us. <a href="/en/contact">Book a 60-minute discussion</a> with our project team.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Rancang-Bangun atau Tender Terpisah untuk Pabrik | Rangka',
                    'en' => 'Design-Build or Separate Tender for a Factory | Rangka',
                ],
                'description' => [
                    'id' => 'Perbandingan rancang-bangun dan tender terpisah untuk pabrik dan gudang: alokasi risiko, jadwal, harga, dan kapan tender tradisional justru lebih tepat.',
                    'en' => 'Design-build versus design-bid-build for factories and warehouses: risk allocation, schedule, price, and when a traditional tender is the better choice.',
                ],
            ],
        ],

        // GANTI: artikel contoh; penulis adalah anggota tim fiktif dari team.php.
        [
            'category' => 'teknik',
            'author' => 'Dr. Ir. Larasati Wulandari, M.T.',
            'featured' => false,
            'published_days_ago' => 21,
            'title' => [
                'id' => 'Lantai gudang yang tidak retak: spesifikasi yang sering terlewat',
                'en' => 'Warehouse floors that do not crack: the specification details people miss',
            ],
            'slug' => [
                'id' => 'lantai-gudang-tidak-retak-spesifikasi',
                'en' => 'warehouse-floors-that-do-not-crack',
            ],
            'excerpt' => [
                'id' => 'Retak pada lantai gudang jarang disebabkan beton yang buruk. Penyebabnya biasanya detail kecil: tanah dasar, jarak sambungan, waktu potong gergaji, dan perawatan beton. Ini yang perlu tertulis di spesifikasi Anda.',
                'en' => 'Cracked warehouse floors are rarely caused by bad concrete. The cause is usually a small detail: the subgrade, joint spacing, saw-cut timing or curing. Here is what your specification needs to say.',
            ],
            'body' => [
                'id' => '<p>Lantai adalah bagian gudang yang paling keras bekerja dan paling sering diremehkan. Ia menahan kaki rak setinggi 10 meter, roda forklift yang melintas ribuan kali sehari, dan palet yang dijatuhkan tanpa perasaan. Ketika lantai retak atau sambungannya gompal, biayanya bukan hanya perbaikan: roda forklift cepat aus, barang bergetar saat diangkut, dan sebagian area harus ditutup selama perbaikan.</p>'
                    .'<p>Dari pengalaman kami membangun dan memperbaiki lantai gudang, sebagian besar masalah tidak bermula dari mutu beton. Masalah bermula dari spesifikasi yang terlalu singkat, misalnya hanya berbunyi "lantai beton K-350 tebal 15 cm dengan floor hardener". Berikut detail yang sebaiknya tertulis jelas sebelum lantai dicor.</p>'
                    .'<h2>Mengapa lantai beton retak</h2>'
                    .'<p>Beton menyusut saat mengering. Pelat lantai seluas lapangan sepak bola bisa memendek beberapa milimeter per beberapa meter panjangnya. Jika penyusutan itu ditahan, oleh gesekan dengan tanah dasar, oleh kolom, atau oleh pit yang menyatu dengan pelat, beton akan retak di titik terlemahnya. Tugas spesifikasi adalah menentukan di mana titik lemah itu berada, yaitu di sambungan yang direncanakan, bukan di tempat acak.</p>'
                    .'<p>Penyebab kedua adalah beban yang melampaui daya dukung: kaki rak yang menekan pelat tipis, atau tanah dasar yang turun tidak seragam. Penyebab ketiga adalah pelengkungan tepi (curling), ketika permukaan atas mengering lebih cepat daripada bagian bawah sehingga tepi panel terangkat dan pecah saat dilindas forklift.</p>'
                    .'<h2>1. Tanah dasar: fondasi dari fondasi</h2>'
                    .'<p>Pelat setebal apa pun tidak akan bertahan di atas tanah dasar yang lemah atau tidak seragam. Spesifikasi perlu memuat:</p>'
                    .'<ul>'
                    .'<li><strong>Daya dukung yang disyaratkan</strong>, misalnya nilai CBR minimum tanah dasar atau modulus reaksi tanah dari uji pelat beban, sesuai asumsi desain pelat.</li>'
                    .'<li><strong>Pemadatan per lapis</strong>, umumnya tebal lapis 20 sampai 30 cm dengan kepadatan minimal 95% dari kepadatan kering maksimum hasil uji Proctor, diuji di lapangan pada setiap lapis.</li>'
                    .'<li><strong>Lapis pondasi agregat</strong> dengan tebal dan gradasi tertentu, serta toleransi elevasi permukaannya. Lapis pondasi yang bergelombang membuat tebal pelat tidak seragam.</li>'
                    .'<li><strong>Uji gilas (proof rolling)</strong> sebelum pengecoran untuk menemukan titik lunak yang lolos dari uji kepadatan.</li>'
                    .'</ul>'
                    .'<p>Lapisan plastik di bawah pelat juga perlu diputuskan dengan sadar. Ia mengurangi gesekan dan menahan uap air dari tanah, tetapi bisa memperbesar risiko pelengkungan tepi karena air pada beton hanya bisa menguap ke atas. Pilihannya bergantung pada jenis penutup lantai dan barang yang disimpan.</p>'
                    .'<h2>2. Tebal dan campuran beton dihitung, bukan ditebak</h2>'
                    .'<p>Tebal pelat harus dihitung dari beban nyata: beban kaki rak terberat beserta luas pelat dasarnya, beban roda forklift beserta jenis rodanya, dan beban merata di area tumpukan. Roda poliuretan yang keras pada forklift gudang modern memberi tekanan kontak jauh lebih tinggi daripada roda pneumatik, sehingga sambungan menjadi lebih rawan.</p>'
                    .'<p>Untuk campuran beton, yang lebih penting daripada angka kekuatan adalah perilaku susut. Batasi rasio air-semen, gunakan agregat bergradasi baik, dan tetapkan slump yang cukup untuk pengerjaan. Satu aturan yang perlu ditegakkan di lapangan: tidak ada penambahan air ke truk molen tanpa persetujuan tertulis. Air tambahan memudahkan pengecoran hari itu dan memperbesar susut selama bertahun-tahun.</p>'
                    .'<h2>3. Jarak sambungan dan waktu potong gergaji</h2>'
                    .'<p>Inilah detail yang paling sering menentukan nasib lantai. Sambungan susut dibuat dengan memotong permukaan beton memakai gergaji, sehingga retak terjadi lurus di bawah potongan.</p>'
                    .'<ul>'
                    .'<li><strong>Jarak sambungan.</strong> Pedoman yang lazim dipakai adalah 24 sampai 36 kali tebal pelat untuk pelat tanpa serat, dengan batas atas sekitar 6 meter pada pelat tipikal gudang. Panel sebaiknya mendekati bujur sangkar, dengan perbandingan sisi panjang dan pendek tidak lebih dari 1,5.</li>'
                    .'<li><strong>Kedalaman potongan.</strong> Umumnya seperempat sampai sepertiga tebal pelat untuk gergaji konvensional.</li>'
                    .'<li><strong>Waktu potong.</strong> Potong secepat beton cukup keras agar tepi potongan tidak gompal, umumnya beberapa jam setelah finishing, bergantung suhu dan campuran. Gergaji khusus potong awal memungkinkan pemotongan lebih cepat. Terlambat beberapa jam saja, retak acak bisa sudah terbentuk lebih dulu.</li>'
                    .'<li><strong>Sambungan isolasi</strong> di sekeliling kolom, pit, dan dinding, agar pelat bisa bergerak tanpa tertahan. Sudut masuk di sekitar kolom adalah tempat favorit retak diagonal.</li>'
                    .'</ul>'
                    .'<h2>4. Dowel dan pelindung sambungan</h2>'
                    .'<p>Di sambungan konstruksi, yaitu batas antara dua hari pengecoran, beban roda harus berpindah dari satu panel ke panel lain tanpa kejutan. Fungsi itu dijalankan dowel. Dowel bulat harus terpasang lurus dan sejajar, dengan satu sisi bebas bergerak. Dowel pelat lebih toleran terhadap gerakan menyamping dan sering lebih cocok untuk gudang. Di jalur forklift padat, pertimbangkan sambungan berpelindung baja yang menahan tepi beton dari benturan roda.</p>'
                    .'<p>Isi sambungan dengan pengisi semi-kaku seperti epoksi atau poliurea, bukan sealant elastis, karena pengisi inilah yang menopang tepi beton saat roda melintas. Pengisian sebaiknya ditunda sampai sebagian besar susut terjadi, umumnya beberapa minggu sampai beberapa bulan, lalu diisi ulang bila perlu.</p>'
                    .'<h2>5. Tulangan yang ada di tempat yang benar</h2>'
                    .'<p>Wiremesh yang terinjak pekerja dan jatuh ke dasar pelat tidak bekerja sama sekali. Tetapkan posisi tulangan dan wajibkan kursi tulangan dengan jarak rapat. Sebagai alternatif, serat baja di dalam campuran beton dapat menggantikan sebagian tulangan dan memperbaiki ketahanan retak, tetapi desain dan jarak sambungannya harus disesuaikan. Pelat tanpa sambungan dengan jarak panel sangat lebar memungkinkan, tetapi memerlukan desain khusus dan pengendalian mutu yang lebih ketat.</p>'
                    .'<h2>6. Floor hardener dan permukaan</h2>'
                    .'<p>Floor hardener bertabur kering meningkatkan ketahanan aus permukaan. Ia tidak mencegah retak. Hardener ditaburkan saat beton masih plastis, setelah air permukaan (bleeding) hilang, dengan dosis sesuai rekomendasi pabrikan, umumnya beberapa kilogram per meter persegi. Finishing yang terlalu cepat mengunci air di bawah lapisan atas dan menyebabkan permukaan mengelupas. Untuk area dengan lalu lintas ringan, densifier cair bisa menjadi alternatif yang lebih ekonomis.</p>'
                    .'<h2>7. Kerataan yang diukur, bukan dilihat</h2>'
                    .'<p>Kerataan lantai menentukan seberapa tinggi rak bisa dipasang dan seberapa cepat forklift bisa bergerak. Untuk lalu lintas acak, kerataan lazim dinyatakan dengan angka F, yaitu FF untuk kerataan dan FL untuk kedataran, yang diukur dengan alat ukur setelah pengecoran. Untuk gudang dengan rak sangat tinggi dan lorong sempit, kerataan diukur khusus di jalur roda forklift dengan kriteria yang lebih ketat. Tetapkan angka target, metode ukur, dan waktu pengukuran di kontrak, idealnya dalam beberapa hari setelah pengecoran agar perbaikan masih mungkin. Laser screed membantu, tetapi tidak menggantikan pengukuran.</p>'
                    .'<h2>8. Perawatan beton di iklim tropis</h2>'
                    .'<p>Di Indonesia, matahari dan angin bisa menguapkan air dari permukaan beton dalam hitungan jam. Mulai perawatan segera setelah finishing dan pertahankan minimal 7 hari, dengan lembar plastik, geotekstil basah, atau senyawa perawatan yang kompatibel dengan hardener. Sedapat mungkin, cor lantai setelah atap dan dinding terpasang, sehingga beton terlindung dari panas langsung dan hujan. Pengecoran pada malam atau dini hari juga mengurangi retak susut plastis.</p>'
                    .'<blockquote>Lantai gudang jarang retak karena betonnya buruk. Ia retak karena satu dari sepuluh detail kecil dibiarkan mengikuti kebiasaan.</blockquote>'
                    .'<h2>Daftar periksa spesifikasi lantai gudang</h2>'
                    .'<p>Sebelum menyetujui spesifikasi atau penawaran lantai, pastikan sepuluh hal ini tertulis:</p>'
                    .'<ol>'
                    .'<li>Beban desain: kaki rak, roda forklift, dan beban merata.</li>'
                    .'<li>Daya dukung tanah dasar dan syarat pemadatan per lapis.</li>'
                    .'<li>Tebal dan toleransi lapis pondasi agregat.</li>'
                    .'<li>Tebal pelat, mutu beton, rasio air-semen maksimum, dan larangan menambah air.</li>'
                    .'<li>Denah sambungan lengkap: jarak, kedalaman potong, dan sambungan isolasi.</li>'
                    .'<li>Batas waktu potong gergaji setelah pengecoran.</li>'
                    .'<li>Jenis dowel dan pelindung sambungan di jalur forklift.</li>'
                    .'<li>Jenis dan dosis floor hardener.</li>'
                    .'<li>Target kerataan, metode ukur, dan waktu pengukuran.</li>'
                    .'<li>Metode dan durasi perawatan beton, serta jenis dan waktu pengisian sambungan.</li>'
                    .'</ol>'
                    .'<p>Daftar ini tidak membuat lantai bebas masalah selamanya, tetapi memindahkan risiko dari kebetulan ke perencanaan.</p>'
                    .'<p>Sedang merencanakan gudang baru atau memperbaiki lantai yang sudah retak? Tim teknik kami bisa meninjau spesifikasi dan gambar lantai Anda sebelum pengecoran. <a href="/kontak">Jadwalkan konsultasi teknis 30 menit</a>.</p>',
                'en' => '<p>The floor is the hardest-working part of a warehouse and the most underestimated. It carries rack legs ten metres tall, forklift wheels that pass thousands of times a day, and pallets dropped without ceremony. When a floor cracks or its joints spall, the cost goes beyond repair: forklift wheels wear faster, loads shake in transit, and areas have to be closed off while the work is done.</p>'
                    .'<p>In our experience building and repairing warehouse floors, most problems do not start with concrete quality. They start with a specification that says too little, often no more than "350-grade concrete floor, 150 mm thick, with floor hardener". These are the details that should be written down clearly before the floor is poured.</p>'
                    .'<h2>Why concrete floors crack</h2>'
                    .'<p>Concrete shrinks as it dries. A slab the size of a football pitch can shorten by several millimetres over every few metres of its length. If that shrinkage is restrained, by friction with the subgrade, by columns or by a pit cast into the slab, the concrete cracks at its weakest point. The job of a specification is to decide where that weak point is: at a planned joint, not somewhere random.</p>'
                    .'<p>The second cause is load beyond capacity: rack legs punching into a slab that is too thin, or a subgrade that settles unevenly. The third is curling, when the top surface dries faster than the underside, so panel edges lift and then break under forklift traffic.</p>'
                    .'<h2>1. Subgrade: the foundation under the foundation</h2>'
                    .'<p>No slab, however thick, will last on a weak or uneven subgrade. The specification should cover:</p>'
                    .'<ul>'
                    .'<li><strong>Required bearing capacity</strong>, such as a minimum subgrade CBR or a modulus of subgrade reaction from a plate load test, matching the assumptions in the slab design.</li>'
                    .'<li><strong>Compaction in layers</strong>, typically 200 to 300 mm per layer compacted to at least 95% of maximum dry density from a Proctor test, with field testing on every layer.</li>'
                    .'<li><strong>A granular sub-base</strong> of defined thickness and grading, with a surface level tolerance. An uneven sub-base means an uneven slab thickness.</li>'
                    .'<li><strong>Proof rolling</strong> before the pour, to find soft spots that density tests missed.</li>'
                    .'</ul>'
                    .'<p>A polythene membrane under the slab is a decision to make deliberately. It reduces friction and blocks ground moisture, but it can increase curling because water in the concrete can only escape upwards. The right choice depends on the floor finish and what you will store.</p>'
                    .'<h2>2. Slab thickness and mix are calculated, not guessed</h2>'
                    .'<p>Slab thickness should be calculated from real loads: the heaviest rack leg load and its base plate size, forklift wheel loads and wheel type, and distributed loads in block-stacking areas. The hard polyurethane wheels on modern warehouse forklifts apply far higher contact pressure than pneumatic tyres, which makes joints more vulnerable.</p>'
                    .'<p>For the mix, shrinkage behaviour matters more than the strength figure. Limit the water-cement ratio, use well-graded aggregate and set a slump that is workable but no wetter. One rule must be enforced on site: no water is added to the mixer truck without written approval. Extra water makes the pour easier on the day and the shrinkage worse for years.</p>'
                    .'<h2>3. Joint spacing and saw-cut timing</h2>'
                    .'<p>This is the detail that most often decides a floor\'s fate. Contraction joints are made by saw-cutting the surface, so the slab cracks neatly beneath the cut.</p>'
                    .'<ul>'
                    .'<li><strong>Joint spacing.</strong> A common guideline is 24 to 36 times the slab thickness for slabs without fibre, with an upper limit of around 6 metres for typical warehouse slabs. Panels should be close to square, with the long side no more than 1.5 times the short side.</li>'
                    .'<li><strong>Cut depth.</strong> Usually a quarter to a third of the slab thickness with conventional saws.</li>'
                    .'<li><strong>Cut timing.</strong> Cut as soon as the concrete is hard enough for the edges not to ravel, typically a few hours after finishing, depending on temperature and mix. Early-entry saws allow even earlier cutting. Leave it a few hours too long and random cracks may already have formed.</li>'
                    .'<li><strong>Isolation joints</strong> around columns, pits and walls, so the slab can move without restraint. Re-entrant corners around columns are a favourite spot for diagonal cracks.</li>'
                    .'</ul>'
                    .'<h2>4. Dowels and joint protection</h2>'
                    .'<p>At construction joints, where one day\'s pour meets the next, wheel loads must pass from one panel to the next without a jolt. Dowels do that job. Round dowels must be installed straight and parallel, with one side free to slide. Plate dowels tolerate sideways movement better and often suit warehouses. On busy forklift routes, consider steel-armoured joints that protect the concrete edges from wheel impact.</p>'
                    .'<p>Fill joints with a semi-rigid filler such as epoxy or polyurea, not an elastic sealant, because the filler is what supports the concrete edge as wheels cross. Filling should wait until most of the shrinkage has taken place, usually several weeks to a few months, with a top-up later if needed.</p>'
                    .'<h2>5. Reinforcement that stays where it belongs</h2>'
                    .'<p>Mesh that is trodden down to the bottom of the slab does nothing. Specify its position and require bar chairs at close spacing. Alternatively, steel fibres in the mix can replace some conventional reinforcement and improve crack resistance, but slab design and joint spacing must be adjusted to suit. Jointless or large-panel slabs are possible, but they need specific design and tighter quality control.</p>'
                    .'<h2>6. Floor hardener and surface finish</h2>'
                    .'<p>A dry-shake floor hardener improves surface abrasion resistance. It does not prevent cracking. It is broadcast while the concrete is still plastic, after the bleed water has gone, at the dosage the manufacturer recommends, typically a few kilograms per square metre. Finishing too early traps water beneath the surface and leads to delamination. For lighter traffic areas, a liquid densifier can be a more economical alternative.</p>'
                    .'<h2>7. Flatness that is measured, not eyeballed</h2>'
                    .'<p>Floor flatness decides how high racking can go and how fast forklifts can travel. For random traffic, flatness is usually expressed with F-numbers, FF for flatness and FL for levelness, measured with survey equipment after the pour. For very high-bay warehouses with narrow aisles, flatness is measured along the forklift wheel tracks against stricter criteria. Write the target numbers, the measurement method and the timing into the contract, ideally within a few days of the pour while correction is still possible. A laser screed helps, but it does not replace measurement.</p>'
                    .'<h2>8. Curing in a tropical climate</h2>'
                    .'<p>In Indonesia, sun and wind can pull water out of a concrete surface within hours. Start curing immediately after finishing and keep it going for at least seven days, using polythene sheets, wet geotextile or a curing compound compatible with the hardener. Wherever possible, pour the floor after the roof and walls are up, so the concrete is shielded from direct heat and rain. Pouring at night or early morning also reduces plastic shrinkage cracking.</p>'
                    .'<blockquote>Warehouse floors rarely crack because the concrete is bad. They crack because one of ten small details was left to habit.</blockquote>'
                    .'<h2>A warehouse floor specification checklist</h2>'
                    .'<p>Before you approve a floor specification or quotation, make sure these ten items are written down:</p>'
                    .'<ol>'
                    .'<li>Design loads: rack legs, forklift wheels and distributed loads.</li>'
                    .'<li>Subgrade bearing capacity and layer-by-layer compaction requirements.</li>'
                    .'<li>Sub-base thickness and tolerance.</li>'
                    .'<li>Slab thickness, concrete grade, maximum water-cement ratio and a ban on added water.</li>'
                    .'<li>A full joint layout: spacing, cut depth and isolation joints.</li>'
                    .'<li>A time limit for saw-cutting after the pour.</li>'
                    .'<li>Dowel type and joint protection on forklift routes.</li>'
                    .'<li>Floor hardener type and dosage.</li>'
                    .'<li>Flatness targets, measurement method and timing.</li>'
                    .'<li>Curing method and duration, plus joint filler type and filling time.</li>'
                    .'</ol>'
                    .'<p>This list will not make a floor trouble-free forever, but it moves the risk from chance to planning.</p>'
                    .'<p>Planning a new warehouse or dealing with a floor that has already cracked? Our engineering team can review your floor specification and drawings before the pour. <a href="/en/contact">Book a 30-minute technical consultation</a>.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Spesifikasi Lantai Gudang agar Tidak Retak | Rangka',
                    'en' => 'Warehouse Floor Specification to Prevent Cracks | Rangka',
                ],
                'description' => [
                    'id' => 'Tanah dasar, jarak sambungan, waktu potong gergaji, dowel, floor hardener, kerataan FF/FL, dan perawatan beton: detail spesifikasi lantai gudang yang sering terlewat.',
                    'en' => 'Subgrade, joint spacing, saw-cut timing, dowels, floor hardener, FF/FL flatness and curing: the warehouse floor specification details that are often missed.',
                ],
            ],
        ],

        // GANTI: artikel contoh; penulis adalah anggota tim fiktif dari team.php.
        [
            'category' => 'k3',
            'author' => 'Nadia Prameswari, S.K.M., M.K.K.K.',
            'featured' => false,
            'published_days_ago' => 38,
            'title' => [
                'id' => 'Nol kecelakaan bukan slogan: tujuh kebiasaan K3 di proyek kami',
                'en' => 'Zero harm is not a slogan: seven safety habits on our sites',
            ],
            'slug' => [
                'id' => 'tujuh-kebiasaan-k3-di-proyek',
                'en' => 'seven-safety-habits-on-our-sites',
            ],
            'excerpt' => [
                'id' => 'Spanduk K3 tidak mencegah orang jatuh. Kebiasaan harianlah yang melakukannya. Tujuh praktik yang kami jalankan di setiap proyek, dan pertanyaan yang bisa Anda ajukan kepada kontraktor mana pun.',
                'en' => 'Safety banners do not stop people falling. Daily habits do. Here are the seven practices we run on every site, and the questions you can put to any contractor.',
            ],
            'body' => [
                'id' => '<p>Hampir setiap proyek konstruksi memasang spanduk "Utamakan Keselamatan" di gerbangnya. Spanduk itu tidak salah, tetapi tidak pernah mencegah seorang pekerja jatuh dari perancah. Yang mencegahnya adalah rangkaian kebiasaan kecil yang dijalankan setiap hari, bahkan saat jadwal sedang tertekan dan pemilik proyek menelepon menanyakan progres.</p>'
                    .'<p>Bagi pemilik proyek, K3 bukan hanya urusan kontraktor. Kecelakaan serius di lokasi Anda bisa menghentikan pekerjaan berminggu-minggu, memicu pemeriksaan pihak berwenang, dan meninggalkan beban moral yang tidak bisa dihitung. Berikut tujuh kebiasaan yang kami jalankan di setiap proyek Rangka, beserta alasannya.</p>'
                    .'<h2>1. Analisis keselamatan sebelum pekerjaan, disusun bersama mandor</h2>'
                    .'<p>Setiap pekerjaan berisiko diawali Analisis Keselamatan Pekerjaan (Job Safety Analysis, JSA): pekerjaan dipecah menjadi langkah, bahaya di tiap langkah diidentifikasi, lalu pengendaliannya ditetapkan. Kuncinya adalah siapa yang menyusun. JSA yang ditulis petugas K3 di kantor sering tampak rapi tetapi tidak menggambarkan cara kerja sebenarnya. Di proyek kami, JSA disusun di lapangan bersama mandor dan pekerja yang akan melakukannya, lalu ditinjau ulang setiap kali metode kerja berubah.</p>'
                    .'<h2>2. Izin kerja untuk pekerjaan berbahaya</h2>'
                    .'<p>Pekerjaan tertentu tidak boleh dimulai tanpa izin kerja tertulis: bekerja di ketinggian, pekerjaan panas seperti pengelasan dan pemotongan di dekat bahan mudah terbakar, masuk ruang terbatas seperti tangki dan pit, pekerjaan listrik yang memerlukan isolasi energi, serta galian dalam. Izin memuat siapa yang bekerja, di mana, sampai jam berapa, dan pengendalian apa yang sudah diperiksa, misalnya uji gas sebelum masuk ruang terbatas atau penguncian panel listrik. Izin ditutup di akhir giliran kerja, dan area diperiksa sebelum ditinggalkan.</p>'
                    .'<h2>3. Toolbox meeting setiap pagi, dengan topik dari kemarin</h2>'
                    .'<p>Setiap regu memulai hari dengan rapat singkat 10 sampai 15 menit di lokasi kerja. Topiknya bukan materi umum yang dibaca ulang, melainkan hal nyata: temuan inspeksi kemarin, nyaris celaka yang dilaporkan, perubahan kondisi lokasi, atau pekerjaan berisiko yang akan dimulai hari itu. Kehadiran dicatat, dan pekerja didorong bertanya. Regu yang diam selama toolbox meeting biasanya bukan regu yang paling paham, melainkan yang paling sungkan.</p>'
                    .'<h2>4. Kerja di ketinggian tanpa kompromi</h2>'
                    .'<p>Jatuh dari ketinggian adalah penyebab kecelakaan fatal yang paling sering di proyek bangunan. Aturan kami sederhana dan tidak bisa ditawar:</p>'
                    .'<ul>'
                    .'<li>Perancah dipasang dan diperiksa oleh orang yang kompeten, lalu diberi label: hijau boleh dipakai, merah dilarang. Perancah diperiksa ulang setiap hari dan setelah hujan deras atau angin kencang.</li>'
                    .'<li>Pekerja di atas ketinggian tertentu memakai full body harness dengan lanyard ganda, sehingga selalu ada satu kait yang terpasang saat berpindah titik.</li>'
                    .'<li>Tali jangkar (lifeline) dan jaring pengaman dipasang sebelum pemasangan rangka atap dan penutup atap dimulai.</li>'
                    .'<li>Setiap lubang di lantai ditutup dengan penutup yang kuat menahan beban dan ditandai, bukan hanya dipasangi pita peringatan.</li>'
                    .'</ul>'
                    .'<h2>5. Rencana pengangkatan untuk setiap angkatan kritis</h2>'
                    .'<p>Pemasangan rangka baja, panel beton pracetak, dan peralatan MEP berat melibatkan crane. Untuk setiap angkatan kritis, misalnya beban yang mendekati batas kapasitas crane, angkatan dengan dua crane, atau angkatan di atas area yang beroperasi, kami menyusun rencana pengangkatan tertulis. Isinya mencakup berat beban dan alat bantu angkat, radius dan konfigurasi crane, daya dukung tanah di bawah kaki outrigger beserta alas penyebar beban, titik ikat, batas kecepatan angin, area steril di bawah beban, serta nama operator, rigger, dan juru isyarat yang bersertifikat. Rencana ini dibahas dengan semua yang terlibat sebelum beban pertama terangkat.</p>'
                    .'<h2>6. Siapa pun berhak menghentikan pekerjaan</h2>'
                    .'<p>Di proyek kami, setiap orang, dari tukang hingga direktur dan termasuk perwakilan pemilik, berhak menghentikan pekerjaan yang dinilainya tidak aman tanpa takut ditegur. Hak ini tidak berarti apa-apa jika tidak dilindungi. Karena itu, setiap penghentian kerja dicatat, ditindaklanjuti, dan pelapornya diapresiasi di toolbox meeting, termasuk ketika ternyata kondisinya aman. Satu kali pekerja dimarahi karena menghentikan pekerjaan sudah cukup untuk membungkam seluruh proyek.</p>'
                    .'<h2>7. Melaporkan nyaris celaka tanpa mencari kambing hitam</h2>'
                    .'<p>Untuk setiap kecelakaan serius, ada puluhan kejadian nyaris celaka yang mendahuluinya: baut jatuh dari ketinggian, forklift yang hampir menyenggol pekerja, galian yang mulai longsor. Kejadian ini adalah peringatan gratis, tetapi hanya jika dilaporkan. Kami membuat pelaporan semudah mungkin, melalui formulir singkat atau pesan ke petugas K3, menjamin pelapor tidak disalahkan, dan menindaklanjuti setiap laporan dalam 48 jam. Jumlah laporan nyaris celaka yang naik justru tanda budaya yang sehat.</p>'
                    .'<blockquote>Angka jam kerja tanpa kecelakaan adalah hasil. Yang kami ukur setiap minggu adalah kebiasaannya: berapa JSA ditinjau, berapa izin kerja diperiksa, berapa nyaris celaka dilaporkan dan ditutup.</blockquote>'
                    .'<h2>Mengukur yang mendahului, bukan hanya yang terjadi</h2>'
                    .'<p>Banyak perusahaan menilai K3 dari angka kecelakaan hilang waktu (LTI). Angka itu penting, tetapi ia indikator yang tertinggal: ia hanya bergerak setelah seseorang cedera. Di samping itu kami memantau indikator yang mendahului, seperti persentase pekerjaan berisiko yang memiliki JSA, temuan inspeksi yang ditutup tepat waktu, kehadiran toolbox meeting, dan jumlah laporan nyaris celaka. Indikator ini dilaporkan kepada pemilik proyek bersama laporan progres mingguan, bukan disimpan di arsip K3.</p>'
                    .'<p>Sistem ini juga menjadi bagian dari Rencana Keselamatan Konstruksi yang kami susun untuk setiap proyek sesuai ketentuan sistem manajemen keselamatan konstruksi yang berlaku, dan diperbarui setiap kali lingkup atau metode kerja berubah.</p>'
                    .'<h2>Pertanyaan yang bisa Anda ajukan kepada kontraktor mana pun</h2>'
                    .'<p>Sebelum menunjuk kontraktor, atau saat meninjau proyek yang sedang berjalan, ajukan pertanyaan ini dan minta buktinya:</p>'
                    .'<ul>'
                    .'<li>Boleh saya melihat tiga JSA terbaru, dan siapa yang menyusunnya?</li>'
                    .'<li>Pekerjaan apa saja yang memerlukan izin kerja, dan bagaimana izin ditutup?</li>'
                    .'<li>Berapa laporan nyaris celaka bulan lalu, dan apa tindak lanjutnya?</li>'
                    .'<li>Kapan terakhir kali pekerjaan dihentikan karena tidak aman, dan apa yang terjadi pada orang yang menghentikannya?</li>'
                    .'<li>Siapa yang memeriksa perancah dan alat angkat, dan seberapa sering?</li>'
                    .'</ul>'
                    .'<p>Kontraktor yang menjalankan K3 dengan sungguh-sungguh akan menjawab dengan dokumen dan contoh, bukan dengan sertifikat di dinding.</p>'
                    .'<p>Ingin menilai kesiapan K3 proyek Anda, atau membahas rencana K3 untuk proyek yang akan datang? <a href="/kontak">Jadwalkan diskusi 30 menit</a> dengan tim K3 kami.</p>',
                'en' => '<p>Almost every construction site hangs a "Safety First" banner at the gate. The banner is not wrong, but it has never stopped a worker falling from a scaffold. What stops that is a set of small habits practised every day, including the days when the schedule is under pressure and the client is calling to ask about progress.</p>'
                    .'<p>For owners, safety is not just the contractor\'s problem. A serious accident on your site can halt work for weeks, trigger an investigation by the authorities and leave a moral weight that no one can put a number on. These are the seven habits we run on every Rangka project, and why.</p>'
                    .'<h2>1. A safety analysis before the work, written with the foreman</h2>'
                    .'<p>Every high-risk task starts with a Job Safety Analysis (JSA): the work is broken into steps, the hazards in each step are identified and the controls are agreed. What matters most is who writes it. A JSA drafted by a safety officer in the site office often looks tidy but does not reflect how the work is really done. On our projects, the JSA is written in the field with the foreman and the crew who will do the job, and reviewed again whenever the method changes.</p>'
                    .'<h2>2. Permits to work for high-risk tasks</h2>'
                    .'<p>Certain work cannot start without a written permit: working at height, hot work such as welding and cutting near combustible materials, confined space entry into tanks and pits, electrical work that needs energy isolation, and deep excavation. The permit states who is working, where, until what time, and which controls have been checked, such as gas testing before confined space entry or lockout of an electrical panel. Permits are closed at the end of each shift, and the area is inspected before it is left.</p>'
                    .'<h2>3. A toolbox talk every morning, on yesterday\'s issues</h2>'
                    .'<p>Every crew starts the day with a short 10 to 15-minute meeting at the workface. The topic is not generic material read aloud, but something real: yesterday\'s inspection findings, a reported near miss, a change in site conditions or a high-risk task starting that day. Attendance is recorded, and people are encouraged to ask questions. A crew that stays silent during a toolbox talk is rarely the one that understands most; usually it is the one least comfortable speaking up.</p>'
                    .'<h2>4. Working at height, without compromise</h2>'
                    .'<p>Falls from height are the most common cause of fatal accidents on building sites. Our rules are simple and not up for negotiation:</p>'
                    .'<ul>'
                    .'<li>Scaffolds are erected and inspected by a competent person, then tagged: green means use, red means keep off. They are re-inspected daily and after heavy rain or strong wind.</li>'
                    .'<li>People working above a set height wear a full body harness with a twin lanyard, so one hook is always attached when moving between anchor points.</li>'
                    .'<li>Lifelines and safety nets go up before roof steel and roof sheeting work begins.</li>'
                    .'<li>Every floor opening is covered with a load-bearing cover and marked, not just taped off.</li>'
                    .'</ul>'
                    .'<h2>5. A lifting plan for every critical lift</h2>'
                    .'<p>Erecting steel frames, precast concrete panels and heavy MEP equipment involves cranes. For every critical lift, such as a load close to the crane\'s rated capacity, a tandem lift with two cranes or a lift over an operating area, we prepare a written lifting plan. It covers the weight of the load and rigging, crane radius and configuration, ground bearing capacity under the outriggers and the mats that spread the load, rigging points, a wind speed limit, an exclusion zone under the load, and the names of the certified operator, rigger and signaller. The plan is briefed to everyone involved before the first load leaves the ground.</p>'
                    .'<h2>6. Anyone can stop the work</h2>'
                    .'<p>On our sites, everyone, from labourer to director and including the client\'s representatives, has the right to stop work they believe is unsafe, without fear of reprimand. That right means nothing unless it is protected. So every stoppage is logged and followed up, and the person who called it is recognised at the toolbox talk, even when the conditions turn out to be safe. One worker told off for stopping a job is enough to silence an entire site.</p>'
                    .'<h2>7. Reporting near misses without looking for someone to blame</h2>'
                    .'<p>For every serious accident there are dozens of near misses before it: a bolt dropped from height, a forklift that almost clipped a worker, an excavation wall that started to slump. These are free warnings, but only if they are reported. We make reporting as easy as possible, with a short form or a message to the safety officer, guarantee that the person reporting is not blamed, and follow up every report within 48 hours. A rising number of near-miss reports is a sign of a healthy culture, not a failing one.</p>'
                    .'<blockquote>Hours worked without a lost-time injury are an outcome. What we measure every week are the habits behind them: how many JSAs were reviewed, how many permits were checked, how many near misses were reported and closed.</blockquote>'
                    .'<h2>Measuring what comes first, not only what happened</h2>'
                    .'<p>Many companies judge safety by their lost-time injury (LTI) rate. That figure matters, but it is a lagging indicator: it only moves after someone has been hurt. Alongside it we track leading indicators, such as the share of high-risk tasks covered by a JSA, inspection findings closed on time, toolbox talk attendance and the number of near-miss reports. We share these with the owner in the weekly progress report, rather than filing them away in the safety office.</p>'
                    .'<p>This system also forms part of the Construction Safety Plan we prepare for every project under the applicable construction safety management requirements, and it is updated whenever the scope or method of work changes.</p>'
                    .'<h2>Questions you can put to any contractor</h2>'
                    .'<p>Before appointing a contractor, or when reviewing a live project, ask these questions and ask to see the evidence:</p>'
                    .'<ul>'
                    .'<li>Can I see your three most recent JSAs, and who wrote them?</li>'
                    .'<li>Which tasks need a permit to work, and how are permits closed out?</li>'
                    .'<li>How many near misses were reported last month, and what was done about them?</li>'
                    .'<li>When was work last stopped because it was unsafe, and what happened to the person who stopped it?</li>'
                    .'<li>Who inspects scaffolds and lifting equipment, and how often?</li>'
                    .'</ul>'
                    .'<p>A contractor that takes safety seriously will answer with documents and examples, not with certificates on the wall.</p>'
                    .'<p>Want to assess the safety readiness of your project, or talk through the safety plan for an upcoming build? <a href="/en/contact">Book a 30-minute discussion</a> with our HSE team.</p>',
            ],
            'seo' => [
                'title' => [
                    'id' => 'Tujuh Kebiasaan K3 di Proyek Konstruksi | Rangka',
                    'en' => 'Seven Construction Site Safety Habits | Rangka',
                ],
                'description' => [
                    'id' => 'JSA, izin kerja, toolbox meeting, kerja di ketinggian, rencana pengangkatan, hak menghentikan pekerjaan, dan pelaporan nyaris celaka: tujuh kebiasaan K3 di proyek Rangka.',
                    'en' => 'JSAs, permits to work, toolbox talks, working at height, lifting plans, stop-work authority and near-miss reporting: the seven safety habits on every Rangka site.',
                ],
            ],
        ],
    ],
];
