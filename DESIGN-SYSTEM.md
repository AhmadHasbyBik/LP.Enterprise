# DESIGN-SYSTEM — Rangka Bangun

Sistem desain untuk situs publik dan panel admin. Arah visual ada di [BRAND-DIRECTION.md](BRAND-DIRECTION.md) (*Gambar Kerja*). Dokumen ini menjelaskan cara memakainya.

**Satu sumber token:** [`resources/css/tokens.css`](resources/css/tokens.css) (Tailwind v4 `@theme`). Tema admin [`resources/css/filament/admin/theme.css`](resources/css/filament/admin/theme.css) memakai nilai yang sama lewat variabel `--rk-*`, sementara palet Filament dipetakan di [`app/Filament/Support/Brand.php`](app/Filament/Support/Brand.php). Jika mengubah warna, ubah ketiganya.

> **GANTI:** seluruh palet, logo, dan font di bawah adalah usulan untuk merek fiktif "Rangka". Sesuaikan dengan identitas klien yang sebenarnya.

---

## 1. Warna

### Merek

| Token | Hex | Peran |
|---|---|---|
| `ink-950` | `#0a0c10` | Teks utama, latar section gelap, tombol primer |
| `paper-100` | `#f3f4f6` | Latar utama ("beton") |
| `paper-50` | `#ffffff` | Kartu, permukaan terangkat |
| `paper-200` | `#e5e7eb` | Blok sekunder, placeholder gambar |
| `steel-600` | `#2753d8` | Biru kobalt merek (hover tombol primer, grafik, primary admin) |
| `steel-800` | `#121c38` | Latar section navy (statistik, CTA, bukti layanan), tirai transisi |
| `steel-900` | `#0c142b` | Latar visual hero (gambar rangka) |
| `signal-500` | `#ff6114` | Oranye keselamatan: pengaku logo, fokus, seleksi teks, preloader, elemen grafis besar |
| `signal-600` | `#c24700` | **Aksen untuk teks kecil** di atas beton (≥ 5:1) dan tombol aksen |
| `signal-400/300` | `#ff7f3a` / `#ffa66d` | Aksen di section gelap dan biru baja |

### Netral

Skala `stone-50…900` adalah abu dingin modern. `stone-600` (`#4b5563`) dipakai untuk teks sekunder di atas beton (±5,6:1). `stone-300` dipakai untuk teks sekunder di section gelap (±9,9:1). Skala `ink-600…950` (arang) dipakai untuk permukaan gelap bertingkat.

### Nada section (`data-tone`)

Setiap section dapat diberi `data-tone="dark"` atau `data-tone="steel"`. Variabel semantik lalu berganti otomatis:

| Variabel | Terang (default) | `dark` | `steel` |
|---|---|---|---|
| `--site-bg` | paper-100 | ink-950 | steel-800 |
| `--site-fg` | ink-950 | paper-100 | paper-100 |
| `--site-muted` | stone-600 | stone-300 | steel-200 |
| `--site-accent` | signal-600 | signal-400 | signal-300 |
| `--site-line` | ink 13 % | paper 14 % | paper 16 % |

Komponen memakai variabel semantik (`text-[var(--site-muted)]`), bukan warna mentah, agar tetap benar di nada apa pun. Varian Tailwind `on-dark:` tersedia untuk pengecualian. Pola pemakaian: `dark` untuk proses, hasil studi kasus, karier, footer; `steel` untuk statistik beranda, CTA band, dan halaman terima kasih.

### Aturan kontras (WCAG 2.2 AA)
- Teks isi: tinta di atas beton (±15,7:1).
- Teks kecil berwarna aksen **wajib** memakai `signal-600` (terang, ±5:1), `signal-400` (gelap, ±8:1), atau `signal-300` (biru baja, ±7:1). `signal-500` di atas beton hanya ±2,6:1: pakai untuk elemen grafis, garis, atau teks ≥ 24 px tebal.
- Jangan menaruh teks putih di atas `signal-500` (±3,1:1). Tombol aksen memakai `signal-600` (putih ±6:1); teks di atas `signal-400/500` memakai tinta.
- Strip `.hazard` murni dekoratif: jangan menaruh teks di atasnya.
- Lighthouse Accessibility: 100 di beranda, detail layanan, dan artikel.

---

## 2. Tipografi

