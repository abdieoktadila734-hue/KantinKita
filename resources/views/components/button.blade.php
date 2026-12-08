@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $variantClass = match ($variant) {
        'secondary' => 'bg-surface border border-line text-ink hover:bg-surface-muted shadow-xs',
        'soft' => 'bg-brand-soft text-brand-soft-text hover:opacity-90 border border-transparent',
        'ghost' => 'bg-transparent text-ink-secondary hover:bg-surface-muted hover:text-ink border border-transparent',
        'danger' => 'bg-danger hover:opacity-90 text-on-brand border border-transparent shadow-xs',
        default => 'bg-brand hover:bg-brand-hover text-on-brand border border-transparent shadow-xs',
    };

    $sizeClass = match ($size) {
        'sm' => 'min-h-[44px] px-3.5 py-1.5 text-sm rounded-xl',
        'lg' => 'min-h-[48px] px-6 py-3 text-base rounded-2xl',
        default => 'min-h-[44px] px-4.5 py-2.5 text-sm rounded-xl',
    };

    $baseClass = "inline-flex items-center justify-center gap-2 font-medium transition-all duration-200 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed {$variantClass} {$sizeClass}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClass]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $baseClass]) }}>
        {{ $slot }}
    </button>
@endif
