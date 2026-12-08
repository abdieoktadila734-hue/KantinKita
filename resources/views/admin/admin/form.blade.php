<x-layouts.dashboard :title="$isEdit ? 'Edit Admin' : 'Tambah Admin'">
    <x-page-header
        :title="$isEdit ? 'Edit Akun Admin' : 'Tambah Akun Admin'"
        subtitle="Akun admin memiliki akses penuh ke laporan, data master, dan operasional seluruh kantin."
        :backUrl="route('admin.admin.index')"
        backLabel="Kembali ke daftar admin"
    />

    <form action="{{ $isEdit ? route('admin.admin.update', $admin) : route('admin.admin.store') }}" method="POST" class="max-w-2xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <x-form-input name="nama" label="Nama Lengkap" :value="$admin->nama" required maxlength="255" />
            <x-form-input name="email" type="email" label="Alamat Email" :value="$admin->email" required maxlength="255" />
            <x-form-input name="no_telepon" label="Nomor Telepon" :value="$admin->no_telepon" maxlength="20" hint="Opsional, gunakan format 08xxxxxxxxxx." />

            <div class="pt-5 border-t border-line grid sm:grid-cols-2 gap-5">
                <x-form-input name="password" type="password" label="Kata Sandi" :required="! $isEdit" autocomplete="new-password" hint="{{ $isEdit ? 'Kosongkan bila tidak ingin mengubah kata sandi.' : 'Minimal 6 karakter.' }}" />
                <x-form-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" :required="! $isEdit" autocomplete="new-password" />
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.admin.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Admin' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
