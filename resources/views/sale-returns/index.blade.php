<x-app-layout>
@section('title', 'Retur Penjualan')
<x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
            </span>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Retur Penjualan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar riwayat dan status pengembalian barang dari pelanggan</p>
            </div>
        </div>
        <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 hover:brightness-110 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            Pilih dari Penjualan
        </a>
    </div>
</x-slot>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <!-- Mobile: card list -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($returns as $return)
        <div class="p-4">
            <div class="flex items-start justify-between gap-3 mb-2">
                <div class="min-w-0">
                    <p class="font-mono text-xs font-medium text-amber-600">{{ $return->return_number }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $return->created_at->format('d/m/Y H:i') }} · {{ $return->processedBy->name }}</p>
                </div>
                <a href="{{ route('sale-returns.show', $return) }}" class="shrink-0 p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
            </div>
            <p class="text-xs mb-2">
                <span class="text-slate-500">Invoice: </span>
                <a href="{{ route('sales.show', $return->sale_id) }}" class="font-mono font-medium text-indigo-600 hover:underline">{{ $return->sale->invoice_number }}</a>
            </p>
            <p class="text-xs text-slate-500">{{ Str::limit($return->alasan, 60) }}</p>
        </div>
        @empty
        <div class="py-8 text-center text-slate-400">Belum ada data retur penjualan.</div>
        @endforelse
    </div>

    <!-- Desktop: table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">No. Retur</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Tanggal</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Invoice Penjualan</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Diproses Oleh</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-600">Alasan</th>
                    <th class="text-center py-3 px-4 font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($returns as $return)
                <tr class="border-b border-slate-50 hover:bg-slate-50/50">
                    <td class="py-3 px-4">
                        <span class="font-mono text-xs font-medium text-amber-600 block">{{ $return->return_number }}</span>
                    </td>
                    <td class="py-3 px-4 text-slate-600">{{ $return->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-3 px-4">
                        <a href="{{ route('sales.show', $return->sale_id) }}" class="font-mono text-xs font-medium text-indigo-600 hover:underline">{{ $return->sale->invoice_number }}</a>
                    </td>
                    <td class="py-3 px-4 text-slate-600">{{ $return->processedBy->name }}</td>
                    <td class="py-3 px-4 text-slate-500">{{ Str::limit($return->alasan, 30) }}</td>
                    <td class="py-3 px-4 text-center">
                        <a href="{{ route('sale-returns.show', $return) }}" class="inline-flex p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors" title="Detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data retur penjualan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $returns->links() }}</div>
</div>
</x-app-layout>
