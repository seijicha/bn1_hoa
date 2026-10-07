@props([
    'variant' => 'primary', // primary, secondary, subtle, outline-primary, outline-secondary, danger, success, white, accent
    'size' => 'md', // sm, md, lg
    'icon' => null,
    'iconPosition' => 'left',
    'type' => 'button',
    'href' => null,
])

@php
    $hasSlot = (bool) trim($slot);

    $sizeClasses = match ($size) {
        'sm' => $hasSlot ? 'px-3.5 py-1.5 text-xs rounded-lg font-semibold' : 'w-7 h-7 sm:w-8 sm:h-8 p-0 text-xs rounded-lg font-semibold inline-flex items-center justify-center shrink-0',
        'lg' => $hasSlot ? 'px-7 py-3.5 text-base rounded-xl font-semibold' : 'w-11 h-11 p-0 text-base rounded-xl font-semibold inline-flex items-center justify-center shrink-0',
        default => $hasSlot ? 'px-5 py-2.5 text-sm rounded-lg font-semibold' : 'w-9 h-9 p-0 text-sm rounded-lg font-semibold inline-flex items-center justify-center shrink-0',
    };

    $variantClasses = match ($variant) {
        'secondary' => 'bg-secondary text-white shadow-xs hover:bg-secondary-hover hover:text-white',
        'accent' => 'bg-accent text-white hover:bg-accent-hover hover:text-white',
        'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 hover:text-white',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 hover:text-white',
        'outline-primary' => 'bg-transparent text-primary border border-primary hover:bg-primary hover:text-white',
        'outline-secondary' => 'bg-transparent text-secondary border border-secondary hover:bg-secondary hover:text-white',
        'subtle' => 'bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 hover:text-slate-900',
        'white' => 'bg-white text-slate-700 border border-slate-200 shadow-xs hover:bg-slate-50 hover:text-slate-900',
        default => 'bg-primary text-white shadow-xs hover:bg-primary-hover hover:text-white',
    };

    $baseClasses = 'inline-flex items-center justify-center gap-2 font-medium leading-normal cursor-pointer no-underline transition duration-150 whitespace-nowrap select-none disabled:opacity-60 disabled:cursor-not-allowed disabled:pointer-events-none';
    $classes = $baseClasses . ' ' . $sizeClasses . ' ' . $variantClasses;
    $iconSize = $size === 'sm' ? 15 : ($size === 'lg' ? 20 : 17);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }} data-button>
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
        @if ($hasSlot)
            <span>{{ $slot }}</span>
        @endif
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} data-button>
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
        @if ($hasSlot)
            <span>{{ $slot }}</span>
        @endif
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
    </button>
@endif
