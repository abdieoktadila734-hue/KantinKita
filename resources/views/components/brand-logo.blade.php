@props([
    'size' => 'md',
    'showSubtitle' => false,
])

@php
    $boxSize = match ($size) {
        'sm' => 'h-9 w-9 rounded-xl',
        'lg' => 'h-12 w-12 rounded-2xl',
        default => 'h-10 w-10 rounded-xl',
    };
    $textSize = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-xl',
        default => 'text-lg',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    <div class="{{ $boxSize }} bg-brand text-on-brand flex items-center justify-center shadow-sm shrink-0">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 12h16a8 8 0 0 1-16 0Z" />
            <path d="M6 12c0-3.5 2.7-6 6-6s6 2.5 6 6" opacity="0.45" />
            <path d="M12 3v3" />
            <path d="M9 19h6" />
        </svg>
    </div>
    <div class="leading-tight">
        <span class="font-display font-bold tracking-tight text-ink {{ $textSize }}">
            Kantin<span class="text-brand">Kita</span>
        </span>
        @if ($showSubtitle)
            <p class="text-xs text-ink-muted font-medium">Kantin Sekolah Digital</p>
        @endif
    </div>
</div>

