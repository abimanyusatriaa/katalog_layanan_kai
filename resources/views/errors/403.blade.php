@extends('layouts.app')

@section('title', 'Akses Ditolak (403)')
@section('header_title', 'Akses Ditolak')
@section('header_subtitle', 'Hak akses tidak mencukupi')

@section('content')
<div class="max-w-xl mx-auto py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-200">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
            </svg>
        </div>
        <span class="text-xs font-bold uppercase tracking-wider text-[#f37021]">Error 403</span>
        <h2 class="text-2xl font-extrabold text-[#11235a] mt-1">Akses Ditolak</h2>
        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Maaf, Anda tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini. Hubungi Administrator apabila Anda memerlukan akses lebih lanjut.
        </p>
        <div class="mt-6 flex items-center justify-center gap-3">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#11235a] hover:bg-[#1a3372] text-white text-sm font-semibold transition-colors">
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>
</div>
@endsection
