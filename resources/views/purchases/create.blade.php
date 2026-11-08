<x-app-layout>
@section('title', 'Catat Pembelian (Barang Masuk)')
<x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </span>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Catat Pembelian (Barang Masuk)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Input stok barang masuk dan faktur pembelian dari supplier</p>
            </div>
        </div>
        <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:text-slate-900 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Riwayat Pembelian
        </a>
    </div>
</x-slot>
<livewire:restock-terminal />
</x-app-layout>
