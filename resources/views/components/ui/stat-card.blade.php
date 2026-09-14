@props([
    'label' => 'Metric',
    'value' => '0',
    'trend' => null,
    'trendType' => 'positive', // positive, negative
    'icon' => 'activity',
    'iconVariant' => 'primary', // primary, secondary, warning, success
])

<div {{ $attributes->merge(['class' => 'card stat-card']) }}>
    <div>
        <div class="stat-label">{{ $label }}</div>
        <div class="stat-value">{{ $value }}</div>
        @if ($trend)
            <span class="stat-trend {{ $trendType }}">{{ $trend }}</span>
        @endif
    </div>
    <div class="stat-icon-wrapper stat-icon-{{ $iconVariant }}">
        <x-ui.icon :name="$icon" :size="24" />
    </div>
</div>
