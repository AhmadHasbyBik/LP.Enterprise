# DESIGN-SYSTEM — Arus Logistik

Sistem desain untuk situs publik dan panel admin. Arah visual ada di [BRAND-DIRECTION.md](BRAND-DIRECTION.md) (*Peta Rute*). Dokumen ini menjelaskan cara memakainya.

**Satu sumber token:** [`resources/css/tokens.css`](resources/css/tokens.css) (Tailwind v4 `@theme`). Tema admin [`resources/css/filament/admin/theme.css`](resources/css/filament/admin/theme.css) memakai nilai yang sama lewat variabel `--ar-*`, sementara palet Filament dipetakan di [`app/Filament/Support/Brand.php`](app/Filament/Support/Brand.php). Jika mengubah warna, ubah ketiganya.

> **GANTI:** seluruh palet, logo, dan font di bawah adalah usulan untuk merek fiktif "Arus". Sesuaikan dengan identitas klien yang sebenarnya.

---

## 1. Warna

### Merek

| Token | Hex | Peran |
|---|---|---|
| `ink-950` | `#0E0A1A` | Tinta ungu-hitam malam: teks utama, latar section gelap, tombol primer, preloader |
| `paper-100` | `#F2F0F7` | Latar utama ("kabut", putih keunguan/lavender) |
| `paper-50` | `#FAF9FC` | Kartu, permukaan terangkat, kartu pelacakan hero |
| `paper-200` | `#E5E2EE` | Blok sekunder, placeholder gambar, trek bilah progres |
| `violet-600` | `#5429C4` | Ungu Arus (violet), **warna merek**: teks aksen di latar terang, tautan artikel, bilah progres, `primary` admin |
| `violet-700` | `#4721A6` | Latar section `ocean` (statistik, CTA band), panel peta hero, hover tombol primer |
| `violet-800` / `900` | `#3A1B85` / `#2D1766` | Bukti layanan, tirai transisi halaman, panel login admin |
| `cargo-400` | `#FFCA1F` | Kuning kargo: sorot judul, seleksi teks, titik asal logo, kiriman bergerak, kartu metrik, tombol aksen |
| `cargo-500` | `#F5B400` | Batang preloader, garis tirai, aksen admin |
| `cargo-300` | `#FFD84A` | Aksen di section `ocean`, tautan di section gelap |
| `cargo-600` | `#8A6100` | Satu-satunya kuning yang boleh menjadi garis/teks di latar terang (±4,9:1), mis. garis field galat |

### Netral

Skala `stone-50…900` adalah abu kabut yang sedikit biru. `stone-600` (`#565B6B`) dipakai untuk teks sekunder di atas kabut (±6:1), `stone-700` untuk lead hero (±8,2:1), dan `stone-300` untuk teks sekunder di section gelap (±10,6:1). Skala `ink-600…950` dipakai untuk permukaan gelap bertingkat.

### Nada section (`data-tone`)

Setiap section dapat diberi `data-tone="dark"` atau `data-tone="ocean"`. Variabel semantik lalu berganti otomatis:

| Variabel | Terang (default) | `dark` | `ocean` |
|---|---|---|---|
| `--site-bg` | paper-100 | ink-950 | violet-700 |
| `--site-fg` | ink-950 | paper-100 | paper-50 |
| `--site-muted` | stone-600 | stone-300 | violet-100 |
| `--site-accent` | **violet-600** | **cargo-400** | **cargo-300** |
| `--site-line` | tinta 12 % | kabut 13 % | kabut 18 % |

Komponen memakai variabel semantik (`text-[var(--site-muted)]`), bukan warna mentah, agar tetap benar di nada apa pun. Varian Tailwind `on-dark:` tersedia untuk pengecualian. Pola pemakaian: `dark` untuk hero beranda dan semua hero halaman dalam, panel layanan beranda, panel proses/visi/tim/manfaat/lamaran/cabang di halaman dalam, ubin solusi studi kasus, halaman terima kasih (gaya pelacakan), menu ponsel, footer, dan 404; `ocean` untuk CTA band dan ubin aksen (pendekatan layanan, ubin bento ungu).

