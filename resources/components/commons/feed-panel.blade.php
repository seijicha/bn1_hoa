@props([
    'title' => 'Activity',
    'icon' => 'activity',
    'iconColor' => 'primary',
    'count' => null,
])

@php
    $iconBg = match ($iconColor) {
        'blue', 'info' => 'bg-blue-50 text-blue-700',
        'amber', 'warning' => 'bg-amber-50 text-amber-800',
        'purple' => 'bg-purple-50 text-purple-700',
        'green', 'success' => 'bg-emerald-50 text-emerald-700',
        'red', 'danger' => 'bg-red-50 text-red-700',
        default => 'bg-primary-light text-primary',
    };
@endphp

<x-ui.card bodyClass="p-4 space-y-3 overflow-y-auto max-h-96" overflow="hidden" {{ $attributes }} data-feed-panel>
    <x-slot:header>
        <div class="flex min-w-0 items-center gap-2.5">
            <div class="flex size-8 shrink-0 items-center justify-center rounded-lg {{ $iconBg }}" data-feed-icon>
                <x-ui.icon :name="$icon" :size="16" />
            </div>
            <h3 class="m-0 text-sm font-semibold text-slate-900">{{ $title }}</h3>
        </div>
    </x-slot:header>
    @if ($count !== null)
        <x-slot:headerAction>
            <span class="text-xs text-slate-600 tabular-nums whitespace-nowrap">{{ $count }} {{ is_numeric($count) && (float) $count === 1.0 ? 'item' : 'items' }}</span>
        </x-slot:headerAction>
    @endif
    {{ $slot }}
    @if (isset($footer))
        <x-slot:footer>
            <div class="text-xs leading-relaxed text-slate-600">{{ $footer }}</div>
        </x-slot:footer>
    @endif
</x-ui.card>
