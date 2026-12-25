# Rangka Bangun Nusantara — Situs Perusahaan & Panel Admin

Situs perusahaan dwibahasa (ID/EN) dengan panel admin kustom. Dibuat untuk hosting **cPanel** (PHP + MySQL, tanpa Node.js di server).

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP ≥ 8.3), MySQL/MariaDB |
| Frontend publik | Inertia.js v3 + React 19 + TypeScript + Tailwind CSS v4 |
| Motion | Framer Motion, GSAP + ScrollTrigger (dimuat dinamis), Lenis |
| Admin | Filament 5 (`/admin`) + Filament Shield (peran & izin) |
| Konten | spatie/laravel-translatable, medialibrary (WebP otomatis), activitylog, sitemap, backup |

Dokumen lain:
- [BRAND-DIRECTION.md](BRAND-DIRECTION.md): arah merek, persona, peta situs
- [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md): token, tipografi, motion, aturan aksesibilitas
- [PANDUAN-ADMIN.md](PANDUAN-ADMIN.md): panduan harian untuk tim (non-teknis)
- [docs/SKRIP-VIDEO-ADMIN.md](docs/SKRIP-VIDEO-ADMIN.md): skrip video tutorial admin 5 menit
- [docs/KRITIK-DAN-PERBAIKAN.md](docs/KRITIK-DAN-PERBAIKAN.md): hasil tinjauan kritis & perbaikan yang diterapkan

