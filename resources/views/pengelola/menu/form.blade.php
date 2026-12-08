<x-layouts.dashboard :title="$isEdit ? 'Edit Menu' : 'Tambah Menu'">
    <div class="max-w-3xl mx-auto">
        <x-page-header
            :title="$isEdit ? 'Edit Menu' : 'Tambah Menu Baru'"
            subtitle="Lengkapi menu, harga, stok, foto, dan pilih pemasok jika makanan dititipkan."
            :backUrl="route('pengelola.menu.index')"
            backLabel="Kembali ke Daftar Menu"
        />

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card">
            <form
                action="{{ $isEdit ? route('pengelola.menu.update', $menu) : route('pengelola.menu.store') }}"
                method="POST"
                enctype="multipart/form-data"
                x-data="{ submitting: false }"
                @submit="submitting = true"
                class="space-y-5"
            >
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-form-input name="nama_menu" label="Nama Menu" :value="$menu->nama_menu" required />
                    <x-form-select
                        name="kategori_menu_id"
                        label="Kategori Menu"
                        :value="$menu->kategori_menu_id"
                        :options="$kategoris->pluck('nama_kategori', 'id')->all()"
                        required
                    />
                    <x-form-select
                        name="pemasok_id"
                        label="Pemasok Titipan (Opsional)"
                        :value="$menu->pemasok_id"
                        :options="$pemasoks->pluck('nama_pemasok', 'id')->all()"
                        placeholder="Milik kantin"
                        hint="Atur persentase bagian sekolah di Data Pemasok terlebih dahulu."
                    />
                </div>

                <x-form-textarea name="deskripsi" label="Deskripsi Menu" :value="$menu->deskripsi" placeholder="Ceritakan bahan utama atau keunggulan hidangan..." />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-form-input name="harga" type="number" step="100" min="500" label="Harga (Rp)" :value="$menu->harga ? (int) $menu->harga : ''" required />
                    <x-form-input name="stok" type="number" min="0" label="Stok Tersedia" :value="$menu->stok" required />
                </div>

                <div class="grid sm:grid-cols-2 gap-4 items-center">
                    <x-form-input name="foto" type="file" accept="image/png,image/jpeg,image/webp" label="Foto Menu (Maks. 2 MB)" hint="Format JPG, PNG, atau WEBP." />

                    <label class="inline-flex items-center gap-3 min-h-[44px] cursor-pointer pt-4">
                        <input type="hidden" name="tersedia" value="0">
                        <input type="checkbox" name="tersedia" value="1" @checked(old('tersedia', $menu->tersedia)) class="w-5 h-5 rounded border-line text-brand focus:ring-brand">
                        <span class="text-sm font-medium text-ink">Tampilkan &amp; Aktif di Katalog</span>
                    </label>
                </div>

                @if ($isEdit && $menu->foto_url)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-surface-muted border border-line">
                        <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama_menu }}" class="h-16 w-16 rounded-xl object-cover">
                        <p class="text-xs text-ink-secondary">Foto saat ini. Unggah berkas baru di atas jika ingin mengganti foto.</p>
                    </div>
                @endif

                <div class="pt-3 flex items-center justify-end gap-3 border-t border-line">
                    <x-button :href="route('pengelola.menu.index')" variant="secondary">Batal</x-button>
                    <button type="submit" :disabled="submitting" class="min-h-[44px] px-6 py-2.5 rounded-xl bg-brand hover:bg-brand-hover text-on-brand text-sm font-semibold cursor-pointer disabled:opacity-50">
                        <span x-show="!submitting">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Menu' }}</span>
                        <span x-show="submitting" x-cloak>Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>

