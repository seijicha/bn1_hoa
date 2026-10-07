@props([
    'label' => null,
    'title' => null,
    'value' => '0',
    'trend' => null,
    'trendType' => 'positive', // positive, negative
    'description' => null,
    'icon' => 'activity',
    'iconVariant' => 'primary', // primary, secondary, warning, success, blue, amber, purple, red
    'iconColor' => null,
    'highlight' => false,
])

@php
    $colorVariant = $iconColor ?? $iconVariant;
    $variantColor = match ($colorVariant) {
        'secondary' => 'bg-primary-light text-primary',
        'success', 'green' => 'bg-emerald-50 text-emerald-700',
        'warning', 'amber' => 'bg-amber-50 text-amber-700',
        'danger', 'red' => 'bg-red-50 text-red-600',
        'blue', 'info' => 'bg-blue-50 text-blue-600',
        'purple' => 'bg-purple-50 text-purple-600',
        default => 'bg-primary-light text-primary',
    };

    $displayTitle = $label ?? $title ?? 'Metric';
    $valueColor = $highlight ? 'text-primary' : 'text-slate-900';
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-2xl shadow-sm p-5 sm:p-6 flex items-center justify-between relative overflow-hidden transition duration-150 hover:shadow-md']) }} data-stat-card>
    <div class="flex-1 min-w-0">
        <div class="text-sm text-slate-500 font-medium">{{ $displayTitle }}</div>
        <div class="text-2xl sm:text-3xl font-bold {{ $valueColor }} leading-tight mt-1 sm:mt-2">{{ $value }}</div>
        @if ($description)
            <p class="text-xs text-slate-400 mt-1.5 m-0">{{ $description }}</p>
        @endif
        @if ($trend)
            <span class="inline-flex items-center gap-1 text-xs font-semibold mt-2 {{ $trendType === 'positive' ? 'text-emerald-600' : ($trendType === 'warning' ? 'text-amber-600' : 'text-red-600') }}" data-stat-trend>
                {{ $trend }}
            </span>
        @endif
        @if (isset($extra))
            <div class="mt-2">{{ $extra }}</div>
        @endif
    </div>
    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center text-xl shrink-0 {{ $variantColor }}" data-stat-icon>
        <x-ui.icon :name="$icon" :size="22" />
    </div>
</div>
