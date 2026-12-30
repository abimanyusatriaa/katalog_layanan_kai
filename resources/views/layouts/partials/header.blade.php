<header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
    <div class="px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
        <!-- Left: Mobile Toggle & Page Title -->
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#11235a]">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 leading-tight">
                    @yield('header_title', 'Dashboard')
                </h1>
                <p class="text-xs text-slate-500 hidden sm:block">
                    @yield('header_subtitle', 'Unit Sistem Informasi - PT Kereta Api Indonesia (Persero)')
                </p>
            </div>
        </div>

        <!-- Right: Organization & User Info -->
        <div class="flex items-center gap-3 sm:gap-4">
            <!-- Organization Unit Badge -->
            <div class="hidden md:flex flex-col text-right">
                <span class="text-xs font-semibold text-slate-700">Kantor Pusat Bandung</span>
                <span class="text-[11px] text-slate-500">Unit Sistem Informasi</span>
            </div>

            <div class="h-8 w-px bg-slate-200 hidden md:block"></div>

            <!-- User Info Pill -->
            @php
                $authUser = auth()->user();
                $userName = $authUser?->name ?? 'Pengguna';
                $userRole = $authUser ? ($authUser->role === 'admin' ? 'Admin' : 'Viewer') : 'Tamu';
                $initials = collect(explode(' ', $userName))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') ?: 'U';
            @endphp
            <div class="flex items-center gap-3 pl-1">
                <div class="hidden sm:block text-right">
                    <div class="text-sm font-bold text-slate-800 leading-tight">
                        {{ $userName }}
                    </div>
                    <div class="text-[11px] font-semibold text-[#f37021]">
                        {{ $userRole }}
                    </div>
                </div>

                <div class="relative">
                    <div class="w-9 h-9 rounded-full bg-[#11235a] text-white font-bold flex items-center justify-center text-xs shadow-sm ring-2 ring-slate-100">
                        {{ $initials }}
                    </div>
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                </div>
            </div>
        </div>
    </div>
</header>

