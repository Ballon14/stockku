<x-app-layout>
@section('title', 'Riwayat Penjualan')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </span>
                Riwayat Penjualan
            </h2>
            <p class="text-sm text-slate-500 mt-1">Daftar transaksi penjualan kasir, cetak ulang struk, dan pencatatan retur transaksi.</p>
        </div>
        <a href="{{ route('pos') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Buka Kasir (POS)
        </a>
    </div>
</x-slot>
<div x-data="{ search: '' }">
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="text-xs font-medium text-slate-500 block mb-1">Dari</label>
            <input type="date" name="start_date" value="{{ $startDate }}" @change="this.form.submit()" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
        </div>
        <div>
            <label class="text-xs font-medium text-slate-500 block mb-1">Sampai</label>
            <input type="date" name="end_date" value="{{ $endDate }}" @change="this.form.submit()" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
        </div>
        @if(auth()->user()->hasRole('admin'))
        <div>
            <label class="text-xs font-medium text-slate-500 block mb-1">Kasir</label>
            <select name="user_id" @change="this.form.submit()" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                <option value="">Semua Kasir</option>
                @foreach($cashiers as $c)
                <option value="{{ $c->id }}" {{ $userId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="relative flex-1 min-w-[200px]">
            <label class="text-xs font-medium text-slate-500 block mb-1">Cari Real-time</label>
            <div class="relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="search" placeholder="No. invoice, catatan..." class="w-full pl-10 pr-9 py-2 rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400">
                <button type="button" x-show="search.length > 0" @click="search = ''" x-cloak class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5" title="Hapus pencarian">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition-colors">Terapkan</button>
    </form>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <!-- Mobile: card list -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($sales as $sale)
        <div class="p-4" x-show="!search || '{{ strtolower(addslashes($sale->invoice_number . ' ' . $sale->user->name . ' ' . ($sale->catatan ?? '') . ' ' . $sale->payment_method)) }}'.includes(search.toLowerCase().trim())">
            <div class="flex items-start justify-between gap-3 mb-2">
                <div class="min-w-0">
                    <p class="font-mono text-xs font-medium text-indigo-600">{{ $sale->invoice_number }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $sale->created_at->format('d/m/Y H:i') }} · {{ $sale->user->name }}</p>
                </div>
                <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-semibold {{ $sale->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $sale->status === 'completed' ? 'Selesai' : 'Diretur' }}</span>
            </div>
            <div class="flex items-center justify-between mb-2">
                @if($sale->payment_method === 'bon')
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        Bon{{ $sale->customer_id ? ' · '.$sale->customer->name : '' }} ({{ $sale->payment_status === 'paid' ? 'Lunas' : 'Sisa Rp '.number_format($sale->remaining_bon, 0, ',', '.') }})
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sale->payment_method === 'qris' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">{{ $sale->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}</span>
                @endif
                <span class="text-xs text-slate-400">Rp {{ number_format($sale->payment_method === 'bon' ? $sale->paid_amount : $sale->bayar, 0, ',', '.') }}</span>
            </div>
            @if($sale->catatan)
            <p class="text-xs text-slate-500 italic mb-2 line-clamp-1"><span class="font-medium text-slate-600 not-italic">Catatan:</span> {{ $sale->catatan }}</p>
            @endif
            <div class="flex items-center justify-between">
                <p class="font-bold text-slate-800">Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</p>
                <div class="flex items-center gap-1">
                    <a href="{{ route('sales.show', $sale) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                    <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="p-1.5 rounded-lg text-slate-400 hover:bg-emerald-50 hover:text-emerald-600" title="Cetak"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg></a>
                    @if(auth()->user()->hasRole('admin') && $sale->status === 'completed')
                    <a href="{{ route('sale-returns.create', $sale) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-amber-50 hover:text-amber-600" title="Retur"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3"/></svg></a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="py-8 text-center text-slate-400">Belum ada transaksi.</div>
        @endforelse
    </div>

    <!-- Desktop: table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100"><tr>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">Invoice</th>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">Tanggal</th>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">Kasir</th>
                <th class="text-right py-3 px-4 font-semibold text-slate-600">Total</th>
                <th class="text-center py-3 px-4 font-semibold text-slate-600">Metode</th>
                <th class="text-center py-3 px-4 font-semibold text-slate-600">Status</th>
                <th class="text-center py-3 px-4 font-semibold text-slate-600">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($sales as $sale)
                <tr class="border-b border-slate-50 hover:bg-slate-50/50" x-show="!search || '{{ strtolower(addslashes($sale->invoice_number . ' ' . $sale->user->name . ' ' . ($sale->catatan ?? '') . ' ' . $sale->payment_method)) }}'.includes(search.toLowerCase().trim())">
                    <td class="py-3 px-4">
                        <span class="font-mono text-xs font-medium text-indigo-600 block">{{ $sale->invoice_number }}</span>
                        @if($sale->catatan)
                        <span class="text-xs text-slate-400 italic block truncate max-w-[180px]" title="{{ $sale->catatan }}">{{ $sale->catatan }}</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-slate-600">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-3 px-4 text-slate-600">{{ $sale->user->name }}</td>
                    <td class="py-3 px-4 text-right font-semibold text-slate-700">Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</td>
                    <td class="py-3 px-4 text-center">
                        @if($sale->payment_method === 'bon')
                            <a href="{{ route('bons.show', $sale) }}" class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ $sale->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}" title="Lihat detail bon">
                                Bon · {{ $sale->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                            </a>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sale->payment_method === 'qris' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">{{ $sale->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sale->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $sale->status === 'completed' ? 'Selesai' : 'Diretur' }}</span></td>
                    <td class="py-3 px-4 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('sales.show', $sale) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="p-1.5 rounded-lg text-slate-400 hover:bg-emerald-50 hover:text-emerald-600" title="Cetak"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg></a>
                            @if(auth()->user()->hasRole('admin') && $sale->status === 'completed')
                            <a href="{{ route('sale-returns.create', $sale) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-amber-50 hover:text-amber-600" title="Retur"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3"/></svg></a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-8 text-center text-slate-400">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $sales->appends(request()->query())->links() }}</div>
</div>
</div>
</x-app-layout>
