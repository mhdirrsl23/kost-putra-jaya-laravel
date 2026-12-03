# Kost Putra Jaya — Sistem Manajemen Kos (Laravel 12)

Aplikasi hasil migrasi dari proyek PHP native (`index.php` + 15 endpoint `api/*.php`) ke **Laravel 12** dengan **Blade + Bootstrap 5.3 CDN + Bootstrap Icons + font Poppins**. Tidak memakai Breeze/Jetstream/Tailwind/Vite dan tidak memerlukan Node.js.

Tampilan, alur bisnis, nama tabel/kolom, enum, warna utama (`#0049a9`), serta teks landing page dipertahankan dari proyek asli. Password kini disimpan sebagai hash, autentikasi memakai session Laravel, dan seluruh data (kamar, penghuni, tagihan, transaksi, keluhan, pengumuman) tersimpan di database.

## Prasyarat

- PHP 8.2 atau lebih baru (diuji pada PHP 8.5)
- Composer
- MySQL 8
- Ekstensi PHP: `pdo_mysql`, `fileinfo`, `gd`, `mbstring`, `zip`

## Cara Menjalankan

```bash
# 1. Masuk ke folder proyek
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

Untuk menjalankan pengecekan tunggakan otomatis setiap hari pukul 00.05:

```bash
php artisan schedule:work
```

Perintah dapat juga dijalankan manual:

```bash
php artisan kost:cek-tunggakan
```

## Pengujian

```bash
php artisan test
```

## Akun Demo

| Peran | Username | Password | Keterangan |
|---|---|---|---|
| Admin | `admin` | `admin123` | Dashboard pengelola |
| Penghuni | `K003` | `penghuni123` | Budi Santoso, sewa aktif K003 |

> **Peringatan:** segera ganti password akun demo setelah aplikasi dipasang, terutama jika dipakai di lingkungan selain lokal.

## Fitur Utama

- Landing page: hero + pencarian, tentang, kontak, daftar kamar dengan filter AC/Non AC + pencarian + harga maksimal, modal detail kamar, booking, pengumuman, dan tata tertib 9 butir.
- Auth: login username + password, register penghuni dengan verifikasi kode kamar + no HP sewa aktif, logout, middleware peran `admin`/`penghuni`.
- Admin: manajemen kamar + inventaris, validasi booking, validasi/tolak pembayaran, generate tagihan bulanan, laporan keuangan dengan pemisahan pemasukan/pengeluaran/saldo, tambah pengeluaran, keluhan + ubah status, kelola pengumuman.
- Penghuni: profil sewa, tagihan miliknya + upload bukti bayar, ajukan keluhan + riwayat keluhan.
- Sanksi tunggakan dijalankan lewat Artisan command (tanpa menghapus data otomatis).
- Upload gambar tervalidasi (jpg/jpeg/png, maksimal 2 MB) dan disimpan di disk `public`.
