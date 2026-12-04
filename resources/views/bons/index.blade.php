<x-app-layout>
@section('title', 'Bon / Piutang Pelanggan')

<x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </span>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Bon / Piutang Pelanggan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pemantauan kasbon pelanggan, tanggal jatuh tempo, dan pencatatan pelunasan cicilan</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 shadow-sm transition-all">
                Data Pelanggan
            </a>
            <a href="{{ route('pos') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Buka Kasir (POS)
            </a>
        </div>
    </div>
</x-slot>

<div class="w-full space-y-6" x-data="bonManager()">

    {{-- 4 Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Sisa Bon</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($metrics['total_piutang'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Piutang aktif seluruh pelanggan</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-sm {{ $metrics['overdue_count'] > 0 ? 'ring-2 ring-rose-500/20' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-rose-600">Lewat Jatuh Tempo</span>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-rose-600">Rp {{ number_format($metrics['overdue_amount'], 0, ',', '.') }}</p>
            <p class="text-xs text-rose-500 font-medium mt-1">{{ $metrics['overdue_count'] }} nota melewati batas tempo</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-600">Tempo Dalam 7 Hari</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($metrics['upcoming_amount'], 0, ',', '.') }}</p>
            <p class="text-xs text-amber-600 font-medium mt-1">{{ $metrics['upcoming_count'] }} nota jatuh tempo segera</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Pelunasan Bulan Ini</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-emerald-600">Rp {{ number_format($metrics['terbayar_bulan_ini'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Total cicilan/pelunasan periode {{ now()->translatedFormat('F Y') }}</p>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-slate-100 text-sm">
            <a href="{{ route('bons.index', array_merge(request()->except('status', 'page'), ['status' => ''])) }}"
                class="px-4 py-2 rounded-xl font-semibold transition-all shrink-0 {{ empty($status) ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}">
                Semua Bon
            </a>
            <a href="{{ route('bons.index', array_merge(request()->except('status', 'page'), ['status' => 'unpaid'])) }}"
                class="px-4 py-2 rounded-xl font-semibold transition-all shrink-0 {{ $status === 'unpaid' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}">
                Belum Bayar
            </a>
            <a href="{{ route('bons.index', array_merge(request()->except('status', 'page'), ['status' => 'partial'])) }}"
                class="px-4 py-2 rounded-xl font-semibold transition-all shrink-0 {{ $status === 'partial' ? 'bg-amber-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}">
                Cicilan / Sebagian
            </a>
            <a href="{{ route('bons.index', array_merge(request()->except('status', 'page'), ['status' => 'overdue'])) }}"
                class="px-4 py-2 rounded-xl font-semibold transition-all shrink-0 {{ $status === 'overdue' ? 'bg-rose-600 text-white shadow-sm' : 'text-rose-600 hover:bg-rose-50' }}">
                Lewat Tempo
            </a>
            <a href="{{ route('bons.index', array_merge(request()->except('status', 'page'), ['status' => 'paid'])) }}"
                class="px-4 py-2 rounded-xl font-semibold transition-all shrink-0 {{ $status === 'paid' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}">
                Lunas
            </a>
        </div>

        <form method="GET" action="{{ route('bons.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 items-end">
            @if($status)
            <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <div class="md:col-span-2">
                <label class="text-xs font-medium text-slate-500">Cari Invoice / Nama / No. HP Pelanggan</label>
                <div class="relative mt-1">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nomor invoice atau nama pelanggan..."
                        class="w-full rounded-xl border-slate-200 text-sm pl-9 focus:border-indigo-500 focus:ring-indigo-200">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <div>
                <label class="text-xs font-medium text-slate-500">Pelanggan</label>
                <select name="customer_id" @change="this.form.submit()" class="w-full mt-1 rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                    <option value="">Semua Pelanggan</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ $customerId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs font-medium text-slate-500">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" @change="this.form.submit()" class="w-full mt-1 rounded-xl border-slate-200 text-sm">
            </div>

            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="text-xs font-medium text-slate-500">Sampai</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" @change="this.form.submit()" class="w-full mt-1 rounded-xl border-slate-200 text-sm">
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-sm font-semibold transition-all shrink-0">Filter</button>
            </div>
        </form>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Mobile: card list --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($bons as $bon)
            <div class="p-4 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-mono text-xs font-bold text-indigo-600">{{ $bon->invoice_number }}</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bon->customer->name }}</p>
                        <p class="text-xs text-slate-400">{{ $bon->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        @if($bon->payment_status === 'paid')
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">✓ Lunas</span>
                        @elseif($bon->payment_status === 'partial')
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">⟲ Cicilan</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Belum Bayar</span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-3 rounded-xl">
                    <div>
                        <span class="text-slate-400 block">Jatuh Tempo:</span>
                        @if($bon->due_date)
                            <span class="font-medium {{ $bon->is_overdue ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                {{ $bon->due_date->format('d/m/Y') }}
                                @if($bon->is_overdue)
                                    <span class="text-[10px] bg-rose-100 px-1.5 py-0.5 rounded text-rose-700">Lewat!</span>
                                @endif
                            </span>
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-slate-400 block">Sisa Bon:</span>
                        <span class="text-sm font-bold {{ $bon->remaining_bon > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            Rp {{ number_format($bon->remaining_bon, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <span class="text-xs text-slate-400">Total: Rp {{ number_format($bon->grand_total, 0, ',', '.') }}</span>
                    <div class="flex items-center gap-2">
                        @if($bon->remaining_bon > 0)
                        <button type="button" @click="openPaymentModal({{ $bon->id }}, '{{ $bon->invoice_number }}', '{{ addslashes($bon->customer->name) }}', {{ $bon->remaining_bon }})"
                            class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                            Bayar
                        </button>
                        @endif
                        <a href="{{ route('bons.show', $bon) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-slate-400 text-sm">Belum ada data bon pelanggan yang sesuai filter.</div>
            @endforelse
        </div>

        {{-- Desktop: table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Invoice</th>
                        <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Pelanggan</th>
                        <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Tgl Transaksi</th>
                        <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Jatuh Tempo</th>
                        <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Total Tagihan</th>
                        <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Terbayar</th>
                        <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Sisa Bon</th>
                        <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Status</th>
                        <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bons as $bon)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-4 font-mono text-xs font-bold text-indigo-600">{{ $bon->invoice_number }}</td>
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-slate-800 block">{{ $bon->customer->name }}</span>
                            @if($bon->customer->phone)
                            <span class="text-xs text-slate-400">{{ $bon->customer->phone }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">{{ $bon->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3.5 px-4 text-center text-xs">
                            @if($bon->due_date)
                                <span class="font-medium {{ $bon->is_overdue ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                    {{ $bon->due_date->format('d/m/Y') }}
                                </span>
                                @if($bon->is_overdue)
                                    <span class="block text-[10px] font-bold text-rose-600">Lewat Tempo</span>
                                @endif
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right font-semibold text-slate-700">Rp {{ number_format($bon->grand_total, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right font-semibold text-emerald-600">Rp {{ number_format($bon->paid_amount, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right font-bold {{ $bon->remaining_bon > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            Rp {{ number_format($bon->remaining_bon, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($bon->payment_status === 'paid')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">✓ Lunas</span>
                            @elseif($bon->payment_status === 'partial')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">⟲ Cicilan</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Belum Bayar</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                @if($bon->remaining_bon > 0)
                                <button type="button" @click="openPaymentModal({{ $bon->id }}, '{{ $bon->invoice_number }}', '{{ addslashes($bon->customer->name) }}', {{ $bon->remaining_bon }})"
                                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                                    Bayar
                                </button>
                                @endif
                                <a href="{{ route('bons.show', $bon) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">Detail</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-slate-400">Belum ada data bon pelanggan yang sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bons->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $bons->links() }}</div>
        @endif
    </div>

    {{-- Modal Catat Pembayaran Bon --}}
    <div x-show="showModal" x-cloak style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
        @keydown.escape.window="closeModal()">
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden" @click.away="closeModal()">
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-5 text-white flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold">Catat Pembayaran Bon</h3>
                    <p class="text-xs text-emerald-100 mt-0.5 font-mono" x-text="activeInvoice"></p>
                </div>
                <button type="button" @click="closeModal()" class="text-white/80 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'/bons/' + activeId + '/payments'" method="POST" class="p-6 space-y-4">
                @csrf

                <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-500 font-medium block">Pelanggan</span>
                        <strong class="text-sm text-slate-800" x-text="activeCustomer"></strong>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500 font-medium block">Sisa Bon</span>
                        <strong class="text-base font-bold text-indigo-700" x-text="'Rp ' + formatNumber(activeRemaining)"></strong>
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
                            <button type="button" @click="nominal = activeRemaining" class="text-xs text-emerald-600 font-bold hover:underline">Lunasi</button>
                        </div>
                        <input type="number" name="nominal" x-model.number="nominal" :max="activeRemaining" min="1" step="any" required class="w-full rounded-xl border-slate-200 text-sm font-semibold text-slate-800 focus:border-emerald-500 focus:ring-emerald-200">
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
                    <textarea name="catatan" rows="2" placeholder="Catatan opsional pembayaran bon..." class="w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-200"></textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="closeModal()" class="flex-1 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-semibold shadow-lg shadow-emerald-500/30 hover:brightness-110 transition-all">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script>
function bonManager() {
    return {
        showModal: false,
        activeId: null,
        activeInvoice: '',
        activeCustomer: '',
        activeRemaining: 0,
        nominal: 0,
        openPaymentModal(id, invoice, customer, remaining) {
            this.activeId = id;
            this.activeInvoice = invoice;
            this.activeCustomer = customer;
            this.activeRemaining = remaining;
            this.nominal = remaining;
            this.showModal = true;
        },
        closeModal() { this.showModal = false; },
        formatNumber(num) { return new Intl.NumberFormat('id-ID').format(num || 0); }
    };
}
</script>
@endpush
</x-app-layout>
