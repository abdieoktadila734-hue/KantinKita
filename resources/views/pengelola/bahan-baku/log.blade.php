<x-layouts.dashboard title="Log &amp; Penyesuaian Stok">
    <div class="max-w-4xl mx-auto space-y-6">
        <x-page-header
            :title="'Log Stok: ' . $bahanBaku->nama_bahan"
            :subtitle="'Stok saat ini: ' . angka_id($bahanBaku->stok) . ' ' . $bahanBaku->satuan . ' (Batas minimum: ' . angka_id($bahanBaku->stok_minimum) . ' ' . $bahanBaku->satuan . ')'"
            :backUrl="route('pengelola.bahan-baku.index')"
        />

        <div class="rounded-3xl bg-surface border border-line p-6 shadow-card">
            <h2 class="text-lg font-display font-bold text-ink mb-4">Catat Pergerakan Stok</h2>
            <form action="{{ route('pengelola.bahan-baku.log.store', $bahanBaku) }}" method="POST" class="grid sm:grid-cols-12 gap-4 items-end">
                @csrf
                <div class="sm:col-span-3">
                    <x-form-select
                        name="jenis"
                        label="Jenis"
                        :options="[
                            'masuk' => 'Masuk (+)',
                            'keluar' => 'Pemakaian / Keluar (−)',
                            'rusak' => 'Rusak / Susut (−)',
                            'penyesuaian' => 'Opname (Set Nilai Akhir)',
                        ]"
                        required
                    />
                </div>
                <div class="sm:col-span-3">
                    <x-form-input name="jumlah" type="number" step="0.01" min="0.01" :label="'Jumlah (' . $bahanBaku->satuan . ')'" required />
                </div>
                <div class="sm:col-span-4">
                    <x-form-input name="keterangan" label="Keterangan" placeholder="Mis. pemakaian dapur siang" />
                </div>
                <div class="sm:col-span-2">
                    <x-button type="submit" class="w-full">Simpan Log</x-button>
                </div>
            </form>
        </div>

        <x-data-table :paginator="$logs">
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3.5">Tanggal</th>
                    <th class="px-4 py-3.5">Jenis</th>
                    <th class="px-4 py-3.5">Jumlah</th>
                    <th class="px-4 py-3.5">Sebelum</th>
                    <th class="px-4 py-3.5">Sesudah</th>
                    <th class="px-4 py-3.5">Petugas</th>
                    <th class="px-4 py-3.5">Keterangan</th>
                </tr>
            </x-slot:head>

            @forelse ($logs as $log)
                <tr class="hover:bg-surface-muted/45">
                    <td class="px-4 py-3.5 whitespace-nowrap text-ink-secondary">{{ tanggal_id($log->tanggal, 'd M Y, H:i') }}</td>
                    <td class="px-4 py-3.5"><x-badge-status :status="$log->jenis" /></td>
                    <td class="px-4 py-3.5 font-mono font-semibold text-ink">{{ angka_id($log->jumlah) }} {{ $bahanBaku->satuan }}</td>
                    <td class="px-4 py-3.5 font-mono text-ink-secondary">{{ angka_id($log->stok_sebelum) }}</td>
                    <td class="px-4 py-3.5 font-mono font-bold text-ink">{{ angka_id($log->stok_sesudah) }}</td>
                    <td class="px-4 py-3.5 text-ink-secondary">{{ $log->pengelolaKantin?->nama ?? '—' }}</td>
                    <td class="px-4 py-3.5 text-ink-secondary">{{ $log->keterangan ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-8 text-center text-ink-muted">Belum ada riwayat log untuk bahan ini.</td></tr>
            @endforelse
        </x-data-table>
    </div>
</x-layouts.dashboard>

