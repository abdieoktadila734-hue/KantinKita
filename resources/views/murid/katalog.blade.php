<x-layouts.murid title="Papan Menu & Stok">
    <div
        x-data="stockBoard({
            url: '{{ route('murid.katalog.stok') }}',
            initialUpdatedAt: @js(now()->toIso8601String())
        })"
        class="space-y-8"
    >
        {{-- Hero --}}
        <section class="stock-board-hero relative overflow-hidden rounded-3xl p-6 sm:p-8 lg:p-10 text-ink shadow-elevated">
            <div class="absolute -right-16 -top-16 w-72 h-72 rounded-full bg-on-brand/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -left-12 -bottom-20 w-64 h-64 rounded-full bg-on-brand/10 blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 bg-mint-pattern opacity-20 pointer-events-none"></div>

            <div class="relative z-10 grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="stock-board-live-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full backdrop-blur-md text-xs font-bold">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-current opacity-50"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-current"></span>
                        </span>
                        <span>Papan stok live · Diperbarui otomatis</span>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-ink-secondary">Halo, {{ $murid->nama }} · {{ $murid->kelas }}</p>
                        <h1 class="mt-2 text-3xl sm:text-4xl lg:text-5xl font-display font-extrabold text-ink leading-[1.1]">
                            Cek stok dulu,<br class="hidden sm:block"> baru jajan.
                        </h1>
                        <p class="mt-3 text-sm sm:text-base text-ink-secondary max-w-xl leading-relaxed">
                            Lihat sisa stok setiap menu secara langsung. Datang ke stan favoritmu, bayar tunai, dan nikmati istirahat tanpa tebak-tebakan.
                        </p>
                    </div>

                    @if ($pengumuman->isNotEmpty())
                        @php $terbaru = $pengumuman->first(); @endphp
                        <div class="p-4 rounded-2xl bg-surface-muted border border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-ink-muted">
                                    Info {{ $terbaru->kantin?->nama_kantin ?? 'Semua Kantin' }}
                                </span>
                                <p class="text-sm font-semibold text-ink truncate">{{ $terbaru->judul }}</p>
                            </div>
                            <a href="{{ route('murid.pengumuman.index') }}" class="stock-board-cta shrink-0 min-h-[44px] inline-flex items-center justify-center text-xs font-bold px-3.5 py-2 rounded-xl transition-colors">
                                Lihat Info
                            </a>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5">
                    <div class="stock-board-summary rounded-3xl border p-5 sm:p-6 shadow-card">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Papan Menu</p>
                                <p class="mt-1 text-3xl font-display font-bold text-ink tabular-nums">{{ $menus->total() }}</p>
                                <p class="text-xs text-ink-secondary">menu sesuai filter saat ini</p>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-brand-soft text-brand-soft-text flex items-center justify-center">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M6 7v13M18 7v13M9 11h6M9 15h6" />
                                    <path d="M8 3h8" />
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-line space-y-3">
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="text-ink-secondary">Diperbarui pukul</span>
                                <span class="font-mono font-bold text-ink" x-text="updatedLabel">{{ now()->format('H:i') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="text-ink-secondary">Favorit tersimpan</span>
                                <span class="font-mono font-bold text-ink">{{ count($favoritIds) }}</span>
                            </div>
                            <a href="{{ route('murid.favorit.index') }}" class="stock-board-cta min-h-[44px] w-full inline-flex items-center justify-center gap-2 rounded-xl text-sm font-bold transition-colors">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                </svg>
                                Buka Favorit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Status kantin --}}
        <section aria-label="Status kantin">
            <div class="flex items-center gap-3 overflow-x-auto pb-2">
                <a
                    href="{{ route('murid.katalog', array_filter(['q' => $search, 'kategori_id' => $kategoriId, 'sort' => $sort, 'ketersediaan' => $ketersediaan])) }}"
                    class="shrink-0 min-h-[48px] px-4 py-2.5 rounded-2xl border text-sm font-semibold inline-flex items-center gap-2 transition-all {{ ! $kantinId ? 'bg-brand text-on-brand border-brand shadow-xs' : 'bg-surface border-line text-ink hover:bg-surface-muted' }}"
                >
                    <span class="h-2 w-2 rounded-full {{ ! $kantinId ? 'bg-on-brand' : 'bg-ink-muted' }}"></span>
                    Semua Kantin
                </a>

                @foreach ($kantins as $kantin)
                    @php
                        $isActive = (int) $kantinId === (int) $kantin->id;
                        $status = $kantin->status_operasional;
                    @endphp
                    <a
                        href="{{ route('murid.katalog', array_filter(['kantin_id' => $kantin->id, 'q' => $search, 'kategori_id' => $kategoriId, 'sort' => $sort, 'ketersediaan' => $ketersediaan])) }}"
                        x-data="{
                            get live() {
                                return $store.stock.kantin({{ $kantin->id }}) || { open: @js($status['open']), label: @js($status['label']) };
                            }
                        }"
                        class="shrink-0 min-h-[48px] px-4 py-2 rounded-2xl border inline-flex items-center gap-3 transition-all {{ $isActive ? 'bg-brand-soft border-brand text-brand-soft-text shadow-xs' : 'bg-surface border-line text-ink hover:bg-surface-muted' }}"
                    >
                        <div class="text-left">
                            <span class="block text-sm font-semibold leading-tight">{{ $kantin->nama_kantin }}</span>
                            @if ($kantin->jam_buka && $kantin->jam_tutup)
                                <span class="block text-[11px] text-ink-muted font-mono">
                                    {{ substr($kantin->jam_buka, 0, 5) }}–{{ substr($kantin->jam_tutup, 0, 5) }} WIB
                                </span>
                            @endif
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border" :class="live.open ? 'bg-brand-soft text-brand-soft-text border-brand/25' : 'bg-ink-muted/10 text-ink-muted border-ink-muted/20'">
                            <span class="relative flex h-1.5 w-1.5">
                                <span x-show="live.open" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-50"></span>
                                <span class="relative inline-flex rounded-full h-1.5 w-1.5" :class="live.open ? 'bg-brand' : 'bg-ink-muted'"></span>
                            </span>
                            <span x-text="live.open ? 'Buka' : 'Tutup'"></span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Filter --}}
        <section class="rounded-3xl bg-surface border border-line p-4 sm:p-5 shadow-card space-y-4" aria-label="Filter menu">
            <form action="{{ route('murid.katalog') }}" method="GET" @submit="loading = true" class="space-y-4">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
                    <div class="lg:col-span-5 relative">
                        <label for="q" class="sr-only">Cari menu</label>
                        <svg class="w-4 h-4 text-ink-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input
                            id="q"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari menu, mis. dimsum atau baso..."
                            class="w-full min-h-[44px] pl-10 pr-4 rounded-xl bg-surface-muted/60 border border-line text-sm text-ink placeholder:text-ink-muted focus:bg-surface focus:border-brand transition-colors"
                        />
                    </div>

                    <div class="lg:col-span-3">
                        <label for="kantin_id" class="sr-only">Pilih kantin</label>
                        <select id="kantin_id" name="kantin_id" class="w-full min-h-[44px] px-3.5 rounded-xl bg-surface-muted/60 border border-line text-sm text-ink">
                            <option value="">Semua Kantin</option>
                            @foreach ($kantins as $kantin)
                                <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="sort" class="sr-only">Urutkan menu</label>
                        <select id="sort" name="sort" onchange="this.form.submit()" class="w-full min-h-[44px] px-3.5 rounded-xl bg-surface-muted/60 border border-line text-sm text-ink">
                            <option value="">Rekomendasi</option>
                            <option value="nama" @selected($sort === 'nama')>Nama A–Z</option>
                            <option value="harga_asc" @selected(in_array($sort, ['harga_asc', 'termurah'], true))>Harga Termurah</option>
                            <option value="harga_desc" @selected(in_array($sort, ['harga_desc', 'termahal'], true))>Harga Termahal</option>
                            <option value="stok_desc" @selected(in_array($sort, ['stok_desc', 'stok_terbanyak'], true))>Stok Terbanyak</option>
                            <option value="stok_asc" @selected(in_array($sort, ['stok_asc', 'stok_tersedikit'], true))>Stok Tersedikit</option>
                        </select>
                    </div>

                    <div class="lg:col-span-1 flex">
                        <button type="submit" class="w-full min-h-[44px] rounded-xl bg-brand hover:bg-brand-hover text-on-brand text-sm font-semibold transition-colors cursor-pointer">
                            Cari
                        </button>
                    </div>
                </div>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        <a
                            href="{{ route('murid.katalog', array_filter(['q' => $search, 'kantin_id' => $kantinId, 'sort' => $sort, 'ketersediaan' => $ketersediaan])) }}"
                            class="shrink-0 min-h-[44px] px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold border transition-colors inline-flex items-center {{ ! $kategoriId ? 'bg-brand text-on-brand border-brand' : 'bg-surface border-line text-ink-secondary hover:text-ink hover:bg-surface-muted' }}"
                        >
                            Semua Kategori
                        </a>
                        @foreach ($kategoris as $kat)
                            <a
                                href="{{ route('murid.katalog', array_filter(['kategori_id' => $kat->id, 'kantin_id' => $kantinId, 'q' => $search, 'sort' => $sort, 'ketersediaan' => $ketersediaan])) }}"
                                class="shrink-0 min-h-[44px] px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold border transition-colors inline-flex items-center {{ (int) $kategoriId === (int) $kat->id ? 'bg-brand text-on-brand border-brand' : 'bg-surface border-line text-ink-secondary hover:text-ink hover:bg-surface-muted' }}"
                            >
                                {{ $kat->nama_kategori }}
                            </a>
                        @endforeach
                    </div>

                    <label class="inline-flex items-center gap-3 min-h-[44px] cursor-pointer select-none shrink-0">
                        <input
                            type="checkbox"
                            name="ketersediaan"
                            value="tersedia"
                            onchange="this.form.submit()"
                            @checked($ketersediaan === 'tersedia')
                            class="peer sr-only"
                        />
                        <span class="relative h-6 w-11 rounded-full bg-surface-muted border border-line transition-colors peer-checked:bg-brand peer-checked:border-brand after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:h-5 after:w-5 after:rounded-full after:bg-surface after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></span>
                        <span class="text-sm font-medium text-ink-secondary">Hanya yang tersedia</span>
                    </label>
                </div>
            </form>
        </section>

        {{-- Board header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <h2 class="text-xl sm:text-2xl font-display font-bold text-ink">Papan stok kantin</h2>
                <p class="mt-1 text-sm text-ink-secondary">
                    Menampilkan {{ $menus->count() }} dari {{ $menus->total() }} menu.
                    <span class="font-semibold text-brand">Stok diperbarui otomatis setiap 30 detik.</span>
                </p>
            </div>
            <div class="inline-flex items-center gap-2 text-xs text-ink-muted" role="status" aria-live="polite">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-50"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand"></span>
                </span>
                <span>Diperbarui pukul <span class="font-mono font-semibold text-ink" x-text="updatedLabel">{{ now()->format('H:i') }}</span></span>
                <span x-show="failed" x-cloak class="text-warning font-semibold">· gagal memperbarui</span>
            </div>
        </div>

        {{-- Skeleton --}}
        <div x-show="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" aria-hidden="true">
            <x-skeleton-card />
            <x-skeleton-card />
            <x-skeleton-card />
            <x-skeleton-card />
            <x-skeleton-card />
            <x-skeleton-card />
            <x-skeleton-card />
            <x-skeleton-card />
        </div>

        {{-- Menu grid --}}
        <div x-show="!loading" x-cloak>
            @if ($menus->isEmpty())
                <x-empty-state
                    title="Menu tidak ditemukan"
                    description="Coba ubah kata kunci, kategori, kantin, atau matikan filter ketersediaan untuk melihat semua menu."
                >
                    <x-slot:action>
                        <x-button :href="route('murid.katalog')">Reset Filter</x-button>
                    </x-slot:action>
                </x-empty-state>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($menus as $menu)
                        <x-menu-card
                            :menu="$menu"
                            :favorited="in_array($menu->id, $favoritIds, true)"
                            :favoriteUrl="route('murid.favorit.toggle', $menu)"
                        />
                    @endforeach
                </div>

                @if ($menus->hasPages())
                    <div class="mt-8">
                        {{ $menus->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.murid>
