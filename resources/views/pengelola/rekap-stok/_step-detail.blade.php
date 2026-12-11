<section
    x-show="step === 'detail' && activeProduct"
    x-cloak
    x-transition.opacity.duration.200ms
    aria-labelledby="step2-heading"
    class="rounded-2xl border border-[#E5E7EB] dark:border-[#2E3035] bg-[#FCFBF9] dark:bg-[#1B1C1F] shadow-sm overflow-hidden"
>
    <div class="p-5 sm:p-6 border-b border-[#E5E7EB] dark:border-[#2E3035] bg-[#F7F8FA] dark:bg-[#222428] flex items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#0F766E] dark:text-[#5EEAD4]">
                Langkah 2 dari 3 · Detail Produk
            </p>
            <h2 id="step2-heading" class="mt-1 text-lg sm:text-xl font-display font-bold text-[#1F2937] dark:text-[#F3F4F6]" x-text="activeProduct?.nama_menu"></h2>
        </div>

        <button
            type="button"
            @click="cancelDetail()"
            class="min-h-10 px-4 rounded-xl border border-[#D1D5DB] dark:border-[#374151] bg-[#FCFBF9] dark:bg-[#18191C] text-sm font-medium text-[#374151] dark:text-[#D1D5DB] hover:bg-[#F3F4F6] dark:hover:bg-[#26282D] transition-colors duration-150 cursor-pointer"
        >
            Batal
        </button>
    </div>

    <form @submit.prevent="saveDetail()" class="p-5 sm:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
            {{-- Large photo + product details --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="aspect-4/3 rounded-2xl overflow-hidden border border-[#E5E7EB] dark:border-[#2E3035] bg-[#F3F4F6] dark:bg-[#26282D] flex items-center justify-center">
                    <template x-if="activeProduct?.foto_url">
                        <img
                            :src="activeProduct.foto_url"
                            :alt="activeProduct.nama_menu"
                            class="w-full h-full object-cover"
                        />
                    </template>
                    <template x-if="!activeProduct?.foto_url">
                        <div class="flex flex-col items-center gap-2 text-[#6B7280] dark:text-[#9CA3AF]">
                            <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="m21 15-5-5L5 21" />
                            </svg>
                            <span class="text-xs font-medium">Tidak ada foto produk</span>
                        </div>
                    </template>
                </div>

                <div class="rounded-2xl border border-[#E5E7EB] dark:border-[#2E3035] bg-[#F7F8FA] dark:bg-[#222428] p-4 space-y-2">
                    <p class="text-base font-bold text-[#1F2937] dark:text-[#F3F4F6]" x-text="activeProduct?.nama_menu"></p>
                    <p class="text-sm leading-relaxed text-[#4B5563] dark:text-[#9CA3AF]" x-text="activeProduct?.deskripsi"></p>
                    <div class="pt-2 border-t border-[#E5E7EB] dark:border-[#2E3035] flex items-center justify-between">
                        <span class="text-xs font-medium uppercase tracking-wider text-[#6B7280] dark:text-[#9CA3AF]">Harga Satuan</span>
                        <span class="text-base font-bold text-[#0F766E] dark:text-[#5EEAD4] tabular-nums" x-text="formatRupiah(activeProduct?.harga || 0)"></span>
                    </div>
                </div>
            </div>

            {{-- Inputs + Live Auto-Calculation --}}
            <div class="lg:col-span-7 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="input-stok-awal" class="block text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6]">
                            Stok Awal <span class="text-[#991B1B] dark:text-[#FCA5A5]">*</span>
                        </label>
                        <input
                            id="input-stok-awal"
                            type="number"
                            min="0"
                            step="1"
                            inputmode="numeric"
                            x-model="detailForm.stok_awal"
                            @input="validateDetail()"
                            placeholder="Contoh: 30"
                            class="mt-1.5 w-full min-h-12 px-4 rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border text-base text-[#1F2937] dark:text-[#F3F4F6] tabular-nums focus:outline-none focus:ring-2 transition-colors duration-150"
                            :class="detailErrors.stok_awal ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#D1D5DB] dark:border-[#374151] focus:ring-[#0F766E]/35 focus:border-[#0F766E]'"
                        />
                        <p x-show="detailErrors.stok_awal" x-text="detailErrors.stok_awal" class="mt-1.5 text-xs font-medium text-[#B91C1C] dark:text-[#FCA5A5]"></p>
                        <p
                            x-show="!detailErrors.stok_awal && activeProduct?.suggested_stok_awal !== null && !isFilled(activeProduct?.id)"
                            class="mt-1.5 text-xs text-[#4B5563] dark:text-[#9CA3AF]"
                        >
                            Disarankan dari stok akhir kemarin: <span class="font-semibold" x-text="activeProduct?.suggested_stok_awal"></span>
                        </p>
                    </div>

                    <div>
                        <label for="input-stok-akhir" class="block text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6]">
                            Stok Akhir <span class="text-[#991B1B] dark:text-[#FCA5A5]">*</span>
                        </label>
                        <input
                            id="input-stok-akhir"
                            type="number"
                            min="0"
                            step="1"
                            inputmode="numeric"
                            x-model="detailForm.stok_akhir"
                            @input="validateDetail()"
                            placeholder="Contoh: 5"
                            class="mt-1.5 w-full min-h-12 px-4 rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border text-base text-[#1F2937] dark:text-[#F3F4F6] tabular-nums focus:outline-none focus:ring-2 transition-colors duration-150"
                            :class="detailErrors.stok_akhir ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#D1D5DB] dark:border-[#374151] focus:ring-[#0F766E]/35 focus:border-[#0F766E]'"
                        />
                        <p x-show="detailErrors.stok_akhir" x-text="detailErrors.stok_akhir" class="mt-1.5 text-xs font-medium text-[#B91C1C] dark:text-[#FCA5A5]"></p>
                    </div>
                </div>

                {{-- Live auto-calculation preview --}}
                <div class="rounded-2xl border border-[#E5E7EB] dark:border-[#2E3035] bg-[#F7F8FA] dark:bg-[#222428] p-5 space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#4B5563] dark:text-[#9CA3AF]">
                        Perhitungan Otomatis
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border border-[#E5E7EB] dark:border-[#2E3035] p-4">
                            <p class="text-xs font-medium text-[#6B7280] dark:text-[#9CA3AF]">Terjual</p>
                            <p class="mt-1 text-2xl font-display font-bold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" data-testid="detail-terjual">
                                <span x-text="detailPreview.valid ? formatNumber(detailPreview.terjual) : '-'"></span>
                                <span x-show="detailPreview.valid" class="text-sm font-normal text-[#6B7280] dark:text-[#9CA3AF]">porsi</span>
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border border-[#E5E7EB] dark:border-[#2E3035] p-4">
                            <p class="text-xs font-medium text-[#6B7280] dark:text-[#9CA3AF]">Pendapatan Seharusnya</p>
                            <p class="mt-1 text-2xl font-display font-bold text-[#0F766E] dark:text-[#5EEAD4] tabular-nums" data-testid="detail-pendapatan">
                                <span x-text="detailPreview.valid ? formatRupiah(detailPreview.pendapatan) : '-'"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                    <button
                        type="button"
                        @click="cancelDetail()"
                        class="min-h-11 px-5 rounded-xl border border-[#D1D5DB] dark:border-[#374151] bg-[#FCFBF9] dark:bg-[#18191C] text-sm font-semibold text-[#374151] dark:text-[#D1D5DB] hover:bg-[#F3F4F6] dark:hover:bg-[#26282D] transition-colors duration-150 cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="min-h-11 px-6 rounded-xl bg-[#0F766E] hover:bg-[#115E59] text-sm font-semibold text-[#F9FAFB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/40 transition-colors duration-150 cursor-pointer"
                    >
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </form>
</section>

