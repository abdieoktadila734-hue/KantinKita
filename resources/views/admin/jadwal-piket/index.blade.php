<x-layouts.dashboard title="Jadwal Piket">
    <x-page-header
        title="Jadwal Piket Kantin"
        subtitle="Atur giliran pengelola yang bertugas menjaga stan, melayani pembayaran tunai, dan mencatat pemakaian bahan."
    >
        <x-slot:actions>
            <x-button :href="route('admin.jadwal-piket.create')">+ Tambah Jadwal</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$jadwalPiket">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.jadwal-piket.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari pengelola atau catatan..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="kantin_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kantin</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="terjadwal" @selected($status === 'terjadwal')>Terjadwal</option>
                    <option value="hadir" @selected($status === 'hadir')>Hadir</option>
                    <option value="tidak_hadir" @selected($status === 'tidak_hadir')>Tidak Hadir</option>
                </select>
                <input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="tanggal" label="Tanggal" />
                <th class="px-4 py-3.5">Pengelola</th>
                <th class="px-4 py-3.5">Kantin</th>
                <th class="px-4 py-3.5">Jam Tugas</th>
                <x-sort-header column="status" label="Status" />
                <th class="px-4 py-3.5">Catatan</th>
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($jadwalPiket as $jadwal)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 whitespace-nowrap">
                    <p class="font-semibold text-ink">{{ tanggal_id($jadwal->tanggal, 'd M Y') }}</p>
                    <p class="text-xs text-ink-muted">{{ $jadwal->tanggal?->translatedFormat('l') }}</p>
                </td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $jadwal->pengelolaKantin?->nama ?? '-' }}</p>
                    <p class="text-xs text-ink-muted">{{ $jadwal->pengelolaKantin?->jabatan }}</p>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $jadwal->kantin?->nama_kantin }}</td>
                <td class="px-4 py-3.5 font-mono text-sm text-ink whitespace-nowrap">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                <td class="px-4 py-3.5"><x-badge-status :status="$jadwal->status" /></td>
                <td class="px-4 py-3.5 text-ink-secondary max-w-xs">{{ $jadwal->catatan ?? '-' }}</td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.jadwal-piket.edit', $jadwal)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.jadwal-piket.destroy', $jadwal)),
                                title: 'Hapus Jadwal Piket?',
                                message: @js('Jadwal ' . ($jadwal->pengelolaKantin?->nama ?? 'pengelola') . ' pada ' . tanggal_id($jadwal->tanggal, 'd M Y') . ' akan dihapus.'),
                                name: 'jadwal-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-8">
                    <x-empty-state title="Belum ada jadwal piket" description="Ubah filter tanggal atau tambahkan jadwal piket baru." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
