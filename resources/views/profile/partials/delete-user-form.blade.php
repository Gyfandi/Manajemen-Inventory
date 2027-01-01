<section class="space-y-4">
    <header>
        <h2 class="text-base font-semibold text-red-800">Hapus Akun</h2>
        <p class="mt-1 text-sm text-ink-muted">
            Setelah akun dihapus, seluruh data yang terhubung akan dihapus secara permanen. Pastikan Anda telah mengunduh informasi penting sebelum melanjutkan.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus Akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-ink">Yakin ingin menghapus akun Anda?</h2>

            <p class="mt-1.5 text-sm leading-5 text-ink-muted">
                Masukkan password Anda untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <div class="mt-5">
                <x-input-label for="delete_account_password" value="Password" class="sr-only" />
                <x-text-input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    placeholder="Masukkan password konfirmasi"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-danger-button>Ya, Hapus Akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
