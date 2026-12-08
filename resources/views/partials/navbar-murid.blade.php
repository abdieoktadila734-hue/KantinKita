@php
    $murid = auth('murid')->user();
@endphp

<header class="nav-dark sticky top-0 z-30 glass-surface border-b border-line/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-3">
        <div class="flex items-center gap-6">
            <a href="{{ route('murid.katalog') }}" class="shrink-0" aria-label="KantinKita — Katalog Menu">
                <x-brand-logo size="sm" />
            </a>

            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Murid">
                <a href="{{ route('murid.katalog') }}"
                   class="min-h-[44px] px-3.5 py-2 rounded-xl text-sm font-medium transition-colors inline-flex items-center {{ request()->routeIs('murid.katalog') ? 'bg-brand text-on-brand font-semibold' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}">
                    Papan Menu
                </a>
                <a href="{{ route('murid.favorit.index') }}"
                   class="min-h-[44px] px-3.5 py-2 rounded-xl text-sm font-medium transition-colors inline-flex items-center {{ request()->routeIs('murid.favorit.*') ? 'bg-brand text-on-brand font-semibold' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}">
                    Favorit
                </a>
                <a href="{{ route('murid.pengumuman.index') }}"
                   class="min-h-[44px] px-3.5 py-2 rounded-xl text-sm font-medium transition-colors inline-flex items-center {{ request()->routeIs('murid.pengumuman.*') ? 'bg-brand text-on-brand font-semibold' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}">
                    Pengumuman
                </a>
            </nav>
        </div>

        <form action="{{ route('murid.katalog') }}" method="GET" class="hidden lg:flex flex-1 max-w-sm" role="search">
            <div class="relative w-full">
                <svg class="w-4 h-4 text-ink-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari menu atau kantin..."
                    aria-label="Cari menu kantin"
                    class="w-full min-h-[44px] pl-10 pr-4 rounded-xl bg-surface-muted/75 border border-line text-sm text-ink placeholder:text-ink-muted focus:bg-surface focus:border-brand transition-colors"
                />
            </div>
        </form>

        <div class="flex items-center gap-2 sm:gap-3">
            <a
                href="{{ route('murid.favorit.index') }}"
                aria-label="Buka menu favorit"
                class="relative inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl border border-line bg-surface hover:bg-surface-muted text-ink-secondary hover:text-ink transition-colors"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                </svg>
            </a>

            <x-theme-toggle />

            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open"
                    aria-haspopup="true"
                    aria-label="Menu akun murid"
                    class="inline-flex items-center gap-2 min-h-[44px] pl-2.5 pr-3 rounded-xl border border-line bg-surface hover:bg-surface-muted transition-colors cursor-pointer"
                >
                    <span class="h-7 w-7 rounded-lg bg-brand-soft text-brand-soft-text font-display font-bold text-xs flex items-center justify-center">
                        {{ strtoupper(substr($murid?->nama ?? 'M', 0, 1)) }}
                    </span>
                    <span class="hidden sm:inline text-sm font-medium text-ink max-w-[110px] truncate">{{ $murid?->nama }}</span>
                    <svg class="w-4 h-4 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div
                    x-show="open"
                    x-cloak
                    x-transition.opacity.duration.150ms
                    class="absolute right-0 mt-2 w-64 rounded-2xl bg-surface border border-line shadow-elevated p-2 z-50"
                >
                    <div class="px-3 py-2 border-b border-line/70 mb-1">
                        <p class="text-sm font-semibold text-ink truncate">{{ $murid?->nama }}</p>
                        <p class="text-xs text-ink-muted font-mono">NIS {{ $murid?->nis }} · {{ $murid?->kelas }}</p>
                    </div>

                    <div class="md:hidden space-y-0.5 mb-1 pb-1 border-b border-line/70">
                        <a href="{{ route('murid.katalog') }}" class="block px-3 py-2.5 rounded-xl text-sm text-ink hover:bg-surface-muted">Papan Menu</a>
                        <a href="{{ route('murid.favorit.index') }}" class="block px-3 py-2.5 rounded-xl text-sm text-ink hover:bg-surface-muted">Menu Favorit</a>
                        <a href="{{ route('murid.pengumuman.index') }}" class="block px-3 py-2.5 rounded-xl text-sm text-ink hover:bg-surface-muted">Pengumuman</a>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-medium text-danger hover:bg-danger-soft transition-colors cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
