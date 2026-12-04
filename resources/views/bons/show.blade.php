<x-app-layout>
@section('title', 'Detail Bon - '.$sale->invoice_number)

<x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('bons.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Detail Bon Pelanggan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Rincian tagihan kasbon, barang dibeli, dan riwayat pelunasan cicilan</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 shadow-sm">Cetak Struk</a>
            <a href="{{ route('sales.show', $sale) }}" class="px-4 py-2 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-xl text-sm font-semibold hover:bg-indigo-100">Lihat Nota Penjualan</a>
            @if($sale->remaining_bon > 0)
            <button type="button" @click="$dispatch('open-pay-modal')" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-emerald-500/20 hover:brightness-110 transition-all">
                Catat Pembayaran
            </button>
            @endif
        </div>
    </div>
</x-slot>

<div class="w-full space-y-6" x-data="{ showModal: false }" @open-pay-modal.window="showModal = true">

    {{-- Header Banner --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-700 via-indigo-800 to-purple-800 px-6 sm:px-8 py-5 text-white">
            <div class="flex flex-wrap gap-4 items-center justify-between">
                <div>
                    <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider">Nota Bon Pelanggan</p>
                    <p class="text-white font-bold font-mono text-xl sm:text-2xl mt-0.5">{{ $sale->invoice_number }}</p>
                    <p class="text-xs text-indigo-100 mt-1">Pelanggan: <strong>{{ $sale->customer->name }}</strong>{{ $sale->customer->phone ? ' ('.$sale->customer->phone.')' : '' }}</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    @if($sale->payment_status === 'paid')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-400/20 text-emerald-100 border border-emerald-400/30">✓ Lunas</span>
                    @elseif($sale->payment_status === 'partial')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-amber-400/20 text-amber-100 border border-amber-400/30">⟲ Cicilan</span>
                    @else
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-rose-400/20 text-rose-100 border border-rose-400/30">Belum Bayar</span>
                    @endif
                    @if($sale->is_overdue)
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-rose-500/30 text-white border border-rose-400/40">Lewat Jatuh Tempo</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-500 font-medium block">Total Tagihan Awal</span>
                <p class="text-xl font-bold text-slate-800 mt-1">Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</p>
                <span class="text-xs text-slate-400">{{ $sale->created_at->format('d/m/Y H:i') }} · Kasir: {{ $sale->user->name }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-500 font-medium block">Potongan Retur</span>
                <p class="text-xl font-bold {{ $sale->total_returns_amount > 0 ? 'text-rose-600' : 'text-slate-400' }} mt-1">
                    {{ $sale->total_returns_amount > 0 ? '-Rp '.number_format($sale->total_returns_amount, 0, ',', '.') : 'Rp 0' }}
                </p>
                <span class="text-xs text-slate-400">{{ $sale->due_date ? 'Jatuh Tempo: '.$sale->due_date->format('d/m/Y') : 'Tanpa jatuh tempo' }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-xs text-slate-500 font-medium block">Total Telah Dibayar</span>
                <p class="text-xl font-bold text-emerald-600 mt-1">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</p>
                <span class="text-xs text-slate-400">{{ $sale->payments->count() }} kali pencatatan bayar</span>
            </div>
            <div class="p-4 rounded-2xl {{ $sale->remaining_bon > 0 ? 'bg-rose-50/70 border border-rose-200' : 'bg-emerald-50/70 border border-emerald-200' }}">
                <span class="text-xs {{ $sale->remaining_bon > 0 ? 'text-rose-600' : 'text-emerald-700' }} font-bold block uppercase tracking-wider">Sisa Bon</span>
                <p class="text-2xl font-extrabold {{ $sale->remaining_bon > 0 ? 'text-rose-600' : 'text-emerald-700' }} mt-1">
                    Rp {{ number_format($sale->remaining_bon, 0, ',', '.') }}
                </p>
                <span class="text-xs {{ $sale->remaining_bon > 0 ? 'text-rose-500 font-medium' : 'text-emerald-600 font-bold' }}">
                    {{ $sale->remaining_bon > 0 ? 'Menunggu pelunasan' : '✓ Lunas Penuh' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Riwayat Pembayaran Bon --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-800">Riwayat Pembayaran Cicilan / Pelunasan</h3>
            <span class="text-xs font-bold text-slate-600 bg-slate-100 border border-slate-200 px-3 py-1 rounded-lg">{{ $sale->payments->count() }} pembayaran</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-3 px-6 font-semibold text-slate-600">No. Pembayaran</th>
                        <th class="text-left py-3 px-4 font-semibold text-slate-600">Tgl Bayar</th>
                        <th class="text-right py-3 px-6 font-semibold text-slate-600">Nominal</th>
                        <th class="text-left py-3 px-4 font-semibold text-slate-600">Metode</th>
                        <th class="text-left py-3 px-4 font-semibold text-slate-600">Catatan</th>
                        <th class="text-left py-3 px-6 font-semibold text-slate-600">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sale->payments as $pay)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-6 font-mono text-xs font-bold text-emerald-700">{{ $pay->payment_number }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">{{ $pay->tanggal_bayar->format('d/m/Y') }}</td>
                        <td class="py-3.5 px-6 text-right font-bold text-emerald-600">Rp {{ number_format($pay->nominal, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $pay->metode === 'cash' ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ strtoupper($pay->metode) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">{{ $pay->catatan ?: '—' }}</td>
                        <td class="py-3.5 px-6 text-xs text-slate-600">{{ $pay->createdBy->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">Belum ada pembayaran atau cicilan yang dicatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar Barang --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Rincian Barang yang Dibeli</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-3 px-6 font-semibold text-slate-600">Produk</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-600">Qty</th>
                        <th class="text-right py-3 px-4 font-semibold text-slate-600">Harga</th>
                        <th class="text-right py-3 px-4 font-semibold text-slate-600">Diskon</th>
                        <th class="text-right py-3 px-6 font-semibold text-slate-600">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($sale->items as $item)
                    <tr>
                        <td class="py-3.5 px-6">
                            <p class="font-semibold text-slate-800">{{ $item->product->name }}</p>
                            <p class="text-xs font-mono text-slate-400">{{ $item->product->sku }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold text-indigo-700">{{ $item->qty }}</td>
                        <td class="py-3.5 px-4 text-right text-slate-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right text-rose-500">{{ $item->diskon > 0 ? '-Rp '.number_format($item->diskon, 0, ',', '.') : '—' }}</td>
                        <td class="py-3.5 px-6 text-right font-bold text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Catat Pembayaran --}}
    @if($sale->remaining_bon > 0)
    <div x-show="showModal" x-cloak style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
        @keydown.escape.window="showModal = false">
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden" @click.away="showModal = false"
            x-data="{ nominal: {{ $sale->remaining_bon }} }">
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-5 text-white flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold">Catat Pembayaran Bon</h3>
                    <p class="text-xs text-emerald-100 mt-0.5 font-mono">{{ $sale->invoice_number }}</p>
                </div>
                <button type="button" @click="showModal = false" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('bons.payments.store', $sale) }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-500 font-medium block">Pelanggan</span>
                        <strong class="text-sm text-slate-800">{{ $sale->customer->name }}</strong>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500 font-medium block">Sisa Bon</span>
                        <strong class="text-base font-bold text-indigo-700">Rp {{ number_format($sale->remaining_bon, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Bayar <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-200">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-xs font-semibold text-slate-700">Nominal (Rp) <span class="text-rose-500">*</span></label>
                            <button type="button" @click="nominal = {{ $sale->remaining_bon }}" class="text-xs text-emerald-600 font-bold hover:underline">Lunasi</button>
                        </div>
                        <input type="number" name="nominal" x-model.number="nominal" max="{{ $sale->remaining_bon }}" min="1" step="any" required class="w-full rounded-xl border-slate-200 text-sm font-semibold text-slate-800 focus:border-emerald-500 focus:ring-emerald-200">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran <span class="text-rose-500">*</span></label>
                    <select name="metode" required class="w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-200">
                        <option value="cash">Tunai (Cash)</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan</label>
                    <textarea name="catatan" rows="2" placeholder="Catatan opsional pembayaran..." class="w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-200"></textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="showModal = false" class="flex-1 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-semibold shadow-lg shadow-emerald-500/30 hover:brightness-110 transition-all">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
</x-app-layout>
