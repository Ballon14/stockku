<x-app-layout>
@section('title', 'Tambah Produk')
<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm" title="Kembali">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Tambah Produk</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftarkan produk baru ke dalam katalog sistem inventaris</p>
        </div>
    </div>
</x-slot>
<div class="max-w-2xl"
     x-data="{
         categoryId: '{{ old('category_id', '') }}',
         sku: '{{ old('sku', '') }}',
         skuMap: @js($categorySkus ?? []),
         userEditedSku: {{ old('sku') ? 'true' : 'false' }},
         loadingSku: false,
         onCategoryChange() {
             if (!this.categoryId) {
                 return;
             }
             if (!this.userEditedSku) {
                 if (this.skuMap[this.categoryId]) {
                     this.sku = this.skuMap[this.categoryId];
                 } else {
                     this.fetchSku();
                 }
             }
         },
         fetchSku() {
             if (!this.categoryId) return;
             this.loadingSku = true;
             fetch(`{{ route('products.generate-sku') }}?category_id=${this.categoryId}`)
                 .then(res => res.json())
                 .then(data => {
                     if (data.sku) {
                         this.sku = data.sku;
                         this.skuMap[this.categoryId] = data.sku;
                     }
                 })
                 .catch(() => {})
                 .finally(() => {
                     this.loadingSku = false;
                 });
         },
         forceRegenerate() {
             this.userEditedSku = false;
             this.fetchSku();
         }
     }"
     x-init="if (categoryId && !sku) { onCategoryChange(); }">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                    @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                    <select name="category_id"
                            x-model="categoryId"
                            @change="onCategoryChange()"
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200"
                            required>
                        <option value="">Pilih Kategori...</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-sm font-medium text-slate-700">SKU <span class="text-rose-500">*</span></label>
                        <button type="button"
                                x-show="categoryId"
                                @click="forceRegenerate()"
                                :disabled="loadingSku"
                                class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1 transition-colors">
                            <svg class="w-3 h-3" :class="{ 'animate-spin': loadingSku }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Generate Ulang
                        </button>
                    </div>
                    <div class="relative">
                        <input type="text"
                               name="sku"
                               x-model="sku"
                               @input="userEditedSku = true"
                               placeholder="Pilih kategori terlebih dahulu..."
                               class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200 font-mono tracking-wide"
                               required>
                        <div x-show="loadingSku" class="absolute right-3 top-2.5">
                            <svg class="w-4 h-4 text-indigo-500 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">
                        <span x-show="!categoryId">Pilih kategori untuk generate SKU otomatis.</span>
                        <span x-show="categoryId && !userEditedSku" class="text-emerald-600 font-medium">✓ SKU otomatis terisi sesuai kategori.</span>
                        <span x-show="categoryId && userEditedSku" class="text-amber-600 font-medium">Mode kustom (klik generate ulang untuk kembali otomatis).</span>
                    </p>
                    @error('sku') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Beli <span class="text-rose-500">*</span></label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli', 0) }}" min="0" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                    @error('harga_beli') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Jual <span class="text-rose-500">*</span></label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual', 0) }}" min="0" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                    @error('harga_jual') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal <span class="text-rose-500">*</span></label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Satuan <span class="text-rose-500">*</span></label>
                    <input type="text" name="satuan" value="{{ old('satuan', 'pcs') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Minimum Stok <span class="text-rose-500">*</span></label>
                    <input type="number" name="min_stok" value="{{ old('min_stok', 5) }}" min="0" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <a href="{{ route('products.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl text-sm font-medium hover:bg-slate-200">Batal</a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all">Simpan</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
