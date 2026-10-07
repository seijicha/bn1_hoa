@props([
    'text' => '',
    'position' => 'top-right', // 'top-right', 'top', 'bottom', 'left', 'right', 'top-left'
    'align' => null,
    'class' => '',
])

@php
    $resolvedPosition = $align ? ($align === 'right' ? 'top-right' : ($align === 'left' ? 'top-left' : $position)) : $position;

    $positionClasses = match ($resolvedPosition) {
        'top' => 'bottom-full left-1/2 -translate-x-1/2 mb-1.5',
        'top-left', 'top-start' => 'bottom-full left-0 mb-1.5',
        'bottom' => 'top-full left-1/2 -translate-x-1/2 mt-1.5',
        'bottom-right', 'bottom-end' => 'top-full right-0 mt-1.5',
        'bottom-left', 'bottom-start' => 'top-full left-0 mt-1.5',
        'left' => 'right-full top-1/2 -translate-y-1/2 mr-1.5',
        'right' => 'left-full top-1/2 -translate-y-1/2 ml-1.5',
        default => 'bottom-full right-0 mb-1.5',
    };
@endphp

<div {{ $attributes->merge(['class' => 'relative group inline-flex items-center justify-center ' . $class]) }} data-tooltip>
    {{ $slot }}
    @if ($text)
        <div
            role="tooltip"
            class="pointer-events-none absolute {{ $positionClasses }} hidden group-hover:flex items-center z-50 whitespace-nowrap rounded-md bg-white border border-slate-200 shadow-sm px-2 py-0.5 text-xs font-medium text-slate-600 leading-tight transition duration-150"
        >
            {{ $text }}
        </div>
    @endif
</div>
