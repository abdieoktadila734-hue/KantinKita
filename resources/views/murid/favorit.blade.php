<x-layouts.murid title="Menu Favorit Saya">
    <x-page-header
        title="Menu Favorit Saya"
        subtitle="Daftar hidangan yang Anda simpan untuk dipesan lebih cepat kapan saja."
        :backUrl="route('murid.katalog')"
        backLabel="Kembali ke Katalog"
    >
        <x-slot:actions>
            <form action="{{ route('murid.favorit.index') }}" method="GET" class="flex items-center gap-2">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari di favorit..."
                    class="min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted"
                />
                <x-button type="submit" variant="secondary">Cari</x-button>
            </form>
        </x-slot:actions>
    </x-page-header>

    @if ($menus->isEmpty())
        <x-empty-state
            title="Belum ada menu favorit"
            description="Tekan ikon hati pada kartu menu di katalog untuk menyimpannya ke daftar favoritmu."
        >
            <x-slot:action>
                <x-button :href="route('murid.katalog')">Jelajahi Katalog</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($menus as $menu)
                <x-menu-card
                    :menu="$menu"
                    :favorited="true"
                    :favoriteUrl="route('murid.favorit.toggle', $menu)"
                />
            @endforeach
        </div>

        @if ($menus->hasPages())
            <div class="mt-8">
                {{ $menus->links() }}
            </div>
        @endif
    @endif
</x-layouts.murid>

