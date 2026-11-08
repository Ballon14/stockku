<!-- Top Bar -->
<header class="sticky top-0 z-20 bg-white/80 backdrop-blur-lg border-b border-slate-200/60">
    <div class="flex items-center justify-between px-3.5 py-2.5 sm:px-6 sm:py-3 lg:px-8">
        <!-- Left: Mobile Menu Button & Title -->
        <div class="flex items-center gap-2">
            <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <!-- Page Title on Desktop -->
            <div class="hidden lg:block">
                <h2 class="text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h2>
            </div>
        </div>

        <!-- Right Side: Clock & User Actions -->
        <div class="flex items-center gap-2 sm:gap-3">
            <!-- Current Time (Desktop & Mobile) -->
            <div class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm text-slate-600 bg-slate-100/80 sm:bg-transparent px-2.5 py-1 sm:p-0 rounded-xl border border-slate-200/50 sm:border-0 shadow-sm sm:shadow-none" title="Waktu Saat Ini">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <!-- Jam di Tampilan Mobile -->
                <span id="current-time-mobile" class="sm:hidden font-mono font-bold text-slate-700 text-[11px] sm:text-xs tracking-tight"></span>
                <!-- Jam di Tampilan Desktop & Tablet -->
                <span id="current-time" class="hidden sm:inline font-medium"></span>
            </div>

            <!-- User Dropdown & Logout -->
            <div class="relative" x-data="{ open: false }">
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('profile.edit') }}" class="text-sm text-slate-600 hover:text-slate-800 transition-colors hidden sm:block font-medium">
                        {{ Auth::user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirmForm(this, 'Yakin ingin keluar dari aplikasi?', { title: 'Logout', confirmText: 'Ya, Keluar', danger: true })">
                        @csrf
                        <button type="submit" class="p-2 rounded-xl text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Logout">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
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
