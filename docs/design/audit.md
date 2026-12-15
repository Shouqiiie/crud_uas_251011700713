# Laporan Audit UI/UX — Unslop

> Atribusi: Prinsip audit mengacu pada **unslop** oleh Damir Sokolovsky ([@heydamir](https://x.com/heydamir)), <https://github.com/heydamir/unslop>, lisensi CC BY 4.0.

## Status Audit Visual
- **Audit markup, CSS, dan design tokens:** **PASS (dilakukan langsung pada Blade & `public/assets/css/app.css`)**.
- **Screenshot browser otomatis (`docs/screenshots/before/` & `after/`):** **NOT RUN** — Node.js dan Playwright belum terpasang pada komputer lokal ini, sehingga verifikasi visual aktual di browser perlu dilakukan secara manual (lihat panduan pada `docs/testing.md`).

## Lima Baris Design Direction (Terkunci di `design-system/appdirectory/MASTER.md`)
- **Product:** AppDirectory — direktori aplikasi mobile untuk pengunjung publik dan administrator.
- **Character:** Informatif, terkurasi, presisi.
- **World:** Rak katalog perangkat lunak dan dokumentasi produk dengan permukaan netral tenang dan garis tipis 1px.
- **Moments:** Ikon/gambar aplikasi menjadi pusat warna utama; nama aplikasi, developer, dan versi menjadi fokus utama.
- **Signature:** Label versi monospace (`v1.2.0`, `v2.3-beta`) yang konsisten pada katalog, detail, dan tabel admin.

## Hasil Audit 9 Pass
1. **Spacing:** Grid konsisten kelipatan `4px` (`0.25rem`, `0.5rem`, `0.75rem`, `1rem`, `1.25rem`, `1.5rem`, `3rem`).
2. **Color:** Satu neutral ramp (`#F7F8FA`, `#FFFFFF`, `#F1F3F6`, `#182230`, `#475569`, `#64748B`, `#D9DEE5`), satu aksen utama emerald (`#176B54`), satu danger (`#B42318`). Tidak ada gradient ungu/biru, glow, atau glassmorphism.
3. **Icons:** Inline SVG monokrom seragam (`16px`, stroke `1.75–2`). Tidak ada emoji pada navigasi, label, atau tombol.
4. **Copy:** Bahasa Indonesia lugas, *sentence case*, tanpa exclamation marks berlebihan, tanpa hype AI ("supercharge", "AI-powered", dll.), tanpa klaim statistik palsu.
5. **Type:** *System font stack* lokal (100% offline) + monospace untuk ID dan versi (`tabular-nums`). Bobot terbatas di `400`, `500`, `600`.
6. **Layout:** Katalog publik responsif 1 / 2 / 3 kolom (`col-12 col-sm-6 col-lg-4`), detail 2 kolom seimbang, login terpusat `max-width: 420px`, admin panel dengan toolbar aksi + `table-responsive` DataTables.
7. **Details:** Radius bersarang rapi (`6px` input/button/badge/thumb, `10px` ikon/kartu/panel). Tidak ada pill seragam di semua elemen. Modal konfirmasi hapus menampilkan nama aplikasi spesifik.
8. **Visuals:** Ikon aplikasi lokal PNG (RGB 8-bit) + fallback lokal `placeholder-app.png`. Tidak ada dekorasi/blob buatan AI.
9. **Motion:** Hanya transisi warna/border `150ms ease` dengan dukungan `@media (prefers-reduced-motion: reduce)`.

## Kesimpulan
**Level Slop:** **No slop / Clean Baseline** — dibangun langsung dari `design-system/appdirectory/MASTER.md`. Tidak dilakukan redesign tambahan agar tidak mengubah kontrak fungsional atau struktur halaman. Disarankan mahasiswa melakukan pemeriksaan visual manual di browser pada viewport `360px`, `768px`, dan `1280px`.
