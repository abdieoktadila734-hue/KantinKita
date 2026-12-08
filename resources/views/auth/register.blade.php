<x-layouts.guest title="Daftar Murid">
    <div class="max-w-xl mx-auto py-4 sm:py-8">
        <div class="rounded-3xl bg-surface border border-line shadow-elevated p-6 sm:p-8" x-data="{ submitting: false }">
            <div class="mb-6">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-secondary hover:text-brand mb-3">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Kembali ke Halaman Masuk</span>
                </a>
                <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink">Pendaftaran Akun Murid</h1>
                <p class="mt-1 text-sm text-ink-secondary">Buat akun siswa untuk melihat katalog menu, sisa stok, dan pengumuman kantin.</p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" @submit="submitting = true" class="space-y-4">
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-form-input name="nis" label="Nomor Induk Siswa (NIS)" placeholder="Mis. 2026099" required />
                    <x-form-input name="kelas" label="Kelas" placeholder="Mis. XI IPA 2" required />
                </div>

                <x-form-input name="nama" label="Nama Lengkap" placeholder="Masukkan nama lengkap siswa" required />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-form-select
                        name="jenis_kelamin"
                        label="Jenis Kelamin"
                        :options="['L' => 'Laki-laki', 'P' => 'Perempuan']"
                        required
                    />
                    <x-form-input name="no_telepon" label="No. Telepon / WhatsApp" placeholder="08xxxxxxxxxx (opsional)" />
                </div>

                <x-form-input name="email" type="email" label="Email (Opsional)" placeholder="siswa@sekolah.sch.id" hint="Boleh dikosongkan. Masuk tetap menggunakan NIS." />

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-form-input name="password" type="password" label="Kata Sandi" placeholder="Minimal 6 karakter" required />
                    <x-form-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" placeholder="Ulangi kata sandi" required />
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full min-h-[48px] mt-2 px-5 py-3 rounded-2xl bg-brand hover:bg-brand-hover text-on-brand font-semibold text-base shadow-sm transition-colors cursor-pointer disabled:opacity-60"
                >
                    <span x-show="!submitting">Daftar &amp; Masuk</span>
                    <span x-show="submitting" x-cloak>Mendaftarkan Akun...</span>
                </button>
            </form>
        </div>
    </div>
</x-layouts.guest>

