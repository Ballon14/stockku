<x-app-layout>
@section('title', 'Master Shift')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                Master Shift Kerja
            </h2>
            <p class="text-sm text-slate-500 mt-1">Atur jadwal kerja karyawan, jam masuk, jam pulang, dan konfigurasi longshift.</p>
        </div>
        <a href="{{ route('shifts.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Shift
        </a>
    </div>
</x-slot>

<div x-data="{ search: '' }">
    <!-- Realtime Search Bar -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-6">
        <div class="relative max-w-md">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="search" placeholder="Cari nama shift atau tipe..." class="w-full pl-10 pr-9 py-2 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400">
            <button type="button" x-show="search.length > 0" @click="search = ''" x-cloak class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5" title="Hapus pencarian">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <!-- Mobile: Card List (Responsive < md) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($shifts as $i => $shift)
            <div class="p-4 transition-colors hover:bg-slate-50/50" x-show="!search || '{{ strtolower(addslashes($shift->name . ' ' . ($shift->is_longshift ? 'long shift' : 'reguler') . ' ' . $shift->start_time->format('H:i') . ' ' . $shift->end_time->format('H:i'))) }}'.includes(search.toLowerCase().trim())">
                <div class="flex items-start justify-between gap-3 mb-2.5">
                    <div class="min-w-0">
                        <p class="font-bold text-slate-800 text-sm truncate">{{ $shift->name }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Shift #{{ $i + 1 }}</p>
                    </div>
                    @if($shift->is_longshift)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700 border border-purple-200 shadow-2xs shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                            Long Shift
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 shrink-0">
                            Reguler
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <div class="flex items-center gap-2 text-slate-600">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-mono font-medium text-slate-700">{{ $shift->start_time->format('H:i') }}</span>
                        <span class="text-slate-300">—</span>
                        <span class="font-mono font-medium text-slate-700">{{ $shift->end_time->format('H:i') }}</span>
                    </div>

                    <div class="flex items-center gap-1">
                        <a href="{{ route('shifts.edit', $shift) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('shifts.destroy', $shift) }}" onsubmit="return confirmForm(this, 'Yakin hapus shift {{ $shift->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="py-12 text-center text-slate-400">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="font-medium text-slate-600">Belum ada shift kerja</p>
                <p class="text-xs text-slate-400 mt-0.5">Tambahkan shift kerja baru menggunakan tombol di atas.</p>
            </div>
            @endforelse
        </div>

        <!-- Desktop: Table (>= md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold text-slate-600">#</th>
                        <th class="text-left py-3 px-4 font-semibold text-slate-600">Nama Shift</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-600">Tipe</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-600">Jam Masuk</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-600">Jam Keluar</th>
                        <th class="text-center py-3 px-4 font-semibold text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shifts as $i => $shift)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors" x-show="!search || '{{ strtolower(addslashes($shift->name . ' ' . ($shift->is_longshift ? 'long shift' : 'reguler') . ' ' . $shift->start_time->format('H:i') . ' ' . $shift->end_time->format('H:i'))) }}'.includes(search.toLowerCase().trim())">
                        <td class="py-3 px-4 text-slate-500">{{ $i + 1 }}</td>
                        <td class="py-3 px-4 font-medium text-slate-700">{{ $shift->name }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($shift->is_longshift)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700 border border-purple-200 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                                    Long Shift
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    Reguler
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center font-mono text-slate-600">{{ $shift->start_time->format('H:i') }}</td>
                        <td class="py-3 px-4 text-center font-mono text-slate-600">{{ $shift->end_time->format('H:i') }}</td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('shifts.edit', $shift) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('shifts.destroy', $shift) }}" onsubmit="return confirmForm(this, 'Yakin hapus shift {{ $shift->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-medium text-slate-600">Belum ada shift kerja</p>
                            <p class="text-xs text-slate-400 mt-0.5">Tambahkan shift kerja baru menggunakan tombol di atas.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app-layout>