### Aturan kontras (WCAG 2.2 AA)
- Teks isi: tinta di atas kabut (±17:1).
- **Aksen berganti warna menurut latar.** Di latar terang `--site-accent` adalah `violet-600` (±8:1 di atas `paper-50`, ±7,5:1 di atas `paper-100`, AAA); di section gelap dan `ocean` menjadi kuning (`cargo-400` ±12,6:1 di atas tinta, `cargo-300` ±7,4:1 di atas `violet-700`). Karena itu titik eyebrow, garis bullet, dan garis kutipan berubah sendiri dari ungu ke kuning.
- **Kuning tidak pernah menjadi warna teks di latar terang.** `cargo-400` di atas kabut hanya ±1,35:1 dan `cargo-500` ±1,6:1. Di latar terang kuning hanya dipakai sebagai **latar dengan teks tinta** (±12,6:1): sorot `.display em`, chip status, kartu metrik, tombol aksen, seleksi teks.
- Jangan menaruh teks putih di atas kuning (±1,5:1). Teks putih/kabut di atas `violet-600…800` aman (≥ 8:1).
- Cincin fokus memakai `violet-600` di latar terang (≥ 7:1) dan berganti ke `cargo-400` di section `dark`/`ocean`, sehingga kontras non-teks 3:1 terpenuhi di semua tone.
- Target Lighthouse Accessibility: 100 di beranda, detail layanan, dan artikel.

---

## 2. Tipografi

| Peran | Font | Catatan |
|---|---|---|
| Display / judul | **Bricolage Grotesque Variable** (sumbu `wdth`, `wght`, `opsz`) | `.display` → `font-stretch: 90%`, berat 700, `opsz` 96; kata penekanan **tidak miring**, tetapi diberi blok sorot kuning kargo setinggi 0,78em seperti label pengiriman, teks tetap tinta, tetap utuh saat terpotong baris |
| Teks & UI | **Instrument Sans Variable** | Isi, navigasi, formulir; `ss02` aktif |
| Angka & label | **Martian Mono Variable** | `.num` (tabular, rapat −0,06em), `.eyebrow` (huruf besar, spasi lebar), kode hub dan nomor resi |

Semua font di-*self-host* via `@fontsource-variable` (tanpa Google Fonts, aman untuk CSP dan privasi). Bricolage memakai berkas `standard` agar sumbu lebar dan ukuran optik tersedia. Bricolage (latin) dan Instrument Sans (latin) di-*preload* di `app.blade.php` agar tidak ada pergeseran tata letak saat font berganti. Wordmark logo memakai Bricolage 90 %, berat 760, `opsz` 48, huruf kecil; judul artikel (`.prose-site h2`) 90 % berat 680, kutipan 92 % berat 500.

### Skala fluida (360 → 1600 px)

| Token | Rentang | Pemakaian |
|---|---|---|
| `text-display-2xl` | 52 → 168 px | H1 beranda |
| `text-display-xl` | 44 → 112 px | H1 halaman |
| `text-display-lg` | 36 → 80 px | Judul section |
| `text-display-md` | 30 → 56 px | Subjudul besar, testimoni |
| `text-heading-lg` | 24 → 36 px | Judul kartu besar |
| `text-heading-md` | 20 → 26 px | Judul kartu |
| `text-body-lg` | 17 → 20 px | Lead / pengantar |
| `text-eyebrow` | 12 px, mono, +0,16em | Label section |

Panjang baris: 44–60 karakter untuk lead (`max-w-[44ch]`…`[56ch]`), dan `--container-prose` (42 rem) untuk artikel.

---

## 3. Grid, spasi, tata letak

