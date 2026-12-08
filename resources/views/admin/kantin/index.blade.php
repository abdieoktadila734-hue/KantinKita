<x-layouts.dashboard title="Data Kantin">
    <x-page-header
        title="Data Kantin"
        subtitle="Kelola empat stan kantin sekolah, jam operasional, dan status layanannya."
    >
        <x-slot:actions>
            <x-button :href="route('admin.kantin.create')">+ Tambah Kantin</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$kantins">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.kantin.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau lokasi kantin..." class="flex-1 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="buka" @selected($status === 'buka')>Buka</option>
                    <option value="tutup" @selected($status === 'tutup')>Tutup</option>
                    <option value="renovasi" @selected($status === 'renovasi')>Renovasi</option>
                </select>
                <x-button type="submit" variant="secondary">Terapkan</x-button>
                @if ($search || $status)
                    <x-button :href="route('admin.kantin.index')" variant="ghost">Reset</x-button>
                @endif
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="nama_kantin" label="Kantin" />
                <th class="px-4 py-3.5">Jam Operasional</th>
                <th class="px-4 py-3.5">Menu</th>
                <th class="px-4 py-3.5">Pengelola</th>
                <th class="px-4 py-3.5">Status</th>
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($kantins as $kantin)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $kantin->nama_kantin }}</p>
                    <p class="text-xs text-ink-muted">{{ $kantin->lokasi ?? 'Lokasi belum diisi' }}</p>
                </td>
                <td class="px-4 py-3.5">
                    @if ($kantin->jam_buka && $kantin->jam_tutup)
                        <span class="font-mono text-sm text-ink">{{ substr($kantin->jam_buka, 0, 5) }}–{{ substr($kantin->jam_tutup, 0, 5) }}</span>
                        <p class="text-xs text-ink-muted">WIB</p>
                    @else
                        <span class="text-sm text-ink-muted">Belum diatur</span>
                    @endif
                </td>
                <td class="px-4 py-3.5"><span class="font-mono font-semibold text-ink">{{ $kantin->menu_count }}</span> <span class="text-xs text-ink-muted">menu</span></td>
                <td class="px-4 py-3.5"><span class="font-mono font-semibold text-ink">{{ $kantin->pengelola_kantin_count }}</span> <span class="text-xs text-ink-muted">orang</span></td>
                <td class="px-4 py-3.5">
                    <x-badge-status :status="$kantin->status" />
                    <p class="mt-1 text-[11px] text-ink-muted">{{ $kantin->status_operasional['open'] ? 'Sedang melayani' : $kantin->status_operasional['label'] }}</p>
                </td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.kantin.edit', $kantin)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.kantin.destroy', $kantin)),
                                title: 'Hapus Kantin?',
                                message: @js($kantin->nama_kantin . ' hanya bisa dihapus jika belum memiliki menu, bahan baku, atau transaksi.'),
                                name: 'kantin-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-8">
                    <x-empty-state title="Kantin tidak ditemukan" description="Ubah filter atau tambah kantin baru." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
