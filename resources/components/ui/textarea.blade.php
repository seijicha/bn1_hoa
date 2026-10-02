@props([
    'label' => null,
    'name' => null,
    'value' => null,
    'placeholder' => null,
    'rows' => 4,
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
])

@php
    $hasError = $error || ($name && $errors->has($name));
    $stateClasses = $hasError
        ? 'border-red-500 focus:border-red-500 focus:ring-red-200 active:border-red-500'
        : 'border-slate-300 hover:border-slate-400 focus:border-primary focus:ring-primary active:border-primary';
    $textareaClasses = "w-full px-3.5 py-2.5 text-sm leading-normal text-slate-800 bg-white border rounded-lg min-h-24 resize-y shadow-xs hover:shadow-sm transition duration-150 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed placeholder:text-slate-400 {$stateClasses}";
@endphp

<div class="mb-4" data-textarea-wrapper>
    @if ($label)
        <label for="{{ $attributes->get('id', $name) }}" class="block text-sm font-semibold text-slate-700 mb-2">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <textarea
        name="{{ $name }}"
        id="{{ $attributes->get('id', $name) }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => $textareaClasses]) }}
        data-textarea
        @if ($hasError) data-invalid="true" @endif
    >{{ old($name, $value ?? $slot) }}</textarea>

    @if ($hasError)
        <span class="block text-xs mt-1 text-red-600 font-medium" data-textarea-error>
            {{ $error ?? $errors->first($name) }}
        </span>
    @elseif ($helper)
        <span class="block text-xs mt-1 text-slate-500" data-textarea-helper>
            {{ $helper }}
        </span>
    @endif
</div>
