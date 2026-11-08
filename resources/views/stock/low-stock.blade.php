<x-app-layout>
@section('title', 'Peringatan Stok Menipis')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-amber-500 to-rose-500 text-white flex items-center justify-center shadow-md shadow-amber-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </span>
                Peringatan Stok Menipis
            </h2>
            <p class="text-sm text-slate-500 mt-1">Daftar produk yang telah mencapai batas minimum re-order point atau habis.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('stock.monitor') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs sm:text-sm font-semibold hover:bg-slate-50 shadow-sm transition-all">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Pantau Semua Stok
            </a>
            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('purchases.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Catat Pembelian
            </a>
            @endif
        </div>
    </div>
</x-slot>

<div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-6 flex gap-4 items-center">
    <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center shrink-0">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
    </div>
    <div>
        <h3 class="font-bold text-amber-900 text-lg">Perhatian!</h3>
        <p class="text-amber-800 text-sm mt-1">
            @if(auth()->user()->hasRole('admin'))
                Produk-produk di bawah ini memiliki stok sama dengan atau kurang dari batas minimum stok (Re-order point). Segera lakukan pemesanan ke supplier.
            @else
                Produk-produk di bawah ini memiliki stok sama dengan atau kurang dari batas minimum stok. Informasikan kepada Admin atau Pemilik toko untuk segera melakukan restock.
            @endif
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <!-- Mobile: card list -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($products as $product)
        <div class="p-4">
            <div class="flex items-start justify-between gap-3 mb-2">
                <div class="min-w-0">
                    <p class="font-medium text-slate-700 truncate">{{ $product->name }}</p>
                    <p class="font-mono text-xs text-slate-400 mt-0.5">{{ $product->sku }} · {{ $product->category->name }}</p>
                </div>
                <span class="shrink-0 px-3 py-1 rounded-full text-sm font-bold {{ $product->stok <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">{{ $product->stok }} {{ $product->satuan }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-xs text-slate-500">Min. stok: {{ $product->min_stok }} {{ $product->satuan }}</span>
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('purchases.create') }}" class="inline-flex px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-semibold hover:bg-indigo-700 transition-colors">Catat Pembelian</a>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->stok <= 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $product->stok <= 0 ? 'Habis' : 'Menipis' }}
                    </span>
                @endif
            </div>
        </div>
        @empty
        <div class="py-12 text-center text-emerald-600 font-medium">
            <svg class="w-12 h-12 mx-auto mb-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Semua stok produk dalam kondisi aman.
        </div>
        @endforelse
    </div>

    <!-- Desktop: table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">SKU</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Produk</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Kategori</th>
                    <th class="text-center py-3 px-4 font-semibold text-slate-600">Stok Saat Ini</th>
                    <th class="text-center py-3 px-4 font-semibold text-slate-600">Min. Stok</th>
                    <th class="text-center py-3 px-4 font-semibold text-slate-600">{{ auth()->user()->hasRole('admin') ? 'Aksi' : 'Status' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-slate-50 hover:bg-slate-50/50">
                    <td class="py-3 px-4 font-mono text-xs text-slate-500">{{ $product->sku }}</td>
                    <td class="py-3 px-4 font-medium text-slate-700">{{ $product->name }}</td>
                    <td class="py-3 px-4 text-slate-600">{{ $product->category->name }}</td>
                    <td class="py-3 px-4 text-center">
                        <span class="px-3 py-1 rounded-full text-sm font-bold {{ $product->stok <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $product->stok }} {{ $product->satuan }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-center font-medium text-slate-600">{{ $product->min_stok }} {{ $product->satuan }}</td>
                    <td class="py-3 px-4 text-center">
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('purchases.create') }}" class="inline-flex px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-semibold hover:bg-indigo-100 transition-colors">
                                Catat Pembelian
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->stok <= 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $product->stok <= 0 ? 'Stok Habis' : 'Stok Menipis' }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-emerald-600 font-medium">
                        <svg class="w-12 h-12 mx-auto mb-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Semua stok produk dalam kondisi aman.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $products->links() }}</div>
</div>
</x-app-layout>
