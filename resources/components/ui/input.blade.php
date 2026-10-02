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
    'icon' => null,
    'iconPosition' => 'left',
    'wrapperClass' => 'mb-4',
    'suffix' => null,
    'suffixText' => null,
    'suffixId' => null,
    'prefix' => null,
    'prefixText' => null,
    'prefixId' => null,
])

@php
    $hasError = $error || ($name && $errors->has($name));

    $stateClasses = $hasError
        ? 'border-red-400 bg-red-50/20 text-red-950 focus:border-red-500 focus:ring-red-200 active:border-red-500'
        : 'border-slate-300 bg-white hover:border-slate-400 focus:border-primary focus:bg-white focus:ring-primary active:border-primary';

    $hasSuffix = (bool) ($suffix ?? $suffixText ?? false);
    $hasPrefix = (bool) ($prefix ?? $prefixText ?? false);

    $leftPadding = match (true) {
        $hasPrefix => 'pl-24',
        $icon && $iconPosition === 'left' => 'pl-10',
        default => 'pl-3.5',
    };

    $rightPadding = match (true) {
        $hasSuffix => 'pr-28 sm:pr-32',
        $icon && $iconPosition === 'right' => 'pr-10',
        default => 'pr-3.5',
    };

    $inputClasses = "w-full py-2.5 text-sm leading-normal text-slate-800 border rounded-lg shadow-xs hover:shadow-sm transition duration-150 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-100 {$leftPadding} {$rightPadding} {$stateClasses}";
@endphp

<div class="{{ $wrapperClass }}" data-input-wrapper>
    @if ($label)
        <label for="{{ $attributes->get('id', $name) }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative flex items-center group">
        @if ($hasPrefix)
            <span @if($prefixId) id="{{ $prefixId }}" @endif class="absolute left-2.5 text-xs sm:text-sm text-slate-500 font-medium px-2.5 py-1 bg-slate-100 rounded-md border border-slate-200 pointer-events-none select-none">
                {{ $prefix ?? $prefixText }}
            </span>
        @elseif ($icon && $iconPosition === 'left')
            <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center group-hover:text-slate-600 group-focus-within:text-primary transition duration-150">
                <x-ui.icon :name="$icon" :size="18" />
            </span>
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

        @if ($hasSuffix)
            <div class="absolute right-2.5 flex items-center pointer-events-none">
                <span @if($suffixId) id="{{ $suffixId }}" @endif class="text-xs sm:text-sm text-slate-500 font-medium px-2.5 py-1 bg-slate-100 rounded-md border border-slate-200 select-none whitespace-nowrap">
                    {{ $suffix ?? $suffixText }}
                </span>
            </div>
        @elseif ($icon && $iconPosition === 'right')
            <span class="absolute right-3.5 text-slate-400 pointer-events-none flex items-center group-hover:text-slate-600 group-focus-within:text-primary transition duration-150">
                <x-ui.icon :name="$icon" :size="18" />
            </span>
        @endif
    </div>

    @if ($hasError)
        <span class="block text-xs mt-1.5 text-red-600 font-medium" data-input-error>
            {{ $error ?? $errors->first($name) }}
        </span>
    @elseif ($helper)
        <span class="block text-xs mt-1.5 text-slate-500" data-input-helper>
            {{ $helper }}
        </span>
    @endif
</div>
