@props([
    'variant' => 'primary', // primary, secondary, subtle, outline-primary, outline-secondary, danger, success
    'size' => 'md', // sm, md, lg
    'icon' => null,
    'iconPosition' => 'left',
    'type' => 'button',
    'href' => null,
])

@php
    $classes = 'btn btn-' . $variant . ($size !== 'md' ? ' btn-' . $size : '');
    $iconSize = $size === 'sm' ? 16 : ($size === 'lg' ? 22 : 18);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" :size="$iconSize" />
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" :size="$iconSize" />
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" :size="$iconSize" />
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" :size="$iconSize" />
        @endif
    </button>
@endif
