<x-app-layout>
@section('title', 'Log Aktivitas')
<x-slot name="header">
    <div class="flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Log Aktivitas</h2>
            <p class="text-xs text-slate-500 mt-0.5">Riwayat jejak audit aktivitas sistem dan transaksi</p>
        </div>
    </div>
</x-slot>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Log</p>
        <p class="text-xl sm:text-2xl font-bold text-slate-800 mt-1">{{ number_format($stats['total'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Aktivitas Hari Ini</p>
        <p class="text-xl sm:text-2xl font-bold text-indigo-600 mt-1">{{ number_format($stats['today'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Login Gagal</p>
        <p class="text-xl sm:text-2xl font-bold text-rose-500 mt-1">{{ number_format($stats['failed_login'], 0, ',', '.') }}</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Pengguna</label>
            <select name="user_id" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Pengguna</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Jenis Aksi</label>
            <select name="action" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Aksi</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>
                        {{ \App\Models\ActivityLog::formatActionLabel($a) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold shadow-md shadow-indigo-600/20 transition-all flex items-center justify-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['user_id', 'action', 'start_date', 'end_date']))
            <a href="{{ route('activity-logs.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-medium transition-colors flex items-center justify-center">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

<!-- List -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <!-- Mobile Card View -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($logs as $log)
        <div class="p-4 transition-colors hover:bg-slate-50/70">
            <div class="flex items-start justify-between gap-2.5 mb-2">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $log->user?->name ?? 'Sistem / Tidak dikenal' }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $log->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
                <span class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $log->action_badge_class }}">
                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $log->action_dot_class }}"></span>
                    <span>{{ $log->action_label }}</span>
                </span>
            </div>
            <p class="text-sm text-slate-600 break-words leading-relaxed">{{ $log->description }}</p>
            <div class="flex items-center gap-2 text-xs text-slate-400 mt-2 pt-2 border-t border-slate-50">
                <span class="font-mono">IP: {{ $log->ip_address ?? '-' }}</span>
                @if($log->role)
                    <span>&bull;</span>
                    <span class="capitalize font-medium text-slate-500">{{ $log->role }}</span>
                @endif
            </div>
        </div>
        @empty
        <div class="py-8 text-center text-slate-400 text-sm">Belum ada aktivitas tercatat.</div>
        @endforelse
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">Waktu</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">Pengguna</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">Aksi</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Deskripsi</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="py-3 px-4 text-slate-500 whitespace-nowrap font-mono text-xs">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td class="py-3 px-4 whitespace-nowrap">
                        <p class="font-semibold text-slate-800">{{ $log->user?->name ?? 'Sistem / Tidak dikenal' }}</p>
                        @if($log->role)<p class="text-xs text-slate-400 capitalize">{{ $log->role }}</p>@endif
                    </td>
                    <td class="py-3 px-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $log->action_badge_class }}">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $log->action_dot_class }}"></span>
                            <span>{{ $log->action_label }}</span>
                        </span>
                    </td>
                    <td class="py-3 px-4 text-slate-600 break-words min-w-[220px]">{{ $log->description }}</td>
                    <td class="py-3 px-4 text-slate-400 font-mono text-xs whitespace-nowrap">{{ $log->ip_address ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $logs->links() }}</div>
</div>
</x-app-layout>
