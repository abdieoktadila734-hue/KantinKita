<x-layouts.dashboard :title="$isEdit ? 'Edit Pemasok' : 'Tambah Pemasok'">
    <x-page-header
        :title="$isEdit ? 'Edit Pemasok' : 'Tambah Pemasok'"
        subtitle="Atur data pemasok dan persentase hasil penjualan yang menjadi bagian sekolah."
        :backUrl="route('admin.pemasok.index')"
        backLabel="Kembali ke daftar pemasok"
    />

    <form action="{{ $isEdit ? route('admin.pemasok.update', $pemasok) : route('admin.pemasok.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-input name="nama_pemasok" label="Nama Pemasok" :value="$pemasok->nama_pemasok" required maxlength="255" />
                <x-form-input name="nama_kontak" label="Nama Kontak" :value="$pemasok->nama_kontak" maxlength="255" />
                <x-form-input name="no_telepon" label="Nomor Telepon" :value="$pemasok->no_telepon" required maxlength="20" />
                <x-form-input name="email" type="email" label="Email" :value="$pemasok->email" maxlength="255" />
            </div>

            <x-form-textarea name="alamat" label="Alamat" :value="$pemasok->alamat" rows="3" maxlength="1000" />

            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-input name="jenis_pasokan" label="Jenis Pasokan" :value="$pemasok->jenis_pasokan" maxlength="255" placeholder="Mis. Sayur, buah, dan bumbu segar" />
                <x-form-input name="persentase_sekolah" type="number" step="0.01" min="0" max="100" label="Bagian Sekolah (%)" :value="$pemasok->persentase_sekolah" required hint="Persentase dari harga jual yang menjadi milik sekolah. Sisa hasil penjualan menjadi hak pemasok." />
                <x-form-select name="status" label="Status" :options="['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']" :value="$pemasok->status" :placeholder="false" :required="true" />
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.pemasok.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pemasok' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