| Peran | Font | Catatan |
|---|---|---|
| Display / judul | **Archivo Variable** (sumbu `wdth`) | `.display` → `font-stretch: 78%`, berat 640; kata penekanan **tidak miring**, tetapi diberi garis bawah tebal warna aksen (0,12em) seperti tanda ukur |
| Teks & UI | **IBM Plex Sans Variable** | Isi, navigasi, formulir; `ss02` aktif |
| Angka & label | **JetBrains Mono Variable** | `.num` (tabular, rapat), `.eyebrow` (huruf besar, spasi lebar) |

Semua font di-*self-host* via `@fontsource-variable` (tanpa Google Fonts, aman untuk CSP dan privasi). Archivo (`wdth`) dan IBM Plex Sans (latin) di-*preload* di `app.blade.php` agar tidak ada pergeseran tata letak saat font berganti. Wordmark logo memakai Archivo 75 %, berat 760, huruf besar; judul artikel (`.prose-site h2`) 82 %, kutipan 85 %.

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
- **Grid:** `.grid-12`, 4 kolom di ponsel dan 12 kolom mulai 768 px. Tata letak memakai komposisi asimetris (mis. label di kolom 1–3, isi di kolom 4–12), seperti kolom keterangan pada lembar gambar.
- **Ritme vertikal:** `.section` = `--spacing-section` (80 → 176 px); blok di dalam section = `--spacing-section-sm`.
- **Garis cetak biru:** `.grid-lines` (grid kertas gambar 3,5 rem) dan `.column-lines` (garis kolom grid 12) menjadi latar khas dengan garis rambut 1 px `--site-line`; `hairline` untuk pembatas.
- **Strip bahaya:** `.hazard` (diagonal oranye–arang 45°) hanya untuk aksen kecil: pita tipis, penanda, sudut kartu.
- **Breakpoint:** default Tailwind (`sm` 640, `md` 768, `lg` 1024, `xl` 1280). Desain diuji di 375 / 768 / 1440.

## 4. Radius & elevasi

| Radius | Nilai | Pemakaian |
|---|---|---|
| `xs` / `sm` | 1 / 2 px | Chip, kartu metrik, fokus |
| `md` | 4 px | Kartu, gambar, panel, visual hero |
| `lg` / `xl` / `2xl` | 8 / 12 / 16 px | Modal, panel besar |
| `full` | — | Tombol (pil), avatar |

Sudut dibuat tajam karena bahasa visualnya pelat baja dan gambar teknik. Elevasi dibuat hemat; garis lebih diandalkan daripada bayangan:
`shadow-e1` (input), `e2` (kartu hover), `e3` (elemen melayang: metrik hero, menu), `e4` (modal), `ring` (garis 1 px pengganti border).

## 5. Ikon, ilustrasi, foto

- **Ikon:** `lucide-react`, garis 1,5–2 px, ukuran 16/20/24. Ikon layanan dipilih admin dari daftar terkurasi (`ICONS` di `ContentBlocks`), mis. `DraftingCompass`, `Factory`, `Building2`, `Zap`, `Route`, `Hammer`. Tanpa emoji dan tanpa ikon berwarna penuh.
- **Logo:** portal baja (dua kolom + balok) dengan satu pengaku diagonal oranye (`components/ui/logo.tsx`), wordmark "RANGKA" huruf besar sempit. Pengaku mengikuti `--site-accent`.
- **Visual hero:** `Drawing` di `sections/home/hero.tsx`: gambar tampak kawasan proyek selebar kontainer (gudang rangka portal, gedung kantor dengan pengaku silang oranye, crane menara, cold storage rangka batang) lengkap dengan as grid bergelembung, garis ukur bentang, tanda elevasi, dan skala batang. Empat angka pencapaian tampil sebagai keterangan bergaris penunjuk ke titik pada gambar; di desktop kursor menampilkan garis bidik dan koordinat X/Z.
- **Seni generatif:** `components/art/generative-art.tsx`, varian `frame` (rangka portal), `truss` (rangka batang atap), `plan` (denah kolom), `grid`; empat palet dari token. Dipakai saat gambar konten belum diunggah.
- **Ilustrasi contoh:** `database/seeders/assets/*.jpg` adalah adegan konstruksi vektor datar (biru kobalt, abu dingin, oranye keselamatan). Ini **placeholder** bertanda **GANTI**: ganti dengan foto proyek nyata.
- **Foto:** proyek dan tim nyata, cahaya alami, APD lengkap di setiap foto lokasi. **Hindari** foto stok helm & jabat tangan, render 3D mengilap, dan foto yang memperlihatkan pelanggaran K3.
- Semua gambar unggahan otomatis dikonversi ke **WebP** (sm/md/lg/og) dan **wajib alt text** (divalidasi di admin).

