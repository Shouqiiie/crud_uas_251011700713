# AppDirectory — Katalog & Pengelolaan Data Aplikasi Mobile

Project UAS Rekayasa Web (Paket Soal 3) — **Muhammad Shouqi** (`251011700713`).

- **Nama Project:** `crud_uas_251011700713`
- **Nama Database:** `db_uas_251011700713`
- **Stack:** Laravel 12.x, PHP 8.3+, MySQL/MariaDB, Blade, Bootstrap 5, jQuery, DataTables, Laravel Storage, `barryvdh/laravel-dompdf`.
- **Mode:** 100% *local-first* (seluruh aset Bootstrap, jQuery, DataTables, CSS, dan gambar tersimpan lokal di `public/assets/`).

## Fitur Utama
- **Katalog Publik (`/`):** Daftar aplikasi mobile dari MySQL tanpa login, lengkap dengan pencarian nama/developer, pagination, dan empty state.
- **Detail Aplikasi (`/aplikasi/{id}`):** Menampilkan 6 kolom wajib (`id_aplikasi`, `gambar`, `nama_aplikasi`, `developer`, `versi`, `deskripsi`).
- **Autentikasi Manual (`/login` & `/logout`):** Menggunakan tabel `users` (`username` unik + password hash), session regeneration, dan rate limiting (`5/menit`).
- **Panel Administrasi (`/admin/aplikasi`):** Terlindungi middleware `auth`, dilengkapi DataTables (search, sort, pagination), CRUD lengkap, validasi server-side, upload & preview gambar JPG/PNG (maks 2 MB), dan modal konfirmasi hapus.
- **Export Laporan PDF (`/admin/laporan/aplikasi/pdf`):** PDF A4 landscape seluruh data terkini (termasuk saat data kosong) dengan identitas mahasiswa dan waktu ekspor `Asia/Jakarta`.

## Cara Menjalankan di Komputer Lokal

1. Pastikan **PHP 8.3+**, **Composer**, dan **MySQL/MariaDB** (mis. XAMPP/Laragon) sudah tersedia dan berjalan.
   Aktifkan ekstensi PHP `zip`, `pdo_mysql` dan `zlib`. Ekspor PDF mendukung JPEG dan PNG non-interlaced hingga 8 bit per kanal tanpa GD. Untuk PNG 16 bit, interlaced, atau PNG dengan kanal alfa yang melebihi 32 MiB setelah dekompresi, gunakan GD atau simpan ulang ikon sebagai JPEG atau PNG RGB 8 bit non-interlaced.
2. Buat database MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS db_uas_251011700713
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Salin `.env.example` menjadi `.env` (jika belum ada), lalu sesuaikan kredensial MySQL dan akun admin lokal:
   ```dotenv
   DB_DATABASE=db_uas_251011700713
   DB_USERNAME=root
   DB_PASSWORD=

   UAS_ADMIN_USERNAME=admin
   UAS_ADMIN_PASSWORD=isi_password_lokal_anda
   ```
4. Pasang dependensi (jika folder `vendor/` belum ada), generate key, migrasi, seed, dan buat storage link:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```
   Seeder menyalin enam ikon demo dari `database/seeders/images/` ke disk publik bila diperlukan. Saat memindahkan data sendiri, salin juga file unggahan di `storage/app/public/aplikasi/`.
5. Jalankan server lokal:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
6. Buka `http://127.0.0.1:8000` untuk katalog publik, atau `http://127.0.0.1:8000/login` untuk masuk panel admin menggunakan akun dari `.env`.

## Menjalankan Pengujian Otomatis

Buat database terpisah `db_uas_251011700713_test` terlebih dahulu (sudah dikonfigurasi di `phpunit.xml` agar tidak menyentuh database demo), lalu jalankan:

```bash
php artisan test
```

## Dokumentasi Tambahan
- [design-system/appdirectory/MASTER.md](design-system/appdirectory/MASTER.md) — sistem desain & tokens
- [docs/architecture.md](docs/architecture.md) — arsitektur MVC & alur sistem
- [docs/testing.md](docs/testing.md) — laporan hasil pengujian
- [docs/design/audit.md](docs/design/audit.md) — audit visual Unslop
- [docs/agent-progress.md](docs/agent-progress.md) — log fase & status skills
