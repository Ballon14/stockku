<x-app-layout>
@section('title', 'Log Aktivitas')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-800">Log Aktivitas</h2>
        <p class="text-xs text-slate-500">Riwayat jejak audit aktivitas sistem dan transaksi</p>
    </div>
</x-slot>

@php
    $badge = [
        // Autentikasi & Akun
        'auth.login' => 'bg-indigo-50 text-indigo-700 border border-indigo-200/60',
        'auth.login_failed' => 'bg-rose-50 text-rose-700 border border-rose-200/60',
        'auth.logout' => 'bg-slate-100 text-slate-700 border border-slate-200/60',
        'password.update' => 'bg-amber-50 text-amber-700 border border-amber-200/60',
        'profile.update' => 'bg-sky-50 text-sky-700 border border-sky-200/60',

        // Penjualan & Retur
        'sale.create' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60',
        'sale.return' => 'bg-amber-50 text-amber-700 border border-amber-200/60',

        // Pembelian & Tagihan
        'purchase.create' => 'bg-teal-50 text-teal-700 border border-teal-200/60',
        'purchase.payment' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60',
        'purchase.return' => 'bg-amber-50 text-amber-700 border border-amber-200/60',

        // Stok & Produk
        'stock.adjust' => 'bg-purple-50 text-purple-700 border border-purple-200/60',
        'product.create' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60',
        'product.update' => 'bg-blue-50 text-blue-700 border border-blue-200/60',
        'product.delete' => 'bg-rose-50 text-rose-700 border border-rose-200/60',
        'product.import' => 'bg-cyan-50 text-cyan-700 border border-cyan-200/60',
        'product.sync_price' => 'bg-violet-50 text-violet-700 border border-violet-200/60',

        // Kategori & Supplier
        'category.create' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60',
        'category.update' => 'bg-blue-50 text-blue-700 border border-blue-200/60',
        'category.delete' => 'bg-rose-50 text-rose-700 border border-rose-200/60',
        'category.toggle_active' => 'bg-amber-50 text-amber-700 border border-amber-200/60',
        'supplier.create' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60',
        'supplier.update' => 'bg-blue-50 text-blue-700 border border-blue-200/60',
        'supplier.delete' => 'bg-rose-50 text-rose-700 border border-rose-200/60',

        // Karyawan
        'employee.create' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60',
        'employee.update' => 'bg-blue-50 text-blue-700 border border-blue-200/60',
        'employee.toggle_active' => 'bg-amber-50 text-amber-700 border border-amber-200/60',
        'employee.delete' => 'bg-rose-50 text-rose-700 border border-rose-200/60',

        // Absensi & Cuti
        'attendance.clock_in' => 'bg-indigo-50 text-indigo-700 border border-indigo-200/60',
        'attendance.clock_out' => 'bg-slate-100 text-slate-700 border border-slate-200/60',
        'leave.create' => 'bg-purple-50 text-purple-700 border border-purple-200/60',
        'leave.approve' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/60',
        'leave.reject' => 'bg-rose-50 text-rose-700 border border-rose-200/60',
        'leave.cancel' => 'bg-slate-100 text-slate-700 border border-slate-200/60',
    ];

    $label = [
        // Autentikasi & Akun
        'auth.login' => 'Login',
        'auth.login_failed' => 'Login Gagal',
        'auth.logout' => 'Logout',
        'password.update' => 'Ganti Sandi',
        'profile.update' => 'Ubah Profil',

        // Penjualan & Retur
        'sale.create' => 'Penjualan',
        'sale.return' => 'Retur Penjualan',

        // Pembelian & Tagihan
        'purchase.create' => 'Pembelian',
        'purchase.payment' => 'Bayar Tagihan',
        'purchase.return' => 'Retur Pembelian',

        // Stok & Produk
        'stock.adjust' => 'Penyesuaian Stok',
        'product.create' => 'Tambah Produk',
        'product.update' => 'Ubah Produk',
        'product.delete' => 'Hapus Produk',
        'product.import' => 'Impor Produk',
        'product.sync_price' => 'Sinkron Harga',

        // Kategori & Supplier
        'category.create' => 'Tambah Kategori',
        'category.update' => 'Ubah Kategori',
        'category.delete' => 'Hapus Kategori',
        'category.toggle_active' => 'Status Kategori',
        'supplier.create' => 'Tambah Supplier',
        'supplier.update' => 'Ubah Supplier',
        'supplier.delete' => 'Hapus Supplier',

        // Karyawan
        'employee.create' => 'Tambah Karyawan',
        'employee.update' => 'Ubah Karyawan',
        'employee.toggle_active' => 'Status Karyawan',
        'employee.delete' => 'Hapus Karyawan',

        // Absensi & Cuti
        'attendance.clock_in' => 'Clock In',
        'attendance.clock_out' => 'Clock Out',
        'leave.create' => 'Pengajuan Izin',
        'leave.approve' => 'Izin Disetujui',
        'leave.reject' => 'Izin Ditolak',
        'leave.cancel' => 'Izin Dibatalkan',
    ];

    $formatAction = function ($action) use ($label) {
        if (isset($label[$action])) {
            return $label[$action];
        }
        return \Illuminate\Support\Str::headline(str_replace(['.', '_'], ' ', $action));
    };
