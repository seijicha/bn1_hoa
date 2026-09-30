@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
])

@php
    $hasError = $error || ($name && $errors->has($name));
    $stateClasses = $hasError
        ? 'border-red-500 focus:border-red-500 focus:ring-red-200'
        : 'border-slate-300 focus:border-primary focus:ring-primary';
    $inputClasses = "w-full px-3.5 py-2.5 text-sm leading-normal text-slate-800 bg-white border rounded-md transition duration-150 focus:outline-none focus:ring-2 disabled:opacity-60 disabled:cursor-not-allowed {$stateClasses}";
@endphp

<div class="mb-4" data-input-wrapper>
    @if ($label)
        <label for="{{ $attributes->get('id', $name) }}" class="block text-sm font-semibold text-slate-700 mb-2">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $attributes->get('id', $name) }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => $inputClasses]) }}
        data-input
        @if ($hasError) data-invalid="true" @endif
    />

    @if ($hasError)
        <span class="block text-xs mt-1 text-red-600 font-medium" data-input-error>
            {{ $error ?? $errors->first($name) }}
        </span>
    @elseif ($helper)
        <span class="block text-xs mt-1 text-slate-500" data-input-helper>
            {{ $helper }}
        </span>
    @endif
</div>
