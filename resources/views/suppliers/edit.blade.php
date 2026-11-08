<x-app-layout>
@section('title', 'Edit Supplier')
<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('suppliers.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors shadow-sm" title="Kembali">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Supplier</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui kontak dan informasi pemasok {{ $supplier->name }}</p>
        </div>
    </div>
</x-slot>
<div class="max-w-xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}">@csrf @method('PUT')
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-rose-500">*</span></label><input type="text" name="name" value="{{ old('name', $supplier->name) }}" class="w-full rounded-xl border-slate-200 text-sm" required>@error('name')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Kode <span class="text-rose-500">*</span></label><input type="text" name="code" value="{{ old('code', $supplier->code) }}" class="w-full rounded-xl border-slate-200 text-sm" required>@error('code')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Telepon</label><input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label><textarea name="address" rows="3" class="w-full rounded-xl border-slate-200 text-sm">{{ old('address', $supplier->address) }}</textarea></div>
            </div>
            <div class="flex gap-3 mt-6">
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl text-sm font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/30 transition-all">Perbarui</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
