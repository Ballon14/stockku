<x-app-layout>
@section('title', 'Dashboard')
@push('scripts')
@vite(['resources/js/dashboard.js'])
@endpush

<x-slot name="header">
    <h2 class="text-2xl font-bold text-slate-800">Dashboard</h2>
</x-slot>

<script type="application/json" id="daily-sales-data">@json($data['sales_chart'])</script>
<script type="application/json" id="top-products-data">@json($data['top_products']->map(fn ($item) => ['name' => $item->product?->name ?? 'Produk dihapus', 'total_qty' => (int) $item->total_qty, 'total_sales' => (float) $item->total_sales]))</script>

<!-- Stats Cards -->


@if($data['low_stock_count'] > 0 || (config('app.attendance_enabled') && ($data['attendance_summary']['tidak_hadir'] ?? 0) > 0))
<div class="mb-6 rounded-2xl bg-gradient-to-r from-amber-50/90 via-amber-50/50 to-white border border-amber-200/90 shadow-sm overflow-hidden p-4 sm:p-5">
    <div class="flex items-center gap-3 mb-3">
        <div class="w-9 h-9 rounded-xl bg-amber-500 flex items-center justify-center text-white shadow-md shadow-amber-500/30 shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
        </div>
        <div>
            <h3 class="text-sm font-bold text-slate-800">Perhatian Operasional Hari Ini</h3>
            <p class="text-xs text-slate-500">Beberapa hal perlu Anda tindaklanjuti agar operasional berjalan lancar.</p>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        @if($data['low_stock_count'] > 0)
        <div class="flex items-center justify-between gap-3 bg-white rounded-xl border border-rose-100 p-3 shadow-xs">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-800 truncate">{{ $data['low_stock_count'] }} produk stok menipis</p>
                    <p class="text-[11px] text-slate-500 truncate">Segera catat pembelian restock barang</p>
                </div>
            </div>
            <a href="{{ route('stock.low') }}" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors shrink-0">
                Restock →
            </a>
        </div>
        @endif

        @if(config('app.attendance_enabled') && ($data['attendance_summary']['tidak_hadir'] ?? 0) > 0)
        <div class="flex items-center justify-between gap-3 bg-white rounded-xl border border-amber-100 p-3 shadow-xs">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-800 truncate">{{ $data['attendance_summary']['tidak_hadir'] }} staf belum hadir</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $data['attendance_summary']['hadir'] }}/{{ $data['attendance_summary']['total'] }} staf sudah clock-in</p>
                </div>
            </div>
            <a href="{{ route('attendance.admin') }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors shrink-0">
                Rekap Absensi →
            </a>
        </div>
        @endif
    </div>
</div>
@endif

@php
    $hasAttendance = config('app.attendance_enabled') && auth()->user()->hasRole(['admin']);
    $gridCols = $hasAttendance ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3';
@endphp

