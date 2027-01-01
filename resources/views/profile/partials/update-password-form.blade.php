<section>
    <header class="mb-5">
        <h2 class="text-base font-semibold text-ink">Ubah Password</h2>
        <p class="mt-1 text-sm text-ink-muted">Gunakan password yang kuat dan unik untuk menjaga keamanan akun.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4" data-loading>
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Password Saat Ini" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="Password Baru" />
            <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Konfirmasi Password Baru" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
            <x-primary-button>Simpan Password</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-green-700"
                    role="status"
                >Password berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
