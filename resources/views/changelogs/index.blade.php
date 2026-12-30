@extends('layouts.app')

@section('title', 'Riwayat Perubahan')
@section('header_title', 'Riwayat Perubahan Layanan')
@section('header_subtitle', 'Catatan log audit (audit trail) seluruh penambahan dan pembaruan spesifikasi katalog TI')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Log Aktivitas & Audit Trail</h2>
            <p class="text-xs text-slate-500 mt-0.5">Memantau tata kelola dan kepatuhan perubahan konfigurasi layanan sistem informasi</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 text-[#11235a] border border-blue-200 text-xs font-semibold">
                <svg class="w-4 h-4 text-[#f37021]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                </svg>
                <span>Audit Trail Terverifikasi</span>
            </span>
        </div>
    </div>

    <!-- Change Log Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3.5 px-4 sm:px-6 w-44">Tanggal & Waktu</th>
                        <th class="py-3.5 px-4 min-w-[240px]">Layanan</th>
                        <th class="py-3.5 px-4 w-48">Diubah Oleh</th>
                        <th class="py-3.5 px-4 sm:px-6">Keterangan Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($logs as $log)
                        @php
                            $serviceName = $log->service?->name ?? $log->service_name ?? 'Layanan Terhapus';
                            $userName = $log->user?->name ?? 'Sistem / Admin';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Tanggal -->
                            <td class="py-4 px-4 sm:px-6 text-xs text-slate-700 whitespace-nowrap align-top">
                                <div class="flex items-center gap-1.5 font-semibold text-slate-900">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $log->created_at?->format('d M Y H:i') }} WIB</span>
                                </div>
                                <span class="inline-block mt-1.5 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                    {{ $log->action === 'created' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($log->action === 'deleted' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <!-- Layanan -->
                            <td class="py-4 px-4 font-semibold text-slate-900 align-top">
                                @if ($log->service)
                                    <a href="{{ route('services.show', $log->service) }}" class="text-[#11235a] hover:text-[#f37021] font-bold transition-colors">
                                        {{ $serviceName }}
                                    </a>
                                @else
                                    <span class="text-slate-600 font-bold">
                                        {{ $serviceName }}
                                    </span>
                                    <span class="block text-[11px] font-normal text-slate-400 mt-0.5">(Layanan telah dihapus)</span>
                                @endif
                            </td>

                            <!-- Diubah oleh -->
                            <td class="py-4 px-4 text-xs text-slate-700 align-top whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-[#11235a]/10 text-[#11235a] font-bold flex items-center justify-center text-[10px]">
                                        {{ strtoupper(substr($userName, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $userName }}</div>
                                        <div class="text-[10px] text-slate-500">{{ $log->user ? ucfirst($log->user->role) : 'Otomatis' }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Keterangan perubahan -->
                            <td class="py-4 px-4 sm:px-6 text-xs text-slate-600 leading-relaxed align-top">
                                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200/80 text-slate-800">
                                    {{ $log->description ?? '-' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400 text-sm">
                                Belum ada riwayat perubahan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer pagination -->
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
                Menampilkan <span class="font-bold text-slate-700">{{ $logs->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-700">{{ $logs->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $logs->total() }}</span> catatan riwayat perubahan
            </div>
            <div>
                {{ $logs->links() }}
            </div>
        </div>
    </div>

</div>
@endsection

