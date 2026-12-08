@props([
    'menu',
    'favorited' => false,
    'favoriteUrl' => null,
])

@php
    $kantinOpen = $menu->kantin?->isCurrentlyOpen() ?? false;
    $kantinLabel = $menu->kantin?->status_operasional['label'] ?? 'Tutup';
    $namaMenu = mb_strtolower($menu->nama_menu);
    $namaKategori = mb_strtolower($menu->kategoriMenu?->nama_kategori ?? '');
    // Foto contoh dipilih per nama menu; foto unggahan pengelola tetap prioritas.
    $fotoContoh = match (true) {
        str_contains($namaMenu, 'sosis') => 'https://images.unsplash.com/photo-1673238111115-18d3da6ec22b?auto=format&fit=crop&w=960&q=80',
        str_contains($namaMenu, 'kebab') => 'https://i.gojekapi.com/darkroom/gofood-indonesia/v2/images/uploads/2467e186-aac0-442f-aecc-c6e64d08423e_Go-Biz_20230123_114306.jpeg?auto=format&fit=crop&w=960&q=80',
        str_contains($namaMenu, 'udang') => 'https://image.idntimes.com/post/20241014/1-udang-keju-0226b831ecbfc7ef0c4e263c5309a150-f39568dc35ecaa736cde2e8f01914d51.jpg',
        str_contains($namaMenu, 'donat') => 'https://images.unsplash.com/photo-1693923169788-7bedd08be501?auto=format&fit=crop&w=960&q=80',
        str_contains($namaMenu, 'dadar gulung') => 'https://lelogama.go-jek.com/cms_editor/2021/08/13/dadar_gulung.jpg',
        str_contains($namaMenu, 'martabak') => 'https://media.tampang.com/tm_images/article/202407/desain-tanpamuai4e1jhk7fpul7.jpg',
        str_contains($namaMenu, 'pie buah') => 'https://img-global.cpcdn.com/recipes/dd60a8e1e7090aa2/1200x630cq80/photo.jpg',
        str_contains($namaMenu, 'pie brownies') => 'https://img-global.cpcdn.com/recipes/31fcca040903bce4/680x781cq80/pie-brownies-foto-resep-utama.jpg',
        str_contains($namaMenu, 'risol coklat') => 'https://down-id.img.susercontent.com/file/id-11134207-81ztm-mfks9t57632hba',
        str_contains($namaMenu, 'risol') => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=960&q=80',
        str_contains($namaMenu, 'pangsit chili oil') => 'https://image.popmama.com/post/20240120/Pangsit%20Chili%20Oil%20%287%29-2SNx6b5bbsJHPMjTj4IhwggOPBLTnaBf.jpg',
        str_contains($namaMenu, 'pangsit goreng') => 'https://img-global.cpcdn.com/recipes/726145507f4e4803/680x781cq80/pangsit-goreng-bakmi-gm-foto-resep-utama.jpg',
        str_contains($namaMenu, 'dimsum') => 'https://image.kkday.com/v2/image/get/c_fit%2Cq_55%2Ct_webp%2Cw_960/s1.kkday.com/product_125190/20211215135640_5zUm8/png',
        str_contains($namaMenu, 'batagor') => 'https://steemitimages.com/DQmcx8nvy4kzH5YJiFvcYZhkDycnNHkJqsznk473S2gkvWP/cara-membuat-batagor-tahu.jpg',
        str_contains($namaMenu, 'pangsit') => 'https://img-global.cpcdn.com/recipes/726145507f4e4803/680x781cq80/pangsit-goreng-bakmi-gm-foto-resep-utama.jpg',
        str_contains($namaMenu, 'agar agar') || str_contains($namaMenu, 'ager') => 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/104/MTA-141678518/brd-44261_jelly-seven-jelly-powder-agar-agar-14gr-kecil-_full02-1b7a317a.jpg',
        str_contains($namaMenu, 'bola bola susu') => 'https://img-global.cpcdn.com/recipes/70137fa8f40c9bff/680x781cq80/bola-bola-susu-foto-resep-utama.jpg',
        str_contains($namaMenu, 'nanas') => 'https://d2lnr5mha7bycj.cloudfront.net/product-image/file/large_7d79d8bc-9903-4573-ad89-b36232d7f168.jpg',
        str_contains($namaMenu, 'semangka') => 'https://www.foodrepublic.com/img/gallery/watermelon-didnt-always-have-its-vibrant-red-flesh/todays-watermelons-arent-a-perfect-crop-1699324222.jpg',
        str_contains($namaMenu, 'pisang') && str_contains($namaMenu, 'matcha') => 'https://i0.wp.com/i.gojekapi.com/darkroom/gofood-indonesia/v2/images/uploads/b15b8745-93f8-4ac6-94a4-95f5391354e6_2ba2c793-b117-44cc-ab80-8ce0206cd38c_Go-Biz_20190504_092921.jpeg?resize=728%2C500',
        str_contains($namaMenu, 'pisang') => 'https://img-global.cpcdn.com/recipes/b3b29c0e872f9c04/1200x630cq80/photo.jpg',
        str_contains($namaMenu, 'mie ayam') => 'https://nibble-images.b-cdn.net/nibble/original_images/asal_usul_mie_ayam_01_0ace759bee.jpg',
        str_contains($namaMenu, 'mie goreng') || str_contains($namaMenu, 'mie tek tek') => 'https://img-global.cpcdn.com/recipes/880398884532a0fe/1200x630cq70/photo.jpg',
        str_contains($namaMenu, 'kwetiaw') || str_contains($namaMenu, 'kwetiau') => 'https://img-global.cpcdn.com/recipes/56c80e782e552bba/751x532cq70/kwetiaw-goreng-ayam-dg-tips-foto-resep-utama.jpg',
        str_contains($namaMenu, 'baso') || str_contains($namaMenu, 'bakso') => 'https://nibble-images.b-cdn.net/nibble/original_images/tempat-makan-bakso-di-gading-serpong-04.jpg?class=medium',
        str_contains($namaMenu, 'ayam') => 'https://tkpe6wrwxmgsladx.public.blob.vercel-storage.com/recipes/ayam-goreng.jpg',
        str_contains($namaMenu, 'seblak') => 'https://img-global.cpcdn.com/recipes/fcd97d3fb1b5b75e/1200x630cq80/photo.jpg',
        str_contains($namaMenu, 'buah') || $namaKategori === 'buah segar' => 'https://images.unsplash.com/photo-1696474463990-ca9f53ab240a?auto=format&fit=crop&w=960&q=80',
        $namaKategori === 'minuman' => 'https://images.unsplash.com/photo-1537401198317-1231361cbd5f?auto=format&fit=crop&w=960&q=80',
        $namaKategori === 'dessert' => 'https://images.unsplash.com/photo-1693923169788-7bedd08be501?auto=format&fit=crop&w=960&q=80',
        $namaKategori === 'camilan' => 'https://images.unsplash.com/photo-1767324672653-84c017d85d8e?auto=format&fit=crop&w=960&q=80',
        default => 'https://images.unsplash.com/photo-1707269714960-320c5d6f47b7?auto=format&fit=crop&w=960&q=80',
    };
    $fotoKartu = $menu->foto_url ?: $fotoContoh;
    $habis = ! $menu->tersedia || $menu->stok <= 0;
    $menipis = ! $habis && $menu->stok <= 5;
    $stockLabel = $habis ? 'Habis' : (($menipis ? 'Menipis' : 'Tersedia').' · Sisa '.$menu->stok);
    $stockClass = $habis
        ? 'bg-danger-soft text-danger border-danger/25'
        : ($menipis
            ? 'bg-warning-soft text-warning border-warning/25'
            : 'bg-brand-soft text-brand-soft-text border-brand/25');
    $dotClass = $habis ? 'bg-danger' : ($menipis ? 'bg-warning' : 'bg-brand-tint');
