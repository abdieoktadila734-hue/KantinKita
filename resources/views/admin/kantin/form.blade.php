<x-layouts.dashboard :title="$isEdit ? 'Edit Kantin' : 'Tambah Kantin'">
    <x-page-header
        :title="$isEdit ? 'Edit ' . $kantin->nama_kantin : 'Tambah Kantin'"
        subtitle="Atur identitas, jam layanan, dan status operasional stan kantin."
        :backUrl="route('admin.kantin.index')"
        backLabel="Kembali ke daftar kantin"
    />

    <form action="{{ $isEdit ? route('admin.kantin.update', $kantin) : route('admin.kantin.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-input name="nama_kantin" label="Nama Kantin" :value="$kantin->nama_kantin" required maxlength="255" />
                <x-form-input name="lokasi" label="Lokasi" :value="$kantin->lokasi" maxlength="255" placeholder="Mis. Gedung Utama Lt. 1" />
            </div>

            <x-form-textarea name="deskripsi" label="Deskripsi" :value="$kantin->deskripsi" rows="3" maxlength="1000" />

            <div class="grid sm:grid-cols-3 gap-5">
                <x-form-input name="jam_buka" type="time" label="Jam Buka" :value="old('jam_buka', $kantin->jam_buka ? substr($kantin->jam_buka, 0, 5) : '')" />
                <x-form-input name="jam_tutup" type="time" label="Jam Tutup" :value="old('jam_tutup', $kantin->jam_tutup ? substr($kantin->jam_tutup, 0, 5) : '')" />
                <x-form-select name="status" label="Status" :options="['buka' => 'Buka', 'tutup' => 'Tutup', 'renovasi' => 'Renovasi']" :value="$kantin->status" :placeholder="false" :required="true" />
            </div>

            <p class="text-xs text-ink-muted">Status “Buka” tetap mengikuti jam operasional saat ditampilkan kepada murid.</p>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.kantin.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kantin' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