- **Kontainer:** `.container-site`, maks. 90 rem, gutter fluida `--spacing-gutter` (20 → 56 px).
- **Grid:** `.grid-12`, 4 kolom di ponsel dan 12 kolom mulai 768 px. Tata letak memakai komposisi asimetris (mis. label di kolom 1–3, isi di kolom 4–12), seperti kolom keterangan pada manifes pengiriman.
- **Ritme vertikal:** `.section` = `--spacing-section` (80 → 176 px); blok di dalam section = `--spacing-section-sm`.
- **Grid titik peta:** `.grid-lines` (titik 1,75 rem, seperti peta rute) dan `.column-lines` (garis kolom grid 12) menjadi latar khas dengan warna `--site-line`; `hairline` untuk pembatas.
- **Marka rute:** `.route-dash` (garis putus-putus kuning kargo 3 px, 14 px garis + 10 px celah) hanya untuk aksen kecil: jalur asal–tujuan di kartu pelacakan, penanda, pemisah.
- **Breakpoint:** default Tailwind (`sm` 640, `md` 768, `lg` 1024, `xl` 1280). Desain diuji di 375 / 768 / 1440.

## 4. Radius & elevasi

| Radius | Nilai | Pemakaian |
|---|---|---|
| `xs` / `sm` | 2 / 6 px | Fokus, label di atas gambar, blok kontainer CTA, pesan galat |
| `md` | 12 px | Kartu, gambar, kartu pelacakan & metrik hero |
| `lg` / `xl` / `2xl` | 18 / 24 / 32 px | Panel peta hero, gambar studi kasus, panel kontak, kartu formulir, modal |
| `full` | — | Tombol (pil), chip status & pilihan, avatar |

Sudut dibuat membulat karena bahasa visualnya label paket, kontainer, dan antarmuka pelacakan, bukan pelat baja. Elevasi dibuat hemat dan bayangannya diwarnai tinta (bukan hitam murni):
`shadow-e1` (input), `e2` (kartu hover, kartu formulir), `e3` (elemen melayang: kartu pelacakan & metrik hero, menu), `e4` (modal), `ring` (garis 1 px pengganti border).

## 5. Ikon, ilustrasi, foto

- **Ikon:** `lucide-react`, garis 1,5–2 px, ukuran 16/20/24. Ikon layanan dipilih admin dari daftar terkurasi (`ICONS` di `ContentBlocks`): `Truck`, `Ship`, `Warehouse`, `Plane`, `FileCheck2`, `Snowflake`, serta `Container`, `Forklift`, `Route`, `PackageCheck`, `Thermometer`, `MapPinned`. Tanpa emoji dan tanpa ikon berwarna penuh.
- **Logo:** jalur rute yang berbelok dari titik asal kuning kargo menuju kepala panah tujuan (`components/ui/logo.tsx`), wordmark "arus" huruf kecil. Garis mengikuti `currentColor`; titik asal selalu `cargo-400` dengan garis tepi tinta/kabut.
- **Visual hero:** `NetworkPanorama` di `sections/home/hero.tsx`: judul di tengah, lalu panorama lebar peta jaringan Nusantara (15 hub dari MES sampai DJJ) di panel kaca gelap yang menjembatani hero gelap dan section terang di bawahnya. Rute dibedakan per moda (darat bergradasi ungu→kuning, laut bertitik, udara putus-putus), segmen kiriman bercahaya mengalir di sepanjang rute (CSS `stroke-dashoffset`), cincin hub utama berdenyut, dan tiga kartu status kiriman melayang. Angka pencapaian menempel di kaki panel sebagai pita angka. Parallax ringan saat digulir.
- **Seni generatif:** `components/art/generative-art.tsx`, varian `routes` (peta hub dengan satu rute kuning), `containers` (tumpukan kontainer, satu kuning), `lanes` (lajur jalan dengan marka kuning), `grid` (grid titik dengan blok dan garis putus-putus); empat palet dari token. Dipakai saat gambar konten belum diunggah.
- **Ilustrasi contoh:** `database/seeders/assets/*.jpg` adalah adegan logistik vektor datar (pelabuhan, truk, gudang, rantai dingin, kargo udara, kepabeanan). Ini **placeholder** bertanda **GANTI**: ganti dengan foto operasi nyata.
- **Foto:** armada, gudang, hub, dan tim nyata, cahaya alami, rompi dan sepatu keselamatan di setiap foto gudang dan pelabuhan; nomor polisi dan label pelanggan disamarkan. **Hindari** foto stok jabat tangan, globe bergaris, render 3D truk, dan foto muatan berlebih atau tumpukan yang tidak aman.
- Semua gambar unggahan otomatis dikonversi ke **WebP** (sm/md/lg/og) dan **wajib alt text** (divalidasi di admin).

