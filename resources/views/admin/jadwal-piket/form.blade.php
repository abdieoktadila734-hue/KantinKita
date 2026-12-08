<x-layouts.dashboard :title="$isEdit ? 'Edit Jadwal Piket' : 'Tambah Jadwal Piket'">
    <x-page-header
        :title="$isEdit ? 'Edit Jadwal Piket' : 'Tambah Jadwal Piket'"
        subtitle="Pilih kantin terlebih dahulu, lalu tentukan pengelola yang bertugas pada tanggal tersebut."
        :backUrl="route('admin.jadwal-piket.index')"
        backLabel="Kembali ke daftar jadwal"
    />

    <form action="{{ $isEdit ? route('admin.jadwal-piket.update', $jadwalPiket) : route('admin.jadwal-piket.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-select
                    name="kantin_id"
                    label="Kantin"
                    :options="$kantins->pluck('nama_kantin', 'id')->all()"
                    :value="$jadwalPiket->kantin_id"
                    :placeholder="false"
                    :required="true"
                />
                <x-form-select
                    name="pengelola_kantin_id"
                    label="Pengelola Bertugas"
                    :options="$pengelolas->mapWithKeys(fn ($p) => [$p->id => $p->nama . ' — ' . ($p->kantin?->nama_kantin ?? '-')])->all()"
                    :value="$jadwalPiket->pengelola_kantin_id"
                    :placeholder="false"
                    :required="true"
                    hint="Pengelola harus terdaftar pada kantin yang dipilih."
                />
                <x-form-input name="tanggal" type="date" label="Tanggal Tugas" :value="$jadwalPiket->tanggal?->format('Y-m-d')" required />
                <x-form-select name="status" label="Status Kehadiran" :options="['terjadwal' => 'Terjadwal', 'hadir' => 'Hadir', 'tidak_hadir' => 'Tidak Hadir']" :value="$jadwalPiket->status" :placeholder="false" :required="true" />
                <x-form-input name="jam_mulai" type="time" label="Jam Mulai" :value="$jadwalPiket->jam_mulai ? substr($jadwalPiket->jam_mulai, 0, 5) : ''" required />
                <x-form-input name="jam_selesai" type="time" label="Jam Selesai" :value="$jadwalPiket->jam_selesai ? substr($jadwalPiket->jam_selesai, 0, 5) : ''" required />
            </div>

            <x-form-textarea name="catatan" label="Catatan" :value="$jadwalPiket->catatan" rows="3" maxlength="500" hint="Opsional, mis. area tugas atau pesan khusus." />

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.jadwal-piket.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Jadwal' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
