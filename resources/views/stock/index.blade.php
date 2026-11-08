<x-app-layout>
@section('title', 'Kartu Stok')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                Kartu Stok
            </h2>
            <p class="text-sm text-slate-500 mt-1">Pantau riwayat mutasi stok barang masuk, keluar, dan koreksi opname per produk maupun per kategori.</p>
        </div>

        <!-- Export Buttons -->
        <div class="flex items-center gap-2.5 self-start sm:self-auto flex-wrap">
            <a href="{{ route('stock.export.pdf', request()->query()) }}" target="_blank"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-rose-500/20 hover:shadow-rose-500/30 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export PDF
            </a>
            <a href="{{ route('stock.export.csv', request()->query()) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-emerald-500/20 hover:shadow-emerald-500/30 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
        </div>
    </div>
</x-slot>

<!-- Filter Box dengan Alpine.js untuk sinkronisasi kategori & produk -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-5 mb-6"
    x-data="{
        selectedCategory: '{{ $categoryId }}',
        selectedProduct: '{{ $productId }}',
        allProducts: {{ Js::from($products->map(fn($p) => ['id' => (string)$p->id, 'name' => $p->name, 'sku' => $p->sku, 'category_id' => (string)$p->category_id])) }},
        get filteredProducts() {
            if (!this.selectedCategory) {
                return this.allProducts;
            }
            return this.allProducts.filter(p => p.category_id === this.selectedCategory);
        },
        onCategoryChange() {
            if (this.selectedProduct && this.selectedCategory) {
                const match = this.filteredProducts.find(p => p.id === this.selectedProduct);
                if (!match) {
                    this.selectedProduct = '';
                }
            }
            this.$nextTick(() => {
                this.$refs.filterForm?.submit();
            });
        },
        onProductChange() {
            this.$nextTick(() => {
                this.$refs.filterForm?.submit();
            });
        }
    }">
    <form x-ref="filterForm" method="GET" action="{{ route('stock.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <!-- Filter Kategori -->
        <div class="lg:col-span-1">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
            <select name="category_id" x-model="selectedCategory" @change="onCategoryChange()" class="w-full rounded-xl border-slate-200 text-xs sm:text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Filter Produk -->
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Produk</label>
            <select name="product_id" x-model="selectedProduct" @change="onProductChange()" class="w-full rounded-xl border-slate-200 text-xs sm:text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <option value="">-- Semua Produk --</option>
                <template x-for="p in filteredProducts" :key="p.id">
                    <option :value="p.id" :selected="selectedProduct === p.id" x-text="`${p.sku} - ${p.name}`"></option>
                </template>
            </select>
        </div>

        <!-- Filter Tipe Mutasi -->
        <div class="lg:col-span-1">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Mutasi</label>
            <select name="type" @change="$refs.filterForm?.submit()" class="w-full rounded-xl border-slate-200 text-xs sm:text-sm focus:border-indigo-500 focus:ring-indigo-200">
                <option value="">Semua Tipe</option>
                <option value="in" {{ $type === 'in' ? 'selected' : '' }}>Masuk</option>
                <option value="out" {{ $type === 'out' ? 'selected' : '' }}>Keluar</option>
                <option value="adjustment" {{ $type === 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                <option value="return" {{ $type === 'return' ? 'selected' : '' }}>Retur</option>
            </select>
        </div>

        <!-- Tanggal Dari & Sampai -->
        <div class="lg:col-span-1">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Dari</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border-slate-200 text-xs sm:text-sm focus:border-indigo-500 focus:ring-indigo-200">
        </div>

        <div class="lg:col-span-1">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Sampai</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border-slate-200 text-xs sm:text-sm focus:border-indigo-500 focus:ring-indigo-200">
        </div>

        <!-- Action Filter Button -->
        <div class="sm:col-span-2 lg:col-span-6 flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
            <a href="{{ route('stock.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold text-xs sm:text-sm transition-colors">
                Reset
            </a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-indigo-500/20 transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Tampilkan
            </button>
        </div>
    </form>
</div>

<!-- Context Summary Card -->
@if($product)
    <!-- Info Produk Tunggal -->
    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-100 rounded-3xl p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 mb-2">
                {{ $product->category->name ?? 'Tanpa Kategori' }}
            </span>
            <h3 class="text-xl sm:text-2xl font-bold text-indigo-950 truncate">{{ $product->name }}</h3>
            <p class="text-xs sm:text-sm text-indigo-700 mt-1 font-mono">
                SKU: {{ $product->sku }} &bull; Min Stok: {{ $product->min_stok }} {{ $product->satuan }}
            </p>
        </div>
        <div class="text-left sm:text-right shrink-0 bg-white/80 backdrop-blur-xs p-4 rounded-2xl border border-indigo-100">
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Stok Saat Ini</p>
            <p class="text-3xl sm:text-4xl font-extrabold text-indigo-900 mt-0.5">
                {{ $product->stok }} <span class="text-sm font-semibold text-indigo-500">{{ $product->satuan }}</span>
            </p>
        </div>
    </div>

    <!-- Form Koreksi / Penyesuaian Stok Cepat -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-5 mb-6">
        <div class="flex items-center gap-2 mb-3">
            <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </span>
            <h4 class="text-sm font-bold text-slate-800">Koreksi Stok Fisik (Penyesuaian Opname)</h4>
        </div>
        <form method="POST" action="{{ route('stock.adjust') }}" class="flex flex-wrap gap-3 items-end">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Perubahan (+/-)</label>
                <input type="number" name="qty" min="-999999" max="999999" required placeholder="Contoh: 5 atau -3"
                    class="w-36 rounded-xl border-slate-200 text-sm focus:border-amber-500 focus:ring-amber-200">
            </div>
            <div class="flex-1 min-w-[220px]">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan / Alasan Koreksi</label>
                <input type="text" name="keterangan" maxlength="500" placeholder="Misal: Selisih opname fisik, barang rusak/pecah, bonus supplier"
                    class="w-full rounded-xl border-slate-200 text-sm focus:border-amber-500 focus:ring-amber-200">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-md shadow-amber-500/20 transition-all">
                Terapkan Koreksi
            </button>
        </form>
    </div>
@elseif($category)
    <!-- Info Kategori Terpilih -->
    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-100 rounded-3xl p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 mb-2">
                Filter Berdasarkan Kategori
            </span>
            <h3 class="text-xl sm:text-2xl font-bold text-emerald-950">{{ $category->name }}</h3>
            <p class="text-xs sm:text-sm text-emerald-700 mt-1">
                Menampilkan pergerakan seluruh produk dalam kategori ini.
            </p>
        </div>
        <div class="flex items-center gap-4 shrink-0">
            <div class="bg-white/80 backdrop-blur-xs p-3.5 rounded-2xl border border-emerald-100 text-center">
                <p class="text-[11px] font-semibold text-emerald-700 uppercase">Jumlah Produk</p>
                <p class="text-2xl font-extrabold text-emerald-900 mt-0.5">{{ $category->products()->where('is_active', true)->count() }}</p>
            </div>
            <div class="bg-white/80 backdrop-blur-xs p-3.5 rounded-2xl border border-emerald-100 text-center">
                <p class="text-[11px] font-semibold text-emerald-700 uppercase">Total Stok Fisik</p>
                <p class="text-2xl font-extrabold text-emerald-900 mt-0.5">{{ $category->products()->where('is_active', true)->sum('stok') }}</p>
            </div>
        </div>
    </div>
@else
    <!-- Overview Seluruh Produk -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 shadow-sm border border-slate-100 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            </span>
            <div>
                <h4 class="font-bold text-slate-800 text-sm sm:text-base">Seluruh Produk & Kategori</h4>
                <p class="text-xs text-slate-500">Menampilkan mutasi stok secara komprehensif. Pilih kategori atau produk di atas untuk rincian spesifik.</p>
            </div>
        </div>
        <span class="text-xs font-semibold text-slate-600 bg-slate-50 border border-slate-200/60 px-3 py-1 rounded-full self-start sm:self-auto">
            Total: {{ $movements->total() }} Catatan Mutasi
        </span>
    </div>
@endif

<!-- Tabel & Card List Mutasi Stok -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <!-- Mobile: Card List -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($movements as $mv)
        @php
            $isMasuk = ($mv->type === 'in' || $mv->type === 'return' || ($mv->type === 'adjustment' && $mv->qty > 0));
            $isKeluar = ($mv->type === 'out' || ($mv->type === 'adjustment' && $mv->qty < 0));
        @endphp
        <div class="p-4 hover:bg-slate-50/50 transition-colors">
            <div class="flex items-start justify-between gap-2 mb-2">
                <div class="min-w-0">
                    <p class="font-bold text-sm text-slate-800 truncate">{{ $mv->product->name ?? '-' }}</p>
                    <p class="text-[11px] text-slate-400 font-mono">
                        {{ $mv->product->sku ?? '-' }} &bull; {{ $mv->product->category->name ?? 'Tanpa Kategori' }}
                    </p>
                </div>
                <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-bold
                    {{ $mv->type === 'in' || $mv->type === 'return' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' :
                       ($mv->type === 'out' ? 'bg-rose-100 text-rose-800 border border-rose-200' :
                        ($mv->type === 'adjustment' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700')) }}">
                    {{ $mv->type_label }}
                </span>
            </div>

            <div class="grid grid-cols-3 gap-2 p-2.5 bg-slate-50 rounded-2xl text-xs my-2">
                <div>
                    <span class="text-[10px] text-slate-400 block">Masuk</span>
                    <span class="font-bold text-emerald-600">{{ $isMasuk ? '+' . $mv->qty : '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block">Keluar</span>
                    <span class="font-bold text-rose-600">{{ $isKeluar ? '-' . abs($mv->qty) : '-' }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] text-slate-400 block">Sisa Stok</span>
                    <span class="font-bold text-slate-900">{{ $mv->stok_sesudah }} {{ $mv->product->satuan ?? '' }}</span>
                </div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-slate-500 mt-2">
                <span>{{ $mv->created_at->format('d/m/Y H:i') }}</span>
                <span>Oleh: <strong class="text-slate-700">{{ $mv->user->name ?? 'Sistem' }}</strong></span>
            </div>

            @if($mv->keterangan)
            <p class="mt-1.5 text-xs text-slate-600 bg-slate-50 p-2 rounded-xl italic">
                {{ $mv->keterangan }}
            </p>
            @endif
        </div>
        @empty
        <div class="py-12 text-center text-slate-400">
            <svg class="w-12 h-12 text-slate-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <p class="font-medium text-slate-600">Tidak ada riwayat pergerakan stok</p>
            <p class="text-xs text-slate-400 mt-0.5">Coba ubah kriteria filter tanggal, kategori, atau produk di atas.</p>
        </div>
        @endforelse
    </div>

    <!-- Desktop: Table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50/70 border-b border-slate-100 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                <tr>
                    <th class="py-3 px-4 text-left">Waktu</th>
                    <th class="py-3 px-4 text-left">Produk</th>
                    <th class="py-3 px-4 text-left">Kategori</th>
                    <th class="py-3 px-4 text-center">Tipe</th>
                    <th class="py-3 px-4 text-center">Masuk</th>
                    <th class="py-3 px-4 text-center">Keluar</th>
                    <th class="py-3 px-4 text-center">Sisa Stok</th>
                    <th class="py-3 px-4 text-left">Keterangan</th>
                    <th class="py-3 px-4 text-left">Oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($movements as $mv)
                @php
                    $isMasuk = ($mv->type === 'in' || $mv->type === 'return' || ($mv->type === 'adjustment' && $mv->qty > 0));
                    $isKeluar = ($mv->type === 'out' || ($mv->type === 'adjustment' && $mv->qty < 0));
                @endphp
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3.5 px-4 text-slate-600 font-mono text-xs whitespace-nowrap">
                        {{ $mv->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-semibold text-slate-800">{{ $mv->product->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-400 font-mono">{{ $mv->product->sku ?? '-' }}</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-600 text-xs">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 font-medium">
                            {{ $mv->product->category->name ?? '-' }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                            {{ $mv->type === 'in' || $mv->type === 'return' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' :
                               ($mv->type === 'out' ? 'bg-rose-100 text-rose-800 border border-rose-200' :
                                ($mv->type === 'adjustment' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700')) }}">
                            {{ $mv->type_label }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-center font-bold text-emerald-600">
                        {{ $isMasuk ? '+' . $mv->qty : '-' }}
                    </td>
                    <td class="py-3.5 px-4 text-center font-bold text-rose-600">
                        {{ $isKeluar ? '-' . abs($mv->qty) : '-' }}
                    </td>
                    <td class="py-3.5 px-4 text-center font-extrabold text-slate-900">
                        {{ $mv->stok_sesudah }}
                    </td>
                    <td class="py-3.5 px-4 text-slate-500 text-xs max-w-xs truncate" title="{{ $mv->keterangan }}">
                        {{ $mv->keterangan ?: '-' }}
                    </td>
                    <td class="py-3.5 px-4 text-slate-600 text-xs whitespace-nowrap">
                        {{ $mv->user->name ?? 'Sistem' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="py-12 text-center text-slate-400">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="font-medium text-slate-600">Tidak ada riwayat pergerakan stok</p>
                        <p class="text-xs text-slate-400 mt-0.5">Ubah filter tanggal, kategori, atau produk di atas.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($movements->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $movements->appends(request()->query())->links() }}
    </div>
    @endif
</div>
</x-app-layout>
