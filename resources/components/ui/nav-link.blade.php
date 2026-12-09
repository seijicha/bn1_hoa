@props([
    'href' => '#',
    'icon' => null,
    'label' => null,
    'active' => false,
    'disabled' => false,
    'variant' => 'auto',
    'badge' => null,
    'badgeVariant' => 'neutral',
])

@php
    $isTop = $variant === 'top' || ($variant === 'auto' && $icon !== null);
    $active = $active && !$disabled;
    $isInline = in_array($variant, ['inline', 'footer']);
    $classes = match (true) {
        $variant === 'footer' => 'inline-flex min-h-10 items-center gap-2 text-sm text-white/90 hover:text-white underline-offset-4 hover:underline',
        $variant === 'inline' => 'inline-flex min-h-10 items-center border-b-2 text-sm '.($active ? 'border-primary text-primary font-semibold' : 'border-transparent text-slate-600 hover:text-primary'),
        $isTop => 'flex min-h-11 items-center justify-between gap-2 px-3.5 py-3 rounded-xl text-sm '.($active ? 'bg-primary text-white font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'),
        default => 'flex min-h-10 items-center justify-between gap-2 px-3.5 py-2.5 rounded-lg text-xs '.($active ? 'text-primary bg-primary-light font-semibold' : 'text-slate-600 hover:text-primary hover:bg-slate-50 font-medium'),
    };
    $classes .= ' no-underline transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary motion-reduce:transition-none';
    if ($disabled) {
        $classes .= ' opacity-60 cursor-not-allowed';
    }
@endphp

@if (!$isTop && !$isInline)
    <li>
@endif
<a
    @if (!$disabled) href="{{ $href }}" @else role="link" aria-disabled="true" title="Not available yet" @endif
    @if ($active && !$disabled) aria-current="page" @endif
    {{ $attributes->merge(['class' => $classes]) }}
>
    <span class="flex min-w-0 items-center gap-3">
        @if ($icon)
            <x-ui.icon :name="$icon" :size="18" class="shrink-0" />
        @endif
        <span class="min-w-0 leading-snug">{{ $label ?? $slot }}</span>
    </span>
    @if ($disabled)
        <x-ui.icon name="lock-keyhole" :size="13" class="shrink-0" />
        <span class="sr-only">Not available yet</span>
    @elseif ($badge)
        <x-ui.badge :variant="$badgeVariant" size="sm">{{ $badge }}</x-ui.badge>
    @endif
</a>
@if (!$isTop && !$isInline)
    </li>
@endif
