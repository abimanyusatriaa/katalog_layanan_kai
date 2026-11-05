<?php

namespace App\Repositories;

class CatalogueRepository
{
    private const SESSION_KEY = 'kai_service_catalogue_data';
    private const USERS_SESSION_KEY = 'kai_users_data';
    private const LOGS_SESSION_KEY = 'kai_changelogs_data';

    /**
     * Get initial default service data
     */
    public static function defaultServices(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Sistem Tiketing & Reservasi Penumpang (Access by KAI)',
                'status' => 'Production',
                'description' => 'Layanan aplikasi seluler dan platform API terpadu pemesanan tiket kereta api antarkota, komuter (KRL), dan bandara, termasuk integrasi payment gateway digital, pembatalan mandiri, reschedule, dan e-boarding pass.',
                'customer' => 'Seluruh calon penumpang kereta api, Petugas Loket Stasiun, Unit Komersial & Penjualan Angkutan Penumpang.',
                'output' => 'Tiket digital terverifikasi (Boarding Pass dengan QR Code), data transaksi pemesanan realtime, laporan rekonsiliasi pembayaran harian.',
                'service_hour' => '24 Jam 7 Hari (24/7 non-stop)',
                'performance_standard' => 'SLA Ketersediaan Layanan 99.8%, Waktu respon transaksi pembayaran < 2 detik.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Aplikasi Penumpang & Komersial',
                'person_in_charge' => 'Unit Core Ticketing & Mobile Application Development',
                'interested_parties' => 'Mitra Payment Gateway (Finnet, Bank Mandiri, BNI, BRI, BCA), Perum Peruri (e-Meterai), Vendor Cloud Infrastructure (AWS/Telkom Cloud).',
                'updated_at' => '2026-11-05 14:30:00',
                'updated_by' => 'Rian Ardianto'
            ],
            [
                'id' => 2,
                'name' => 'Email Korporat & Kolaborasi Kerja (KAI Mail & M365)',
                'status' => 'Production',
                'description' => 'Penyediaan akun surel resmi (@kai.id), kalender organisasi terintegrasi, cloud storage OneDrive, dan platform kolaborasi tim Microsoft Teams untuk komunikasi kedinasan resmi seluruh insan KAI.',
                'customer' => 'Seluruh Pegawai Aktif PT Kereta Api Indonesia (Persero) Kantor Pusat, 9 Daop, 4 Divre, dan Balai Yasa.',
                'output' => 'Kotak surat dinas aktif (@kai.id), akun single-sign-on (SSO), kuota penyimpanan arsip surat elektronik.',
                'service_hour' => '24 Jam 7 Hari (24/7). Dukungan teknis: Hari Kerja 07.30 - 17.00 WIB.',
                'performance_standard' => 'SLA Uptime 99.9%, Latensi pengiriman email internal < 1 menit, perlindungan antispam & phishing 99.5%.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Infrastruktur & Layanan TI',
                'person_in_charge' => 'Unit IT Service Desk & End-User Support',
                'interested_parties' => 'Microsoft Indonesia, PT Telkom Indonesia (Penyedia Bandwidth Link Internasional).',
                'updated_at' => '2026-11-04 09:15:00',
                'updated_by' => 'Siti Nurhaliza'
            ],
            [
                'id' => 3,
                'name' => 'Jaringan Privat Virtual Korporat (VPN KAI SecureNet)',
                'status' => 'Production',
                'description' => 'Layanan jalur koneksi jaringan aman terenkripsi (Secure Virtual Private Network) untuk menghubungkan perangkat pegawai dinas luar kantor, masinis pelaksana, dan mitra teknis ke sistem operasional internal kereta api.',
                'customer' => 'Staf Operasional Daop/Divre, Masinis & Kondektur pengguna tablet dinasan, Teknisi Sinyal/Telekomunikasi, Staf WFH, dan Konsultan TI Rekanan.',
                'output' => 'Akses tunnel jaringan terenkripsi aman dengan otentikasi multi-faktor (MFA/2FA) ke segmen intranet KAI.',
                'service_hour' => '24 Jam 7 Hari (24/7)',
                'performance_standard' => 'SLA 99.5%, Penanganan insiden koneksi terputus maksimal 30 menit setelah tiket dibuka.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Keamanan Informasi & Jaringan',
                'person_in_charge' => 'Unit Network Operation Center (NOC) Pusat',
                'interested_parties' => 'Vendor Firewall Enterprise (Fortinet), Provider SD-WAN Telkomsel.',
                'updated_at' => '2026-11-03 16:20:00',
                'updated_by' => 'Rian Ardianto'
            ],
            [
                'id' => 4,
                'name' => 'Helpdesk & Service Desk TI (IT Care 121)',
                'status' => 'Production',
                'description' => 'Titik kontak tunggal (Single Point of Contact) penerimaan pelaporan insiden perangkat keras, gangguan aplikasi bisnis, masalah jaringan, permohonan hak akses pegawai, dan pemeliharaan periferal stasiun.',
                'customer' => 'Seluruh unit kerja dan staf di lingkungan PT Kereta Api Indonesia (Persero) seluruh Indonesia.',
                'output' => 'Tiket insiden terdaftar, tindak lanjut penanganan teknisi (remote/on-site), dashboard status eskalasi insiden.',
                'service_hour' => 'Setiap Hari (Senin - Minggu) 06.00 - 22.00 WIB',
                'performance_standard' => 'Waktu tanggap awal (First Response) < 15 menit, Penyelesaian gangguan tingkat 1 (Level 1) maksimal 2 jam.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Infrastruktur & Layanan TI',
                'person_in_charge' => 'Tim Service Desk & Koordinator TI Daop 1 s.d. 9',
                'interested_parties' => 'Mitra Outsourcing Agent L1, Vendor Penyedia Hardware Pemeliharaan Komputer.',
                'updated_at' => '2026-11-02 11:10:00',
                'updated_by' => 'Rian Ardianto'
            ],
            [
                'id' => 5,
                'name' => 'Sistem Operasi Perjalanan Kereta Terpadu (SOPKT Realtime)',
                'status' => 'Production',
                'description' => 'Sistem terpusat pengawasan radar perjalanan kereta api, pelacakan posisi sarana lokomotif & gerbong via GPS/IoT, pencatatan keterlambatan (kelambatan) perjalanan, dan pemantauan kepatuhan grafik perjalanan kereta api (Gapeka).',
                'customer' => 'Pusat Pengendali Operasi Kereta Api (Pusdalopka), Pengatur Perjalanan Kereta Api (PPKA), Balai Perawatan Sarana, dan Divisi Operasi Sarana.',
                'output' => 'Tampilan radar pergerakan kereta api realtime, log ketepatan waktu (On-Time Performance), notifikasi alert anomali sinyal.',
                'service_hour' => '24 Jam 7 Hari (24/7 non-stop)',
                'performance_standard' => 'SLA Ketersediaan Sistem 99.95%, Latensi pembaruan telemetri GPS < 5 detik.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Aplikasi Operasional Kereta',
                'person_in_charge' => 'Unit Dispatching & Railway Operational Systems',
                'interested_parties' => 'PT LEN Industri (Persero), Vendor Perangkat Telemetri GPS Sarana.',
                'updated_at' => '2026-10-31 08:45:00',
                'updated_by' => 'Siti Nurhaliza'
            ],
            [
                'id' => 6,
                'name' => 'KAI Big Data & Customer Loyalty Analytics Platform',
                'status' => 'Development',
                'description' => 'Platform terintegrasi pengolahan analitika data riwayat reservasi pelanggan, personalisasi program loyalitas RailPoint, pemetaan pola okupansi rute favorit, dan model AI prediktif untuk optimalisasi dinamis penetapan tarif rute antarkota.',
                'customer' => 'Direktorat Niaga, Unit Pemasaran Angkutan Penumpang, Divisi Customer Care & Loyalty.',
                'output' => 'Data mart pelanggan terintegrasi, dashboard tren perilaku perjalanan musiman, model analitik churn rate pelanggan.',
                'service_hour' => 'Jam Kerja Pengembangan (UAT Environment)',
                'performance_standard' => 'Target SLA 99.5% saat go-live, Pipeline ETL pemrosesan data malam selesai sebelum pukul 04.30 WIB.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Data & Analitika',
                'person_in_charge' => 'Tim Data Science & Enterprise Data Warehouse',
                'interested_parties' => 'Konsultan Arsitektur Big Data, Google Cloud Platform (BigQuery Partner).',
                'updated_at' => '2026-10-28 15:30:00',
                'updated_by' => 'Siti Nurhaliza'
            ],
            [
                'id' => 7,
                'name' => 'Sistem Pemeliharaan Sarana & Prasarana Digital (e-Maintenance Balai Yasa)',
                'status' => 'Development',
                'description' => 'Sistem digitalisasi kartu riwayat servis lokomotif, penjadwalan perawatan berkala bogie dan traksi motor di Balai Yasa, serta integrasi pencatatan suku cadang sarana berbasis sensor getaran dan temperatur.',
                'customer' => 'Kepala Balai Yasa (Manggarai, Yogyakarta, Surabaya Gubeng, Lahat), Pengawas Dipo Sarana, dan Unit Logistik Material.',
                'output' => 'Surat Perintah Kerja (SPK) digital, kartu riwayat overhaul sarana elektronik, peringatan dini batas toleransi keausan roda.',
                'service_hour' => 'Jam Operasional Uji Coba Lapangan (07.30 - 16.30 WIB)',
                'performance_standard' => 'Akurasi pembacaan data sensor IoT > 98%, Waktu muat form input inspeksi teknisi < 1.5 detik.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Solusi Sarana & Prasarana',
                'person_in_charge' => 'Tim Pengembang Rolling Stock Maintenance System',
                'interested_parties' => 'Konsultan IoT Sensor Industri, Vendor RFID Reader Perawatan Sarana.',
                'updated_at' => '2026-10-25 10:00:00',
                'updated_by' => 'Rian Ardianto'
            ],
            [
                'id' => 8,
                'name' => 'Aplikasi Presensi Pegawai Biometrik Lama (Fingerprint Legacy)',
                'status' => 'Archived',
                'description' => 'Sistem pencatatan absensi fisik pegawai menggunakan unit fingerprint scanner lama di stasiun kerja yang kini telah dinonaktifkan sepenuhnya dan digantikan oleh aplikasi presensi mobile KAI Personalia terpusat.',
                'customer' => 'Unit SDM Kantor Pusat, Daop 1 s.d. Daop 9, dan Auditor Kepatuhan (akses arsip read-only).',
                'output' => 'Berkas laporan arsip rekapitulasi kehadiran periode tahun 2015-2022 dalam format elektronik terproteksi.',
                'service_hour' => 'Akses arsip berdasarkan permohonan khusus (On-Demand ticket)',
                'performance_standard' => 'SLA penarikan data arsip historis maksimal 1x24 jam kerja setelah permohonan diverifikasi.',
                'service_owner' => 'Divisi Sistem Informasi - Departemen Tata Kelola TI & Arsip Digital',
                'person_in_charge' => 'Unit Pengelolaan Database & Backup TI',
                'interested_parties' => 'Vendor Penyedia Mesin Fingerprint Scanner (Kontrak berakhir 2023).',
                'updated_at' => '2026-10-15 11:20:00',
                'updated_by' => 'Rian Ardianto'
            ]
        ];
    }

    public static function defaultUsers(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Rian Ardianto',
                'email' => 'rian.ardianto@kai.id',
                'role' => 'Admin',
                'department' => 'Divisi Sistem Informasi',
                'status' => 'Aktif',
                'last_login' => 'Hari ini, 08:15 WIB'
            ],
            [
                'id' => 2,
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@kai.id',
                'role' => 'Admin',
                'department' => 'Departemen Aplikasi Komersial',
                'status' => 'Aktif',
                'last_login' => 'Kemarin, 14:20 WIB'
            ],
            [
                'id' => 3,
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@kai.id',
                'role' => 'Viewer',
                'department' => 'Pusdalopka Daop 1 Jakarta',
                'status' => 'Aktif',
                'last_login' => '04 Nov 2026, 10:05 WIB'
            ],
            [
                'id' => 4,
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@kai.id',
                'role' => 'Viewer',
                'department' => 'Balai Yasa Yogyakarta',
                'status' => 'Aktif',
                'last_login' => '02 Nov 2026, 09:30 WIB'
            ],
            [
                'id' => 5,
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@kai.id',
                'role' => 'Viewer',
                'department' => 'Divisi Komersial & Pemasaran',
                'status' => 'Nonaktif',
                'last_login' => '15 Okt 2026, 16:45 WIB'
            ],
        ];
    }

    public static function defaultLogs(): array
    {
        return [
            [
                'id' => 1,
                'date' => '2026-11-05 14:30',
                'service_name' => 'Sistem Tiketing & Reservasi Penumpang (Access by KAI)',
                'changed_by' => 'Rian Ardianto',
                'description' => 'Pembaruan dokumen SLA Ketersediaan Sistem dari 99.5% menjadi 99.8% dan penambahan mitra gateway pembayaran baru.'
            ],
            [
                'id' => 2,
                'date' => '2026-11-04 10:15',
                'service_name' => 'KAI Big Data & Customer Loyalty Analytics Platform',
                'changed_by' => 'Siti Nurhaliza',
                'description' => 'Perubahan status layanan dari Planning ke Development serta pemutakhiran deskripsi arsitektur pipeline data.'
            ],
            [
                'id' => 3,
                'date' => '2026-11-02 16:45',
                'service_name' => 'Helpdesk & Service Desk TI (IT Care 121)',
                'changed_by' => 'Rian Ardianto',
                'description' => 'Penyesuaian jam layanan operasional akhir pekan dan pembaruan kontak Person In Charge perwakilan wilayah Daop 8.'
            ],
            [
                'id' => 4,
                'date' => '2026-10-28 09:20',
                'service_name' => 'Sistem Pemeliharaan Sarana & Prasarana Digital (e-Maintenance Balai Yasa)',
                'changed_by' => 'Siti Nurhaliza',
                'description' => 'Pendaftaran entri layanan baru pada tahap Development untuk cakupan pilot project Balai Yasa Yogyakarta.'
            ],
            [
                'id' => 5,
                'date' => '2026-10-15 11:20',
                'service_name' => 'Aplikasi Presensi Pegawai Biometrik Lama (Fingerprint Legacy)',
                'changed_by' => 'Rian Ardianto',
                'description' => 'Pengalihan status layanan menjadi Archived menyusul migrasi penuh seluruh unit kerja ke KAI Personalia Mobile.'
            ]
        ];
    }

    /**
     * Get all services from session or default
     */
    public function allServices(): array
    {
        if (!session()->has(self::SESSION_KEY)) {
            session([self::SESSION_KEY => self::defaultServices()]);
        }
        return session(self::SESSION_KEY, []);
    }

    /**
     * Filter services by search keyword and status
     */
    public function getServices(?string $search = null, ?string $status = null): array
    {
        $services = $this->allServices();

        if ($status && in_array($status, ['Production', 'Development', 'Archived'])) {
            $services = array_filter($services, fn($s) => $s['status'] === $status);
        }

        if ($search) {
            $q = mb_strtolower(trim($search));
            $services = array_filter($services, function ($s) use ($q) {
                return str_contains(mb_strtolower($s['name']), $q) ||
                       str_contains(mb_strtolower($s['service_owner']), $q) ||
                       str_contains(mb_strtolower($s['person_in_charge']), $q) ||
                       str_contains(mb_strtolower($s['description']), $q);
            });
        }

        return array_values($services);
    }

    /**
     * Find single service by ID
     */
    public function findService(int $id): ?array
    {
        $services = $this->allServices();
        foreach ($services as $service) {
            if ($service['id'] === $id) {
                return $service;
            }
        }
        return null;
    }

    /**
     * Summary counts for dashboard
     */
    public function getCounts(): array
    {
        $services = $this->allServices();
        $total = count($services);
        $production = count(array_filter($services, fn($s) => $s['status'] === 'Production'));
        $development = count(array_filter($services, fn($s) => $s['status'] === 'Development'));
        $archived = count(array_filter($services, fn($s) => $s['status'] === 'Archived'));

        return [
            'total' => $total,
            'production' => $production,
            'development' => $development,
            'archived' => $archived,
        ];
    }

    /**
     * Get recent updated services for dashboard
     */
    public function getRecentServices(int $limit = 5): array
    {
        $services = $this->allServices();
        usort($services, fn($a, $b) => strcmp($b['updated_at'] ?? '', $a['updated_at'] ?? ''));
        return array_slice($services, 0, $limit);
    }

    /**
     * Save (create or update) service
     */
    public function saveService(array $data, ?int $id = null): array
    {
        $services = $this->allServices();

        if ($id) {
            foreach ($services as $key => $existing) {
                if ($existing['id'] === $id) {
                    $services[$key] = array_merge($existing, $data, [
                        'id' => $id,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => 'Rian Ardianto (Admin)'
                    ]);
                    session([self::SESSION_KEY => $services]);
                    $this->logChange($services[$key]['name'], 'Pembaruan data layanan ' . $services[$key]['name']);
                    return $services[$key];
                }
            }
        }

        // New service
        $newId = empty($services) ? 1 : max(array_column($services, 'id')) + 1;
        $newService = array_merge($data, [
            'id' => $newId,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => 'Rian Ardianto (Admin)'
        ]);
        $services[] = $newService;
        session([self::SESSION_KEY => $services]);
        $this->logChange($newService['name'], 'Penambahan entri layanan baru ke katalog');

        return $newService;
    }

    /**
     * Delete service
     */
    public function deleteService(int $id): bool
    {
        $services = $this->allServices();
        $targetName = '';
        $filtered = [];

        foreach ($services as $item) {
            if ($item['id'] === $id) {
                $targetName = $item['name'];
            } else {
                $filtered[] = $item;
            }
        }

        if ($targetName !== '') {
            session([self::SESSION_KEY => $filtered]);
            $this->logChange($targetName, 'Penghapusan layanan dari katalog');
            return true;
        }

        return false;
    }

    /**
     * Get users
     */
    public function getUsers(): array
    {
        if (!session()->has(self::USERS_SESSION_KEY)) {
            session([self::USERS_SESSION_KEY => self::defaultUsers()]);
        }
        return session(self::USERS_SESSION_KEY, []);
    }

    /**
     * Add user
     */
    public function addUser(array $data): array
    {
        $users = $this->getUsers();
        $newId = empty($users) ? 1 : max(array_column($users, 'id')) + 1;
        $newUser = [
            'id' => $newId,
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'] ?? 'Viewer',
            'department' => $data['department'] ?? 'Divisi Sistem Informasi',
            'status' => 'Aktif',
            'last_login' => 'Baru ditambahkan'
        ];
        $users[] = $newUser;
        session([self::USERS_SESSION_KEY => $users]);
        return $newUser;
    }

    /**
     * Get change logs
     */
    public function getLogs(): array
    {
        if (!session()->has(self::LOGS_SESSION_KEY)) {
            session([self::LOGS_SESSION_KEY => self::defaultLogs()]);
        }
        return session(self::LOGS_SESSION_KEY, []);
    }

    /**
     * Record change log
     */
    public function logChange(string $serviceName, string $description): void
    {
        $logs = $this->getLogs();
        $newLog = [
            'id' => empty($logs) ? 1 : max(array_column($logs, 'id')) + 1,
            'date' => date('Y-m-d H:i'),
            'service_name' => $serviceName,
            'changed_by' => 'Rian Ardianto',
            'description' => $description
        ];
        array_unshift($logs, $newLog);
        session([self::LOGS_SESSION_KEY => $logs]);
    }
}

