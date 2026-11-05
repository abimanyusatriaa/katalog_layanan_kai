@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Pengguna Sistem')
@section('header_subtitle', 'Manajemen akun pegawai dan hak akses portal katalog layanan TI')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Daftar Pengguna Berwenang</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola hak akses role Administrator (kelola layanan) dan Viewer (akses baca)</p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button"
                    onclick="openUserModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#f37021] hover:bg-[#d95e14] text-white text-sm font-bold shadow-sm hover:shadow transition-all">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.765z" />
                </svg>
                <span>Tambah Pengguna</span>
            </button>
        </div>
    </div>

    <!-- Users Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4 min-w-[200px]">Nama Pengguna</th>
                        <th class="py-3 px-4 min-w-[200px]">Email Dinas</th>
                        <th class="py-3 px-4 min-w-[180px]">Unit / Departemen</th>
                        <th class="py-3 px-4 w-32 text-center">Role</th>
                        <th class="py-3 px-4 w-28 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($users as $index => $u)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-xs font-semibold text-slate-500">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-[#11235a] to-[#1e3a78] text-white font-bold flex items-center justify-center text-xs shadow-xs">
                                        {{ strtoupper(substr($u['name'], 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $u['name'] }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $u['last_login'] ?? 'Aktif' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium text-slate-700">
                                <span class="inline-flex items-center gap-1.5 text-slate-600">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                    {{ $u['email'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                {{ $u['department'] ?? 'Divisi Sistem Informasi' }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if ($u['role'] === 'Admin')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#11235a]/10 text-[#11235a] border border-[#11235a]/20">
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        Viewer
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if (($u['status'] ?? 'Aktif') === 'Aktif')
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-xs font-semibold text-emerald-700 bg-emerald-50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-xs font-semibold text-slate-500 bg-slate-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 text-sm">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 text-xs text-slate-500 flex items-center justify-between">
            <div>
                Total Pengguna: <span class="font-bold text-slate-700">{{ count($users) }}</span> orang
            </div>
            <div class="text-[11px] text-slate-400">
                Otentikasi terintegrasi dengan Single Sign-On (SSO) KAI Korporat
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah Pengguna -->
<div id="userModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeUserModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200">
            
            <div class="p-6 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900" id="modal-title">
                        Tambah Pengguna Baru
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftarkan akun pegawai untuk mengakses sistem katalog layanan</p>
                </div>
                <button type="button" onclick="closeUserModal()" class="p-1 rounded-md text-slate-400 hover:text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('users.store') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label for="modal_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="modal_name"
                           name="name"
                           required
                           placeholder="Contoh: Pratama Arhan"
                           class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                </div>

                <div>
                    <label for="modal_email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Email Resmi Dinas (@kai.id) <span class="text-rose-500">*</span>
                    </label>
                    <input type="email"
                           id="modal_email"
                           name="email"
                           required
                           placeholder="contoh: pratama.arhan@kai.id"
                           class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="modal_role" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Role Akses <span class="text-rose-500">*</span>
                        </label>
                        <select id="modal_role"
                                name="role"
                                required
                                class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                            <option value="Viewer">Viewer (Hanya Baca)</option>
                            <option value="Admin">Admin (Kelola Layanan)</option>
                        </select>
                    </div>

                    <div>
                        <label for="modal_department" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Unit / Departemen <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="modal_department"
                               name="department"
                               required
                               placeholder="Contoh: Daop 1 Jakarta"
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2">
                    <button type="button"
                            onclick="closeUserModal()"
                            class="px-4 py-2 text-xs font-semibold rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 text-xs font-bold rounded-lg bg-[#f37021] hover:bg-[#d95e14] text-white shadow-xs transition-colors">
                        Simpan Pengguna
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function openUserModal() {
        document.getElementById('userModal').classList.remove('hidden');
    }
    function closeUserModal() {
        document.getElementById('userModal').classList.add('hidden');
    }
</script>
@endsection

