<div>
    {{-- Notification: Sukses Transaksi Modal --}}
    @if(session()->has('pos-success'))
    <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 4000)" @keydown.escape.window="open = false" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden text-center transform transition-all animate-in fade-in zoom-in-95 duration-200">
            <div class="p-6">
                <div class="mx-auto w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-1">Pembayaran Berhasil!</h3>
                <p class="text-sm text-slate-500 leading-relaxed">{{ session('pos-success') }}</p>

                @if($lastSaleId)
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-center gap-2">
                    <a href="{{ route('sales.receipt', $lastSaleId) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-xl text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak Struk
                    </a>
                </div>
                @endif
            </div>
            <div class="px-6 pb-6">
                <button type="button" @click="open = false" class="w-full py-2.5 rounded-xl font-bold text-white shadow-lg bg-emerald-600 shadow-emerald-500/30 hover:bg-emerald-700 transition-all active:scale-[0.98]">
                    Selesai / Transaksi Baru
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Error Banner --}}
    @if(session()->has('pos-error'))
    <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 p-4 flex items-center justify-between shadow-sm animate-in fade-in duration-200">
        <div class="flex items-center gap-2.5 text-rose-700 text-sm font-medium">
            <svg class="w-5 h-5 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            <span>{{ session('pos-error') }}</span>
        </div>
        <button type="button" wire:click="$forget('pos-error')" class="text-rose-400 hover:text-rose-600 p-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

    {{-- ===================== POS Terminal Main Grid ===================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:h-[calc(100vh-8.5rem)]">

        {{-- KOLOM KIRI: KATALOG PRODUK & SEARCH (7 COLUMNS) --}}
        <div class="lg:col-span-7 flex flex-col bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            
            {{-- Header: Pencarian Produk & Filter Kategori --}}
            <div class="p-4 border-b border-slate-100 bg-slate-50/60 space-y-3">
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input wire:model.live.debounce.300ms="search" wire:keydown.enter="addBySearchEnter" type="text" placeholder="Ketik nama produk atau SKU..." class="w-full pl-10 pr-8 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400">
                    @if($search)
                    <button type="button" wire:click="$set('search', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    @endif
                </div>

                {{-- Filter Kategori Pills (Horizontal Scroll) --}}
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-1 text-xs">
                    <button type="button" wire:click="selectCategory(null)" class="px-3 py-1.5 rounded-xl font-semibold transition-all shrink-0 {{ is_null($selectedCategoryId) ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-300' }}">
                        Semua Produk
                    </button>
                    @foreach($categories as $cat)
                    <button type="button" wire:click="selectCategory({{ $cat->id }})" class="px-3 py-1.5 rounded-xl font-semibold transition-all shrink-0 {{ $selectedCategoryId === $cat->id ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-300' }}">
                        {{ $cat->name }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Grid Kartu Produk --}}
            <div class="flex-1 overflow-y-auto p-4 max-h-[50vh] lg:max-h-none">
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-3 gap-3">
                    @forelse($products as $product)
                    @php
                        $promo = $product->activeDiscount;
                        $hargaNormal = (float) $product->harga_jual;
                        $hargaPromo = $promo ? $promo->discountedUnitPrice($hargaNormal) : $hargaNormal;
                    @endphp
                    <button type="button" wire:click="addToCart({{ $product->id }})" class="group text-left p-3.5 bg-white rounded-2xl border {{ $promo ? 'border-rose-200 hover:border-rose-400' : 'border-slate-100 hover:border-indigo-400' }} hover:shadow-md transition-all flex flex-col justify-between active:scale-[0.98] relative overflow-hidden">
                        {{-- Top: Kategori & Stok Badge --}}
                        <div class="flex items-center justify-between gap-1 w-full mb-2">
                            <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate max-w-[100px]">
                                {{ $product->category?->name ?: 'Umum' }}
                            </span>
                            <div class="flex items-center gap-1 shrink-0">
                                @if($promo)
                                <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded-full bg-rose-500 text-white shadow-xs">
                                    {{ $promo->effectiveMinQty() > 1 ? 'Paket '.$promo->effectiveMinQty().' · ' : '' }}{{ $promo->formattedBadge() }}
                                </span>
                                @endif
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $product->stok <= $product->min_stok ? 'bg-amber-100 text-amber-700' : 'bg-emerald-50 text-emerald-700 border border-emerald-100' }}">
                                    Stok: {{ $product->stok }}
                                </span>
                            </div>
                        </div>

                        {{-- Middle: Nama Produk --}}
                        <div class="mb-3">
                            <h4 class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 line-clamp-2 leading-snug transition-colors">
                                {{ $product->name }}
                            </h4>
                            <p class="text-[11px] font-mono text-slate-400 mt-1">{{ $product->sku }}</p>
                        </div>

                        {{-- Bottom: Harga & Action Icon --}}
                        <div class="pt-2 border-t border-slate-50 flex items-center justify-between w-full">
                            <div>
                                @if($promo && $promo->effectiveMinQty() <= 1)
                                    <span class="text-[11px] text-slate-400 line-through block -mb-0.5 font-normal">Rp {{ number_format($hargaNormal, 0, ',', '.') }}</span>
                                    <span class="text-sm font-black text-rose-600">Rp {{ number_format($hargaPromo, 0, ',', '.') }}</span>
                                @elseif($promo)
                                    <span class="text-sm font-black text-indigo-600 block -mb-0.5">Rp {{ number_format($hargaNormal, 0, ',', '.') }} <span class="text-[10px] font-normal text-slate-400">/{{ $product->satuan }}</span></span>
                                    <span class="text-[10px] font-bold text-rose-600">1 Pack ({{ $promo->effectiveMinQty() }}): Rp {{ number_format($promo->discountedPackPrice($hargaNormal), 0, ',', '.') }}</span>
                                @else
                                    <span class="text-xs text-slate-400 block -mb-0.5 font-normal">Harga</span>
                                    <span class="text-sm font-black text-indigo-600">Rp {{ number_format($hargaNormal, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v12m6-6H6"/></svg>
                            </div>
                        </div>
                    </button>
                    @empty
                    <div class="col-span-full py-16 text-center">
                        <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-300 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <p class="text-base font-semibold text-slate-700">Produk Tidak Ditemukan</p>
                        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: KERANJANG BELANJA & PEMBAYARAN (5 COLUMNS) --}}
        <div class="lg:col-span-5 flex flex-col bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            
            {{-- Header Keranjang --}}
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Keranjang Belanja</h3>
                        <p class="text-[11px] text-slate-400">{{ count($cart) }} macam produk</p>
                    </div>
                </div>

                @if(count($cart) > 0)
                <button type="button" wire:click="clearCart" class="text-xs font-semibold text-rose-500 hover:text-rose-700 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Kosongkan
                </button>
                @endif
            </div>

            {{-- Daftar Item Keranjang --}}
            <div class="flex-1 overflow-y-auto divide-y divide-slate-100 max-h-[35vh] lg:max-h-none">
                @forelse($cart as $key => $item)
                @php
                    $minQtyPromo = max(1, (int) ($item['promo_min_qty'] ?? 1));
                    $packs = intdiv((int) $item['qty'], $minQtyPromo);
                    $loose = (int) $item['qty'] % $minQtyPromo;
                    $nextPackQty = ($packs + 1) * $minQtyPromo;
                    $isPromoLocked = ! empty($item['promo_type']) && $item['qty'] < $minQtyPromo;
                    $satuanLabel = $item['satuan'] ?? 'pcs';
                @endphp
                <div class="p-3.5 hover:bg-slate-50/50 transition-colors" wire:key="{{ $key }}"
                     x-data="{
                        editDiskon: false,
                        mode: '{{ ($item['diskon_type'] ?? 'nominal') === 'persen' ? 'percent' : 'nominal' }}',
                        val: {{ ($item['diskon_type'] ?? 'nominal') === 'persen' ? ($item['diskon_persen'] ?? 0) : ($item['diskon'] > 0 ? (int)$item['diskon'] : 0) }},
                        apply() {
                            $wire.updateItemDiskon('{{ $key }}', Number(this.val || 0), this.mode);
                            this.editDiskon = false;
                        },
                        applyPercent(pct) {
                            this.mode = 'percent';
                            this.val = pct;
                            $wire.updateItemDiskon('{{ $key }}', pct, 'percent');
                            this.editDiskon = false;
                        },
                        applyNominal(nom) {
                            this.mode = 'nominal';
                            this.val = nom;
                            $wire.updateItemDiskon('{{ $key }}', nom, 'nominal');
                            this.editDiskon = false;
                        },
                        clear() {
                            this.val = 0;
                            $wire.updateItemDiskon('{{ $key }}', 0, 'nominal');
                            this.editDiskon = false;
                        }
                     }"
                     x-effect="if (!editDiskon) { mode = '{{ ($item['diskon_type'] ?? 'nominal') === 'persen' ? 'percent' : 'nominal' }}'; val = {{ ($item['diskon_type'] ?? 'nominal') === 'persen' ? ($item['diskon_persen'] ?? 0) : ($item['diskon'] > 0 ? (int)$item['diskon'] : 0) }}; }">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div class="min-w-0 flex-1">
                            <h5 class="text-sm font-bold text-slate-800 truncate leading-snug">{{ $item['name'] }}</h5>
                            <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                <span class="text-xs text-slate-400">@ Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                                @if($isPromoLocked)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-semibold" title="Diskon baru terbuka saat mencapai batas 1 pack">
                                        <svg class="w-3 h-3 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        <span>1 Pack = {{ $minQtyPromo }} {{ $satuanLabel }} (kurang {{ $minQtyPromo - $item['qty'] }} lagi)</span>
                                    </span>
                                @elseif($item['diskon'] > 0 && ! empty($item['promo_type']) && empty($item['promo_override']))
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 text-[11px] font-bold" title="Diskon otomatis per pack ({{ $minQtyPromo }} {{ $satuanLabel }}/pack)">
                                        <svg class="w-3 h-3 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        @if($minQtyPromo > 1)
                                            <span class="text-rose-700">{{ $item['promo_name'] ?: 'Diskon' }} ({{ $packs }} Pack):</span>
                                        @elseif(!empty($item['promo_name']))
                                            <span class="text-rose-700">{{ $item['promo_name'] }}:</span>
                                        @endif
                                        <span>-Rp {{ number_format($item['diskon'], 0, ',', '.') }}</span>
                                        @if($minQtyPromo > 1 && $loose > 0)
                                            <span class="text-rose-400 font-normal">(+{{ $loose }} {{ $satuanLabel }} normal)</span>
                                        @elseif(($item['promo_type'] ?? '') === 'percent' && ($item['promo_value'] ?? 0) > 0)
                                            <span class="text-rose-400 font-normal">({{ rtrim(rtrim(number_format((float) $item['promo_value'], 2, '.', ''), '0'), '.') }}%)</span>
                                        @elseif(($item['promo_type'] ?? '') === 'nominal' && ($item['promo_value'] ?? 0) > 0 && $item['qty'] > 1 && $minQtyPromo === 1)
                                            <span class="text-rose-400 font-normal">(Rp {{ number_format((float) $item['promo_value'], 0, ',', '.') }}/{{ $satuanLabel }})</span>
                                        @endif
                                    </span>
                                @elseif($item['diskon'] > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-rose-50 text-rose-600 border border-rose-200 text-[11px] font-bold">
                                        <button type="button" @click="editDiskon = !editDiskon" class="hover:underline flex items-center gap-1" title="Klik untuk mengubah diskon item">
                                            <svg class="w-3 h-3 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                            <span>-Rp {{ number_format($item['diskon'], 0, ',', '.') }}</span>
                                            @if(($item['diskon_type'] ?? 'nominal') === 'persen' && ($item['diskon_persen'] ?? 0) > 0)
                                                <span class="text-rose-400 font-normal">({{ $item['diskon_persen'] }}%)</span>
                                            @endif
                                        </button>
                                        <button type="button" wire:click="updateItemDiskon('{{ $key }}', 0)" title="Hapus diskon" class="ml-0.5 text-rose-400 hover:text-rose-800 font-black text-xs leading-none">×</button>
                                    </span>
                                @else
                                    <button type="button" @click="editDiskon = !editDiskon; mode = 'nominal'; val = ''" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-indigo-600 hover:text-indigo-800 bg-indigo-50/70 hover:bg-indigo-100 border border-indigo-100/80 text-[11px] font-semibold transition-colors" title="Tambah diskon barang">
                                        <svg class="w-3 h-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        <span>+ Diskon</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                        <button type="button" wire:click="removeItem('{{ $key }}')" class="p-1 rounded-lg text-slate-300 hover:text-rose-600 hover:bg-rose-50 transition-colors shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Inline Editor Diskon Item --}}
                    @if(!$isPromoLocked)
                    <div x-show="editDiskon" x-cloak x-transition class="mb-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                Diskon Barang
                            </span>
                            <div class="flex rounded-lg border border-slate-200 bg-white p-0.5 shrink-0">
                                <button type="button" @click="mode = 'nominal'" :class="mode === 'nominal' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-800'" class="px-2 py-0.5 rounded-md text-[11px] font-bold transition-colors">Rp</button>
                                <button type="button" @click="mode = 'percent'" :class="mode === 'percent' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-800'" class="px-2 py-0.5 rounded-md text-[11px] font-bold transition-colors">%</button>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <div class="relative flex-1">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400" x-text="mode === 'nominal' ? 'Rp' : '%'"></span>
                                <input type="number" x-model="val" @keydown.enter.prevent="apply()" min="0" :max="mode === 'percent' ? 100 : {{ $item['qty'] * $item['harga'] }}" :placeholder="mode === 'nominal' ? 'Nominal (Rp)...' : 'Persen (%)...'" class="w-full min-w-0 pl-8 pr-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <button type="button" @click="apply()" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-colors shrink-0 shadow-sm">Terapkan</button>
                            <button type="button" @click="editDiskon = false" class="px-2.5 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold transition-colors shrink-0">Batal</button>
                        </div>

                        <div class="flex items-center justify-between flex-wrap gap-1 pt-0.5">
                            <template x-if="mode === 'percent'">
                                <div class="flex flex-wrap items-center gap-1">
                                    @foreach([5, 10, 15, 20, 50] as $pct)
                                    <button type="button" @click="applyPercent({{ $pct }})" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-400 hover:text-indigo-600 text-[10px] font-bold text-slate-700 transition-colors">{{ $pct }}%</button>
                                    @endforeach
                                </div>
                            </template>
                            <template x-if="mode === 'nominal'">
                                <div class="flex flex-wrap items-center gap-1">
                                    <button type="button" @click="applyNominal(1000)" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-400 hover:text-indigo-600 text-[10px] font-bold text-slate-700 transition-colors">1k</button>
                                    <button type="button" @click="applyNominal(2000)" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-400 hover:text-indigo-600 text-[10px] font-bold text-slate-700 transition-colors">2k</button>
                                    <button type="button" @click="applyNominal(5000)" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-400 hover:text-indigo-600 text-[10px] font-bold text-slate-700 transition-colors">5k</button>
                                    <button type="button" @click="applyNominal(10000)" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-400 hover:text-indigo-600 text-[10px] font-bold text-slate-700 transition-colors">10k</button>
                                    <button type="button" @click="applyNominal(20000)" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-400 hover:text-indigo-600 text-[10px] font-bold text-slate-700 transition-colors">20k</button>
                                </div>
                            </template>
                            @if($item['diskon'] > 0)
                            <button type="button" @click="clear()" class="text-[10px] font-bold text-rose-600 hover:text-rose-700 px-2 py-0.5 rounded-md bg-rose-50 hover:bg-rose-100 transition-colors ml-auto">Hapus Diskon</button>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Stepper Kuantitas & Subtotal Item --}}
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <div class="inline-flex items-center border border-slate-200 rounded-xl overflow-hidden bg-white shadow-sm">
                                <button type="button" wire:click="updateQty('{{ $key }}', {{ max(0, $item['qty'] - 1) }})" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 active:bg-slate-200 font-bold text-sm transition-colors" title="Kurangi jumlah">−</button>
                                <input type="number"
                                       wire:change="updateQty('{{ $key }}', $event.target.value)"
                                       value="{{ $item['qty'] }}"
                                       x-effect="$el.value = {{ (int) $item['qty'] }}"
                                       min="1"
                                       max="{{ $item['stok'] }}"
                                       class="w-12 px-1 py-1 text-center text-xs font-bold text-slate-800 bg-white border-0 border-x border-slate-200 focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:m-0 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" wire:click="updateQty('{{ $key }}', {{ $item['qty'] + 1 }})" {{ $item['qty'] >= $item['stok'] ? 'disabled' : '' }} class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 active:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed font-bold text-sm transition-colors" title="Tambah jumlah">+</button>
                            </div>
                            @if(!empty($item['promo_type']) && $minQtyPromo > 1 && $item['stok'] >= $nextPackQty)
                                <button type="button"
                                        wire:click="updateQty('{{ $key }}', {{ $nextPackQty }})"
                                        class="px-2 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-[11px] font-bold transition-colors"
                                        title="Langsung sesuaikan ke kelipatan pack berikutnya ({{ $nextPackQty }} {{ $satuanLabel }})">
                                    {{ $packs === 0 ? 'Pas 1 Pack ('.$minQtyPromo.')' : '+1 Pack ('.$nextPackQty.')' }}
                                </button>
                            @endif
                        </div>
                        <div class="text-right shrink-0">
                            @if($item['diskon'] > 0)
                                <span class="text-[11px] text-slate-400 line-through block leading-none">Rp {{ number_format($item['qty'] * $item['harga'], 0, ',', '.') }}</span>
                            @endif
                            <span class="text-sm font-bold text-slate-800">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center h-full py-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-300 mb-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">Keranjang Masih Kosong</p>
                    <p class="text-xs text-slate-400 mt-0.5">Pilih produk di katalog atau gunakan pencarian untuk menambahkan.</p>
                </div>
                @endforelse
            </div>

            {{-- Checkout & Pembayaran (Sticky Footer) --}}
            @if(count($cart) > 0)
            <div class="border-t border-slate-200 p-4 bg-slate-50/80 space-y-3">
                {{-- Diskon & Kalkulasi Total --}}
                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between text-slate-500">
                        <span>Subtotal</span>
                        <span class="font-semibold text-slate-700">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if($this->totalItemDiskon > 0)
                    <div class="flex items-center justify-between text-rose-600">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            Total Diskon Produk
                        </span>
                        <span class="font-bold">-Rp {{ number_format($this->totalItemDiskon, 0, ',', '.') }}</span>
                    </div>
                    @endif

                    {{-- Form Diskon Faktur --}}
                    <div class="flex items-center justify-between gap-2 py-1">
                        <span class="text-slate-500">Diskon Transaksi</span>
                        <div class="flex items-center gap-1.5">
                            <div class="relative w-24">
                                <input type="number" wire:model.live="diskon" min="0" placeholder="0" class="w-full text-right py-1 pl-6 pr-2 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500 [appearance:textfield] [&::-webkit-outer-spin-button]:m-0 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-[10px] text-slate-400">Rp</span>
                            </div>
                            <div class="relative w-16">
                                <input type="number" wire:model.live="diskonPersen" min="0" max="100" placeholder="0" class="w-full text-right py-1 pl-2 pr-5 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500 [appearance:textfield] [&::-webkit-outer-spin-button]:m-0 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none">
                                <span class="absolute right-2 top-1/2 -translate-y-1/2 text-[10px] text-slate-400">%</span>
                            </div>
                        </div>
                    </div>

                    {{-- Grand Total High-Contrast --}}
                    <div class="pt-2 border-t border-slate-200 flex items-baseline justify-between">
                        <span class="text-sm font-bold text-slate-800">Total Bayar</span>
                        <span class="text-2xl font-black text-indigo-700">Rp {{ number_format($this->grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                @php
                    $bayarAmount = is_numeric($this->bayar) ? max(0, (float) $this->bayar) : 0.0;
                    $sisaBonPreview = max(0, $this->grandTotal - $bayarAmount);
                    $canSubmit = $this->paymentMethod === 'bon'
                        ? ! empty($this->customerId)
                        : ($bayarAmount >= $this->grandTotal);
                @endphp

                {{-- Pilihan Metode Pembayaran --}}
                <div class="grid grid-cols-3 gap-1.5 pt-1">
                    <button type="button" wire:click="setPaymentMethod('cash')" class="flex items-center justify-center gap-1.5 py-2 px-2 rounded-xl border text-xs font-bold transition-all {{ $this->paymentMethod === 'cash' ? 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-500/20' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Tunai
                    </button>
                    <button type="button" wire:click="setPaymentMethod('qris')" class="flex items-center justify-center gap-1.5 py-2 px-2 rounded-xl border text-xs font-bold transition-all {{ $this->paymentMethod === 'qris' ? 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-500/20' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 10m-1 0a1 1 0 112 0 1 1 0 01-2 0zm12 0a1 1 0 112 0 1 1 0 01-2 0zm-12 6a1 1 0 112 0 1 1 0 01-2 0zm12 0a1 1 0 112 0 1 1 0 01-2 0z"/></svg>
                        QRIS
                    </button>
                    <button type="button" wire:click="setPaymentMethod('bon')" class="flex items-center justify-center gap-1.5 py-2 px-2 rounded-xl border text-xs font-bold transition-all {{ $this->paymentMethod === 'bon' ? 'bg-amber-500 border-amber-500 text-white shadow-md shadow-amber-500/20' : 'bg-white border-slate-200 text-slate-700 hover:bg-amber-50 hover:border-amber-200' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Bon / Kasbon
                    </button>
                </div>

                {{-- Panel Pelanggan Bon & Jatuh Tempo --}}
                @if($this->paymentMethod === 'bon')
                <div class="p-2.5 rounded-xl bg-amber-50/80 border border-amber-200 space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-amber-900">Pelanggan Bon <span class="text-rose-500">*</span></span>
                        <button type="button" wire:click="$toggle('showNewCustomerForm')" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800">
                            {{ $this->showNewCustomerForm ? 'Tutup Form' : '+ Pelanggan Baru' }}
                        </button>
                    </div>

                    @if($this->showNewCustomerForm)
                    <div class="p-2.5 rounded-xl bg-white border border-amber-200 space-y-2">
                        <input type="text" wire:model="newCustomerName" placeholder="Nama pelanggan *" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500">
                        @error('newCustomerName') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                        <div class="grid grid-cols-2 gap-1.5">
                            <input type="text" wire:model="newCustomerPhone" placeholder="No. HP / WA" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500">
                            <input type="text" wire:model="newCustomerAddress" placeholder="Alamat (opsional)" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500">
                        </div>
                        <button type="button" wire:click="createQuickCustomer" class="w-full py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-colors">
                            Simpan Pelanggan & Pilih
                        </button>
                    </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <select wire:model.live="customerId" class="w-full rounded-lg border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:border-amber-500 focus:ring-amber-200">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}">{{ $cust->name }}{{ $cust->phone ? ' ('.$cust->phone.')' : '' }}</option>
                            @endforeach
                        </select>
                        <input type="date" wire:model.live="dueDate" title="Tanggal jatuh tempo (opsional)" class="w-full rounded-lg border-slate-200 bg-white text-xs text-slate-700 focus:border-amber-500 focus:ring-amber-200">
                    </div>

                    @if($this->selectedCustomer)
                        @php $custDebt = $this->selectedCustomer->activeDebt(); @endphp
                        <div class="flex items-center justify-between text-[11px] text-amber-900 pt-0.5">
                            <span>Hutang Aktif: <strong>Rp {{ number_format($custDebt, 0, ',', '.') }}</strong></span>
                            <span>
                                @if($this->selectedCustomer->credit_limit !== null)
                                    Limit: <strong>Rp {{ number_format((float) $this->selectedCustomer->credit_limit, 0, ',', '.') }}</strong>
                                @else
                                    Limit: <strong>Tanpa Batas</strong>
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
                @endif

                {{-- Input Uang Diterima / DP & Kembalian / Sisa Bon --}}
                <div class="space-y-1.5 pt-1">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-700">
                        <span>{{ $this->paymentMethod === 'bon' ? 'DP / Uang Muka (Opsional)' : 'Uang Diterima' }}</span>
                        @if($this->paymentMethod === 'cash' && $this->kembalian > 0)
                        <span class="text-emerald-600 font-bold">Kembalian: Rp {{ number_format($this->kembalian, 0, ',', '.') }}</span>
                        @elseif($this->paymentMethod === 'bon')
                        <span class="text-rose-600 font-bold">Sisa Bon: Rp {{ number_format($sisaBonPreview, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">Rp</span>
                        <input type="number" wire:model.live="bayar" min="0" placeholder="0" class="w-full pl-11 pr-3 py-2 text-base font-black text-slate-900 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 {{ $this->paymentMethod === 'qris' ? 'bg-slate-50 text-indigo-700 cursor-not-allowed' : '' }}" {{ $this->paymentMethod === 'qris' ? 'readonly' : '' }}>
                        @if($this->paymentMethod === 'qris')
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-200">NOMINAL PAS (QRIS)</span>
                        @elseif($this->paymentMethod === 'bon')
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">BON PELANGGAN</span>
                        @endif
                    </div>

                    {{-- Shortcut Nominal Uang: Hanya tampil saat metode pembayaran Tunai (Cash) --}}
                    @if($this->paymentMethod === 'cash')
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        <button type="button" wire:click="$set('bayar', {{ $this->grandTotal }})" class="px-2.5 py-1 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 rounded-lg text-xs font-bold transition-colors">
                            Uang Pas
                        </button>
                        <button type="button" wire:click="$set('bayar', 10000)" class="px-2 py-1 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-xs font-semibold transition-colors">10k</button>
                        <button type="button" wire:click="$set('bayar', 20000)" class="px-2 py-1 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-xs font-semibold transition-colors">20k</button>
                        <button type="button" wire:click="$set('bayar', 50000)" class="px-2 py-1 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-xs font-semibold transition-colors">50k</button>
                        <button type="button" wire:click="$set('bayar', 100000)" class="px-2 py-1 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-xs font-semibold transition-colors">100k</button>
                    </div>
                    @endif
                </div>

                {{-- Catatan Transaksi --}}
                <div class="pt-1">
                    <input type="text" wire:model.live.debounce.300ms="catatan" placeholder="Catatan transaksi (opsional)..." class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-indigo-500">
                </div>

                {{-- Peringatan jika Uang Kurang (Cash) --}}
                @if($this->paymentMethod !== 'bon' && $bayarAmount < $this->grandTotal && $bayarAmount > 0)
                <p class="text-[11px] font-bold text-rose-600 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    Kurang Rp {{ number_format($this->grandTotal - $bayarAmount, 0, ',', '.') }}
                </p>
                @endif

                {{-- Tombol Submit Transaksi dengan Konfirmasi --}}
                <div x-data="{ showConfirm: false }">
                    <button type="button" @click="showConfirm = true" wire:loading.attr="disabled" wire:target="processPayment" class="w-full py-3 {{ $this->paymentMethod === 'bon' ? 'bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 shadow-amber-500/30' : 'bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 shadow-emerald-600/30' }} text-white rounded-xl font-bold shadow-lg transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed active:scale-[0.99]" {{ ! $canSubmit ? 'disabled' : '' }}>
                        <svg wire:loading.remove wire:target="processPayment" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <svg wire:loading wire:target="processPayment" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                        <span wire:loading.remove wire:target="processPayment">{{ $this->paymentMethod === 'bon' ? 'Simpan Transaksi Bon' : 'Proses Pembayaran' }}</span>
                        <span wire:loading wire:target="processPayment">Memproses...</span>
                    </button>

                    {{-- Modal Konfirmasi Bayar --}}
                    <div x-show="showConfirm" x-cloak x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4" @keydown.escape.window="showConfirm = false">
                        <div @click="showConfirm = false" class="absolute inset-0"></div>
                        <div x-show="showConfirm" x-transition.scale.origin.center class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm p-6 text-center border border-slate-100">
                            <div class="mx-auto w-14 h-14 rounded-2xl {{ $this->paymentMethod === 'bon' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center mb-4">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-1">{{ $this->paymentMethod === 'bon' ? 'Konfirmasi Transaksi Bon' : 'Konfirmasi Pembayaran' }}</h3>
                            <p class="text-xs text-slate-500 mb-4">{{ $this->paymentMethod === 'bon' ? 'Pastikan data pelanggan dan nominal DP sudah sesuai.' : 'Pastikan uang yang diterima dari pelanggan sudah dihitung dengan benar.' }}</p>

                            <div class="bg-slate-50 rounded-2xl p-3 mb-5 space-y-1.5 text-xs">
                                @if($this->paymentMethod === 'bon' && $this->selectedCustomer)
                                <div class="flex justify-between text-slate-500">
                                    <span>Pelanggan:</span>
                                    <span class="font-bold text-slate-800">{{ $this->selectedCustomer->name }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between text-slate-500">
                                    <span>Total Tagihan:</span>
                                    <span class="font-bold text-slate-800">Rp {{ number_format($this->grandTotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-slate-500">
                                    <span>{{ $this->paymentMethod === 'bon' ? 'DP / Uang Muka:' : 'Uang Diterima:' }}</span>
                                    <span class="font-bold text-slate-800">Rp {{ number_format($bayarAmount, 0, ',', '.') }}</span>
                                </div>
                                @if($this->paymentMethod === 'bon')
                                <div class="flex justify-between text-rose-600 font-bold border-t border-slate-200 pt-1">
                                    <span>Sisa Bon:</span>
                                    <span>Rp {{ number_format($sisaBonPreview, 0, ',', '.') }}</span>
                                </div>
                                @else
                                <div class="flex justify-between text-emerald-600 font-bold border-t border-slate-200 pt-1">
                                    <span>Kembalian:</span>
                                    <span>Rp {{ number_format($this->kembalian, 0, ',', '.') }}</span>
                                </div>
                                @endif
                            </div>

                            <div class="flex gap-2.5">
                                <button type="button" @click="showConfirm = false" class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                                    Batal
                                </button>
                                <button type="button" wire:click="processPayment" @click="showConfirm = false" class="flex-1 py-2.5 rounded-xl {{ $this->paymentMethod === 'bon' ? 'bg-amber-500 hover:bg-amber-600 shadow-amber-500/30' : 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/30' }} text-white text-xs font-bold shadow-md transition-all">
                                    Ya, Selesaikan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>