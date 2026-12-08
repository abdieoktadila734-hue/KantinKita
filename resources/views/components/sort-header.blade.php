@props([
    'column',
    'label',
    'defaultDir' => 'desc',
])

@php
    $currentSort = request('sort');
    $currentDir = strtolower((string) request('dir', $defaultDir));
    $isActive = $currentSort === $column;
    $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery([
        'sort' => $column,
        'dir' => $nextDir,
        'page' => 1,
    ]);
@endphp

<th {{ $attributes->merge(['class' => 'px-4 py-3.5 whitespace-nowrap select-none']) }}>
    <a href="{{ $url }}" class="inline-flex items-center gap-1.5 group text-ink-secondary hover:text-brand transition-colors">
        <span class="{{ $isActive ? 'text-brand font-bold' : '' }}">{{ $label }}</span>
        <span class="inline-flex flex-col text-[10px] leading-none">
            <svg class="w-3.5 h-3.5 {{ $isActive && $currentDir === 'asc' ? 'text-brand' : 'text-ink-muted/60 group-hover:text-brand/70' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                @if ($isActive && $currentDir === 'asc')
                    <path d="m18 15-6-6-6 6" />
                @elseif ($isActive && $currentDir === 'desc')
                    <path d="m6 9 6 6 6-6" />
                @else
                    <path d="m7 15 5 5 5-5M7 9l5-5 5 5" />
                @endif
            </svg>
        </span>
    </a>
</th>

