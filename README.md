# Sistem Katalog Layanan (Service Catalogue)
### Unit Sistem Informasi - PT Kereta Api Indonesia (Persero)

Aplikasi web prototipe antarmuka (UI) **Sistem Katalog Layanan TI** yang dirancang khusus untuk mendokumentasikan spesifikasi teknis, Service Level Agreement (SLA), cakupan pengguna, serta siklus hidup layanan TI di lingkungan PT Kereta Api Indonesia (Persero).

Dibangun menggunakan **Laravel 12 (PHP 8.3+)**, **Blade Template**, dan **Tailwind CSS v4** dengan palet warna korporat resmi KAI (*Deep Navy & Signature Orange*).

---

## Fitur & Halaman yang Tersedia

1. **Autentikasi & Login (`/login`)**:
   - Form kredensial Username/NIPP dan Password.
   - Branding resmi KAI dan penanganan validasi.

2. **Dashboard Manajemen Layanan (`/dashboard`)**:
   - 4 Kartu Metrik Ringkasan: *Total Layanan*, *Production* (Hijau), *Development* (Kuning/Amber), dan *Archived* (Abu-abu).
   - Tabel 5 layanan terakhir yang mengalami pembaruan konfigurasi/SLA.
   - Pintasan navigasi cepat.

3. **Katalog & Daftar Layanan (`/layanan`)**:
   - Tabel data layanan lengkap: No, Nama Layanan, Status (badge), Service Owner, Person In Charge (PIC), dan Aksi (*Lihat*, *Edit*, *Hapus*).
   - Pencarian cerdas berdasarkan kata kunci (nama layanan, deskripsi, PIC, owner).
   - Filter tab status (*Semua*, *Production*, *Development*, *Archived*).
   - Navigasi paginasi antarmuka.

4. **Detail Spesifikasi Layanan (`/layanan/{id}`)**:
   - Tampilan tabel dua kolom (*Label* dan *Isi*) yang menampilkan 10 atribut spesifikasi wajib secara komprehensif.

5. **Form Tambah & Edit Layanan (`/layanan/tambah` & `/layanan/{id}/edit`)**:
   - Satu *reusable Blade view* untuk operasi penambahan dan penyuntingan.
   - Tanda bintang merah (`*`) untuk setiap kolom wajib diisi.
   - Validasi input dengan pesan berbahasa Indonesia.

6. **Riwayat Perubahan & Audit Trail (`/riwayat-perubahan`)**:
   - Tabel audit log mencakup: Tanggal & Waktu, Nama Layanan, Diubah Oleh, dan Keterangan Perubahan.

7. **Manajemen Pengguna (`/pengguna`)**:
   - Daftar akun pengguna sistem dengan indikator Role (*Admin* / *Viewer*) dan status keaktifan.
   - Modal interaktif untuk pendaftaran akun pengguna baru.

---

## 10 Atribut Wajib Layanan

Setiap entri katalog memuat 10 spesifikasi standar manajemen layanan TI:
1. **Service**: Nama resmi layanan TI.
2. **Status**: Pilihan siklus hidup (`Production`, `Development`, `Archived`).
3. **Description**: Penjelasan mendalam mengenai fungsionalitas dan tujuan strategis layanan.
4. **Customer**: Pihak atau unit kerja yang berhak mengakses atau mendapatkan layanan.
5. **Output**: Hasil langsung atau keluaran yang dihasilkan sistem.
6. **Service Hour**: Rentang waktu ketersediaan operasional layanan (misal: 24/7).
7. **Performance Standard**: Service Level Agreement (SLA), target ketersediaan, atau response time.
8. **Service Owner**: Departemen dan Divisi pemilik akuntabilitas layanan.
9. **Person In Charge (PIC)**: Unit teknis atau personil pelaksana operasional.
10. **Interested Parties**: Mitra pendukung, penyedia infrastruktur cloud, perbankan, atau vendor eksternal.

---

## Struktur Kode & Desain Arsitektur

Struktur kode telah dipisahkan secara modular untuk mempermudah integrasi ke basis data MySQL pada tahap pengembangan lanjutan:

- **Repository / Mock Data Storage**:
  - `app/Repositories/CatalogueRepository.php`
  - Menyimpan data dummy 8 layanan realistis KAI (Email Korporat, VPN, Ticketing Access by KAI, Helpdesk IT Care 121, SOPKT Realtime, dsb.) dengan penyimpanan berbasis session. Setiap operasi tambah, ubah, dan hapus dapat langsung diuji secara dinamis di peramban (browser).
- **Controllers**:
  - `app/Http/Controllers/AuthController.php`
  - `app/Http/Controllers/DashboardController.php`
  - `app/Http/Controllers/ServiceController.php`
  - `app/Http/Controllers/ChangeLogController.php`
  - `app/Http/Controllers/UserController.php`
- **Routing**:
  - `routes/web.php`
- **Blade Views & Partials**:
  - `resources/views/layouts/app.blade.php` (Layout utama responsif)
  - `resources/views/layouts/partials/sidebar.blade.php` (Sidebar KAI dengan toggle drawer mobile)
  - `resources/views/layouts/partials/header.blade.php` (Header nama user & unit SI)
  - `resources/views/auth/login.blade.php`
  - `resources/views/dashboard/index.blade.php`
  - `resources/views/services/index.blade.php`
  - `resources/views/services/show.blade.php`
  - `resources/views/services/form.blade.php`
  - `resources/views/changelogs/index.blade.php`
  - `resources/views/users/index.blade.php`

---

## Cara Menjalankan Project

Pastikan lingkungan Anda telah terpasang **PHP >= 8.2**, **Composer**, dan **Node.js (>= 18)**.

### 1. Pasang Dependensi PHP (Composer)
```bash
composer install
```

### 2. Pasang Dependensi Aset & Bangun CSS (Tailwind)
```bash
npm install
npm run build
```
*(Opsional: Jalankan `npm run dev` jika ingin mengaktifkan Vite Hot-Module-Reloading saat proses modifikasi tampilan).*

### 3. Konfigurasi Environment & Application Key
Salin file `.env.example` (jika belum ada) dan generate key:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Jalankan Server Lokal Laravel
```bash
php artisan serve
```

Buka peramban (browser) dan akses alamat:
```
http://127.0.0.1:8000
```

> **Catatan Login Prototipe:**
> Anda dapat langsung menekan tombol **"Masuk ke Sistem"** pada halaman login (kredensial default: Username `rian.ardianto` / Password apa saja) untuk langsung mengeksplorasi seluruh fitur sistem.
