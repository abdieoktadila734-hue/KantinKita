<x-layouts.dashboard title="Transaksi Penjualan">
    <x-page-header
        title="Riwayat Transaksi Tunai"
        subtitle="Semua penjualan tunai di kantin Anda, lengkap dengan status dan detail struk."
    >
        <x-slot:actions>
            @if (Route::has('pengelola.transaksi.export'))
                <x-button :href="route('pengelola.transaksi.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">
                    Export Excel
                </x-button>
                <x-button :href="route('pengelola.transaksi.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">
                    Export PDF
                </x-button>
            @endif
            <x-button :href="route('pengelola.kasir.index')">+ Kasir Tunai</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$transaksi">
        <x-slot:toolbar>
            <form action="{{ route('pengelola.transaksi.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Kode transaksi..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                </select>
                <input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <div class="flex gap-2">
                    <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" class="flex-1 min-w-0 min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                    <x-button type="submit">Filter</x-button>
                </div>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="kode_transaksi" label="Kode" />
                <x-sort-header column="tanggal_transaksi" label="Waktu" />
                <th class="px-4 py-3.5">Item</th>
                <th class="px-4 py-3.5">Pembayaran</th>
                <x-sort-header column="total_harga" label="Total" />
                <x-sort-header column="status" label="Status" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($transaksi as $trx)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap">
                    <a href="{{ route('pengelola.transaksi.show', $trx) }}" class="hover:text-brand">{{ $trx->kode_transaksi }}</a>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">{{ tanggal_id($trx->tanggal_transaksi, 'd M Y, H:i') }}</td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $trx->detailPenjualan->sum('jumlah') }} item</p>
                    <p class="text-xs text-ink-muted">{{ $trx->detailPenjualan->take(2)->map(fn ($d) => $d->menu?->nama_menu)->filter()->join(', ') }}{{ $trx->detailPenjualan->count() > 2 ? '…' : '' }}</p>
                </td>
                <td class="px-4 py-3.5"><x-badge-status status="tunai" /></td>
                <td class="px-4 py-3.5 font-mono font-semibold text-ink tabular-nums">{{ rupiah($trx->total_harga) }}</td>
                <td class="px-4 py-3.5"><x-badge-status :status="$trx->status" /></td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <x-button :href="route('pengelola.transaksi.show', $trx)" variant="soft" size="sm">Detail</x-button>
                        @if ($trx->status === 'selesai')
                            <x-button :href="route('pengelola.transaksi.struk', $trx)" variant="secondary" size="sm" target="_blank" rel="noopener">Struk</x-button>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-8">
                    <x-empty-state title="Belum ada transaksi" description="Transaksi kasir tunai akan muncul di sini." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