> **Konten contoh.** Semua teks, angka, nama klien, testimoni, dan gambar adalah contoh untuk perusahaan fiktif "Rangka Bangun Nusantara" dan bertanda **GANTI**. Lihat [Daftar GANTI](#daftar-ganti) sebelum situs diluncurkan.

---

## 1. Menjalankan di komputer lokal

Prasyarat: PHP 8.3+ (ekstensi `intl`, `gd` dengan WebP, `pdo_mysql`/`pdo_sqlite`, `mbstring`, `fileinfo`, `zip`, `exif`), Composer 2, Node.js 20+, MySQL 8 / MariaDB 10.6+ (atau SQLite untuk mencoba cepat).

```bash
composer install
npm install
cp .env.example .env            # lalu sesuaikan: APP_ENV=local, APP_DEBUG=true, APP_URL=http://127.0.0.1:8000, DB_*
php artisan key:generate
php artisan migrate --seed      # ±2–3 menit: membuat konten contoh + konversi gambar WebP
php artisan storage:link
composer dev                    # server Laravel + Vite + antrean sekaligus
```

Buka `http://127.0.0.1:8000` (situs) dan `http://127.0.0.1:8000/admin` (admin).

Di lingkungan **non-produksi**, seeder juga membuat akun demo per peran dan contoh prospek CRM:

| Peran | Email | Sandi |
|---|---|---|
| Super Admin | nilai `ADMIN_EMAIL` | nilai `ADMIN_PASSWORD` |
| Editor | `editor@rangkabangun.co.id` | `Demo!2026rangka` |
| Sales | `sales@rangkabangun.co.id`, `sinta@rangkabangun.co.id` | `Demo!2026rangka` |

Akun demo dan prospek contoh **tidak** dibuat bila `APP_ENV=production`.

### Pengujian

```bash
php artisan test                # 38 uji fitur (SQLite in-memory): halaman, formulir, peran, admin
npx playwright install chrome   # sekali saja
php artisan serve &             # Playwright memakai http://127.0.0.1:8000
npx playwright test             # E2E: halaman, tautan rusak, ganti bahasa, formulir, admin, Kanban, screenshot
npx tsc --noEmit                # pemeriksaan tipe TypeScript
```

---

## Memilih bahasa situs

Satu kode untuk dua edisi. Tentukan di `.env` **sebelum** `php artisan migrate --seed`:

| | `SITE_EDITION=id` (bawaan) | `SITE_EDITION=intl` |
|---|---|---|
| Bahasa di `/` | Indonesia | Inggris |
| Bahasa kedua | Inggris di `/en` | Indonesia di `/id` |
| Panel admin & email notifikasi | Indonesia (`/admin/prospek`) | Inggris (`/admin/leads`) |
| Konten contoh | `database/seeders/content/` | `database/seeders/content/intl/` |
| Mata uang, negara, zona waktu | Rp, Indonesia, WIB | $, Amerika Serikat, `America/Chicago` |
| Kontak utama | WhatsApp & formulir | Formulir (WhatsApp opsional, tersembunyi selama nomornya kosong) |

- Zona waktu, negara, dan mata uang bisa diganti lewat `SITE_TIMEZONE`, `SITE_COUNTRY`, `SITE_COUNTRY_NAME`, dan `SITE_CURRENCY_SYMBOL`.
- Setelah mengubah `.env` di server: `php artisan cache:clear && php artisan config:cache && php artisan route:cache`. `npm run build` tidak perlu diulang.
- Mengganti edisi pada situs yang sudah berisi konten tidak menerjemahkan isinya. Untuk situs baru, jalankan `php artisan migrate:fresh --seed` (**menghapus semua data**).
- Terjemahan panel admin ada di `lang/intl/en.json`; teks antarmuka khusus edisi ini di `lang/intl/{en,id}/site.php`. Teks admin baru cukup dibungkus `__('…')` lalu ditambahkan ke `en.json`; `tests/Feature/Intl` memeriksa kelengkapannya.
- Gambar contoh berbahasa Inggris diambil dari `database/seeders/assets/en/` bila ada, selain itu dari `database/seeders/assets/`.
- Akun demo edisi internasional: editor `megan@rangkabuild.example`, sales `ryan@rangkabuild.example` dan `sofia@rangkabuild.example` (sandi sama dengan edisi Indonesia).
- Penanda konten contoh yang harus diganti di edisi ini: `REPLACE:`. Panduan admin berbahasa Inggris: [ADMIN-GUIDE.md](ADMIN-GUIDE.md).

## 2. Deploy ke cPanel

Karena server tidak menjalankan Node.js, **aset frontend dibangun di komputer Anda** lalu diunggah.

### 2.1 Siapkan paket di komputer lokal

```bash
npm ci
npm run build                          # menghasilkan public/build (wajib ikut diunggah)
composer install --no-dev --optimize-autoloader
```

Kompres seluruh folder proyek **kecuali**: `node_modules/`, `.env`, `tests/`, `docs/screenshots/`, `storage/logs/*`, `storage/framework/{cache,sessions,views}/*`, `public/storage` (symlink, dibuat ulang di server), `database/database.sqlite`.

> Setelah deploy, jalankan lagi `composer install` (tanpa `--no-dev`) di lokal agar alat pengembangan kembali tersedia.

### 2.2 Siapkan cPanel

1. **Versi PHP:** *MultiPHP Manager* → domain → **PHP 8.3** atau lebih baru.
   *Select PHP Version / PHP Extensions* → aktifkan `intl`, `gd`, `pdo_mysql`, `mbstring`, `fileinfo`, `zip`, `exif`, `bcmath`.
   *MultiPHP INI Editor*: `memory_limit = 256M`, `upload_max_filesize = 16M`, `post_max_size = 20M`.
2. **Database:** *MySQL® Databases* → buat database dan user, beri user **ALL PRIVILEGES** pada database tersebut.
3. **Unggah:** *File Manager* → unggah zip ke `/home/USERCPANEL/` (di **luar** `public_html`), lalu ekstrak, misalnya ke `/home/USERCPANEL/rangka`.
4. **Document root:** *Domains* → domain → *Manage* → ubah **Document Root** menjadi `rangka/public`.
   Bila hosting tidak mengizinkan, ganti `public_html` dengan symlink lewat Terminal:
   ```bash
   mv ~/public_html ~/public_html.bak && ln -s ~/rangka/public ~/public_html
   ```
5. **SSL:** *SSL/TLS Status* → jalankan **AutoSSL**. Lalu di *Domains*, aktifkan **Force HTTPS Redirect**.

### 2.3 Konfigurasi & instalasi (cPanel → Terminal)

```bash
cd ~/rangka
cp .env.example .env
nano .env        # isi semua baris bertanda GANTI: APP_URL, DB_*, MAIL_*, ADMIN_*, LEAD_NOTIFICATION_EMAIL
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force          # peran & izin, super admin dari .env, konten contoh (GANTI)
php artisan storage:link
php artisan optimize                 # cache config, route, view, event
php artisan filament:optimize        # cache komponen & ikon Filament
chmod -R 775 storage bootstrap/cache
```

> Bila perintah `php` di Terminal bukan PHP 8.3, pakai jalur lengkap, misalnya `/opt/cpanel/ea-php83/root/usr/bin/php artisan …`.
> Bila `ADMIN_PASSWORD` dikosongkan, seeder menampilkan sandi sementara **sekali** di terminal. Simpan sandi itu, lalu langsung ganti setelah login.

### 2.4 Cron (wajib)

*Cron Jobs* → **Once Per Minute** (`* * * * *`):

```
cd /home/USERCPANEL/rangka && /opt/cpanel/ea-php83/root/usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

Satu cron ini menjalankan:

| Tugas | Jadwal |
|---|---|
| Antrean: email notifikasi prospek/lamaran, konversi gambar WebP | tiap menit |
| `site:sitemap`: buat ulang `public/sitemap.xml` | 02:00 WIB |
| `site:backup-db`: cadangan database `.sql.gz` (disimpan 14 hari) | 02:30 WIB |
| Pembersihan log aktivitas & notifikasi lama | mingguan |
| Pembersihan job gagal > 30 hari | harian |

**Tanpa cron, email notifikasi dan gambar WebP tidak akan diproses.**

### 2.5 Pemeriksaan setelah deploy

- [ ] `https://domain/` dan `https://domain/en` (edisi internasional: `/id`) tampil; ganti bahasa membuka halaman padanan
- [ ] Login `https://domain/admin` → menu profil (kanan atas) → **Profil** → aktifkan **autentikasi dua faktor**
- [ ] Kirim formulir di `/kontak` → prospek muncul di **CRM → Papan prospek** dan email notifikasi masuk (±1 menit)
- [ ] Unggah gambar di admin → versi WebP muncul setelah ±1 menit
- [ ] **Admin → Alat sistem**: versi PHP, mode produksi, tautan storage, antrean, dan job gagal berstatus hijau; klik **Cadangkan & unduh basis data**. Status *Sitemap* dan *Cadangan terakhir* menjadi hijau setelah cron berjalan malam pertama
- [ ] `https://domain/sitemap.xml` dan `https://domain/robots.txt` dapat dibuka
- [ ] Daftarkan sitemap di Google Search Console; isi ID GA4/Pixel di **Pengaturan situs → SEO & Analitik** (aktif hanya setelah pengunjung menyetujui cookie)

### 2.6 Memperbarui situs

```bash
# lokal
npm run build && composer install --no-dev --optimize-autoloader
# unggah berkas yang berubah (minimal: app/, config/, database/, resources/, routes/, public/build/, vendor/ bila dependensi berubah)

# server (Terminal)
cd ~/rangka
php artisan down --render="errors::503"
php artisan migrate --force
php artisan optimize:clear && php artisan optimize && php artisan filament:optimize
php artisan up
```

---

## 3. Cadangan & pemulihan

- **Otomatis:** `site:backup-db` setiap hari pukul 02:30 WIB ke `storage/app/private/backups/` (14 hari terakhir). Ditulis dengan PHP murni, sehingga tidak butuh `mysqldump` atau `exec`.
- **Manual:** **Admin → Alat sistem → Cadangkan & unduh basis data** (khusus Super Admin, tercatat di log aktivitas).
- **Berkas unggahan:** ada di `storage/app/public/`. Sertakan folder ini dalam cadangan cPanel (*Backup* / *JetBackup*).
- **Pulihkan:** `gunzip -c backup.sql.gz | mysql -u USER -p NAMA_DB`, atau impor lewat *phpMyAdmin*.

## 4. Keamanan

- `APP_DEBUG=false` dan `APP_ENV=production` di server. `.env` berada di luar document root.
- Header keamanan (CSP bernonce, HSTS di HTTPS, X-Frame-Options, Referrer-Policy, Permissions-Policy) diatur di `app/Http/Middleware/SecurityHeaders.php`.
- Formulir publik: Form Request, sanitasi HTML, honeypot, pembatasan 5/menit & 30/hari per IP. Bila situs di belakang Cloudflare/proxy, isi `TRUSTED_PROXIES=*` di `.env` agar yang dihitung IP pengunjung asli, bukan IP proxy. Unggahan CV disimpan privat (tidak bisa diakses lewat URL) dan diperiksa tipe/ukurannya.
- Admin: peran Super Admin / Editor / Sales, 2FA (aplikasi authenticator), log aktivitas dengan diff perubahan, akun dapat dinonaktifkan.
- Sandi produksi minimal 12 karakter, kombinasi huruf besar/kecil, angka, dan simbol, serta dicek terhadap daftar sandi bocor.

## 5. Kinerja

- Aset dibangun dengan hash dan di-cache 1 tahun. Kompresi Brotli/Gzip dan header cache sudah diatur di `public/.htaccess` (butuh `mod_deflate`/`mod_brotli` dan `mod_headers`, yang umumnya aktif di cPanel).
- Konten situs di-cache dan dibersihkan otomatis setiap kali data diubah di admin.
- Hasil Lighthouse (build produksi + kompresi, 17 Des 2026):

| Halaman | Mobile (Perf / A11y / BP / SEO) | Desktop (Perf / A11y / BP / SEO) |
|---|---|---|
| Beranda | 80 / 100 / 100 / 100 | 99 / 100 / 100 / 100 |
| Detail layanan | 83 / 100 / 100 / 100 | 99 / 100 / 100 / 100 |
| Artikel | 78 / 100 / 100 / 100 | 98 / 100 / 100 / 100 |

  Skor kinerja mobile tertahan di ±80 karena halaman dirender di browser (tanpa SSR): LCP simulasi ±3,5–4 dtk di jaringan 4G lambat. Untuk mencapai ≥ 90 di mobile, aktifkan **Inertia SSR**. SSR butuh proses Node.js yang berjalan terus, sehingga hanya bisa dipakai bila hosting menyediakan *Setup Node.js App* atau di VPS.

## 6. Struktur proyek (ringkas)

```
app/
  Filament/            Panel admin: Resources, Pages (Dasbor, Papan prospek, Pengaturan situs, Alat sistem), Widgets, Support
  Http/Controllers/Site/  Controller halaman publik
  Http/Middleware/     SetLocale, SecurityHeaders, HandleInertiaRequests
  Models/ Observers/ Notifications/ Support/ (Settings, ContentCache, DatabaseDump, Localized)
config/site.php        Peta rute ID/EN, akun admin awal, email notifikasi
database/seeders/      Peran, pengguna, konten contoh (content/*.php), demo CRM
resources/js/          React: pages/, components/{layout,motion,sections,ui}, lib/
resources/css/         tokens.css (token desain), app.css, filament/admin/theme.css
resources/views/       app.blade.php (SEO & JSON-LD dirender di server), tampilan Filament kustom
routes/web.php         Rute publik dwibahasa · routes/console.php: jadwal cron
tests/                 Feature (PHPUnit) & e2e (Playwright)
```

## Daftar GANTI

Sebelum peluncuran, ganti semua konten contoh berikut (sebagian besar lewat admin, tanpa kode):

| Apa | Di mana |
|---|---|
| Nama merek, logo, favicon, gambar OG | `resources/js/components/ui/logo.tsx`, `resources/views/filament/components/brand-logo.blade.php`, `public/favicon.*`, `public/images/*`, **Pengaturan situs → SEO & Analitik** |
| Palet & font | `resources/css/tokens.css`, `app/Filament/Support/Brand.php` |
| Profil perusahaan, alamat cabang, telepon, WhatsApp, email, jam kerja, media sosial | **Admin → Pengaturan situs** |
| Teks semua halaman (beranda, tentang, kontak, privasi, dll.) | **Admin → Konten → Halaman** |
| Layanan, studi kasus, artikel, lowongan, tim, klien, testimoni, FAQ | Menu **Konten** di admin |
| Gambar contoh abstrak | Unggah foto asli lewat admin |
| Angka klaim (jumlah klien, nilai restitusi, dll.) | **Halaman → Beranda/Tentang → Blok konten**. Pastikan angkanya dapat dipertanggungjawabkan |
| Kebijakan privasi | **Halaman → Kebijakan Privasi** (sebaiknya ditinjau konsultan hukum) |
| Email & sandi admin, email notifikasi | `.env`: `ADMIN_*`, `LEAD_NOTIFICATION_EMAIL` |
| GA4 / Meta Pixel / verifikasi Search Console | **Pengaturan situs → SEO & Analitik** |
