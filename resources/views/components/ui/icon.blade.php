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
    {{ $attributes->merge(['class' => 'icon-svg icon-' . $name . ($class ? ' ' . $class : '')]) }}
/>
