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
            <p class="text-xs text-slate-500 mt-0.5">Kelola hak akses role Administrator (kelola layanan &amp; pengguna) dan Viewer (akses baca)</p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button"
                    onclick="openCreateUserModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#f37021] hover:bg-[#d95e14] text-white text-sm font-bold shadow-sm hover:shadow transition-all">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.765z" />
                </svg>
                <span>Tambah Pengguna</span>
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs font-medium text-rose-800">
            <p class="font-bold mb-1">Gagal menyimpan data pengguna:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Users Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4 min-w-[200px]">Nama</th>
                        <th class="py-3 px-4 min-w-[220px]">Email</th>
                        <th class="py-3 px-4 w-32 text-center">Role</th>
                        <th class="py-3 px-4 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($users as $index => $u)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-xs font-semibold text-slate-500">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-[#11235a] to-[#1e3a78] text-white font-bold flex items-center justify-center text-xs shadow-xs">
                                        {{ strtoupper(substr($u->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">
                                            {{ $u->name }}
                                            @if ($u->id === auth()->id())
                                                <span class="ml-1.5 text-[10px] font-semibold px-2 py-0.5 rounded bg-blue-50 text-[#11235a] border border-blue-200">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium text-slate-700">
                                <span class="inline-flex items-center gap-1.5 text-slate-600">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                    {{ $u->email }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if ($u->role === 'admin')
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
                                <div class="inline-flex items-center gap-1">
                                    <button type="button"
                                            onclick="openEditUserModal({{ $u->id }}, @js($u->name), @js($u->email), @js($u->role))"
                                            title="Edit Pengguna"
                                            class="p-1.5 rounded-md text-amber-700 hover:bg-amber-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </button>

                                    @if ($u->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna \'{{ addslashes($u->name) }}\'?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Pengguna"
                                                    class="p-1.5 rounded-md text-rose-600 hover:bg-rose-50 transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-sm">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
                Menampilkan <span class="font-bold text-slate-700">{{ $users->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-700">{{ $users->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $users->total() }}</span> pengguna
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah / Edit Pengguna -->
<div id="userModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeUserModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200">

            <div class="p-6 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900" id="modal-title">
                        Tambah Pengguna Baru
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5" id="modal-subtitle">
                        Daftarkan akun pegawai untuk mengakses sistem katalog layanan
                    </p>
                </div>
                <button type="button" onclick="closeUserModal()" class="p-1 rounded-md text-slate-400 hover:text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="userForm" action="{{ route('users.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="userFormMethod" value="POST">

                <div>
                    <label for="modal_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="modal_name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="Contoh: Budi Santoso"
                           class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                </div>

                <div>
                    <label for="modal_email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email"
                           id="modal_email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="contoh@kai.id"
                           class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                </div>

                <div>
                    <label for="modal_role" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Role Akses <span class="text-rose-500">*</span>
                    </label>
                    <select id="modal_role"
                            name="role"
                            required
                            class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                        <option value="viewer" {{ old('role') === 'viewer' ? 'selected' : '' }}>Viewer (Hanya Baca)</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                    </select>
                </div>

                <div>
                    <label for="modal_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Password <span id="passwordRequiredStar" class="text-rose-500">*</span>
                    </label>
                    <input type="password"
                           id="modal_password"
                           name="password"
                           placeholder="Minimal 6 karakter"
                           class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                    <p id="passwordHelpText" class="text-[11px] text-slate-400 mt-1 hidden">
                        Kosongkan jika tidak ingin mengubah password pengguna.
                    </p>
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
    const storeUserUrl = "{{ route('users.store') }}";
    const updateUserUrlTemplate = "{{ route('users.update', ['user' => '__ID__']) }}";

    function openCreateUserModal() {
        document.getElementById('modal-title').textContent = 'Tambah Pengguna Baru';
        document.getElementById('modal-subtitle').textContent = 'Daftarkan akun pegawai untuk mengakses sistem katalog layanan';
        document.getElementById('userForm').action = storeUserUrl;
        document.getElementById('userFormMethod').value = 'POST';
        document.getElementById('modal_name').value = '';
        document.getElementById('modal_email').value = '';
        document.getElementById('modal_role').value = 'viewer';
        document.getElementById('modal_password').value = '';
        document.getElementById('modal_password').required = true;
        document.getElementById('passwordRequiredStar').classList.remove('hidden');
        document.getElementById('passwordHelpText').classList.add('hidden');
        document.getElementById('userModal').classList.remove('hidden');
    }

    function openEditUserModal(id, name, email, role) {
        document.getElementById('modal-title').textContent = 'Edit Pengguna';
        document.getElementById('modal-subtitle').textContent = 'Perbarui informasi atau role akun pengguna';
        document.getElementById('userForm').action = updateUserUrlTemplate.replace('__ID__', id);
        document.getElementById('userFormMethod').value = 'PUT';
        document.getElementById('modal_name').value = name;
        document.getElementById('modal_email').value = email;
        document.getElementById('modal_role').value = role;
        document.getElementById('modal_password').value = '';
        document.getElementById('modal_password').required = false;
        document.getElementById('passwordRequiredStar').classList.add('hidden');
        document.getElementById('passwordHelpText').classList.remove('hidden');
        document.getElementById('userModal').classList.remove('hidden');
    }

    function closeUserModal() {
        document.getElementById('userModal').classList.add('hidden');
    }
</script>
@endsection
