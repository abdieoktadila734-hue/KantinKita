<x-layouts.guest title="Akses Ditolak (403)">
    <div class="max-w-lg mx-auto py-14 text-center">
        <div class="rounded-3xl bg-surface border border-line shadow-elevated p-8 space-y-5">
            <span class="inline-flex px-3.5 py-1 rounded-full bg-danger-soft text-danger font-mono text-xs font-bold">ERROR 403</span>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink">Akses Tidak Diizinkan</h1>
            <p class="text-sm sm:text-base text-ink-secondary leading-relaxed">
                {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki wewenang untuk membuka halaman atau mengelola data pada area ini.' }}
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <x-button :href="route('home')">Kembali ke Beranda Saya</x-button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <x-button type="submit" variant="secondary">Ganti Akun</x-button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.guest>

