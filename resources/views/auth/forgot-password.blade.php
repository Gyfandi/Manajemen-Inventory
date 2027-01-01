<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-ink">Lupa Password</h1>
        <p class="mt-1.5 text-sm leading-5 text-ink-muted">
            Masukkan alamat email yang terdaftar pada akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang password.
        </p>
    </div>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4" data-loading>
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input
                id="email"
                name="email"
                type="email"
                :value="old('email')"
                placeholder="nama@domain.com"
                required
                autofocus
                @class(['ui-input-error' => $errors->has('email')])
            />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" data-loading-text="Mengirim..." class="ui-btn ui-btn-primary w-full min-h-[44px]">
            <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
            <span data-label>Kirim Tautan Reset Password</span>
        </button>

        <div class="pt-2 text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-accent hover:text-accent-hover hover:underline">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Kembali ke halaman masuk</span>
            </a>
        </div>
    </form>
</x-guest-layout>
