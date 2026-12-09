@props([
    'variant' => 'primary', // primary, secondary, subtle, outline-primary, outline-secondary, danger, success, white, accent
    'size' => 'md', // sm, md, lg
    'icon' => null,
    'iconPosition' => 'left',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'loading' => false,
])

@php
    $hasSlot = (bool) trim($slot);

    $sizeClasses = match ($size) {
        'sm' => $hasSlot ? 'min-h-8 px-3 py-1.5 text-xs rounded-lg' : 'size-8 text-xs rounded-lg shrink-0',
        'lg' => $hasSlot ? 'min-h-12 px-6 py-3 text-base rounded-xl' : 'size-12 text-base rounded-xl shrink-0',
        default => $hasSlot ? 'min-h-10 px-4 py-2 text-sm rounded-lg' : 'size-10 text-sm rounded-lg shrink-0',
    };

    $variantClasses = match ($variant) {
        'secondary' => 'bg-secondary text-white shadow-xs hover:bg-secondary-hover hover:text-white active:bg-secondary-hover',
        'accent' => 'bg-accent text-slate-950 shadow-xs hover:bg-accent-hover hover:text-white active:bg-accent-hover',
        'success' => 'bg-emerald-700 text-white shadow-xs hover:bg-emerald-800 hover:text-white active:bg-emerald-800',
        'danger' => 'bg-red-600 text-white shadow-xs hover:bg-red-700 hover:text-white active:bg-red-700',
        'outline-primary' => 'bg-transparent text-primary border border-primary hover:bg-primary hover:text-white active:bg-primary-hover',
        'outline-secondary' => 'bg-transparent text-secondary border border-secondary hover:bg-secondary hover:text-white active:bg-secondary-hover',
        'outline', 'neutral' => 'bg-white text-slate-700 border border-slate-300 shadow-xs hover:bg-slate-50 hover:text-slate-950 active:bg-slate-100',
        'subtle' => 'bg-slate-100 text-slate-700 border border-slate-200/80 hover:bg-slate-200 hover:text-slate-900 active:bg-slate-300',
        'ghost' => 'bg-transparent text-slate-500 hover:text-slate-700 active:text-slate-800',
        'white' => 'bg-white text-slate-700 border border-slate-200 shadow-xs hover:bg-slate-50 hover:text-slate-900 active:bg-slate-100',
        default => 'bg-primary text-white shadow-xs hover:bg-primary-hover hover:text-white active:bg-primary-hover',
    };

    $isDisabled = $disabled || $loading;
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-semibold leading-normal cursor-pointer no-underline transition-all duration-150 active:scale-[0.98] whitespace-nowrap select-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none disabled:transform-none aria-disabled:opacity-50 aria-disabled:pointer-events-none aria-disabled:transform-none data-loading:opacity-60 data-loading:cursor-wait motion-reduce:transition-none motion-reduce:transform-none';
    $classes = $baseClasses . ' ' . $sizeClasses . ' ' . $variantClasses;
    $iconSize = $size === 'sm' ? 14 : ($size === 'lg' ? 20 : 16);
@endphp

@if ($href)
    <a @if (!$isDisabled) href="{{ $href }}" @else role="link" aria-disabled="true" tabindex="-1" @endif @if ($loading)
    aria-busy="true" @endif {{ $attributes->merge(['class' => $classes]) }} data-button>
        @if ($loading)
            <x-ui.icon name="loader-circle" :size="$iconSize" class="animate-spin motion-reduce:animate-none" />
        @elseif ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
        @if ($hasSlot)
            <span>{{ $slot }}</span>
        @endif
        @if (!$loading && $icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
    </a>
@else
    <button type="{{ $type }}" @disabled($isDisabled) @if ($loading) aria-busy="true" @endif {{ $attributes->merge(['class' => $classes]) }} data-button>
        @if ($loading)
            <x-ui.icon name="loader-circle" :size="$iconSize" class="animate-spin motion-reduce:animate-none" />
        @elseif ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
        @if ($hasSlot)
            <span>{{ $slot }}</span>
        @endif
        @if (!$loading && $icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" :size="$iconSize" class="shrink-0" />
        @endif
    </button>
@endif