@endphp

<article
    x-data="{
        fav: @js($favorited),
        popping: false,
        toggling: false,
        initialStok: {{ (int) $menu->stok }},
        initialTersedia: @js((bool) $menu->tersedia),
        initialKantinOpen: @js($kantinOpen),
        initialKantinLabel: @js($kantinLabel),
        get live() {
            return $store.stock.menu({{ $menu->id }}) || { stok: this.initialStok, tersedia: this.initialTersedia };
        },
        get kantinLive() {
            return $store.stock.kantin({{ $menu->kantin_id }}) || { open: this.initialKantinOpen, label: this.initialKantinLabel };
        },
        get habis() {
            return !this.live.tersedia || this.live.stok <= 0;
        },
        get menipis() {
            return !this.habis && this.live.stok <= 5;
        },
        get stockLabel() {
            if (this.habis) return 'Habis';
            return (this.menipis ? 'Menipis' : 'Tersedia') + ' · Sisa ' + this.live.stok;
        },
        get stockClass() {
            if (this.habis) return 'bg-danger-soft text-danger border-danger/25';
            if (this.menipis) return 'bg-warning-soft text-warning border-warning/25';
            return 'bg-brand-soft text-brand-soft-text border-brand/25';
        },
        get dotClass() {
            if (this.habis) return 'bg-ink-muted';
            if (this.menipis) return 'bg-warning';
            return 'bg-brand-tint';
        },
        async toggleFav() {
            if (this.toggling || !@js((bool) $favoriteUrl)) return;
            this.toggling = true;
            try {
                const res = await fetch(@js($favoriteUrl), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json();
                if (res.ok) {
                    this.fav = Boolean(data.favorited);
                    this.popping = true;
                    setTimeout(() => this.popping = false, 320);
                    $store.toast.push('success', data.message || (this.fav ? 'Ditambahkan ke favorit.' : 'Dihapus dari favorit.'));
                }
            } catch {
                $store.toast.push('error', 'Gagal memperbarui favorit.');
            } finally {
                this.toggling = false;
            }
        }
    }"
    class="group relative flex flex-col rounded-3xl bg-surface border border-line shadow-card overflow-hidden transition-all duration-300"
    :class="habis ? 'border-danger/40' : 'hover:-translate-y-1 hover:shadow-elevated hover:border-brand-tint/50'"
