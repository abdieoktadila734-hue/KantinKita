<x-layouts.dashboard :title="$isEdit ? 'Edit Data Murid' : 'Tambah Data Murid'">
    <x-page-header
        :title="$isEdit ? 'Edit Data Murid' : 'Tambah Data Murid'"
        subtitle="Murid masuk ke portal menggunakan NIS dan kata sandi untuk melihat katalog menu serta ketersediaan stok."
        :backUrl="route('admin.murid.index')"
        backLabel="Kembali ke daftar murid"
    />

    <form action="{{ $isEdit ? route('admin.murid.update', $murid) : route('admin.murid.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-input name="nis" label="NIS" :value="$murid->nis" required maxlength="20" hint="Nomor induk siswa, digunakan sebagai username." />
                <x-form-input name="nama" label="Nama Lengkap" :value="$murid->nama" required maxlength="255" />
                <x-form-input name="kelas" label="Kelas" :value="$murid->kelas" required maxlength="20" placeholder="Mis. X-1" />
                <x-form-select name="jenis_kelamin" label="Jenis Kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :value="$murid->jenis_kelamin" :placeholder="false" :required="true" />
                <x-form-input name="email" type="email" label="Email" :value="$murid->email" maxlength="255" hint="Opsional." />
                <x-form-input name="no_telepon" label="Nomor Telepon" :value="$murid->no_telepon" maxlength="20" hint="Opsional." />
            </div>

            <div class="pt-5 border-t border-line grid sm:grid-cols-2 gap-5">
                <x-form-input name="password" type="password" label="Kata Sandi" :required="! $isEdit" autocomplete="new-password" hint="{{ $isEdit ? 'Kosongkan bila tidak ingin mengubah kata sandi.' : 'Minimal 6 karakter.' }}" />
                <x-form-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" :required="! $isEdit" autocomplete="new-password" />
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.murid.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Murid' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
