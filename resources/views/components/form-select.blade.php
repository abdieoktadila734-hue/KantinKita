@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Pilih salah satu...',
    'hint' => null,
    'required' => false,
    'id' => null,
])

@php
    $inputId = $id ?? 'field_' . str_replace(['[', ']'], '_', $name);
    $hasError = $errors->has($name);
    $selected = (string) old($name, $value);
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

    <select
        id="{{ $inputId }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->except('class')->merge([
            'class' => 'w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-surface border text-ink text-sm sm:text-base transition-colors ' .
                ($hasError ? 'border-danger focus:border-danger' : 'border-line focus:border-brand'),
        ]) }}
    >
        @if ($placeholder !== false)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected($selected === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
        {{ $slot }}
    </select>

    @if ($hint && ! $hasError)
        <p class="text-xs text-ink-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium text-danger" role="alert">{{ $message }}</p>
    @enderror
</div>

