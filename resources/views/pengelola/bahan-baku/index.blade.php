<x-layouts.dashboard title="Kelola Bahan Baku">
    <x-page-header
        title="Stok Bahan Baku &amp; Log"
        subtitle="Pantau ketersediaan bahan baku, peringatan stok minimum, dan riwayat pergerakan stok."
    >
        <x-slot:actions>
            @if (Route::has('pengelola.bahan-baku.export'))
                <x-button :href="route('pengelola.bahan-baku.export', array_merge(request()->query(), ['format' => 'excel']))" variant="secondary" size="sm">
                    Export Excel
                </x-button>
                <x-button :href="route('pengelola.bahan-baku.export', array_merge(request()->query(), ['format' => 'pdf']))" variant="secondary" size="sm">
                    Export PDF
                </x-button>
            @endif
            <x-button :href="route('pengelola.bahan-baku.create')">
                + Tambah Bahan Baku
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="space-y-8">
        <x-data-table :paginator="$bahanBaku">
            <x-slot:toolbar>
                <form action="{{ route('pengelola.bahan-baku.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama bahan atau satuan..."
                        class="lg:col-span-2 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted"
                    />
                    <select name="pemasok_id" class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line text-sm text-ink">
                        <option value="">Semua Pemasok</option>
                        @foreach ($pemasoks as $p)
                            <option value="{{ $p->id }}" @selected((int) $pemasokId === (int) $p->id)>{{ $p->nama_pemasok }}</option>
                        @endforeach
                    </select>
                    <label class="min-h-[44px] px-3.5 rounded-xl bg-surface border border-line inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="checkbox" name="hampir_habis" value="1" @checked($hampirHabis) class="rounded border-line text-brand">
                        <span>Stok Hampir Habis</span>
                    </label>
                    <div class="flex gap-2">
                        <x-button type="submit" class="flex-1">Filter</x-button>
                        @if ($search || $pemasokId || $hampirHabis)
                            <x-button :href="route('pengelola.bahan-baku.index')" variant="ghost">Reset</x-button>
                        @endif
                    </div>
                </form>
            </x-slot:toolbar>

            <x-slot:head>
                <tr>
                    <x-sort-header column="nama_bahan" label="Nama Bahan" />
                    <th class="px-4 py-3.5">Pemasok</th>
                    <x-sort-header column="stok" label="Stok" />
                    <x-sort-header column="stok_minimum" label="Minimum" />
                    <x-sort-header column="harga_satuan" label="Harga Satuan" />
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </x-slot:head>

            @forelse ($bahanBaku as $b)
                <tr class="hover:bg-surface-muted/45 transition-colors">
                    <td class="px-4 py-3.5 font-semibold text-ink">{{ $b->nama_bahan }}</td>
                    <td class="px-4 py-3.5 text-ink-secondary">{{ $b->pemasok?->nama_pemasok ?? '—' }}</td>
                    <td class="px-4 py-3.5 font-mono font-semibold text-ink whitespace-nowrap">
                        {{ angka_id($b->stok) }} {{ $b->satuan }}
                    </td>
                    <td class="px-4 py-3.5 font-mono text-ink-secondary whitespace-nowrap">
                        {{ angka_id($b->stok_minimum) }} {{ $b->satuan }}
                    </td>
                    <td class="px-4 py-3.5 font-mono text-ink whitespace-nowrap tabular-nums">
                        {{ rupiah($b->harga_satuan) }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <x-badge-status :status="$b->isLowStock() ? 'hampir_habis' : 'aktif'" :label="$b->isLowStock() ? 'Hampir Habis' : 'Aman'" />
                    </td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <x-button :href="route('pengelola.bahan-baku.log', $b)" variant="secondary" size="sm">Log Stok</x-button>
                            <x-button :href="route('pengelola.bahan-baku.edit', $b)" variant="soft" size="sm">Edit</x-button>
                            <button
                                type="button"
                                x-data
                                @click="$dispatch('open-confirm', {
                                    action: @js(route('pengelola.bahan-baku.destroy', $b)),
                                    title: 'Hapus Bahan Baku?',
                                    message: @js('Yakin ingin menghapus ' . $b->nama_bahan . '?')
                                })"
                                class="min-h-[44px] px-3 py-1.5 rounded-xl bg-danger-soft hover:opacity-80 text-danger text-xs font-semibold cursor-pointer"
                            >
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-8">
                        <x-empty-state title="Belum ada bahan baku" description="Tambahkan bahan baku dapur agar pemakaian &amp; setoran pemasok tercatat rapi." />
                    </td>
                </tr>
            @endforelse
        </x-data-table>

        <!-- Recent Stock Movement Log -->
        <div class="rounded-3xl bg-surface border border-line p-6 shadow-card">
            <h2 class="text-lg font-display font-bold text-ink mb-4">Riwayat Pergerakan Stok Terbaru</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-ink-muted border-b border-line">
                        <tr>
                            <th class="py-2.5 pr-4">Waktu</th>
                            <th class="py-2.5 pr-4">Bahan Baku</th>
                            <th class="py-2.5 pr-4">Jenis</th>
                            <th class="py-2.5 pr-4">Jumlah</th>
                            <th class="py-2.5 pr-4">Sebelum → Sesudah</th>
                            <th class="py-2.5">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/70">
                        @forelse ($recentLogs as $log)
                            <tr>
                                <td class="py-3 pr-4 text-xs text-ink-muted whitespace-nowrap">{{ tanggal_id($log->tanggal, 'd M, H:i') }}</td>
                                <td class="py-3 pr-4 font-semibold text-ink">{{ $log->bahanBaku?->nama_bahan }}</td>
                                <td class="py-3 pr-4"><x-badge-status :status="$log->jenis" /></td>
                                <td class="py-3 pr-4 font-mono text-ink">{{ angka_id($log->jumlah) }} {{ $log->bahanBaku?->satuan }}</td>
                                <td class="py-3 pr-4 font-mono text-xs text-ink-secondary">{{ angka_id($log->stok_sebelum) }} → {{ angka_id($log->stok_sesudah) }}</td>
                                <td class="py-3 text-ink-secondary">{{ $log->keterangan ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-ink-muted">Belum ada log pergerakan stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.dashboard>

