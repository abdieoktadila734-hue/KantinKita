<section
    x-show="step === 'summary'"
    x-cloak
    x-transition.opacity.duration.200ms
    aria-labelledby="step3-heading"
    class="space-y-6"
>
    {{-- Read-only saved notice --}}
    <template x-if="isFinalized && !isEditing">
        <div class="rounded-2xl border border-[#0F766E]/25 dark:border-[#2DD4BF]/25 bg-[#F0FDFA] dark:bg-[#0F766E]/15 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#CCFBF1] dark:bg-[#0F766E]/30 text-[#0F766E] dark:text-[#5EEAD4] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-[#1F2937] dark:text-[#F3F4F6]">Rekap untuk tanggal ini sudah disimpan</p>
                    <p class="mt-0.5 text-xs text-[#4B5563] dark:text-[#9CA3AF]">
                        <span x-show="canEdit">Anda masih dapat mengubah data rekap selama belum diterima oleh admin sekolah.</span>
                        <span x-show="!canEdit">Rekap ini sudah dikunci karena telah diproses oleh admin sekolah.</span>
                    </p>
                </div>
            </div>

            @if ($canEdit)
                <button
                    type="button"
                    @click="enableEditMode()"
                    class="min-h-10 px-4 rounded-xl bg-[#0F766E] hover:bg-[#115E59] text-sm font-semibold text-[#F9FAFB] transition-colors duration-150 shrink-0 cursor-pointer"
                >
                    Edit Rekap
                </button>
            @endif
        </div>
    </template>

    {{-- Summary Card --}}
    <div class="rounded-2xl border border-[#E5E7EB] dark:border-[#2E3035] bg-[#FCFBF9] dark:bg-[#1B1C1F] shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#E5E7EB] dark:border-[#2E3035] bg-[#F7F8FA] dark:bg-[#222428] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F766E] dark:text-[#5EEAD4]" x-text="isFinalized && !isEditing ? 'Ringkasan Rekap Tersimpan' : 'Langkah 3 dari 3 · Ringkasan & Perhitungan Akhir'"></p>
                <h2 id="step3-heading" class="mt-1 text-lg sm:text-xl font-display font-bold text-[#1F2937] dark:text-[#F3F4F6]">
                    Ringkasan Penjualan Harian
                </h2>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border border-[#E5E7EB] dark:border-[#32353B] text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6]">
                <svg class="w-4 h-4 text-[#0F766E] dark:text-[#5EEAD4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                <span>{{ $tanggalFormatted }}</span>
            </div>
        </div>

        {{-- Breakdown Table (Desktop) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-[#F3F4F6] dark:bg-[#25272C] text-xs font-semibold uppercase tracking-wider text-[#4B5563] dark:text-[#D1D5DB] border-b border-[#E5E7EB] dark:border-[#2E3035]">
                    <tr>
                        <th class="px-5 py-3.5">Nama Produk</th>
                        <th class="px-5 py-3.5 text-right">Stok Awal</th>
                        <th class="px-5 py-3.5 text-right">Stok Akhir</th>
                        <th class="px-5 py-3.5 text-right">Terjual</th>
                        <th class="px-5 py-3.5 text-right">Harga</th>
                        <th class="px-5 py-3.5 text-right">Pendapatan Seharusnya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] dark:divide-[#2E3035]">
                    <template x-for="row in summaryRows" :key="row.id">
                        <tr class="odd:bg-[#FCFBF9] even:bg-[#F9F9F7] dark:odd:bg-[#1B1C1F] dark:even:bg-[#1F2024]">
                            <td class="px-5 py-3.5 font-semibold text-[#1F2937] dark:text-[#F3F4F6]" x-text="row.nama_menu"></td>
                            <td class="px-5 py-3.5 text-right text-[#374151] dark:text-[#D1D5DB] tabular-nums" x-text="formatNumber(row.stok_awal)"></td>
                            <td class="px-5 py-3.5 text-right text-[#374151] dark:text-[#D1D5DB] tabular-nums" x-text="formatNumber(row.stok_akhir)"></td>
                            <td class="px-5 py-3.5 text-right font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" x-text="formatNumber(row.terjual)"></td>
                            <td class="px-5 py-3.5 text-right text-[#374151] dark:text-[#D1D5DB] tabular-nums whitespace-nowrap" x-text="formatRupiah(row.harga)"></td>
                            <td class="px-5 py-3.5 text-right font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums whitespace-nowrap" x-text="formatRupiah(row.pendapatan)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Breakdown Cards (Mobile) --}}
        <div class="md:hidden divide-y divide-[#E5E7EB] dark:divide-[#2E3035]">
            <template x-for="row in summaryRows" :key="'sm-' + row.id">
                <div class="p-4 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6]" x-text="row.nama_menu"></p>
                        <p class="text-sm font-bold text-[#0F766E] dark:text-[#5EEAD4] tabular-nums" x-text="formatRupiah(row.pendapatan)"></p>
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-[#4B5563] dark:text-[#9CA3AF] tabular-nums">
                        <span>Stok Awal: <strong class="text-[#1F2937] dark:text-[#F3F4F6]" x-text="formatNumber(row.stok_awal)"></strong></span>
                        <span>Stok Akhir: <strong class="text-[#1F2937] dark:text-[#F3F4F6]" x-text="formatNumber(row.stok_akhir)"></strong></span>
                        <span>Terjual: <strong class="text-[#1F2937] dark:text-[#F3F4F6]" x-text="formatNumber(row.terjual)"></strong></span>
                        <span>Harga: <strong class="text-[#1F2937] dark:text-[#F3F4F6]" x-text="formatRupiah(row.harga)"></strong></span>
                    </div>
                </div>
            </template>
        </div>

        {{-- Prominent Totals --}}
        <div class="p-5 sm:p-6 border-t border-[#E5E7EB] dark:border-[#2E3035] bg-[#F7F8FA] dark:bg-[#222428] grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-2xl bg-[#FCFBF9] dark:bg-[#18191C] border border-[#E5E7EB] dark:border-[#2E3035] p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280] dark:text-[#9CA3AF]">Total Terjual</p>
                <p class="mt-1.5 text-2xl sm:text-3xl font-display font-bold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums" data-testid="summary-total-terjual">
                    <span x-text="formatNumber(totalTerjual)"></span>
                    <span class="text-base font-medium text-[#6B7280] dark:text-[#9CA3AF]">porsi</span>
                </p>
            </div>

            <div class="rounded-2xl bg-[#FCFBF9] dark:bg-[#18191C] border border-[#E5E7EB] dark:border-[#2E3035] p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280] dark:text-[#9CA3AF]">Total Pendapatan Seharusnya</p>
                <p class="mt-1.5 text-2xl sm:text-3xl font-display font-bold text-[#0F766E] dark:text-[#5EEAD4] tabular-nums" data-testid="summary-total-pendapatan" x-text="formatRupiah(totalPendapatanSeharusnya)"></p>
            </div>
        </div>
    </div>

    {{-- Actual Money Received + Result Card + Save Form --}}
    <form
        action="{{ route('pengelola.rekap-stok.simpan') }}"
        method="POST"
        @submit="handleSummarySubmit($event)"
        class="rounded-2xl border border-[#E5E7EB] dark:border-[#2E3035] bg-[#FCFBF9] dark:bg-[#1B1C1F] shadow-sm p-5 sm:p-6 space-y-6"
    >
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}" />
        <template x-if="isEditing && rekapId">
            <input type="hidden" name="rekap_id" :value="rekapId" />
        </template>

        <template x-for="row in summaryRows" :key="'inp-' + row.id">
            <div>
                <input type="hidden" :name="`items[${row.id}][stok_awal]`" :value="row.stok_awal" />
                <input type="hidden" :name="`items[${row.id}][stok_akhir]`" :value="row.stok_akhir" />
            </div>
        </template>

        <input type="hidden" name="uang_diterima" :value="uangDiterimaNumeric ?? ''" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-6 space-y-4">
                <div>
                    <label for="input-uang-diterima" class="block text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6]">
                        Uang Diterima <span x-show="!isFinalized || isEditing" class="text-[#991B1B] dark:text-[#FCA5A5]">*</span>
                    </label>
                    <div class="mt-1.5 relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-[#4B5563] dark:text-[#9CA3AF]">Rp</span>
                        <input
                            id="input-uang-diterima"
                            type="text"
                            inputmode="numeric"
                            :disabled="isFinalized && !isEditing"
                            :value="uangDiterimaDisplay"
                            @input="onUangDiterimaInput($event)"
                            placeholder="0"
                            class="w-full min-h-12 pl-12 pr-4 rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border text-base font-semibold text-[#1F2937] dark:text-[#F3F4F6] tabular-nums focus:outline-none focus:ring-2 transition-colors duration-150 disabled:bg-[#F3F4F6] disabled:dark:bg-[#222428] disabled:cursor-not-allowed"
                            :class="uangDiterimaError ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#D1D5DB] dark:border-[#374151] focus:ring-[#0F766E]/35 focus:border-[#0F766E]'"
                        />
                    </div>
                    <p x-show="uangDiterimaError" x-text="uangDiterimaError" class="mt-1.5 text-xs font-medium text-[#B91C1C] dark:text-[#FCA5A5]"></p>
                </div>

                <div>
                    <label for="input-catatan" class="block text-sm font-semibold text-[#1F2937] dark:text-[#F3F4F6]">
                        Catatan <span class="text-xs font-normal text-[#6B7280] dark:text-[#9CA3AF]">(opsional)</span>
                    </label>
                    <textarea
                        id="input-catatan"
                        name="catatan"
                        rows="3"
                        :disabled="isFinalized && !isEditing"
                        x-model="catatan"
                        placeholder="Tambahkan catatan selisih, uang kembalian, atau keterangan lainnya..."
                        class="mt-1.5 w-full px-4 py-3 rounded-xl bg-[#FCFBF9] dark:bg-[#18191C] border border-[#D1D5DB] dark:border-[#374151] text-sm text-[#1F2937] dark:text-[#F3F4F6] placeholder-[#6B7280] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/35 focus:border-[#0F766E] transition-colors duration-150 disabled:bg-[#F3F4F6] disabled:dark:bg-[#222428] disabled:cursor-not-allowed"
                    ></textarea>
                </div>
            </div>

            {{-- Live / Saved Result Box (UNTUNG / RUGI / SESUAI) --}}
            <div class="lg:col-span-6">
                <div
                    x-show="uangDiterimaNumeric !== null"
                    data-testid="result-box"
                    class="rounded-2xl border p-6 transition-colors duration-200"
                    :class="{
                        'bg-[#ECFDF5] dark:bg-[#064E3B]/40 border-[#A7F3D0] dark:border-[#065F46] text-[#065F46] dark:text-[#6EE7B7]': resultStatus === 'UNTUNG',
                        'bg-[#FEF2F2] dark:bg-[#7F1D1D]/35 border-[#FECACA] dark:border-[#991B1B] text-[#991B1B] dark:text-[#FCA5A5]': resultStatus === 'RUGI',
                        'bg-[#F0FDFA] dark:bg-[#0F766E]/25 border-[#99F6E4] dark:border-[#115E59] text-[#0F766E] dark:text-[#5EEAD4]': resultStatus === 'SESUAI'
                    }"
                >
                    <div class="flex items-center gap-3">
                        {{-- Icon for accessibility (not color-only) --}}
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-white/60 dark:bg-black/20">
                            <template x-if="resultStatus === 'UNTUNG'">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                                    <polyline points="16 7 22 7 22 13" />
                                </svg>
                            </template>
                            <template x-if="resultStatus === 'RUGI'">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                                    <polyline points="16 17 22 17 22 11" />
                                </svg>
                            </template>
                            <template x-if="resultStatus === 'SESUAI'">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </template>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider opacity-85">Hasil Perhitungan</p>
                            <p class="text-xl font-display font-extrabold tracking-tight" data-testid="result-label" x-text="resultStatus"></p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-current/15 flex items-baseline justify-between gap-2">
                        <span class="text-sm font-medium opacity-90">Selisih</span>
                        <span class="text-2xl sm:text-3xl font-display font-bold tabular-nums" data-testid="result-amount" x-text="resultStatus === 'SESUAI' ? formatRupiah(0) : formatRupiah(Math.abs(selisih))"></span>
                    </div>
                </div>

                <div
                    x-show="uangDiterimaNumeric === null"
                    class="rounded-2xl border border-dashed border-[#D1D5DB] dark:border-[#374151] bg-[#F7F8FA] dark:bg-[#222428] p-6 text-center"
                >
                    <p class="text-sm font-medium text-[#4B5563] dark:text-[#9CA3AF]">
                        Masukkan jumlah <strong>Uang Diterima</strong> untuk melihat hasil UNTUNG, RUGI, atau SESUAI.
                    </p>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="pt-4 border-t border-[#E5E7EB] dark:border-[#2E3035] flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <template x-if="!isFinalized || isEditing">
                    <button
                        type="button"
                        @click="step = 'table'"
                        class="min-h-11 px-5 rounded-xl border border-[#D1D5DB] dark:border-[#374151] bg-[#FCFBF9] dark:bg-[#18191C] text-sm font-semibold text-[#374151] dark:text-[#D1D5DB] hover:bg-[#F3F4F6] dark:hover:bg-[#26282D] transition-colors duration-150 cursor-pointer"
                    >
                        Kembali
                    </button>
                </template>

                <template x-if="!isFinalized">
                    <button
                        type="button"
                        @click="startFreshRecap()"
                        class="min-h-11 px-5 rounded-xl border border-[#D1D5DB] dark:border-[#374151] bg-transparent text-sm font-semibold text-[#4B5563] dark:text-[#9CA3AF] hover:bg-[#F3F4F6] dark:hover:bg-[#26282D] transition-colors duration-150 cursor-pointer"
                    >
                        Mulai Rekap Baru
                    </button>
                </template>
            </div>

            <template x-if="!isFinalized || isEditing">
                <button
                    type="submit"
                    class="min-h-11 px-6 rounded-xl bg-[#0F766E] hover:bg-[#115E59] text-sm font-semibold text-[#F9FAFB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/40 transition-colors duration-150 cursor-pointer"
                >
                    Simpan Rekap
                </button>
            </template>
        </div>
    </form>
</section>
