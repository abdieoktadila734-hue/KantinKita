<x-layouts.dashboard :title="$isEdit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku'">
    <div class="max-w-2xl mx-auto">
        <x-page-header
            :title="$isEdit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku'"
            subtitle="Catat informasi stok, satuan, batas minimum, dan pemasok utama."
            :backUrl="route('pengelola.bahan-baku.index')"
        />

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card">
            <form
                action="{{ $isEdit ? route('pengelola.bahan-baku.update', $bahanBaku) : route('pengelola.bahan-baku.store') }}"
                method="POST"
                class="space-y-5"
            >
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <x-form-input name="nama_bahan" label="Nama Bahan Baku" :value="$bahanBaku->nama_bahan" required />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-form-select
                        name="pemasok_id"
                        label="Pemasok Utama (Opsional)"
                        :value="$bahanBaku->pemasok_id"
                        :options="$pemasoks->pluck('nama_pemasok', 'id')->all()"
                    />
                    <x-form-input name="satuan" label="Satuan" :value="$bahanBaku->satuan" placeholder="kg, liter, pcs, ikat" required />
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-form-input name="stok" type="number" step="0.01" min="0" label="Stok Saat Ini" :value="$bahanBaku->stok" required />
                    <x-form-input name="stok_minimum" type="number" step="0.01" min="0" label="Batas Minimum" :value="$bahanBaku->stok_minimum" required />
                    <x-form-input name="harga_satuan" type="number" step="100" min="0" label="Harga Satuan (Rp)" :value="$bahanBaku->harga_satuan ? (float) $bahanBaku->harga_satuan : 0" required />
                </div>

                <div class="pt-3 flex items-center justify-end gap-3 border-t border-line">
                    <x-button :href="route('pengelola.bahan-baku.index')" variant="secondary">Batal</x-button>
                    <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bahan Baku' }}</x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>

