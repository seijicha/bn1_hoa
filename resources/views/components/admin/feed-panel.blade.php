@props([
    'title' => 'Activity',
    'icon' => 'activity',
    'iconColor' => 'primary', // primary, blue, amber, purple
    'count' => null,
])

@php
    $iconBg = match ($iconColor) {
        'blue' => 'bg-blue-50 text-blue-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'purple' => 'bg-purple-50 text-purple-600',
        default => 'bg-primary-light text-primary',
    };
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col']) }}>
    <!-- Panel Header -->
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $iconBg }}">
                <x-ui.icon :name="$icon" :size="16" />
            </div>
            <h3 class="font-bold text-sm text-slate-900 m-0">{{ $title }}</h3>
        </div>
        @if ($count !== null)
            <span class="text-xs font-semibold text-slate-400">{{ $count }} items</span>
        @endif
    </div>

    <!-- Panel Content -->
    <div class="p-4 space-y-2.5 flex-1 overflow-y-auto max-h-96">
        {{ $slot }}
    </div>

    <!-- Panel Footer -->
    @if (isset($footer))
        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50 text-xs text-slate-500">
            {{ $footer }}
        </div>
    @endif
</div>
