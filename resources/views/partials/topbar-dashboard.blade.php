@php
    $isAdmin = auth('admin')->check();
    $user = $isAdmin ? auth('admin')->user() : auth('pengelola')->user();
    $roleLabel = $isAdmin ? 'Administrator' : ($user?->jabatan ?? 'Pengelola Kantin');
@endphp

<header class="nav-dark sticky top-0 z-30 h-18 glass-surface border-b border-line/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button
            type="button"
            @click="mobileOpen = true"
            aria-label="Buka menu navigasi"
            class="lg:hidden inline-flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface text-ink hover:bg-surface-muted cursor-pointer"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="4" x2="20" y1="6" y2="6" />
                <line x1="4" x2="20" y1="12" y2="12" />
                <line x1="4" x2="20" y1="18" y2="18" />
            </svg>
        </button>

        <div class="hidden sm:block truncate">
            <p class="text-xs font-medium text-ink-muted">{{ tanggal_id(now(), 'l, d F Y') }}</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        @if (! $isAdmin && $user?->kantin && Route::has('pengelola.kantin.toggle'))
            <form action="{{ route('pengelola.kantin.toggle') }}" method="POST">
                @csrf
                @method('PATCH')
                <button
                    type="submit"
                    class="min-h-[44px] px-3.5 py-1.5 rounded-xl border border-line bg-surface hover:bg-surface-muted text-xs font-semibold inline-flex items-center gap-2 transition-colors cursor-pointer"
                    title="Ubah status buka/tutup kantin"
                >
                    <span class="h-2 w-2 rounded-full {{ $user->kantin->status === 'buka' ? 'bg-success' : 'bg-danger' }}"></span>
                    <span class="text-ink">{{ $user->kantin->status === 'buka' ? 'Buka' : 'Tutup' }}</span>
                    <span class="hidden sm:inline text-ink-muted font-normal">· ubah status</span>
                </button>
            </form>
        @endif

        <x-theme-toggle />

        <div class="flex items-center gap-2.5 pl-3 border-l border-line">
            <div class="h-10 w-10 rounded-xl bg-brand-soft text-brand-soft-text font-display font-bold text-sm flex items-center justify-center shrink-0">
                {{ strtoupper(substr($user?->nama ?? 'U', 0, 1)) }}
            </div>
            <div class="hidden md:block leading-tight">
                <p class="text-sm font-semibold text-ink max-w-[160px] truncate">{{ $user?->nama }}</p>
                <p class="text-xs text-ink-muted truncate">{{ $roleLabel }}</p>
            </div>
        </div>
    </div>
</header>

