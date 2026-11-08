<x-app-layout>
@section('title', 'Karyawan')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
                Data Karyawan
            </h2>
            <p class="text-sm text-slate-500 mt-1">Kelola data staf dan kasir, jabatan, akun login, serta status keaktifan akun.</p>
        </div>
        <a href="{{ route('employees.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Karyawan
        </a>
    </div>
</x-slot>
<div x-data="{ search: '' }">
    <!-- Realtime Search Bar -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-6">
        <div class="relative max-w-md">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="search" placeholder="Cari nama, jabatan, kontak karyawan..." class="w-full pl-10 pr-9 py-2 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all bg-white placeholder-slate-400">
            <button type="button" x-show="search.length > 0" @click="search = ''" x-cloak class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5" title="Hapus pencarian">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <!-- Mobile: card list -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($employees as $i => $emp)
            <div class="p-4" x-show="!search || '{{ strtolower(addslashes($emp->nama . ' ' . $emp->jabatan . ' ' . ($emp->no_kontak ?? '') . ' ' . ($emp->user->email ?? '')) ) }}'.includes(search.toLowerCase().trim())">
            <div class="flex items-start justify-between gap-3 mb-2">
                <div class="min-w-0">
                    <p class="font-medium text-slate-700 truncate">{{ $emp->nama }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $emp->jabatan }} · {{ $emp->no_kontak ?? '-' }}</p>
                </div>
                @if($emp->user)
                <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">{{ $emp->user->roles->first()->name ?? 'user' }}</span>
                @else
                <span class="shrink-0 text-xs text-slate-400">-</span>
                @endif
            </div>
            <div class="flex items-center justify-between">
                <p class="text-xs text-slate-500">Masuk {{ $emp->tanggal_masuk->format('d/m/Y') }}</p>
                <div class="flex items-center gap-1">
                    <a href="{{ route('employees.edit', $emp) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                    <form method="POST" action="{{ route('employees.toggle-active', $emp) }}" onsubmit="return confirmForm(this, 'Yakin ingin {{ $emp->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $emp->nama }}?', { title: '{{ $emp->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}', confirmText: 'Ya, {{ $emp->is_active ? 'Nonaktifkan' : 'Aktifkan' }}', danger: {{ $emp->is_active ? 'true' : 'false' }} })">
                        @csrf
                        <button class="p-1.5 rounded-lg text-slate-400 hover:bg-{{ $emp->is_active ? 'rose' : 'emerald' }}-50 hover:text-{{ $emp->is_active ? 'rose' : 'emerald' }}-600" title="{{ $emp->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('employees.destroy', $emp) }}" onsubmit="return confirmForm(this, 'Yakin hapus karyawan ini?')">@csrf @method('DELETE')<button class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
                </div>
            </div>
            @if($emp->user && !$emp->is_active)
            <p class="text-xs text-rose-600 font-semibold mt-2"><i class="fa-solid fa-ban me-1"></i>Akun nonaktif</p>
            @endif
        </div>
        @empty
        <div class="py-8 text-center text-slate-400">Belum ada data karyawan.</div>
        @endforelse
    </div>

    <!-- Desktop: table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100"><tr>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">#</th>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">Nama</th>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">Jabatan</th>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">Kontak</th>
                <th class="text-left py-3 px-4 font-semibold text-slate-600">Tgl Masuk</th>
                <th class="text-center py-3 px-4 font-semibold text-slate-600">Akun</th>
                <th class="text-center py-3 px-4 font-semibold text-slate-600">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($employees as $i => $emp)
                <tr class="border-b border-slate-50 hover:bg-slate-50/50" x-show="!search || '{{ strtolower(addslashes($emp->nama . ' ' . $emp->jabatan . ' ' . ($emp->no_kontak ?? '') . ' ' . ($emp->user->email ?? '')) ) }}'.includes(search.toLowerCase().trim())">
                    <td class="py-3 px-4 text-slate-500">{{ $employees->firstItem() + $i }}</td>
                    <td class="py-3 px-4 font-medium text-slate-700">{{ $emp->nama }}</td>
                    <td class="py-3 px-4 text-slate-600">{{ $emp->jabatan }}</td>
                    <td class="py-3 px-4 text-slate-600">{{ $emp->no_kontak ?? '-' }}</td>
                    <td class="py-3 px-4 text-slate-600">{{ $emp->tanggal_masuk->format('d/m/Y') }}</td>
                    <td class="py-3 px-4 text-center">
                        @if($emp->user)
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $emp->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $emp->user->roles->first()->name ?? 'user' }}</span>
                        @if(!$emp->is_active)
                        <span class="block text-xs text-rose-600 font-semibold mt-1">Nonaktif</span>
                        @endif
                        @else
                        <span class="text-xs text-slate-400">-</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('employees.edit', $emp) }}" class="p-1.5 rounded-lg text-slate-400 hover:bg-indigo-50 hover:text-indigo-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <form method="POST" action="{{ route('employees.toggle-active', $emp) }}" onsubmit="return confirmForm(this, 'Yakin ingin {{ $emp->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $emp->nama }}?', { title: '{{ $emp->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}', confirmText: 'Ya, {{ $emp->is_active ? 'Nonaktifkan' : 'Aktifkan' }}', danger: {{ $emp->is_active ? 'true' : 'false' }} })">
                                @csrf
                                <button class="p-1.5 rounded-lg text-slate-400 hover:bg-{{ $emp->is_active ? 'rose' : 'emerald' }}-50 hover:text-{{ $emp->is_active ? 'rose' : 'emerald' }}-600" title="{{ $emp->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></button>
                            </form>
                            <form method="POST" action="{{ route('employees.destroy', $emp) }}" onsubmit="return confirmForm(this, 'Yakin hapus karyawan ini?')">@csrf @method('DELETE')<button class="p-1.5 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-8 text-center text-slate-400">Belum ada data karyawan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $employees->links() }}</div>
    </div>
</div>
</x-app-layout>
