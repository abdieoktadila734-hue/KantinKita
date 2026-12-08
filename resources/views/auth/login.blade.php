<x-layouts.guest title="Masuk">
    @php($hasError = $errors->any())

    <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center py-2 sm:py-6">
        <section class="lg:col-span-6 space-y-7">
            <div class="fade-up fade-delay-1 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-soft text-brand-soft-text text-xs font-semibold border border-brand/15">
                <span class="h-2 w-2 rounded-full bg-brand"></span>
                <span>Platform Kantin Sekolah Terintegrasi</span>
            </div>

            <div class="fade-up fade-delay-2 space-y-4">
                <h1 class="text-3xl sm:text-4xl lg:text-[3.35rem] font-display font-extrabold text-ink leading-[1.08]">
                    Jajan tenang, stok jelas, bayar <span class="text-brand">tunai</span> di kantin.
                </h1>
                <p class="text-base sm:text-lg text-ink-secondary max-w-xl leading-relaxed">
                    Papan menu langsung memperlihatkan sisa stok setiap kantin. Pengelola mencatat penjualan tunai dan bahan baku, admin memantau seluruh kantin dalam satu laporan.
                </p>
            </div>

            <div class="fade-up fade-delay-3 relative rounded-[2rem] bg-surface/80 glass-surface border border-line shadow-card p-6 sm:p-7 overflow-hidden">
                <div class="absolute -right-10 -top-12 h-40 w-40 rounded-full bg-brand-tint/25 blur-2xl" aria-hidden="true"></div>

                <div class="relative flex flex-col sm:flex-row items-center gap-6">
                    <div class="animate-float-bowl w-40 shrink-0">
                        <svg class="w-full h-auto" viewBox="0 0 220 190" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <ellipse cx="110" cy="168" rx="62" ry="10" class="fill-brand/10 dark:fill-brand/15" />
                            <circle cx="110" cy="96" r="76" class="fill-brand-tint/30 dark:fill-brand/10" />
                            <path d="M48 104h124a62 62 0 0 1-124 0Z" class="fill-brand/15 stroke-brand" stroke-width="3" stroke-linejoin="round" />
                            <path d="M64 104c5-21 21-34 46-34s41 13 46 34" class="stroke-brand-tint" stroke-width="3.2" stroke-linecap="round" />
                            <circle cx="88" cy="92" r="7" class="fill-warning" />
                            <circle cx="110" cy="86" r="8" class="fill-brand" />
                            <circle cx="132" cy="94" r="6" class="fill-brand-tint" />
                            <path d="M78 144h64" class="stroke-brand/40" stroke-width="4" stroke-linecap="round" />
                            <g class="stroke-brand/60" stroke-width="2.6" stroke-linecap="round">
                                <path class="steam-wisp" d="M92 62c-5-8 5-12 0-20" />
                                <path class="steam-wisp steam-wisp--delay-1" d="M112 54c-5-8 5-12 0-20" />
                                <path class="steam-wisp steam-wisp--delay-2" d="M132 62c-5-8 5-12 0-20" />
                            </g>
                        </svg>
                    </div>

                    <ul class="space-y-3 text-sm sm:text-[0.95rem]">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-brand shrink-0"></span>
                            <p class="text-ink-body"><strong class="text-ink">Murid</strong> masuk dengan <strong>NIS</strong> untuk melihat katalog, sisa stok, dan pengumuman.</p>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-accent shrink-0"></span>
                            <p class="text-ink-body"><strong class="text-ink">Pengelola</strong> melayani kasir tunai dan mencatat stok bahan baku kantinnya.</p>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-brand-tint shrink-0"></span>
                            <p class="text-ink-body"><strong class="text-ink">Admin</strong> memantau omzet, menu, pemasok, dan jadwal piket seluruh kantin.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="lg:col-span-6 fade-up fade-delay-4">
            <div
                x-data="{
                    identifier: @js(old('identifier', '')),
                    password: '',
                    showPassword: false,
                    submitting: false,
                    shake: false,
                    hasError: @js($hasError),
                    init() {
                        if (this.hasError) {
                            this.shake = true;
                            setTimeout(() => { this.shake = false; }, 500);
                        }
                    }
                }"
                :class="shake && 'animate-shake'"
                class="relative rounded-[2rem] bg-surface border border-line shadow-elevated p-6 sm:p-8"
            >
                <div class="absolute -inset-px -z-10 rounded-[2rem] bg-gradient-to-br from-brand-tint/25 via-transparent to-accent/20 opacity-70 blur-sm" aria-hidden="true"></div>

                <div class="mb-6">
                    <h2 class="text-2xl font-display font-bold text-ink">Masuk ke Akun Anda</h2>
                    <p class="mt-1 text-sm text-ink-secondary">Masukkan email atau NIS dan kata sandi Anda.</p>
                </div>

                <form action="{{ route('login.submit') }}" method="POST" @submit="submitting = true" class="space-y-4">
                    @csrf

                    <div>
                        <label for="identifier" class="block text-sm font-medium text-ink mb-1.5">Email atau NIS</label>
                        <input
                            id="identifier"
                            name="identifier"
                            type="text"
                            x-model="identifier"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan email atau NIS"
                            class="auth-input w-full min-h-[48px] px-4 py-2.5 rounded-xl bg-surface border text-ink placeholder:text-ink-muted text-sm sm:text-base @error('identifier') border-danger @else border-line @enderror"
                        />
                        <p class="mt-1.5 text-xs text-ink-muted">Murid masuk dengan NIS. Pengelola dan admin masuk dengan email.</p>
                        @error('identifier')
                            <p class="mt-1 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-ink mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                x-model="password"
                                required
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                class="auth-input w-full min-h-[48px] pl-4 pr-12 py-2.5 rounded-xl bg-surface border text-ink placeholder:text-ink-muted text-sm sm:text-base @error('password') border-danger @else border-line @enderror"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                :aria-pressed="showPassword"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 h-10 w-10 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-muted transition-colors cursor-pointer"
                            >
                                <svg x-show="!showPassword" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                    <line x1="2" x2="22" y1="2" y2="22" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-1">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none min-h-[44px]">
                            <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-line text-brand focus:ring-brand">
                            <span class="text-sm text-ink-secondary">Ingat saya</span>
                        </label>

                        <a href="{{ route('register') }}" class="text-sm font-semibold text-brand hover:text-brand-hover transition-colors">
                            Daftar Akun Murid
                        </a>
                    </div>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="w-full min-h-[50px] px-5 py-3 rounded-2xl bg-brand hover:bg-brand-hover text-on-brand font-semibold text-base shadow-sm transition-all duration-200 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed inline-flex items-center justify-center gap-2.5"
                    >
                        <svg x-show="submitting" x-cloak class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-25" />
                            <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                        </svg>
                        <span x-text="submitting ? 'Memverifikasi…' : 'Masuk Sekarang'">Masuk Sekarang</span>
                    </button>
                </form>
            </div>
        </section>
    </div>
</x-layouts.guest>
