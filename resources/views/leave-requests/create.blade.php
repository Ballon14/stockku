<x-app-layout>
@section('title', 'Buat Pengajuan Baru')
<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('leave-requests.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm" title="Kembali">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Buat Pengajuan Izin/Sakit/Cuti</h2>
            <p class="text-xs text-slate-500 mt-0.5">Formulir pengajuan ketidakhadiran kerja karyawan</p>
        </div>
    </div>
</x-slot>

<div class="max-w-xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <form method="POST" action="{{ route('leave-requests.store') }}" onsubmit="return confirmForm(this, leaveRequestSummary(this), { title: 'Konfirmasi Pengajuan', confirmText: 'Ya, Kirim Pengajuan' })">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Pengajuan <span class="text-rose-500">*</span></label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis" value="izin" {{ old('jenis') == 'izin' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500" required>
                            <span class="text-sm font-medium text-slate-700">Izin</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis" value="sakit" {{ old('jenis') == 'sakit' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm font-medium text-slate-700">Sakit</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis" value="cuti" {{ old('jenis') == 'cuti' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm font-medium text-slate-700">Cuti</span>
                        </label>
                    </div>
                    @error('jenis') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                        @error('tanggal_mulai') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Selesai <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                        @error('tanggal_selesai') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan / Alasan</label>
                    <textarea name="keterangan" rows="4" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" placeholder="Tuliskan keterangan detail di sini...">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <a href="{{ route('leave-requests.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl text-sm font-medium hover:bg-slate-200 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function leaveRequestSummary(form) {
        const f = new FormData(form);
        const jenis = { izin: 'Izin', sakit: 'Sakit', cuti: 'Cuti' }[f.get('jenis')] || '-';
        const mulai = f.get('tanggal_mulai') || '-';
        const selesai = f.get('tanggal_selesai') || '-';
        const ket = f.get('keterangan') || '-';
        return 'Pastikan data sudah benar:\n\nJenis\t\t: ' + jenis + '\nTanggal\t\t: ' + mulai + ' s/d ' + selesai + '\nKeterangan\t: ' + ket;
    }
</script>
</x-app-layout>
