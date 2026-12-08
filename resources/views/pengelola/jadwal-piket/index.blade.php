<x-layouts.dashboard title="Jadwal Piket Kantin">
    <x-page-header
        title="Jadwal Piket Kantin"
        subtitle="Atur jadwal jaga dan kehadiran petugas stan kantin Anda."
    >
        <x-slot:actions>
            <x-button :href="route('pengelola.jadwal-piket.create')">+ Tambah Jadwal Piket</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$jadwalPiket">
        <x-slot:toolbar>
            <form action="{{ route('pengelola.jadwal-piket.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama petugas atau catatan..."
                    class="min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted"
                />
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="terjadwal" @selected($status === 'terjadwal')>Terjadwal</option>
                    <option value="hadir" @selected($status === 'hadir')>Hadir</option>
                    <option value="tidak_hadir" @selected($status === 'tidak_hadir')>Tidak Hadir</option>
                </select>
                <input type="date" name="dari" value="{{ $dari }}" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <input type="date" name="sampai" value="{{ $sampai }}" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <div class="flex gap-2">
                    <x-button type="submit" class="flex-1">Filter</x-button>
                    @if ($search || $status || $dari || $sampai)
                        <x-button :href="route('pengelola.jadwal-piket.index')" variant="ghost">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="tanggal" label="Tanggal" />
                <th class="px-4 py-3.5">Petugas</th>
                <x-sort-header column="jam_mulai" label="Jam Shift" />
                <x-sort-header column="status" label="Status" />
                <th class="px-4 py-3.5">Catatan</th>
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($jadwalPiket as $item)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 font-semibold text-ink whitespace-nowrap">{{ tanggal_id($item->tanggal, 'd M Y') }}</td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $item->pengelolaKantin?->nama }}</p>
                    <p class="text-xs text-ink-muted">{{ $item->pengelolaKantin?->jabatan }}</p>
                </td>
                <td class="px-4 py-3.5 font-mono text-ink whitespace-nowrap">
                    {{ substr($item->jam_mulai, 0, 5) }} – {{ substr($item->jam_selesai, 0, 5) }} WIB
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap"><x-badge-status :status="$item->status" /></td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $item->catatan ?: '—' }}</td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('pengelola.jadwal-piket.edit', $item)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            x-data
                            @click="$dispatch('open-confirm', {
                                action: @js(route('pengelola.jadwal-piket.destroy', $item)),
                                title: 'Hapus Jadwal Piket?',
                                message: @js('Jadwal piket tanggal ' . tanggal_id($item->tanggal) . ' akan dihapus.')
                            })"
                            class="min-h-[44px] px-3 py-1.5 rounded-xl bg-danger-soft text-danger text-xs font-semibold cursor-pointer"
                        >
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-8">
                    <x-empty-state title="Belum ada jadwal piket" description="Tambahkan jadwal jaga harian untuk petugas kantin Anda." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>

