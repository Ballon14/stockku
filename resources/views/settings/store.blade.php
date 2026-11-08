<x-app-layout>
@section('title', 'Pengaturan Toko & Struk')

<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </span>
            <div>
                <h2 class="text-2xl font-bold text-slate-800 leading-tight">Pengaturan Toko & Format Struk</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola informasi identitas toko, nomor kontak, dan tata letak cetak struk thermal kasir</p>
            </div>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('settings.database') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-all shadow-2xs">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Backup Database
            </a>
            <a href="{{ route('pos') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-xs sm:text-sm font-semibold hover:from-emerald-500 hover:to-teal-500 shadow-sm shadow-emerald-500/20 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Buka Kasir (POS)
            </a>
        </div>
    </div>
</x-slot>

<div x-data="{
    storeName: '{{ addslashes($settings['store_name']) }}',
    storeTagline: '{{ addslashes($settings['store_tagline']) }}',
    storeAddress: '{{ addslashes($settings['store_address']) }}',
    storePhone: '{{ addslashes($settings['store_phone']) }}',
    paperWidth: '{{ $settings['receipt_paper_width'] }}',
    showLogo: {{ $settings['receipt_show_logo'] ? 'true' : 'false' }},
    showNotes: {{ $settings['receipt_show_notes'] ? 'true' : 'false' }},
    receiptFooter: '{{ addslashes(str_replace(["\r\n", "\n"], '\n', $settings['receipt_footer'])) }}'
}" class="space-y-6">

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
            <div class="flex items-center gap-2 font-semibold text-sm mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                Perhatian: Terdapat kesalahan pengisian data
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Formulir Pengaturan (7 Kolom) -->
        <div class="lg:col-span-7">
            <form method="POST" action="{{ route('settings.store.update') }}" class="space-y-6">
                @csrf

                <!-- Card 1: Identitas Toko -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 space-y-5">
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </span>
                        <div>
                            <h3 class="font-bold text-slate-800 text-base">Identitas & Informasi Toko</h3>
                            <p class="text-xs text-slate-500">Nama dan kontak ini akan tercetak pada bagian kepala (header) struk</p>
                        </div>
                    </div>

                    <!-- Nama Toko -->
                    <div>
                        <label for="store_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Toko / Usaha <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="store_name" name="store_name" x-model="storeName" value="{{ old('store_name', $settings['store_name']) }}" required class="w-full rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400 font-bold" placeholder="Contoh: TOKO MAKMUR">
                    </div>

                    <!-- Slogan / Sub-header -->
                    <div>
                        <label for="store_tagline" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Slogan / Tagline Toko (Opsional)
                        </label>
                        <input type="text" id="store_tagline" name="store_tagline" x-model="storeTagline" value="{{ old('store_tagline', $settings['store_tagline']) }}" class="w-full rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400" placeholder="Contoh: Murah, Lengkap, dan Terpercaya">
                    </div>

                    <!-- Alamat Lengkap -->
                    <div>
                        <label for="store_address" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alamat Lengkap Toko <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="store_address" name="store_address" x-model="storeAddress" rows="2" required class="w-full rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400" placeholder="Alamat lengkap toko Anda">{{ old('store_address', $settings['store_address']) }}</textarea>
                    </div>

                    <!-- Nomor WhatsApp / Telepon -->
                    <div>
                        <label for="store_phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nomor Telepon / WhatsApp Toko
                        </label>
                        <input type="text" id="store_phone" name="store_phone" x-model="storePhone" value="{{ old('store_phone', $settings['store_phone']) }}" class="w-full rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400 font-mono" placeholder="Contoh: +62 821-3583-0272">
                    </div>
                </div>

                <!-- Card 2: Pengaturan Cetak Struk Kasir -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 space-y-5">
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-sm shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        </span>
                        <div>
                            <h3 class="font-bold text-slate-800 text-base">Format Printer & Struk Kasir</h3>
                            <p class="text-xs text-slate-500">Konfigurasi ukuran kertas thermal dan elemen yang dicetak</p>
                        </div>
                    </div>

                    <!-- Pilihan Lebar Kertas Thermal -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            Ukuran Kertas Thermal Printer <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all select-none" :class="paperWidth === '58mm' ? 'border-indigo-500 bg-indigo-50/50 shadow-xs' : 'border-slate-200 hover:bg-slate-50'">
                                <input type="radio" name="receipt_paper_width" value="58mm" x-model="paperWidth" class="text-indigo-600 border-slate-300 focus:ring-indigo-500">
                                <div>
                                    <span class="block text-xs font-bold text-slate-800">58 mm (Standar)</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">Printer thermal mini / Bluetooth portable (32 kolom)</span>
                                </div>
                            </label>

                            <label class="relative flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all select-none" :class="paperWidth === '80mm' ? 'border-indigo-500 bg-indigo-50/50 shadow-xs' : 'border-slate-200 hover:bg-slate-50'">
                                <input type="radio" name="receipt_paper_width" value="80mm" x-model="paperWidth" class="text-indigo-600 border-slate-300 focus:ring-indigo-500">
                                <div>
                                    <span class="block text-xs font-bold text-slate-800">80 mm (Lebar)</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">Printer thermal desktop kasir USB / LAN (48 kolom)</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Toggles: Logo & Catatan Transaksi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-all">
                            <input type="checkbox" name="receipt_show_logo" value="1" x-model="showLogo" class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                            <div class="text-xs">
                                <span class="font-semibold text-slate-800 block">Cetak Logo Toko</span>
                                <span class="text-slate-500 block text-[11px]">Tampilkan logo di bagian atas struk</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-all">
                            <input type="checkbox" name="receipt_show_notes" value="1" x-model="showNotes" class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                            <div class="text-xs">
                                <span class="font-semibold text-slate-800 block">Cetak Catatan Transaksi</span>
                                <span class="text-slate-500 block text-[11px]">Sertakan catatan kasir jika ada</span>
                            </div>
                        </label>
                    </div>

                    <!-- Catatan Kaki Struk (Footer Note) -->
                    <div>
                        <label for="receipt_footer" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Pesan Penutup / Catatan Kaki Struk (Footer)
                        </label>
                        <textarea id="receipt_footer" name="receipt_footer" x-model="receiptFooter" rows="3" class="w-full rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400 font-mono text-xs leading-relaxed" placeholder="Pesan ucapan terima kasih atau ketentuan garansi">{{ old('receipt_footer', $settings['receipt_footer']) }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Pesan ini akan dicetak di bagian paling bawah setiap struk kasir.</p>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 active:from-indigo-700 active:to-purple-700 text-white rounded-xl font-bold text-sm shadow-lg shadow-indigo-500/25 transition-all active:scale-[0.98]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Pengaturan Toko
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Simulator Pratinjau Struk Kasir Nyata (5 Kolom) -->
        <div class="lg:col-span-5 sticky top-24">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h4 class="font-bold text-slate-800 text-sm">Pratinjau Struk Real-Time</h4>
                    </div>
                    <span class="text-[11px] font-bold font-mono px-2 py-0.5 rounded-full bg-slate-100 text-slate-600" x-text="paperWidth"></span>
                </div>

                <!-- Thermal Paper Container -->
                <div class="flex justify-center bg-slate-100/80 p-4 rounded-2xl border border-slate-200/60 overflow-hidden">
                    <div class="bg-white p-4 shadow-xl border border-slate-200/90 text-black font-mono text-[11px] transition-all duration-200 select-none relative"
                         :style="paperWidth === '80mm' ? 'width: 320px; font-size: 11.5px;' : 'width: 250px; font-size: 10.5px;'">
                        
                        <!-- Jagged Paper Top Effect -->
                        <div class="absolute -top-1.5 inset-x-0 h-2 bg-white [mask-image:radial-gradient(circle,transparent_3px,black_3.5px)] [mask-size:10px_10px]"></div>

                        <!-- Header Struk -->
                        <div class="text-center">
                            <template x-if="showLogo">
                                <div class="mb-1 flex justify-center">
                                    <img src="{{ asset('logo.png') }}" class="h-8 filter invert grayscale object-contain">
                                </div>
                            </template>
                            <div class="font-bold text-sm tracking-wide uppercase" x-text="storeName || 'NAMA TOKO'"></div>
                            <div class="text-[9px] uppercase text-slate-600" x-show="storeTagline" x-text="storeTagline"></div>
                            <div class="text-[9.5px] leading-tight mt-0.5" x-text="storeAddress || 'Alamat Toko'"></div>
                            <div class="text-[9.5px] mt-0.5" x-show="storePhone" x-text="'Telp/WA: ' + storePhone"></div>
                        </div>

                        <!-- Separator Double Line -->
                        <div class="border-t-2 border-double border-black my-2"></div>

                        <!-- Invoice Info -->
                        <table class="w-full text-[10.5px]">
                            <tr><td class="w-10">No</td><td x-text="': INV-20261109-0012'"></td></tr>
                            <tr><td>Tgl</td><td x-text="': ' + new Date().toLocaleDateString('id-ID') + ' ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })"></td></tr>
                            <tr><td>Kasir</td><td>: Kasir Toko</td></tr>
                        </table>

                        <!-- Separator Dashed Line -->
                        <div class="border-t border-dashed border-black my-2"></div>

                        <!-- Sample Items -->
                        <div class="space-y-1.5 text-[10.5px]">
                            <div>
                                <div class="font-bold">Minyak Goreng 2L</div>
                                <div class="flex justify-between">
                                    <span>1 x Rp 34.000</span>
                                    <span>Rp 34.000</span>
                                </div>
                            </div>
                            <div>
                                <div class="font-bold">Beras Premium 5kg</div>
                                <div class="flex justify-between">
                                    <span>1 x Rp 72.500</span>
                                    <span>Rp 72.500</span>
                                </div>
                            </div>
                        </div>

                        <!-- Separator Dashed Line -->
                        <div class="border-t border-dashed border-black my-2"></div>

                        <!-- Totals Table -->
                        <table class="w-full text-[10.5px]">
                            <tr><td>Subtotal</td><td class="text-right">Rp 106.500</td></tr>
                            <tr><td>Diskon</td><td class="text-right">- Rp 2.500</td></tr>
                            <tr class="font-bold"><td>TOTAL</td><td class="text-right">Rp 104.000</td></tr>
                            <tr><td>Bayar (Tunai)</td><td class="text-right">Rp 110.000</td></tr>
                            <tr class="font-bold"><td>Kembalian</td><td class="text-right">Rp 6.000</td></tr>
                            <tr><td>Metode</td><td class="text-right">Tunai</td></tr>
                        </table>

                        <!-- Notes if enabled -->
                        <template x-if="showNotes">
                            <div class="mt-2 pt-1 border-t border-dashed border-black text-[9.5px]">
                                <span class="font-bold">Catatan:</span> Pesanan kemasan rapi
                            </div>
                        </template>

                        <!-- Separator Double Line -->
                        <div class="border-t-2 border-double border-black my-2"></div>

                        <!-- Footer Note -->
                        <div class="text-center text-[9.5px] leading-relaxed whitespace-pre-line text-slate-700" x-text="receiptFooter || 'Terima kasih atas kunjungan Anda!'"></div>
                    </div>
                </div>

                <p class="text-[11px] text-slate-400 text-center mt-3">
                    Pratinjau otomatis menyesuaikan dengan data yang Anda ketik pada formulir.
                </p>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
