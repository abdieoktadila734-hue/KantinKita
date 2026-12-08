@props([
    'title',
    'value',
    'subtitle' => null,
    'trend' => null,
    'trendUp' => true,
    'featured' => false,
])

<div {{ $attributes->merge([
    'class' => $featured
        ? 'relative overflow-hidden rounded-3xl p-6 bg-brand text-on-brand shadow-card'
        : 'relative overflow-hidden rounded-3xl p-6 bg-surface border border-line shadow-card transition-transform duration-200 hover:-translate-y-0.5',
]) }}>
    @if ($featured)
        <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-on-brand/10 pointer-events-none"></div>
    @endif

    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-sm font-medium {{ $featured ? 'text-on-brand/90' : 'text-ink-secondary' }}">
                {{ $title }}
            </p>
            <p class="mt-2 text-2xl sm:text-3xl font-display font-bold tracking-tight tabular-nums {{ $featured ? 'text-on-brand' : 'text-ink' }}">
                {{ $value }}
            </p>
        </div>

        @if (isset($icon))
            <div class="h-11 w-11 rounded-2xl flex items-center justify-center shrink-0 {{ $featured ? 'bg-on-brand/15 text-on-brand' : 'bg-brand-soft text-brand-soft-text' }}">
                {{ $icon }}
            </div>
        @endif
    </div>

    @if ($trend || $subtitle)
        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
            @if ($trend)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-semibold {{ $featured
                    ? 'bg-on-brand/15 text-on-brand'
                    : ($trendUp ? 'bg-success-soft text-success' : 'bg-danger-soft text-danger') }}">
                    {{ $trend }}
                </span>
            @endif
            @if ($subtitle)
                <span class="{{ $featured ? 'text-on-brand/85' : 'text-ink-muted' }}">{{ $subtitle }}</span>
            @endif
        </div>
    @endif
</div>
