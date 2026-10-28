<x-app-layout>
@section('title', 'Detail Absensi - ' . $employee->nama)
<x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.attendance', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="p-2 text-slate-500 hover:text-slate-800 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Detail Absensi Karyawan</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $employee->nama }} &bull; {{ $employee->jabatan }}</p>
            </div>
        </div>
        <form method="GET" action="{{ route('reports.attendance.detail', $employee) }}" target="_blank">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
            <input type="hidden" name="export" value="pdf">
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-red-500/30 hover:shadow-red-500/50 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export PDF
            </button>
        </form>
    </div>
</x-slot>

<!-- Info Karyawan & Filter -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Profil Singkat Karyawan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 lg:col-span-1">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center text-xl font-bold shadow-md shadow-indigo-500/20">
                {{ strtoupper(substr($employee->nama, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <h3 class="text-base font-bold text-slate-800 truncate">{{ $employee->nama }}</h3>
                <p class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md inline-block mt-0.5">{{ $employee->jabatan }}</p>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs">
            <div class="flex justify-between text-slate-500">
                <span>Kontak:</span>
                <span class="font-medium text-slate-700">{{ $employee->no_kontak ?: '-' }}</span>
            </div>
            <div class="flex justify-between text-slate-500">
                <span>Tanggal Masuk:</span>
                <span class="font-medium text-slate-700">{{ $employee->tanggal_masuk ? \Carbon\Carbon::parse($employee->tanggal_masuk)->format('d/m/Y') : '-' }}</span>
            </div>
            <div class="flex justify-between text-slate-500">
                <span>Status Akun:</span>
                <span class="font-medium {{ $employee->is_active ? 'text-emerald-600' : 'text-rose-600' }}">
                    {{ $employee->is_active ? 'Aktif' : 'Non-Aktif' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Filter Periode Tanggal -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 lg:col-span-2 flex flex-col justify-between">
        <div>
            <h3 class="text-sm font-semibold text-slate-800 mb-3">Filter Rentang Tanggal Kalender</h3>
            <form method="GET" action="{{ route('reports.attendance.detail', $employee) }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[140px]">
                    <label class="text-xs font-medium text-slate-500">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full mt-1 rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="flex-1 min-w-[140px]">
                    <label class="text-xs font-medium text-slate-500">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full mt-1 rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow-md shadow-indigo-600/20 transition-all">
                    Tampilkan
                </button>
            </form>
        </div>
        <p class="text-xs text-slate-400 mt-4">
            * Menampilkan catatan kehadiran harian secara presisi berdasarkan kalender dari {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} sampai {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}.
        </p>
    </div>
</div>

<!-- 4 KPI Summary Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <!-- Total Hari -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <p class="text-xs font-medium text-slate-500">Total Hari Kalender</p>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $detail['summary']['total_days'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Hari evaluasi aktif</p>
    </div>

    <!-- Hadir -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <div class="flex items-center justify-between">
            <p class="text-xs font-medium text-emerald-600">Hadir</p>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $detail['summary']['attendance_percentage'] }}%</span>
        </div>
        <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $detail['summary']['hadir'] }} <span class="text-xs font-normal text-slate-400">hari</span></p>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2">
            <div class="h-full bg-emerald-500" style="width: {{ $detail['summary']['attendance_percentage'] }}%"></div>
        </div>
    </div>

    <!-- Izin / Sakit / Cuti -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <p class="text-xs font-medium text-amber-600">Izin / Sakit / Cuti</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ $detail['summary']['sakit'] + $detail['summary']['izin'] + $detail['summary']['cuti'] }} <span class="text-xs font-normal text-slate-400">hari</span></p>
        <div class="flex gap-2 text-[11px] text-slate-500 mt-1">
            <span>S: {{ $detail['summary']['sakit'] }}</span>
            <span>I: {{ $detail['summary']['izin'] }}</span>
            <span>C: {{ $detail['summary']['cuti'] }}</span>
        </div>
    </div>

    <!-- Alpha -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <p class="text-xs font-medium text-rose-600">Alpha / Tidak Hadir</p>
        <p class="text-2xl font-bold text-rose-600 mt-1">{{ $detail['summary']['alpha'] }} <span class="text-xs font-normal text-slate-400">hari</span></p>
        <p class="text-xs text-rose-500/80 mt-1">Tanpa keterangan</p>
    </div>
</div>

<!-- Tabel Rincian Absensi Harian -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 text-base">Rincian Kehadiran per Hari</h3>
        <span class="text-xs text-slate-500">Urutan: Terbaru ke Terlama</span>
    </div>

    <!-- Desktop: Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Hari, Tanggal</th>
                    <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Status</th>
                    <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Jam Masuk (Clock In)</th>
                    <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Jam Pulang (Clock Out)</th>
                    <th class="text-center py-3.5 px-4 font-semibold text-slate-600">Shift</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($detail['days'] as $day)
                <tr class="hover:bg-slate-50/70 transition-colors {{ $day['is_weekend'] ? 'bg-slate-50/30' : '' }}">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-slate-800">{{ $day['day_name'] }}, {{ $day['date_formatted'] }}</span>
                            @if($day['is_weekend'])
                                <span class="px-1.5 py-0.5 text-[10px] font-semibold bg-slate-100 text-slate-500 rounded">Akhir Pekan</span>
                            @endif
                        </div>
                    </td>
                    <td class="py-3 px-4 text-center">
                        @if($day['status'] === 'hadir')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                Hadir
                            </span>
                        @elseif($day['status'] === 'izin')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 mr-1.5"></span>
                                Izin
                            </span>
                        @elseif($day['status'] === 'sakit')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                Sakit
                            </span>
                        @elseif($day['status'] === 'cuti')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-1.5"></span>
                                Cuti
                            </span>
                        @elseif($day['status'] === 'alpha')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></span>
                                Alpha
                            </span>
                        @elseif($day['status'] === 'belum_berjalan')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                Belum Berlangsung
                            </span>
                        @elseif($day['status'] === 'belum_bergabung')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-400">
                                Belum Bergabung
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-center font-mono text-xs {{ $day['clock_in'] ? 'text-slate-800 font-semibold' : 'text-slate-300' }}">
                        {{ $day['clock_in'] ?: '-' }}
                    </td>
                    <td class="py-3 px-4 text-center font-mono text-xs {{ $day['clock_out'] ? 'text-slate-800 font-semibold' : 'text-slate-300' }}">
                        {{ $day['clock_out'] ?: '-' }}
                    </td>
                    <td class="py-3 px-4 text-center text-xs text-slate-600">
                        {{ $day['shift_name'] }}
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-500">
                        {{ $day['keterangan'] ?: '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada data untuk rentang tanggal ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
