# Kost Putra Jaya — Sistem Manajemen Kos

Aplikasi web untuk mengelola operasional kos secara terpusat: data kamar, booking, tagihan bulanan, pembayaran, keluhan, pengumuman, dan laporan keuangan. Aplikasi memiliki dua peran pengguna, yaitu admin/pengelola dan penghuni.

## Fitur Utama

### Landing Page

- Hero dan pencarian kamar.
- Filter kamar berdasarkan tipe AC/Non AC, kata kunci, dan harga maksimal.
- Modal detail kamar, foto kamar, dan formulir booking.
- Pengumuman dan tata tertib kos.

### Autentikasi dan Hak Akses

- Login menggunakan username dan password.
- Registrasi penghuni dengan verifikasi kode kamar dan nomor HP yang terdaftar pada sewa aktif.
- Logout dan proteksi halaman menggunakan session Laravel.
- Middleware role untuk memisahkan akses admin dan penghuni.

### Admin/Pengelola

- Manajemen kamar beserta foto dan inventaris.
- Validasi atau penolakan booking.
- Generate tagihan bulanan untuk seluruh sewa aktif.
- Validasi atau penolakan bukti pembayaran.
- Checkout penghuni dan aktivasi kembali sewa berstatus sanksi.
- Laporan keuangan: pemasukan, pengeluaran, dan saldo.
- Pengelolaan keluhan dan pengumuman.

### Penghuni

- Melihat profil dan detail sewa aktif.
- Melihat tagihan bulanan.
- Mengunggah bukti pembayaran.
- Mengajukan keluhan dan melihat riwayatnya.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13 |
| Bahasa | PHP 8.3+ |
| Database | MySQL 8 |
| Template | Blade |
| UI | Bootstrap 5.3, Bootstrap Icons, font Poppins (CDN) |
| Interaksi | JavaScript Fetch API |
| Pengujian | PHPUnit 12 |

Aset frontend dimuat melalui CDN, sehingga tidak memerlukan Node.js atau proses build Vite.

## Konsep Laravel yang Diterapkan

- Routing dan route model binding.
- Controller untuk memisahkan logika halaman dan aksi.
- Eloquent ORM beserta relasi antar-model.
- Migration dan seeder untuk struktur serta data awal.
- Blade layout dan partial.
- Validasi request di sisi server.
- Autentikasi berbasis session dan middleware role.
- Penyimpanan file upload pada disk `public`.
- Respons JSON untuk interaksi AJAX.
- Feature test menggunakan PHPUnit.

## Struktur Database

| Tabel | Fungsi | Relasi Utama |
|---|---|---|
| `users` | Akun login admin dan penghuni | Satu user dapat memiliki satu data penghuni |
| `kamar` | Data kamar, harga, status, dan foto | Memiliki banyak inventaris dan penyewaan |
| `penghuni` | Data identitas penghuni | Milik satu user, memiliki banyak penyewaan |
| `penyewaan` | Data booking/sewa kamar | Milik satu penghuni dan satu kamar, memiliki banyak tagihan dan keluhan |
| `tagihan` | Tagihan bulanan | Milik satu penyewaan, memiliki satu transaksi |
| `transaksi` | Pemasukan dan pengeluaran | Terhubung ke tagihan dan penyewaan |
| `keluhan` | Keluhan penghuni | Milik satu penyewaan |
| `pengumuman` | Informasi dari pengelola | Berdiri sendiri |
| `inventaris` | Barang dan kondisi inventaris kamar | Milik satu kamar |

## Prasyarat

- PHP 8.3 atau lebih baru (diuji pada PHP 8.5)
- Composer
- MySQL 8
- Ekstensi PHP: `pdo_mysql`, `fileinfo`, `gd`, `mbstring`, `zip`

## Instalasi dan Menjalankan

```bash
# 1. Clone repository
git clone https://github.com/mhdirrsl23/kost-putra-jaya-laravel.git
cd kost-putra-jaya-laravel

# 2. Install dependency
composer install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kost_putra_jaya
DB_USERNAME=root
DB_PASSWORD=
```

Buat database kosong bernama `kost_putra_jaya`, lalu jalankan:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Demo

| Peran | Username | Password | Keterangan |
|---|---|---|---|
| Admin | `admin` | `admin123` | Dashboard pengelola |
| Penghuni | `K003` | `penghuni123` | Budi Santoso, sewa aktif K003 |

> **Peringatan:** segera ganti password akun demo setelah aplikasi dipasang, terutama jika dipakai di lingkungan selain lokal.

## Pengujian

```bash
php artisan test
```

Pengujian mencakup autentikasi, pembatasan akses berdasarkan role, landing page, dan validasi booking.

## Struktur Direktori

| Path | Keterangan |
|---|---|
| `app/Http/Controllers` | Controller untuk halaman dan aksi aplikasi |
| `app/Models` | Model Eloquent dan relasi antar-tabel |
| `database/migrations` | Struktur tabel database |
| `database/seeders` | Data awal kamar, user, dan penghuni |
| `resources/views` | Template Blade untuk landing, admin, dan penghuni |
| `routes/web.php` | Definisi route aplikasi |
| `public/js/app.js` | Interaksi JavaScript dan AJAX |
| `tests/Feature` | Feature test aplikasi |

## Catatan Keamanan

- Password disimpan sebagai hash, bukan teks biasa.
- Form menggunakan proteksi CSRF dari Laravel.
- Upload file divalidasi berdasarkan tipe dan ukuran.
- File upload disimpan di disk `public` dan diakses melalui symbolic link.
