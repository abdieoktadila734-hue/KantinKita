@props([
    'name',
    'label' => null,
    'value' => null,
    'rows' => 3,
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

    <textarea
        id="{{ $inputId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        {{ $attributes->except('class')->merge([
            'class' => 'w-full px-4 py-3 rounded-xl bg-surface border text-ink placeholder:text-ink-muted text-sm sm:text-base transition-colors ' .
                ($hasError ? 'border-danger focus:border-danger' : 'border-line focus:border-brand'),
        ]) }}
    >{{ $resolvedValue }}</textarea>

    @if ($hint && ! $hasError)
        <p class="text-xs text-ink-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium text-danger" role="alert">{{ $message }}</p>
    @enderror
</div>

