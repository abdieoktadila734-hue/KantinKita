<section
    x-show="step === 'table'"
    x-transition.opacity.duration.200ms
    aria-labelledby="step1-heading"
    class="rounded-2xl border border-[#E5E7EB] dark:border-[#2E3035] bg-[#FCFBF9] dark:bg-[#1B1C1F] shadow-sm overflow-hidden"
>
    {{-- Top toolbar: progress indicator + search --}}
    <div class="p-5 sm:p-6 border-b border-[#E5E7EB] dark:border-[#2E3035] bg-[#F7F8FA] dark:bg-[#222428] space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F766E] dark:text-[#5EEAD4]">
                    Langkah 1 dari 3 · Daftar Produk
                </p>
                <h2 id="step1-heading" class="mt-1 text-lg sm:text-xl font-display font-bold text-[#1F2937] dark:text-[#F3F4F6]">
                    Input Stok Harian Per Produk
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6]" data-testid="progress-text">
                        <span x-text="filledCount"></span> dari <span x-text="products.length"></span> produk sudah diisi
                    </p>
                    <div class="mt-1.5 w-44 h-2 rounded-full bg-[#E5E7EB] dark:bg-[#32353B] overflow-hidden">
                        <div
                            class="h-full rounded-full bg-[#0F766E] dark:bg-[#2DD4BF] transition-all duration-200"
                            :style="`width: ${progressPercent}%`"
                        ></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-sm">
                <label for="search-produk" class="sr-only">Cari produk</label>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#6B7280] dark:text-[#9CA3AF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input
                    id="search-produk"
                    type="search"
                    x-model.trim="searchQuery"
                    placeholder="Cari produk..."
                    class="w-full min-h-11 pl-10 pr-4 rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border border-[#D1D5DB] dark:border-[#374151] text-sm text-[#1F2937] dark:text-[#F3F4F6] placeholder-[#6B7280] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/35 focus:border-[#0F766E] transition-colors duration-150"
                />
            </div>

            <template x-if="hasPreviousSuggestion">
                <p class="text-xs text-[#4B5563] dark:text-[#9CA3AF]">
                    Tip: Stok awal otomatis disarankan dari stok akhir kemarin saat membuka Detail.
                </p>
            </template>
        </div>
    </div>

    {{-- Empty state when no products exist --}}
    <template x-if="products.length === 0">
        <div class="p-10 text-center">
            <div class="mx-auto w-12 h-12 rounded-2xl bg-[#F3F4F6] dark:bg-[#26282D] flex items-center justify-center text-[#6B7280] dark:text-[#9CA3AF]">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                </svg>
            </div>
            <p class="mt-3 text-base font-semibold text-[#1F2937] dark:text-[#F3F4F6]">Belum ada produk</p>
            <p class="mt-1 text-sm text-[#4B5563] dark:text-[#9CA3AF]">Tambahkan menu Kantin Utama terlebih dahulu untuk memulai rekap harian.</p>
        </div>
    </template>

    {{-- Desktop Table --}}
    <template x-if="products.length > 0">
        <div>
            <div class="hidden md:block overflow-x-auto max-h-[560px]">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="sticky top-0 z-10 bg-[#F3F4F6] dark:bg-[#25272C] text-xs font-semibold uppercase tracking-wider text-[#4B5563] dark:text-[#D1D5DB] border-b border-[#E5E7EB] dark:border-[#2E3035]">
                        <tr>
                            <th class="px-4 py-3.5 w-12">No</th>
                            <th class="px-4 py-3.5 w-16">Foto</th>
                            <th class="px-4 py-3.5">Nama Produk</th>
                            <th class="px-4 py-3.5 text-right">Harga</th>
                            <th class="px-4 py-3.5 text-right">Stok Awal</th>
                            <th class="px-4 py-3.5 text-right">Stok Akhir</th>
                            <th class="px-4 py-3.5 text-right">Terjual</th>
                            <th class="px-4 py-3.5 text-right">Pendapatan Seharusnya</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB] dark:divide-[#2E3035]">
                        <template x-for="(product, index) in filteredProducts" :key="product.id">
                            <tr class="odd:bg-[#FCFBF9] even:bg-[#F9F9F7] dark:odd:bg-[#1B1C1F] dark:even:bg-[#1F2024] hover:bg-[#F3F4F6]/80 dark:hover:bg-[#26282D] transition-colors duration-150">
                                <td class="px-4 py-3.5 text-[#4B5563] dark:text-[#9CA3AF] tabular-nums" x-text="index + 1"></td>
                                <td class="px-4 py-3.5">
                                    <template x-if="product.foto_url">
                                        <img
                                            :src="product.foto_url"
                                            :alt="product.nama_menu"
                                            class="w-11 h-11 rounded-xl object-cover border border-[#E5E7EB] dark:border-[#32353B] bg-[#F3F4F6]"
                                        />
                                    </template>
                                    <template x-if="!product.foto_url">
                                        <div class="w-11 h-11 rounded-xl border border-[#E5E7EB] dark:border-[#32353B] bg-[#F3F4F6] dark:bg-[#26282D] flex items-center justify-center text-[#6B7280] dark:text-[#9CA3AF]">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                                <circle cx="8.5" cy="8.5" r="1.5" />
                                                <path d="m21 15-5-5L5 21" />
                                            </svg>
                                        </div>
                                    </template>
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-[#1F2937] dark:text-[#F3F4F6]" x-text="product.nama_menu"></td>
                                <td class="px-4 py-3.5 text-right text-[#374151] dark:text-[#D1D5DB] tabular-nums whitespace-nowrap" x-text="formatRupiah(product.harga)"></td>
                                <td class="px-4 py-3.5 text-right text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="isFilled(product.id) ? formatNumber(entries[product.id].stok_awal) : '-'"></td>
                                <td class="px-4 py-3.5 text-right text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="isFilled(product.id) ? formatNumber(entries[product.id].stok_akhir) : '-'"></td>
                                <td class="px-4 py-3.5 text-right font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="isFilled(product.id) ? formatNumber(getRowTerjual(product.id)) : '-'"></td>
                                <td class="px-4 py-3.5 text-right font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums whitespace-nowrap" x-text="isFilled(product.id) ? formatRupiah(getRowRevenue(product)) : '-'"></td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span
                                        x-show="!isFilled(product.id)"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#E5E7EB]/80 dark:bg-[#2E3035] text-[#374151] dark:text-[#D1D5DB]"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#6B7280]"></span>
                                        Belum diisi
                                    </span>
                                    <span
                                        x-show="isFilled(product.id)"
                                        x-cloak
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#ECFDF5] dark:bg-[#064E3B]/50 text-[#065F46] dark:text-[#6EE7B7]"
                                    >
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                        Selesai
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <button
                                        type="button"
                                        @click="openDetail(product)"
                                        class="inline-flex items-center justify-center min-h-9 px-3.5 rounded-xl border border-[#0F766E]/30 dark:border-[#2DD4BF]/30 bg-[#F0FDFA] dark:bg-[#0F766E]/20 text-xs font-semibold text-[#0F766E] dark:text-[#5EEAD4] hover:bg-[#CCFBF1] dark:hover:bg-[#0F766E]/35 focus:outline-none focus:ring-2 focus:ring-[#0F766E]/40 transition-colors duration-150 cursor-pointer"
                                    >
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filteredProducts.length === 0">
                            <tr>
                                <td colspan="10" class="px-4 py-8 text-center text-sm text-[#4B5563] dark:text-[#9CA3AF]">
                                    Produk tidak ditemukan untuk kata kunci tersebut.
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden divide-y divide-[#E5E7EB] dark:divide-[#2E3035]">
                <template x-for="(product, index) in filteredProducts" :key="'m-' + product.id">
                    <div class="p-4 space-y-3 bg-[#FCFBF9] dark:bg-[#1B1C1F]">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <template x-if="product.foto_url">
                                    <img :src="product.foto_url" :alt="product.nama_menu" class="w-12 h-12 rounded-xl object-cover border border-[#E5E7EB] dark:border-[#32353B] shrink-0" />
                                </template>
                                <template x-if="!product.foto_url">
                                    <div class="w-12 h-12 rounded-xl border border-[#E5E7EB] dark:border-[#32353B] bg-[#F3F4F6] dark:bg-[#26282D] flex items-center justify-center text-[#6B7280] shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                            <rect x="3" y="3" width="18" height="18" rx="3" />
                                            <circle cx="8.5" cy="8.5" r="1.5" />
                                            <path d="m21 15-5-5L5 21" />
                                        </svg>
                                    </div>
                                </template>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6] truncate" x-text="`${index + 1}. ${product.nama_menu}`"></p>
                                    <p class="text-xs text-[#4B5563] dark:text-[#9CA3AF] tabular-nums" x-text="formatRupiah(product.harga)"></p>
                                </div>
                            </div>
                            <span
                                x-show="!isFilled(product.id)"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium bg-[#E5E7EB]/80 dark:bg-[#2E3035] text-[#374151] dark:text-[#D1D5DB] shrink-0"
                            >Belum diisi</span>
                            <span
                                x-show="isFilled(product.id)"
                                x-cloak
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#ECFDF5] dark:bg-[#064E3B]/50 text-[#065F46] dark:text-[#6EE7B7] shrink-0"
                            >Selesai</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 rounded-xl bg-[#F7F8FA] dark:bg-[#222428] p-3 text-xs">
                            <div>
                                <span class="text-[#6B7280] dark:text-[#9CA3AF]">Stok Awal:</span>
                                <span class="font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="isFilled(product.id) ? formatNumber(entries[product.id].stok_awal) : '-'"></span>
                            </div>
                            <div>
                                <span class="text-[#6B7280] dark:text-[#9CA3AF]">Stok Akhir:</span>
                                <span class="font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="isFilled(product.id) ? formatNumber(entries[product.id].stok_akhir) : '-'"></span>
                            </div>
                            <div>
                                <span class="text-[#6B7280] dark:text-[#9CA3AF]">Terjual:</span>
                                <span class="font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="isFilled(product.id) ? formatNumber(getRowTerjual(product.id)) : '-'"></span>
                            </div>
                            <div>
                                <span class="text-[#6B7280] dark:text-[#9CA3AF]">Pendapatan:</span>
                                <span class="font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="isFilled(product.id) ? formatRupiah(getRowRevenue(product)) : '-'"></span>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="openDetail(product)"
                            class="w-full min-h-11 rounded-xl border border-[#0F766E]/30 dark:border-[#2DD4BF]/30 bg-[#F0FDFA] dark:bg-[#0F766E]/20 text-sm font-semibold text-[#0F766E] dark:text-[#5EEAD4] hover:bg-[#CCFBF1] transition-colors duration-150 cursor-pointer"
                        >
                            Detail
                        </button>
                    </div>
                </template>
                <template x-if="filteredProducts.length === 0">
                    <div class="p-6 text-center text-sm text-[#4B5563] dark:text-[#9CA3AF]">
                        Produk tidak ditemukan untuk kata kunci tersebut.
                    </div>
                </template>
            </div>
        </div>
    </template>

    {{-- Footer CTA: Hitung Semua --}}
    <div class="p-5 sm:p-6 border-t border-[#E5E7EB] dark:border-[#2E3035] bg-[#F7F8FA] dark:bg-[#222428] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p x-show="!allFilled" class="text-sm font-medium text-[#4B5563] dark:text-[#9CA3AF]">
                Isi semua produk terlebih dahulu
            </p>
            <p x-show="allFilled" x-cloak class="text-sm font-medium text-[#065F46] dark:text-[#6EE7B7]">
                Semua produk sudah diisi. Lanjutkan ke ringkasan perhitungan akhir.
            </p>
        </div>

        <button
            type="button"
            :disabled="!allFilled"
            @click="goToSummary()"
            class="min-h-11 px-6 rounded-xl text-sm font-semibold transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-[#0F766E]/40"
            :class="allFilled
                ? 'bg-[#0F766E] hover:bg-[#115E59] text-[#F9FAFB] cursor-pointer shadow-xs'
                : 'bg-[#E5E7EB] dark:bg-[#2E3035] text-[#6B7280] dark:text-[#9CA3AF] cursor-not-allowed'"
        >
            Hitung Semua
        </button>
    </div>
</section>

