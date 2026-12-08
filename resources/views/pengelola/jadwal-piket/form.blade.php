<x-layouts.dashboard :title="$isEdit ? 'Edit Jadwal Piket' : 'Tambah Jadwal Piket'">
    <div class="max-w-2xl mx-auto">
        <x-page-header
            :title="$isEdit ? 'Edit Jadwal Piket' : 'Tambah Jadwal Piket'"
            subtitle="Tentukan petugas, tanggal, jam shift, dan status kehadiran."
            :backUrl="route('pengelola.jadwal-piket.index')"
        />

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card">
            <form
                action="{{ $isEdit ? route('pengelola.jadwal-piket.update', $jadwalPiket) : route('pengelola.jadwal-piket.store') }}"
                method="POST"
                class="space-y-5"
            >
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <x-form-select
                    name="pengelola_kantin_id"
                    label="Petugas Kantin"
                    :value="$jadwalPiket->pengelola_kantin_id"
                    :options="$staf->pluck('nama', 'id')->all()"
                    required
                />

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-form-input name="tanggal" type="date" label="Tanggal" :value="$jadwalPiket->tanggal?->format('Y-m-d')" required />
                    <x-form-input name="jam_mulai" type="time" label="Jam Mulai" :value="$jadwalPiket->jam_mulai ? substr($jadwalPiket->jam_mulai, 0, 5) : ''" required />
                    <x-form-input name="jam_selesai" type="time" label="Jam Selesai" :value="$jadwalPiket->jam_selesai ? substr($jadwalPiket->jam_selesai, 0, 5) : ''" required />
                </div>

                <x-form-select
                    name="status"
                    label="Status Kehadiran"
                    :value="$jadwalPiket->status"
                    :options="['terjadwal' => 'Terjadwal', 'hadir' => 'Hadir', 'tidak_hadir' => 'Tidak Hadir']"
                    required
                />

                <x-form-textarea name="catatan" label="Catatan (Opsional)" :value="$jadwalPiket->catatan" />

                <div class="pt-3 flex items-center justify-end gap-3 border-t border-line">
                    <x-button :href="route('pengelola.jadwal-piket.index')" variant="secondary">Batal</x-button>
                    <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}</x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>

