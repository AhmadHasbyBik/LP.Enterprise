# Panduan Admin — Situs Rangka Bangun Nusantara

Panduan ini untuk tim pemasaran, editor konten, dan sales. Tidak perlu pengetahuan teknis.

**Alamat admin:** `https://domain-anda.co.id/admin`

---

## 1. Masuk & keamanan akun

1. Buka alamat admin, lalu isi email dan sandi.
2. **Wajib di minggu pertama:** klik inisial nama Anda di kanan atas → **Profil** → aktifkan **autentikasi dua faktor**. Pindai kode QR dengan Google Authenticator / Microsoft Authenticator, lalu **simpan kode pemulihan** di tempat aman.
3. Lupa sandi atau kehilangan ponsel? Hubungi Super Admin. Super Admin dapat mengatur ulang sandi dan menonaktifkan akun di **Pengaturan → Pengguna**.

### Siapa bisa apa

| Peran | Akses |
|---|---|
| **Super Admin** | Semua menu, termasuk pengguna, peran, pengaturan situs, log aktivitas, dan alat sistem |
| **Editor** | Semua konten (halaman, layanan, studi kasus, artikel, tim, klien, testimoni, FAQ), media, karier, pengaturan situs. **Tidak** bisa melihat data prospek |
| **Sales** | Hanya **Ringkasan** dan **CRM** (prospek & papan prospek) |

---

## 2. Ringkasan (dasbor)

Halaman pertama setelah login. Isinya:
- **Kartu angka:** prospek minggu ini, menunggu dihubungi, nilai pipeline (total estimasi nilai prospek yang masih berjalan), rasio deal 90 hari, dan lamaran kerja. Garis kecil di kartu menunjukkan tren mingguan.
- **Grafik prospek mingguan:** prospek masuk vs deal selama 12 minggu.
- **Sumber prospek** (90 hari) dan **prospek per layanan**.
- **Prospek terbaru**, dengan tombol WhatsApp langsung.
- **Ringkasan konten** (khusus Editor dan Super Admin).

---

## 3. CRM: mengelola prospek

Setiap formulir di halaman **Kontak** otomatis menjadi **prospek** berstatus **Baru**. Email pemberitahuan dikirim ke alamat yang diatur tim IT.

### Papan prospek (Kanban)
**CRM → Papan prospek.** Lima kolom: **Baru → Dihubungi → Negosiasi → Deal → Batal**.

- **Seret kartu** ke kolom lain untuk mengubah status. Tanggal "terakhir dihubungi" dan "ditutup" terisi otomatis.
- Tanpa mouse (atau di ponsel): pakai menu **Pindah** di bawah setiap kartu.
- Ikon di kartu: **WhatsApp** (membuka chat dengan pesan pembuka), **Email**.
- Filter di atas papan: per layanan, atau **Hanya milik saya**.
- Angka di kepala kolom adalah jumlah prospek dan total estimasi nilai.

### Detail prospek
Klik nama pada kartu atau baris untuk membuka detail:
- **Data kontak & kebutuhan:** perusahaan, jumlah karyawan, layanan diminati, anggaran, waktu mulai, pesan.
- **Asal prospek:** sumber, halaman masuk pertama, perujuk, dan UTM kampanye. Berguna untuk menilai iklan mana yang menghasilkan.
- **Tombol aksi:** **Ubah status**, **Tugaskan** (pilih penanggung jawab), **WhatsApp**, **Email**.
- **Catatan & aktivitas:** klik **Tambah catatan**, pilih jenisnya (Catatan, Telepon, Email, WhatsApp, Rapat), lalu tulis hasilnya. Catat setiap kontak agar rekan lain tahu riwayatnya.
- **Riwayat:** semua perubahan status dan penugasan tercatat otomatis (siapa dan kapan).

### Ekspor CSV
**CRM → Prospek → Ekspor** (semua sesuai filter), atau centang beberapa baris → **Ekspor terpilih**. File diproses di latar belakang. Setelah ±1 menit, tautan unduh muncul di **ikon lonceng** (kanan atas).

> **Kebiasaan baik:** hubungi prospek **Baru** maksimal 1 hari kerja, karena situs menjanjikan respons dalam 1 hari kerja. Pindahkan ke **Batal** lengkap dengan catatan alasannya, jangan dihapus. Data itu berguna untuk evaluasi.

---

## 4. Konten

Semua konten bersifat **dwibahasa**. Setiap formulir punya tab **Bahasa Indonesia** dan **English**. Isi bahasa Indonesia lebih dulu (wajib). Bila versi Inggris kosong, situs EN memakai teks Indonesia sementara.

### Status terbit (layanan, studi kasus, artikel, lowongan)
Di panel **Publikasi**:
- **Draf:** tersimpan, belum tampil di situs.
- **Terbit** dengan **Tanggal terbit** kosong atau sudah lewat: langsung tampil.
- **Terbit** dengan tanggal di masa depan: **terjadwal** dan tampil otomatis pada waktunya.

Tulisan di bawah kolom selalu menjelaskan status yang berlaku (mis. *"Terjadwal: tampil otomatis pada 3 Januari 2027, 09.00"*).

### Pratinjau sebelum terbit
Tombol **Pratinjau di situs** (kanan atas formulir) membuka halaman persis seperti di situs, termasuk draf, lewat tautan rahasia yang berlaku 30 menit. Tombol **Lihat di situs** membuka versi yang sudah tayang.

### Slug (alamat halaman)
Dibuat otomatis dari judul. Ubah hanya bila perlu, dan **jangan ubah slug konten yang sudah lama tayang** karena tautan lama dan peringkat Google bisa hilang.

