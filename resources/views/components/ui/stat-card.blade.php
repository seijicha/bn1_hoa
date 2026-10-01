@props([
    'label' => 'Metric',
    'value' => '0',
    'trend' => null,
    'trendType' => 'positive', // positive, negative
    'icon' => 'activity',
    'iconVariant' => 'primary', // primary, secondary, warning, success
])

@php
    $variantColor = match ($iconVariant) {
        'secondary' => 'bg-primary-light text-primary',
        'success' => 'bg-emerald-50 text-emerald-700',
        'warning' => 'bg-amber-50 text-amber-700',
        default => 'bg-primary-light text-primary',
    };
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-2xl shadow-sm p-6 flex items-start justify-between relative overflow-hidden transition duration-150 hover:shadow-md']) }} data-stat-card>
    <div>
        <div class="text-sm text-slate-500 font-medium">{{ $label }}</div>
        <div class="text-3xl font-bold text-slate-900 leading-tight mt-2">{{ $value }}</div>
        @if ($trend)
            <span class="inline-flex items-center gap-1 text-xs font-semibold mt-2 {{ $trendType === 'positive' ? 'text-emerald-600' : 'text-red-600' }}" data-stat-trend>
                {{ $trend }}
            </span>
        @endif
    </div>
    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl shrink-0 {{ $variantColor }}" data-stat-icon>
        <x-ui.icon :name="$icon" :size="24" />
    </div>
</div>
