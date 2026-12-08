<x-layouts.dashboard title="Kelola Menu">
    <x-page-header
        title="Daftar Menu Kantin"
        subtitle="Kelola menu, pemasok titipan, harga, stok, foto, dan ketersediaan makanan."
    >
        <x-slot:actions>
            @if (Route::has('pengelola.menu.export'))
                <x-button :href="route('pengelola.menu.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">
                    Export Excel
                </x-button>
                <x-button :href="route('pengelola.menu.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">
                    Export PDF
                </x-button>
            @endif
            <x-button :href="route('pengelola.menu.create')">
                + Tambah Menu
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$menus">
        <x-slot:toolbar>
            <form action="{{ route('pengelola.menu.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama menu..."
                    class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted"
                />
                <select name="kategori_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected((int) $kategoriId === (int) $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="tersedia" @selected($status === 'tersedia')>Tersedia &amp; Ada Stok</option>
                    <option value="habis" @selected($status === 'habis')>Habis / Nonaktif</option>
                </select>
                <div class="flex gap-2">
                    <x-button type="submit" class="flex-1">Filter</x-button>
                    @if ($search || $kategoriId || $status)
                        <x-button :href="route('pengelola.menu.index')" variant="ghost">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <th class="px-4 py-3.5">Foto</th>
                <x-sort-header column="nama_menu" label="Nama Menu" />
                <th class="px-4 py-3.5">Kategori</th>
                <th class="px-4 py-3.5">Pemasok</th>
                <x-sort-header column="harga" label="Harga" />
                <x-sort-header column="stok" label="Stok" />
                <x-sort-header column="tersedia" label="Status" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($menus as $menu)
            <tr class="hover:bg-surface-muted/45 transition-colors">
                <td class="px-4 py-3.5">
                    @if ($menu->foto_url)
                        <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama_menu }}" class="h-12 w-12 rounded-xl object-cover border border-line">
                    @else
                        <div class="h-12 w-12 rounded-xl bg-surface-muted border border-line flex items-center justify-center text-ink-muted text-xs">
                            Menu
                        </div>
                    @endif
                </td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $menu->nama_menu }}</p>
                    <p class="text-xs text-ink-muted line-clamp-1 max-w-xs">{{ $menu->deskripsi }}</p>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">
                    {{ $menu->kategoriMenu?->nama_kategori }}
                </td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">{{ $menu->pemasok?->nama_pemasok ?? 'Milik kantin' }}</td>
                <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap tabular-nums">
                    {{ rupiah($menu->harga) }}
                </td>
                <td class="px-4 py-3.5 font-mono font-semibold whitespace-nowrap {{ $menu->stok <= 0 ? 'text-danger' : 'text-ink' }}">
                    {{ $menu->stok }}
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap">
                    <x-badge-status :status="($menu->tersedia && $menu->stok > 0) ? 'tersedia' : 'habis'" />
                </td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('pengelola.menu.edit', $menu)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            x-data
                            @click="$dispatch('open-confirm', {
                                action: @js(route('pengelola.menu.destroy', $menu)),
                                title: 'Hapus Menu?',
                                message: @js('Yakin ingin menghapus menu ' . $menu->nama_menu . '?')
                            })"
                            class="min-h-[44px] px-3 py-1.5 rounded-xl bg-danger-soft hover:opacity-80 text-danger text-xs font-semibold cursor-pointer"
                        >
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="p-8">
                    <x-empty-state title="Belum ada menu" description="Tambahkan menu makanan atau minuman pertama untuk kantin Anda.">
                        <x-slot:action>
                            <x-button :href="route('pengelola.menu.create')">+ Tambah Menu</x-button>
                        </x-slot:action>
                    </x-empty-state>
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>