## 6. Komponen inti

| Komponen | Berkas | Catatan |
|---|---|---|
| Tombol / tautan tombol | `components/ui/button.tsx` | Varian `primary` (tinta → ungu saat hover; di section gelap kabut → kuning), `accent` (kuning kargo, teks tinta), `outline`, `ghost`, `light` (kabut → kuning); ukuran `md` (44 px) / `lg` (56 px); ikon panah bergeser saat hover; `cta="hero"` → event `cta_click` |
| Eyebrow | `.eyebrow` / `.eyebrow-dot` | Selalu di atas judul section; titik memakai `--site-accent` |
| Kartu layanan, kasus, artikel | `components/sections/cards.tsx` | Kartu kabut membulat 2xl: kasus dengan panel hasil kaca (varian `featured` melebar), ubin layanan yang menggelap saat hover, kartu artikel dengan gambar di dalam bingkai |
| Page hero | `components/sections/page-hero.tsx` | Pembuka halaman dalam bergaya "pusat kendali": latar tinta malam membulat (aurora, grid titik, orbit, satu jalur rute dengan kiriman mengalir), remah roti sebagai titik henti, judul di tengah. Opsional `panel` (panel kaca yang menjembatani hero gelap ke section terang, seperti panorama beranda) atau `overlap` (section berikutnya menumpang di tepi hero) |
| Blok halaman dalam | `components/sections/arus.tsx` | `SectionHead`, `DarkPanel` (section tinta membulat), `ControlPanel` (panel kaca dengan lampu status), `StatRibbon` (pita angka/fakta), `RouteStops` (proses sebagai titik henti rute, horizontal di desktop, rel vertikal di ponsel), `StatusChip` |
| Navigasi titik henti | `components/sections/stop-nav.tsx` | Pil tinta yang menempel di bawah header pada detail layanan; stop aktif kuning, stop terlewati ungu |
| Peta jaringan | `components/art/network-map.tsx` + `lib/network.ts` | Peta hub Nusantara yang sama dengan hero beranda; dipakai di Tentang, Kontak (hub cabang disorot kuning lewat `cityToHub`), dan halaman error |
| CTA band | `components/sections/cta-band.tsx` | Section `ocean`, tumpukan kontainer berkerut dengan satu kontainer kuning, tombol utama + WhatsApp |
| Formulir | `components/ui/form.tsx` | 3 langkah; field bergaris bawah (`.field`) dengan label mengambang yang tetap terlihat, galat di bawah field (`aria-describedby`), chip pilihan kuning bertanda tinta, target sentuh ≥ 44 px |
| Rich text | `components/ui/rich-text.tsx` | `.prose-site`: H2 Bricolage, bullet garis aksen, daftar bernomor mono (01, 02…), tautan ungu, tabel bergaris rambut; sudah disanitasi di server |

Status interaktif: *hover* (perubahan warna atau garis, 300 ms), *focus-visible* (outline 2 px, offset 3 px: `violet-600` di latar terang, `cargo-400` di latar gelap; tidak pernah dihilangkan), *disabled* (opasitas 50 %, tanpa pointer).

---

## 7. Motion

