<x-app-layout>
@section('title', 'Detail Pelanggan - '.$customer->name)

<x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('customers.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">{{ $customer->name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $customer->phone ?: 'Tanpa No. HP' }}{{ $customer->address ? ' · '.$customer->address : '' }}</p>
            </div>
        </div>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('customers.edit', $customer) }}" class="px-4 py-2 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-xl text-sm font-semibold hover:bg-indigo-100 transition-colors">Ubah Data Pelanggan</a>
        @endif
    </div>
</x-slot>

<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Sisa Bon Aktif</span>
            <p class="text-2xl font-black {{ $activeDebt > 0 ? 'text-rose-600' : 'text-emerald-600' }} mt-1">Rp {{ number_format($activeDebt, 0, ',', '.') }}</p>
        </div>
        <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Limit Bon</span>
            <p class="text-2xl font-black text-slate-800 mt-1">{{ $customer->credit_limit !== null ? 'Rp '.number_format((float) $customer->credit_limit, 0, ',', '.') : 'Tanpa Batas' }}</p>
        </div>
        <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Transaksi Bon</span>
            <p class="text-2xl font-black text-indigo-600 mt-1">{{ $bons->total() }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Riwayat Transaksi Bon</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold text-slate-600">Invoice</th>
                        <th class="text-left py-3 px-4 font-semibold text-slate-600">Tanggal</th>
                        <th class="text-right py-3 px-4 font-semibold text-slate-600">Total</th>
                        <th class="text-right py-3 px-4 font-semibold text-slate-600">Terbayar</th>
                        <th class="text-right py-3 px-4 font-semibold text-slate-600">Sisa Bon</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-600">Status</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bons as $bon)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4 font-mono text-xs font-bold text-indigo-600">{{ $bon->invoice_number }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $bon->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4 text-right font-semibold text-slate-700">Rp {{ number_format($bon->grand_total, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-emerald-600 font-semibold">Rp {{ number_format($bon->paid_amount, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right font-bold {{ $bon->remaining_bon > 0 ? 'text-rose-600' : 'text-emerald-600' }}">Rp {{ number_format($bon->remaining_bon, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($bon->payment_status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Lunas</span>
                            @elseif($bon->payment_status === 'partial')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700">Cicilan</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Belum Bayar</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="{{ route('bons.show', $bon) }}" class="px-3 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-lg text-xs font-semibold">Detail / Bayar</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="py-8 text-center text-slate-400">Belum ada transaksi bon untuk pelanggan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bons->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $bons->links() }}</div>
        @endif
    </div>
</div>
</x-app-layout>
