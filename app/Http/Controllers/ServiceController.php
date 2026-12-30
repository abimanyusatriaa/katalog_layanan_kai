<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use App\Models\ServiceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Label field berbahasa Indonesia untuk ringkasan riwayat perubahan.
     */
    private const FIELD_LABELS = [
        'name' => 'Nama Layanan',
        'status' => 'Status',
        'description' => 'Deskripsi',
        'customer' => 'Customer',
        'output' => 'Output',
        'service_hour' => 'Service Hour',
        'performance_standard' => 'Performance Standard',
        'owner_department' => 'Departemen Pemilik',
        'owner_division' => 'Divisi Pemilik',
        'person_in_charge' => 'Person In Charge',
        'interested_parties' => 'Interested Parties',
    ];

    /**
     * Tampilkan daftar layanan dengan pencarian, filter status, dan pagination.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $status = $request->query('status');

        $query = Service::query();

        // Filter berdasarkan status jika dipilih
        if ($status && in_array($status, ['Production', 'Development', 'Archived'])) {
            $query->where('status', $status);
        }

        // Pencarian berdasarkan nama layanan, person in charge, dan service owner
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('person_in_charge', 'like', "%{$search}%")
                    ->orWhere('owner_department', 'like', "%{$search}%")
                    ->orWhere('owner_division', 'like', "%{$search}%");
            });
        }

        // Pagination 10 per halaman dan pertahankan parameter query string
        $services = $query->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        // Hitung ringkasan status untuk tombol filter
        $counts = [
            'total' => Service::count(),
            'production' => Service::where('status', 'Production')->count(),
            'development' => Service::where('status', 'Development')->count(),
            'archived' => Service::where('status', 'Archived')->count(),
        ];

        return view('services.index', compact('services', 'search', 'status', 'counts'));
    }

    /**
     * Tampilkan form tambah layanan baru.
     */
    public function create()
    {
        $service = new Service([
            'status' => 'Development',
            'service_hour' => '24 Jam 7 Hari (24/7)',
        ]);
        $isEdit = false;

        return view('services.form', compact('service', 'isEdit'));
    }

    /**
     * Simpan layanan baru ke database dan catat riwayat pembuatan.
     */
    public function store(ServiceRequest $request)
    {
        $service = Service::create($request->validated());

        // Catat riwayat penambahan layanan baru
        ServiceHistory::create([
            'service_id' => $service->id,
            'service_name' => $service->name,
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => 'Menambahkan layanan baru "' . $service->name . '" dengan status ' . $service->status . '.',
        ]);

        return redirect()->route('services.show', $service)
            ->with('success', 'Layanan "' . $service->name . '" berhasil ditambahkan ke katalog.');
    }

    /**
     * Tampilkan detail lengkap satu layanan (Route Model Binding).
     */
    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    /**
     * Tampilkan form edit layanan (Route Model Binding).
     */
    public function edit(Service $service)
    {
        $isEdit = true;

        return view('services.form', compact('service', 'isEdit'));
    }

    /**
     * Perbarui data layanan dan catat ringkasan perubahan ke riwayat.
     */
    public function update(ServiceRequest $request, Service $service)
    {
        $service->fill($request->validated());
        $dirtyFields = $service->getDirty();

        // Susun ringkasan field yang berubah sebelum menyimpan
        $changes = [];
        foreach ($dirtyFields as $field => $newValue) {
            $label = self::FIELD_LABELS[$field] ?? $field;
            $oldValue = $service->getOriginal($field);

            $oldText = ($oldValue === null || $oldValue === '') ? '(kosong)' : Str::limit((string) $oldValue, 50);
            $newText = ($newValue === null || $newValue === '') ? '(kosong)' : Str::limit((string) $newValue, 50);

            $changes[] = "{$label}: {$oldText} → {$newText}";
        }

        $service->save();

        // Catat ke service_histories jika ada perubahan data
        if (!empty($changes)) {
            ServiceHistory::create([
                'service_id' => $service->id,
                'service_name' => $service->name,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'description' => implode('; ', $changes),
            ]);
        }

        return redirect()->route('services.show', $service)
            ->with('success', 'Perubahan layanan "' . $service->name . '" berhasil disimpan.');
    }

    /**
     * Hapus layanan dan simpan riwayat penghapusan (service_id menjadi null).
     */
    public function destroy(Service $service)
    {
        $serviceName = $service->name;

        // Catat riwayat penghapusan sebelum data layanan dihapus
        ServiceHistory::create([
            'service_id' => $service->id,
            'service_name' => $serviceName,
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => 'Menghapus layanan "' . $serviceName . '" dari katalog.',
        ]);

        // Hapus layanan; service_id di service_histories otomatis menjadi null (nullOnDelete)
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Layanan "' . $serviceName . '" berhasil dihapus dari katalog.');
    }
}
