@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
    'id' => null,
])

@php
    $inputId = $id ?? 'field_' . str_replace(['[', ']'], '_', $name);
    $hasError = $errors->has($name);
    $resolvedValue = old($name, $value);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-ink">
            {{ $label }}
            @if ($required)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type !== 'password' && $type !== 'file') value="{{ $resolvedValue }}" @endif
        @if ($required) required @endif
        {{ $attributes->except('class')->merge([
            'class' => 'w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-surface border text-ink placeholder:text-ink-muted text-sm sm:text-base transition-colors ' .
                ($hasError ? 'border-danger focus:border-danger' : 'border-line focus:border-brand'),
        ]) }}
    />

    @if ($hint && ! $hasError)
        <p class="text-xs text-ink-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium text-danger" role="alert">{{ $message }}</p>
    @enderror
</div>

