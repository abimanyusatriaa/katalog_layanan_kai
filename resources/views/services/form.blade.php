@extends('layouts.app')

@section('title', $isEdit ? 'Edit Layanan: ' . $service->name : 'Tambah Layanan Baru')
@section('header_title', $isEdit ? 'Edit Layanan TI' : 'Tambah Layanan Baru')
@section('header_subtitle', $isEdit ? 'Perbarui informasi spesifikasi dan SLA layanan' : 'Daftarkan entri layanan sistem informasi baru ke dalam katalog')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-[#11235a]">Dashboard</a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <a href="{{ route('services.index') }}" class="hover:text-[#11235a]">Layanan</a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <span class="text-slate-800 font-semibold">{{ $isEdit ? 'Edit' : 'Tambah Baru' }}</span>
        </nav>

        <a href="{{ $isEdit ? route('services.show', $service) : route('services.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition-colors">
            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Batal</span>
        </a>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        
        <!-- Header Banner -->
        <div class="p-6 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    {{ $isEdit ? 'Formulir Perubahan Data Layanan' : 'Formulir Registrasi Layanan Baru' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tanda bintang merah (<span class="text-rose-500 font-bold">*</span>) menunjukkan kolom wajib diisi.
                </p>
            </div>
            <div class="hidden sm:block">
                <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-blue-50 text-[#11235a] border border-blue-200">
                    Katalog SI KAI
                </span>
            </div>
        </div>

        <!-- Form Element -->
        <form action="{{ $isEdit ? route('services.update', $service) : route('services.store') }}" method="POST" class="p-6 sm:p-8 space-y-6" novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <!-- 1. Service (Nama Layanan) -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Layanan (Service) <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $service->name) }}"
                       placeholder="Contoh: Sistem Tiketing & Reservasi Penumpang"
                       required
                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('name') border-rose-400 bg-rose-50/30 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                @error('name')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Status & 6. Service Hour -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Status Layanan <span class="text-rose-500">*</span>
                    </label>
                    <select id="status"
                            name="status"
                            required
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('status') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                        <option value="Production" {{ old('status', $service->status) === 'Production' ? 'selected' : '' }}>
                            Production (Layanan aktif di production)
                        </option>
                        <option value="Development" {{ old('status', $service->status) === 'Development' ? 'selected' : '' }}>
                            Development (Dalam proses development, belum aktif di production)
                        </option>
                        <option value="Archived" {{ old('status', $service->status) === 'Archived' ? 'selected' : '' }}>
                            Archived (Layanan sudah tidak diberikan / diarsipkan)
                        </option>
                    </select>
                    @error('status')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="service_hour" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Service Hour (Jam Ketersediaan Layanan)
                    </label>
                    <input type="text"
                           id="service_hour"
                           name="service_hour"
                           value="{{ old('service_hour', $service->service_hour) }}"
                           placeholder="Contoh: 24 Jam 7 Hari (24/7) atau Hari Kerja 07.30 - 17.00 WIB"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('service_hour') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                    @error('service_hour')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 3. Description -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Description (Deskripsi & Tujuan Layanan)
                </label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          placeholder="Jelaskan secara komprehensif rincian sistem, kapabilitas utama, dan tujuan strategis layanan ini..."
                          class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('description') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 4. Customer & 5. Output -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="customer" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Customer (Pengguna Berhak)
                    </label>
                    <textarea id="customer"
                              name="customer"
                              rows="3"
                              placeholder="Pihak, unit kerja, atau pengguna eksternal/internal yang berhak mengakses layanan..."
                              class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('customer') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">{{ old('customer', $service->customer) }}</textarea>
                    @error('customer')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="output" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Output (Keluaran Layanan)
                    </label>
                    <textarea id="output"
                              name="output"
                              rows="3"
                              placeholder="Hasil langsung, dokumen, laporan, atau transaksi yang dihasilkan layanan..."
                              class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('output') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">{{ old('output', $service->output) }}</textarea>
                    @error('output')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 7. Performance Standard (SLA) -->
            <div>
                <label for="performance_standard" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Performance Standard (Service Level Agreement - SLA)
                </label>
                <input type="text"
                       id="performance_standard"
                       name="performance_standard"
                       value="{{ old('performance_standard', $service->performance_standard) }}"
                       placeholder="Contoh: SLA Ketersediaan Sistem 99.8%, Waktu respon transaksi pembayaran < 2 detik"
                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('performance_standard') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                @error('performance_standard')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 8. Service Owner (Division & Department) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="owner_division" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Service Owner - Division (Divisi)
                    </label>
                    <input type="text"
                           id="owner_division"
                           name="owner_division"
                           value="{{ old('owner_division', $service->owner_division) }}"
                           placeholder="Contoh: Divisi Sistem Informasi"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('owner_division') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                    @error('owner_division')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="owner_department" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Service Owner - Department (Departemen)
                    </label>
                    <input type="text"
                           id="owner_department"
                           name="owner_department"
                           value="{{ old('owner_department', $service->owner_department) }}"
                           placeholder="Contoh: Departemen Aplikasi Komersial"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('owner_department') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                    @error('owner_department')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 9. Person In Charge -->
            <div>
                <label for="person_in_charge" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Person In Charge (PIC / Unit Penanggung Jawab)
                </label>
                <input type="text"
                       id="person_in_charge"
                       name="person_in_charge"
                       value="{{ old('person_in_charge', $service->person_in_charge) }}"
                       placeholder="Contoh: Tim Pengembangan Aplikasi Penumpang"
                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('person_in_charge') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                @error('person_in_charge')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 10. Interested Parties -->
            <div>
                <label for="interested_parties" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Interested Parties (Pihak Terkait / Vendor Pendukung)
                </label>
                <textarea id="interested_parties"
                          name="interested_parties"
                          rows="2"
                          placeholder="Contoh: Mitra Payment Gateway, Perbankan Nasional, Penyedia Cloud"
                          class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border @error('interested_parties') border-rose-400 @else border-slate-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">{{ old('interested_parties', $service->interested_parties) }}</textarea>
                @error('interested_parties')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Action Buttons -->
            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-end gap-3">
                <a href="{{ $isEdit ? route('services.show', $service) : route('services.index') }}"
                   class="w-full sm:w-auto px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors text-center">
                    Batal
                </a>
                <button type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-[#f37021] hover:bg-[#d95e14] text-white text-sm font-bold shadow-sm hover:shadow transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Daftarkan Layanan' }}</span>
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
