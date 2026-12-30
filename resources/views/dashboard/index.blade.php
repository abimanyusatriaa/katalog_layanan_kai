@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Katalog Layanan')
@section('header_subtitle', 'Ringkasan portofolio dan status layanan sistem informasi PT Kereta Api Indonesia')

@section('content')
<div class="space-y-6">

    <!-- Welcome Banner with KAI Corporate Touch -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#11235a] via-[#1a3675] to-[#11235a] text-white p-6 sm:p-8 shadow-md">
        <!-- Background decorative geometric train rail curve SVG -->
        <div class="absolute right-0 top-0 bottom-0 opacity-10 pointer-events-none translate-x-12">
            <svg class="h-full w-auto" viewBox="0 0 400 400" fill="none">
                <circle cx="200" cy="200" r="180" stroke="white" stroke-width="8" stroke-dasharray="20 20" />
                <circle cx="200" cy="200" r="140" stroke="white" stroke-width="4" />
                <path d="M0 200 H400" stroke="white" stroke-width="6" />
                <path d="M100 0 V400" stroke="white" stroke-width="4" />
            </svg>
        </div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-semibold text-orange-300 backdrop-blur-xs mb-3 border border-white/10">
                    <span class="w-2 h-2 rounded-full bg-[#f37021] animate-pulse"></span>
                    Portal Manajemen Layanan TI Resmi
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                    Selamat Datang, {{ auth()->user()?->name ?? 'Pengguna' }}
                </h2>
                <p class="text-slate-200 text-sm mt-1.5 leading-relaxed">
                    Sistem Katalog Layanan mendokumentasikan Service Level Agreement (SLA), penanggung jawab, cakupan, dan siklus hidup seluruh sistem informasi yang mendukung keandalan operasional perkeretaapian nasional.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                @if (auth()->user()?->role === 'admin')
                    <a href="{{ route('services.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#f37021] hover:bg-[#d95e14] text-white text-sm font-bold shadow-md hover:shadow-lg transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Tambah Layanan</span>
                    </a>
                @endif
                <a href="{{ route('services.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-sm font-semibold border border-white/20 transition-all">
                    <span>Lihat Semua</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Summary Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Layanan -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-full translate-x-8 -translate-y-8 group-hover:scale-110 transition-transform"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Layanan</span>
                    <div class="text-3xl font-extrabold text-[#11235a] mt-2">
                        {{ $counts['total'] }}
                    </div>
                    <span class="text-xs text-slate-500 mt-1 block">Seluruh portofolio TI terdaftar</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#11235a]/10 text-[#11235a] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('services.index') }}" class="font-semibold text-[#11235a] hover:underline inline-flex items-center gap-1">
                    Buka katalog &rarr;
                </a>
            </div>
        </div>

        <!-- Production -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-full translate-x-8 -translate-y-8 group-hover:scale-110 transition-transform"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Production</span>
                    <div class="text-3xl font-extrabold text-emerald-600 mt-2">
                        {{ $counts['production'] }}
                    </div>
                    <span class="text-xs text-slate-500 mt-1 block">Aktif operasional live</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('services.index', ['status' => 'Production']) }}" class="font-semibold text-emerald-700 hover:underline inline-flex items-center gap-1">
                    Filter Production &rarr;
                </a>
            </div>
        </div>

        <!-- Development -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amber-50 rounded-full translate-x-8 -translate-y-8 group-hover:scale-110 transition-transform"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Development</span>
                    <div class="text-3xl font-extrabold text-amber-600 mt-2">
                        {{ $counts['development'] }}
                    </div>
                    <span class="text-xs text-slate-500 mt-1 block">Dalam tahap riset & UAT</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233l2.85-2.85a4.5 4.5 0 00-6.364-6.364l-2.85 2.85m6.364 6.364l-6.364-6.364" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('services.index', ['status' => 'Development']) }}" class="font-semibold text-amber-700 hover:underline inline-flex items-center gap-1">
                    Filter Development &rarr;
                </a>
            </div>
        </div>

        <!-- Archived -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-slate-100 rounded-full translate-x-8 -translate-y-8 group-hover:scale-110 transition-transform"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Archived</span>
                    <div class="text-3xl font-extrabold text-slate-600 mt-2">
                        {{ $counts['archived'] }}
                    </div>
                    <span class="text-xs text-slate-500 mt-1 block">Layanan purna tugas / arsip</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-slate-200 text-slate-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('services.index', ['status' => 'Archived']) }}" class="font-semibold text-slate-600 hover:underline inline-flex items-center gap-1">
                    Filter Archived &rarr;
                </a>
            </div>
        </div>

    </div>

    <!-- Table: Layanan Terbaru Diubah -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
                <h3 class="text-base font-bold text-slate-900">Layanan Terbaru Diubah</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pembaruan konfigurasi atau SLA layanan sistem informasi terkini</p>
            </div>
            <a href="{{ route('services.index') }}" class="text-xs font-bold text-[#11235a] hover:text-[#f37021] flex items-center gap-1.5 transition-colors">
                <span>Buka Seluruh Layanan</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4 sm:px-6">Nama Layanan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 hidden md:table-cell">Service Owner (Dept/Div)</th>
                        <th class="py-3 px-4 hidden lg:table-cell">Diperbarui Oleh</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($recentServices as $item)
                        @php
                            $ownerText = trim(implode(' - ', array_filter([$item->owner_division, $item->owner_department]))) ?: '-';
                            $lastUpdater = $item->histories->first()?->user?->name ?? 'Admin Sistem';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 sm:px-6 font-semibold text-slate-900">
                                <a href="{{ route('services.show', $item) }}" class="hover:text-[#f37021] transition-colors">
                                    {{ $item->name }}
                                </a>
                                <span class="block text-xs text-slate-400 font-normal md:hidden mt-0.5">
                                    {{ $ownerText }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($item->status === 'Production')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Production
                                    </span>
                                @elseif ($item->status === 'Development')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Development
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-300">
                                        Archived
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 hidden md:table-cell">
                                {{ $ownerText }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 hidden lg:table-cell whitespace-nowrap">
                                <div>{{ $lastUpdater }}</div>
                                <div class="text-[11px] text-slate-400">{{ $item->updated_at?->format('d M Y H:i') }} WIB</div>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('services.show', $item) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-semibold text-[#11235a] bg-blue-50 hover:bg-[#11235a] hover:text-white transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-sm">
                                Belum ada data layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

