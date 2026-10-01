@props([
    'label' => null,
    'name' => null,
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
    $selectClasses = "w-full px-3.5 py-2.5 pr-9 text-sm leading-normal text-slate-800 bg-white border rounded-lg shadow-xs hover:shadow-sm transition duration-150 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed {$stateClasses}";
@endphp

<div class="mb-4" data-select-wrapper>
    @if ($label)
        <label for="{{ $attributes->get('id', $name) }}" class="block text-sm font-semibold text-slate-700 mb-2">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <select
            name="{{ $name }}"
            id="{{ $attributes->get('id', $name) }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge(['class' => $selectClasses . ' appearance-none']) }}
            data-select
            @if ($hasError) data-invalid="true" @endif
        >
            {{ $slot }}
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
            <x-ui.icon name="chevron-down" :size="16" />
        </div>
    </div>

    @if ($hasError)
        <span class="block text-xs mt-1 text-red-600 font-medium" data-select-error>
            {{ $error ?? $errors->first($name) }}
        </span>
    @elseif ($helper)
        <span class="block text-xs mt-1 text-slate-500" data-select-helper>
            {{ $helper }}
        </span>
    @endif
</div>
