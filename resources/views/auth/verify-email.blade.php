<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold tracking-tight text-ink">Verifikasi Email</h1>
        <p class="mt-1.5 text-sm leading-5 text-ink-muted">
            Sebelum melanjutkan, silakan verifikasi alamat email Anda melalui tautan yang telah kami kirimkan. Jika belum menerima email, Anda dapat meminta kirim ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <x-alert type="success" class="mb-4" :dismissible="false">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </x-alert>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}" data-loading>
            @csrf
            <button type="submit" class="ui-btn ui-btn-primary w-full sm:w-auto">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="ui-btn ui-btn-secondary w-full sm:w-auto">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
