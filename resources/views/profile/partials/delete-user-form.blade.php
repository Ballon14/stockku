<section class="space-y-4">
    <div class="flex items-center gap-2.5">
        <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </span>
        <h3 class="font-bold text-slate-800 text-sm">
            Zona Bahaya Akun
        </h3>
    </div>

    @if($user->hasRole('admin'))
        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
            <div class="flex items-start gap-2.5 text-xs text-slate-600">
                <svg class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <div class="leading-relaxed">
                    <strong class="text-slate-800">Akun Administrator Terproteksi:</strong> Akun Administrator (Owner) memiliki proteksi sistem dan tidak dapat dihapus secara mandiri demi kelangsungan operasional toko.
                </div>
            </div>
        </div>
    @else
        <p class="text-xs text-slate-500 leading-relaxed">
            Setelah akun Anda dihapus, seluruh hak akses dan sesi login Anda akan dicabut secara permanen.
        </p>

        <button
            type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center gap-2 px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold transition-colors shadow-2xs"
        >
            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            Hapus Akun Pengguna
        </button>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')

                <div class="flex items-center gap-3 mb-3">
                    <span class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Konfirmasi Hapus Akun
                        </h2>
                        <p class="text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Apakah Anda yakin ingin menghapus akun ini secara permanen? Masukkan kata sandi akun Anda untuk mengonfirmasi penghapusan.
                </p>

                <div class="mb-4">
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Akun</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 text-sm focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition-all bg-white"
                        placeholder="Ketik kata sandi Anda"
                    />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition-colors">
                        Batal
                    </button>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs shadow-md shadow-rose-500/20 transition-colors">
                        Ya, Hapus Akun Ini
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
</section>
