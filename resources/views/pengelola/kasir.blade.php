<x-layouts.dashboard title="Kasir Tunai">
    <x-page-header
        title="Kasir Tunai — {{ $pengelola->kantin?->nama_kantin }}"
        subtitle="Catat penjualan tunai di stan. Subtotal dihitung otomatis dan stok berkurang dalam satu transaksi."
        :backUrl="route('pengelola.dashboard')"
    >
        <x-slot:actions>
            <span class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl bg-brand-soft border border-brand/20 text-sm font-semibold text-brand-soft-text">
                <span class="h-2 w-2 rounded-full bg-brand"></span>
                Pembayaran: Tunai
            </span>
        </x-slot:actions>
    </x-page-header>

    <div
        x-data="{
            search: '',
            kategori: '',
            items: [],
            submitting: false,
            menus: @js($menus->map(fn ($m) => [
                'id' => $m->id,
                'nama_menu' => $m->nama_menu,
                'kategori_id' => $m->kategori_menu_id,
                'kategori_nama' => $m->kategoriMenu?->nama_kategori,
                'harga' => (float) $m->harga,
                'stok' => (int) $m->stok,
            ])->values()),
            get filteredMenus() {
                const q = this.search.trim().toLowerCase();
                return this.menus.filter(m => {
                    const matchQ = !q || m.nama_menu.toLowerCase().includes(q);
                    const matchK = !this.kategori || Number(m.kategori_id) === Number(this.kategori);
                    return matchQ && matchK;
                });
            },
            get totalHarga() {
                return this.items.reduce((sum, i) => sum + (i.harga * i.jumlah), 0);
            },
            get totalItem() {
                return this.items.reduce((sum, i) => sum + Number(i.jumlah), 0);
            },
            addItem(menu) {
                const existing = this.items.find(i => i.menu_id === menu.id);
                if (existing) {
                    if (existing.jumlah >= menu.stok) {
                        $store.toast.push('warning', `Stok ${menu.nama_menu} tersisa ${menu.stok}.`);
                        return;
                    }
                    existing.jumlah += 1;
                } else {
                    this.items.push({
                        menu_id: menu.id,
                        nama_menu: menu.nama_menu,
                        harga: menu.harga,
                        stok: menu.stok,
                        jumlah: 1,
                        catatan: '',
                    });
                }
            },
            inc(idx) {
                if (this.items[idx].jumlah < this.items[idx].stok) {
                    this.items[idx].jumlah += 1;
                } else {
                    $store.toast.push('warning', `Stok ${this.items[idx].nama_menu} tersisa ${this.items[idx].stok}.`);
                }
            },
            dec(idx) {
                if (this.items[idx].jumlah <= 1) {
                    this.items.splice(idx, 1);
                } else {
                    this.items[idx].jumlah -= 1;
                }
            },
            clear() {
                this.items = [];
            }
        }"
        class="grid lg:grid-cols-12 gap-6 items-start"
    >
        <div class="lg:col-span-7 space-y-4">
            <div class="rounded-3xl bg-surface border border-line p-4 sm:p-5 shadow-card flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <label for="cari-menu" class="sr-only">Cari menu</label>
                    <svg class="w-4 h-4 text-ink-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input
                        id="cari-menu"
                        type="search"
                        x-model="search"
                        placeholder="Cari nama menu..."
                        class="w-full min-h-[44px] pl-10 pr-4 rounded-xl bg-surface-muted/60 border border-line text-sm text-ink placeholder:text-ink-muted focus:bg-surface focus:border-brand transition-colors"
                    />
                </div>
                <select x-model="kategori" aria-label="Filter kategori" class="min-h-[44px] px-4 rounded-xl bg-surface-muted/60 border border-line text-sm text-ink">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <template x-for="menu in filteredMenus" :key="menu.id">
                    <button
                        type="button"
                        @click="addItem(menu)"
                        class="text-left p-4 rounded-2xl bg-surface border border-line hover:border-brand hover:shadow-card transition-all flex items-center justify-between gap-3 cursor-pointer"
                    >
                        <div class="min-w-0">
                            <span class="text-[11px] font-semibold text-brand" x-text="menu.kategori_nama"></span>
                            <h3 class="font-display font-bold text-ink truncate" x-text="menu.nama_menu"></h3>
                            <p class="mt-1 font-mono text-sm font-semibold text-ink-secondary" x-text="window.formatRupiah(menu.harga)"></p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-muted text-xs font-semibold text-ink-secondary">
                                Stok <span class="font-mono text-ink" x-text="menu.stok"></span>
                            </span>
                        </div>
                    </button>
                </template>
            </div>

            <div x-show="filteredMenus.length === 0" x-cloak>
                <x-empty-state title="Menu tidak ditemukan" description="Tidak ada menu tersedia yang sesuai pencarian Anda." />
            </div>
        </div>

        <div class="lg:col-span-5 rounded-3xl bg-surface border border-line shadow-elevated p-5 sm:p-6 lg:sticky lg:top-24">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-display font-bold text-ink">Struk Kasir</h2>
                    <p class="text-xs text-ink-muted">Tunai · <span x-text="totalItem"></span> item</p>
                </div>
                <button
                    type="button"
                    x-show="items.length > 0"
                    x-cloak
                    @click="clear()"
                    class="min-h-[44px] px-3 rounded-lg text-xs font-semibold text-danger hover:bg-danger-soft transition-colors cursor-pointer"
                >
                    Kosongkan
                </button>
            </div>

            <form action="{{ route('pengelola.kasir.store') }}" method="POST" @submit="submitting = true" class="space-y-4">
                @csrf

                @if ($errors->has('items'))
                    <div class="rounded-xl bg-danger-soft border border-danger/20 p-3 text-sm text-danger" role="alert">
                        {{ $errors->first('items') }}
                    </div>
                @endif

                <div class="border-t border-b border-line py-3 max-h-72 overflow-y-auto space-y-2.5">
                    <template x-if="items.length === 0">
                        <p class="py-6 text-center text-sm text-ink-muted">Klik menu di sebelah kiri untuk menambahkan ke daftar pesanan.</p>
                    </template>

                    <template x-for="(item, idx) in items" :key="item.menu_id">
                        <div class="p-3 rounded-2xl bg-surface-muted/50 border border-line flex items-center justify-between gap-3">
                            <input type="hidden" :name="`items[${idx}][menu_id]`" :value="item.menu_id">
                            <input type="hidden" :name="`items[${idx}][jumlah]`" :value="item.jumlah">

                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-sm text-ink truncate" x-text="item.nama_menu"></p>
                                <p class="text-xs font-mono text-ink-secondary" x-text="`${item.jumlah} × ${window.formatRupiah(item.harga)} = ${window.formatRupiah(item.jumlah * item.harga)}`"></p>
                            </div>

                            <div class="inline-flex items-center rounded-xl bg-surface border border-line shrink-0">
                                <button type="button" @click="dec(idx)" class="min-w-[44px] h-11 flex items-center justify-center text-ink hover:text-danger cursor-pointer" aria-label="Kurangi jumlah">−</button>
                                <span class="w-6 text-center text-xs font-bold text-ink tabular-nums" x-text="item.jumlah"></span>
                                <button type="button" @click="inc(idx)" class="min-w-[44px] h-11 flex items-center justify-center text-ink hover:text-brand cursor-pointer" aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>
                    </template>
                </div>

                <x-form-input name="catatan" label="Catatan (Opsional)" placeholder="Mis. bungkus terpisah" />

                <div class="flex items-center justify-between pt-1">
                    <span class="text-sm font-medium text-ink-secondary">Total Tagihan</span>
                    <span class="text-2xl font-mono font-bold text-brand tabular-nums" x-text="window.formatRupiah(totalHarga)"></span>
                </div>

                <button
                    type="submit"
                    :disabled="submitting || items.length === 0"
                    class="w-full min-h-[48px] px-5 py-3 rounded-2xl bg-brand hover:bg-brand-hover text-on-brand font-semibold shadow-sm transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span x-show="!submitting">Proses Pembayaran Tunai</span>
                    <span x-show="submitting" x-cloak>Menyimpan transaksi...</span>
                </button>

                <p class="text-center text-[11px] text-ink-muted">
                    Stok dikurangi otomatis setelah transaksi berhasil. Pembatalan tersedia di halaman detail transaksi.
                </p>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
