# Aplikasi Manajemen Katering

Aplikasi PHP Native untuk mengelola menu, pesanan, daftar kerja dapur, riwayat pemesan, dan rekomendasi OmniRoute.

## Persyaratan

- XAMPP dengan PHP 8.1 atau lebih baru
- MySQL/MariaDB
- Ekstensi PHP `pdo_mysql` dan `curl`
- Browser modern

## Instalasi di XAMPP

1. Pastikan folder proyek berada di `C:\xampp\htdocs\katering`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih tab Import, lalu impor `database.sql`.
4. Jika konfigurasi MySQL berbeda, ubah variabel lingkungan Windows atau nilai default di `config/config.php`.
5. Untuk OmniRoute, isi API key dan nama model melalui variabel lingkungan `OMNI_API_KEY` dan `OMNI_MODEL`, lalu restart Apache.
   - Contoh PowerShell (untuk sesi saat ini): `$env:OMNI_API_KEY="..."`; `$env:OMNI_MODEL="..."`.
   - Untuk penggunaan permanen, gunakan Environment Variables Windows.
   - Jangan menaruh API key di HTML atau JavaScript.
6. Buka `http://localhost/katering/index.php`.

## Akun awal

Semua akun awal menggunakan password `admin123`:

- `admin`
- `petugas1`
- `petugas2`
- `petugas3`

Untuk penggunaan produksi, ubah password melalui proses pengelolaan pengguna yang aman. Aplikasi hanya menyediakan empat akun internal seperti kebutuhan studi kasus.

## Konfigurasi database

Nilai default:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `db_katering`
- User: `root`
- Password: kosong

Nilai dapat diganti melalui variabel lingkungan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.

## Struktur

- `api/index.php` - router REST API
- `config/` - database, sesi, validasi, dan konfigurasi server
- `assets/` - CSS dan JavaScript
- `index.php` - login
- `dashboard.php` - halaman utama
- `logout.php` - logout
- `database.sql` - schema dan data awal
- `API.md` - dokumentasi endpoint

## Penggunaan

Setelah login, gunakan sidebar untuk mengelola menu, pesanan, daftar kerja dapur, rekomendasi AI, dan riwayat pemesan. Menu nonaktif tetap tersimpan dan tidak dapat dipilih untuk pesanan baru. Harga pada detail pesanan disimpan sebagai snapshot.
