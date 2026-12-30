# Sistem Katalog Layanan (Service Catalogue)

Aplikasi web untuk mengelola katalog layanan unit Sistem Informasi, dibuat sebagai tugas magang. Aplikasi ini digunakan untuk mencatat, mencari, dan memantau layanan beserta penanggung jawab, standar kinerja, dan riwayat perubahannya.

## Fitur

- **Login dan logout** dengan pembatasan percobaan login (rate limiting)
- **Hak akses berbasis role**
  - `admin`: lihat, tambah, ubah, hapus layanan, serta kelola pengguna
  - `viewer`: hanya dapat melihat Dashboard, Daftar Layanan, Detail Layanan, dan Riwayat Perubahan
- **Dashboard** berisi ringkasan jumlah layanan per status dan layanan yang terakhir diubah
- **Manajemen layanan** (CRUD) dengan validasi, pencarian, filter status, dan pagination
- **Riwayat perubahan otomatis** yang mencatat siapa mengubah apa dan kapan, termasuk saat layanan dihapus
- **Manajemen pengguna** (khusus admin)

## Teknologi

| Bagian | Teknologi |
|---|---|
| Framework | Laravel (PHP) |
| Tampilan | Blade + Tailwind CSS |
| Database | MySQL |

## Kebutuhan Sistem

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (bisa lewat XAMPP atau Laragon)

## Cara Menjalankan

1. Clone repository
   ```bash
   git clone https://github.com/abimanyusatriaa/katalog_layanan_kai.git
   cd katalog_layanan_kai
   ```

2. Install dependensi
   ```bash
   composer install
   npm install
   ```

3. Salin file environment dan buat application key
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   (Di Windows PowerShell, gunakan `copy .env.example .env`.)

4. Buat database kosong bernama `katalog_layanan_kai` di MySQL
   ```sql
   CREATE DATABASE katalog_layanan_kai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. Sesuaikan konfigurasi database di file `.env`
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=katalog_layanan_kai
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migration dan seeder
   ```bash
   php artisan migrate --seed
   ```

7. Jalankan aplikasi
   ```bash
   npm run build
   php artisan serve
   ```
   Untuk mode pengembangan, jalankan `npm run dev` di terminal terpisah. Aplikasi dapat dibuka di `http://127.0.0.1:8000`.

## Akun Contoh

Akun berikut dibuat oleh seeder, khusus untuk pengembangan.

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password123 |
| Viewer | viewer@example.com | password123 |

> Ganti password ini sebelum aplikasi digunakan di lingkungan sebenarnya.

## Struktur Database

- `users`: data pengguna beserta role (`admin` atau `viewer`)
- `services`: data layanan (nama, status, deskripsi, customer, output, jam layanan, standar kinerja, service owner, person in charge, interested parties)
- `service_histories`: riwayat perubahan layanan (jenis aksi, keterangan, pengguna yang mengubah)

Status layanan: `Development`, `Production`, dan `Archived`.

## Pengujian

```bash
php artisan test
```

Pengujian mencakup autentikasi, pembatasan hak akses, CRUD layanan, pencatatan riwayat perubahan, dan manajemen pengguna.

## Catatan

Seluruh data pada seeder adalah data fiktif untuk keperluan pengembangan dan demonstrasi.

## Pengembang

Abimanyu Satria Adji dan Fatur Setia Rahman, Prodi Teknologi Informasi,  Universitas Muhammadiyah Yogyakarta, program magang.