### Prinsip
1. **Bermakna, bukan dekoratif.** Gerak menuntun mata ke angka, judul, dan CTA, dan meniru cara barang bergerak: rute tergambar, kiriman mengalir antar-hub, progres terisi. Tidak ada animasi memantul atau berputar.
2. **Masuk perlahan, keluar cepat.** Kurva utama `ease-brand-out` = `cubic-bezier(0.16, 1, 0.3, 1)` (expo-out).
3. **Konten tidak pernah menunggu animasi.** Teks lead dan CTA hero tampil sejak render pertama (hanya bergeser 10–16 px). Opasitas 0 tidak dipakai pada elemen LCP.
4. **Satu momen besar per layar.** Hero gelap "pusat kendali" memakai split-text dan panorama jaringan yang tergambar. "Mengapa Arus" berupa grid bento (ubin pelacakan langsung besar, ubin metrik OTIF kuning, ubin SLA ungu, ubin satu kontrak), layanan berupa pemilih moda bertab, dan proses berupa jalur rute bergelombang dengan kiriman yang bergerak mengikuti gulir. Studi kasus memakai rel geser horizontal (snap) dan testimoni berupa tumpukan kartu. Section lain cukup memakai reveal halus.
5. **Gulir tidak pernah dibajak.** Tidak ada section yang dipin atau digulir horizontal oleh scroll vertikal: halaman selalu bergerak sesuai roda/jari. Header berupa pil terang yang selalu terlihat (tidak disembunyikan saat menggulir dan tidak berganti warna per section); yang berubah hanya bayangan dan garis progres baca di tepi bawahnya.

### Token

| Durasi | Nilai | Untuk |
|---|---|---|
| `instant` | 120 ms | Umpan balik tekan |
| `fast` | 200 ms | Hover kecil |
| `base` | 400 ms | Transisi UI |
| `slow` | 700 ms | Reveal blok, transisi halaman |
| `slower` | 1100 ms | Split-text judul, rute peta hero |
| `cinematic` | 1600 ms | Garis lintang-bujur latar hero |

| Kurva | Nilai | Untuk |
|---|---|---|
| `ease-brand-out` | `0.16, 1, 0.3, 1` | Hampir semua reveal |
| `ease-brand-in-out` | `0.65, 0, 0.35, 1` | Elemen yang bergerak bolak-balik |
| `ease-brand-emphasis` | `0.83, 0, 0.17, 1` | Tirai (preloader, transisi halaman) |

Stagger: kata 0,045–0,06 dtk; baris 0,1–0,12 dtk; kartu 0,08 dtk; rute hero 0,12 dtk per rute, hub 0,07 dtk. Kiriman di peta berputar terus (5–9,5 dtk per rute) dan bilah progres kartu pelacakan terisi dalam 2,2 dtk.

### Pembagian pustaka
- **Framer Motion** (`LazyMotion` + `m.*`, mode *strict*): reveal, split-text, `pathLength` rute hero, clip-reveal gambar, transisi halaman, magnetik, tilt. Kiriman yang bergerak memakai SVG `animateMotion` bawaan (tanpa JS per frame).
- **GSAP + ScrollTrigger**: **hanya** untuk animasi yang di-*scrub* (timeline Tentang). Dimuat dinamis lewat `lib/gsap.ts`; posisi trigger dihitung ulang otomatis (debounce) setiap kali tinggi halaman berubah, misalnya saat bagian `Deferred` atau gambar selesai dimuat.
- **Scroll-linked tanpa pin**: jalur rute section proses beranda memakai `useScroll` + `pathLength` framer-motion dan posisi kiriman dihitung dari `getPointAtLength` (tabel titik sekali hitung), bukan pin GSAP, sehingga tidak ada *pin-spacer* yang bisa salah hitung dan menimpa section lain. Rel geser studi kasus adalah gulir horizontal bawaan (jari, trackpad, atau tombol), bukan gulir vertikal yang dibajak.
- **Lenis**: smooth scroll khusus roda mouse/trackpad (*fine pointer*). Layar sentuh memakai scroll bawaan.

### Preloader & transisi halaman
Preloader hanya untuk kunjungan pertama per sesi: tiga batang berdiri (tengah kuning kargo) di samping wordmark "arus", dengan hitungan 000→100 di atas tinta malam. Versi statisnya ada di `app.blade.php` dan tampil sejak HTML tiba, lalu diambil alih komponen React di frame yang sama. Hitungan selesai ±0,8 dtk sejak navigasi, ditutup tirai 0,5 dtk. Transisi antarhalaman memakai tirai `violet-800` dengan wordmark dan garis kuning di tepi bawah. Preloader bisa dimatikan di **Admin → Pengaturan → Tampilan**.