<div class="grid {{ $gridCols }} gap-5 mb-8">
    <!-- Card 1: Penjualan Hari Ini -->
    <a href="{{ route('sales.index') }}" class="group relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-100 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-emerald-200 hover:shadow-emerald-500/10 flex flex-col justify-between min-h-[175px]">
        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-500"></div>
        <div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Penjualan Hari Ini</span>
                    <span class="block text-[11px] text-slate-400 font-medium">{{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white shadow-md shadow-emerald-500/25 group-hover:scale-105 transition-transform shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-2">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($data['sales_today'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 font-medium mt-1">
                    @if($data['sales_count_today'] > 0)
                        Rata-rata: Rp {{ number_format($data['sales_today'] / $data['sales_count_today'], 0, ',', '.') }}/trx
                    @else
                        Belum ada penjualan hari ini
                    @endif
                </p>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-50 flex items-center justify-between text-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100/80">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $data['sales_count_today'] }} transaksi
            </span>
            <span class="font-medium text-slate-400 group-hover:text-emerald-600 transition-colors inline-flex items-center gap-1">
                Riwayat <span class="group-hover:translate-x-0.5 transition-transform">→</span>
            </span>
        </div>
    </a>

    <!-- Card 2: Penjualan Bulan Ini -->
    <a href="{{ route('reports.sales') }}" class="group relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-100 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-indigo-200 hover:shadow-indigo-500/10 flex flex-col justify-between min-h-[175px]">
        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
        <div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Penjualan Bulan Ini</span>
                    <span class="block text-[11px] text-slate-400 font-medium">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-md shadow-indigo-500/25 group-hover:scale-105 transition-transform shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
            </div>
            <div class="mt-2">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($data['sales_this_month'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 font-medium mt-1">
                    @php $monthCount = $data['sales_count_this_month'] ?? 0; @endphp
                    @if($monthCount > 0)
                        Rata-rata: Rp {{ number_format($data['sales_this_month'] / $monthCount, 0, ',', '.') }}/trx
                    @else
                        Belum ada transaksi bulan ini
                    @endif
                </p>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-50 flex items-center justify-between text-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100/80">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                {{ $monthCount }} transaksi
            </span>
            <span class="font-medium text-slate-400 group-hover:text-indigo-600 transition-colors inline-flex items-center gap-1">
                Laporan <span class="group-hover:translate-x-0.5 transition-transform">→</span>
            </span>
        </div>
    </a>

    @if(config('app.attendance_enabled') && auth()->user()->hasRole(['admin']))
    @php
        $attTotal = max(1, $data['attendance_summary']['total']);
        $attHadir = $data['attendance_summary']['hadir'];
        $attTidakHadir = $data['attendance_summary']['tidak_hadir'];
        $attPercent = min(100, round(($attHadir / $attTotal) * 100));
        $hasMissingStaff = $attTidakHadir > 0;
    @endphp
    <!-- Card 3: Kehadiran Hari Ini -->
    <a href="{{ route('attendance.admin') }}" class="group relative overflow-hidden bg-white rounded-2xl p-5 border {{ $hasMissingStaff ? 'border-amber-200/90 shadow-amber-500/5' : 'border-slate-100' }} shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-amber-300 hover:shadow-amber-500/10 flex flex-col justify-between min-h-[175px]">
        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r {{ $hasMissingStaff ? 'from-amber-400 to-orange-500' : 'from-emerald-400 to-teal-500' }}"></div>
        <div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Kehadiran Staf</span>
                    <span class="block text-[11px] text-slate-400 font-medium">Kasir & Karyawan</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $hasMissingStaff ? 'from-amber-500 to-orange-500 shadow-amber-500/25' : 'from-purple-500 to-indigo-600 shadow-purple-500/25' }} flex items-center justify-center text-white shadow-md group-hover:scale-105 transition-transform shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="mt-2">
                <div class="flex items-baseline gap-1.5">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">{{ $attHadir }}</p>
                    <p class="text-sm font-semibold text-slate-400">/ {{ $data['attendance_summary']['total'] }} Staf Hadir</p>
                </div>
                <!-- Progress Bar -->
                <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                    <div class="h-1.5 rounded-full {{ $hasMissingStaff ? 'bg-gradient-to-r from-amber-400 to-amber-500' : 'bg-gradient-to-r from-emerald-400 to-emerald-500' }} transition-all duration-500" style="width: {{ $attPercent }}%"></div>
                </div>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-50 flex items-center justify-between text-xs">
            @if($hasMissingStaff)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                {{ $attTidakHadir }} belum hadir
            </span>
            @else
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                Semua hadir
            </span>
            @endif
            <span class="font-medium text-slate-400 group-hover:text-amber-600 transition-colors inline-flex items-center gap-1">
                Rekap <span class="group-hover:translate-x-0.5 transition-transform">→</span>
            </span>
        </div>
    </a>
    @endif

    @php
        $hasLowStock = $data['low_stock_count'] > 0;
    @endphp
    <!-- Card 4: Stok Menipis -->
    <a href="{{ route('stock.low') }}" class="group relative overflow-hidden bg-white rounded-2xl p-5 border {{ $hasLowStock ? 'border-rose-200/90 shadow-rose-500/5' : 'border-slate-100' }} shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-rose-300 hover:shadow-rose-500/10 flex flex-col justify-between min-h-[175px]">
        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r {{ $hasLowStock ? 'from-rose-500 to-rose-600' : 'from-emerald-400 to-teal-500' }}"></div>
        <div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Stok Menipis</span>
                    <span class="block text-[11px] text-slate-400 font-medium">Di bawah batas minimum</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $hasLowStock ? 'from-rose-500 to-rose-600 shadow-rose-500/25 animate-pulse' : 'from-teal-500 to-emerald-600 shadow-emerald-500/20' }} flex items-center justify-center text-white shadow-md group-hover:scale-105 transition-transform shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
            </div>
            <div class="mt-2">
                <div class="flex items-baseline gap-1.5">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">{{ $data['low_stock_count'] }}</p>
                    <p class="text-sm font-semibold text-slate-400">Produk</p>
                </div>
                <p class="text-[11px] font-medium mt-1 {{ $hasLowStock ? 'text-rose-500' : 'text-emerald-600' }}">
                    {{ $hasLowStock ? 'Perlu segera reorder stok' : 'Ketersediaan stok terjaga aman' }}
                </p>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-50 flex items-center justify-between text-xs">
            @if($hasLowStock)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                Perlu restock
            </span>
            @else
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Stok aman
            </span>
            @endif
            <span class="font-medium text-slate-400 group-hover:text-rose-600 transition-colors inline-flex items-center gap-1">
                Kelola <span class="group-hover:translate-x-0.5 transition-transform">→</span>
            </span>
        </div>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Sales Chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col lg:h-[440px]">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
            <h3 class="text-lg font-semibold text-slate-800">Grafik Penjualan</h3>
            <div class="flex items-center gap-1 bg-slate-100 rounded-xl p-1" id="sales-chart-tabs">
                <button type="button" data-period="7d" class="sales-tab px-4 py-1.5 rounded-lg text-sm font-semibold bg-white text-indigo-600 shadow-sm transition-colors">7 Hari</button>
                <button type="button" data-period="30d" class="sales-tab px-4 py-1.5 rounded-lg text-sm font-semibold text-slate-500 hover:text-slate-700 transition-colors">30 Hari</button>
                <button type="button" data-period="12m" class="sales-tab px-4 py-1.5 rounded-lg text-sm font-semibold text-slate-500 hover:text-slate-700 transition-colors">Bulanan</button>
            </div>
        </div>
        <p class="text-sm text-slate-500 mb-4">Total: <span id="sales-chart-total" class="font-bold text-slate-800">-</span> &middot; Rata-rata: <span id="sales-chart-average" class="font-bold text-slate-800">-</span></p>
        <div class="relative flex-1 min-h-72">
            <canvas id="daily-sales-chart"></canvas>
        </div>
    </div>

