<x-layouts.dashboard :title="$isEdit ? 'Edit Kategori Menu' : 'Tambah Kategori Menu'">
    <x-page-header
        :title="$isEdit ? 'Edit Kategori Menu' : 'Tambah Kategori Menu'"
        subtitle="Nama kategori akan tampil sebagai chip filter pada katalog menu murid."
        :backUrl="route('admin.kategori-menu.index')"
        backLabel="Kembali ke daftar kategori"
    />

    <form action="{{ $isEdit ? route('admin.kategori-menu.update', $kategori) : route('admin.kategori-menu.store') }}" method="POST" class="max-w-2xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <x-form-input name="nama_kategori" label="Nama Kategori" :value="$kategori->nama_kategori" required maxlength="255" placeholder="Mis. Camilan" />
            <x-form-textarea name="deskripsi" label="Deskripsi" :value="$kategori->deskripsi" rows="4" maxlength="1000" hint="Opsional, tampil sebagai penjelasan singkat kategori." />

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.kategori-menu.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kategori' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
