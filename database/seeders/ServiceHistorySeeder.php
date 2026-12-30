<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $viewer = User::where('email', 'viewer@example.com')->first();

        $services = Service::all();

        if ($services->count() < 5) {
            return;
        }

        $histories = [
            [
                'service_id' => $services[3]->id,
                'service_name' => $services[3]->name,
                'user_id' => $admin?->id,
                'action' => 'updated',
                'description' => 'Pembaruan standar kinerja SLA ketersediaan sistem dari 99,5% menjadi 99,8% dan penambahan mitra payment gateway.',
            ],
            [
                'service_id' => $services[4]->id,
                'service_name' => $services[4]->name,
                'user_id' => $admin?->id,
                'action' => 'created',
                'description' => 'Pendaftaran layanan baru Portal Analitika Data & Pelaporan Manajemen pada tahap Development.',
            ],
            [
                'service_id' => $services[2]->id,
                'service_name' => $services[2]->name,
                'user_id' => $admin?->id,
                'action' => 'updated',
                'description' => 'Penyesuaian jam layanan Helpdesk akhir pekan menjadi pukul 06.00 - 22.00 WIB.',
            ],
            [
                'service_id' => $services[6]->id,
                'service_name' => $services[6]->name,
                'user_id' => $admin?->id,
                'action' => 'updated',
                'description' => 'Pengalihan status layanan Sistem Presensi Biometrik Lokal menjadi Archived setelah migrasi sistem baru selesai.',
            ],
            [
                'service_id' => $services[7]->id,
                'service_name' => $services[7]->name,
                'user_id' => $viewer?->id,
                'action' => 'deleted',
                'description' => 'Penonaktifan akses operasional Aplikasi Surat Menyurat Internal Versi Lama dan pemindahan ke arsip statis.',
            ],
        ];

        foreach ($histories as $history) {
            ServiceHistory::create($history);
        }
    }
}
