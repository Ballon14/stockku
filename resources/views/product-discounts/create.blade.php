<x-app-layout>
@section('title', 'Tetapkan Diskon Produk')

<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('product-discounts.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm" title="Kembali">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        </span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Tetapkan Diskon Produk</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pilih satu atau beberapa produk sekaligus untuk diberikan diskon otomatis di Kasir (POS).</p>
        </div>
    </div>
</x-slot>

@php
    $initialSelected = collect(old('product_ids', $preselectedProductId ? [$preselectedProductId] : []))
        ->map(fn ($id) => (string) $id)
        ->values();

    $productsMeta = $products->mapWithKeys(fn ($p) => [
        (string) $p->id => [
            'id' => (string) $p->id,
            'name' => $p->name,
            'harga_jual' => (float) $p->harga_jual,
            'harga_beli' => (float) $p->harga_beli,
            'category_id' => (string) $p->category_id,
            'search' => strtolower($p->name.' '.$p->sku.' '.($p->category?->name ?? '')),
        ],
    ]);
@endphp

<form method="POST" action="{{ route('product-discounts.store') }}"
      x-data="{
          search: '',
          categoryId: '',
          selectedIds: @js($initialSelected),
          type: '{{ old('type', 'percent') }}',
          value: '{{ old('value', '') }}',
          minQty: '{{ old('min_qty', 1) }}',
          productsMeta: @js($productsMeta),
          matchesFilter(id) {
              const meta = this.productsMeta[id];
              if (!meta) return false;
              if (this.categoryId && meta.category_id !== String(this.categoryId)) return false;
              if (this.search.trim() !== '' && !meta.search.includes(this.search.toLowerCase().trim())) return false;
              return true;
          },
          selectVisible() {
              Object.keys(this.productsMeta).forEach(id => {
                  if (this.matchesFilter(id) && !this.selectedIds.includes(id)) {
                      this.selectedIds.push(id);
                  }
              });
          },
          clearSelected() {
              this.selectedIds = [];
          },
          previewPackNormal(hargaJual) {
              const q = Math.max(1, Number(this.minQty || 1));
              return hargaJual * q;
          },
          previewPackPromo(hargaJual) {
              const q = Math.max(1, Number(this.minQty || 1));
              const packGross = hargaJual * q;
              const v = Number(this.value || 0);
              if (v <= 0) return packGross;
              if (this.type === 'percent') {
                  const pct = Math.min(100, Math.max(0, v));
                  return Math.max(0, packGross - Math.round(packGross * pct / 100));
              }
              return Math.max(0, packGross - Math.min(packGross, v));
          },
          get belowCostCount() {
              const v = Number(this.value || 0);
              const q = Math.max(1, Number(this.minQty || 1));
              if (v <= 0) return 0;
              return this.selectedIds.filter(id => {
                  const m = this.productsMeta[id];
                  return m && this.previewPackPromo(m.harga_jual) < (m.harga_beli * q);
              }).length;
          },
          formatRp(num) {
              return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
          }
      }">
    @csrf

    @if($errors->any())
        <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
            <p class="text-sm font-bold mb-1">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- KOLOM KIRI: PILIH PRODUK (7 COLS) -->
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/60 space-y-3">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">1. Pilih Produk</h3>
                        <p class="text-xs text-slate-500">Centang produk yang akan diberikan aturan diskon.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">
                        <span x-text="selectedIds.length"></span> produk dipilih
                    </span>
                </div>

                <div class="flex flex-wrap gap-2">
                    <div class="flex-1 min-w-[200px] relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" x-model="search" placeholder="Cari nama produk atau SKU..." class="w-full pl-9 pr-8 py-2 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                        <button type="button" x-show="search.length > 0" @click="search = ''" x-cloak class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <select x-model="categoryId" class="rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <button type="button" @click="selectVisible()" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 hover:text-indigo-600 text-xs font-semibold text-slate-700 transition-colors">
                        Pilih Semua Tampak
                    </button>
                    <button type="button" x-show="selectedIds.length > 0" @click="clearSelected()" x-cloak class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 hover:bg-rose-100 text-xs font-semibold text-rose-600 transition-colors">
                        Kosongkan Pilihan
                    </button>
                </div>
            </div>

            <div class="divide-y divide-slate-100 max-h-[540px] overflow-y-auto">
                @forelse($products as $product)
                    <label x-show="matchesFilter('{{ $product->id }}')"
                           class="flex items-center gap-3 p-3.5 cursor-pointer transition-colors hover:bg-indigo-50/40"
                           :class="selectedIds.includes('{{ $product->id }}') ? 'bg-indigo-50/60' : ''">
                        <input type="checkbox"
                               name="product_ids[]"
                               value="{{ $product->id }}"
                               x-model="selectedIds"
                               class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500 shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-semibold text-slate-800 truncate">{{ $product->name }}</span>
                                @if($product->discount)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200" title="Sudah memiliki aturan diskon, akan diperbarui jika dipilih">
                                        Saat ini: {{ $product->discount->formattedBadge() }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs font-mono text-slate-400 mt-0.5">
                                {{ $product->sku }} · {{ $product->category?->name ?? 'Umum' }} · Stok: {{ $product->stok }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[11px] text-slate-400 block" x-text="Number(minQty || 1) > 1 ? 'Harga 1 Pack (' + Number(minQty || 1) + ' {{ $product->satuan }})' : 'Harga Jual'"></span>
                            <span class="text-sm font-bold text-slate-800" x-show="!selectedIds.includes('{{ $product->id }}') || Number(value || 0) <= 0" x-text="formatRp(previewPackNormal({{ (float) $product->harga_jual }}))">
                                Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                            </span>
                            <div x-show="selectedIds.includes('{{ $product->id }}') && Number(value || 0) > 0" x-cloak>
                                <span class="text-[11px] text-slate-400 line-through block" x-text="formatRp(previewPackNormal({{ (float) $product->harga_jual }}))"></span>
                                <span class="text-sm font-black text-emerald-600" x-text="formatRp(previewPackPromo({{ (float) $product->harga_jual }}))"></span>
                            </div>
                        </div>
                    </label>
                @empty
                    <div class="py-12 text-center text-sm text-slate-400">Belum ada produk aktif.</div>
                @endforelse
            </div>
        </div>

        <!-- KOLOM KANAN: PENGATURAN DISKON (5 COLS) -->
        <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4">
            <div>
                <h3 class="text-base font-bold text-slate-800">2. Pengaturan Diskon Paket / Pack</h3>
                <p class="text-xs text-slate-500">Produk dijual satuan (pcs), lalu diskon otomatis aktif setiap kelipatan 1 pack/paket terpenuhi.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Promo / Paket (Opsional)</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Paket 1 Pack / Harga 1 Dus" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    Isi 1 Pack / Paket (Min. Qty) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="number" name="min_qty" x-model="minQty" min="1" step="1" required placeholder="1"
                        class="w-full pl-3.5 pr-16 py-2.5 rounded-xl border-slate-200 text-sm font-bold text-slate-800 focus:border-indigo-500 focus:ring-indigo-200">
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">pcs / pack</span>
                </div>
                <div class="flex flex-wrap gap-1.5 mt-2">
                    @foreach([1 => '1 (Satuan)', 5 => '5 pcs', 6 => '6 (½ Lusin)', 10 => '10 pcs', 12 => '12 (1 Lusin)', 24 => '24 (1 Dus)'] as $qtyPreset => $qtyLabel)
                        <button type="button" @click="minQty = '{{ $qtyPreset }}'"
                            :class="Number(minQty) === {{ $qtyPreset }} ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50 border-slate-200 hover:border-indigo-300 text-slate-700 hover:text-indigo-700'"
                            class="px-2.5 py-1 rounded-lg border text-xs font-semibold transition-colors">
                            {{ $qtyLabel }}
                        </button>
                    @endforeach
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5">Ketat: diskon baru aktif jika jumlah beli mencapai kelipatan <strong x-text="minQty || 1"></strong> pcs. Sisa bijian di luar pack tetap harga normal.</p>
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
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    Nilai Diskon per 1 Pack <span class="text-rose-500">*</span>
                    <span class="text-slate-400 font-normal" x-text="type === 'percent' ? '(1 - 100% per pack)' : '(Potongan Rp untuk setiap 1 pack penuh)'"></span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400" x-text="type === 'percent' ? '%' : 'Rp'"></span>
                    <input type="number" name="value" x-model="value" step="any" min="0.01" :max="type === 'percent' ? 100 : null" required placeholder="0"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border-slate-200 text-base font-bold text-slate-800 focus:border-indigo-500 focus:ring-indigo-200">
                </div>
                @error('value') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror

                <div class="flex flex-wrap gap-1.5 mt-2">
                    <template x-if="type === 'percent'">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach([5, 10, 15, 20, 25, 50] as $pct)
                            <button type="button" @click="value = '{{ $pct }}'" class="px-2.5 py-1 rounded-lg bg-slate-50 hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-xs font-semibold text-slate-700 hover:text-indigo-700 transition-colors">{{ $pct }}%</button>
                            @endforeach
                        </div>
                    </template>
                    <template x-if="type === 'nominal'">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach([1000, 2000, 5000, 10000, 20000] as $nom)
                            <button type="button" @click="value = '{{ $nom }}'" class="px-2.5 py-1 rounded-lg bg-slate-50 hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-xs font-semibold text-slate-700 hover:text-indigo-700 transition-colors">Rp {{ number_format($nom, 0, ',', '.') }}</button>
                            @endforeach
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai (Opsional)</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                    @error('end_date') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <p class="text-[11px] text-slate-400 -mt-2">Kosongkan kedua tanggal jika promo berlaku terus menerus sampai dinonaktifkan.</p>

            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                <div>
                    <span class="text-xs font-bold text-slate-800 block">Aktifkan Diskon Langsung</span>
                    <span class="text-[11px] text-slate-500">Otomatis berlaku di Kasir sesuai periode yang ditentukan.</span>
                </div>
            </label>

            <div x-show="belowCostCount > 0" x-cloak class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                <span>Perhatian: <strong x-text="belowCostCount"></strong> produk terpilih memiliki harga promo di bawah harga beli modal.</span>
            </div>

            <div class="pt-2 flex gap-2.5">
                <a href="{{ route('product-discounts.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="selectedIds.length === 0"
                    class="flex-1 py-2.5 px-5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan & Terapkan (<span x-text="selectedIds.length"></span>)
                </button>
            </div>
        </div>
    </div>
</form>
</x-app-layout>
