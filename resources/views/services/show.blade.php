@extends('layouts.app')

@section('title', 'Detail Layanan - ' . $service->name)
@section('header_title', 'Detail Spesifikasi Layanan')
@section('header_subtitle', 'Informasi katalog lengkap dan Service Level Agreement (SLA)')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-[#11235a]">Dashboard</a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <a href="{{ route('services.index') }}" class="hover:text-[#11235a]">Layanan</a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <span class="text-slate-800 font-semibold truncate max-w-xs">{{ $service->name }}</span>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('services.index') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>

            @if (auth()->user()?->role === 'admin')
                <a href="{{ route('services.edit', $service) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-[#11235a] hover:bg-[#1a3372] text-white text-xs font-semibold transition-colors shadow-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                    <span>Edit Layanan</span>
                </a>

                <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold border border-rose-200 transition-colors">
                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                        <span>Hapus</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        
        <!-- Header Strip inside card -->
        <div class="p-6 bg-slate-50 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#f37021]">Spesifikasi Layanan SI</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">
                    {{ $service->name }}
                </h2>
                <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
                    <span>ID Layanan: #SVC-{{ str_pad($service->id, 3, '0', STR_PAD_LEFT) }}</span>
                    <span>&bull;</span>
                    <span>Terakhir diperbarui: {{ $service->updated_at?->format('d M Y H:i') }} WIB</span>
                </div>
            </div>

            <div>
                @if ($service->status === 'Production')
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Status: Production (Aktif)
                    </div>
                @elseif ($service->status === 'Development')
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Status: Development (Pengembangan)
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700 border border-slate-300">
                        <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                        Status: Archived (Diarsipkan)
                    </div>
                @endif
            </div>
        </div>

        <!-- 2-Column Table of All Service Fields -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <tbody class="divide-y divide-slate-200 text-sm">
                    
                    <!-- 1. Service (Nama Layanan) -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 w-1/3 md:w-1/4 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Service (Nama Layanan)
                        </td>
                        <td class="py-4 px-6 font-bold text-slate-900 align-top text-base">
                            {{ $service->name }}
                        </td>
                    </tr>

                    <!-- 2. Status -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Status
                        </td>
                        <td class="py-4 px-6 align-top">
                            @if ($service->status === 'Production')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Production - Layanan aktif beroperasi di lingkungan production
                                </span>
                            @elseif ($service->status === 'Development')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    Development - Dalam proses development dan belum aktif di production
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-300">
                                    Archived - Layanan purna tugas dan sudah tidak diberikan lagi
                                </span>
                            @endif
                        </td>
                    </tr>

                    <!-- 3. Description -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Description
                        </td>
                        <td class="py-4 px-6 text-slate-700 leading-relaxed align-top">
                            {{ $service->description ?? '-' }}
                        </td>
                    </tr>

                    <!-- 4. Customer -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Customer
                        </td>
                        <td class="py-4 px-6 text-slate-700 leading-relaxed align-top">
                            {{ $service->customer ?? '-' }}
                        </td>
                    </tr>

                    <!-- 5. Output -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Output
                        </td>
                        <td class="py-4 px-6 text-slate-700 leading-relaxed align-top">
                            {{ $service->output ?? '-' }}
                        </td>
                    </tr>

                    <!-- 6. Service Hour -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Service Hour
                        </td>
                        <td class="py-4 px-6 text-slate-800 font-semibold align-top">
                            <span class="inline-flex items-center gap-1.5 text-[#11235a]">
                                <svg class="w-4 h-4 text-[#f37021]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $service->service_hour ?? '-' }}
                            </span>
                        </td>
                    </tr>

                    <!-- 7. Performance Standard -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Performance Standard (SLA)
                        </td>
                        <td class="py-4 px-6 text-slate-700 leading-relaxed align-top">
                            <div class="p-3 bg-blue-50/60 rounded-lg border border-blue-100 font-medium text-slate-800">
                                {{ $service->performance_standard ?? '-' }}
                            </div>
                        </td>
                    </tr>

                    <!-- 8. Service Owner -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Service Owner
                        </td>
                        <td class="py-4 px-6 font-medium text-slate-800 align-top">
                            {{ trim(implode(' - ', array_filter([$service->owner_division, $service->owner_department]))) ?: '-' }}
                        </td>
                    </tr>

                    <!-- 9. Person In Charge -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Person In Charge (PIC)
                        </td>
                        <td class="py-4 px-6 font-medium text-slate-800 align-top">
                            {{ $service->person_in_charge ?? '-' }}
                        </td>
                    </tr>

                    <!-- 10. Interested Parties -->
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-6 font-semibold text-slate-600 bg-slate-50/70 align-top">
                            Interested Parties
                        </td>
                        <td class="py-4 px-6 text-slate-700 leading-relaxed align-top">
                            {{ $service->interested_parties ?? '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Footer Card Metadata -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                Data tercatat dalam repositori Katalog Layanan TI PT KAI.
            </div>
            @if (auth()->user()?->role === 'admin')
                <div class="flex items-center gap-3">
                    <a href="{{ route('services.edit', $service) }}" class="font-bold text-[#f37021] hover:underline">
                        Perbarui Data Layanan &rarr;
                    </a>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection

