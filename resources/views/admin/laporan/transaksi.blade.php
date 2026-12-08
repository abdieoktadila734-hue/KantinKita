<x-layouts.dashboard title="Laporan Transaksi">
    <x-page-header
        title="Laporan Transaksi Global"
        subtitle="Seluruh transaksi tunai dari empat kantin, lengkap dengan filter kantin, tanggal, dan status."
    >
        <x-slot:actions>
            <x-button :href="route('admin.laporan.transaksi.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">Export Excel</x-button>
            <x-button :href="route('admin.laporan.transaksi.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">Export PDF</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid sm:grid-cols-2 gap-4 mb-6">
        <div class="rounded-2xl bg-surface border border-line p-5 shadow-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total Omzet (Selesai)</p>
            <p class="mt-1 text-2xl font-display font-bold text-brand tabular-nums">{{ rupiah($totalOmzet) }}</p>
        </div>
        <div class="rounded-2xl bg-surface border border-line p-5 shadow-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Transaksi Sesuai Filter</p>
            <p class="mt-1 text-2xl font-display font-bold text-ink tabular-nums">{{ number_format($transaksi->total(), 0, ',', '.') }}</p>
        </div>
    </div>

    <x-data-table :paginator="$transaksi">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.laporan.transaksi') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode / catatan..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="kantin_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Kantin</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                </select>
                <input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="kode_transaksi" label="Kode" />
                <x-sort-header column="tanggal_transaksi" label="Waktu" />
                <th class="px-4 py-3.5">Kantin</th>
                <th class="px-4 py-3.5">Item</th>
                <th class="px-4 py-3.5">Metode</th>
                <x-sort-header column="status" label="Status" />
                <x-sort-header column="total_harga" label="Total" />
            </tr>
        </x-slot:head>

        @forelse ($transaksi as $trx)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap">{{ $trx->kode_transaksi }}</td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">{{ tanggal_id($trx->tanggal_transaksi, 'd M Y, H:i') }}</td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $trx->kantin?->nama_kantin }}</p>
                    <p class="text-xs text-ink-muted">{{ $trx->pengelolaKantin?->nama ?? 'Kasir' }}</p>
                </td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $trx->detailPenjualan->sum('jumlah') }} item</p>
                    <p class="text-xs text-ink-muted">{{ $trx->detailPenjualan->take(2)->map(fn ($d) => $d->menu?->nama_menu)->filter()->join(', ') }}{{ $trx->detailPenjualan->count() > 2 ? '…' : '' }}</p>
                </td>
                <td class="px-4 py-3.5"><x-badge-status status="tunai" /></td>
                <td class="px-4 py-3.5"><x-badge-status :status="$trx->status" /></td>
                <td class="px-4 py-3.5 font-mono font-semibold text-ink tabular-nums whitespace-nowrap">{{ rupiah($trx->total_harga) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-8">
                    <x-empty-state title="Tidak ada transaksi" description="Coba ubah kantin, rentang tanggal, atau status filter." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
