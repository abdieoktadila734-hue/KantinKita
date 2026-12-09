<x-layouts.dashboard :title="'Detail Transaksi ' . $transaksi->kode_transaksi">
    <div class="max-w-3xl mx-auto space-y-6">
        <x-page-header
            :title="$transaksi->kode_transaksi"
            :subtitle="$transaksi->kantin?->nama_kantin . ' · ' . tanggal_id($transaksi->tanggal_transaksi, 'd F Y, H:i') . ' WIB'"
            :backUrl="route('pengelola.transaksi.index')"
        >
            <x-slot:actions>
                <x-button :href="route('pengelola.transaksi.struk', $transaksi)" variant="secondary" target="_blank" rel="noopener">
                    Cetak Struk
                </x-button>
            </x-slot:actions>
        </x-page-header>

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-line">
                <div>
                    <p class="text-xs text-ink-muted">Kasir</p>
                    <p class="text-lg font-display font-bold text-ink">{{ $transaksi->pengelolaKantin?->nama ?? 'Kasir Kantin' }}</p>
                    <p class="text-xs text-ink-secondary">Pelanggan umum · pembayaran di stan</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-badge-status status="tunai" />
                    <x-badge-status :status="$transaksi->status" />
                </div>
            </div>

            <div class="divide-y divide-line border border-line rounded-2xl overflow-hidden">
                @foreach ($transaksi->detailPenjualan as $d)
                    <div class="p-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-ink">{{ $d->menu?->nama_menu }}</p>
                            <p class="text-xs font-mono text-ink-secondary">{{ $d->jumlah }} × {{ rupiah($d->harga_satuan) }}</p>
                            @if ($d->catatan)
                                <p class="text-xs text-warning mt-1">Catatan: {{ $d->catatan }}</p>
                            @endif
                        </div>
                        <p class="font-mono font-semibold text-ink tabular-nums">{{ rupiah($d->subtotal) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="p-4 rounded-2xl bg-surface-muted border border-line flex items-center justify-between">
                <span class="font-semibold text-ink">Total Pembayaran</span>
                <span class="text-2xl font-mono font-bold text-brand">{{ rupiah($transaksi->total_harga) }}</span>
            </div>

            @if ($transaksi->catatan)
                <p class="text-sm text-ink-secondary"><strong>Catatan:</strong> {{ $transaksi->catatan }}</p>
            @endif

            @if ($transaksi->status !== 'dibatalkan')
                <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-line">
                    <button
                        type="button"
                        x-data
                        @click="$dispatch('open-confirm', {
                            action: @js(route('pengelola.transaksi.batal', $transaksi)),
                            method: 'POST',
                            title: 'Batalkan Transaksi?',
                            message: 'Stok semua menu pada transaksi ini akan dikembalikan secara otomatis. Tindakan ini tidak dapat dibatalkan.'
                        })"
                        class="min-h-[44px] px-4 py-2 rounded-xl bg-danger-soft text-danger border border-danger/20 text-sm font-semibold cursor-pointer"
                    >
                        Batalkan Transaksi
                    </button>
                </div>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
