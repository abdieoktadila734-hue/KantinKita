@props([
    'title',
    'subtitle' => null,
    'backUrl' => null,
    'backLabel' => 'Kembali',
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6']) }}>
    <div>
        @if ($backUrl)
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-secondary hover:text-brand mb-2 transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>{{ $backLabel }}</span>
            </a>
        @endif
        <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink tracking-tight">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm sm:text-base text-ink-secondary">{{ $subtitle }}</p>
        @endif
    </div>

    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @endif
</div>

