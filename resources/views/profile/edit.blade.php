<x-app-layout>
@section('title', 'Profil Pengguna')

<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </span>
            <div>
                <h2 class="text-2xl font-bold text-slate-800 leading-tight">Profil Akun Saya</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola identitas akun, data staf, dan keamanan kata sandi Anda</p>
            </div>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-all shadow-2xs">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            @if($user->hasRole(['admin', 'kasir']))
            <a href="{{ route('pos') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-xs sm:text-sm font-semibold hover:from-emerald-500 hover:to-teal-500 shadow-sm shadow-emerald-500/20 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Buka Kasir (POS)
            </a>
            @endif
        </div>
    </div>
</x-slot>

@php
    $roleName = $user->roles->first()?->name ?? 'karyawan';
    $roleConfig = [
        'admin' => [
            'label' => 'Administrator / Owner',
            'badge' => 'bg-indigo-500/20 text-indigo-200 border-indigo-400/30',
            'dot' => 'bg-indigo-400',
        ],
        'kasir' => [
            'label' => 'Kasir Operasional',
            'badge' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30',
            'dot' => 'bg-emerald-400',
        ],
        'karyawan' => [
            'label' => 'Karyawan / Staf',
            'badge' => 'bg-purple-500/20 text-purple-200 border-purple-400/30',
            'dot' => 'bg-purple-400',
        ],
    ];
    $activeRole = $roleConfig[$roleName] ?? [
        'label' => ucfirst($roleName),
        'badge' => 'bg-slate-500/20 text-slate-200 border-slate-400/30',
        'dot' => 'bg-slate-400',
    ];
    $initial = strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'));
    $employee = $user->employee;
@endphp

<div class="space-y-6">
    <!-- Hero Identity Card (Banner Kartu Profil) -->
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl border border-slate-800">
        <!-- Ambient Decorative Blobs -->
        <div class="absolute -right-16 -top-16 w-72 h-72 bg-indigo-500 rounded-full blur-3xl opacity-20 pointer-events-none"></div>
        <div class="absolute -left-16 -bottom-16 w-72 h-72 bg-purple-500 rounded-full blur-3xl opacity-20 pointer-events-none"></div>
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(to right, rgba(255,255,255,.6) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,.6) 1px, transparent 1px); background-size: 36px 36px;"></div>

        <div class="relative z-10 flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
            <!-- Avatar Circle -->
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-gradient-to-tr from-indigo-500 via-purple-500 to-pink-500 p-1 shadow-2xl shrink-0">
                <div class="w-full h-full bg-slate-900 rounded-[22px] flex items-center justify-center text-3xl sm:text-4xl font-extrabold text-white uppercase tracking-wider select-none">
                    {{ $initial }}
                </div>
            </div>

            <!-- User Info Details -->
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5 mb-2">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight truncate">{{ $user->name }}</h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $activeRole['badge'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $activeRole['dot'] }}"></span>
                        {{ $activeRole['label'] }}
                    </span>
                </div>

                <p class="text-slate-300 text-xs sm:text-sm font-medium flex items-center justify-center sm:justify-start gap-2 mb-4">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span class="truncate">{{ $user->email }}</span>
                    <span class="inline-flex items-center gap-1 text-emerald-400 text-[11px] font-semibold bg-emerald-950/60 border border-emerald-500/30 px-2 py-0.5 rounded-md shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Aktif
                    </span>
                </p>

                <!-- Quick Metadata Stats Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-4 border-t border-slate-800/80 text-xs">
                    <div class="bg-slate-800/60 backdrop-blur-sm rounded-xl p-3 border border-slate-700/60 text-left">
                        <span class="text-slate-400 block text-[11px] font-medium mb-0.5">Jabatan / Peran</span>
                        <span class="font-bold text-white truncate block">{{ $employee?->jabatan ?: ($user->hasRole('admin') ? 'Pemilik / Owner Toko' : 'Kasir Toko') }}</span>
                    </div>
                    <div class="bg-slate-800/60 backdrop-blur-sm rounded-xl p-3 border border-slate-700/60 text-left">
                        <span class="text-slate-400 block text-[11px] font-medium mb-0.5">Terdaftar Sejak</span>
                        <span class="font-bold text-white truncate block">{{ ($employee?->tanggal_masuk ?? $user->created_at)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1 bg-slate-800/60 backdrop-blur-sm rounded-xl p-3 border border-slate-700/60 text-left">
                        <span class="text-slate-400 block text-[11px] font-medium mb-0.5">Kontak Terdaftar</span>
                        <span class="font-bold text-white truncate block">{{ $employee?->no_kontak ?: 'Belum diisi' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid: 2 Columns Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Formulir Akun & Password (7 Kolom) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Card 1: Informasi Profil Akun -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Card 2: Perbarui Kata Sandi -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Kolom Kanan: Detail Kepegawaian, Pintasan & Danger Zone (5 Kolom) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Card 3: Detail Staf & Kepegawaian -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Detail Kepegawaian</h3>
                        <p class="text-xs text-slate-500">Data operasional yang terdaftar di sistem</p>
                    </div>
                </div>

                <div class="space-y-3 text-xs divide-y divide-slate-100">
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-slate-500 font-medium">Nama Staf</span>
                        <span class="font-bold text-slate-800 text-right">{{ $employee?->nama ?: $user->name }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-slate-500 font-medium">Jabatan</span>
                        <span class="font-semibold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md text-right">{{ $employee?->jabatan ?: ($user->hasRole('admin') ? 'Administrator' : 'Kasir') }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-slate-500 font-medium">Nomor WhatsApp / HP</span>
                        <span class="font-mono text-slate-700 text-right">{{ $employee?->no_kontak ?: '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-slate-500 font-medium">Status Keaktifan</span>
                        <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif Bekerja
                        </span>
                    </div>
                    <div class="pt-2">
                        <span class="text-slate-500 font-medium block mb-1">Alamat Domisili</span>
                        <p class="text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-100 leading-relaxed">{{ $employee?->alamat ?: 'Alamat belum dilengkapi.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Card 4: Pintasan Cepat Aktivitas -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-3">Aksi & Pintasan Cepat</h3>
                <div class="grid grid-cols-1 gap-2">
                    @if(config('app.attendance_enabled'))
                    <a href="{{ route('attendance.clock') }}" class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 hover:bg-purple-50/70 border border-slate-100 hover:border-purple-200 transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <div class="text-left">
                                <p class="text-xs font-bold text-slate-800 group-hover:text-purple-700 transition-colors">Presensi Harian</p>
                                <p class="text-[11px] text-slate-500">Clock-In & Clock-Out kerja</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    @endif

                    @if($user->hasRole(['admin', 'kasir']))
                    <a href="{{ route('sales.index') }}" class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 hover:bg-indigo-50/70 border border-slate-100 hover:border-indigo-200 transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            </span>
                            <div class="text-left">
                                <p class="text-xs font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Riwayat Transaksi Kasir</p>
                                <p class="text-[11px] text-slate-500">Lihat histori penjualan toko</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Card 5: Zona Penghapusan Akun -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
</x-app-layout>
