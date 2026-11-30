# SportField

SportField adalah aplikasi web reservasi lapangan olahraga berbasis Laravel. Aplikasi ini membantu pemain melihat informasi dan ketersediaan lapangan, melakukan reservasi berdasarkan jadwal, serta melakukan simulasi pembayaran secara online.

## Identitas Kelompok

| Nama | NIM | Kelas |
|---|---|---|
| R. Rama Feryl Alfaro | 10124051 | IF-2 |
| Fazri Hariri | 10124070 | IF-2 |

## Fitur Aplikasi

### Pemain
- Registrasi, login, dan logout.
- Melihat daftar serta detail lapangan olahraga.
- Melihat jadwal dan ketersediaan lapangan.
- Melakukan reservasi berdasarkan tanggal dan jam.
- Melakukan simulasi pembayaran melalui QRIS dan Virtual Account.
- Melihat riwayat dan status reservasi.

### Admin
- Login sebagai administrator.
- Melihat dashboard admin.
- Mengelola data lapangan olahraga.
- Mengelola jadwal operasional lapangan.
- Melihat dan mengelola data reservasi.

### Fitur Tambahan
- Validasi ketersediaan dan bentrok jadwal reservasi.
- Batas waktu pembayaran selama 5 menit.
- Reservasi yang melewati batas waktu pembayaran akan kedaluwarsa secara otomatis dan slot kembali tersedia.
- Pembatasan hak akses berdasarkan role pengguna.

## Teknologi yang Digunakan

- PHP 8.3+
- Laravel 13
- MySQL/MariaDB
- Bootstrap 5.3.3
- Bootstrap Icons 1.11.3
- Composer

## Persyaratan Sistem

Pastikan perangkat sudah memiliki:
- PHP 8.3 atau lebih baru.
- Composer.
- MySQL atau MariaDB.

## Cara Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone https://github.com/raden-10124051/sportfield.git
   cd sportfield
   ```

2. Instal dependency Laravel:

   ```bash
   composer install
   ```

3. Salin file konfigurasi environment:

   ```bash
   cp .env.example .env
   ```

   Pada Windows PowerShell, gunakan:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Buat database MySQL dengan nama `sportfield`, kemudian sesuaikan konfigurasi database pada file `.env`:

   ```env
   APP_NAME=SportField
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sportfield
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan username dan password database dengan konfigurasi perangkat masing-masing.

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

8. Buka aplikasi melalui browser:

   ```text
   http://127.0.0.1:8000
   ```

## Akun Demo

Akun berikut dibuat melalui seeder untuk keperluan pengujian:

| Role | Email | Password |
|---|---|---|
| Admin | admin@sportfield.test | password |
| Pemain | player@sportfield.test | password |

## Menjalankan Penjadwalan Otomatis

Agar reservasi yang melewati batas waktu pembayaran dapat diperbarui secara otomatis, jalankan perintah berikut pada terminal terpisah selama aplikasi digunakan:

```bash
php artisan schedule:work
```

## Catatan

- Pembayaran QRIS dan Virtual Account pada aplikasi ini merupakan simulasi, bukan transaksi melalui payment gateway sungguhan.
- Aplikasi dijalankan secara lokal menggunakan Laravel development server.
- Repository GitHub: https://github.com/raden-10124051/sportfield
