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
