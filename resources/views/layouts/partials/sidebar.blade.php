<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#11235a] text-slate-200 flex flex-col transition-transform duration-300 transform -translate-x-full lg:translate-x-0 shadow-xl border-r border-[#1e3a78]">
    <!-- Brand / Logo Area -->
    <div class="h-20 flex items-center justify-between px-6 bg-[#0c1a45] border-b border-[#1e3a78]">
        <div class="flex items-center gap-3">
            <!-- KAI Monogram Symbol SVG -->
            <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center p-1.5 shadow-md">
                <svg viewBox="0 0 100 100" class="w-full h-full" fill="none">
                    <!-- Stylized high-speed train / KAI chevron path -->
                    <path d="M15 72 L45 28 L58 28 L28 72 Z" fill="#11235a" />
                    <path d="M42 72 L72 28 L85 28 L55 72 Z" fill="#f37021" />
                    <circle cx="75" cy="65" r="8" fill="#11235a" />
                </svg>
            </div>
            <div class="flex flex-col">
                <span class="font-extrabold tracking-wider text-white text-base leading-tight">KATALOG LAYANAN</span>
                <span class="text-[11px] font-semibold text-[#f37021] tracking-wide uppercase">Sistem Informasi KAI</span>
            </div>
        </div>

        <!-- Mobile close button -->
        <button type="button" onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-md text-slate-400 hover:text-white hover:bg-[#1a3372] focus:outline-none">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation Menu -->
    <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5">
        <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            Menu Utama
        </div>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#f37021] text-white shadow-md' : 'text-slate-300 hover:bg-[#1a3372] hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Layanan -->
        <a href="{{ route('services.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('services.*') ? 'bg-[#f37021] text-white shadow-md' : 'text-slate-300 hover:bg-[#1a3372] hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('services.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
            </svg>
            <span>Layanan</span>
        </a>

        <!-- Riwayat Perubahan -->
        <a href="{{ route('changelogs.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('changelogs.*') ? 'bg-[#f37021] text-white shadow-md' : 'text-slate-300 hover:bg-[#1a3372] hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('changelogs.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Riwayat Perubahan</span>
        </a>

        <!-- Pengguna (Hanya Admin) -->
        @if (auth()->user()?->role === 'admin')
            <a href="{{ route('users.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('users.*') ? 'bg-[#f37021] text-white shadow-md' : 'text-slate-300 hover:bg-[#1a3372] hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                <span>Pengguna</span>
            </a>
        @endif

        <div class="pt-6 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            Sesi Akun
        </div>

        <!-- Logout -->
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-rose-300 hover:bg-rose-950/40 hover:text-rose-100 transition-colors">
            <svg class="w-5 h-5 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
            </svg>
            <span>Keluar (Logout)</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </div>

    <!-- User Profile Badge Bottom Area -->
    @php
        $sideUser = auth()->user();
        $sideName = $sideUser?->name ?? 'Pengguna';
        $sideRole = $sideUser ? ($sideUser->role === 'admin' ? 'Administrator' : 'Viewer') : 'Tamu';
        $sideInitials = collect(explode(' ', $sideName))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') ?: 'U';
    @endphp
    <div class="p-4 bg-[#0c1a45] border-t border-[#1e3a78]">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#1d3974] to-[#f37021] text-white font-bold flex items-center justify-center text-sm shadow-inner ring-2 ring-white/10">
                {{ $sideInitials }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-semibold text-white truncate">{{ $sideName }}</div>
                <div class="text-xs text-[#f37021] font-medium truncate">{{ $sideRole }}</div>
            </div>
        </div>
    </div>
</aside>

