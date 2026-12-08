<x-layouts.dashboard title="Data Murid">
    <x-page-header
        title="Data Murid"
        subtitle="Kelola akun murid yang dapat melihat katalog menu, ketersediaan stok, dan pengumuman kantin."
    >
        <x-slot:actions>
            <x-button :href="route('admin.murid.create')">+ Tambah Murid</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$murids">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.murid.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau NIS..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="kelas" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kelas</option>
                    @foreach ($daftarKelas as $itemKelas)
                        <option value="{{ $itemKelas }}" @selected($kelas === $itemKelas)>{{ $itemKelas }}</option>
                    @endforeach
                </select>
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="nis" label="NIS" />
                <x-sort-header column="nama" label="Nama Murid" />
                <x-sort-header column="kelas" label="Kelas" />
                <th class="px-4 py-3.5">Kontak</th>
                <th class="px-4 py-3.5">Favorit</th>
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($murids as $murid)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap">{{ $murid->nis }}</td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <span class="h-9 w-9 rounded-xl bg-accent-soft text-brand-soft-text font-display font-bold flex items-center justify-center shrink-0">{{ strtoupper(substr($murid->nama, 0, 1)) }}</span>
                        <div>
                            <p class="font-semibold text-ink">{{ $murid->nama }}</p>
                            <p class="text-xs text-ink-muted">{{ $murid->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3.5"><span class="px-2.5 py-1 rounded-full bg-surface-muted text-xs font-semibold text-ink-secondary">{{ $murid->kelas }}</span></td>
                <td class="px-4 py-3.5">
                    <p class="text-ink-secondary">{{ $murid->email ?? '-' }}</p>
                    <p class="text-xs font-mono text-ink-muted">{{ $murid->no_telepon ?? '-' }}</p>
                </td>
                <td class="px-4 py-3.5">
                    <span class="font-mono font-semibold text-ink">{{ $murid->menu_favorit_count ?? 0 }}</span>
                    <span class="text-xs text-ink-muted">menu</span>
                </td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.murid.edit', $murid)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.murid.destroy', $murid)),
                                title: 'Hapus Data Murid?',
                                message: @js('Data ' . $murid->nama . ' hanya dapat dihapus bila belum memiliki riwayat transaksi.'),
                                name: 'murid-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-8">
                    <x-empty-state title="Murid tidak ditemukan" description="Ubah kata kunci atau filter kelas untuk menampilkan data lain." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
