# SIMASET — Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web CRUD berbasis **PHP Native** (gabungan pemrograman terstruktur & OOP `mysqli`), **MySQL/MariaDB**, **Bootstrap 5**, **CSS3**, dan **SweetAlert2** untuk Uji Kompetensi BNSP Skema **Pemrogram Muda** (`003/Dok.SKM-03/UNIP-2025`) — LSP Universitas IPWIJA.

## Fitur Utama
- **CRUD Pengguna (`pengguna`)** & **CRUD Produk (`produk`)** dengan skema database persis SRS Bab 5 (`id_pengguna`, `nama`, `email`, `id_produk`, `nama_produk`, `harga`, `stok`).
- **Pencarian & Filter URL-Synced** (`?q=&tab=`) pada halaman utama `index.php` menggunakan Prepared Statement (`LIKE ?`).
- **Keamanan `NFR-S.1` / `NFR-I.6`**: Seluruh query DML menggunakan **Prepared Statements** (`mysqli::prepare` + `bind_param`), sanitasi output HTML via `e()` (`htmlspecialchars`), dan validasi whitelist pada `delete.php`.
- **Validasi Sisi Server**: Menolak field kosong, format/duplikasi email, serta harga dan stok non-angka, negatif, atau melebihi batas `INT(11)`.
- **Antarmuka Responsif Bootstrap 5 + SweetAlert2**: Konfirmasi hapus interaktif (`Ya, Hapus!` / `Batal`), notifikasi sukses/error, dan pengukuran durasi query `< 1 detik` (`NFR-I.9`).

## Struktur Direktori
- `database.sql` — Skema database `db_simaset` dan data awal.
- `koneksi.php` — Inisialisasi sesi, koneksi database, dan helper terstruktur (`e`, `setFlash`, `getFlash`, `formatRupiah`, `redirect`).
- `classes/` — Kelas OOP `Database.php`, `Pengguna.php`, `Produk.php`.
- `includes/` — Template `header.php` dan `footer.php`.
- `assets/css/style.css` — Custom CSS3 di atas Bootstrap 5.
- `index.php`, `create_pengguna.php`, `update_pengguna.php`, `create_produk.php`, `update_produk.php`, `delete.php` — Halaman aplikasi.
- `tests/run_tests.php` — Skrip pengujian unit program (`J.620100.033.02`).
- `docs/` — Dokumen perancangan UML, Flowchart, ERD, & LRS (`.md` dan `.drawio`).

## Menjalankan Aplikasi

### 1. Laragon / XAMPP
1. Salin folder proyek ke `C:\laragon\www\simaset` (atau `C:\xampp\htdocs\simaset`).
2. Jalankan Apache dan MySQL, buka **phpMyAdmin**, lalu impor file `database.sql`.
3. Akses `http://localhost/simaset/index.php` di browser.

### 2. PHP Built-in Server (macOS / Linux)
1. Impor skema database:
   ```bash
   mysql -u root < database.sql
   ```
2. Jalankan server PHP:
   ```bash
   php -S 127.0.0.1:8080
   ```
3. Buka `http://127.0.0.1:8080/index.php`.

*(Kredensial default `localhost`, user `root`, password kosong, database `db_simaset` dapat dioverride lewat environment variable `SIMASET_DB_HOST`, `SIMASET_DB_USER`, `SIMASET_DB_PASS`, `SIMASET_DB_NAME`, dan `SIMASET_DB_PORT`.)*

## Pengujian Unit Program
```bash
php tests/run_tests.php
```
