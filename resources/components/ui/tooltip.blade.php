@props([
    'text' => '',
    'position' => 'top-right', // 'top-right', 'top', 'bottom', 'left', 'right', 'top-left'
    'align' => null,
    'class' => '',
])

@php
    $resolvedPosition = $align ? ($align === 'right' ? 'top-right' : ($align === 'left' ? 'top-left' : $position)) : $position;

    $positionClasses = match ($resolvedPosition) {
        'top' => 'top',
        'top-left', 'top-start' => 'top-start',
        'bottom' => 'bottom',
        'bottom-right', 'bottom-end' => 'bottom-end',
        'bottom-left', 'bottom-start' => 'bottom-start',
        'left' => 'left',
        'right' => 'right',
        default => 'top-end',
    };
@endphp

<div x-data="uiTooltip" x-id="['tooltip']" x-on:mouseenter="open = true" x-on:mouseleave="open = false" x-on:focusin="open = true" x-on:focusout="open = false" x-on:ui-overlays-close.window="open = false" x-on:keydown.escape="if (open) { open = false; $event.stopPropagation() }" {{ $attributes->merge(['class' => 'relative group inline-flex items-center justify-center ' . $class]) }} data-tooltip>
    {{ $slot }}
    @if ($text)
        <div
            role="tooltip"
            x-ref="tip" x-bind:id="$id('tooltip')"
            x-show="open" x-cloak
            popover="manual" x-effect="syncOverlay($el, open)" x-anchor.{{ $positionClasses }}.fixed.offset.6="$root"
            class="fixed m-0 z-50 w-max max-w-64 whitespace-normal break-words rounded-lg bg-slate-900 border border-slate-800 shadow-xl px-2.5 py-1.5 text-xs font-medium text-white leading-relaxed"
        >
            {{ $text }}
        </div>
    @endif
</div>
