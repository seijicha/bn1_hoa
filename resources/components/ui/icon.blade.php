@props([
    'name' => 'circle',
    'size' => 20,
    'strokeWidth' => 2,
    'class' => '',
])

<x-dynamic-component
    :component="'lucide-' . $name"
    :width="$size"
    :height="$size"
    :stroke-width="$strokeWidth"
    {{ $attributes->merge(['class' => 'inline-block shrink-0 align-middle' . ($class ? ' ' . $class : ''), 'aria-hidden' => 'true']) }}
    data-icon="{{ $name }}"
/>
