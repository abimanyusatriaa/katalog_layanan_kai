<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Email Korporat & Kolaborasi Kantor',
                'status' => 'Production',
                'description' => 'Layanan surat elektronik resmi perusahaan, kalender bersama, penyimpanan awan dokumen kerja, serta ruang rapat daring terpadu untuk seluruh pegawai.',
                'customer' => 'Seluruh pegawai tetap dan kontrak aktif di kantor pusat maupun kantor cabang wilayah.',
                'output' => 'Akun surel korporat aktif, kuota penyimpanan dokumen daring, dan akses rapat virtual terenkripsi.',
                'service_hour' => '24 Jam 7 Hari (24/7)',
                'performance_standard' => 'Ketersediaan sistem minimal 99,9% per bulan dengan waktu pengiriman pesan internal di bawah 30 detik.',
                'owner_department' => 'Departemen Infrastruktur TI',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Tim Layanan Pengguna & Kolaborasi',
                'interested_parties' => 'Penyedia Layanan Cloud Kolaborasi, Tim Keamanan Informasi, Penyedia Jaringan WAN.',
            ],
            [
                'name' => 'Jaringan Privat Virtual (VPN Korporat)',
                'status' => 'Production',
                'description' => 'Layanan koneksi jaringan terenkripsi untuk menghubungkan perangkat pegawai dinas luar dan pekerja jarak jauh ke aplikasi internal perusahaan secara aman.',
                'customer' => 'Pegawai operasional lapangan, staf kerja jarak jauh, dan teknisi pemeliharaan sistem.',
                'output' => 'Jalur akses intranet terenkripsi dilengkapi otentikasi ganda (MFA) dan pencatatan sesi akses.',
                'service_hour' => '24 Jam 7 Hari (24/7)',
                'performance_standard' => 'Uptime layanan minimal 99,5% dengan batas penanganan gangguan koneksi maksimal 30 menit.',
                'owner_department' => 'Departemen Jaringan & Keamanan',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Unit Pusat Operasi Jaringan (NOC)',
                'interested_parties' => 'Vendor Perangkat Firewall, Penyedia Jasa Telekomunikasi Utama.',
            ],
            [
                'name' => 'Portal Helpdesk & Service Desk TI',
                'status' => 'Production',
                'description' => 'Pusat layanan terpadu untuk pelaporan insiden perangkat keras, gangguan aplikasi, permintaan akses sistem, serta pemantauan penyelesaian tiket dukungan teknis.',
                'customer' => 'Seluruh unit kerja operasional, staf administrasi, dan manajemen di lingkungan perusahaan.',
                'output' => 'Nomor tiket pelaporan, penugasan teknisi jarak jauh maupun lapangan, dan laporan ringkasan SLA bulanan.',
                'service_hour' => 'Senin - Minggu, 06.00 - 22.00 WIB',
                'performance_standard' => 'Respon awal maksimal 15 menit dan penyelesaian kendala tingkat pertama maksimal 2 jam kerja.',
                'owner_department' => 'Departemen Layanan Pengguna',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Koordinator Service Desk Pusat',
                'interested_parties' => 'Mitra Dukungan Teknis Lapangan, Vendor Pemeliharaan Perangkat Keras.',
            ],
            [
                'name' => 'Aplikasi Tiketing & Reservasi Penumpang',
                'status' => 'Production',
                'description' => 'Platform pemesanan tiket perjalanan terpadu melalui aplikasi seluler dan loket stasiun, mencakup pemilihan kursi, pembayaran digital, dan penerbitan kode boarding.',
                'customer' => 'Calon penumpang umum, petugas loket pelayanan, dan unit komersial angkutan.',
                'output' => 'Tiket elektronik ber-QR Code, bukti transaksi pembayaran sah, dan data rekonsiliasi penjualan harian.',
                'service_hour' => '24 Jam 7 Hari (24/7)',
                'performance_standard' => 'Ketersediaan sistem 99,8% dengan waktu respon transaksi pembayaran kurang dari 2 detik.',
                'owner_department' => 'Departemen Aplikasi Komersial',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Tim Pengembangan Aplikasi Penumpang',
                'interested_parties' => 'Mitra Payment Gateway, Perbankan Nasional, Penyedia Infrastruktur Cloud.',
            ],
            [
                'name' => 'Portal Analitika Data & Pelaporan Manajemen',
                'status' => 'Development',
                'description' => 'Platform gudang data terpusat dan dasbor eksekutif untuk memantau kinerja okupansi rute, pendapatan harian, serta tren layanan pelanggan secara terintegrasi.',
                'customer' => 'Direksi, Kepala Divisi Perencanaan Strategis, dan Unit Pemasaran Perusahaan.',
                'output' => 'Dasbor visual interaktif, laporan analitik berkala, dan proyeksi permintaan perjalanan musiman.',
                'service_hour' => 'Jam Kerja Pengujian (08.00 - 17.00 WIB)',
                'performance_standard' => 'Target pembaruan data malam hari selesai sebelum pukul 05.00 WIB dengan akurasi data 99,9%.',
                'owner_department' => 'Departemen Data & Analitika',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Tim Rekayasa Data & Business Intelligence',
                'interested_parties' => 'Konsultan Arsitektur Data, Tim Integrasi Aplikasi Sumber.',
            ],
            [
                'name' => 'Sistem Pemeliharaan Aset & Sarana Digital',
                'status' => 'Development',
                'description' => 'Aplikasi pencatatan jadwal inspeksi berkala armada, riwayat perbaikan komponen, serta pengelolaan stok suku cadang di bengkel perawatan secara digital.',
                'customer' => 'Kepala Bengkel Perawatan, Pengawas Inspeksi Teknis, dan Unit Logistik Suku Cadang.',
                'output' => 'Surat perintah kerja digital, kartu riwayat perawatan aset, dan peringatan dini jadwal servis.',
                'service_hour' => 'Jam Operasional Uji Coba (07.30 - 16.30 WIB)',
                'performance_standard' => 'Waktu muat formulir inspeksi maksimal 1,5 detik dan sinkronisasi data luring-ke-daring 100%.',
                'owner_department' => 'Departemen Solusi Operasional',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Tim Pengembang Sistem Perawatan Aset',
                'interested_parties' => 'Vendor Perangkat Pemindai Barcode/RFID, Unit Pengadaan Barang.',
            ],
            [
                'name' => 'Sistem Presensi Biometrik Lokal (Legacy)',
                'status' => 'Archived',
                'description' => 'Sistem pencatatan kehadiran pegawai menggunakan mesin sidik jari lokal di masing-masing kantor yang kini telah digantikan oleh aplikasi presensi seluler terpusat.',
                'customer' => 'Unit Sumber Daya Manusia dan Auditor Kepatuhan (hanya akses arsip data historis).',
                'output' => 'Arsip rekapitulasi kehadiran pegawai periode lama dalam format dokumen terproteksi.',
                'service_hour' => 'Akses Arsip Berdasarkan Permintaan Khusus',
                'performance_standard' => 'Penarikan data arsip historis maksimal 1x24 jam kerja setelah permohonan disetujui.',
                'owner_department' => 'Departemen Tata Kelola & Arsip TI',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Unit Pengelolaan Basis Data & Cadangan',
                'interested_parties' => 'Vendor Perangkat Mesin Sidik Jari (Masa kontrak pemeliharaan telah berakhir).',
            ],
            [
                'name' => 'Aplikasi Surat Menyurat Internal Versi Lama',
                'status' => 'Archived',
                'description' => 'Aplikasi disposisi dan pengarsipan nota dinas internal generasi awal yang sudah dinonaktifkan setelah migrasi menyeluruh ke sistem tata naskah dinas elektronik baru.',
                'customer' => 'Unit Kesekretariatan Perusahaan dan Bagian Kearsipan Pusat (akses baca arsip).',
                'output' => 'Salinan dokumen nota dinas historis dan log riwayat disposisi tahun-tahun sebelumnya.',
                'service_hour' => 'Tidak Aktif (Read-Only Arsip)',
                'performance_standard' => 'Penyediaan salinan arsip surat lama maksimal 2 hari kerja sejak permintaan diterima.',
                'owner_department' => 'Departemen Aplikasi Korporat',
                'owner_division' => 'Divisi Sistem Informasi',
                'person_in_charge' => 'Tim Pemeliharaan Arsip Aplikasi Lama',
                'interested_parties' => 'Unit Kearsipan Pusat, Tim Migrasi Tata Naskah Digital.',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
