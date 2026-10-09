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
])

@php
    $inputId = $id ?? $name ?? 'date-'.uniqid();
    $sizeClasses = match ($size) {
        'sm' => 'py-1.5 pl-8 pr-2.5 text-xs',
        default => 'py-2 pl-9 pr-3 text-sm',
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
        <label for="{{ $inputId }}" class="block text-xs font-semibold text-slate-700 mb-1">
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
            value="{{ $value }}"
            @if($min) min="{{ $min }}" @endif
            @if($max) max="{{ $max }}" @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($form) form="{{ $form }}" @endif
            data-date-input
            {{ $attributes->merge([
                'class' => "w-full {$sizeClasses} font-sans text-slate-800 bg-white border border-slate-300 hover:border-slate-400 focus:border-primary focus:ring-1 focus:ring-primary rounded-lg shadow-xs transition duration-150 outline-hidden disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-50 cursor-pointer"
            ]) }}
        />
    </div>
</div>
