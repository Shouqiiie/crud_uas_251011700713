# Arsitektur & Alur Sistem — AppDirectory

Dokumen ini merangkum struktur teknis agar mudah dijelaskan saat presentasi/demo UAS Rekayasa Web.

## 1. Alur Request Laravel MVC

```text
Browser (Guest / Admin)
  -> routes/web.php
  -> Middleware (web, guest/throttle, atau auth)
  -> Controller
       - PublicAplikasiController (katalog & detail publik)
       - AuthController (login/logout manual berbasis session)
       - AplikasiMobileController (CRUD + validasi + upload gambar)
       - AplikasiReportController (export PDF seluruh data)
  -> Eloquent Model (User, AplikasiMobile)
  -> MySQL (db_uas_251011700713) & Storage disk 'public'
  -> Blade View (+ Bootstrap 5 + jQuery DataTables) / DomPDF
```

## 2. Mengapa Model `AplikasiMobile` Mendefinisikan `$table` dan `$primaryKey`?
Tabel utama bernama `aplikasi_mobile` (bukan `aplikasi_mobiles`) dengan primary key `id_aplikasi` (bukan `id`). Oleh karena itu model secara eksplisit menetapkan:
- `protected $table = 'aplikasi_mobile';`
- `protected $primaryKey = 'id_aplikasi';`

Dengan pengaturan ini, **route model binding** (`/aplikasi/{aplikasi}`, `/admin/aplikasi/{aplikasi}/edit`) otomatis mencari berdasarkan `id_aplikasi` dan mengembalikan `404` jika tidak ada.

## 3. Autentikasi Manual & Keamanan
- Tabel `users` memakai `username` (unik) dan `password` (otomatis di-hash via cast `'password' => 'hashed'`).
- Login dibatasi `throttle:5,1` (maks 5 percobaan/menit per IP).
- Setelah `Auth::attempt()` berhasil, `session()->regenerate()` dijalankan untuk mencegah *session fixation*.
- Logout memakai `POST` dengan `@csrf`, memanggil `Auth::logout()`, `session()->invalidate()`, dan `session()->regenerateToken()`.
- Seluruh route `/admin/*` dan PDF dilindungi middleware `auth`.
- Semua output Blade memakai `{{ ... }}` untuk mencegah XSS.

## 4. Upload & Siklus Hidup File Gambar
- Format yang diterima: `jpg`, `jpeg`, `png` maksimal `2048 KB`.
- Nama file dibuat acak oleh Laravel (`->store('aplikasi', 'public')`) dan hanya path relatif yang disimpan di MySQL.
- **Create gagal DB:** file baru langsung dihapus (kompensasi).
- **Update tanpa file baru:** file lama dipertahankan.
- **Update dengan file baru:** file baru disimpan dulu; file lama dihapus hanya setelah DB sukses diperbarui dan tidak dipakai record lain.
- **Delete:** record dihapus dulu, lalu file terkait dibersihkan bila tidak dipakai record lain.

## 5. Perbedaan DataTables vs Export PDF
- **DataTables** memproses pencarian, pengurutan, dan pagination di sisi browser pada tabel admin.
- **Export PDF** selalu melakukan query `AplikasiMobile::orderBy('id_aplikasi')->get()` langsung di server sehingga mencetak **seluruh data** terkini (tidak terpengaruh halaman/pencarian aktif di DataTables).
