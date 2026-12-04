<!-- Mobile: card list -->
<div class="md:hidden divide-y divide-slate-100">
    @forelse($discounts as $discount)
        @php
            $product = $discount->product;
            $packQty = $discount->effectiveMinQty();
            $hargaNormalUnit = (float) $product->harga_jual;
            $hargaNormal = $hargaNormalUnit * $packQty;
            $hargaBeliPack = (float) $product->harga_beli * $packQty;
            $potongan = $discount->calculatePackDiscount($hargaNormalUnit);
            $hargaPromo = $discount->discountedPackPrice($hargaNormalUnit);
            $statusKey = $discount->statusKey();
            $belowCost = $hargaPromo < $hargaBeliPack;
        @endphp
        <div class="p-4 hover:bg-slate-50/60 transition-colors space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <a href="{{ route('products.show', $product) }}" class="font-bold text-slate-800 hover:text-indigo-600 transition-colors truncate">
                            {{ $product->name }}
                        </a>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                            {{ $discount->formattedBadge() }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $packQty > 1 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ $packQty > 1 ? '1 Pack = '.$packQty.' '.$product->satuan : 'Satuan (1 '.$product->satuan.')' }}
                        </span>
                    </div>
                    <p class="font-mono text-xs text-slate-400 mt-0.5">{{ $product->sku }} · {{ $product->category?->name ?? 'Umum' }}</p>
                    @if($discount->name)
                        <p class="text-xs font-medium text-indigo-600 mt-1">{{ $discount->name }}</p>
                    @endif
                </div>

                <form method="POST" action="{{ route('product-discounts.toggle-active', $discount) }}" class="shrink-0" onsubmit="return confirmForm(this, 'Ubah status aktif diskon produk ini?')">
                    @csrf
                    @if($statusKey === 'active')
                        <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors">Aktif</button>
                    @elseif($statusKey === 'scheduled')
                        <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition-colors">Terjadwal</button>
                    @elseif($statusKey === 'expired')
                        <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-colors">Berakhir</button>
                    @else
                        <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition-colors">Nonaktif</button>
                    @endif
                </form>
            </div>

            <div class="flex items-center justify-between gap-2 bg-slate-50 rounded-xl p-2.5 text-xs">
                <div>
                    <span class="text-slate-400 line-through block">Rp {{ number_format($hargaNormal, 0, ',', '.') }}</span>
                    <span class="text-sm font-black text-emerald-600">Rp {{ number_format($hargaPromo, 0, ',', '.') }}</span>
                    <span class="text-[11px] text-rose-500 font-medium block">Hemat Rp {{ number_format($potongan, 0, ',', '.') }} / {{ $packQty > 1 ? 'pack ('.$packQty.' '.$product->satuan.')' : $product->satuan }}</span>
                    @if($belowCost)
                        <span class="text-[10px] font-bold text-amber-600 block mt-0.5">⚠ Di bawah modal (Rp {{ number_format($hargaBeliPack, 0, ',', '.') }})</span>
                    @endif
                </div>
                <div class="text-right">
                    <span class="text-[11px] text-slate-400 block">Periode</span>
                    @if($discount->start_date || $discount->end_date)
                        <span class="font-semibold text-slate-700">
                            {{ $discount->start_date ? $discount->start_date->format('d/m/Y') : 'Sekarang' }}
                            –
                            {{ $discount->end_date ? $discount->end_date->format('d/m/Y') : 'Seterusnya' }}
                        </span>
                    @else
                        <span class="font-semibold text-slate-600">Berlaku Seterusnya</span>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('product-discounts.edit', $discount) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-semibold transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Ubah
                </a>
                <form method="POST" action="{{ route('product-discounts.destroy', $discount) }}" onsubmit="return confirmForm(this, 'Hapus diskon untuk produk ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-semibold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="py-12 px-4 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-300 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <p class="text-sm font-semibold text-slate-700">Belum Ada Diskon Produk</p>
            <p class="text-xs text-slate-400 mt-1">Klik tombol "Tetapkan Diskon Produk" untuk memilih produk yang ingin didiskon.</p>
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
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Promo / Diskon</th>
                <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Harga Normal</th>
                <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Harga Promo</th>
                <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Periode</th>
                <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Status</th>
                <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($discounts as $i => $discount)
                @php
                    $product = $discount->product;
                    $packQty = $discount->effectiveMinQty();
                    $hargaNormalUnit = (float) $product->harga_jual;
                    $hargaNormal = $hargaNormalUnit * $packQty;
                    $hargaBeliPack = (float) $product->harga_beli * $packQty;
                    $potongan = $discount->calculatePackDiscount($hargaNormalUnit);
                    $hargaPromo = $discount->discountedPackPrice($hargaNormalUnit);
                    $statusKey = $discount->statusKey();
                    $belowCost = $hargaPromo < $hargaBeliPack;
                @endphp
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="py-3.5 px-4 text-slate-500">{{ $discounts->firstItem() + $i }}</td>
                    <td class="py-3.5 px-4">
                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-slate-800 hover:text-indigo-600 transition-colors block">
                            {{ $product->name }}
                        </a>
                        <span class="font-mono text-xs text-slate-400">{{ $product->sku }} · {{ $product->category?->name ?? 'Umum' }} · Rp {{ number_format($hargaNormalUnit, 0, ',', '.') }}/{{ $product->satuan }}</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                {{ $discount->formattedBadge() }}
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ $packQty > 1 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                {{ $packQty > 1 ? '1 Pack = '.$packQty.' '.$product->satuan : 'Satuan (1 '.$product->satuan.')' }}
                            </span>
                            <span class="text-xs text-slate-500">(-Rp {{ number_format($potongan, 0, ',', '.') }} / {{ $packQty > 1 ? 'pack' : $product->satuan }})</span>
                        </div>
                        @if($discount->name)
                            <p class="text-xs font-medium text-indigo-600 mt-1">{{ $discount->name }}</p>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right text-slate-400 line-through">
                        Rp {{ number_format($hargaNormal, 0, ',', '.') }}
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <span class="font-bold text-emerald-600 text-base">Rp {{ number_format($hargaPromo, 0, ',', '.') }}</span>
                        @if($belowCost)
                            <span class="block text-[10px] font-bold text-amber-600 mt-0.5" title="Harga setelah diskon lebih rendah dari harga beli modal">
                                ⚠ Modal: Rp {{ number_format($hargaBeliPack, 0, ',', '.') }}
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-center text-xs text-slate-600">
                        @if($discount->start_date || $discount->end_date)
                            <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 font-medium">
                                {{ $discount->start_date ? $discount->start_date->format('d/m/Y') : 'Sekarang' }}
                                –
                                {{ $discount->end_date ? $discount->end_date->format('d/m/Y') : 'Seterusnya' }}
                            </span>
                        @else
                            <span class="text-slate-400">Berlaku Seterusnya</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <form method="POST" action="{{ route('product-discounts.toggle-active', $discount) }}" class="inline-block" onsubmit="return confirmForm(this, 'Ubah status aktif diskon produk ini?')">
                            @csrf
                            @if($statusKey === 'active')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors" title="Klik untuk nonaktifkan">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                </button>
                            @elseif($statusKey === 'scheduled')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition-colors" title="Klik untuk nonaktifkan">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Terjadwal
                                </button>
                            @elseif($statusKey === 'expired')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-colors" title="Klik untuk ubah status">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Berakhir
                                </button>
                            @else
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition-colors" title="Klik untuk aktifkan">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Nonaktif
                                </button>
                            @endif
                        </form>
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('product-discounts.edit', $discount) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors" title="Edit Diskon">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('product-discounts.destroy', $discount) }}" onsubmit="return confirmForm(this, 'Yakin hapus diskon produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Hapus Diskon">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-12 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-300 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700">Belum Ada Diskon Produk</p>
                        <p class="text-xs text-slate-400 mt-1">Klik tombol "Tetapkan Diskon Produk" untuk menetapkan produk yang mendapatkan diskon otomatis di Kasir (POS).</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($discounts->hasPages())
    <div class="px-4 py-3 border-t border-slate-100">
        {{ $discounts->links() }}
    </div>
@endif
