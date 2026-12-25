# DESIGN-SYSTEM — Saka Fiskal

Sistem desain untuk situs publik dan panel admin. Arah visual ada di [BRAND-DIRECTION.md](BRAND-DIRECTION.md) (*Buku Besar Editorial*). Dokumen ini menjelaskan cara memakainya.

**Satu sumber token:** [`resources/css/tokens.css`](resources/css/tokens.css) (Tailwind v4 `@theme`). Token yang sama diimpor oleh tema admin [`resources/css/filament/admin/theme.css`](resources/css/filament/admin/theme.css), sementara palet Filament dipetakan di [`app/Filament/Support/Brand.php`](app/Filament/Support/Brand.php). Jika mengubah warna, ubah keduanya.

> **GANTI:** seluruh palet, logo, dan font di bawah adalah usulan untuk merek fiktif "Saka". Sesuaikan dengan identitas klien yang sebenarnya.

---

## 1. Warna

### Merek

Arah warna: **hitam pekat + lime/chartreuse**. Tinta dan kertas netral (tanpa rona hijau), lime menjadi aksen utama, dan skala merek `saka` adalah moss/chartreuse gelap yang dipakai hemat: permukaan besar berwarna tampil sebagai hitam tinta atau moss sangat gelap (`saka-950`) dengan detail lime, tidak pernah sebagai olive kusam.


| Token | Hex | Peran |
|---|---|---|
| `ink-950` | `#0a0b08` | Hitam pekat: teks utama, latar section gelap, tombol primer |
| `ink-800` | `#181a12` | Permukaan gelap kedua (sampul laporan, kartu di section gelap) |
| `paper-100` | `#f5f6f1` | Latar utama ("kertas") |
| `paper-50` | `#ffffff` | Kartu, permukaan terangkat |
| `paper-200` | `#e9ebe3` | Blok sekunder, placeholder gambar |
| `saka-600` | `#56700f` | Moss merek: grafik, garis fokus, aksen teks di atas kertas (5,2:1) |
| `saka-500` | `#7a951f` | Cahaya (glow) chartreuse di atas latar hitam |
| `saka-950` | `#1a2408` | Latar section "moss" (`data-tone="green"`: statistik, CTA, halaman terima kasih) |
| `lime-500` | `#8fc514` | Aksen: titik eyebrow, kursor, fokus, elemen grafis besar |
| `lime-600` | `#4b7f07` | Tombol aksen & grafik di atas kertas (4,46:1 di paper-100: jangan untuk teks kecil) |
| `lime-700` | `#3f6a09` | **Aksen untuk teks kecil** di atas kertas (5,9:1 di paper-100, 5,3:1 di paper-200); dipakai lewat `--site-accent-text` |
| `lime-400/300` | `#ade02f` / `#c6f05e` | Aksen di section gelap dan moss; `lime-300` juga menjadi bidang penuh (testimoni beranda) dengan teks hitam (15:1) |

### Netral

Skala `stone-50…900` adalah abu netral yang sedikit hangat (tanpa rona hijau). `stone-600` (`#61615a`) dipakai untuk teks sekunder di atas kertas (5,7:1). `stone-300` dipakai untuk teks sekunder di section gelap.

### Nada section (`data-tone`)

Setiap section dapat diberi `data-tone="dark"` atau `data-tone="green"` (nada "moss": latar `saka-950`). Variabel semantik lalu berganti otomatis:

| Variabel | Terang (default) | `dark` | `green` |
|---|---|---|---|
| `--site-bg` | paper-100 | ink-950 | saka-950 |
| `--site-fg` | ink-950 | paper-100 | paper-100 |
| `--site-muted` | stone-600 | stone-300 | saka-200 |
| `--site-accent` | saka-600 | lime-400 | lime-300 |
| `--site-line` | ink 12 % | paper 14 % | paper 16 % |

Komponen memakai variabel semantik (`text-[var(--site-muted)]`), bukan warna mentah, agar tetap benar di nada apa pun. Varian Tailwind `on-dark:` tersedia untuk pengecualian.

### Aturan kontras (WCAG 2.2 AA)
- Teks isi: tinta di atas kertas (≥ 16:1).
- Teks kecil berwarna aksen **wajib** memakai `lime-700` (terang) atau `lime-400` (gelap); di bidang lime gunakan teks hitam. `lime-500` hanya untuk elemen grafis atau teks ≥ 24 px.
- Jangan menaruh teks putih di atas `lime-500`. Tombol aksen memakai `lime-600`.
- Lighthouse Accessibility: 100 di beranda, detail layanan, dan artikel.

---

## 2. Tipografi

