@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'min' => null,
    'max' => null,
    'size' => 'md', // sm, md
    'wrapperClass' => 'm-0',
    'icon' => 'calendar',
    'form' => null,
    'error' => null,
    'helper' => null,
])

@php
    $modelName = array_values($attributes->whereStartsWith('wire:model')->getAttributes())[0] ?? null;
    $fieldName = $name ?? $modelName;
    $inputId = $id ?? $fieldName ?? 'date-'.Illuminate\Support\Str::uuid();
    $hasError = $error || ($fieldName && $errors->has($fieldName));
    $messageId = $inputId.($hasError ? '-error' : '-helper');
    $describedBy = trim(($attributes->get('aria-describedby') ?? '').' '.(($hasError || $helper) ? $messageId : ''));
    $stateClasses = $hasError ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 hover:border-slate-400 focus:border-primary focus:ring-primary/20';
    $sizeClasses = match ($size) {
        'sm' => $icon ? 'min-h-8 py-1.5 pl-8 pr-2.5 text-xs' : 'min-h-8 py-1.5 px-2.5 text-xs',
        default => $icon ? 'min-h-10 py-2 pl-9 pr-3 text-sm' : 'min-h-10 py-2 px-3 text-sm',
    };
    $iconSize = match ($size) {
        'sm' => 14,
        default => 16,
    };
    $iconLeftPadding = match ($size) {
        'sm' => 'left-2.5',
        default => 'left-3',
    };
@endphp

<div class="{{ $wrapperClass }}" data-date-wrapper>
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative flex items-center group">
        @if ($icon)
            <div class="absolute {{ $iconLeftPadding }} text-slate-400 group-focus-within:text-primary pointer-events-none flex items-center justify-center transition duration-150">
                <x-ui.icon :name="$icon" :size="$iconSize" />
            </div>
        @endif

        <input
            type="date"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ $modelName ? $value : old($name, $value) }}"
            @if($min) min="{{ $min }}" @endif
            @if($max) max="{{ $max }}" @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($form) form="{{ $form }}" @endif
            data-date-input
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) data-invalid="true" aria-invalid="true" @endif
            {{ $attributes->except('aria-describedby')->merge([
                'class' => "w-full {$sizeClasses} font-sans text-slate-800 bg-white border {$stateClasses} focus:ring-2 rounded-lg shadow-xs transition-colors duration-150 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-100 cursor-pointer motion-reduce:transition-none"
            ]) }}
        />
    </div>
    @if ($hasError)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-red-700 font-medium" data-date-error>{{ $error ?? $errors->first($fieldName) }}</span>
    @elseif ($helper)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-slate-600" data-date-helper>{{ $helper }}</span>
    @endif
</div>