>
    <div class="relative aspect-[4/3] bg-surface-muted overflow-hidden">
        <img
            src="{{ $fotoKartu }}"
            alt="Foto {{ $menu->nama_menu }}"
            loading="lazy"
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1707269714960-320c5d6f47b7?auto=format&fit=crop&w=960&q=80'"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        />

        <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
            <span
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border backdrop-blur-md"
                :class="kantinLive.open ? 'bg-success-soft text-success border-success/25' : 'bg-surface-muted text-ink-secondary border-line'"
            >
                <span class="relative flex h-1.5 w-1.5">
                    <span x-show="kantinLive.open" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success opacity-50"></span>
                    <span class="relative inline-flex rounded-full h-1.5 w-1.5" :class="kantinLive.open ? 'bg-success' : 'bg-ink-muted'"></span>
                </span>
                <span x-text="kantinLive.open ? 'Buka' : 'Tutup'"></span>
            </span>
        </div>

        @if ($favoriteUrl)
            <button
                type="button"
                @click="toggleFav()"
                :aria-label="fav ? 'Hapus {{ $menu->nama_menu }} dari favorit' : 'Tambah {{ $menu->nama_menu }} ke favorit'"
                :aria-pressed="fav"
                class="absolute top-3 right-3 h-11 w-11 rounded-full glass-surface border border-line/70 flex items-center justify-center transition-transform cursor-pointer hover:scale-105"
                :class="popping ? 'animate-heart-pop' : ''"
            >
                <svg
                    class="w-5 h-5 transition-colors"
                    :class="fav ? 'fill-danger text-danger' : 'text-ink-secondary'"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                </svg>
            </button>
        @endif

        <div x-show="habis" x-cloak class="absolute inset-0 bg-ink/35 backdrop-blur-[1px] flex items-center justify-center">
            <span class="px-4 py-1.5 rounded-full bg-surface text-ink font-display font-bold text-sm shadow-sm">
                Habis
            </span>
        </div>
    </div>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 text-xs text-ink-secondary">
            <span class="font-semibold text-brand-soft-text truncate">{{ $menu->kantin?->nama_kantin }}</span>
            <span class="px-2 py-0.5 rounded-full bg-surface-muted text-ink-secondary shrink-0">
                {{ $menu->kategoriMenu?->nama_kategori }}
            </span>
        </div>

        <h3 class="mt-2 font-display font-bold text-lg text-ink leading-snug line-clamp-2">
            {{ $menu->nama_menu }}
        </h3>

        <p class="mt-1 text-sm text-ink-secondary line-clamp-2 flex-1">
            {{ $menu->deskripsi ?: 'Menu segar dan higienis siap menemani jam istirahatmu.' }}
        </p>

        <div class="mt-4 pt-4 border-t border-line/70 flex items-end justify-between gap-3">
            <div>
                <p class="font-mono font-semibold text-lg text-brand-soft-text tabular-nums">
                    {{ rupiah($menu->harga) }}
                </p>
                <span
                    class="mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border"
                    :class="stockClass"
                >
                    <span class="h-1.5 w-1.5 rounded-full" :class="dotClass"></span>
                    <span x-text="stockLabel">{{ $stockLabel }}</span>
                </span>
            </div>

            <span class="text-xs font-medium text-ink-muted pb-1">
                {{ $menu->kantin?->jam_buka && $menu->kantin?->jam_tutup
                    ? substr($menu->kantin->jam_buka, 0, 5).'–'.substr($menu->kantin->jam_tutup, 0, 5)
                    : 'Jam kantin' }}
            </span>
        </div>
    </div>
</article>
