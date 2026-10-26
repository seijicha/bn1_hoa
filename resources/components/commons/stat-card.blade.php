@props([
    'label' => null,
    'title' => null,
    'value' => '0',
    'trend' => null,
    'trendType' => 'positive',
    'description' => null,
    'icon' => 'activity',
    'iconVariant' => 'primary',
    'iconColor' => null,
    'highlight' => false,
    'compact' => false,
])

@php
    $variant = match ($iconColor ?? $iconVariant) {
        'green' => 'success',
        'secondary' => 'primary',
        default => $iconColor ?? $iconVariant,
    };
    $trendClasses = match ($trendType) {
        'positive' => 'text-emerald-700',
        'warning' => 'text-amber-800',
        default => 'text-red-700',
    };
@endphp

<x-ui.stat-card :title="$label ?? $title ?? 'Metric'" :value="$value" :icon="$icon" :variant="$variant" :highlight="$highlight" :compact="$compact" {{ $attributes }}>
    @if ($description)
        <p class="m-0 text-xs leading-relaxed text-slate-600">{{ $description }}</p>
    @endif
    @if ($trend)
        <span class="mt-1.5 inline-flex items-center gap-1 text-xs font-semibold {{ $trendClasses }}" data-stat-trend>{{ $trend }}</span>
    @endif
    @if (isset($extra))
        <div class="mt-2">{{ $extra }}</div>
    @endif
</x-ui.stat-card>
