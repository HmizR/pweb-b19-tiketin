# Final Project: Tiketin

| NRP | Nama | Kelas |
| --- | --- | --- |
| 5025251246 | Hamizan Rifqi Afandi | Pemrograman Web (B) |
| 5025251253 | Darryl Ardan Wicaksono | Pemrograman Web (B) |

> **Live Website:** https://pweb.kubela.id/final-project/
>
> **Source Code:** https://github.com/HmizR/pweb-b19-tiketin

## Deskripsi

TiketIn adalah sistem informasi manajemen tiket event berbasis web untuk penyelenggara. Admin login untuk mengelola data event, jenis tiket, dan pemesanan, lalu memantau penjualan lewat dashboard dan halaman laporan. Pemesanan dicatat oleh admin atas nama pembeli, dan kuota tiket berkurang otomatis. Seluruh data tersimpan di MySQL dengan backend PHP Native.

## Fitur

- Login dan logout admin, dengan password memakai password_hash() dan password_verify()
- CRUD event (nama, tanggal, lokasi, kategori)
- CRUD jenis tiket (Regular, VIP, Early Bird) dengan harga dan kuota
- CRUD pemesanan, dengan data pembeli dan jumlah tiket
- Pencarian dan filter event atau pemesanan
- Dashboard: total event, tiket terjual, pendapatan, dan bar sisa kuota
- Laporan penjualan per event atau per periode

## Project Structure

```
tiketin/
├── config/
│   └── database.php          # koneksi PDO
├── includes/
│   ├── auth.php              # cek session, require_login()
│   ├── functions.php         # helper: e(), rupiah(), flash(), csrf
│   ├── header.php            # <head>, navbar, sidebar
│   └── footer.php            # script JS, penutup HTML
├── pages/
│   ├── dashboard.php
│   ├── events/               # index, create, edit, delete
│   ├── ticket_types/
│   ├── orders/               # + print.php (e-tiket)
│   └── reports/
├── assets/
│   ├── css/style.css
│   ├── js/app.js             # validasi, hitung total, warna bar kuota
│   └── img/
├── database/
│   └── tiketin.sql           # skema + data contoh + akun admin
├── login.php
├── logout.php
├── index.php                 # redirect ke login/dashboard
└── README.md
```

## Desain UI

Antarmuka menggunakan Bootstrap 5 dengan gaya visual bertema tiket. Warna utama ungu, jingga, dan latar lavender digunakan bersama font Bricolage Grotesque untuk judul dan Figtree untuk teks. Pada layar desktop, navigasi berada di sidebar; tampilan disesuaikan untuk layar kecil. Komponen kartu, tabel, formulir, kode pesanan, dan ringkasan dashboard memakai bentuk membulat dan aksen garis putus-putus seperti sobekan tiket. Gaya khusus aplikasi berada di `assets/css/style.css`.

## Desain Tabel

Database MySQL terdiri dari empat tabel:

- `users` menyimpan nama, username unik, hash password, dan waktu pembuatan akun.
- `events` menyimpan nama, kategori, lokasi, tanggal, deskripsi, dan waktu pembuatan event.
- `ticket_types` menyimpan jenis tiket, harga, kuota, jumlah terjual, dan relasi ke event. Penghapusan event menghapus jenis tiket terkait (`ON DELETE CASCADE`).
- `orders` menyimpan kode pesanan, jenis tiket, data pembeli, jumlah tiket, total harga, waktu pemesanan, dan admin pencatat. Jenis tiket yang sudah dipesan tidak dapat dihapus (`ON DELETE RESTRICT`); jika akun admin dihapus, `created_by` menjadi `NULL`.

Relasi: satu event memiliki banyak jenis tiket; satu jenis tiket dapat memiliki banyak pesanan; satu akun admin dapat tercatat sebagai pembuat banyak pesanan. Sisa kuota dihitung dari `ticket_types.quota - ticket_types.sold`. Definisi tabel dan data contoh tersedia di `database/tiketin.sql`.

## Arsitektur App

TiketIn memakai PHP Native dengan pola halaman server-rendered. `index.php` mengarahkan pengguna ke halaman login atau dashboard berdasarkan sesi. Halaman terlindungi memuat `includes/auth.php`, yang memulai sesi, memuat koneksi database serta helper, dan menyediakan `require_login()`. Koneksi PDO membaca konfigurasi lokal dari `.env` melalui `config/database.php`; query aplikasi dijalankan melalui helper `q()` dengan prepared statements.

Halaman di `pages/` menangani dashboard, event, jenis tiket, pesanan, laporan, dan profil. Formulir perubahan data memakai token CSRF. `includes/header.php` dan `includes/footer.php` menyediakan kerangka halaman, sedangkan `assets/css/style.css` dan `assets/js/app.js` menangani tampilan dan interaksi browser. Data persisten disimpan di MySQL sesuai skema `database/tiketin.sql`.

## Screenshots

| Halaman | Screenshot |
| --- | --- |
| Halaman Login (`login.php`) | ![image](https://hamizanrifqi.kubela.id/media/9fb77a75-5f60-42b8-ab7f-0458310bd60f) |
| Halaman Dashboard (`pages/dashboard.php`) | ![image](https://hamizanrifqi.kubela.id/media/c4f30a0c-feca-4cfb-b940-b61ded5b448c) |
| Halaman List Event (`pages/events/index.php`) | ![image](https://hamizanrifqi.kubela.id/media/05c198ec-d416-4352-bfae-ff590432ba10) |
| Halaman List Jenis Tiket (`pages/ticket_types/index.php`) | ![image](https://hamizanrifqi.kubela.id/media/39732118-fc22-410b-97c3-62f5abe925e8) |
| Halaman List Pesanan Tiket (`pages/orders/index.php`) | ![image](https://hamizanrifqi.kubela.id/media/e625780a-8a55-4dca-a9ae-9926597f7320) |
| Halaman Laporan (`pages/reports/index.php`) | ![image](https://hamizanrifqi.kubela.id/media/3939e54c-81d8-4379-b5b4-4074f3607f80) |
| Halaman Tambah Event (`pages/events/form.php`) | ![image](https://hamizanrifqi.kubela.id/media/c35b3de8-a278-4704-b706-326c7dbae742)
| Halaman Tambah Jenis Tiket (`pages/ticket_types/form.php`) | ![image](https://hamizanrifqi.kubela.id/media/a2f71003-be2d-4378-a26a-cd41253ff482) |
| Halaman Tambah Pesanan Tiket (`pages/orders/form.php`) | ![image](https://hamizanrifqi.kubela.id/media/645dcdfc-9c41-4b92-915b-37e0f64b502b) |

## Referensi

- https://fajarbaskoro.blogspot.com/2026/12/final-project-pemrograman-web-2026.html
