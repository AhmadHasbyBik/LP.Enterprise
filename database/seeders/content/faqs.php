<?php

// FAQ umum (tidak terikat ke layanan tertentu).
// GANTI: sesuaikan angka (waktu penawaran, waktu onboarding, batas tanggung jawab klaim, termin pembayaran,
// jam batas penjemputan, jumlah kota tujuan) dengan kebijakan dan kontrak standar perusahaan yang sebenarnya.

return [
    [
        'question' => [
            'id' => 'Bagaimana proses penawaran, dan berapa lama sampai kiriman pertama?',
            'en' => 'How does the quotation process work, and how soon can the first shipment go?',
        ],
        'answer' => [
            'id' => 'Kirimkan asal dan tujuan, perkiraan volume per bulan, jenis barang, dan kebutuhan khusus (misalnya suhu atau barang berbahaya) ke sales@aruslogistik.co.id atau lewat formulir di situs ini. Untuk rute darat reguler, tarif indikatif umumnya kami kirim dalam satu hari kerja. Penawaran lengkap dengan SLA (Service Level Agreement, yaitu target layanan yang terukur) membutuhkan tiga sampai lima hari kerja, kadang setelah kunjungan ke gudang Anda. Pengiriman darat rutin biasanya bisa dimulai dalam satu sampai dua minggu setelah kontrak, sedangkan pergudangan dengan integrasi sistem memerlukan beberapa minggu lebih lama.',
            'en' => 'Send us the origins and destinations, estimated monthly volume, type of goods and any special needs (such as temperature control or dangerous goods) at sales@aruslogistik.co.id or through the form on this site. For regular road routes, we usually send an indicative rate within one working day. A full quotation with an SLA (Service Level Agreement: measurable service targets) takes three to five working days, sometimes after a visit to your warehouse. Regular road shipments can usually start one to two weeks after signing, while warehousing with system integration takes a few weeks longer.',
        ],
    ],
    [
        'question' => [
            'id' => 'Bagaimana tarif FTL dan LTL dihitung?',
            'en' => 'How are FTL and LTL rates calculated?',
        ],
        'answer' => [
            'id' => 'FTL (Full Truck Load) ditagih per truk per rute, sesuai jenis armada, dan sudah mencakup sopir, bahan bakar, dan tol. LTL (Less than Truck Load) ditagih per kilogram atau per meter kubik, mana yang lebih besar, dengan faktor konversi volume yang tercantum di penawaran. Biaya tambahan seperti multi-drop (beberapa titik bongkar), waktu tunggu di atas batas yang disepakati, atau tenaga bongkar di lokasi selalu dirinci terpisah. Penyesuaian tarif karena perubahan harga solar mengikuti rumus yang disepakati di kontrak, bukan diputuskan sepihak.',
            'en' => 'FTL (Full Truck Load) is charged per truck per route, by vehicle type, and includes the driver, fuel and tolls. LTL (Less than Truck Load) is charged per kilogram or per cubic metre, whichever is greater, using the volume conversion factor stated in the quotation. Extras such as multi-drop (several unloading points), waiting time beyond the agreed limit or unloading labour at site are always itemised separately. Rate changes due to diesel prices follow a formula agreed in the contract, never a one-sided decision.',
        ],
    ],
    [
        'question' => [
            'id' => 'Bagaimana jika barang rusak atau hilang dalam pengiriman?',
            'en' => 'What happens if goods are damaged or lost in transit?',
        ],
        'answer' => [
            'id' => 'Catat kerusakan atau kekurangan di ePOD atau surat jalan saat barang diterima, sertakan foto, lalu laporkan ke manajer akun Anda dalam batas waktu yang ditetapkan di kontrak. Kami menginvestigasi dan melaporkan penyebabnya. Tanggung jawab pengangkut punya batas nilai yang tertulis di kontrak, sehingga untuk barang bernilai tinggi kami menyarankan asuransi kargo sesuai nilai invoice, yang bisa kami atur untuk Anda. Klaim diproses setelah dokumen lengkap, dengan target waktu penyelesaian yang tercantum di SLA.',
            'en' => 'Note any damage or shortage on the ePOD or delivery note when the goods are received, add photos, then report it to your account manager within the time limit set in the contract. We investigate and report the cause. Carrier liability has a value limit stated in the contract, so for high-value goods we recommend cargo insurance for the invoice value, which we can arrange for you. Claims are processed once the documents are complete, with a target settlement time set out in the SLA.',
        ],
    ],
    [
        'question' => [
            'id' => 'Bagaimana kami memantau kiriman, dan apa saja yang diatur di SLA?',
            'en' => 'How do we track shipments, and what does the SLA cover?',
        ],
        'answer' => [
            'id' => 'Semua kiriman darat, laut, udara, dan stok gudang tampil di satu dasbor Arus: posisi armada, status kapal atau penerbangan, ePOD, dan data suhu untuk rantai dingin. Data yang sama bisa dikirim ke sistem Anda lewat API. SLA menetapkan target yang terukur, misalnya OTIF (on time in full, kiriman tepat waktu dan lengkap), akurasi stok, waktu respons, dan waktu penyelesaian klaim. Kinerja terhadap target itu dilaporkan setiap minggu dan dibahas bersama manajer akun dalam tinjauan bulanan.',
            'en' => 'All road, sea and air shipments and warehouse stock appear in one Arus dashboard: fleet positions, vessel or flight status, ePOD and, for cold chain, temperature data. The same data can be pushed to your systems through an API. The SLA sets measurable targets such as OTIF (on time in full: shipments that arrive on time and complete), stock accuracy, response time and claims settlement time. Performance against those targets is reported weekly and reviewed with your account manager every month.',
        ],
    ],
    [
        'question' => [
            'id' => 'Bagaimana termin pembayarannya?',
            'en' => 'What are the payment terms?',
        ],
        'answer' => [
            'id' => 'Untuk klien kontrak, tagihan dikirim bulanan dengan rincian per kiriman dan dilampiri ePOD, dengan termin pembayaran yang disepakati setelah evaluasi kredit, umumnya 30 hari sejak tagihan diterima. Untuk kiriman pertama atau kiriman sekali jalan, kami bisa meminta pembayaran di muka. Bea masuk dan pajak impor yang kami bayarkan atas nama Anda ditagihkan terpisah sesuai bukti pembayarannya, tanpa margin tambahan.',
            'en' => 'Contract clients receive a monthly invoice itemised per shipment with the ePODs attached, on payment terms agreed after a credit review, usually 30 days from receipt of the invoice. For a first or one-off shipment we may ask for payment in advance. Import duty and taxes we pay on your behalf are invoiced separately at cost, backed by the payment receipts.',
        ],
    ],
    [
        'question' => [
            'id' => 'Ke mana saja Arus mengirim, dan jam berapa batas penjemputan?',
            'en' => 'Where does Arus deliver, and what are the pick-up cut-off times?',
        ],
        'answer' => [
            'id' => 'Kami melayani 34 kota tujuan langsung dari hub Jakarta, Surabaya, dan Makassar, dan menjangkau daerah lain melalui mitra yang memakai sistem pelacakan yang sama. Untuk LTL, permintaan jemput yang masuk sebelum pukul 14.00 waktu setempat umumnya dijemput di hari yang sama. Untuk FTL rute reguler, pesan setidaknya satu hari sebelumnya, dan lebih awal saat menjelang libur panjang. Kantor kami buka Senin–Sabtu pukul 08.00–18.00 WIB, sementara pusat kendali memantau kiriman 24 jam setiap hari.',
            'en' => 'We serve 34 direct destination cities from our Jakarta, Surabaya and Makassar hubs, and reach other areas through partners on the same tracking system. For LTL, pick-up requests received before 2 pm local time are usually collected the same day. For FTL on regular routes, book at least one day ahead, and earlier in the run-up to long holidays. Our offices are open Monday to Saturday, 8 am to 6 pm Western Indonesia Time, while the control tower monitors shipments around the clock, every day.',
        ],
    ],
];
