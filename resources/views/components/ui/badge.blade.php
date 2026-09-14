@props([
    'variant' => 'primary', // primary, secondary, pending, approved, rejected, active, resolved, under-review, outline
    'dot' => false,
    'icon' => null,
])

<span {{ $attributes->merge(['class' => 'badge badge-' . $variant]) }}>
    @if ($dot)
        <span class="badge-dot"></span>
    @endif
    @if ($icon)
        <x-ui.icon :name="$icon" :size="12" />
    @endif
    {{ $slot }}
</span>
