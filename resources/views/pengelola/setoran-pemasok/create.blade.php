<x-layouts.dashboard title="Terima Setoran Pemasok">
    <div class="max-w-2xl mx-auto">
        <x-page-header
            title="Terima Setoran Pemasok"
            subtitle="Stok bahan baku akan bertambah dan tercatat di log bahan baku dalam satu transaksi."
            :backUrl="route('pengelola.setoran-pemasok.index')"
        />

        <div
            x-data="{
                jumlah: {{ old('jumlah', 10) }},
                harga: {{ old('harga_satuan', 15000) }},
                get total() { return (Number(this.jumlah || 0) * Number(this.harga || 0)); }
            }"
            class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card"
        >
            <form action="{{ route('pengelola.setoran-pemasok.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-form-select
                        name="pemasok_id"
                        label="Pemasok"
                        :options="$pemasoks->pluck('nama_pemasok', 'id')->all()"
                        required
                    />
                    <x-form-select
                        name="bahan_baku_id"
                        label="Bahan Baku Tujuan"
                        :options="$bahanBakus->mapWithKeys(fn ($b) => [$b->id => $b->nama_bahan . ' (Stok: ' . angka_id($b->stok) . ' ' . $b->satuan . ')'])->all()"
                        required
                    />
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-form-input name="tanggal_setor" type="date" label="Tanggal Setor" :value="now()->toDateString()" required />
                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-ink mb-1.5">Jumlah <span class="text-danger">*</span></label>
                        <input id="jumlah" name="jumlah" type="number" step="0.01" min="0.01" x-model="jumlah" required class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-surface border border-line text-ink" />
                    </div>
                    <div>
                        <label for="harga_satuan" class="block text-sm font-medium text-ink mb-1.5">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                        <input id="harga_satuan" name="harga_satuan" type="number" step="100" min="1" x-model="harga" required class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-surface border border-line text-ink" />
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-brand-soft/60 border border-brand/25 flex items-center justify-between">
                    <span class="text-sm font-semibold text-brand-soft-text">Estimasi Total Setoran</span>
                    <span class="text-xl font-mono font-bold text-brand-soft-text" x-text="window.formatRupiah(total)"></span>
                </div>

                <x-form-select
                    name="status_pembayaran"
                    label="Status Pembayaran"
                    :options="['belum_lunas' => 'Belum Lunas (Tempo)', 'lunas' => 'Lunas']"
                    value="lunas"
                    required
                />

                <x-form-textarea name="catatan" label="Catatan (Opsional)" />

                <div class="pt-3 flex items-center justify-end gap-3 border-t border-line">
                    <x-button :href="route('pengelola.setoran-pemasok.index')" variant="secondary">Batal</x-button>
                    <x-button type="submit">Simpan &amp; Tambah Stok</x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>

