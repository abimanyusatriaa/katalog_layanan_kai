@extends('layouts.app')

@section('title', 'Daftar Layanan')
@section('header_title', 'Katalog Layanan Sistem Informasi')
@section('header_subtitle', 'Kelola daftar inventaris dan spesifikasi layanan TI PT Kereta Api Indonesia')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar & Filter Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Daftar Layanan TI</h2>
            <p class="text-xs text-slate-500 mt-0.5">Total terdaftar: {{ count($services) }} layanan sistem informasi</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('services.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#f37021] hover:bg-[#d95e14] text-white text-sm font-bold shadow-sm hover:shadow transition-all">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Layanan Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar Card -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Status Filter Pills -->
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('services.index', array_filter(['q' => $search])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ empty($status) ? 'bg-[#11235a] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('services.index', array_filter(['status' => 'Production', 'q' => $search])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === 'Production' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                Production ({{ $counts['production'] }})
            </a>
            <a href="{{ route('services.index', array_filter(['status' => 'Development', 'q' => $search])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === 'Development' ? 'bg-amber-500 text-white shadow-xs' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                Development ({{ $counts['development'] }})
            </a>
            <a href="{{ route('services.index', array_filter(['status' => 'Archived', 'q' => $search])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === 'Archived' ? 'bg-slate-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Archived ({{ $counts['archived'] }})
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('services.index') }}" class="flex items-center gap-2 max-w-sm w-full">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari layanan, owner, PIC..."
                       class="w-full pl-9 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
            </div>
            <button type="submit"
                    class="px-3.5 py-1.5 bg-[#11235a] hover:bg-[#1a3372] text-white text-xs font-semibold rounded-lg transition-colors shrink-0">
                Cari
            </button>
            @if ($search || $status)
                <a href="{{ route('services.index') }}"
                   title="Reset filter"
                   class="p-1.5 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            @endif
        </form>

    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-3 sm:px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4 min-w-[220px]">Nama Layanan</th>
                        <th class="py-3 px-4 w-32">Status</th>
                        <th class="py-3 px-4 min-w-[200px]">Service Owner (Dept/Div)</th>
                        <th class="py-3 px-4 min-w-[180px]">Person In Charge</th>
                        <th class="py-3 px-4 w-36 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($services as $index => $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-3 sm:px-4 text-center text-xs font-semibold text-slate-500">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                <a href="{{ route('services.show', $item['id']) }}" class="hover:text-[#f37021] transition-colors block">
                                    {{ $item['name'] }}
                                </a>
                                <p class="text-xs text-slate-500 font-normal line-clamp-1 mt-0.5">
                                    {{ $item['description'] }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($item['status'] === 'Production')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Production
                                    </span>
                                @elseif ($item['status'] === 'Development')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Development
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-300">
                                        Archived
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-700 font-medium">
                                {{ $item['service_owner'] }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <div class="font-medium text-slate-800">{{ $item['person_in_charge'] }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <!-- Lihat -->
                                    <a href="{{ route('services.show', $item['id']) }}"
                                       title="Lihat Detail"
                                       class="p-1.5 rounded-md text-blue-700 hover:bg-blue-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('services.edit', $item['id']) }}"
                                       title="Edit Layanan"
                                       class="p-1.5 rounded-md text-amber-700 hover:bg-amber-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </a>

                                    <!-- Hapus -->
                                    <form action="{{ route('services.destroy', $item['id']) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan \'{{ addslashes($item['name']) }}\' dari katalog?');">
                                        @csrf
                                        <button type="submit"
                                                title="Hapus Layanan"
                                                class="p-1.5 rounded-md text-rose-600 hover:bg-rose-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                <div class="max-w-sm mx-auto flex flex-col items-center">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                        </svg>
                                    </div>
                                    <p class="font-bold text-slate-700">Tidak ada layanan ditemukan</p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Coba sesuaikan kata kunci pencarian atau bersihkan filter status yang aktif.
                                    </p>
                                    <a href="{{ route('services.index') }}" class="mt-4 px-3 py-1.5 bg-[#11235a] text-white text-xs font-semibold rounded-lg">
                                        Reset Filter
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination UI (Tampilan Saja Sesuai Permintaan) -->
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                Menampilkan <span class="font-bold text-slate-700">1</span> sampai <span class="font-bold text-slate-700">{{ count($services) }}</span> dari <span class="font-bold text-slate-700">{{ count($services) }}</span> total entri
            </div>

            <div class="inline-flex items-center -space-x-px rounded-md shadow-xs">
                <button type="button" class="relative inline-flex items-center px-3 py-1.5 rounded-l-md border border-slate-300 bg-white text-xs font-medium text-slate-400 cursor-not-allowed">
                    Sebelumnya
                </button>
                <button type="button" class="relative z-10 inline-flex items-center px-3.5 py-1.5 border border-[#11235a] bg-[#11235a] text-xs font-bold text-white">
                    1
                </button>
                <button type="button" class="relative inline-flex items-center px-3 py-1.5 rounded-r-md border border-slate-300 bg-white text-xs font-medium text-slate-400 cursor-not-allowed">
                    Selanjutnya
                </button>
            </div>
        </div>

    </div>

</div>
@endsection

