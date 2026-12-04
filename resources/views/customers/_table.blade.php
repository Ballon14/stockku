<!-- Mobile: card list -->
<div class="md:hidden divide-y divide-slate-100">
    @forelse($customers as $customer)
        @php
            $activeDebt = round((float) $customer->sales->sum(fn ($s) => $s->remaining_bon), 2);
            $hasLimit = $customer->credit_limit !== null;
            $nearLimit = $hasLimit && (float) $customer->credit_limit > 0 && $activeDebt >= (float) $customer->credit_limit;
        @endphp
        <div class="p-4 space-y-3 hover:bg-slate-50/50 transition-colors">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <a href="{{ route('customers.show', $customer) }}" class="font-bold text-slate-800 hover:text-indigo-600 transition-colors truncate block">
                        {{ $customer->name }}
                    </a>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $customer->phone ?: 'Tanpa No. HP' }}</p>
                    @if($customer->address)
                        <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $customer->address }}</p>
                    @endif
                </div>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <div class="flex items-center justify-between bg-slate-50 rounded-xl p-2.5 text-xs">
                <div>
                    <span class="text-slate-400 block">Sisa Bon Aktif</span>
                    <span class="text-sm font-black {{ $activeDebt > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        Rp {{ number_format($activeDebt, 0, ',', '.') }}
                    </span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block">Limit Bon</span>
                    <span class="font-semibold {{ $nearLimit ? 'text-amber-600' : 'text-slate-700' }}">
                        {{ $hasLimit ? 'Rp '.number_format((float) $customer->credit_limit, 0, ',', '.') : 'Tanpa Batas' }}
                    </span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('customers.show', $customer) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Detail Bon</a>
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('customers.edit', $customer) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 text-xs font-semibold">Ubah</a>
                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirmForm(this, 'Yakin hapus pelanggan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="py-10 text-center text-sm text-slate-400">Belum ada data pelanggan.</div>
    @endforelse
</div>

<!-- Desktop: table -->
<div class="hidden md:block overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">#</th>
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Pelanggan</th>
                <th class="text-left py-3.5 px-4 font-semibold text-slate-600">No. HP / Alamat</th>
                <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Limit Kredit</th>
                <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Sisa Bon Aktif</th>
                <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Status</th>
                <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($customers as $i => $customer)
                @php
                    $activeDebt = round((float) $customer->sales->sum(fn ($s) => $s->remaining_bon), 2);
                    $hasLimit = $customer->credit_limit !== null;
                @endphp
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="py-3.5 px-4 text-slate-500">{{ $customers->firstItem() + $i }}</td>
                    <td class="py-3.5 px-4">
                        <a href="{{ route('customers.show', $customer) }}" class="font-semibold text-slate-800 hover:text-indigo-600 transition-colors block">
                            {{ $customer->name }}
                        </a>
                        @if($customer->notes)
                            <span class="text-xs text-slate-400 italic block truncate max-w-[220px]">{{ $customer->notes }}</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-xs">
                        <p class="font-medium text-slate-700">{{ $customer->phone ?: '—' }}</p>
                        @if($customer->address)
                            <p class="text-slate-400 truncate max-w-[220px] mt-0.5">{{ $customer->address }}</p>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right text-slate-600">
                        {{ $hasLimit ? 'Rp '.number_format((float) $customer->credit_limit, 0, ',', '.') : 'Tanpa Batas' }}
                    </td>
                    <td class="py-3.5 px-4 text-right font-bold {{ $activeDebt > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        Rp {{ number_format($activeDebt, 0, ',', '.') }}
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        @if(auth()->user()->hasRole('admin'))
                            <form method="POST" action="{{ route('customers.toggle-active', $customer) }}" class="inline-block" onsubmit="return confirmForm(this, 'Ubah status aktif pelanggan ini?')">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100' }} transition-colors">
                                    {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('customers.show', $customer) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors" title="Detail & Riwayat Bon">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('customers.edit', $customer) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirmForm(this, 'Yakin hapus pelanggan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-12 text-center text-slate-400">Belum ada data pelanggan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($customers->hasPages())
    <div class="px-4 py-3 border-t border-slate-100">{{ $customers->links() }}</div>
@endif
