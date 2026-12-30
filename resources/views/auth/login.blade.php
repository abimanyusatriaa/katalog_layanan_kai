<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Katalog Layanan | PT Kereta Api Indonesia (Persero)</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 bg-gradient-to-br from-[#0c1a45] via-[#11235a] to-[#1c3879]">
    <div class="w-full max-w-md">

        <!-- Card Container -->
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden">
            <!-- Top Accent Bar -->
            <div class="h-2 bg-gradient-to-r from-[#11235a] via-[#f37021] to-[#11235a]"></div>

            <div class="p-8">
                <!-- Brand & Logo -->
                <div class="flex flex-col items-center text-center mb-8">
                    <div class="w-16 h-16 rounded-xl bg-white border border-slate-200 shadow-md flex items-center justify-center p-2 mb-3">
                        <svg viewBox="0 0 100 100" class="w-full h-full" fill="none">
                            <path d="M15 72 L45 28 L58 28 L28 72 Z" fill="#11235a" />
                            <path d="M42 72 L72 28 L85 28 L55 72 Z" fill="#f37021" />
                            <circle cx="75" cy="65" r="8" fill="#11235a" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#f37021]">PT Kereta Api Indonesia (Persero)</span>
                    <h1 class="text-2xl font-extrabold text-[#11235a] mt-1">Sistem Katalog Layanan</h1>
                    <p class="text-xs text-slate-500 mt-1">Unit Sistem Informasi &bull; Portal Layanan TI</p>
                </div>

                <!-- Session Flash Messages -->
                @if (session('info'))
                    <div class="mb-5 p-3.5 rounded-lg bg-sky-50 border border-sky-200 text-xs font-medium text-sky-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-sky-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-xs font-medium text-rose-800">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </div>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="Masukkan alamat email Anda"
                                   required
                                   autofocus
                                   class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border @error('email') border-rose-400 bg-rose-50/30 @else border-slate-300 @enderror rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Masukkan password akun Anda"
                                   required
                                   class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border @error('password') border-rose-400 bg-rose-50/30 @else border-slate-300 @enderror rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#11235a] focus:bg-white transition-all">
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600 select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#11235a] focus:ring-[#11235a] border-slate-300">
                            <span>Ingat sesi saya</span>
                        </label>
                        <a href="javascript:void(0)" onclick="alert('Hubungi Unit Helpdesk TI IT Care 121 (ext. 12100) untuk reset password akun dinas Anda.')" class="font-semibold text-[#f37021] hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <button type="submit"
                            class="w-full py-3 px-4 bg-[#f37021] hover:bg-[#d95e14] text-white font-bold rounded-lg text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <span>Masuk ke Sistem</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-500">
                        Akses khusus pegawai dan unit kerja berwenang PT KAI.
                    </p>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            &copy; {{ date('Y') }} PT Kereta Api Indonesia (Persero) &bull; Sistem Informasi
        </p>
    </div>
</body>
</html>