@endphp

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Log</p>
        <p class="text-xl sm:text-2xl font-bold text-slate-800 mt-1">{{ number_format($stats['total'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Aktivitas Hari Ini</p>
        <p class="text-xl sm:text-2xl font-bold text-indigo-600 mt-1">{{ number_format($stats['today'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Login Gagal</p>
        <p class="text-xl sm:text-2xl font-bold text-rose-500 mt-1">{{ number_format($stats['failed_login'], 0, ',', '.') }}</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Pengguna</label>
            <select name="user_id" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Pengguna</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Jenis Aksi</label>
            <select name="action" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Aksi</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>
                        {{ $formatAction($a) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold shadow-md shadow-indigo-600/20 transition-all flex items-center justify-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['user_id', 'action', 'start_date', 'end_date']))
            <a href="{{ route('activity-logs.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-medium transition-colors flex items-center justify-center">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

<!-- List -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <!-- Mobile Card View -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($logs as $log)
        <div class="p-4 transition-colors hover:bg-slate-50/70">
            <div class="flex items-start justify-between gap-2.5 mb-2">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $log->user?->name ?? 'Sistem / Tidak dikenal' }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $log->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
                <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $badge[$log->action] ?? 'bg-slate-100 text-slate-700 border border-slate-200/60' }}">
                    {{ $formatAction($log->action) }}
                </span>
            </div>
            <p class="text-sm text-slate-600 break-words leading-relaxed">{{ $log->description }}</p>
            <div class="flex items-center gap-2 text-xs text-slate-400 mt-2 pt-2 border-t border-slate-50">
                <span class="font-mono">IP: {{ $log->ip_address ?? '-' }}</span>
                @if($log->role)
                    <span>&bull;</span>
                    <span class="capitalize font-medium text-slate-500">{{ $log->role }}</span>
                @endif
            </div>
        </div>
        @empty
        <div class="py-8 text-center text-slate-400 text-sm">Belum ada aktivitas tercatat.</div>
        @endforelse
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">Waktu</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">Pengguna</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">Aksi</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Deskripsi</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="py-3 px-4 text-slate-500 whitespace-nowrap font-mono text-xs">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td class="py-3 px-4 whitespace-nowrap">
                        <p class="font-semibold text-slate-800">{{ $log->user?->name ?? 'Sistem / Tidak dikenal' }}</p>
                        @if($log->role)<p class="text-xs text-slate-400 capitalize">{{ $log->role }}</p>@endif
                    </td>
                    <td class="py-3 px-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $badge[$log->action] ?? 'bg-slate-100 text-slate-700 border border-slate-200/60' }}">
                            {{ $formatAction($log->action) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-slate-600 break-words min-w-[220px]">{{ $log->description }}</td>
                    <td class="py-3 px-4 text-slate-400 font-mono text-xs whitespace-nowrap">{{ $log->ip_address ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $logs->links() }}</div>
</div>
</x-app-layout>
