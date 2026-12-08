<x-layouts.dashboard title="Pengumuman Kantin">
    <x-page-header
        title="Pengumuman Kantin"
        subtitle="Informasi yang terbit akan tampil di hero katalog murid dan halaman pengumuman sesuai tanggal aktifnya."
    >
        <x-slot:actions>
            <x-button :href="route('admin.pengumuman.create')">+ Tulis Pengumuman</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$pengumuman">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau isi pengumuman..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="kantin_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kantin</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="terbit" @selected($status === 'terbit')>Terbit</option>
                    <option value="draft" @selected($status === 'draft')>Draft</option>
                    <option value="arsip" @selected($status === 'arsip')>Arsip</option>
                </select>
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="judul" label="Pengumuman" />
                <th class="px-4 py-3.5">Kantin</th>
                <x-sort-header column="tanggal_mulai" label="Periode" />
                <x-sort-header column="status" label="Status" />
                <th class="px-4 py-3.5">Penulis</th>
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($pengumuman as $info)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 max-w-md">
                    <p class="font-semibold text-ink">{{ $info->judul }}</p>
                    <p class="text-xs text-ink-muted mt-0.5 line-clamp-2">{{ $info->isi }}</p>
                </td>
                <td class="px-4 py-3.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-muted text-xs font-semibold text-ink-secondary">{{ $info->kantin?->nama_kantin ?? 'Semua Kantin' }}</span>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap text-xs">
                    @if ($info->tanggal_mulai || $info->tanggal_berakhir)
                        {{ $info->tanggal_mulai?->format('d M Y') ?? 'Awal' }} — {{ $info->tanggal_berakhir?->format('d M Y') ?? 'Seterusnya' }}
                    @else
                        Tanpa batas
                    @endif
                </td>
                <td class="px-4 py-3.5"><x-badge-status :status="$info->status" /></td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $info->admin?->nama ?? '-' }}</td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('admin.pengumuman.edit', $info)" variant="soft" size="sm">Edit</x-button>
                        <button
                            type="button"
                            class="min-h-[44px] px-3 rounded-xl bg-danger-soft text-danger text-sm font-semibold hover:opacity-80 transition-opacity cursor-pointer"
                            @click="$dispatch('open-confirm', {
                                action: @js(route('admin.pengumuman.destroy', $info)),
                                title: 'Hapus Pengumuman?',
                                message: @js('Pengumuman "' . $info->judul . '" akan hilang dari katalog dan halaman murid.'),
                                name: 'pengumuman-delete'
                            })"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-8">
                    <x-empty-state title="Belum ada pengumuman" description="Ubah filter atau tulis pengumuman baru untuk murid." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