| Peran | Font | Catatan |
|---|---|---|
| Display / judul | **Geist Variable** | `.display` berat 600, tracking rapat (−0.035 s.d. −0.05em) |
| Aksen penekanan | **Fraunces Variable** italic (sumbu `opsz`) | `.em-accent`: kata penekanan miring, teks bergradasi moss → lime dengan kilau pelan (di hero beranda: tinta hitam dengan sapuan stabilo lime) |
| Teks & UI | **Geist Variable** | Isi, navigasi, formulir |
| Angka & label | **Geist Mono Variable** | `.num` (tabular, rapat), `.eyebrow` (huruf besar, spasi lebar) |

Semua font di-*self-host* via `@fontsource-variable` (tanpa Google Fonts, aman untuk CSP dan privasi). Fraunces dan Geist (latin) di-*preload* di `app.blade.php` agar tidak ada pergeseran tata letak saat font berganti.

### Skala fluida (360 → 1600 px)

| Token | Rentang | Pemakaian |
|---|---|---|
| `text-display-2xl` | 52 → 168 px | H1 beranda |
| `text-display-xl` | 44 → 112 px | H1 halaman |
| `text-display-lg` | 36 → 80 px | Judul section |
| `text-display-md` | 30 → 56 px | Subjudul besar, CTA band |
| `text-heading-lg` | 24 → 36 px | Judul kartu besar |
| `text-heading-md` | 20 → 26 px | Judul kartu |
| `text-body-lg` | 17 → 20 px | Lead / pengantar |
| `text-eyebrow` | 12 px, mono, +0,16em | Label section |

Panjang baris: 44–60 karakter untuk lead (`max-w-[44ch]`…`[56ch]`), dan `--container-prose` (42 rem) untuk artikel.

---

## 3. Grid, spasi, tata letak

- **Kontainer:** `.container-site`, maks. 90 rem, gutter fluida `--spacing-gutter` (20 → 56 px).
- **Grid:** `.grid-12`, 4 kolom di ponsel dan 12 kolom mulai 768 px. Tata letak editorial memakai komposisi asimetris (mis. label di kolom 1–3, isi di kolom 4–12).
- **Ritme vertikal:** `.section` = `--spacing-section` (80 → 176 px); blok di dalam section = `--spacing-section-sm`.
- **Garis ledger:** `.ledger-lines` dan `.ledger-columns` menjadi latar khas (garis rambut 1 px, `--site-line`), dan `hairline` untuk pembatas.
- **Breakpoint:** default Tailwind (`sm` 640, `md` 768, `lg` 1024, `xl` 1280). Desain diuji di 375 / 768 / 1440.

## 4. Radius & elevasi

| Radius | Nilai | Pemakaian |
|---|---|---|
| `xs` / `sm` | 2 / 4 px | Chip, kartu metrik |
| `md` | 10 px | Kartu, gambar, panel |
| `lg` / `xl` | 18 / 28 px | Modal, panel besar |
| `full` | — | Tombol (pil), avatar |

Elevasi dibuat hemat karena gaya editorial lebih mengandalkan garis daripada bayangan:
`shadow-e1` (input), `e2` (kartu hover), `e3` (elemen melayang: metrik hero, menu), `e4` (modal), `ring` (garis 1 px pengganti border).

## 5. Ikon, ilustrasi, foto

- **Ikon:** `lucide-react`, garis 1,5–2 px, ukuran 16/20/24. Ikon layanan dipilih admin dari daftar terkurasi (`ICONS` di `ContentBlocks`). Tanpa emoji dan tanpa ikon berwarna penuh.
- **Ilustrasi:** komposisi geometris "tiang & ledger" (lihat `components/art/generative-art.tsx` dan `PillarVisual` di hero): bidang datar dari palet merek, tanpa gradien neon atau 3D.
- **Foto:** tim dan klien nyata, cahaya alami, warna sedikit hangat. **Hindari** foto stok jabat tangan, gedung kaca, dan grafik palsu. Gambar contoh saat ini abstrak dan bertanda **GANTI**.
- Semua gambar unggahan otomatis dikonversi ke **WebP** (sm/md/lg/og) dan **wajib alt text** (divalidasi di admin).

## 6. Komponen inti

| Komponen | Berkas | Catatan |
|---|---|---|
| Tombol / tautan tombol | `components/ui/button.tsx` | Varian `primary`, `accent`, `outline`, `ghost`, `light`; ukuran `md` (44 px) / `lg` (56 px); ikon panah bergeser saat hover; `cta="lokasi"` → event `cta_click` |
| Eyebrow | `.eyebrow` / `.eyebrow-dot` | Selalu di atas judul section |
| Kartu layanan, kasus, artikel | `components/sections/cards.tsx` | Tilt 3D halus (desktop saja) |
| Page hero | `components/sections/page-hero.tsx` | Judul split-reveal + panel art opsional |
| CTA band | `components/sections/cta-band.tsx` | Section gelap, tombol utama + WhatsApp |
| Formulir | `components/ui/form.tsx` | Label selalu terlihat, galat di bawah field (`aria-describedby`), target sentuh ≥ 44 px |
| Rich text | `components/ui/rich-text.tsx` | Tipografi artikel, sudah disanitasi di server |

