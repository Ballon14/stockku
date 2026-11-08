<x-app-layout>
@section('title', 'Detail Absensi - ' . $employee->nama)
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('reports.attendance', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="shrink-0 p-2 text-slate-500 hover:text-slate-800 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors shadow-sm" title="Kembali ke Laporan Absensi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div class="min-w-0">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-800 truncate">Detail Absensi Karyawan</h2>
                <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $employee->nama }} &bull; {{ $employee->jabatan }}</p>
            </div>
        </div>
        <form method="GET" action="{{ route('reports.attendance.detail', $employee) }}" target="_blank" class="w-full sm:w-auto">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
            <input type="hidden" name="export" value="pdf">
            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 bg-gradient-to-r from-rose-500 to-rose-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-rose-500/25 hover:shadow-rose-500/40 active:scale-[0.98] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export PDF
            </button>
        </form>
    </div>
</x-slot>

<!-- Info Karyawan & Filter -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 mb-6">
    <!-- Profil Singkat Karyawan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5 lg:col-span-1 flex flex-col justify-between">
        <div class="flex items-center gap-3.5 sm:gap-4">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center text-lg sm:text-xl font-bold shadow-md shadow-indigo-500/20 shrink-0">
                {{ strtoupper(substr($employee->nama, 0, 2)) }}
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-base font-bold text-slate-800 truncate">{{ $employee->nama }}</h3>
                <p class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md inline-block mt-0.5 truncate max-w-full">{{ $employee->jabatan }}</p>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs">
            <div class="flex justify-between items-center text-slate-500">
                <span>Kontak:</span>
                <span class="font-medium text-slate-700 truncate max-w-[60%] text-right">{{ $employee->no_kontak ?: '-' }}</span>
            </div>
            <div class="flex justify-between items-center text-slate-500">
                <span>Tanggal Masuk:</span>
                <span class="font-medium text-slate-700">{{ $employee->tanggal_masuk ? \Carbon\Carbon::parse($employee->tanggal_masuk)->format('d/m/Y') : '-' }}</span>
            </div>
            <div class="flex justify-between items-center text-slate-500">
                <span>Status Akun:</span>
                <span class="font-medium {{ $employee->is_active ? 'text-emerald-600' : 'text-rose-600' }}">
                    {{ $employee->is_active ? 'Aktif' : 'Non-Aktif' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Filter Periode Tanggal -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5 lg:col-span-2 flex flex-col justify-between">
        <div>
            <h3 class="text-sm font-semibold text-slate-800 mb-3">Filter Rentang Tanggal Kalender</h3>
            <form method="GET" action="{{ route('reports.attendance.detail', $employee) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 sm:gap-4 items-end">
                <div class="sm:col-span-1 lg:col-span-5">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-1 lg:col-span-5">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-2 lg:col-span-2">
                    <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white rounded-xl text-sm font-semibold shadow-md shadow-indigo-600/20 transition-all flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Tampilkan</span>
                    </button>
                </div>
            </form>
        </div>
        <p class="text-xs text-slate-400 mt-3 leading-relaxed">
            * Menampilkan catatan kehadiran harian secara presisi berdasarkan kalender dari {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} sampai {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}.
        </p>
    </div>
</div>

<!-- 4 KPI Summary Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
    <!-- Total Hari -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3.5 sm:p-4 flex flex-col justify-between">
        <div>
            <p class="text-xs font-medium text-slate-500">Total Hari Kalender</p>
            <p class="text-xl sm:text-2xl font-bold text-slate-800 mt-1">{{ $detail['summary']['total_days'] }}</p>
        </div>
        <p class="text-[11px] sm:text-xs text-slate-400 mt-2">Kerja: {{ $detail['summary']['working_days'] }} | Libur: {{ $detail['summary']['libur'] }}</p>
    </div>

    <!-- Hadir -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3.5 sm:p-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-1">
                <p class="text-xs font-medium text-emerald-600">Hadir</p>
                <span class="text-[11px] sm:text-xs font-bold text-emerald-700 bg-emerald-50 px-1.5 sm:px-2 py-0.5 rounded-full shrink-0">{{ $detail['summary']['attendance_percentage'] }}%</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-emerald-600 mt-1">{{ $detail['summary']['hadir'] }} <span class="text-xs font-normal text-slate-400">hari</span></p>
        </div>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2">
            <div class="h-full bg-emerald-500 transition-all duration-300" style="width: {{ $detail['summary']['attendance_percentage'] }}%"></div>
        </div>
    </div>

    <!-- Izin / Sakit / Cuti -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3.5 sm:p-4 flex flex-col justify-between">
        <div>
            <p class="text-xs font-medium text-amber-600 truncate">Izin / Sakit / Cuti</p>
            <p class="text-xl sm:text-2xl font-bold text-amber-600 mt-1">{{ $detail['summary']['sakit'] + $detail['summary']['izin'] + $detail['summary']['cuti'] }} <span class="text-xs font-normal text-slate-400">hari</span></p>
        </div>
        <div class="flex flex-wrap gap-1 sm:gap-1.5 text-[10px] sm:text-[11px] text-slate-500 mt-2">
            <span class="bg-slate-50 px-1.5 py-0.5 rounded">S: {{ $detail['summary']['sakit'] }}</span>
            <span class="bg-slate-50 px-1.5 py-0.5 rounded">I: {{ $detail['summary']['izin'] }}</span>
            <span class="bg-slate-50 px-1.5 py-0.5 rounded">C: {{ $detail['summary']['cuti'] }}</span>
        </div>
    </div>

    <!-- Alpha -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3.5 sm:p-4 flex flex-col justify-between">
        <div>
            <p class="text-xs font-medium text-rose-600 truncate">Alpha / Tidak Hadir</p>
            <p class="text-xl sm:text-2xl font-bold text-rose-600 mt-1">{{ $detail['summary']['alpha'] }} <span class="text-xs font-normal text-slate-400">hari</span></p>
        </div>
        <p class="text-[11px] sm:text-xs text-rose-500/80 mt-2">Tanpa keterangan</p>
    </div>
</div>

<!-- Tabel & Card Rincian Absensi Harian -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-4 bg-white">
        <div>
            <h3 class="font-bold text-slate-800 text-sm sm:text-base">Rincian Kehadiran per Hari</h3>
            <p class="text-xs text-slate-400 mt-0.5">Catatan kehadiran lengkap dari kalender kerja</p>
        </div>
        <span class="text-xs text-slate-500 font-medium bg-slate-50 border border-slate-100 px-2.5 py-1 rounded-lg self-start sm:self-auto">Urutan: Terbaru ke Terlama</span>
    </div>

    <!-- Mobile View: Card List (md:hidden) -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($detail['days'] as $day)
        <div class="p-4 transition-colors hover:bg-slate-50/70 {{ $day['is_weekend'] ? 'bg-slate-50/40' : '' }}">
            <!-- Baris Atas: Tanggal & Badge Status -->
            <div class="flex items-start justify-between gap-2 mb-2.5">
                <div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="font-bold text-slate-800 text-sm">{{ $day['day_name'] }}, {{ $day['date_formatted'] }}</span>
                        @if($day['is_weekend'])
                            <span class="px-1.5 py-0.5 text-[10px] font-semibold bg-slate-200/70 text-slate-600 rounded">Akhir Pekan</span>
                        @endif
                    </div>
                    @if($day['shift_name'] && $day['shift_name'] !== '-')
                        <span class="inline-flex items-center text-[11px] font-medium text-slate-500 mt-0.5">
                            <svg class="w-3 h-3 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Shift: {{ $day['shift_name'] }}
                        </span>
                    @endif
                </div>
                <div class="shrink-0">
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
                    @elseif($day['status'] === 'libur')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                            Libur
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
                </div>
            </div>

            <!-- Jam Masuk & Jam Keluar Card Info -->
            <div class="grid grid-cols-2 gap-2 p-2.5 bg-slate-50/80 rounded-xl border border-slate-100/80 text-xs mb-2">
                <div class="flex items-center justify-between pr-2 border-r border-slate-200/60">
                    <span class="text-slate-500 text-[11px] flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Masuk:
                    </span>
                    <span class="font-mono font-semibold {{ $day['clock_in'] ? 'text-slate-800' : 'text-slate-400' }}">
                        {{ $day['clock_in'] ?: '-' }}
                    </span>
                </div>
                <div class="flex items-center justify-between pl-2">
                    <span class="text-slate-500 text-[11px] flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Pulang:
                    </span>
                    <span class="font-mono font-semibold {{ $day['clock_out'] ? 'text-slate-800' : 'text-slate-400' }}">
                        {{ $day['clock_out'] ?: '-' }}
                    </span>
                </div>
            </div>

            <!-- Keterangan (jika ada) -->
            @if($day['keterangan'])
            <div class="text-xs text-slate-500 flex items-start gap-1.5 bg-white p-2 rounded-lg border border-slate-100">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="break-words leading-relaxed">{{ $day['keterangan'] }}</span>
            </div>
            @endif
        </div>
        @empty
        <div class="py-8 text-center text-slate-400 text-sm">Tidak ada data untuk rentang tanggal ini.</div>
        @endforelse
    </div>

    <!-- Desktop View: Table (hidden md:block) -->
    <div class="hidden md:block overflow-x-auto">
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
                        @elseif($day['status'] === 'libur')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                            Libur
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