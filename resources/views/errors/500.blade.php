<x-layouts.guest title="Gangguan Server (500)">
    <div class="max-w-lg mx-auto py-14 text-center">
        <div class="rounded-3xl bg-surface border border-line shadow-elevated p-8 space-y-5">
            <span class="inline-flex px-3.5 py-1 rounded-full bg-danger-soft text-danger font-mono text-xs font-bold">ERROR 500</span>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink">Terjadi Kendala Sementara</h1>
            <p class="text-sm sm:text-base text-ink-secondary leading-relaxed">
                Maaf, sistem mengalami kesalahan internal saat memproses permintaan Anda. Silakan coba beberapa saat lagi.
            </p>
            <div class="pt-2">
                <x-button :href="route('home')">Kembali ke Beranda</x-button>
            </div>
        </div>
    </div>
</x-layouts.guest>