Status interaktif: *hover* (perubahan warna atau garis, 300 ms), *focus-visible* (outline lime 2 px, offset 3 px, tidak pernah dihilangkan), *disabled* (opasitas 50 %, tanpa pointer).

---

## 7. Motion

### Prinsip
1. **Bermakna, bukan dekoratif.** Gerak menuntun mata ke angka, judul, dan CTA. Tidak ada animasi memantul atau berputar.
2. **Masuk perlahan, keluar cepat.** Kurva utama `ease-saka-out` = `cubic-bezier(0.16, 1, 0.3, 1)` (expo-out).
3. **Konten tidak pernah menunggu animasi.** Teks lead dan CTA hero tampil sejak render pertama (hanya bergeser 10–16 px). Opasitas 0 tidak dipakai pada elemen LCP.
4. **Satu momen besar per layar.** Hero terang bergaya sampul laporan tahunan: headline serif Fraunces yang muncul per kata, garis rambut yang tergambar dari kiri, dan "sampul laporan klien" (gambar garis empat saka guru yang tergambar perlahan). Section lain cukup memakai reveal halus: garis kepala bab, kolom tahap yang muncul berurutan, dan pelat gambar layanan yang berganti dengan *clip-reveal*.
5. **Gulir tidak pernah dibajak.** Tidak ada section yang dipin atau digulir horizontal oleh scroll vertikal. Header berupa pil terang yang selalu terlihat (tidak disembunyikan saat menggulir dan tidak berganti warna per section); yang berubah hanya bayangan dan garis progres baca di tepi bawahnya.

### Token

| Durasi | Nilai | Untuk |
|---|---|---|
| `instant` | 120 ms | Umpan balik tekan |
| `fast` | 200 ms | Hover kecil |
| `base` | 400 ms | Transisi UI |
| `slow` | 700 ms | Reveal blok, transisi halaman |
| `slower` | 1100 ms | Split-text judul |
| `cinematic` | 1600 ms | Garis ledger hero |

| Kurva | Nilai | Untuk |
|---|---|---|
| `ease-saka-out` | `0.16, 1, 0.3, 1` | Hampir semua reveal |
| `ease-saka-in-out` | `0.65, 0, 0.35, 1` | Elemen yang bergerak bolak-balik |
| `ease-saka-emphasis` | `0.83, 0, 0.17, 1` | Tirai (preloader, transisi halaman) |

Stagger: kata 0,045–0,06 dtk; baris 0,1–0,12 dtk; kartu 0,08 dtk.

### Pembagian pustaka
- **Framer Motion** (`LazyMotion` + `m.*`, mode *strict*): reveal, split-text, clip-reveal gambar, transisi halaman, magnetik, tilt.
- **GSAP + ScrollTrigger**: **hanya** untuk animasi yang di-*scrub* (timeline Tentang). Dimuat dinamis lewat `lib/gsap.ts`; posisi trigger dihitung ulang otomatis (debounce) setiap kali tinggi halaman berubah, misalnya saat bagian `Deferred` atau gambar selesai dimuat.
- **Tanpa pin**: beranda tidak memakai pin GSAP. Satu-satunya elemen *sticky* adalah pelat gambar layanan (CSS `position: sticky`), sehingga tidak ada *pin-spacer* yang bisa salah hitung dan menimpa section lain.
- **Lenis**: smooth scroll khusus roda mouse/trackpad (*fine pointer*). Layar sentuh memakai scroll bawaan.

### Preloader
Hanya kunjungan pertama per sesi. Versi statisnya ada di `app.blade.php` dan tampil sejak HTML tiba, lalu diambil alih komponen React di frame yang sama. Hitungan 0→100 selesai ±0,8 dtk sejak navigasi, ditutup tirai 0,5 dtk. Bisa dimatikan di **Admin → Pengaturan → Tampilan**.

### Reduced motion & perangkat lemah
- `prefers-reduced-motion: reduce` → semua reveal tampil langsung, split-text menjadi teks biasa, tanpa preloader, parallax, Lenis, kursor, atau marquee bergerak (CSS juga memotong durasi animasi menjadi 0,01 ms).
- **Perangkat lemah** (≤ 4 core, RAM ≤ 2 GB, *Save-Data*, atau jaringan 2G): kursor kustom, magnetik, tilt, parallax berlapis, dan Lenis dimatikan, tetapi reveal ringan tetap berjalan.
- **Layar sentuh**: tanpa kursor kustom, magnetik, tilt, maupun Lenis. Pegas framer-motion bahkan tidak dibuat.

