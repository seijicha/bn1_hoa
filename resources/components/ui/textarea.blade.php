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
    'wrapperClass' => 'mb-4',
])

@php
    $modelName = array_values($attributes->whereStartsWith('wire:model')->getAttributes())[0] ?? null;
    $fieldName = $name ?? $modelName;
    $hasError = $error || ($fieldName && $errors->has($fieldName));
    $inputId = $attributes->get('id', $fieldName ?? 'textarea-'.Illuminate\Support\Str::uuid());
    $messageId = $inputId.($hasError ? '-error' : '-helper');
    $describedBy = trim(($attributes->get('aria-describedby') ?? '').' '.(($hasError || $helper) ? $messageId : ''));
    $stateClasses = $hasError
        ? 'border-red-500 bg-red-50/20 focus:border-red-500 focus:ring-red-500/20'
        : 'border-slate-300 bg-white hover:border-slate-400 focus:border-primary focus:ring-primary/20';
    $textareaClasses = "w-full px-3.5 py-2.5 text-sm leading-relaxed text-slate-800 border rounded-lg min-h-24 resize-y shadow-xs transition-colors duration-150 focus:outline-none focus:ring-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-100/80 placeholder:text-slate-400 caret-primary motion-reduce:transition-none {$stateClasses}";
@endphp

<div class="{{ $wrapperClass }}" data-textarea-wrapper>
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <textarea
        name="{{ $name }}"
        id="{{ $inputId }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->except(['id', 'aria-describedby'])->merge(['class' => $textareaClasses]) }}
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        data-textarea
        @if ($hasError) data-invalid="true" aria-invalid="true" @endif
    >{{ $modelName ? ($value ?? $slot) : old($name, $value ?? $slot) }}</textarea>

    @if ($hasError)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-red-700 font-medium" data-textarea-error>
            {{ $error ?? $errors->first($fieldName) }}
        </span>
    @elseif ($helper)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-slate-600" data-textarea-helper>
            {{ $helper }}
        </span>
    @endif
</div>
