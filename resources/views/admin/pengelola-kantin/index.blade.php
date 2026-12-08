<x-layouts.dashboard title="Pengelola Kantin">
    <x-page-header
        title="Pengelola Kantin"
        subtitle="Setiap pengelola bertanggung jawab atas satu stan kantin dan hanya dapat mengakses data kantinnya sendiri."
    >
        <x-slot:actions>
            <x-button :href="route('admin.pengelola-kantin.create')">+ Tambah Pengelola</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$pengelolas">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.pengelola-kantin.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, telepon..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="kantin_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kantin</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                </select>
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="nama" label="Pengelola" />
                <x-sort-header column="email" label="Kontak" />
                <th class="px-4 py-3.5">Kantin</th>
                <th class="px-4 py-3.5">Jabatan</th>
                <x-sort-header column="status" label="Status" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($pengelolas as $pengelola)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <span class="h-9 w-9 rounded-xl bg-brand-soft text-brand-soft-text font-display font-bold flex items-center justify-center shrink-0">{{ strtoupper(substr($pengelola->nama, 0, 1)) }}</span>
                        <div>
                            <p class="font-semibold text-ink">{{ $pengelola->nama }}</p>
                            <p class="text-xs text-ink-muted">{{ $pengelola->no_telepon ?? 'Telepon belum diisi' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $pengelola->email }}</td>
                <td class="px-4 py-3.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-muted text-xs font-semibold text-ink-secondary">{{ $pengelola->kantin?->nama_kantin ?? '-' }}</span>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $pengelola->jabatan ?? '-' }}</td>
                <td class="px-4 py-3.5"><x-badge-status :status="$pengelola->status" /></td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.pengelola-kantin.edit', $pengelola)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.pengelola-kantin.destroy', $pengelola)),
                                title: 'Hapus Pengelola?',
                                message: @js('Pengelola ' . $pengelola->nama . ' hanya dapat dihapus bila belum memiliki transaksi atau log stok.'),
                                name: 'pengelola-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-8">
                    <x-empty-state title="Pengelola tidak ditemukan" description="Ubah filter atau tambahkan pengelola kantin baru." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
