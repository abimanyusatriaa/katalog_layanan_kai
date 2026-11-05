<?php

namespace App\Http\Controllers;

use App\Repositories\CatalogueRepository;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected CatalogueRepository $catalogueRepo;

    public function __construct(CatalogueRepository $catalogueRepo)
    {
        $this->catalogueRepo = $catalogueRepo;
    }

    public function index(Request $request)
    {
        $search = $request->query('q');
        $status = $request->query('status');

        $services = $this->catalogueRepo->getServices($search, $status);
        $counts = $this->catalogueRepo->getCounts();

        return view('services.index', compact('services', 'search', 'status', 'counts'));
    }

    public function create()
    {
        $service = [
            'id' => null,
            'name' => '',
            'status' => 'Development',
            'description' => '',
            'customer' => '',
            'output' => '',
            'service_hour' => '24 Jam 7 Hari (24/7)',
            'performance_standard' => '',
            'service_owner' => '',
            'person_in_charge' => '',
            'interested_parties' => '',
        ];
        $isEdit = false;

        return view('services.form', compact('service', 'isEdit'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:Development,Production,Archived',
            'description' => 'required|string',
            'customer' => 'required|string',
            'output' => 'required|string',
            'service_hour' => 'required|string',
            'performance_standard' => 'required|string',
            'service_owner' => 'required|string',
            'person_in_charge' => 'required|string',
            'interested_parties' => 'nullable|string',
        ], [
            'name.required' => 'Nama Layanan (Service) wajib diisi.',
            'status.required' => 'Status Layanan wajib dipilih.',
            'description.required' => 'Deskripsi Layanan wajib diisi.',
            'customer.required' => 'Customer / Pengguna Layanan wajib diisi.',
            'output.required' => 'Output Layanan wajib diisi.',
            'service_hour.required' => 'Service Hour (Jam Ketersediaan) wajib diisi.',
            'performance_standard.required' => 'Performance Standard (SLA) wajib diisi.',
            'service_owner.required' => 'Service Owner (Departemen & Divisi) wajib diisi.',
            'person_in_charge.required' => 'Person In Charge (Penanggung Jawab) wajib diisi.',
        ]);

        $newService = $this->catalogueRepo->saveService($validated);

        return redirect()->route('services.show', $newService['id'])
            ->with('success', 'Layanan "' . $newService['name'] . '" berhasil ditambahkan ke katalog.');
    }

    public function show($id)
    {
        $service = $this->catalogueRepo->findService((int) $id);

        if (!$service) {
            return redirect()->route('services.index')->with('error', 'Layanan tidak ditemukan.');
        }

        return view('services.show', compact('service'));
    }

    public function edit($id)
    {
        $service = $this->catalogueRepo->findService((int) $id);

        if (!$service) {
            return redirect()->route('services.index')->with('error', 'Layanan tidak ditemukan.');
        }

        $isEdit = true;

        return view('services.form', compact('service', 'isEdit'));
    }

    public function update(Request $request, $id)
    {
        $existing = $this->catalogueRepo->findService((int) $id);
        if (!$existing) {
            return redirect()->route('services.index')->with('error', 'Layanan tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:Development,Production,Archived',
            'description' => 'required|string',
            'customer' => 'required|string',
            'output' => 'required|string',
            'service_hour' => 'required|string',
            'performance_standard' => 'required|string',
            'service_owner' => 'required|string',
            'person_in_charge' => 'required|string',
            'interested_parties' => 'nullable|string',
        ], [
            'name.required' => 'Nama Layanan (Service) wajib diisi.',
            'status.required' => 'Status Layanan wajib dipilih.',
            'description.required' => 'Deskripsi Layanan wajib diisi.',
            'customer.required' => 'Customer / Pengguna Layanan wajib diisi.',
            'output.required' => 'Output Layanan wajib diisi.',
            'service_hour.required' => 'Service Hour (Jam Ketersediaan) wajib diisi.',
            'performance_standard.required' => 'Performance Standard (SLA) wajib diisi.',
            'service_owner.required' => 'Service Owner (Departemen & Divisi) wajib diisi.',
            'person_in_charge.required' => 'Person In Charge (Penanggung Jawab) wajib diisi.',
        ]);

        $updatedService = $this->catalogueRepo->saveService($validated, (int) $id);

        return redirect()->route('services.show', $id)
            ->with('success', 'Perubahan layanan "' . $updatedService['name'] . '" berhasil disimpan.');
    }

    public function destroy($id)
    {
        $success = $this->catalogueRepo->deleteService((int) $id);

        if ($success) {
            return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus dari katalog.');
        }

        return redirect()->route('services.index')->with('error', 'Layanan gagal dihapus atau tidak ditemukan.');
    }
}

