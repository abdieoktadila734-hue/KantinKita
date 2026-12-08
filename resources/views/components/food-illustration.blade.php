@props([
    'variant' => 'empty',
])

@if ($variant === 'auth')
    <svg {{ $attributes->merge(['class' => 'w-full max-w-xs h-auto text-brand']) }} viewBox="0 0 320 240" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="160" cy="120" r="96" class="fill-brand/10" />
        <circle cx="228" cy="64" r="28" class="fill-brand-tint/25" />
        <rect x="74" y="68" width="172" height="114" rx="22" class="fill-surface stroke-brand/25" stroke-width="2" />
        <path d="M106 128h108a54 54 0 0 1-108 0Z" class="fill-brand/20 stroke-brand" stroke-width="2.5" stroke-linejoin="round" />
        <path d="M122 128c4-18 19-30 38-30s34 12 38 30" class="stroke-brand-tint" stroke-width="2.5" stroke-linecap="round" />
        <circle cx="144" cy="116" r="5" class="fill-warning" />
        <circle cx="164" cy="112" r="6" class="fill-brand" />
        <circle cx="179" cy="119" r="4" class="fill-danger" />
        <path d="M135 84c0-7 6-11 6-18M160 80c0-7 6-11 6-18M185 84c0-7 6-11 6-18" class="stroke-brand/60" stroke-width="2.2" stroke-linecap="round" />
        <rect x="132" y="160" width="56" height="8" rx="4" class="fill-brand/25" />
    </svg>
@elseif ($variant === 'hero')
    <svg {{ $attributes->merge(['class' => 'w-44 h-44 text-brand']) }} viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="100" cy="100" r="82" class="fill-brand/12" />
        <path d="M46 108h108a54 54 0 0 1-108 0Z" class="fill-brand/20 stroke-brand" stroke-width="3" stroke-linejoin="round" />
        <path d="M62 108c5-20 18-32 38-32s33 12 38 32" class="stroke-brand-tint" stroke-width="3" stroke-linecap="round" />
        <path d="M74 62c0-7 6-11 6-17M100 56c0-7 6-11 6-17M126 62c0-7 6-11 6-17" class="stroke-brand/70" stroke-width="2.5" stroke-linecap="round" />
        <circle cx="85" cy="96" r="6" class="fill-warning" />
        <circle cx="104" cy="91" r="7" class="fill-brand" />
        <circle cx="120" cy="98" r="5" class="fill-brand-tint" />
    </svg>
@else
    <svg {{ $attributes->merge(['class' => 'w-28 h-28 text-brand/70']) }} viewBox="0 0 140 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <circle cx="70" cy="70" r="54" class="fill-brand/10" />
        <path d="M36 74h68a34 34 0 0 1-68 0Z" class="fill-surface stroke-current" stroke-width="2.5" stroke-linejoin="round" />
        <path d="M52 74c3-12 10-19 18-19s15 7 18 19" class="stroke-current" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="4 4" />
        <path d="M54 112h32" class="stroke-current" stroke-width="2.5" stroke-linecap="round" />
    </svg>
@endif
