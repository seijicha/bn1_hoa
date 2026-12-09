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
    'revealable' => false,
])

@php
    $modelName = array_values($attributes->whereStartsWith('wire:model')->getAttributes())[0] ?? null;
    $fieldName = $name ?? $modelName;
    $hasError = $error || ($fieldName && $errors->has($fieldName));
    $inputId = $attributes->get('id', $fieldName ?? 'input-'.Illuminate\Support\Str::uuid());
    $messageId = $inputId.($hasError ? '-error' : '-helper');
    $describedBy = trim(($attributes->get('aria-describedby') ?? '').' '.(($hasError || $helper) ? $messageId : ''));

    $stateClasses = $hasError
        ? 'border-red-500 bg-red-50/20 focus:border-red-500 focus:ring-red-500/20'
        : 'border-slate-300 bg-white hover:border-slate-400 focus:border-primary focus:ring-primary/20';

    $hasSuffix = (bool) ($suffix ?? $suffixText ?? false);
    $hasPrefix = (bool) ($prefix ?? $prefixText ?? false);

    $leftPadding = match (true) {
        $hasPrefix => 'pl-16',
        $icon && $iconPosition === 'left' => 'pl-10',
        default => 'pl-3.5',
    };

    $rightPadding = match (true) {
        $revealable && $type === 'password' => 'pr-11',
        $hasSuffix => 'pr-16',
        $icon && $iconPosition === 'right' => 'pr-10',
        default => 'pr-3.5',
    };

    $inputClasses = "w-full min-h-10 py-2.5 text-sm leading-normal text-slate-800 border rounded-lg shadow-xs transition-colors duration-150 focus:outline-none focus:ring-2 placeholder:text-slate-400 caret-primary disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-100/80 motion-reduce:transition-none {$leftPadding} {$rightPadding} {$stateClasses}";
@endphp

<div class="{{ $wrapperClass }}" @if ($revealable && $type === 'password') x-data="{ visible: false }" @endif data-input-wrapper>
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative flex items-center group">
        @if ($hasPrefix)
            <span @if($prefixId) id="{{ $prefixId }}" @endif class="absolute left-2.5 text-xs sm:text-sm text-slate-600 font-medium px-2 py-0.5 bg-slate-100 rounded border border-slate-200 pointer-events-none select-none">
                {{ $prefix ?? $prefixText }}
            </span>
        @elseif ($icon && $iconPosition === 'left')
            <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center group-hover:text-slate-600 group-focus-within:text-primary transition duration-150">
                <x-ui.icon :name="$icon" :size="16" />
            </span>
        @endif

        <input
            type="{{ $type }}"
            @if ($revealable && $type === 'password') x-bind:type="visible ? 'text' : 'password'" @endif
            name="{{ $name }}"
            id="{{ $inputId }}"
            value="{{ $modelName || !$name ? $value : old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->except(['id', 'aria-describedby'])->merge(['class' => $inputClasses]) }}
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            data-input
            @if ($hasError) data-invalid="true" aria-invalid="true" @endif
        />

        @if ($revealable && $type === 'password')
            <x-ui.button size="sm" variant="ghost" class="absolute right-1 text-slate-400 hover:text-slate-600 bg-transparent hover:bg-transparent active:bg-transparent border-0 shadow-none focus-visible:ring-primary/20" x-on:click="visible = !visible" x-bind:aria-label="visible ? 'Hide password' : 'Show password'" x-bind:aria-pressed="visible" aria-label="Show password" :disabled="$disabled">
                <x-ui.icon name="eye" :size="16" x-show="!visible" />
                <x-ui.icon name="eye-off" :size="16" x-show="visible" x-cloak />
            </x-ui.button>
        @elseif ($hasSuffix)
            <div class="absolute right-2.5 flex items-center pointer-events-none">
                <span @if($suffixId) id="{{ $suffixId }}" @endif class="text-xs sm:text-sm text-slate-600 font-medium px-2 py-0.5 bg-slate-100 rounded border border-slate-200 select-none whitespace-nowrap">
                    {{ $suffix ?? $suffixText }}
                </span>
            </div>
        @elseif ($icon && $iconPosition === 'right')
            <span class="absolute right-3.5 text-slate-400 pointer-events-none flex items-center group-hover:text-slate-600 group-focus-within:text-primary transition duration-150">
                <x-ui.icon :name="$icon" :size="16" />
            </span>
        @endif
    </div>

    @if ($hasError)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-red-700 font-medium" data-input-error>
            {{ $error ?? $errors->first($fieldName) }}
        </span>
    @elseif ($helper)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-slate-600" data-input-helper>
            {{ $helper }}
        </span>
    @endif
</div>
