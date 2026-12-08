<x-layouts.dashboard title="Data Pemasok">
    <x-page-header
        title="Data Pemasok"
        subtitle="Kelola pemasok bahan baku dan makanan titipan, termasuk persentase penjualan yang menjadi bagian sekolah."
    >
        <x-slot:actions>
            <x-button :href="route('admin.pemasok.create')">+ Tambah Pemasok</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$pemasoks">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.pemasok.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari pemasok, kontak, atau jenis pasokan..." class="flex-1 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                </select>
                <x-button type="submit" variant="secondary">Terapkan</x-button>
                @if ($search || $status)
                    <x-button :href="route('admin.pemasok.index')" variant="ghost">Reset</x-button>
                @endif
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="nama_pemasok" label="Pemasok" />
                <th class="px-4 py-3.5">Kontak</th>
                <th class="px-4 py-3.5">Jenis Pasokan</th>
                <th class="px-4 py-3.5">Setoran</th>
                <th class="px-4 py-3.5">Bagian Sekolah</th>
                <x-sort-header column="status" label="Status" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($pemasoks as $pemasok)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $pemasok->nama_pemasok }}</p>
                    <p class="text-xs text-ink-muted">{{ $pemasok->alamat ?? 'Alamat belum diisi' }}</p>
                </td>
                <td class="px-4 py-3.5">
                    <p class="text-ink">{{ $pemasok->nama_kontak ?? '-' }}</p>
                    <p class="text-xs font-mono text-ink-muted">{{ $pemasok->no_telepon }}</p>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $pemasok->jenis_pasokan ?? '-' }}</td>
                <td class="px-4 py-3.5">
                    <span class="font-mono font-semibold text-ink">{{ $pemasok->setoran_pemasok_count }}</span>
                    <span class="text-xs text-ink-muted">setoran · {{ $pemasok->menu_count }} menu titipan</span>
                </td>
                <td class="px-4 py-3.5 font-mono font-semibold {{ $pemasok->persentase_sekolah === null ? 'text-warning' : 'text-ink' }}">{{ $pemasok->persentase_sekolah === null ? 'Belum diatur' : number_format((float) $pemasok->persentase_sekolah, 2, ',', '.').'%' }}</td>
                <td class="px-4 py-3.5"><x-badge-status :status="$pemasok->status" /></td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.pemasok.edit', $pemasok)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.pemasok.destroy', $pemasok)),
                                title: 'Hapus Pemasok?',
                                message: @js('Pemasok ' . $pemasok->nama_pemasok . ' hanya bisa dihapus jika belum terhubung dengan bahan baku, menu titipan, pembayaran, atau setoran.'),
                                name: 'pemasok-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-8">
                    <x-empty-state title="Pemasok tidak ditemukan" description="Ubah filter atau tambah pemasok baru." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
