# Design System — AppDirectory (`MASTER.md`)

> Sumber: Dihasilkan menggunakan **UI UX Pro Max** (`search.py --design-system`) lalu diselaraskan dengan spesifikasi PRD v2.0 (`PRD_UAS_Rekayasa_Web_251011700713_v2.md`) dan stack **Laravel Blade + Bootstrap 5 + HTML/CSS/JS/jQuery** (100% *local-first* / tanpa CDN runtime).

## 1. Design Direction

- **Product:** AppDirectory — direktori aplikasi mobile untuk pengunjung (katalog publik tanpa login) dan administrator (CRUD, DataTables, export PDF).
- **Character:** Informatif, terkurasi, presisi — editorial software directory, bukan SaaS landing page generik.
- **World:** Rak katalog perangkat lunak dan dokumentasi produk; permukaan netral tenang, garis tipis 1px, tipografi rapi.
- **Moments:** Ikon/gambar aplikasi menjadi pusat warna utama; nama aplikasi, developer, dan versi menjadi fokus utama saat detail dibuka.
- **Signature:** Label versi berbentuk metadata release monospace (`v1.2.0`, `v2.3-beta`) yang konsisten di katalog, detail, dan tabel admin.

## 2. Pattern & Layout

- **Pattern Dasar (UI UX Pro Max):** App Shell (Navigasi Ringkas + Toolbar Aksi + Grid Katalog / DataTable + Detail Panel).
- **Style:** Flat Design dengan permukaan netral, border hairline 1px, tanpa gradien ungu/biru, tanpa glassmorphism, tanpa glow.
- **Grid & Responsivitas:**
  - Katalog publik: `1` kolom (mobile `<576px`), `2` kolom (tablet `576px–991px`), `3` kolom (desktop `>=992px`), `4` kolom hanya pada layar sangat lebar jika ruang nyaman.
  - Admin: toolbar aksi (Tambah + Export PDF), kartu tabel responsif dengan DataTables nyata dan `table-responsive` untuk layar sempit.
  - Container maksimum `1200px` (`container` / `container-xl`), padding konsisten pada kelipatan `4px`.

## 3. Color Tokens (CSS Custom Properties)

Seluruh warna dipusatkan pada `public/assets/css/app.css` agar konsisten di seluruh halaman dan lolos kontras WCAG AA (`>= 4.5:1` untuk teks normal):

| Token | Nilai | Peran |
|---|---|---|
| `--ad-bg` | `#F7F8FA` | Latar utama halaman |
| `--ad-surface` | `#FFFFFF` | Kartu, tabel, navbar, form panel |
| `--ad-surface-muted` | `#F1F3F6` | Header tabel, background metadata/chip netral |
| `--ad-ink` | `#182230` | Teks utama (kontras tinggi di atas putih/abu terang) |
| `--ad-ink-secondary` | `#475569` | Teks sekunder, label, developer |
| `--ad-ink-muted` | `#64748B` | Teks metadata ringan (ID, bantuan form) |
| `--ad-border` | `#D9DEE5` | Border hairline 1px |
| `--ad-border-strong` | `#CBD5E1` | Border input & hover ringan |
| `--ad-accent` | `#176B54` | Aksi utama, tautan aktif, fokus keyboard |
| `--ad-accent-hover` | `#125442` | Hover tombol utama |
| `--ad-accent-soft` | `#E8F3EF` | Latar sorotan sangat lembut / badge versi |
| `--ad-danger` | `#B42318` | Aksi hapus, error validasi |
| `--ad-danger-soft` | `#FEF3F2` | Latar peringatan error ringan |
| `--ad-success` | `#14532D` | Feedback sukses |
| `--ad-success-soft` | `#ECFDF3` | Latar alert sukses |

## 4. Typography

Karena aplikasi wajib berjalan **offline / tanpa CDN**, gunakan *system font stack* yang tajam dan konsisten di OS modern:

- **UI / Heading / Body:** `system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif`
- **Mono (ID Aplikasi & Metadata Versi):** `ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace`
- **Skala:**
  - Body: `0.9375rem` (15px) — `line-height: 1.6`
  - Page title (`h1`): `1.5rem–1.75rem`, weight `600`, letter-spacing `-0.02em`
  - Section / Card title: `1.0625rem` (17px), weight `600`
  - Meta / Version pill: `0.75rem–0.8125rem`, monospace, `font-variant-numeric: tabular-nums`
- **Aturan:** Tidak ada heading `800–900`, tidak ada huruf kapital semua dengan tracking lebar untuk label form/tabel, gunakan *sentence case*.

## 5. Spacing, Radius & Motion

- **Spacing Scale:** Kelipatan `4px` (`4, 8, 12, 16, 20, 24, 32, 48px`).
- **Radius:** Nested radius yang rapi — input/button `6px`, badge versi `6px`, ikon aplikasi `10px`, kartu/panel `10px`. Tidak menggunakan pill seragam untuk semua elemen.
- **Shadow:** Minimal / datar; cukup border `1px solid var(--ad-border)` dan shadow sangat tipis hanya saat modal aktif.
- **Motion:** Transisi warna/border `150ms ease`; hormati `prefers-reduced-motion: reduce`. Tidak ada `animate-pulse`, `hover:scale`, atau animasi dekoratif.

## 6. Ikon & Aksesibilitas

- Gunakan **inline SVG monokrom** gaya garis (stroke `1.75`, ukuran `16px–18px`) — tanpa emoji pada navigasi atau tombol, dan tanpa ketergantungan font ikon CDN.
- Semua tombol/tautan interaktif memiliki `:focus-visible` ring `2px solid var(--ad-accent)` dengan offset `2px`.
- Semua input memiliki `<label for="...">` permanen, bukan hanya `placeholder`.
- Gambar aplikasi wajib memiliki `alt` deskriptif dan fallback lokal `placeholder-app.png`.

## 7. Anti-Pattern yang Dilarang

- Purple-blue gradient generik, glow, blur/glassmorphism dekoratif.
- Statistik palsu, hero raksasa marketing, tombol download APK/rating palsu.
- Copywriting hiperbolik buatan AI.
- Emoji sebagai pengganti ikon UI.
- CDN eksternal saat demo offline.
