# Panduan Setup - crud_uas_251011700263

Aplikasi CRUD **Data UMKM Produk** (Laravel 13, MySQL, Bootstrap 5, DataTables, DomPDF).
Folder ini berisi file-file aplikasi yang **ditimpa/ditambahkan** ke project Laravel baru.

Kebutuhan: PHP 8.3+, Composer, MySQL/MariaDB (XAMPP / Laragon).

## 1. Buat project Laravel 13

```bash
composer create-project laravel/laravel:^13.0 crud_uas_251011700263
cd crud_uas_251011700263
```

## 2. Pasang DomPDF

```bash
composer require barryvdh/laravel-dompdf
```

## 3. Salin file aplikasi

Salin **seluruh isi** folder ini (`app`, `bootstrap`, `database`, `public`, `resources`, `routes`, `tests`)
ke dalam folder `crud_uas_251011700263`, pilih **Replace / Timpa** jika ada file yang sama.
(`PANDUAN-SETUP.md` ini tidak perlu disalin.)

## 4. Buat database MySQL

Buka phpMyAdmin atau terminal MySQL, lalu jalankan:

```sql
CREATE DATABASE db_uas_251011700263 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 5. Atur file `.env`

Ubah bagian berikut di `.env` (hapus tanda `#` jika ada):

```env
APP_NAME="UMKM Produk"
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_251011700263
DB_USERNAME=root
DB_PASSWORD=
```

Isi `DB_PASSWORD` jika MySQL Anda memakai password.

## 6. Migrasi, seeder, dan storage link

```bash
php artisan migrate --seed
php artisan storage:link
```

`--seed` membuat akun admin dan 5 data contoh. `storage:link` wajib agar gambar produk tampil.

## 7. Jalankan

```bash
php artisan serve
```

Buka http://127.0.0.1:8000

| Halaman | URL |
|---|---|
| Home / Portfolio | `/` |
| Login admin | `/login` |
| Dashboard | `/admin/dashboard` |
| Data produk (CRUD) | `/admin/produk` |
| Export PDF | `/admin/produk/export/pdf` |

**Akun admin:** username `admin`, password `admin123` (ubah di `database/seeders/AdminSeeder.php`).

## 8. Yang perlu Anda sesuaikan

- **Foto profil:** letakkan foto Anda di `public/images/profil.jpg`. Jika belum ada, tampil inisial "DR".
- **Email / Instagram / TikTok** di halaman Home: edit array `$profil` di `app/Http/Controllers/HomeController.php`.

## 9. Pengujian

Pengujian otomatis (memakai SQLite in-memory, tidak menyentuh MySQL Anda):

```bash
php artisan test
```

Checklist uji manual:

1. Buka `/admin/dashboard` tanpa login -> diarahkan ke `/login`.
2. Login dengan password salah -> muncul pesan error. Login `admin` / `admin123` -> masuk dashboard.
3. Tambah produk dengan form kosong -> pesan kesalahan muncul di bawah tiap input, data tidak tersimpan.
4. Tambah produk valid (dengan gambar) -> redirect ke daftar + pesan sukses.
5. Edit produk (dengan dan tanpa ganti gambar) -> data berubah.
6. Hapus produk -> muncul modal konfirmasi, lalu data terhapus.
7. Coba search, sorting, dan pagination di tabel.
8. Klik Export PDF -> PDF A4 berisi judul, tanggal cetak, dan seluruh data.
9. Logout -> kembali ke `/login`, dashboard tidak bisa dibuka lagi.
10. Perkecil jendela browser (tablet/HP) -> sidebar berubah menjadi menu geser.

## Catatan teknis

- Tabel `users` memakai kolom `id`, `username`, `password`, `timestamps` (password di-hash). Tabel `sessions` ikut dibuat karena session Laravel memakai driver database.
- Tabel `produks`: `id`, `id_produk` (unik), `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `timestamps`.
- Gambar dibatasi 2 MB. Jika data sangat banyak dengan gambar besar, pembuatan PDF bisa lambat.
- DataTables, Bootstrap, dan ikon dimuat dari CDN, jadi perlu koneksi internet saat membuka aplikasi.
