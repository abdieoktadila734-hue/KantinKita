@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia saat ini.',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-6 rounded-3xl bg-surface border border-line border-dashed']) }}>
    <x-food-illustration variant="empty" class="mb-3" />
    <h3 class="text-lg font-display font-bold text-ink">{{ $title }}</h3>
    <p class="mt-1.5 text-sm text-ink-secondary max-w-md">{{ $description }}</p>
    @if (isset($action))
        <div class="mt-5">
            {{ $action }}
        </div>
    @endif
</div>

