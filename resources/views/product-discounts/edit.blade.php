<x-app-layout>
@section('title', 'Ubah Diskon Produk')

<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('product-discounts.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm" title="Kembali">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        </span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Ubah Diskon Produk</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui aturan potongan harga untuk {{ $productDiscount->product->name }}</p>
        </div>
    </div>
</x-slot>

@php
    $product = $productDiscount->product;
@endphp

<div class="max-w-2xl"
     x-data="{
        type: '{{ old('type', $productDiscount->type) }}',
        value: '{{ old('value', (float) $productDiscount->value) }}',
        minQty: '{{ old('min_qty', $productDiscount->effectiveMinQty()) }}',
        hargaJual: {{ (float) $product->harga_jual }},
        hargaBeli: {{ (float) $product->harga_beli }},
        get packQty() {
            return Math.max(1, Number(this.minQty || 1));
        },
        get packGross() {
            return this.hargaJual * this.packQty;
        },
        get packModal() {
            return this.hargaBeli * this.packQty;
        },
        get potongan() {
            const v = Number(this.value || 0);
            if (v <= 0) return 0;
            if (this.type === 'percent') {
                return Math.round(this.packGross * Math.min(100, Math.max(0, v)) / 100);
            }
            return Math.min(this.packGross, Math.max(0, v));
        },
        get hargaPromo() {
            return Math.max(0, this.packGross - this.potongan);
        },
        formatRp(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        }
     }">

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
        <!-- Info Produk -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm font-bold text-slate-800">{{ $product->name }}</p>
                <p class="text-xs font-mono text-slate-400 mt-0.5">{{ $product->sku }} · {{ $product->category?->name ?? 'Umum' }} · Rp {{ number_format($product->harga_jual, 0, ',', '.') }}/{{ $product->satuan }}</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <div>
                    <span class="text-slate-400 block" x-text="'Modal (' + packQty + ' {{ $product->satuan }})'"></span>
                    <span class="font-semibold text-slate-700" x-text="formatRp(packModal)"></span>
                </div>
                <div>
                    <span class="text-slate-400 block" x-text="'Normal (' + packQty + ' {{ $product->satuan }})'"></span>
                    <span class="font-bold text-slate-800" x-text="formatRp(packGross)"></span>
                </div>
                <div>
                    <span class="text-emerald-600 block" x-text="packQty > 1 ? 'Harga 1 Pack' : 'Harga Promo'"></span>
                    <span class="font-black text-emerald-600 text-sm" x-text="formatRp(hargaPromo)"></span>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('product-discounts.update', $productDiscount) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Promo / Paket (Opsional)</label>
                <input type="text" name="name" value="{{ old('name', $productDiscount->name) }}" placeholder="Contoh: Paket 1 Pack" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi 1 Pack / Paket (Min. Qty) <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="number" name="min_qty" x-model="minQty" min="1" step="1" required
                        class="w-full pl-3.5 pr-20 py-2.5 rounded-xl border-slate-200 text-sm font-bold text-slate-800 focus:border-indigo-500 focus:ring-indigo-200">
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">{{ $product->satuan }} / pack</span>
                </div>
                <div class="flex flex-wrap gap-1.5 mt-2">
                    @foreach([1 => '1 (Satuan)', 5 => '5 '.$product->satuan, 6 => '6 (½ Lusin)', 10 => '10 '.$product->satuan, 12 => '12 (1 Lusin)', 24 => '24 (1 Dus)'] as $qtyPreset => $qtyLabel)
                        <button type="button" @click="minQty = '{{ $qtyPreset }}'"
                            :class="Number(minQty) === {{ $qtyPreset }} ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50 border-slate-200 hover:border-indigo-300 text-slate-700 hover:text-indigo-700'"
                            class="px-2.5 py-1 rounded-lg border text-xs font-semibold transition-colors">
                            {{ $qtyLabel }}
                        </button>
                    @endforeach
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">Ketat: diskon baru aktif setiap pembelian kelipatan <strong x-text="packQty"></strong> {{ $product->satuan }}.</p>
                @error('min_qty') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tipe Potongan per Pack <span class="text-rose-500">*</span></label>
                <input type="hidden" name="type" :value="type">
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="type = 'percent'; if (Number(value) > 100) value = 100"
                        :class="type === 'percent' ? 'bg-indigo-600 text-white border-indigo-600 shadow-md shadow-indigo-500/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                        class="py-2.5 px-3 rounded-xl border text-xs font-bold transition-all">
                        Persentase (%)
                    </button>
                    <button type="button" @click="type = 'nominal'"
                        :class="type === 'nominal' ? 'bg-indigo-600 text-white border-indigo-600 shadow-md shadow-indigo-500/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                        class="py-2.5 px-3 rounded-xl border text-xs font-bold transition-all">
                        Nominal (Rp / Pack)
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Diskon per 1 Pack <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400" x-text="type === 'percent' ? '%' : 'Rp'"></span>
                    <input type="number" name="value" x-model="value" step="any" min="0.01" :max="type === 'percent' ? 100 : null" required
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border-slate-200 text-base font-bold text-slate-800 focus:border-indigo-500 focus:ring-indigo-200">
                </div>
                <p class="text-xs text-slate-500 mt-1">Potongan: <strong class="text-rose-600" x-text="'-' + formatRp(potongan)"></strong> per <span x-text="packQty"></span> {{ $product->satuan }}</p>
                @error('value') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div x-show="hargaPromo < packModal" x-cloak class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                <span>Perhatian: Harga promo 1 pack (<strong x-text="formatRp(hargaPromo)"></strong>) lebih rendah dari total harga modal (<strong x-text="formatRp(packModal)"></strong>).</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai (Opsional)</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $productDiscount->start_date?->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $productDiscount->end_date?->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                    @error('end_date') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $productDiscount->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                <div>
                    <span class="text-xs font-bold text-slate-800 block">Status Aktif</span>
                    <span class="text-[11px] text-slate-500">Centang untuk memberlakukan diskon ini di Kasir.</span>
                </div>
            </label>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('product-discounts.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all">Perbarui Diskon</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
