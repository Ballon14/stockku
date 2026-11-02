<x-app-layout>
@section('title', 'Detail Produk - ' . $product->name)

<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('products.index') }}"
                class="shrink-0 p-2 text-slate-500 hover:text-slate-800 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors shadow-sm"
                title="Kembali ke Daftar Produk">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div class="min-w-0">
                <div class="flex items-center gap-2 text-xs text-slate-500 mb-0.5">
                    <a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition-colors font-medium">Daftar Produk</a>
                    <span>/</span>
                    <span class="text-slate-700 font-medium truncate">Detail</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-800 truncate">{{ $product->name }}</h2>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:text-slate-900 transition-all shadow-sm">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Produk
            </a>
            @role('admin|manager')
            <a href="{{ route('products.edit', $product) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:brightness-110 active:scale-[0.98] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Produk
            </a>
            @endrole
        </div>
    </div>
</x-slot>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Informasi Produk -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 sm:p-6 space-y-5">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Informasi Produk</h3>
                    <p class="text-xs text-slate-400">Data spesifikasi & harga</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                {{ $product->is_active ? 'Aktif' : 'Non-Aktif' }}
            </span>
        </div>

        @if($product->deskripsi)
        <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-600 border border-slate-100">
            <span class="font-medium text-slate-700 block mb-0.5">Deskripsi:</span>
            {{ $product->deskripsi }}
        </div>
        @endif

        <div class="space-y-3 text-sm">
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs">SKU</span>
                <span class="font-mono font-semibold text-slate-800 bg-slate-100 px-2.5 py-0.5 rounded-lg text-xs">{{ $product->sku }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs">Kategori</span>
                <span class="font-medium text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-lg text-xs">{{ $product->category->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs">Satuan</span>
                <span class="font-medium text-slate-700">{{ $product->satuan }}</span>
            </div>

            <hr class="border-slate-100 my-2">

            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs">Harga Beli</span>
                <span class="font-semibold text-slate-700">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs">Harga Jual</span>
                <span class="font-bold text-indigo-600">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center">
                @php
                    $margin = $product->harga_jual - $product->harga_beli;
                    $marginPct = $product->harga_beli > 0 ? round(($margin / $product->harga_beli) * 100, 1) : 0;
                @endphp
                <span class="text-slate-500 text-xs">Margin Keuntungan</span>
                <div class="text-right">
                    <span class="font-semibold text-emerald-600">Rp {{ number_format($margin, 0, ',', '.') }}</span>
                    <span class="text-[11px] text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded ml-1 font-medium">({{ $marginPct }}%)</span>
                </div>
            </div>

            <hr class="border-slate-100 my-2">

            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs">Stok Saat Ini</span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $product->isLowStock() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                    {{ $product->stok }} {{ $product->satuan }}
                    @if($product->isLowStock())
                        <span class="font-normal text-[10px] ml-1">(Menipis)</span>
                    @endif
                </span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500 text-xs">Batas Min. Stok</span>
                <span class="font-medium text-slate-700">{{ $product->min_stok }} {{ $product->satuan }}</span>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Riwayat Pergerakan Stok -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-between overflow-hidden">
        <div class="p-5 sm:p-6 pb-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-800">Riwayat Pergerakan Stok</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Catatan seluruh transaksi masuk, keluar, retur, dan penyesuaian</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-semibold">
                        Total {{ $stockMovements->total() }} Mutasi
                    </span>
                </div>
            </div>

            <!-- Mobile: Card list -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse($stockMovements as $mv)
                <div class="py-3.5 space-y-2">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium text-slate-600">{{ $mv->created_at->format('d/m/Y H:i') }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">Petugas: <span class="text-slate-600 font-medium">{{ $mv->user->name ?? 'Sistem' }}</span></p>
                        </div>
                        <div class="text-right shrink-0">
                            @php
                                $badgeClass = match($mv->type) {
                                    'in' => 'bg-emerald-100 text-emerald-700',
                                    'out' => 'bg-rose-100 text-rose-700',
                                    'return' => 'bg-teal-100 text-teal-700',
                                    'adjustment' => 'bg-purple-100 text-purple-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                                $qtyColor = match($mv->type) {
                                    'in', 'return' => 'text-emerald-600',
                                    'out' => 'text-rose-600',
                                    'adjustment' => $mv->qty >= 0 ? 'text-emerald-600' : 'text-rose-600',
                                    default => 'text-slate-700',
                                };
                                $sign = match($mv->type) {
                                    'in', 'return' => '+',
                                    'out' => '-',
                                    'adjustment' => $mv->qty > 0 ? '+' : '',
                                    default => '',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                {{ $mv->type_label }}
                            </span>
                            <p class="mt-1 text-sm font-bold {{ $qtyColor }}">
                                {{ $sign }}{{ $mv->qty }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-500 pt-1 border-t border-slate-50">
                        <span>Stok: <strong class="text-slate-700">{{ $mv->stok_sebelum }}</strong> &rarr; <strong class="text-slate-800">{{ $mv->stok_sesudah }}</strong></span>
                        @if($mv->keterangan)
                        <span class="text-slate-500 text-right truncate max-w-[50%]" title="{{ $mv->keterangan }}">{{ $mv->keterangan }}</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="py-12 text-center">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-sm font-medium text-slate-500">Belum ada riwayat mutasi stok.</p>
                </div>
                @endforelse
            </div>

            <!-- Desktop: Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                            <th class="text-left py-3 px-3">Tanggal & Waktu</th>
                            <th class="text-center py-3 px-3">Tipe</th>
                            <th class="text-center py-3 px-3">Perubahan</th>
                            <th class="text-center py-3 px-3">Sebelum &rarr; Sesudah</th>
                            <th class="text-left py-3 px-3">Petugas</th>
                            <th class="text-left py-3 px-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($stockMovements as $mv)
                        @php
                            $badgeClass = match($mv->type) {
                                'in' => 'bg-emerald-100 text-emerald-700',
                                'out' => 'bg-rose-100 text-rose-700',
                                'return' => 'bg-teal-100 text-teal-700',
                                'adjustment' => 'bg-purple-100 text-purple-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                            $qtyColor = match($mv->type) {
                                'in', 'return' => 'text-emerald-600',
                                'out' => 'text-rose-600',
                                'adjustment' => $mv->qty >= 0 ? 'text-emerald-600' : 'text-rose-600',
                                default => 'text-slate-700',
                            };
                            $sign = match($mv->type) {
                                'in', 'return' => '+',
                                'out' => '-',
                                'adjustment' => $mv->qty > 0 ? '+' : '',
                                default => '',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-3 text-slate-600 text-xs whitespace-nowrap">{{ $mv->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $mv->type_label }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center font-bold text-xs {{ $qtyColor }}">
                                {{ $sign }}{{ $mv->qty }}
                            </td>
                            <td class="py-3 px-3 text-center text-slate-600 text-xs whitespace-nowrap">
                                <span class="text-slate-500">{{ $mv->stok_sebelum }}</span> &rarr; <span class="font-semibold text-slate-800">{{ $mv->stok_sesudah }}</span>
                            </td>
                            <td class="py-3 px-3 text-slate-600 text-xs whitespace-nowrap">{{ $mv->user->name ?? 'Sistem' }}</td>
                            <td class="py-3 px-3 text-slate-500 text-xs max-w-xs truncate" title="{{ $mv->keterangan }}">{{ $mv->keterangan ?: '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <svg class="w-12 h-12 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-sm font-medium text-slate-500">Belum ada riwayat mutasi stok untuk produk ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination & Summary Footer -->
        <div class="px-5 sm:px-6 py-3.5 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-500 order-2 sm:order-1 text-center sm:text-left">
                @if($stockMovements->total() > 0)
                    Menampilkan <span class="font-semibold text-slate-700">{{ $stockMovements->firstItem() }}</span> sampai <span class="font-semibold text-slate-700">{{ $stockMovements->lastItem() }}</span> dari <span class="font-semibold text-slate-700">{{ $stockMovements->total() }}</span> mutasi
                @else
                    Tidak ada data mutasi
                @endif
            </div>
            <div class="order-1 sm:order-2">
                {{ $stockMovements->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
</x-app-layout>
