<?php

namespace App\Http\Controllers;

use App\Models\ServiceHistory;

class ChangeLogController extends Controller
{
    /**
     * Tampilkan riwayat perubahan layanan dari database dengan pagination dan eager loading.
     */
    public function index()
    {
        $logs = ServiceHistory::with(['service', 'user'])
            ->latest()
            ->paginate(10);

        return view('changelogs.index', compact('logs'));
    }
}
