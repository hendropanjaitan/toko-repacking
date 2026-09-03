<section>
    <header class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
            <x-icon name="warning" class="h-5 w-5" />
        </span>
        <div>
            <h2 class="text-base font-bold text-slate-900">Hapus Akun</h2>
            <p class="mt-0.5 text-sm leading-relaxed text-slate-500">
                Setelah akun dihapus, seluruh data di dalamnya akan hilang permanen.
                Pastikan Anda sudah menyimpan data yang masih dibutuhkan.
            </p>
        </div>
    </header>

    <div class="mt-6">
        <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
            <x-icon name="trash" class="h-4 w-4" /> Hapus Akun
        </x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <x-icon name="warning" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Yakin ingin menghapus akun ini?</h2>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">
                        Seluruh data akan dihapus permanen. Masukkan password Anda untuk mengonfirmasi.
                    </p>
                </div>
            </div>

            <div class="mt-5">
                <x-input-label for="password" value="Password" class="sr-only" />
                <x-text-input id="password" name="password" type="password" class="block w-full" placeholder="Password" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-danger-button>Hapus Akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
