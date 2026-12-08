<x-layouts.guest title="Halaman Tidak Ditemukan (404)">
    <div class="max-w-lg mx-auto py-14 text-center">
        <div class="rounded-3xl bg-surface border border-line shadow-elevated p-8 space-y-5">
            <span class="inline-flex px-3.5 py-1 rounded-full bg-warning-soft text-warning font-mono text-xs font-bold">ERROR 404</span>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink">Halaman Tidak Ditemukan</h1>
            <p class="text-sm sm:text-base text-ink-secondary leading-relaxed">
                Tautan yang Anda buka mungkin sudah berpindah atau data yang dicari tidak tersedia.
            </p>
            <div class="pt-2">
                <x-button :href="route('home')">Kembali ke Beranda</x-button>
            </div>
        </div>
    </div>
</x-layouts.guest>

