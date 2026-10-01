@props([
    'title' => 'Metric',
    'value' => '0',
    'description' => null,
    'icon' => 'activity',
    'iconColor' => 'primary', // primary, blue, amber, purple
    'highlight' => false,
])

@php
    $iconColorClasses = match ($iconColor) {
        'blue' => 'bg-blue-50 text-blue-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'purple' => 'bg-purple-50 text-purple-600',
        'red' => 'bg-red-50 text-red-600',
        default => 'bg-primary-light text-primary',
    };

    $valueColor = $highlight ? 'text-primary' : 'text-slate-900';
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-2xl shadow-sm p-5 flex items-start justify-between hover:shadow-md transition duration-150']) }}>
    <div class="flex-1 min-w-0">
        <p class="text-sm text-slate-500 font-medium m-0">{{ $title }}</p>
        <p class="text-2xl sm:text-3xl font-bold {{ $valueColor }} mt-1 m-0 leading-tight">{{ $value }}</p>
        @if ($description)
            <p class="text-xs text-slate-400 mt-1.5 m-0">{{ $description }}</p>
        @endif
        @if (isset($extra))
            <div class="mt-2">{{ $extra }}</div>
        @endif
    </div>
    <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 {{ $iconColorClasses }}">
        <x-ui.icon :name="$icon" :size="22" />
    </div>
</div>
