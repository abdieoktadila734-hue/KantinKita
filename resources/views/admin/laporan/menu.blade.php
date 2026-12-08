<x-layouts.dashboard title="Laporan Menu">
    <x-page-header
        title="Laporan Daftar Menu"
        subtitle="Harga, stok, dan ketersediaan seluruh menu dari empat kantin sekolah."
    >
        <x-slot:actions>
            <x-button :href="route('admin.laporan.menu.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">Export Excel</x-button>
            <x-button :href="route('admin.laporan.menu.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">Export PDF</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$menus">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.laporan.menu') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama menu..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="kantin_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kantin</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
                    @endforeach
                </select>
                <select name="kategori_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected((int) $kategoriId === (int) $kategori->id)>{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Ketersediaan</option>
                    <option value="tersedia" @selected($status === 'tersedia')>Tersedia</option>
                    <option value="habis" @selected($status === 'habis')>Habis</option>
                </select>
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <th class="px-4 py-3.5">Menu</th>
                <th class="px-4 py-3.5">Kantin</th>
                <th class="px-4 py-3.5">Kategori</th>
                <x-sort-header column="harga" label="Harga" />
                <x-sort-header column="stok" label="Stok" />
                <th class="px-4 py-3.5">Status</th>
            </tr>
        </x-slot:head>

        @forelse ($menus as $menu)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $menu->nama_menu }}</p>
                    <p class="text-xs text-ink-muted line-clamp-1">{{ $menu->deskripsi }}</p>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $menu->kantin?->nama_kantin }}</td>
                <td class="px-4 py-3.5"><span class="px-2.5 py-1 rounded-full bg-surface-muted text-xs font-semibold text-ink-secondary">{{ $menu->kategoriMenu?->nama_kategori }}</span></td>
                <td class="px-4 py-3.5 font-mono font-semibold text-ink tabular-nums">{{ rupiah($menu->harga) }}</td>
                <td class="px-4 py-3.5">
                    <span class="font-mono font-semibold {{ $menu->stok <= 5 ? 'text-warning' : 'text-ink' }}">{{ $menu->stok }}</span>
                </td>
                <td class="px-4 py-3.5">
                    @if ($menu->tersedia && $menu->stok > 0)
                        <x-badge-status status="tersedia" />
                    @else
                        <x-badge-status status="habis" />
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-8">
                    <x-empty-state title="Menu tidak ditemukan" description="Ubah kata kunci atau filter untuk menampilkan menu lain." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
