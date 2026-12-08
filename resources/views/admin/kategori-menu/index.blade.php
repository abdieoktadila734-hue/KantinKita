<x-layouts.dashboard title="Kategori Menu">
    <x-page-header
        title="Kategori Menu"
        subtitle="Kelompokkan menu kantin agar murid lebih mudah menemukan camilan, makanan berat, atau minuman favoritnya."
    >
        <x-slot:actions>
            <x-button :href="route('admin.kategori-menu.create')">+ Tambah Kategori</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$kategoris">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.kategori-menu.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama kategori..." class="flex-1 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <x-button type="submit" variant="secondary">Cari</x-button>
                @if ($search)
                    <x-button :href="route('admin.kategori-menu.index')" variant="ghost">Reset</x-button>
                @endif
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="nama_kategori" label="Kategori" />
                <th class="px-4 py-3.5">Deskripsi</th>
                <th class="px-4 py-3.5">Jumlah Menu</th>
                <x-sort-header column="created_at" label="Dibuat" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($kategoris as $kategori)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <span class="h-9 w-9 rounded-xl bg-brand-soft text-brand-soft-text flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="7" y="7" width="10" height="10" rx="2"/></svg>
                        </span>
                        <p class="font-semibold text-ink">{{ $kategori->nama_kategori }}</p>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary max-w-md">{{ $kategori->deskripsi ?? 'Belum ada deskripsi.' }}</td>
                <td class="px-4 py-3.5">
                    <span class="font-mono font-semibold text-ink">{{ $kategori->menu_count }}</span>
                    <span class="text-xs text-ink-muted">menu</span>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">{{ tanggal_id($kategori->created_at, 'd M Y') }}</td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.kategori-menu.edit', $kategori)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.kategori-menu.destroy', $kategori)),
                                title: 'Hapus Kategori?',
                                message: @js('Kategori ' . $kategori->nama_kategori . ' hanya dapat dihapus bila tidak dipakai oleh menu mana pun.'),
                                name: 'kategori-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="p-8">
                    <x-empty-state title="Kategori tidak ditemukan" description="Ubah kata kunci pencarian atau tambahkan kategori menu baru." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
