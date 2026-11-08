<x-app-layout>
@section('title', 'Hari Libur Operasional')
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center shadow-md shadow-amber-500/20 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                Hari Libur Operasional
            </h2>
            <p class="text-sm text-slate-500 mt-1">Kelola hari libur rutin mingguan dan daftar tanggal libur khusus/nasional toko.</p>
        </div>
    </div>
</x-slot>

<div class="space-y-6">
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
            <div class="flex items-center gap-2 font-semibold text-sm mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                Perhatian: Terdapat kesalahan pengisian data
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pengaturan Hari Libur Rutin Mingguan -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Hari Libur Rutin Mingguan</h3>
                        <p class="text-xs text-slate-500">Pilih hari kerja dalam sepekan di mana toko libur secara berkala.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 bg-slate-50 border border-slate-100 rounded-xl p-3 my-4 leading-relaxed">
                    Karyawan <strong>tidak perlu melakukan presensi (Clock-In)</strong> pada hari yang ditandai sebagai libur rutin. Sistem otomatis mencatat status sebagai <span class="text-emerald-700 font-semibold">Libur</span> tanpa mengurangi persentase kehadiran atau tercatat mangkir/alpa.
                </p>

                <form method="POST" action="{{ route('holidays.update-weekly') }}" id="form-weekly-holidays">
                    @csrf
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 my-4">
                        @foreach($dayOptions as $dayCode => $dayName)
                            @php
                                $isChecked = in_array((string)$dayCode, $weeklyHolidays, true);
                            @endphp
                            <label class="relative flex items-center justify-between p-3 rounded-xl border {{ $isChecked ? 'border-amber-300 bg-amber-50/60 text-amber-950 font-semibold' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }} cursor-pointer transition-all select-none">
                                <span class="text-xs sm:text-sm">{{ $dayName }}</span>
                                <input type="checkbox" name="weekly_holidays[]" value="{{ $dayCode }}" {{ $isChecked ? 'checked' : '' }} class="w-4 h-4 rounded text-amber-600 border-slate-300 focus:ring-amber-500 transition-all">
                            </label>
                        @endforeach
                    </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-400">Centang hari libur lalu tekan simpan</span>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold text-xs sm:text-sm hover:bg-indigo-700 shadow-md shadow-indigo-500/20 transition-all flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Simpan Hari Rutin
                </button>
            </div>
            </form>
        </div>

        <!-- Form Tambah Tanggal Libur Khusus / Nasional -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Tambah Tanggal Libur Khusus</h3>
                        <p class="text-xs text-slate-500">Tetapkan tanggal merah kalender atau cuti/libur toko tertentu.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('holidays.store') }}" class="space-y-4 my-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Libur <span class="text-rose-500">*</span></label>
                        <input type="date" name="date" value="{{ old('date') }}" required class="w-full rounded-xl border-slate-200 text-sm shadow-2xs focus:border-indigo-500 focus:ring-indigo-200">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Nama Libur <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Hari Kemerdekaan RI / Idul Fitri" required class="w-full rounded-xl border-slate-200 text-sm shadow-2xs focus:border-indigo-500 focus:ring-indigo-200">
                    </div>

                    <div class="pt-3 flex justify-end">
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-semibold text-xs sm:text-sm hover:from-emerald-600 hover:to-teal-700 shadow-md shadow-emerald-500/20 transition-all flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah Hari Libur
                        </button>
                    </div>
                </form>
            </div>

            <p class="text-[11px] text-slate-400 mt-2">
                * Karyawan pada tanggal ini otomatis dibebaskan dari kewajiban presensi masuk.
            </p>
        </div>
    </div>

    <!-- Tabel Daftar Hari Libur Khusus / Nasional -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Daftar Tanggal Libur Khusus & Nasional</h3>
                <p class="text-xs text-slate-500">Seluruh tanggal libur kalender yang terdaftar di sistem toko.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-slate-50 px-3 py-1 rounded-full border border-slate-200/60 self-start sm:self-auto">
                Total: {{ $holidays->total() }} Tanggal
            </span>
        </div>

        <!-- Mobile: Card List (< md) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($holidays as $h)
            @php
                $isToday = $h->date->isToday();
                $isPast = $h->date->isPast() && !$isToday;
            @endphp
            <div class="p-4 space-y-2 hover:bg-slate-50/50 transition-colors">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-slate-800 text-sm">{{ $h->date->format('d/m/Y') }}</span>
                        <span class="text-xs text-slate-500 font-medium">({{ $h->date->translatedFormat('l') }})</span>
                    </div>
                    @if($isToday)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 shadow-2xs shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span>
                            Hari Ini
                        </span>
                    @elseif($isPast)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-500 shrink-0">
                            Sudah Lewat
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                            Mendatang
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <p class="font-medium text-slate-800 text-sm">{{ $h->name }}</p>
                    <form method="POST" action="{{ route('holidays.destroy', $h) }}" onsubmit="return confirmForm(this, 'Yakin ingin menghapus hari libur {{ $h->name }} ({{ $h->date->format('d/m/Y') }})?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="py-12 text-center text-slate-400">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="font-medium text-slate-600">Belum ada tanggal libur khusus</p>
                <p class="text-xs text-slate-400 mt-0.5">Tambahkan tanggal libur nasional atau khusus menggunakan formulir di atas.</p>
            </div>
            @endforelse
        </div>

        <!-- Desktop: Table (>= md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/70 border-b border-slate-100 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-6 text-left">Tanggal</th>
                        <th class="py-3 px-6 text-left">Hari</th>
                        <th class="py-3 px-6 text-left">Keterangan Libur</th>
                        <th class="py-3 px-6 text-center">Status</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($holidays as $h)
                    @php
                        $isToday = $h->date->isToday();
                        $isPast = $h->date->isPast() && !$isToday;
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-6 font-semibold text-slate-800 font-mono">
                            {{ $h->date->format('d/m/Y') }}
                        </td>
                        <td class="py-3.5 px-6 text-slate-600">
                            {{ $h->date->translatedFormat('l') }}
                        </td>
                        <td class="py-3.5 px-6">
                            <span class="font-medium text-slate-800">{{ $h->name }}</span>
                        </td>
                        <td class="py-3.5 px-6 text-center">
                            @if($isToday)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span>
                                    Hari Ini
                                </span>
                            @elseif($isPast)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-500">
                                    Sudah Lewat
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Mendatang
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-6 text-center">
                            <form method="POST" action="{{ route('holidays.destroy', $h) }}" onsubmit="return confirmForm(this, 'Yakin ingin menghapus hari libur {{ $h->name }} ({{ $h->date->format('d/m/Y') }})?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="font-medium text-slate-600">Belum ada tanggal libur khusus</p>
                            <p class="text-xs text-slate-400 mt-0.5">Tambahkan tanggal libur nasional atau khusus menggunakan formulir di atas.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($holidays->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $holidays->links() }}
        </div>
        @endif
    </div>
</div>
</x-app-layout>