## 6. Komponen inti

| Komponen | Berkas | Catatan |
|---|---|---|
| Tombol / tautan tombol | `components/ui/button.tsx` | Varian `primary` (tinta → biru baja saat hover), `accent` (`signal-500`, teks tinta), `outline`, `ghost`, `light`; ukuran `md` (44 px) / `lg` (56 px); ikon panah bergeser saat hover; `cta="lokasi"` → event `cta_click` |
| Eyebrow | `.eyebrow` / `.eyebrow-dot` | Selalu di atas judul section; titik memakai `--site-accent` |
| Kartu layanan, kasus, artikel | `components/sections/cards.tsx` | `ServiceRow` (baris indeks berkode `LY—0x`), `CaseCard` (panel proyek beranda), `PostCard` (catatan lapangan berkode `CL—0x`, garis atas tebal, gambar bertanda siku) |
| Page hero | `components/sections/page-hero.tsx` | Hero gelap bergaya lembar gambar: strip kepala (eyebrow · Rev. · status · kode lembar), breadcrumb mono, judul huruf besar sempit (judul pendek ≤ 32 karakter otomatis kapital raksasa), lead bergaris oranye, kotak detail `BlueprintArt` (`frame`, `plan`, `site`, `section`, `crane`, `truss`; tersembunyi < md) atau `aside`, dan kepala gambar `meta` berupa sel data |
| Perangkat lembar | `components/sections/sheet.tsx` | `SheetLabel`, `CornerTicks`, `TitleBlock` (grid `dl` sel data), `SectionIntro`, `SheetFigure`, `Tag`, `ArrowBox`, `code('LY', n)` → `LY—03`, `dms()` koordinat |
| Jadwal & tonggak | `components/sections/timeline.tsx` | Jadwal pelaksanaan: penggaris tahun, batang Gantt per tonggak (scaleX framer-motion), penanda belah ketupat oranye |
| Tim, FAQ, peta | `team-card.tsx`, `faq-list.tsx`, `consent-map.tsx` | Kartu personel `PS-0x`, FAQ berkode `Q-0x` dengan baris terbuka bergaris oranye, placeholder peta berupa denah situasi (Google Maps baru dimuat setelah persetujuan) |
| CTA band | `components/sections/cta-band.tsx` | Section `steel`, angka besar & garis grid, tombol utama + WhatsApp |
| Formulir | `components/ui/form.tsx` | Field bergaris bawah (`.field`), label selalu terlihat, galat di bawah field (`aria-describedby`), target sentuh ≥ 44 px |
| Rich text | `components/ui/rich-text.tsx` | `.prose-site`: H2 Archivo, bullet garis aksen, daftar bernomor mono, tabel bergaris rambut; sudah disanitasi di server |

### Halaman dalam (bahasa lembar gambar)

Semua halaman dalam memakai bahasa yang sama dengan beranda: setiap halaman adalah satu set lembar bernomor dengan prefiks sendiri, yaitu Layanan `LY`, Studi kasus `SK`, Tentang `TK`, Wawasan `CL`, Karier `KR`, Kontak `KT`, Legal `LG`, galat `ER`. Polanya:

- **Indeks** (Layanan, Studi kasus, Lowongan): register bergaris seperti daftar gambar, dengan kolom no./judul/data/panah kotak; Layanan juga punya matriks cakupan industri × layanan.
- **Detail layanan**: *method statement* dengan daftar isi lengket, pasal bernomor, jadwal Gantt tahap kerja, dan daftar dokumen serah terima `DOK-0x`.
- **Detail kasus**: kepala gambar berisi data proyek, sel hasil `R-0x` dengan penggaris durasi, kolom tantangan → solusi, dan cerita lengkap memakai `.prose-sheet` (H2 bernomor `§ 01`).
- **Artikel & legal**: `.prose-sheet` + daftar isi lengket bernomor dan persentase baca.
- **Formulir** (Kontak, Lamaran): panel bergaris dengan strip hazard di atas, kepala formulir berkode `FR—0x`, indikator tahap tersegmentasi. Logika validasi, honeypot, dan persetujuan tidak berubah.
- Strip hazard dipakai hemat: hanya di tepi bawah kepala gambar hero, CTA band, dan panel formulir.

