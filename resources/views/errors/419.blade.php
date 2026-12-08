<x-layouts.guest title="Sesi Kedaluwarsa (419)">
    <div class="max-w-lg mx-auto py-14 text-center">
        <div class="rounded-3xl bg-surface border border-line shadow-elevated p-8 space-y-5">
            <span class="inline-flex px-3.5 py-1 rounded-full bg-warning-soft text-warning font-mono text-xs font-bold">ERROR 419</span>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink">Sesi Halaman Kedaluwarsa</h1>
            <p class="text-sm sm:text-base text-ink-secondary leading-relaxed">
                Demi keamanan, token formulir Anda telah kedaluwarsa. Silakan muat ulang halaman dan coba kembali.
            </p>
            <div class="pt-2 flex justify-center gap-3">
                <x-button :href="url()->previous()">Muat Ulang</x-button>
                <x-button :href="route('login')" variant="secondary">Ke Halaman Masuk</x-button>
            </div>
        </div>
    </div>
</x-layouts.guest>

