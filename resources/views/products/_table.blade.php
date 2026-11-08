<!-- Mobile: card list -->
<div class="md:hidden divide-y divide-slate-100">
    @forelse($products as $product)
        @php
            $isOut = $product->stok <= 0;
            $isLow = !$isOut && $product->isLowStock();
        @endphp
        <div class="p-4 transition-colors relative {{ $isOut ? 'bg-rose-50/50 border-l-4 border-l-rose-500' : ($isLow ? 'bg-amber-50/50 border-l-4 border-l-amber-500' : 'hover:bg-slate-50/50') }}">
            <div class="flex items-start gap-3 mb-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 {{ $isOut ? 'bg-rose-100 text-rose-600 ring-2 ring-rose-200' : ($isLow ? 'bg-amber-100 text-amber-700 ring-2 ring-amber-200' : 'bg-slate-100 text-slate-400') }}">
                    @if($isOut || $isLow)
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-slate-800 hover:text-indigo-600 transition-colors truncate">
                            {{ $product->name }}
                        </a>
                        @if($isOut)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span>
                                Habis
                            </span>
                        @elseif($isLow)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Stok Menipis
                            </span>
                        @endif
                    </div>
                    <p class="font-mono text-xs text-slate-400 mt-0.5">{{ $product->sku }} · {{ $product->category->name }}</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold inline-block shadow-xs {{ $isOut ? 'bg-rose-100 text-rose-700 border border-rose-300' : ($isLow ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-emerald-100 text-emerald-700') }}">
                        {{ $product->stok }} {{ $product->satuan }}
                    </span>
                    <p class="text-[10px] text-slate-400 mt-1 font-medium">Batas Min: {{ $product->min_stok }}</p>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="text-xs text-slate-500">
                    <p>Beli: <span class="font-semibold text-slate-700">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</span></p>
                    <p>Jual: <span class="font-semibold text-indigo-600">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</span></p>
                </div>
                <div class="flex items-center gap-1">
                    <a href="{{ route('products.show', $product) }}"
                        class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors"
                        title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg></a>
                    <a href="{{ route('products.edit', $product) }}"
                        class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors"
                        title="Edit"><svg
                            class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg></a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                        onsubmit="return confirmForm(this, 'Yakin hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-colors"
                            title="Hapus"><svg
                                class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="py-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <p class="text-sm font-medium text-slate-500">Tidak ada produk yang ditemukan.</p>
            <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian atau kategori lain.</p>
        </div>
    @endforelse
</div>

<!-- Desktop: table -->
<div class="hidden md:block overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">#</th>
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Produk</th>
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">SKU</th>
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Kategori</th>
                <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Harga Beli</th>
                <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Harga Jual</th>
                <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Stok</th>
                <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($products as $i => $product)
                @php
                    $isOut = $product->stok <= 0;
                    $isLow = !$isOut && $product->isLowStock();
                @endphp
                <tr class="transition-colors {{ $isOut ? 'bg-rose-50/45 hover:bg-rose-50/75' : ($isLow ? 'bg-amber-50/45 hover:bg-amber-50/75' : 'hover:bg-slate-50/60') }}">
                    <td class="py-3.5 px-4 text-slate-500 relative">
                        @if($isOut)
                            <span class="absolute left-0 top-0 bottom-0 w-1.5 bg-rose-500 rounded-r" title="Stok Habis"></span>
                        @elseif($isLow)
                            <span class="absolute left-0 top-0 bottom-0 w-1.5 bg-amber-500 rounded-r" title="Stok Menipis"></span>
                        @endif
                        <span class="font-medium text-xs">{{ $products->firstItem() + $i }}</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isOut ? 'bg-rose-100 text-rose-600 ring-2 ring-rose-200' : ($isLow ? 'bg-amber-100 text-amber-700 ring-2 ring-amber-200' : 'bg-slate-100 text-slate-400') }}">
                                @if($isOut || $isLow)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('products.show', $product) }}" class="font-semibold text-slate-800 hover:text-indigo-600 transition-colors truncate">
                                        {{ $product->name }}
                                    </a>
                                    @if($isOut)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-300 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span>
                                            Stok Habis
                                        </span>
                                    @elseif($isLow)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Stok Menipis
                                        </span>
                                    @endif
                                </div>
                                @if($product->deskripsi)
                                    <p class="text-[11px] text-slate-400 truncate max-w-xs mt-0.5">{{ $product->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-500 font-mono text-xs">{{ $product->sku }}</td>
                    <td class="py-3.5 px-4 text-slate-600">
                        <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-right text-slate-600">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                    <td class="py-3.5 px-4 text-right font-semibold text-slate-800">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                    <td class="py-3.5 px-4 text-center">
                        <div class="inline-flex flex-col items-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold shadow-xs {{ $isOut ? 'bg-rose-100 text-rose-700 border border-rose-300 ring-2 ring-rose-100' : ($isLow ? 'bg-amber-100 text-amber-800 border border-amber-300 ring-2 ring-amber-100' : 'bg-emerald-100 text-emerald-700') }}">
                                @if($isOut)
                                    <svg class="w-3.5 h-3.5 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                @elseif($isLow)
                                    <svg class="w-3.5 h-3.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                                {{ $product->stok }} {{ $product->satuan }}
                            </span>
                            <span class="text-[10px] text-slate-400 mt-1 font-medium">Batas Min: {{ $product->min_stok }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('products.show', $product) }}"
                                class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors"
                                title="Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="{{ route('products.edit', $product) }}"
                                class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors"
                                title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}"
                                onsubmit="return confirmForm(this, 'Yakin hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-colors"
                                    title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-12 text-center">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <p class="text-sm font-medium text-slate-500">Tidak ada produk yang ditemukan.</p>
                        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian, kategori, atau status stok lain.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="px-4 py-3 border-t border-slate-100">{{ $products->appends(request()->query())->links() }}</div>
