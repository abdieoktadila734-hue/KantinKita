<x-layouts.dashboard title="Hitung Rekap Stok Harian">
    <div
        x-data="dailyStockRecap({
            kantinId: {{ (int) $pengelola->kantin_id }},
            tanggal: @js($tanggal),
            today: @js($today),
            isFinalized: @js($isFinalized),
            canEdit: @js($canEdit),
            rekapId: @js($rekap?->id),
            products: @js($productsPayload),
            savedItems: @js($savedItemsPayload),
            savedUangDiterima: @js($rekap?->uang_diterima !== null ? (float) $rekap->uang_diterima : null),
            savedCatatan: @js($rekap?->catatan ?? ''),
            hasPreviousSuggestion: @js($hasPreviousSuggestion),
            baseUrl: @js(route('pengelola.rekap-stok.index')),
        })"
        class="space-y-6"
    >
        {{-- Top Header + Prominent Recap Date & Date Picker --}}
        <div class="rounded-2xl border border-[#E5E7EB] dark:border-[#2E3035] bg-[#FCFBF9] dark:bg-[#1B1C1F] shadow-sm p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-display font-bold tracking-tight text-[#1F2937] dark:text-[#F3F4F6]">
                        Hitung Rekap Stok Harian
                    </h1>
                    <p class="mt-1.5 text-base font-semibold text-[#0F766E] dark:text-[#5EEAD4]" data-testid="recap-date-display">
                        {{ $tanggalFormatted }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                    <label for="tanggal-rekap" class="text-sm font-semibold text-[#374151] dark:text-[#D1D5DB] whitespace-nowrap">
                        Tanggal Rekap
                    </label>
                    <input
                        id="tanggal-rekap"
                        type="date"
                        value="{{ $tanggal }}"
                        max="{{ $today }}"
                        @change="onDateChange($event)"
                        class="min-h-11 px-3.5 rounded-xl bg-[#F7F8FA] dark:bg-[#18191C] border border-[#D1D5DB] dark:border-[#374151] text-sm font-medium text-[#1F2937] dark:text-[#F3F4F6] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/35 focus:border-[#0F766E] transition-colors duration-150"
                    />
                </div>
            </div>

            {{-- Stepper indicator --}}
            <div class="mt-5 pt-4 border-t border-[#E5E7EB] dark:border-[#2E3035] flex flex-wrap items-center gap-2 sm:gap-4 text-xs sm:text-sm">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full font-semibold transition-colors duration-150"
                    :class="step === 'table' ? 'bg-[#0F766E] text-[#F9FAFB]' : 'bg-[#F3F4F6] dark:bg-[#26282D] text-[#4B5563] dark:text-[#9CA3AF]'"
                >
                    <span>1</span>
                    <span>Daftar Produk</span>
                </span>
                <span class="text-[#9CA3AF]" aria-hidden="true">→</span>
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full font-semibold transition-colors duration-150"
                    :class="step === 'detail' ? 'bg-[#0F766E] text-[#F9FAFB]' : 'bg-[#F3F4F6] dark:bg-[#26282D] text-[#4B5563] dark:text-[#9CA3AF]'"
                >
                    <span>2</span>
                    <span>Detail Produk</span>
                </span>
                <span class="text-[#9CA3AF]" aria-hidden="true">→</span>
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full font-semibold transition-colors duration-150"
                    :class="step === 'summary' ? 'bg-[#0F766E] text-[#F9FAFB]' : 'bg-[#F3F4F6] dark:bg-[#26282D] text-[#4B5563] dark:text-[#9CA3AF]'"
                >
                    <span>3</span>
                    <span>Hitung Semua</span>
                </span>
            </div>
        </div>

        {{-- Validation / Server Flash Errors --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-[#FECACA] dark:border-[#991B1B] bg-[#FEF2F2] dark:bg-[#7F1D1D]/30 p-4 text-sm text-[#991B1B] dark:text-[#FCA5A5]">
                <p class="font-semibold">Periksa kembali isian Anda:</p>
                <ul class="mt-1 list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('pengelola.rekap-stok._step-table')
        @include('pengelola.rekap-stok._step-detail')
        @include('pengelola.rekap-stok._step-summary')
    </div>

    @push('scripts')
        <script>
            function dailyStockRecap(config) {
                const storageKey = `kantinkita_rekap_draft_${config.kantinId}_${config.tanggal}`;

                return {
                    kantinId: config.kantinId,
                    tanggal: config.tanggal,
                    today: config.today,
                    isFinalized: config.isFinalized,
                    canEdit: config.canEdit,
                    rekapId: config.rekapId,
                    products: config.products || [],
                    hasPreviousSuggestion: config.hasPreviousSuggestion,
                    baseUrl: config.baseUrl,

                    isEditing: false,
                    step: config.isFinalized ? 'summary' : 'table',
                    searchQuery: '',
                    entries: {},
                    activeProduct: null,
                    detailForm: { stok_awal: '', stok_akhir: '' },
                    detailErrors: { stok_awal: '', stok_akhir: '' },
                    uangDiterimaDisplay: '',
                    uangDiterimaNumeric: null,
                    uangDiterimaError: '',
                    catatan: config.savedCatatan || '',
                    hasUnsavedChanges: false,

                    init() {
                        if (this.isFinalized) {
                            this.loadSavedIntoState();
                            return;
                        }

                        try {
                            const raw = sessionStorage.getItem(storageKey);
                            if (raw) {
                                const parsed = JSON.parse(raw);
                                if (parsed && typeof parsed === 'object') {
                                    this.entries = parsed.entries || {};
                                    this.catatan = parsed.catatan || '';
                                    if (parsed.uangDiterimaNumeric !== null && parsed.uangDiterimaNumeric !== undefined) {
                                        this.setUangDiterima(parsed.uangDiterimaNumeric);
                                    }
                                    if (parsed.step === 'summary' && this.allFilled) {
                                        this.step = 'summary';
                                    }
                                    this.hasUnsavedChanges = Object.keys(this.entries).length > 0;
                                }
                            }
                        } catch (e) {
                            // Ignore malformed sessionStorage draft
                        }
                    },

                    loadSavedIntoState() {
                        const saved = config.savedItems || {};
                        const nextEntries = {};
                        this.products.forEach((p) => {
                            if (saved[p.id]) {
                                nextEntries[p.id] = {
                                    stok_awal: Number(saved[p.id].stok_awal),
                                    stok_akhir: Number(saved[p.id].stok_akhir),
                                };
                            }
                        });
                        this.entries = nextEntries;
                        this.catatan = config.savedCatatan || '';
                        if (config.savedUangDiterima !== null && config.savedUangDiterima !== undefined) {
                            this.setUangDiterima(Math.round(Number(config.savedUangDiterima)));
                        } else {
                            this.uangDiterimaDisplay = '';
                            this.uangDiterimaNumeric = null;
                        }
                    },

                    persistDraft() {
                        if (this.isFinalized && !this.isEditing) return;
                        try {
                            sessionStorage.setItem(storageKey, JSON.stringify({
                                entries: this.entries,
                                uangDiterimaNumeric: this.uangDiterimaNumeric,
                                catatan: this.catatan,
                                step: this.step === 'summary' ? 'summary' : 'table',
                            }));
                        } catch (e) {
                            // Ignore storage quota errors
                        }
                    },

                    clearDraft() {
                        try {
                            sessionStorage.removeItem(storageKey);
                        } catch (e) {}
                    },

                    get filteredProducts() {
                        if (!this.searchQuery) return this.products;
                        const q = this.searchQuery.toLowerCase();
                        return this.products.filter((p) => p.nama_menu.toLowerCase().includes(q));
                    },

                    isFilled(productId) {
                        const item = this.entries[productId];
                        return item !== undefined && item !== null && item.stok_awal !== '' && item.stok_akhir !== '';
                    },

                    get filledCount() {
                        return this.products.filter((p) => this.isFilled(p.id)).length;
                    },

                    get progressPercent() {
                        if (this.products.length === 0) return 0;
                        return Math.round((this.filledCount / this.products.length) * 100);
                    },

                    get allFilled() {
                        return this.products.length > 0 && this.filledCount === this.products.length;
                    },

                    getRowTerjual(productId) {
                        if (!this.isFilled(productId)) return 0;
                        const item = this.entries[productId];
                        return Number(item.stok_awal) - Number(item.stok_akhir);
                    },

                    getRowRevenue(product) {
                        return this.getRowTerjual(product.id) * Number(product.harga || 0);
                    },

                    openDetail(product) {
                        this.activeProduct = product;
                        this.detailErrors = { stok_awal: '', stok_akhir: '' };

                        if (this.isFilled(product.id)) {
                            this.detailForm = {
                                stok_awal: String(this.entries[product.id].stok_awal),
                                stok_akhir: String(this.entries[product.id].stok_akhir),
                            };
                        } else {
                            this.detailForm = {
                                stok_awal: product.suggested_stok_awal !== null && product.suggested_stok_awal !== undefined
                                    ? String(product.suggested_stok_awal)
                                    : '',
                                stok_akhir: '',
                            };
                        }

                        this.step = 'detail';
                    },

                    cancelDetail() {
                        this.activeProduct = null;
                        this.detailErrors = { stok_awal: '', stok_akhir: '' };
                        this.step = 'table';
                    },

                    parseStrictNonNegativeInt(val) {
                        if (val === '' || val === null || val === undefined) return { ok: false, reason: 'required' };
                        const str = String(val).trim();
                        if (!/^\d+$/.test(str)) {
                            if (/^-\d+$/.test(str)) return { ok: false, reason: 'negative' };
                            return { ok: false, reason: 'integer' };
                        }
                        return { ok: true, value: parseInt(str, 10) };
                    },

                    get detailPreview() {
                        if (!this.activeProduct) return { valid: false, terjual: 0, pendapatan: 0 };
                        const awal = this.parseStrictNonNegativeInt(this.detailForm.stok_awal);
                        const akhir = this.parseStrictNonNegativeInt(this.detailForm.stok_akhir);
                        if (!awal.ok || !akhir.ok || akhir.value > awal.value) {
                            return { valid: false, terjual: 0, pendapatan: 0 };
                        }
                        const terjual = awal.value - akhir.value;
                        return {
                            valid: true,
                            terjual,
                            pendapatan: terjual * Number(this.activeProduct.harga || 0),
                        };
                    },

                    validateDetail() {
                        const errors = { stok_awal: '', stok_akhir: '' };
                        const awal = this.parseStrictNonNegativeInt(this.detailForm.stok_awal);
                        const akhir = this.parseStrictNonNegativeInt(this.detailForm.stok_akhir);

                        if (!awal.ok) {
                            errors.stok_awal = awal.reason === 'required'
                                ? 'Stok awal wajib diisi.'
                                : (awal.reason === 'negative' ? 'Stok awal tidak boleh negatif.' : 'Stok awal harus berupa angka bulat.');
                        }

                        if (!akhir.ok) {
                            errors.stok_akhir = akhir.reason === 'required'
                                ? 'Stok akhir wajib diisi.'
                                : (akhir.reason === 'negative' ? 'Stok akhir tidak boleh negatif.' : 'Stok akhir harus berupa angka bulat.');
                        }

                        if (awal.ok && akhir.ok && akhir.value > awal.value) {
                            errors.stok_akhir = 'Stok akhir tidak boleh lebih besar dari stok awal';
                        }

                        this.detailErrors = errors;
                        return !errors.stok_awal && !errors.stok_akhir;
                    },

                    saveDetail() {
                        if (!this.validateDetail() || !this.activeProduct) return;

                        const awal = parseInt(String(this.detailForm.stok_awal).trim(), 10);
                        const akhir = parseInt(String(this.detailForm.stok_akhir).trim(), 10);

                        this.entries = {
                            ...this.entries,
                            [this.activeProduct.id]: {
                                stok_awal: awal,
                                stok_akhir: akhir,
                            },
                        };

                        this.hasUnsavedChanges = true;
                        this.persistDraft();
                        this.activeProduct = null;
                        this.step = 'table';
                    },

                    goToSummary() {
                        if (!this.allFilled) return;
                        this.step = 'summary';
                        this.persistDraft();
                    },

                    get summaryRows() {
                        return this.products
                            .filter((p) => this.isFilled(p.id))
                            .map((p) => {
                                const entry = this.entries[p.id];
                                const terjual = Number(entry.stok_awal) - Number(entry.stok_akhir);
                                const harga = Number(p.harga || 0);
                                return {
                                    id: p.id,
                                    nama_menu: p.nama_menu,
                                    stok_awal: Number(entry.stok_awal),
                                    stok_akhir: Number(entry.stok_akhir),
                                    terjual,
                                    harga,
                                    pendapatan: terjual * harga,
                                };
                            });
                    },

                    get totalTerjual() {
                        return this.summaryRows.reduce((sum, r) => sum + r.terjual, 0);
                    },

                    get totalPendapatanSeharusnya() {
                        return this.summaryRows.reduce((sum, r) => sum + r.pendapatan, 0);
                    },

                    setUangDiterima(numericVal) {
                        if (numericVal === null || numericVal === undefined || Number.isNaN(numericVal)) {
                            this.uangDiterimaNumeric = null;
                            this.uangDiterimaDisplay = '';
                            return;
                        }
                        this.uangDiterimaNumeric = numericVal;
                        this.uangDiterimaDisplay = new Intl.NumberFormat('id-ID').format(numericVal);
                    },

                    onUangDiterimaInput(event) {
                        const digits = String(event.target.value || '').replace(/\D/g, '');
                        this.uangDiterimaError = '';
                        if (!digits) {
                            this.uangDiterimaNumeric = null;
                            this.uangDiterimaDisplay = '';
                            event.target.value = '';
                            this.persistDraft();
                            return;
                        }
                        const val = parseInt(digits, 10);
                        this.setUangDiterima(val);
                        event.target.value = this.uangDiterimaDisplay;
                        this.hasUnsavedChanges = true;
                        this.persistDraft();
                    },

                    get selisih() {
                        if (this.uangDiterimaNumeric === null) return 0;
                        return this.uangDiterimaNumeric - this.totalPendapatanSeharusnya;
                    },

                    get resultStatus() {
                        if (this.selisih > 0) return 'UNTUNG';
                        if (this.selisih < 0) return 'RUGI';
                        return 'SESUAI';
                    },

                    enableEditMode() {
                        if (!this.canEdit) return;
                        this.isEditing = true;
                        this.step = 'table';
                    },

                    startFreshRecap() {
                        if (this.isFinalized) return;
                        this.entries = {};
                        this.uangDiterimaDisplay = '';
                        this.uangDiterimaNumeric = null;
                        this.uangDiterimaError = '';
                        this.catatan = '';
                        this.hasUnsavedChanges = false;
                        this.clearDraft();
                        this.step = 'table';
                    },

                    handleSummarySubmit(event) {
                        if (this.uangDiterimaNumeric === null) {
                            event.preventDefault();
                            this.uangDiterimaError = 'Uang diterima wajib diisi.';
                            return;
                        }
                        this.clearDraft();
                    },

                    onDateChange(event) {
                        const nextDate = event.target.value;
                        if (!nextDate || nextDate === this.tanggal) return;

                        if (this.hasUnsavedChanges && !this.isFinalized) {
                            const ok = window.confirm('Anda memiliki isian stok yang belum disimpan untuk tanggal ini. Yakin ingin pindah tanggal?');
                            if (!ok) {
                                event.target.value = this.tanggal;
                                return;
                            }
                        }

                        window.location.href = `${this.baseUrl}?tanggal=${encodeURIComponent(nextDate)}`;
                    },

                    formatNumber(num) {
                        return new Intl.NumberFormat('id-ID').format(Number(num || 0));
                    },

                    formatRupiah(num) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(num || 0)));
                    },
                };
            }
        </script>
    @endpush
</x-layouts.dashboard>
