<?php

namespace App\Http\Controllers;

use App\Repositories\CatalogueRepository;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected CatalogueRepository $catalogueRepo;

    public function __construct(CatalogueRepository $catalogueRepo)
    {
        $this->catalogueRepo = $catalogueRepo;
    }

    public function index()
    {
        $users = $this->catalogueRepo->getUsers();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role' => 'required|in:Admin,Viewer',
            'department' => 'required|string|max:255',
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'department.required' => 'Unit / Departemen wajib diisi.',
        ]);

        $this->catalogueRepo->addUser($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }
}

