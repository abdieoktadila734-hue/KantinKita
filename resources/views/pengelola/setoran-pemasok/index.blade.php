<x-layouts.dashboard title="Setoran Pemasok">
    <x-page-header
        title="Penerimaan Setoran Pemasok"
        subtitle="Catat penerimaan barang dari pemasok; stok bahan baku dan log bertambah otomatis."
    >
        <x-slot:actions>
            @if (Route::has('pengelola.setoran-pemasok.export'))
                <x-button :href="route('pengelola.setoran-pemasok.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">
                    Export Excel
                </x-button>
                <x-button :href="route('pengelola.setoran-pemasok.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">
                    Export PDF
                </x-button>
            @endif
            <x-button :href="route('pengelola.setoran-pemasok.create')">+ Terima Setoran</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :paginator="$setoran">
        <x-slot:toolbar>
            <form action="{{ route('pengelola.setoran-pemasok.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Kode setoran, pemasok, bahan..." class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted" />
                <select name="pemasok_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Pemasok</option>
                    @foreach ($pemasoks as $p)
                        <option value="{{ $p->id }}" @selected((int) $pemasokId === (int) $p->id)>{{ $p->nama_pemasok }}</option>
                    @endforeach
                </select>
                <select name="status" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                    <option value="">Semua Status</option>
                    <option value="lunas" @selected($status === 'lunas')>Lunas</option>
                    <option value="belum_lunas" @selected($status === 'belum_lunas')>Belum Lunas</option>
                </select>
                <input type="date" name="dari" value="{{ $dari }}" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                <div class="flex gap-2">
                    <input type="date" name="sampai" value="{{ $sampai }}" class="flex-1 min-w-0 min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink" />
                    <x-button type="submit">Filter</x-button>
                </div>
            </form>
        </x-slot:toolbar>

        <x-slot:head>
            <tr>
                <x-sort-header column="kode_setoran" label="Kode" />
                <x-sort-header column="tanggal_setor" label="Tanggal" />
                <th class="px-4 py-3.5">Pemasok &amp; Bahan</th>
                <th class="px-4 py-3.5">Jumlah</th>
                <x-sort-header column="total_harga" label="Total" />
                <x-sort-header column="status_pembayaran" label="Pembayaran" />
                <th class="px-4 py-3.5 text-right">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse ($setoran as $item)
            <tr class="hover:bg-surface-muted/45">
                <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap">{{ $item->kode_setoran }}</td>
                <td class="px-4 py-3.5 text-ink-secondary whitespace-nowrap">{{ tanggal_id($item->tanggal_setor) }}</td>
                <td class="px-4 py-3.5">
                    <p class="font-semibold text-ink">{{ $item->pemasok?->nama_pemasok }}</p>
                    <p class="text-xs text-ink-muted">{{ $item->bahanBaku?->nama_bahan ?? 'Bahan terhapus' }}</p>
                </td>
                <td class="px-4 py-3.5 font-mono text-ink whitespace-nowrap">
                    {{ angka_id($item->jumlah) }} {{ $item->bahanBaku?->satuan }}
                </td>
                <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap tabular-nums">{{ rupiah($item->total_harga) }}</td>
                <td class="px-4 py-3.5 whitespace-nowrap"><x-badge-status :status="$item->status_pembayaran" /></td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    @if ($item->status_pembayaran === 'belum_lunas')
                        <form action="{{ route('pengelola.setoran-pemasok.lunas', $item) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <x-button type="submit" variant="soft" size="sm">Tandai Lunas</x-button>
                        </form>
                    @else
                        <span class="text-xs text-ink-muted">Selesai</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-8">
                    <x-empty-state title="Belum ada setoran pemasok" description="Catat penerimaan pasokan bahan baku agar stok dan tagihan pemasok terekam otomatis." />
                </td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.dashboard>

