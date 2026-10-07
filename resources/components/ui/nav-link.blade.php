@props([
    'href' => '#',
    'icon' => null,
    'label' => null,
    'active' => false,
    'variant' => 'auto', // 'auto', 'top', 'subnav'
    'badge' => null,
    'badgeVariant' => 'neutral',
])

@php
    $isTop = ($variant === 'top') || ($variant === 'auto' && $icon !== null);
@endphp

@if ($isTop)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => 'flex items-center justify-between px-3.5 py-3 rounded-xl text-sm transition duration-150 no-underline ' . ($active ? 'bg-primary text-white font-semibold shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium')]) }}
    >
        <div class="flex items-center gap-3 min-w-0">
            @if ($icon)
                <x-ui.icon :name="$icon" :size="18" class="shrink-0 {{ $active ? 'text-white' : 'text-slate-400' }}" />
            @endif
            <span class="truncate">{{ $label ?? $slot }}</span>
        </div>
        @if ($badge)
            <x-ui.badge :variant="$badgeVariant" size="sm">{{ $badge }}</x-ui.badge>
        @endif
    </a>
@else
    <li>
        <a
            href="{{ $href }}"
            {{ $attributes->merge(['class' => 'flex items-center justify-between px-3.5 py-2.5 rounded-lg text-xs font-medium transition duration-150 no-underline ' . ($active ? 'text-primary bg-primary/10 font-semibold' : 'text-slate-600 hover:text-primary hover:bg-slate-50')]) }}
        >
            <span class="truncate">{{ $label ?? $slot }}</span>
            @if ($badge)
                <x-ui.badge :variant="$badgeVariant" size="sm">{{ $badge }}</x-ui.badge>
            @endif
        </a>
    </li>
@endif
