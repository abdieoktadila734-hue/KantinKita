<x-layouts.dashboard :title="$isEdit ? 'Edit Pengelola Kantin' : 'Tambah Pengelola Kantin'">
    <x-page-header
        :title="$isEdit ? 'Edit Pengelola Kantin' : 'Tambah Pengelola Kantin'"
        subtitle="Akun pengelola terhubung langsung ke satu kantin dan menjadi batas akses seluruh data operasionalnya."
        :backUrl="route('admin.pengelola-kantin.index')"
        backLabel="Kembali ke daftar pengelola"
    />

    <form action="{{ $isEdit ? route('admin.pengelola-kantin.update', $pengelola) : route('admin.pengelola-kantin.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-input name="nama" label="Nama Lengkap" :value="$pengelola->nama" required maxlength="255" />
                <x-form-input name="email" type="email" label="Alamat Email" :value="$pengelola->email" required maxlength="255" hint="Digunakan untuk masuk ke panel pengelola." />
                <x-form-select
                    name="kantin_id"
                    label="Kantin yang Dikelola"
                    :options="$kantins->pluck('nama_kantin', 'id')->all()"
                    :value="$pengelola->kantin_id"
                    :placeholder="false"
                    :required="true"
                />
                <x-form-input name="jabatan" label="Jabatan" :value="$pengelola->jabatan" required maxlength="100" placeholder="Mis. Kepala Stan" />
                <x-form-input name="no_telepon" label="Nomor Telepon" :value="$pengelola->no_telepon" maxlength="20" />
                <x-form-select name="status" label="Status Akun" :options="['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']" :value="$pengelola->status" :placeholder="false" :required="true" />
            </div>

            <div class="pt-5 border-t border-line grid sm:grid-cols-2 gap-5">
                <x-form-input name="password" type="password" label="Kata Sandi" :required="! $isEdit" autocomplete="new-password" hint="{{ $isEdit ? 'Kosongkan bila tidak ingin mengubah kata sandi.' : 'Minimal 6 karakter.' }}" />
                <x-form-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" :required="! $isEdit" autocomplete="new-password" />
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.pengelola-kantin.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pengelola' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
