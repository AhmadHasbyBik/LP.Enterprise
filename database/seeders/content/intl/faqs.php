<?php

/*
 * Konten contoh edisi internasional (Arus Logistics, Inc., Atlanta). Struktur sama dengan ../faqs.php;
 * teks 'en' adalah teks utama, 'id' terjemahannya.
 * REPLACE: seluruh nama, angka, kontak, dan kutipan bersifat fiktif.
 */

return [
    [
        'question' => [
            'id' => 'Bagaimana proses penawaran, dan berapa lama sampai kiriman pertama?',
            'en' => 'How does the quote process work, and how soon can the first shipment go?',
        ],
        'answer' => [
            'id' => 'Kirimkan asal dan tujuan, perkiraan volume per bulan, jenis barang, dan kebutuhan khusus (misalnya suhu atau barang berbahaya) ke sales@aruslogistics.example atau lewat formulir di situs ini. Untuk rute darat reguler, tarif indikatif umumnya kami kirim dalam satu hari kerja. Penawaran lengkap dengan SLA (Service Level Agreement, yaitu target layanan yang terukur) membutuhkan tiga sampai lima hari kerja, kadang setelah kunjungan ke gudang Anda. Pengiriman darat rutin biasanya bisa dimulai dalam satu sampai dua minggu setelah kontrak, sedangkan pergudangan dengan integrasi sistem memerlukan beberapa minggu lebih lama.',
            'en' => 'Send us the origins and destinations, estimated monthly volume, type of goods and any special needs (such as temperature control or dangerous goods) at sales@aruslogistics.example or through the form on this site. For regular road routes, we usually send an indicative rate within one business day. A full quote with an SLA (Service Level Agreement: measurable service targets) takes three to five business days, sometimes after a visit to your warehouse. Regular road shipments can usually start one to two weeks after signing, while warehousing with system integration takes a few weeks longer.',
        ],
    ],
    [
        'question' => ['id' => 'Bagaimana tarif FTL dan LTL dihitung?', 'en' => 'How are FTL and LTL rates calculated?'],
        'answer' => [
            'id' => 'FTL (Full Truckload) ditagih per truk per rute, sesuai jenis armada, dan sudah mencakup sopir, bahan bakar, dan tol. LTL (Less than Truckload) ditagih per pon menurut berat aktual atau berat dimensional, mana yang lebih besar, dengan faktor konversi volume yang tercantum di penawaran. Biaya tambahan seperti multi-stop (beberapa titik bongkar), waktu tunggu di atas batas yang disepakati, atau liftgate di lokasi selalu dirinci terpisah. Penyesuaian karena perubahan harga solar mengikuti rumus yang disepakati di kontrak, bukan diputuskan sepihak.',
            'en' => 'FTL (Full Truckload) is charged per truck per lane, by equipment type, and includes the driver, fuel and tolls. LTL (Less than Truckload) is charged per pound on actual or dimensional weight, whichever is greater, using the volume conversion factor stated in the quote. Extras such as multi-stop deliveries (several unloading points), waiting time beyond the agreed limit or liftgate service are always itemized separately. Adjustments for diesel prices follow a formula agreed in the contract, never a one-sided decision.',
        ],
    ],
    [
        'question' => [
            'id' => 'Bagaimana jika barang rusak atau hilang dalam pengiriman?',
            'en' => 'What happens if goods are damaged or lost in transit?',
        ],
        'answer' => [
            'id' => 'Catat kerusakan atau kekurangan di ePOD atau surat jalan saat barang diterima, sertakan foto, lalu laporkan ke manajer akun Anda dalam batas waktu yang ditetapkan di kontrak. Kami menginvestigasi dan melaporkan penyebabnya. Tanggung jawab pengangkut punya batas nilai yang tertulis di kontrak, sehingga untuk barang bernilai tinggi kami menyarankan asuransi kargo sesuai nilai invoice, yang bisa kami atur untuk Anda. Klaim diproses setelah dokumen lengkap, dengan target waktu penyelesaian yang tercantum di SLA.',
            'en' => 'Note any damage or shortage on the ePOD or delivery receipt when the goods are received, add photos, then report it to your account manager within the time limit set in the contract. We investigate and report the cause. Carrier liability has a value limit stated in the contract, so for high-value goods we recommend cargo insurance for the invoice value, which we can arrange for you. Claims are processed once the documents are complete, with a target settlement time set out in the SLA.',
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
        'question' => ['id' => 'Bagaimana termin pembayarannya?', 'en' => 'What are the payment terms?'],
        'answer' => [
            'id' => 'Untuk klien kontrak, tagihan dikirim bulanan dengan rincian per kiriman dan dilampiri ePOD, dengan termin pembayaran yang disepakati setelah evaluasi kredit, umumnya 30 hari sejak tagihan diterima. Untuk kiriman pertama atau kiriman sekali jalan, kami bisa meminta pembayaran di muka. Bea masuk dan biaya kepabeanan yang kami bayarkan atas nama Anda ditagihkan terpisah sesuai bukti pembayarannya, tanpa margin tambahan.',
            'en' => 'Contract clients receive a monthly invoice itemized per shipment with the ePODs attached, on payment terms agreed after a credit review, usually 30 days from receipt of the invoice. For a first or one-off shipment we may ask for payment in advance. Import duties and fees we pay on your behalf are invoiced separately at cost, backed by the payment receipts.',
        ],
    ],
    [
        'question' => [
            'id' => 'Ke mana saja Arus mengirim, dan jam berapa batas penjemputan?',
            'en' => 'Where does Arus deliver, and what are the pickup cutoff times?',
        ],
        'answer' => [
            'id' => 'Kami melayani 34 kota tujuan langsung dari hub Atlanta, Los Angeles, dan Dallas, dan menjangkau daerah lain di Amerika Serikat melalui mitra yang memakai sistem pelacakan yang sama. Untuk LTL, permintaan jemput yang masuk sebelum pukul 14.00 waktu setempat umumnya dijemput di hari yang sama. Untuk FTL rute reguler, pesan setidaknya satu hari sebelumnya, dan lebih awal saat menjelang hari libur besar. Kantor kami buka Senin–Sabtu pukul 08.00–18.00 waktu setempat, sementara pusat kendali memantau kiriman 24 jam setiap hari.',
            'en' => 'We serve 34 destination cities directly from our Atlanta, Los Angeles and Dallas hubs, and reach the rest of the country through partners on the same tracking system. For LTL, pickup requests received before 2 PM local time are usually collected the same day. For FTL on regular lanes, book at least one day ahead, and earlier in the run-up to major holidays. Our offices are open Monday to Saturday, 8 AM to 6 PM local time, while the control tower monitors shipments around the clock, every day.',
        ],
    ],
];