Status interaktif: *hover* (perubahan warna atau garis, 300 ms), *focus-visible* (outline `signal-500` 2 px, offset 3 px, tidak pernah dihilangkan), *disabled* (opasitas 50 %, tanpa pointer).

---

## 7. Motion

### Prinsip
1. **Bermakna, bukan dekoratif.** Gerak menuntun mata ke angka, judul, dan CTA, dan meniru cara gambar kerja dibuat: garis ditarik, rangka berdiri lantai demi lantai. Tidak ada animasi memantul atau berputar.
2. **Masuk perlahan, keluar cepat.** Kurva utama `ease-brand-out` = `cubic-bezier(0.16, 1, 0.3, 1)` (expo-out).
3. **Konten tidak pernah menunggu animasi.** Teks lead dan CTA hero tampil sejak render pertama (hanya bergeser 10–16 px). Opasitas 0 tidak dipakai pada elemen LCP.
4. **Satu momen besar per layar.** Hero gelap memakai judul huruf besar sempit raksasa dan gambar tampak yang tergambar garis demi garis, dengan angka pencapaian sebagai keterangan bergaris penunjuk. Section proses berupa jadwal induk (Gantt): batang tiap tahap terisi dan garis progres oranye bergerak mengikuti gulir. Section lain cukup memakai reveal halus.

   Beranda disusun sebagai satu set lembar gambar: setiap section diawali `SheetLabel` (nomor lembar, label, kode `RB—0x`), sudut tajam 0–2 px, dan `CornerTicks` (tanda siku) pada panel utama. Mengapa = lembar spesifikasi bernomor raksasa bergaris luar; Layanan = bento asimetris; Studi kasus = panel proyek dengan strip spesifikasi; Testimoni = bingkai kutipan + tabel revisi (tab per klien).
5. **Gulir tidak pernah dibajak.** Tidak ada section yang dipin atau digulir horizontal oleh scroll vertikal: halaman selalu bergerak sesuai roda/jari. Header berupa bilah terang bersudut tajam (2 px) berbingkai garis rambut dengan tanda siku di keempat sudut, selalu terlihat (tidak disembunyikan saat menggulir dan tidak berganti warna per section); yang berubah hanya bayangan dan garis progres baca di tepi bawahnya.

### Token

| Durasi | Nilai | Untuk |
|---|---|---|
| `instant` | 120 ms | Umpan balik tekan |
| `fast` | 200 ms | Hover kecil |
| `base` | 400 ms | Transisi UI |
| `slow` | 700 ms | Reveal blok, transisi halaman |
| `slower` | 1100 ms | Split-text judul, kolom rangka hero |
| `cinematic` | 1600 ms | Grid cetak biru hero |

| Kurva | Nilai | Untuk |
|---|---|---|
| `ease-brand-out` | `0.16, 1, 0.3, 1` | Hampir semua reveal |
| `ease-brand-in-out` | `0.65, 0, 0.35, 1` | Elemen yang bergerak bolak-balik |
| `ease-brand-emphasis` | `0.83, 0, 0.17, 1` | Tirai (preloader, transisi halaman) |

Stagger: kata 0,045–0,06 dtk; baris 0,1–0,12 dtk; kartu 0,08 dtk; balok rangka hero 0,12 dtk per lantai.

### Pembagian pustaka
- **Framer Motion** (`LazyMotion` + `m.*`, mode *strict*): reveal, split-text, `pathLength` rangka hero, clip-reveal gambar, transisi halaman, magnetik, tilt.
- **GSAP + ScrollTrigger**: saat ini tidak dipakai halaman mana pun (jadwal Tentang kini memakai `transform` framer-motion). `lib/gsap.ts` tetap tersedia dan dimuat dinamis bila suatu saat dibutuhkan animasi yang di-*scrub*.
- **Jadwal proses tanpa pin**: section proses beranda memakai `useScroll` + `transform` (scaleX batang, translateX garis progres), bukan pin GSAP, sehingga tidak ada *pin-spacer* yang bisa salah hitung dan menimpa section lain.
- **Lenis**: smooth scroll khusus roda mouse/trackpad (*fine pointer*). Layar sentuh memakai scroll bawaan.

