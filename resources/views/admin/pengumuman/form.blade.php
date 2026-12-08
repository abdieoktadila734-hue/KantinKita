<x-layouts.dashboard :title="$isEdit ? 'Edit Pengumuman' : 'Tulis Pengumuman'">
    <x-page-header
        :title="$isEdit ? 'Edit Pengumuman' : 'Tulis Pengumuman Baru'"
        subtitle="Pengumuman berstatus terbit dan berada dalam periode aktif akan tampil di portal murid."
        :backUrl="route('admin.pengumuman.index')"
        backLabel="Kembali ke daftar pengumuman"
    />

    <form action="{{ $isEdit ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="rounded-3xl bg-surface border border-line p-6 sm:p-8 shadow-card space-y-5">
            <x-form-input name="judul" label="Judul Pengumuman" :value="$pengumuman->judul" required maxlength="255" placeholder="Mis. Jam Operasional Selama Pekan Ujian" />
            <x-form-textarea name="isi" label="Isi Pengumuman" :value="$pengumuman->isi" rows="6" required maxlength="3000" hint="Maksimal 3000 karakter." />

            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-select
                    name="kantin_id"
                    label="Kantin Terkait"
                    :options="$kantins->pluck('nama_kantin', 'id')->all()"
                    :value="$pengumuman->kantin_id"
                    placeholder="Semua Kantin"
                    hint="Biarkan kosong untuk pengumuman umum sekolah."
                />
                <x-form-select name="status" label="Status" :options="['draft' => 'Draft', 'terbit' => 'Terbit', 'arsip' => 'Arsip']" :value="$pengumuman->status" :placeholder="false" :required="true" />
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <x-form-input name="tanggal_mulai" type="date" label="Tanggal Mulai" :value="$pengumuman->tanggal_mulai?->format('Y-m-d')" hint="Opsional. Kosong berarti berlaku segera." />
                <x-form-input name="tanggal_berakhir" type="date" label="Tanggal Berakhir" :value="$pengumuman->tanggal_berakhir?->format('Y-m-d')" hint="Opsional. Kosong berarti tanpa batas." />
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button :href="route('admin.pengumuman.index')" variant="secondary">Batal</x-button>
                <x-button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Pengumuman' }}</x-button>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
