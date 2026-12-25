# Kritik & Perbaikan

Setelah versi pertama selesai, situs dan admin ditinjau dari tiga sudut pandang: **juri Awwwards** (kualitas kreatif & motion), **direktur klien** (kredibilitas, konversi, kemudahan operasional), dan **desainer produk SaaS** (UX admin, aksesibilitas, kinerja). Tangkapan layar ada di `docs/screenshots/` (375 / 768 / 1440 px).

Semua temuan di bawah **sudah diperbaiki**.

## Situs publik

| # | Sudut pandang | Temuan | Perbaikan |
|---|---|---|---|
| 1 | Juri | Tombol CTA hero terpotong menjadi dua baris di layar sempit dan bersaing dengan judul | Tombol tidak pernah membungkus teks (`whitespace-nowrap`); CTA dipindah ke bawah paragraf lead sehingga hierarki judul → lead → aksi jelas |
| 2 | Direktur | Angka statistik dengan satuan kata ("14 tahun", "3 hari") tampak janggal karena kata sebesar angka | Satuan kata otomatis dikecilkan (0,38 em), sehingga angka tetap menjadi fokus |
| 3 | Juri | Footer mengulang blok CTA besar tepat setelah CTA band, sehingga terasa repetitif | Footer disederhanakan menjadi logo, tagline, dan tautan; CTA besar hanya sekali per halaman |
| 4 | Juri | Hero halaman indeks (Layanan, Studi Kasus, Wawasan, Karier, Tentang) kosong di sisi kanan | Panel art generatif dengan clip-reveal, berbeda per halaman |
| 5 | Direktur | Detail layanan tidak punya visual di atas lipatan | Gambar sampul layanan dengan lencana ikon dan daftar industri di samping judul |
| 6 | SaaS | Langkah proses yang tidak aktif (section dipin) hampir tak terbaca | Opasitas langkah nonaktif dinaikkan menjadi 55 % (tetap ≥ 3:1 untuk teks besar) |
| 7 | SaaS | Indikator langkah formulir Kontak berdesakan di ponsel | Header progres ditumpuk vertikal di ponsel; janji respons "1 hari kerja" diberi warna aksen |
| 8 | SaaS | Banner cookie menutupi ±40 % layar ponsel | Versi ringkas di ponsel (judul disembunyikan, teks lebih kecil, tombol tetap 44 px) |
| 9 | Juri | Gambar dengan efek clip-reveal tidak pernah muncul | Bug: elemen ter-*clip* 100 % tidak terdeteksi IntersectionObserver. Pengamat dipindah ke pembungkus tanpa clip; hero memakai pemicu langsung |
| 10 | SaaS | Kontras teks aksen kecil (eyebrow, kategori artikel) hanya 4,3:1 | Teks aksen kecil memakai `violet-600` (`#5429c4`, ≥ 7:1 di atas kabut); kuning kargo tidak dipakai sebagai teks di latar terang. Lighthouse Accessibility kini 100 |
| 11 | SaaS | Pembaca layar membaca angka counter dua kali / atribut ARIA tidak valid | Nilai akhir disediakan sebagai teks `sr-only`; angka animasi disembunyikan dari pembaca layar |
| 12 | SaaS | Urutan heading melompat (H1 → H3) di detail layanan | Judul section "Proses" menjadi H2 |
| 13 | Juri | Layar kosong sampai JavaScript selesai dimuat (±3 dtk di simulasi 4G lambat) sebelum preloader muncul | Preloader kini berupa HTML statis yang tampil sejak byte pertama, lalu diambil alih React tanpa kedipan. Total durasi ±1,3 dtk termasuk tirai keluar |
| 14 | SaaS | Desktop: tata letak hero bergeser saat font display termuat (CLS 0,15–0,21) | Font kritis di-*preload*; CLS kini 0,006 |
| 15 | SaaS | Mobile: satu *long task* ±650 ms saat seluruh beranda dirender sekaligus | Section di bawah lipatan dirender bertahap (satu per frame, transisi React); counter & preloader menulis langsung ke DOM; efek berbasis pegas tidak dibuat di layar sentuh. TBT 720 → ±220 ms |

## Panel admin

| # | Sudut pandang | Temuan | Perbaikan |
|---|---|---|---|
| 16 | SaaS | Kartu Kanban: nilai rupiah terpotong ke dua baris, kolom terlalu lebar sehingga papan perlu digulir jauh | Nilai `nowrap`, kolom minimal 15,5 rem, meta kartu membungkus rapi |
| 17 | Direktur | Kartu statistik dasbor 4 + 1 menyisakan baris yatim | Grid 5 kolom di layar lebar (1 / 3 / 5 responsif) |
| 18 | SaaS | Logo hilang di halaman login versi ponsel (panel visual disembunyikan) | Logo tampil di atas formulir di bawah 1024 px |
| 19 | SaaS | Breadcrumb halaman statis menampilkan kunci teknis ("home") | Breadcrumb dan judul memakai nama halaman ("Beranda") |
| 20 | Direktur | Super admin tanpa `ADMIN_PASSWORD` mendapat sandi acak yang tidak diketahui siapa pun | Seeder menampilkan sandi sementara sekali di terminal beserta peringatan untuk menggantinya |
| 21 | Direktur | Cadangan & sitemap terjadwal 02:00 UTC = 09:00 WIB, saat jam kerja | Jadwal dikunci ke zona Asia/Jakarta (02:00 & 02:30 WIB) |

## Yang sengaja **tidak** diubah

- **Preloader tetap ada** meskipun menurunkan skor *Speed Index*, karena brief memintanya. Preloader tampil hanya sekali per sesi, dapat dimatikan di **Pengaturan situs → Tampilan**, dan otomatis dilewati bila pengguna memilih *reduced motion*.
- **Kinerja mobile ±80 (bukan ≥ 90).** Sisa selisihnya berasal dari rendering sisi klien. Penutupnya adalah Inertia SSR, yang membutuhkan Node.js di server. Detail ada di README bagian Kinerja.
