<x-layouts.dashboard title="Laporan Setoran Pemasok">
    <x-page-header
        title="Laporan Setoran Pemasok"
        subtitle="Rekap setoran bahan baku, nilai pembelian, dan status pembayaran ke setiap pemasok."
    >
        <x-slot:actions>
            <x-button :href="route('admin.laporan.setoran-pemasok.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">Export Excel</x-button>
            <x-button :href="route('admin.laporan.setoran-pemasok.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">Export PDF</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid sm:grid-cols-2 gap-4 mb-6">
        <div class="rounded-2xl bg-surface border border-line p-5 shadow-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total Nilai Setoran</p>
            <p class="mt-1 text-2xl font-display font-bold text-brand tabular-nums">{{ rupiah($totalNominal) }}</p>
        </div>
        <div class="rounded-2xl bg-surface border border-line p-5 shadow-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Jumlah Setoran</p>
            <p class="mt-1 text-2xl font-display font-bold text-ink tabular-nums">{{ number_format($setoran->total(), 0, ',', '.') }}</p>
        </div>
    </div>

    <x-data-table :paginator="$setoran">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.laporan.setoran-pemasok') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode setoran..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="kantin_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kantin</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
                    @endforeach
                </select>
                <select name="pemasok_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Pemasok</option>
                    @foreach ($pemasoks as $pemasok)
                        <option value="{{ $pemasok->id }}" @selected((int) $pemasokId === (int) $pemasok->id)>{{ $pemasok->nama_pemasok }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="lunas" @selected($status === 'lunas')>Lunas</option>
                    <option value="belum_lunas" @selected($status === 'belum_lunas')>Belum Lunas</option>
                </select>
                <input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="kode_setoran" label="Kode" />
                <x-sort-header column="tanggal_setor" label="Tanggal" />
                <th class="px-4 py-3.5">Kantin</th>
                <th class="px-4 py-3.5">Pemasok</th>
                <th class="px-4 py-3.5">Bahan</th>
                <x-sort-header column="total_harga" label="Total" />
                <x-sort-header column="status_pembayaran" label="Status" />
            </tr>
        </x-slot:head>

        @forelse ($setoran as $s)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap">{{ $s->kode_setoran }}</td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">{{ tanggal_id($s->tanggal_setor, 'd M Y') }}</td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $s->kantin?->nama_kantin }}</td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $s->pemasok?->nama_pemasok }}</p>
                    <p class="text-xs text-ink-muted">{{ $s->bahanBaku?->nama_bahan ?? '-' }}</p>
                </td>
                <td class="px-4 py-3.5 font-mono text-ink-secondary">{{ angka_id($s->jumlah) }} {{ $s->bahanBaku?->satuan }}</td>
                <td class="px-4 py-3.5 font-mono font-semibold text-ink tabular-nums">{{ rupiah($s->total_harga) }}</td>
                <td class="px-4 py-3.5"><x-badge-status :status="$s->status_pembayaran" /></td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-8">
                    <x-empty-state title="Tidak ada setoran" description="Ubah filter pemasok, status, atau rentang tanggal." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
