<?php

namespace App\Http\Controllers;

use App\Models\Service;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan portofolio layanan dan 5 layanan terbaru diubah.
     */
    public function index()
    {
        // Hitung jumlah layanan berdasarkan status langsung dari database
        $counts = [
            'total' => Service::count(),
            'production' => Service::where('status', 'Production')->count(),
            'development' => Service::where('status', 'Development')->count(),
            'archived' => Service::where('status', 'Archived')->count(),
        ];

        // Ambil 5 layanan dengan waktu pembaruan terbaru beserta relasi riwayat & user (eager loading)
        $recentServices = Service::with(['histories' => function ($query) {
            $query->latest()->with('user');
        }])
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('dashboard.index', compact('counts', 'recentServices'));
    }
}
