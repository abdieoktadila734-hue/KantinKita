<x-layouts.murid title="Pengumuman Kantin">
    <x-page-header
        title="Pengumuman Kantin"
        subtitle="Informasi terbaru seputar promo, menu baru, dan tata tertib kantin sekolah."
        :backUrl="route('murid.katalog')"
        backLabel="Kembali ke Katalog"
    />

    <form action="{{ route('murid.pengumuman.index') }}" method="GET" class="mb-6 flex flex-col sm:flex-row gap-3">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari judul atau isi pengumuman..."
            class="flex-1 min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink placeholder:text-ink-muted"
        />
        <select name="kantin_id" class="min-h-[44px] px-4 rounded-xl bg-surface border border-line text-sm text-ink">
            <option value="">Semua Kantin</option>
            @foreach ($kantins as $kantin)
                <option value="{{ $kantin->id }}" @selected((int) $kantinId === (int) $kantin->id)>{{ $kantin->nama_kantin }}</option>
            @endforeach
        </select>
        <x-button type="submit">Cari</x-button>
    </form>

    @if ($pengumuman->isEmpty())
        <x-empty-state
            title="Belum ada pengumuman aktif"
            description="Saat ini tidak ada pengumuman yang sedang tayang."
        />
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($pengumuman as $item)
                <article class="rounded-3xl bg-surface border border-line p-6 shadow-card flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full bg-brand-soft text-brand-soft-text text-xs font-semibold">
                                {{ $item->kantin?->nama_kantin ?? 'Semua Kantin' }}
                            </span>
                            @if ($item->tanggal_mulai)
                                <span class="text-xs text-ink-muted">{{ tanggal_id($item->tanggal_mulai) }}</span>
                            @endif
                        </div>

                        <h2 class="text-lg font-display font-bold text-ink leading-snug">{{ $item->judul }}</h2>
                        <p class="mt-2.5 text-sm text-ink-secondary leading-relaxed">{{ $item->isi }}</p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-line/70 flex items-center justify-between text-xs text-ink-muted">
                        <span>Oleh: {{ $item->admin?->nama ?? 'Admin Sekolah' }}</span>
                        @if ($item->tanggal_berakhir)
                            <span>s.d. {{ tanggal_id($item->tanggal_berakhir) }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if ($pengumuman->hasPages())
            <div class="mt-8">
                {{ $pengumuman->links() }}
            </div>
        @endif
    @endif
</x-layouts.murid>

