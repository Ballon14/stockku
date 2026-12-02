<x-app-layout>
@section('title', 'Diskon Produk')

<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </span>
                Diskon Produk
            </h2>
            <p class="text-sm text-slate-500 mt-1">Tetapkan produk yang mendapat potongan harga otomatis saat transaksi di Kasir (POS).</p>
        </div>
        <a href="{{ route('product-discounts.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tetapkan Diskon Produk
        </a>
    </div>
</x-slot>

<div class="space-y-6" x-data="discountLiveSearch({
    search: @js($search ?? ''),
    categoryId: @js($categoryId ?? ''),
    status: @js($status ?? ''),
    baseUrl: @js(route('product-discounts.index'))
})" x-init="init()">

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
            <p class="text-xs font-medium text-slate-500">Total Produk Promo</p>
            <p class="text-2xl font-black text-slate-800 mt-1">{{ $summary['total'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Terdaftar di aturan diskon</p>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-emerald-100">
            <p class="text-xs font-medium text-emerald-700">Aktif di Kasir</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">{{ $summary['active'] }}</p>
            <p class="text-[11px] text-emerald-600/70 mt-0.5">Berlaku otomatis hari ini</p>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-amber-100">
            <p class="text-xs font-medium text-amber-700">Terjadwal</p>
            <p class="text-2xl font-black text-amber-600 mt-1">{{ $summary['scheduled'] }}</p>
            <p class="text-[11px] text-amber-600/70 mt-0.5">Menunggu tanggal mulai</p>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
            <p class="text-xs font-medium text-slate-500">Nonaktif / Berakhir</p>
            <p class="text-2xl font-black text-slate-600 mt-1">{{ $summary['inactive_or_expired'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Tidak diterapkan di POS</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <div class="flex flex-wrap gap-3 items-center">
            <div class="flex-1 min-w-[220px] relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                    x-ref="searchInput"
                    x-model="search"
                    @input.debounce.300ms="fetchResults()"
                    placeholder="Cari nama produk, SKU, atau nama promo..."
                    class="w-full pl-10 pr-9 rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <button type="button" x-show="search.length > 0" @click="clearSearch()" x-cloak
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5" title="Hapus pencarian">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <select x-model="categoryId" @change="fetchResults()" class="rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <select x-model="status" @change="fetchResults()" class="rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <option value="">Semua Status</option>
                <option value="active">Aktif Hari Ini</option>
                <option value="scheduled">Terjadwal</option>
                <option value="expired">Berakhir</option>
                <option value="inactive">Nonaktif</option>
            </select>

            <button type="button" x-show="search || categoryId || status" @click="resetFilters()" x-cloak
                class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-sm font-medium hover:bg-slate-200 transition-colors">
                Reset
            </button>

            <div x-show="loading" x-cloak class="flex items-center gap-1.5 text-xs text-indigo-600 font-medium">
                <svg class="animate-spin h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span>Memuat...</span>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden relative" x-ref="tableContainer">
        <div x-show="loading" x-cloak class="absolute inset-0 bg-white/60 backdrop-blur-[1px] z-10 pointer-events-none transition-opacity"></div>
        <div id="discounts-table-content">
            @include('product-discounts._table', ['discounts' => $discounts])
        </div>
    </div>
</div>

@push('scripts')
<script>
function discountLiveSearch(config) {
    return {
        search: config.search || '',
        categoryId: config.categoryId || '',
        status: config.status || '',
        baseUrl: config.baseUrl,
        loading: false,
        abortController: null,

        init() {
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
        },

        clearSearch() {
            this.search = '';
            this.fetchResults();
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },

        resetFilters() {
            this.search = '';
            this.categoryId = '';
            this.status = '';
            this.fetchResults();
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },

        fetchResults(customUrl = null) {
            let url;
            if (customUrl) {
                url = new URL(customUrl, window.location.origin);
            } else {
                url = new URL(this.baseUrl, window.location.origin);
                if (this.search && this.search.trim()) url.searchParams.set('search', this.search.trim());
                if (this.categoryId) url.searchParams.set('category_id', this.categoryId);
                if (this.status) url.searchParams.set('status', this.status);
            }

            if (this.abortController) this.abortController.abort();
            this.abortController = new AbortController();
            this.loading = true;

            window.history.replaceState({}, '', url.toString());

            fetch(url.toString(), {
                signal: this.abortController.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
            })
            .then(res => res.text())
            .then(html => {
                const target = document.getElementById('discounts-table-content');
                if (target) target.innerHTML = html;
                this.loading = false;
            })
            .catch(err => {
                if (err.name !== 'AbortError') this.loading = false;
            });
        }
    };
}
</script>
@endpush
</x-app-layout>