### Anggaran kinerja
- Animasi hanya pada `transform`, `opacity`, dan `clip-path`. Tidak ada animasi `width`/`top`/`filter`.
- Angka yang berjalan (counter, preloader) ditulis langsung ke DOM, bukan `setState` per frame.
- Section di bawah lipatan pada pemuatan pertama dirender bertahap oleh `components/motion/deferred.tsx`, satu section per frame sebagai transisi React, agar tidak ada *long task*.
- `will-change` hanya pada elemen yang sedang dianimasikan (kata split-text).

---

## 8. Panel admin (Filament)

Tema admin mengikuti sistem yang sama dengan nada yang lebih tenang:
- Sidebar tinta gelap berupa panel membulat yang melayang di desktop, grup navigasi selalu terbuka (tanpa tombol chevron), scrollbar tipis tanpa tombol panah, item aktif bergradasi moss chartreuse dengan indikator lime; latar kertas; judul halaman Geist rapat; label dan angka Geist Mono.
- Permukaan memakai garis rambut (bukan bayangan tebal); kartu statistik dengan sparkline moss merek.
- Login dua kolom: panel visual tiang dan ledger di kiri, formulir di kanan.
- Empty state memakai ilustrasi garis dan kalimat ajakan, bukan "No records found".
- Palet Filament: `primary` = moss saka (`#56700f`), `danger` = lime, `gray` = stone hangat, `warning` = oker `#C98A1B`, `success` = `#3A9A62`, `info` = petrol `#3B7D8F`.
- Warna status prospek: Baru (info/sky), Dihubungi (warning/amber), Negosiasi (primary/moss saka), Deal (success/hijau), Batal (danger/merah).

## 9. Suara & penulisan

Lihat bagian 6 di [BRAND-DIRECTION.md](BRAND-DIRECTION.md). Ringkasnya: "Anda", kalimat pendek, angka lebih dulu, dan CTA spesifik ("Jadwalkan konsultasi 30 menit").

## Animasi (pembaruan visual)

- `.aurora` / `.aurora-slow`: cahaya latar yang bergeser perlahan (hero, CTA, page hero, testimoni, proses).
- `.beam`: garis cahaya berputar di tepi panel (tersedia untuk halaman lain; beranda editorial tidak memakainya).
- `.spotlight`: sorotan mengikuti kursor di kartu (alasan, layanan, studi kasus); dipasang lewat `lib/spotlight.ts`, satu listener untuk seluruh halaman.
- `.btn-shine`: kilau menyapu tombol saat hover. `.float-y`: chip metrik melayang. `.grow-x`: garis aksen angka hero.
- Hero: paralaks halus pada sampul laporan (bergeser dan sedikit miring saat digulir).
- Semua animasi mati otomatis untuk `prefers-reduced-motion` dan perangkat lemah.

## Beranda editorial ("laporan tahunan")

Beranda Saka ditata seperti laporan tahunan firma penasihat, bukan halaman arahan berkartu:

| Section | Pola |
|---|---|
| Hero | Latar kertas terang, baris kepala bergaris rambut, headline serif besar (baris terakhir miring & bertakuk), sampul laporan hitam tinta bergaris lime di kanan, lalu tabel **Ikhtisar kinerja** dengan angka serif tabular dan garis ganda penutup. Jika admin mengisi video/poster hero, media itu tampil di dalam sampul. |
| Mengapa Saka | Pernyataan serif dengan tanda kutip menggantung, paragraf dua kolom berhuruf awal besar (`.drop-cap`), prinsip kerja dalam kolom bernomor Romawi yang dipisah garis rambut, masing-masing dengan catatan pinggir (paraf, rincian biaya, jejak waktu). |
| Layanan | Daftar isi bernomor dengan judul serif; pelat gambar *sticky* di kiri berganti mengikuti baris yang disorot atau difokus. |
| Cara kerja | Tabel buku besar gelap: garis tebal di atas, empat kolom tahap bernomor Romawi, garis ganda penutup. |
| Studi kasus | Halaman sorotan dengan angka hasil raksasa + pelat bergambar berketerangan "Gb.", lalu **Register perkara** berbentuk tabel. |
| Testimoni | Bidang lime penuh dengan teks hitam: kutipan serif miring besar, indeks narasumber bernomor sebagai baris catatan kaki (ponsel: deret nomor). |

Setiap section dibuka komponen `Chapter` (`§ 01`, `§ 02`, …) yang nomornya mengikuti section yang benar-benar tampil. Kelas pendukung: `.serif-display`, `.serif-italic`, `.figure`, `.rule-double`, `.leader`, `.drop-cap`, dan variabel `--site-accent-text` (aksen teks kecil yang lolos AA di setiap nada).
