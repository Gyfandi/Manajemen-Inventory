<div
    x-data
    x-show="$store.confirm.open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
    aria-describedby="confirm-modal-desc"
>
    <!-- Backdrop -->
    <div
        x-show="$store.confirm.open"
        x-transition:enter="ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="$store.confirm.close()"
        class="fixed inset-0 bg-ink/45"
        aria-hidden="true"
    ></div>

    <!-- Dialog -->
    <div
        x-show="$store.confirm.open"
        x-transition:enter="ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative z-10 w-full max-w-md rounded-xl border border-line bg-surface p-6 shadow-modal"
    >
        <div class="flex items-start gap-3.5">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-700" aria-hidden="true">
                <x-icon name="alert-triangle" class="h-5 w-5" />
            </span>
            <div class="min-w-0 flex-1">
                <h2 id="confirm-modal-title" class="text-base font-bold text-ink" x-text="$store.confirm.title"></h2>
                <p id="confirm-modal-desc" class="mt-1.5 text-sm leading-5 text-ink-muted" x-text="$store.confirm.message"></p>
            </div>
        </div>

        <form :action="$store.confirm.action" method="POST" class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end" data-loading>
            @csrf
            <input type="hidden" name="_method" :value="$store.confirm.method">
            <button
                type="button"
                data-confirm-cancel
                @click="$store.confirm.close()"
                class="ui-btn ui-btn-secondary w-full sm:w-auto"
            >
                Batal
            </button>
            <button
                type="submit"
                data-loading-text="Menghapus..."
                class="ui-btn ui-btn-danger w-full sm:w-auto"
            >
                <x-icon name="spinner" class="hidden h-4 w-4 animate-spin" data-spinner />
                <span data-label x-text="$store.confirm.confirmLabel"></span>
            </button>
        </form>
    </div>
</div>
