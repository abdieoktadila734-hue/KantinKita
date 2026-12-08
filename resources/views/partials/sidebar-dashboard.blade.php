@php
    $isAdmin = auth('admin')->check();
    $isPengelola = auth('pengelola')->check();
    $pengelola = $isPengelola ? auth('pengelola')->user()->loadMissing('kantin') : null;

    $navGroups = [];

    if ($isAdmin) {
        $navGroups = [
            [
                'heading' => 'Ringkasan',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
                    ['label' => 'Laporan Transaksi', 'route' => 'admin.laporan.transaksi', 'active' => 'admin.laporan.transaksi*', 'icon' => 'chart'],
                    ['label' => 'Laporan Menu', 'route' => 'admin.laporan.menu', 'active' => 'admin.laporan.menu*', 'icon' => 'menu'],
                    ['label' => 'Laporan Bahan Baku', 'route' => 'admin.laporan.bahan-baku', 'active' => 'admin.laporan.bahan-baku*', 'icon' => 'box'],
                    ['label' => 'Setoran Pemasok', 'route' => 'admin.laporan.setoran-pemasok', 'active' => 'admin.laporan.setoran-pemasok*', 'icon' => 'truck'],
                    ['label' => 'Rekap Kantin Utama', 'route' => 'admin.rekap-stok.index', 'active' => 'admin.rekap-stok.*', 'icon' => 'receipt'],
                ],
            ],
            [
                'heading' => 'Data Master',
                'items' => [
                    ['label' => 'Kantin', 'route' => 'admin.kantin.index', 'active' => 'admin.kantin.*', 'icon' => 'store'],
                    ['label' => 'Pengelola Kantin', 'route' => 'admin.pengelola-kantin.index', 'active' => 'admin.pengelola-kantin.*', 'icon' => 'users'],
                    ['label' => 'Pemasok', 'route' => 'admin.pemasok.index', 'active' => 'admin.pemasok.*', 'icon' => 'truck'],
                    ['label' => 'Data Murid', 'route' => 'admin.murid.index', 'active' => 'admin.murid.*', 'icon' => 'users'],
                    ['label' => 'Kategori Menu', 'route' => 'admin.kategori-menu.index', 'active' => 'admin.kategori-menu.*', 'icon' => 'tag'],
                    ['label' => 'Admin', 'route' => 'admin.admin.index', 'active' => 'admin.admin.*', 'icon' => 'shield'],
                ],
            ],
            [
                'heading' => 'Operasional',
                'items' => [
                    ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'active' => 'admin.pengumuman.*', 'icon' => 'megaphone'],
                ],
            ],
        ];
    } elseif ($isPengelola) {
        $navGroups = [
            [
                'heading' => 'Utama',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'pengelola.dashboard', 'active' => 'pengelola.dashboard', 'icon' => 'home'],
                    ['label' => 'Kasir Langsung', 'route' => 'pengelola.kasir.index', 'active' => 'pengelola.kasir.*', 'icon' => 'cashier'],
                ],
            ],
            [
                'heading' => 'Kantin Saya',
                'items' => [
                    ['label' => 'Daftar Menu', 'route' => 'pengelola.menu.index', 'active' => 'pengelola.menu.*', 'icon' => 'menu'],
                    ['label' => 'Transaksi', 'route' => 'pengelola.transaksi.index', 'active' => 'pengelola.transaksi.*', 'icon' => 'receipt'],
                ],
            ],
        ];
    }

    if ($isPengelola && $pengelola?->kantin?->nama_kantin === 'Kantin Utama') {
        $navGroups[1]['items'][] = [
            'label' => 'Hitung Stok Kantin Utama',
            'route' => 'pengelola.rekap-stok.index',
            'active' => 'pengelola.rekap-stok.*',
            'icon' => 'box',
        ];
    }
@endphp

<!-- Mobile Drawer Overlay -->
<div
    x-show="mobileOpen"
    x-cloak
    x-transition.opacity.duration.200ms
    @click="mobileOpen = false"
    class="fixed inset-0 z-40 bg-overlay backdrop-blur-xs lg:hidden"
></div>

<aside
    :class="[
        mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
        collapsed ? 'lg:w-20' : 'lg:w-72'
    ]"
    class="nav-dark fixed lg:sticky top-0 left-0 z-50 h-screen w-72 border-r flex flex-col transition-all duration-200 shrink-0"
    aria-label="Sidebar Navigasi"
>
    <div class="h-18 px-4 flex items-center justify-between border-b border-line shrink-0">
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('pengelola.dashboard') }}" class="overflow-hidden">
            <div x-show="!collapsed" class="truncate">
                <x-brand-logo size="sm" />
            </div>
            <div x-show="collapsed" x-cloak class="h-9 w-9 rounded-xl bg-brand text-on-brand flex items-center justify-center font-display font-bold">
                K
            </div>
        </a>

        <button
            type="button"
            @click="collapsed = !collapsed; localStorage.setItem('kantinkita_sidebar_collapsed', collapsed ? '1' : '0')"
            aria-label="Ciutkan atau lebarkan sidebar"
            class="hidden lg:inline-flex h-10 w-10 items-center justify-center rounded-xl text-ink-secondary hover:bg-surface-muted hover:text-ink cursor-pointer"
        >
            <svg class="w-5 h-5 transition-transform" :class="collapsed ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round">
                <path d="m15 18-6-6 6-6" />
            </svg>
        </button>

        <button
            type="button"
            @click="mobileOpen = false"
            aria-label="Tutup menu navigasi"
            class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl text-ink-secondary hover:bg-surface-muted cursor-pointer"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>
    </div>

    @if ($pengelola && $pengelola->kantin)
        <div x-show="!collapsed" class="mx-4 mt-4 p-3.5 rounded-2xl bg-brand-accent border border-line">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Kantin Aktif</p>
            <p class="mt-0.5 text-sm font-display font-bold text-ink truncate">{{ $pengelola->kantin->nama_kantin }}</p>
            <div class="mt-2">
                <x-badge-status :status="$pengelola->kantin->status" :pulse="$pengelola->kantin->isCurrentlyOpen()" />
            </div>
        </div>
    @endif

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
        @foreach ($navGroups as $group)
            <div>
                <p x-show="!collapsed" class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-ink-muted">
                    {{ $group['heading'] }}
                </p>
                <div class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @php
                            $href = Route::has($item['route']) ? route($item['route']) : '#';
                            $active = request()->routeIs($item['active']);
                        @endphp
                        <a
                            href="{{ $href }}"
                            title="{{ $item['label'] }}"
                            class="flex items-center gap-3 min-h-[44px] px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $active ? 'bg-brand text-on-brand font-semibold shadow-2xs' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}"
                        >
                            @include('partials.nav-icon', ['icon' => $item['icon']])
                            <span x-show="!collapsed" class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <div class="p-3 border-t border-line shrink-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="w-full flex items-center gap-3 min-h-[44px] px-3 py-2.5 rounded-xl text-sm font-medium text-danger hover:bg-danger-soft transition-colors cursor-pointer"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg>
                <span x-show="!collapsed">Keluar</span>
            </button>
        </form>
    </div>
</aside>

