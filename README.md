# Tiketin

Sistem informasi manajemen tiket event (PHP Native, MySQL, Bootstrap 5).

## Cara menjalankan
1. Salin folder `tiketin` ke `htdocs` (XAMPP). Jika nama folder berbeda, ubah `BASE_URL` di `config/database.php`.
2. Salin `.env.example` menjadi `.env`, lalu isi `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` sesuai konfigurasi MySQL lokal.
3. Nyalakan Apache dan MySQL, lalu impor `database/tiketin.sql` lewat phpMyAdmin.
4. Buka `http://localhost/tiketin`.
5. Login: username `admin`, password `admin123`.

## Konvensi tim
- Semua query lewat `q($sql, $params)` (otomatis prepared statement).
- Semua output ke HTML dibungkus `e()`.
- Setiap halaman diawali `require_login()`, lalu isi `$title` dan `$active` sebelum memuat `header.php`.

## Kesesuaian dengan ketentuan ujian
| Ketentuan | Lokasi |
|---|---|
| HTML, CSS, Bootstrap 5 | `includes/header.php`, `assets/css/style.css` |
| JavaScript | `assets/js/app.js` (validasi form, konfirmasi hapus, total bayar otomatis, warna bar kuota) |
| PHP Native + MySQL | seluruh `pages/`, `config/database.php` |
| Login dan logout | `login.php`, `logout.php`, `require_login()` |
| CRUD | Event, Jenis tiket, Pesanan |
| Pencarian | kotak cari di daftar Event, Jenis tiket, Pesanan (`search_bar()`) |
| Dashboard | `pages/dashboard.php` |
| `password_hash()` dan `password_verify()` | `login.php` (verify), `pages/profile.php` (verify dan hash) |
| Prepared statements | semua query lewat `q()` di `includes/functions.php` |
