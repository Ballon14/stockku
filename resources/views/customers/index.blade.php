<x-app-layout>
@section('title', 'Pelanggan Bon')

<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                Pelanggan Bon
            </h2>
            <p class="text-sm text-slate-500 mt-1">Kelola daftar pelanggan bon, batas limit kredit, dan pantau total sisa hutang tiap pelanggan.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('bons.index') }}" class="px-3.5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs sm:text-sm font-semibold hover:bg-slate-50 shadow-sm transition-all">
                Lihat Daftar Bon
            </a>
            <a href="{{ route('customers.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Tambah Pelanggan
            </a>
        </div>
    </div>
</x-slot>

<div class="space-y-6" x-data="customerLiveSearch({
    search: @js($search ?? ''),
    status: @js($status ?? ''),
    baseUrl: @js(route('customers.index'))
})" x-init="init()">

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <div class="flex flex-wrap gap-3 items-center">
            <div class="flex-1 min-w-[220px] relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-ref="searchInput" x-model="search" @input.debounce.300ms="fetchResults()" placeholder="Cari nama pelanggan, no. HP, atau alamat..." class="w-full pl-10 pr-9 rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <button type="button" x-show="search.length > 0" @click="clearSearch()" x-cloak class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <select x-model="status" @change="fetchResults()" class="rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <option value="">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>

            <button type="button" x-show="search || status" @click="resetFilters()" x-cloak class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-sm font-medium hover:bg-slate-200 transition-colors">Reset</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden relative" x-ref="tableContainer">
        <div x-show="loading" x-cloak class="absolute inset-0 bg-white/60 backdrop-blur-[1px] z-10 pointer-events-none"></div>
        <div id="customers-table-content">
            @include('customers._table', ['customers' => $customers])
        </div>
    </div>
</div>

@push('scripts')
<script>
function customerLiveSearch(config) {
    return {
        search: config.search || '',
        status: config.status || '',
        baseUrl: config.baseUrl,
        loading: false,
        abortController: null,
        init() {
            this.$refs.tableContainer?.addEventListener('click', (e) => {
                const link = e.target.closest('a');
                if (link && link.href && (link.closest('nav') || link.closest('.pagination'))) {
                    e.preventDefault();
                    this.fetchResults(link.href);
                }
            });
        },
        clearSearch() { this.search = ''; this.fetchResults(); },
        resetFilters() { this.search = ''; this.status = ''; this.fetchResults(); },
        fetchResults(customUrl = null) {
            let url = customUrl ? new URL(customUrl, window.location.origin) : new URL(this.baseUrl, window.location.origin);
            if (!customUrl) {
                if (this.search.trim()) url.searchParams.set('search', this.search.trim());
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
            .then(r => r.text())
            .then(html => {
                document.getElementById('customers-table-content').innerHTML = html;
                this.loading = false;
            })
            .catch(err => { if (err.name !== 'AbortError') this.loading = false; });
        }
    };
}
</script>
@endpush
</x-app-layout>