### Reduced motion & perangkat lemah
- `prefers-reduced-motion: reduce` → semua reveal tampil langsung, peta rute hero tergambar utuh tanpa kiriman bergerak, split-text menjadi teks biasa, tanpa preloader, parallax, Lenis, kursor, atau marquee bergerak (CSS juga memotong durasi animasi menjadi 0,01 ms).
- **Perangkat lemah** (≤ 4 core, RAM ≤ 2 GB, *Save-Data*, atau jaringan 2G): kursor kustom, magnetik, tilt, parallax berlapis, kiriman bergerak, video hero, dan Lenis dimatikan, tetapi reveal ringan tetap berjalan.
- **Layar sentuh**: tanpa kursor kustom, magnetik, tilt, maupun Lenis. Pegas framer-motion bahkan tidak dibuat.

### Anggaran kinerja
- Animasi hanya pada `transform`, `opacity`, `clip-path`, dan `pathLength` SVG. Tidak ada animasi `top`/`filter`; satu-satunya pengecualian adalah bilah progres kecil di kartu pelacakan hero.
- Angka yang berjalan (counter, preloader) ditulis langsung ke DOM, bukan `setState` per frame.
- Section di bawah lipatan pada pemuatan pertama dirender bertahap oleh `components/motion/deferred.tsx`, satu section per frame sebagai transisi React, agar tidak ada *long task*.
- `will-change` hanya pada elemen yang sedang dianimasikan (kata split-text).

---

## 8. Panel admin (Filament)

Tema admin mengikuti sistem yang sama dengan nada yang lebih tenang (variabel `--ar-*`):
- Sidebar tinta malam (`--ar-ink`) berupa panel membulat yang melayang di desktop, grup navigasi selalu terbuka (tanpa tombol chevron), scrollbar tipis tanpa tombol panah, item aktif bergradasi ungu dengan indikator kuning kargo (`--ar-accent`); latar kabut (`--ar-paper`); judul halaman Bricolage 88 %; label grup, kepala tabel, label statistik, dan tab bahasa Martian Mono; angka statistik Bricolage.
- Permukaan memakai garis rambut (bukan bayangan tebal), radius 12 px (`--ar-radius`); kartu statistik dengan sparkline 8 minggu.
- Login dua kolom: panel ungu tua (`--ar-primary-deep`) dengan grid titik dan peta hub (MES, JKT, SUB, BPN, UPG, DPS): rute tergambar, garis kuning mengalir di sepanjang rute, cincin hub berdenyut; formulir di kanan. Semua animasi berhenti pada `prefers-reduced-motion`.
- Empty state memakai ilustrasi lembar manifes dan kotak paket berlakban kuning, dengan kalimat ajakan, bukan "No records found".
- Palet Filament (`Brand.php`): `primary` = ungu Arus (violet), `gray` = abu kabut dengan ujung tinta malam, `warning` = kuning kargo, `danger` = merah `#D92D20` (dibedakan dari kuning aksen), `success` = `#12A36D`, `info` = `#0E8FB3`.
- Warna status prospek: Baru (info/biru laut), Dihubungi (warning/kuning), Negosiasi (primary/ungu), Deal (success/hijau), Batal (danger/merah).

## 9. Suara & penulisan

Lihat bagian 6 di [BRAND-DIRECTION.md](BRAND-DIRECTION.md). Ringkasnya: "Anda", lugas dan operasional, angka lebih dulu, istilah logistik (OTIF, FTL/LTL, PPJK, SLA, WMS, TMS) dijelaskan singkat, tanpa janji mutlak, dan CTA spesifik ("Minta penawaran tarif"). Situs dwibahasa ID/EN; bahasa Inggris ditulis natural, bukan terjemahan kaku.
