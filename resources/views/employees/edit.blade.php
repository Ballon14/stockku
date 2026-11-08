<x-app-layout>
@section('title', 'Edit Karyawan')
<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('employees.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm" title="Kembali">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Karyawan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi jabatan, gaji pokok, dan shift {{ $employee->nama }}</p>
        </div>
    </div>
</x-slot>
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <p class="font-semibold mb-1">Terdapat kesalahan pengisian data:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $employee->nama) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                        @error('nama')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan <span class="text-rose-500">*</span></label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                        @error('jabatan')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">No. Kontak</label>
                        <input type="text" name="no_kontak" value="{{ old('no_kontak', $employee->no_kontak) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                        @error('no_kontak')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email Karyawan</label>
                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">
                        @error('email')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Masuk <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', optional($employee->tanggal_masuk)->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                        @error('tanggal_masuk')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                    <textarea name="alamat" rows="2" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200">{{ old('alamat', $employee->alamat) }}</textarea>
                    @error('alamat')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <hr class="border-slate-200">
                <div class="mb-2">
                    <h3 class="text-sm font-semibold text-slate-800">Akun Login (Wajib)</h3>
                    <p class="text-xs text-slate-500">Akun login untuk mengakses sistem POS dan absensi.</p>
                </div>
                <div class="space-y-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email Akun <span class="text-rose-500">*</span></label>
                        <input type="email" name="user_email" value="{{ old('user_email', $employee->user?->email) }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                        @error('user_email')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru {{ $employee->user ? '(kosongkan jika tidak diubah)' : '<span class="text-rose-500">*</span>' }}</label>
                        <input type="password" name="user_password" placeholder="{{ $employee->user ? 'Minimal 8 karakter jika ingin diubah' : 'Minimal 8 karakter' }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" {{ $employee->user ? '' : 'required' }}>
                        @error('user_password')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Role <span class="text-rose-500">*</span></label>
                        <select name="user_role" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-200" required>
                            <option value="karyawan" {{ old('user_role', $employee->user?->roles->first()?->name ?? 'karyawan') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                            <option value="kasir" {{ old('user_role', $employee->user?->roles->first()?->name) == 'kasir' ? 'selected' : '' }}>Kasir</option>
                            <option value="admin" {{ old('user_role', $employee->user?->roles->first()?->name) == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('user_role')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <a href="{{ route('employees.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl text-sm font-medium hover:bg-slate-200 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all">Perbarui</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
