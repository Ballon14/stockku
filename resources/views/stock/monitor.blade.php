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
            <a id="monitor-export-pdf" data-base-url="{{ route('stock.monitor.export.pdf') }}" href="{{ route('stock.monitor.export.pdf', request()->query()) }}" target="_blank"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-rose-500/20 hover:shadow-rose-500/30 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export PDF
            </a>
            <a id="monitor-export-csv" data-base-url="{{ route('stock.monitor.export.csv') }}" href="{{ route('stock.monitor.export.csv', request()->query()) }}"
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

    @push('scripts')
        <script>
            function updateMonitorExportLinks(categoryId, status, q) {
                const pdfBtn = document.getElementById('monitor-export-pdf');
                const csvBtn = document.getElementById('monitor-export-csv');
                if (pdfBtn) {
                    const u = new URL(pdfBtn.getAttribute('data-base-url'), window.location.origin);
                    if (categoryId) u.searchParams.set('category_id', categoryId);
                    if (status) u.searchParams.set('status', status);
                    if (q && q.trim()) u.searchParams.set('q', q.trim());
                    pdfBtn.href = u.toString();
                }
                if (csvBtn) {
                    const u = new URL(csvBtn.getAttribute('data-base-url'), window.location.origin);
                    if (categoryId) u.searchParams.set('category_id', categoryId);
                    if (status) u.searchParams.set('status', status);
                    if (q && q.trim()) u.searchParams.set('q', q.trim());
                    csvBtn.href = u.toString();
                }
            }

            function stockMonitorLive(config) {
                return {
                    categoryId: config.categoryId || '',
                    status: config.status || '',
                    q: config.q || '',
                    baseUrl: config.baseUrl,
                    loading: false,
                    abortController: null,

                    init() {
                        updateMonitorExportLinks(this.categoryId, this.status, this.q);

                        const container = this.$refs.tableContainer;
                        if (container) {
                            container.addEventListener('click', (e) => {
                                const link = e.target.closest('a');
                                if (link && link.href && (link.closest('nav') || link.closest('.pagination') || link.getAttribute('rel') === 'prev' || link.getAttribute('rel') === 'next')) {
                                    e.preventDefault();
                                    this.fetchResults(link.href);
                                }
                            });
                        }

                        window.addEventListener('popstate', () => {
                            const params = new URLSearchParams(window.location.search);
                            this.q = params.get('q') || '';
                            this.categoryId = params.get('category_id') || '';
                            this.status = params.get('status') || '';
                            this.fetchResults(window.location.href, false);
                        });
                    },

                    clearSearch() {
                        this.q = '';
                        this.fetchResults();
                        this.$nextTick(() => {
                            this.$refs.searchInput?.focus();
                        });
                    },

                    resetFilters() {
                        this.q = '';
                        this.categoryId = '';
                        this.status = '';
                        this.fetchResults();
                        this.$nextTick(() => {
                            this.$refs.searchInput?.focus();
                        });
                    },

                    fetchResults(customUrl = null, updateHistory = true) {
                        let url;
                        if (customUrl) {
                            url = new URL(customUrl, window.location.origin);
                        } else {
                            url = new URL(this.baseUrl, window.location.origin);
                            if (this.q && this.q.trim()) {
                                url.searchParams.set('q', this.q.trim());
                            }
                            if (this.categoryId) {
                                url.searchParams.set('category_id', this.categoryId);
                            }
                            if (this.status) {
                                url.searchParams.set('status', this.status);
                            }
                        }

                        updateMonitorExportLinks(this.categoryId, this.status, this.q);

                        if (this.abortController) {
                            this.abortController.abort();
                        }
                        this.abortController = new AbortController();

                        this.loading = true;

                        if (updateHistory) {
                            window.history.replaceState({}, '', url.toString());
                        }

                        fetch(url.toString(), {
                            signal: this.abortController.signal,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'text/html'
                            }
                        })
                        .then(res => {
                            if (!res.ok) throw new Error('Gagal memuat data pantauan stok.');
                            return res.text();
                        })
                        .then(html => {
                            const target = document.getElementById('stock-monitor-table-content');
                            if (target) {
                                target.innerHTML = html;
                            }
                            this.loading = false;
                        })
                        .catch(err => {
                            if (err.name !== 'AbortError') {
                                console.error('Stock monitor live search error:', err);
                                this.loading = false;
                            }
                        });
                    }
                };
            }
        </script>
    @endpush

    <div x-data="stockMonitorLive({
        categoryId: @js($categoryId ?? ''),
        status: @js($status ?? ''),
        q: @js($q ?? ''),
        baseUrl: @js(route('stock.monitor'))
    })" x-init="init()">
        <!-- Filter Bar -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-5 mb-6">
            <form method="GET" action="{{ route('stock.monitor') }}" @submit.prevent="fetchResults()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <!-- Kategori -->
                <div class="lg:col-span-4">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                        Kategori Produk
                    </label>
                    <div class="relative">
                        <select name="category_id"
                            x-model="categoryId"
                            @change="fetchResults()"
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200 py-2.5 pl-3.5 pr-8 transition-all">
                            <option value="">Semua Kategori ({{ $categories->count() }})</option>
                            @foreach($categories as $c)
                            <option value="{{ $c->id }}">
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
                    <select name="status"
                        x-model="status"
                        @change="fetchResults()"
                        class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200 py-2.5 pl-3.5 pr-8 transition-all">
                        <option value="">Semua Status</option>
                        <option value="safe">🟢 Aman (Stok > Min)</option>
                        <option value="low">🟡 Menipis (Stok &le; Min)</option>
                        <option value="out_of_stock">🔴 Habis (Stok = 0)</option>
                    </select>
                </div>

                <!-- Search Bar -->
                <div class="lg:col-span-3">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">
                            Cari SKU / Nama
                        </label>
                        <span x-show="loading" x-cloak class="inline-flex items-center gap-1 text-[11px] text-indigo-600 font-medium">
                            <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Mencari...
                        </span>
                    </div>
                    <div class="relative">
                        <input
                            x-ref="searchInput"
                            type="text" 
                            name="q" 
                            x-model="q"
                            @input.debounce.300ms="fetchResults()"
                            @keydown.enter.prevent="fetchResults()"
                            placeholder="Ketik nama atau kode SKU..."
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200 py-2.5 pl-9 pr-8 transition-all">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        
                        <!-- Clear button (X) when search has value -->
                        <button 
                            type="button" 
                            x-show="q.length > 0" 
                            @click="clearSearch()"
                            x-cloak
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-md"
                            title="Hapus pencarian">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="button" @click="resetFilters()" x-show="categoryId || status || q" x-cloak
                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold text-sm transition-all shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Reset
                    </button>
                    <span x-show="!categoryId && !status && !q" class="text-xs text-slate-400 italic">Filter otomatis real-time</span>
                </div>
            </form>
        </div>

        <!-- Stock Table Card Container -->
        <div id="stock-monitor-table-content" x-ref="tableContainer" class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden transition-opacity duration-200" :class="{ 'opacity-60 pointer-events-none': loading }">
            @include('stock._monitor_table')
        </div>
    </div>
</x-app-layout>