### Urutan tampil
Di daftar **Layanan, Studi Kasus, Kategori Artikel, Tim, Klien & Mitra, Testimoni, FAQ, Lowongan**: klik ikon **urutkan** di atas tabel, seret baris, lalu klik selesai.

### Menu konten

| Menu | Isi | Catatan |
|---|---|---|
| **Halaman** | Teks Beranda, Tentang, Layanan, Studi Kasus, Wawasan, Karier, Kontak, Kebijakan Privasi | Tidak bisa ditambah/dihapus. Tab **Blok konten** berisi semua teks per bagian halaman (judul hero, angka statistik, langkah proses, dll.) |
| **Layanan** | Halaman layanan dan detailnya | Isi ringkasan, masalah yang diselesaikan, pendekatan, tahapan, FAQ, dan industri |
| **Studi Kasus** | Cerita klien: tantangan, solusi, hasil (angka) | Hasil berupa angka paling meyakinkan. Pastikan ada izin klien |
| **Artikel** + **Kategori Artikel** | Wawasan/blog | Daftar isi dibuat otomatis dari subjudul (H2/H3) |
| **Tim** | Profil direksi, manajer proyek & insinyur | Foto potret 4:5 terlihat paling rapi |
| **Klien & Mitra** | Logo di beranda | Logo SVG/PNG transparan. Tanpa logo, nama klien ditampilkan sebagai teks |
| **Testimoni** | Kutipan klien | Sertakan nama, jabatan, perusahaan, dan izin tertulis |
| **FAQ** | Pertanyaan umum (Kontak & layanan) | |

### Gambar & Pustaka Media
- Unggah JPG/PNG/WebP/AVIF, maks. 6 MB. Sistem otomatis membuat versi **WebP** berbagai ukuran (±1 menit).
- **Teks alternatif (alt) wajib diisi** untuk setiap gambar, ID dan EN. Tulis apa yang tampak di gambar, mis. *"Manajer proyek Rangka memeriksa sambungan rangka baja gudang di Cikarang"*. Teks alt membantu pengguna tunanetra dan SEO.
- **Media → Pustaka Media** menampilkan semua berkas. Dari sini Anda bisa memperbaiki alt text dan melihat di mana gambar dipakai.

### SEO per halaman
Setiap konten punya bagian **SEO**: judul SEO (ideal ≤ 60 karakter), deskripsi (ideal ≤ 160 karakter), gambar berbagi, dan opsi *noindex*. **Pratinjau Google & media sosial** di sebelahnya diperbarui saat Anda mengetik. Bila dikosongkan, sistem memakai judul dan ringkasan konten.

---

## 5. Karier

- **Karier → Lowongan:** buat lowongan (deskripsi, tanggung jawab, kualifikasi, lokasi, tipe kerja) dengan status terbit seperti konten lain.
- **Karier → Lamaran:** lamaran dari situs beserta CV (PDF/DOC/DOCX, maks. 5 MB). CV hanya bisa diunduh dari admin, tidak pernah publik. Ubah status lamaran dan tambahkan catatan penilaian.

---

## 6. Pengaturan situs

**Pengaturan → Pengaturan situs.** Perubahan langsung tampil di situs setelah **Simpan**.

| Tab | Isi |
|---|---|
| **Umum** | Nama perusahaan, tagline, deskripsi singkat |
| **Kontak & Cabang** | Telepon, WhatsApp (format `62812…`), email, jam kerja; daftar **cabang** (alamat, peta, jam buka) untuk halaman Kontak, footer, dan data Google |
| **Sosial Media** | LinkedIn, Instagram, YouTube, dll. (kosong = ikon disembunyikan) |
| **SEO & Analitik** | Gambar berbagi bawaan, verifikasi Google Search Console, **ID GA4** (`G-XXXX`) dan **Meta Pixel**, teks banner cookie. Skrip analitik hanya berjalan setelah pengunjung menekan **Setuju** |
| **Tampilan** | Preloader, kursor kustom, smooth scroll; video/gambar hero beranda (opsional) |

**Pengguna** (Super Admin): tambah anggota tim, pilih peran, nonaktifkan akun karyawan yang keluar (lebih aman daripada menghapus, karena riwayatnya tetap tercatat).

---

## 7. Sistem (Super Admin)

- **Log aktivitas:** siapa mengubah apa dan kapan, beserta perbandingan **sebelum → sesudah**. Gunakan untuk menelusuri perubahan yang tidak disengaja.
- **Alat sistem:**
  - **Buat ulang sitemap:** setelah menerbitkan banyak konten sekaligus (otomatis juga setiap malam).
  - **Bersihkan cache:** bila perubahan belum tampil di situs (jarang diperlukan).
  - **Cadangkan & unduh basis data:** cadangan instan; cadangan otomatis juga dibuat setiap malam pukul 02.30 WIB.
  - Panel status: versi PHP, mode, antrean, cadangan terakhir. Warna merah berarti hubungi tim IT.

---

## 8. Pertanyaan umum

**Perubahan saya tidak muncul di situs.** Pastikan status **Terbit** dan tanggal terbit tidak di masa depan. Muat ulang halaman situs dengan Ctrl/Cmd + Shift + R. Bila masih belum muncul, minta Super Admin menekan **Bersihkan cache**.

**Gambar tampak buram atau belum berubah.** Versi WebP sedang dibuat. Tunggu 1–2 menit.

**Email prospek tidak masuk.** Prospek tetap tersimpan di **CRM**. Periksa folder spam, lalu laporkan ke tim IT (antrean email diproses setiap menit oleh cron).

**Saya tidak sengaja menghapus sesuatu.** Hubungi Super Admin secepatnya. Data bisa dipulihkan dari cadangan harian, dan log aktivitas menunjukkan isi sebelum dihapus.
