# Laporan Pengujian — AppDirectory

- **Tanggal:** 16 Desember 2026
- **Environment:** Windows, PHP `8.5.13` (XAMPP), Laravel `12.77.0`, MariaDB `10.11.19`
- **Database Testing:** `db_uas_251011700713_test` (terpisah dari `db_uas_251011700713`)
- **Perintah:** `C:\xampp\php\php.exe artisan test`
- **Hasil Ringkas:** **14 passed (99 assertions), 0 failed** (3.22s)

## Hasil Per Skenario PRD

| ID | Skenario | Status | Keterangan |
|---|---|---|---|
| T01 | Guest membuka katalog `/` dan detail `/aplikasi/{id}` (termasuk empty state) | **PASS** | PHPUnit `AppDirectoryTest::test_t01_*` |
| T02 | Guest GET `/admin`, CRUD, dan PDF | **PASS** | Semua redirect ke `/login` |
| T03 | Guest POST/PUT/DELETE admin | **PASS** | Ditolak, database tidak berubah |
| T04 | Login username/password benar | **PASS** | Redirect ke `admin.aplikasi.index`, sesi terautentikasi |
| T05 | Login salah/kosong | **PASS** | Error validasi/generik, tidak login |
| T06 | Create valid + upload gambar | **PASS** | Tersimpan di DB & storage, tampil di katalog |
| T07 | Create field kosong | **PASS** | Ditolak dengan error per field |
| T08 | Upload file salah tipe (`text/plain`) | **PASS** | Ditolak tanpa menyimpan file |
| T09 | Edit form memuat data lama | **PASS** | HTTP 200 & data lama tampil |
| T10 | Update tanpa gambar baru | **PASS** | Path & file lama tetap aman |
| T11 | Update dengan gambar baru | **PASS** | Path berubah, file lama terhapus |
| T12 | Update invalid | **PASS** | Data dan file lama tidak berubah |
| T13 | Hapus data | **PASS** | Record & file terhapus |
| T14 | Detail/edit ID tidak ada | **PASS** | HTTP 404 |
| T15 | DataTables search, sort, pagination (browser) | **NOT RUN** | Perlu uji manual di browser |
| T16 | Export PDF berisi data | **PASS** | MIME `application/pdf`, diawali `%PDF` (fallback nama file saat PHP GD nonaktif) |
| T17 | Export PDF saat data kosong | **PASS** | PDF valid dengan keterangan kosong |
| T18 | Logout dan akses ulang admin | **PASS** | Harus login ulang |
| T19 | Anti-XSS payload `<script>` | **PASS** | Output ter-escape di Blade |
| T20 | Responsif 360px/768px/1280px & keyboard (browser) | **NOT RUN** | Perlu uji manual di browser |
| T21 | Uji offline lokal | **PASS (aset)** | Seluruh CSS/JS/DataTables/gambar disimpan lokal di `public/assets/` |
| T22 | Instal ulang dari handover | **NOT RUN** | Perlu simulasi di komputer penguji |
| T23 | Throttle login (5 percobaan/menit) | **PASS** | Percobaan ke-6 mengembalikan HTTP 429 |
| T24 | Pencarian publik (`/?q=...`) | **PASS** | Filter & empty state hasil sesuai |

## Catatan Keterbatasan Environment
- Ekstensi `php_gd.dll` diblokir oleh **Windows Application Control policy** di komputer lokal ini. `AplikasiReportController` menangani kondisi tersebut secara aman sehingga PDF tetap tergenerate valid tanpa error 500; pada komputer penguji dengan PHP `gd` aktif, thumbnail PNG/JPEG akan otomatis disematkan sebagai *data URI* lokal.
