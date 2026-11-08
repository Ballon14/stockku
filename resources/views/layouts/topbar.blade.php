<!-- Top Bar -->
<header class="sticky top-0 z-20 bg-white/85 backdrop-blur-lg border-b border-slate-200/70">
    <div class="flex items-center justify-between px-3.5 py-2.5 sm:px-6 sm:py-3 lg:px-8">
        <!-- Left: Mobile Menu Button & Page Title -->
        <div class="flex items-center gap-2 sm:gap-3">
            <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 active:bg-slate-200 transition-colors" title="Buka menu navigasi">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <!-- Page Title (Desktop & Mobile) -->
            <div class="flex items-center gap-2.5">
                <div class="lg:hidden w-7 h-7 rounded-lg overflow-hidden shrink-0 flex items-center justify-center bg-slate-900 shadow-2xs">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain p-0.5">
                </div>
                <div>
                    <h2 class="text-sm sm:text-base lg:text-lg font-bold text-slate-800 leading-tight">@yield('title', 'Dashboard')</h2>
                    <p class="lg:hidden text-[10px] text-slate-400 font-medium leading-none">{{ config('app.name') }}</p>
                </div>
            </div>
        </div>

        <!-- Right Side: Clock & Modern User Profile -->
        <div class="flex items-center gap-2 sm:gap-3">
            <!-- Current Time with Live Status Indicator -->
            <div class="flex items-center gap-2 text-xs text-slate-600 bg-slate-50 sm:bg-slate-50/90 px-2.5 py-1.5 rounded-xl border border-slate-200/70 shadow-2xs" title="Waktu Sistem (WIB)">
                <span class="relative flex h-2 w-2 shrink-0">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <!-- Jam di Tampilan Mobile -->
                <span id="current-time-mobile" class="sm:hidden font-mono font-bold text-slate-700 text-[11px] tracking-tight"></span>
                <!-- Jam di Tampilan Desktop & Tablet -->
                <span id="current-time" class="hidden sm:inline font-mono font-semibold text-slate-700"></span>
            </div>

            @php
                $user = Auth::user();
                $roleName = $user ? ($user->roles->first()?->name ?? 'karyawan') : 'tamu';
                $roleLabels = [
                    'admin' => ['label' => 'Admin', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200/80'],
                    'kasir' => ['label' => 'Kasir', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80'],
                    'karyawan' => ['label' => 'Karyawan', 'class' => 'bg-purple-50 text-purple-700 border-purple-200/80'],
                ];
                $roleBadge = $roleLabels[$roleName] ?? ['label' => ucfirst($roleName), 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
                $initial = $user ? strtoupper(mb_substr($user->name, 0, 1, 'UTF-8')) : 'U';
            @endphp

            @if($user)
            <!-- User Dropdown & Profile Pill -->
            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <!-- User Trigger Button -->
                <button type="button" @click="open = !open" class="flex items-center gap-2 p-1 sm:pl-2.5 sm:pr-2 sm:py-1 rounded-xl sm:rounded-2xl border border-transparent sm:border-slate-200/80 sm:bg-white sm:shadow-2xs hover:border-slate-300 hover:bg-slate-50 transition-all focus:outline-none">
                    <!-- Avatar Circle -->
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-purple-600 text-white font-bold text-xs flex items-center justify-center shadow-xs shrink-0 select-none">
                        {{ $initial }}
                    </div>
                    <!-- User Info (Hidden on very small screens) -->
                    <div class="hidden sm:flex flex-col text-left leading-tight">
                        <span class="text-xs font-bold text-slate-800 truncate max-w-[120px]">{{ $user->name }}</span>
                        <span class="text-[10px] font-semibold text-slate-400 capitalize">{{ $roleBadge['label'] }}</span>
                    </div>
                    <!-- Chevron -->
                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 hidden sm:block shrink-0" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="open" 
                     x-cloak 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="transform opacity-0 scale-95 -translate-y-2"
                     x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="transform opacity-0 scale-95 -translate-y-2"
                     class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 overflow-hidden divide-y divide-slate-100">
                    
                    <!-- Header Profile Info -->
                    <div class="px-4 py-3 bg-gradient-to-b from-slate-50 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-purple-600 text-white font-bold text-sm flex items-center justify-center shadow-md shadow-indigo-500/20 shrink-0 select-none">
                                {{ $initial }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="mt-2.5 flex items-center gap-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $roleBadge['class'] }}">
                                {{ $roleBadge['label'] }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                            </span>
                        </div>
                    </div>

                    <!-- Links -->
                    <div class="py-1.5 text-xs">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 font-medium text-slate-700 hover:bg-indigo-50/70 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil Saya
                        </a>
                        @if($user->hasRole(['admin', 'kasir']))
                        <a href="{{ route('pos') }}" class="flex items-center gap-2.5 px-4 py-2 font-medium text-slate-700 hover:bg-emerald-50/70 hover:text-emerald-700 transition-colors">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Buka Kasir (POS)
                        </a>
                        @endif
                        @if(config('app.attendance_enabled'))
                        <a href="{{ route('attendance.clock') }}" class="flex items-center gap-2.5 px-4 py-2 font-medium text-slate-700 hover:bg-purple-50/70 hover:text-purple-700 transition-colors">
                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Presensi Harian
                        </a>
                        @endif
                    </div>

                    <!-- Logout Button -->
                    <div class="py-1.5">
                        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirmForm(this, 'Yakin ingin keluar dari aplikasi?', { title: 'Logout', confirmText: 'Ya, Keluar', danger: true })">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar Aplikasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</header>

<script>
    function updateTime() {
        const now = new Date();
        
        // Format Desktop: Hari, Tanggal Bulan Tahun Jam:Menit:Detik
        const desktopEl = document.getElementById('current-time');
        if (desktopEl) {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            desktopEl.textContent = now.toLocaleDateString('id-ID', options);
        }

        // Format Mobile: Jam:Menit:Detik WIB
        const mobileEl = document.getElementById('current-time-mobile');
        if (mobileEl) {
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
            mobileEl.textContent = timeStr + ' WIB';
        }
    }
    updateTime();
    setInterval(updateTime, 1000);
</script>