<!-- Top Products -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col lg:h-[440px]">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Produk Terlaris</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 flex-1 min-h-0">
            <div class="relative min-h-52">
                <canvas id="top-products-chart"></canvas>
            </div>
            <div class="space-y-3 overflow-y-auto">
                @forelse($data['top_products'] as $i => $item)
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center text-white text-xs font-bold {{ $i === 0 ? 'bg-indigo-500' : ($i === 1 ? 'bg-purple-500' : ($i === 2 ? 'bg-amber-500' : ($i === 3 ? 'bg-emerald-500' : 'bg-sky-500'))) }}">{{ $i + 1 }}</span>
                    <p class="flex-1 min-w-0 text-sm font-medium text-slate-700 truncate">{{ $item->product?->name ?? 'Produk dihapus' }}</p>
                    <p class="text-sm font-semibold text-slate-700">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</p>
                </div>
                @empty
                <p class="text-sm text-slate-400 text-center py-4">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
@if($data['low_stock']->count() > 0)
<div class="mt-6 bg-white rounded-2xl p-6 shadow-sm border border-rose-200">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
            <span class="w-9 h-9 rounded-xl bg-rose-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-rose-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            </span>
            Stok Menipis
        </h3>
        <a href="{{ route('stock.low') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-rose-600 text-white text-sm font-semibold rounded-xl shadow-lg shadow-rose-500/30 hover:bg-rose-700 transition-colors">
            {{ auth()->user()->hasRole('admin') ? 'Kelola Restock →' : 'Lihat Semua Stok Menipis →' }}
        </a>
    </div>
        <!-- Mobile: card list -->
    <div class="md:hidden divide-y divide-slate-100">
        @foreach($data['low_stock'] as $prod)
        <div class="py-3">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="font-medium text-slate-700 truncate">{{ $prod->name }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $prod->category->name }}</p>
                </div>
                <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-bold {{ $prod->stok <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">{{ $prod->stok }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Min. stok: {{ $prod->min_stok }}</p>
        </div>
        @endforeach
    </div>
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left py-2 px-3 font-medium text-slate-500">Produk</th>
                    <th class="text-left py-2 px-3 font-medium text-slate-500">Kategori</th>
                    <th class="text-center py-2 px-3 font-medium text-slate-500">Stok</th>
                    <th class="text-center py-2 px-3 font-medium text-slate-500">Min. Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['low_stock'] as $prod)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="py-2 px-3 font-medium text-slate-700">{{ $prod->name }}</td>
                    <td class="py-2 px-3 text-slate-500">{{ $prod->category->name }}</td>
                    <td class="py-2 px-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $prod->stok <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">{{ $prod->stok }}</span></td>
                    <td class="py-2 px-3 text-center text-slate-400">{{ $prod->min_stok }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

</x-app-layout>
