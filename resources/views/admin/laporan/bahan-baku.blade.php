<x-layouts.dashboard title="Laporan Bahan Baku">
    <x-page-header
        title="Laporan Stok Bahan Baku"
        subtitle="Pantau persediaan bahan baku seluruh kantin, nilai stok, dan bahan yang perlu segera dipasok ulang."
    >
        <x-slot:actions>
            <x-button :href="route('admin.laporan.bahan-baku.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">Export Excel</x-button>
            <x-button :href="route('admin.laporan.bahan-baku.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">Export PDF</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$bahanBaku">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.laporan.bahan-baku') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari bahan baku..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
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
                <label class="inline-flex items-center gap-2 min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="hampir_habis" value="1" @checked($hampirHabis) class="w-4 h-4 rounded border-line text-brand focus:ring-brand" />
                    Hampir habis
                </label>
                <x-button type="submit">Terapkan</x-button>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <th class="px-4 py-3.5">Bahan Baku</th>
                <th class="px-4 py-3.5">Kantin</th>
                <th class="px-4 py-3.5">Pemasok</th>
                <x-sort-header column="stok" label="Stok" />
                <x-sort-header column="stok_minimum" label="Minimum" />
                <x-sort-header column="harga_satuan" label="Harga Satuan" />
                <th class="px-4 py-3.5 text-right">Nilai Stok</th>
            </tr>
        </x-slot:head>

        @forelse ($bahanBaku as $bahan)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $bahan->nama_bahan }}</p>
                    <p class="text-xs text-ink-muted">{{ $bahan->satuan }}</p>
                </td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $bahan->kantin?->nama_kantin }}</td>
                <td class="px-4 py-3.5 text-ink-secondary">{{ $bahan->pemasok?->nama_pemasok ?? '-' }}</td>
                <td class="px-4 py-3.5">
                    <span class="font-mono font-semibold {{ (float) $bahan->stok <= (float) $bahan->stok_minimum ? 'text-warning' : 'text-ink' }}">
                        {{ angka_id($bahan->stok) }}
                    </span>
                </td>
                <td class="px-4 py-3.5 font-mono text-ink-secondary">{{ angka_id($bahan->stok_minimum) }}</td>
                <td class="px-4 py-3.5 font-mono text-ink tabular-nums">{{ rupiah($bahan->harga_satuan) }}</td>
                <td class="px-4 py-3.5 font-mono font-semibold text-ink text-right tabular-nums">{{ rupiah((float) $bahan->stok * (float) $bahan->harga_satuan) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-8">
                    <x-empty-state title="Tidak ada bahan baku" description="Ubah filter kantin, pemasok, atau kata kunci pencarian." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>
