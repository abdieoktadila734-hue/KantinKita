@props([
    'size' => 'md',
])

<button
    type="button"
    x-data
    @click="$store.theme.toggle()"
    :aria-label="$store.theme.dark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'"
    :title="$store.theme.dark ? 'Mode Terang' : 'Mode Gelap'"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl border border-line bg-surface hover:bg-surface-muted text-ink-secondary hover:text-ink transition-colors duration-200 cursor-pointer',
    ]) }}
>
    <svg x-show="!$store.theme.dark" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
    </svg>
    <svg x-show="$store.theme.dark" x-cloak class="w-5 h-5 text-warning" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
    </svg>
</button>