### Preloader & transisi halaman
Preloader hanya untuk kunjungan pertama per sesi: tiga batang kolom (tengah oranye) berdiri di samping wordmark, dengan hitungan 000→100 di atas arang. Versi statisnya ada di `app.blade.php` dan tampil sejak HTML tiba, lalu diambil alih komponen React di frame yang sama. Hitungan selesai ±0,8 dtk sejak navigasi, ditutup tirai 0,5 dtk. Transisi antarhalaman memakai tirai `steel-800` dengan garis oranye di tepi bawah. Preloader bisa dimatikan di **Admin → Pengaturan → Tampilan**.

### Reduced motion & perangkat lemah
- `prefers-reduced-motion: reduce` → semua reveal tampil langsung, rangka hero tergambar utuh, split-text menjadi teks biasa, tanpa preloader, parallax, Lenis, kursor, atau marquee bergerak (CSS juga memotong durasi animasi menjadi 0,01 ms).
- **Perangkat lemah** (≤ 4 core, RAM ≤ 2 GB, *Save-Data*, atau jaringan 2G): kursor kustom, magnetik, tilt, parallax berlapis, video hero, dan Lenis dimatikan, tetapi reveal ringan tetap berjalan.
- **Layar sentuh**: tanpa kursor kustom, magnetik, tilt, maupun Lenis. Pegas framer-motion bahkan tidak dibuat.

### Anggaran kinerja
- Animasi hanya pada `transform`, `opacity`, `clip-path`, dan `pathLength` SVG. Tidak ada animasi `width`/`top`/`filter`.
- Angka yang berjalan (counter, preloader) ditulis langsung ke DOM, bukan `setState` per frame.
- Section di bawah lipatan pada pemuatan pertama dirender bertahap oleh `components/motion/deferred.tsx`, satu section per frame sebagai transisi React, agar tidak ada *long task*.
- `will-change` hanya pada elemen yang sedang dianimasikan (kata split-text).

---

## 8. Panel admin (Filament)

Tema admin mengikuti sistem yang sama dengan nada yang lebih tenang (variabel `--rk-*`):
- Sidebar arang (`--rk-ink`) berupa panel membulat yang melayang di desktop, grup navigasi selalu terbuka (tanpa tombol chevron), scrollbar tipis tanpa tombol panah, item aktif bergradasi biru baja dengan indikator oranye (`--rk-accent`); latar beton (`--rk-paper`); judul halaman Archivo 80 %; label grup dan angka JetBrains Mono.
- Permukaan memakai garis rambut (bukan bayangan tebal), radius 6 px; kartu statistik dengan sparkline 8 minggu.
- Login dua kolom: panel biru baja tua (`--rk-primary-deep`) berisi gambar tampak gudang rangka portal dengan garis ukur, formulir di kanan.
- Empty state memakai ilustrasi garis dan kalimat ajakan, bukan "No records found".
- Palet Filament (`Brand.php`): `primary` = biru baja, `gray` = abu beton dengan ujung arang, `danger` = merah bata `#C23B22` (dibedakan dari oranye aksen), `warning` = oranye keselamatan, `success` = `#2F8A57`, `info` = `#2F7D95`.
- Warna status prospek: Baru (info), Dihubungi (warning/oranye), Negosiasi (primary/biru baja), Deal (success/hijau), Batal (danger/merah bata).

## 9. Suara & penulisan

Lihat bagian 6 di [BRAND-DIRECTION.md](BRAND-DIRECTION.md). Ringkasnya: "Anda", lugas dan teknis, angka lebih dulu, istilah teknik dijelaskan singkat, tanpa janji mutlak, dan CTA spesifik ("Jadwalkan survei lokasi"). Situs dwibahasa ID/EN; bahasa Inggris ditulis natural, bukan terjemahan kaku.

## Animasi (pembaruan visual)

- `.aurora` / `.aurora-slow`: cahaya latar yang bergeser perlahan (hero, CTA, page hero, testimoni, proses).
- `.beam`: garis cahaya oranye berputar di tepi panel (tidak lagi dipakai di beranda).
- `.spotlight`: sorotan kobalt mengikuti kursor di kartu (alasan, layanan, studi kasus); dipasang lewat `lib/spotlight.ts`.
- `.btn-shine`: kilau menyapu tombol saat hover. `.float-y`: chip metrik melayang. `.grow-x`: garis aksen angka hero.
- Hero: gambar tampak tergambar garis demi garis, garis penunjuk angka turun berurutan, beban crane berayun pelan, garis bidik + koordinat mengikuti kursor (desktop).
- Semua animasi mati otomatis untuk `prefers-reduced-motion` dan perangkat lemah.
