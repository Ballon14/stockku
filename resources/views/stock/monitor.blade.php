<x-app-layout>
@section('title', 'Pantau Stok Produk')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
                Pantau Stok Produk
            </h2>
            <p class="text-sm text-slate-500 mt-1">Monitoring status persediaan barang, batas minimum stok, dan valuasi aset secara real-time.</p>
        </div>

        <!-- Export Buttons -->
        <div class="flex items-center gap-2.5 self-start sm:self-auto flex-wrap">
            <a href="{{ route('stock.monitor.export.pdf', request()->query()) }}" target="_blank"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-rose-500/20 hover:shadow-rose-500/30 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export PDF
            </a>
            <a href="{{ route('stock.monitor.export.csv', request()->query()) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-emerald-500/20 hover:shadow-emerald-500/30 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('stock.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-semibold text-xs sm:text-sm shadow-sm transition-all">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Kartu Stok
            </a>
            @endif
        </div>
    </div>
</x-slot>

<!-- KPI Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 {{ auth()->user()->hasRole('admin') ? 'lg:grid-cols-5' : '' }} gap-3 sm:gap-4 mb-6">
    <!-- Total Produk -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500">Total Produk</p>
            <h3 class="text-xl font-bold text-slate-800 mt-0.5 truncate">{{ number_format($totalProducts, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Total Fisik Stok -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500">Total Fisik Stok</p>
            <h3 class="text-xl font-bold text-slate-800 mt-0.5 truncate">{{ number_format($totalStock, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Stok Menipis -->
    <a href="{{ route('stock.monitor', array_merge(request()->query(), ['status' => 'low'])) }}"
        class="bg-white hover:bg-amber-50/40 rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500">Stok Menipis</p>
            <h3 class="text-xl font-bold text-amber-600 mt-0.5 truncate">{{ number_format($lowStockCount, 0, ',', '.') }}</h3>
        </div>
    </a>

    <!-- Stok Habis -->
    <a href="{{ route('stock.monitor', array_merge(request()->query(), ['status' => 'out_of_stock'])) }}"
        class="bg-white hover:bg-rose-50/40 rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500">Stok Habis</p>
            <h3 class="text-xl font-bold text-rose-600 mt-0.5 truncate">{{ number_format($outOfStockCount, 0, ',', '.') }}</h3>
        </div>
    </a>

    @if(auth()->user()->hasRole('admin'))
    {{-- Total Nilai Aset (Admin only) --}}
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex items-center gap-4 col-span-2 sm:col-span-1">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500">Total Nilai Aset</p>
            <h3 class="text-lg font-bold text-emerald-600 mt-0.5 truncate" title="Rp {{ number_format($totalAssetValue, 0, ',', '.') }}">
                Rp {{ number_format($totalAssetValue, 0, ',', '.') }}
            </h3>
        </div>
    </div>
    @endif
</div>

<!-- Filter Bar -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-5 mb-6">
    <form method="GET" action="{{ route('stock.monitor') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
        <!-- Kategori -->
        <div class="lg:col-span-4">
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                Kategori Produk
            </label>
            <div class="relative">
                <select name="category_id" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200 py-2.5 pl-3.5 pr-8">
                    <option value="">Semua Kategori ({{ $categories->count() }})</option>
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ (string)$categoryId === (string)$c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Status Stok -->
        <div class="lg:col-span-3">
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                Status Stok
            </label>
            <select name="status" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200 py-2.5 pl-3.5 pr-8">
                <option value="">Semua Status</option>
                <option value="safe" {{ $status === 'safe' ? 'selected' : '' }}>🟢 Aman (Stok > Min)</option>
                <option value="low" {{ $status === 'low' ? 'selected' : '' }}>🟡 Menipis (Stok &le; Min)</option>
                <option value="out_of_stock" {{ $status === 'out_of_stock' ? 'selected' : '' }}>🔴 Habis (Stok = 0)</option>
            </select>
        </div>

        <!-- Search Bar -->
        <div class="lg:col-span-3">
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                Cari SKU / Nama
            </label>
            <div class="relative">
                <input type="text" name="q" value="{{ $q }}" placeholder="Ketik nama atau kode SKU..."
                    class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200 py-2.5 pl-9 pr-3">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit"
                class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-md shadow-indigo-500/20 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filter
            </button>
            @if($categoryId || $status || $q)
            <a href="{{ route('stock.monitor') }}"
                class="inline-flex items-center justify-center p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-500 transition-colors"
                title="Reset Filter">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
            @endif
        </div>
    </form>
</div>

<!-- Stock Table Card -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-base font-bold text-slate-800">Daftar Pantauan Stok</h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} total produk ditemukan
            </p>
        </div>
        @if($categoryId || $status || $q)
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs text-slate-400">Filter Aktif:</span>
            @if($categoryId && ($cat = $categories->firstWhere('id', $categoryId)))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                    Kategori: {{ $cat->name }}
                </span>
            @endif
            @if($status)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                    Status: {{ $status === 'safe' ? 'Aman' : ($status === 'low' ? 'Menipis' : 'Habis') }}
                </span>
            @endif
            @if($q)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                    "{{ $q }}"
                </span>
            @endif
        </div>
        @endif
    </div>

    <!-- Mobile: Card List -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($products as $p)
        <div class="p-4 hover:bg-slate-50/50 transition-colors {{ $p->stok <= 0 ? 'bg-rose-50/30' : ($p->stok <= $p->min_stok ? 'bg-amber-50/20' : '') }}">
            <div class="flex items-start justify-between gap-3 mb-2">
                <div class="min-w-0">
                    <p class="font-semibold text-slate-800 text-sm truncate">{{ $p->name }}</p>
                    <p class="font-mono text-xs text-slate-400 mt-0.5">{{ $p->sku }} &bull; {{ $p->category?->name ?? '-' }}</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $p->stok <= 0 ? 'bg-rose-100 text-rose-700' : ($p->stok <= $p->min_stok ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">
                        {{ $p->stok }} {{ $p->satuan }}
                    </span>
                    <p class="text-[10px] text-slate-400 mt-1">Min: {{ $p->min_stok }} {{ $p->satuan }}</p>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-100/60">
                <div class="text-slate-600">
                    <span>Jual: <strong class="text-slate-800">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</strong></span>
                    @if(auth()->user()->hasRole('admin'))
                    <span class="ml-2 text-slate-400">Modal: Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</span>
                    @endif
                </div>

                <div class="flex items-center gap-1.5">
                    @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('stock.index', ['product_id' => $p->id]) }}"
                        class="p-1.5 rounded-lg text-indigo-600 hover:bg-indigo-50 border border-indigo-200 transition-colors" title="Lihat Kartu Stok">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </a>
                    @endif
                    @if(auth()->user()->hasRole('admin') && $p->stok <= $p->min_stok)
                    <a href="{{ route('purchases.create') }}"
                        class="px-2 py-1 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 text-[11px] transition-colors">
                        Restock
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="py-12 text-center text-slate-400 text-sm">
            Tidak ada produk yang sesuai dengan kriteria filter.
        </div>
        @endforelse
    </div>

    <!-- Desktop: Table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="py-3 px-4 text-center font-bold text-slate-600 text-xs uppercase tracking-wider w-12">No</th>
                    <th class="py-3 px-4 text-left font-bold text-slate-600 text-xs uppercase tracking-wider w-28">SKU</th>
                    <th class="py-3 px-4 text-left font-bold text-slate-600 text-xs uppercase tracking-wider">Nama Produk</th>
                    <th class="py-3 px-4 text-left font-bold text-slate-600 text-xs uppercase tracking-wider w-36">Kategori</th>
                    <th class="py-3 px-4 text-center font-bold text-slate-600 text-xs uppercase tracking-wider w-28">Stok Saat Ini</th>
                    <th class="py-3 px-4 text-center font-bold text-slate-600 text-xs uppercase tracking-wider w-24">Batas Min</th>
                    <th class="py-3 px-4 text-center font-bold text-slate-600 text-xs uppercase tracking-wider w-28">Status</th>
                    <th class="py-3 px-4 text-right font-bold text-slate-600 text-xs uppercase tracking-wider w-32">Harga Jual</th>
                    @if(auth()->user()->hasRole('admin'))
                    <th class="py-3 px-4 text-right font-bold text-slate-600 text-xs uppercase tracking-wider w-32">Harga Beli</th>
                    <th class="py-3 px-4 text-right font-bold text-slate-600 text-xs uppercase tracking-wider w-36">Total Nilai</th>
                    @endif
                    <th class="py-3 px-4 text-center font-bold text-slate-600 text-xs uppercase tracking-wider w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $idx => $p)
                <tr class="hover:bg-slate-50/60 transition-colors {{ $p->stok <= 0 ? 'bg-rose-50/20' : ($p->stok <= $p->min_stok ? 'bg-amber-50/15' : '') }}">
                    <td class="py-3.5 px-4 text-center text-slate-400 text-xs font-medium">
                        {{ $products->firstItem() + $idx }}
                    </td>
                    <td class="py-3.5 px-4 font-mono text-xs text-slate-600 font-medium">
                        {{ $p->sku }}
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-800">{{ $p->name }}</div>
                        @if($p->deskripsi)
                            <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ Str::limit($p->deskripsi, 50) }}</div>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-slate-600 text-xs font-medium">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700">
                            {{ $p->category?->name ?? '-' }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $p->stok <= 0 ? 'bg-rose-100 text-rose-700' : ($p->stok <= $p->min_stok ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">
                            {{ number_format($p->stok, 0, ',', '.') }} {{ $p->satuan }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-center text-slate-500 text-xs font-medium">
                        {{ number_format($p->min_stok, 0, ',', '.') }} {{ $p->satuan }}
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        @if($p->stok <= 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Habis
                            </span>
                        @elseif($p->stok <= $p->min_stok)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menipis
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aman
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right font-medium text-slate-800 text-xs">
                        Rp {{ number_format($p->harga_jual, 0, ',', '.') }}
                    </td>
                    @if(auth()->user()->hasRole('admin'))
                    <td class="py-3.5 px-4 text-right text-slate-500 text-xs">
                        Rp {{ number_format($p->harga_beli, 0, ',', '.') }}
                    </td>
                    <td class="py-3.5 px-4 text-right font-semibold text-slate-700 text-xs">
                        Rp {{ number_format($p->stok * $p->harga_beli, 0, ',', '.') }}
                    </td>
                    @endif
                    <td class="py-3.5 px-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('stock.index', ['product_id' => $p->id]) }}"
                                class="inline-flex items-center p-1.5 text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg transition-colors border border-indigo-200/60"
                                title="Lihat Kartu Stok">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </a>
                            @endif
                            @if(auth()->user()->hasRole('admin') && $p->stok <= $p->min_stok)
                            <a href="{{ route('purchases.create') }}"
                                class="inline-flex items-center px-2 py-1 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors shadow-sm"
                                title="Catat Pembelian ke Supplier">
                                Restock
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->hasRole('admin') ? 11 : 9 }}" class="py-12 text-center text-slate-400">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        </div>
                        <p class="font-medium text-slate-600">Tidak ada data produk yang sesuai</p>
                        <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian, filter kategori, atau status stok.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="p-4 border-t border-slate-100">
        {{ $products->links() }}
    </div>
    @endif
</div>
</x-app-layout>
