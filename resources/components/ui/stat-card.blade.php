@props([
    'title' => '',
    'value' => '',
    'icon' => null,
    'variant' => 'blue', // 'blue', 'primary', 'emerald', 'amber', 'purple', 'slate'
    'trend' => null,
    'trendIcon' => null,
    'trendVariant' => 'success', // 'success', 'warning', 'info', 'neutral'
    'progress' => null,
    'progressLabel' => null,
    'statusDot' => false,
    'highlight' => false,
    'compact' => false,
])

@php
    $iconWrapperClasses = match ($variant) {
        'brand', 'primary' => 'bg-primary-light text-primary',
        'emerald', 'success' => 'bg-emerald-50 text-emerald-600',
        'amber', 'warning' => 'bg-amber-50 text-amber-600',
        'blue', 'info' => 'bg-blue-50 text-blue-600',
        'purple' => 'bg-purple-50 text-purple-600',
        'red', 'danger' => 'bg-red-50 text-red-700',
        'rose' => 'bg-rose-50 text-rose-600',
        'slate', 'neutral' => 'bg-slate-100 text-slate-600',
        default => 'bg-blue-50 text-blue-600',
    };

    $trendClasses = match ($trendVariant) {
        'warning', 'amber' => 'text-amber-800',
        'info', 'blue' => 'text-blue-600',
        'neutral', 'slate' => 'text-slate-500',
        default => 'text-emerald-700',
    };
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200/80 rounded-xl p-4 sm:p-5 shadow-xs hover:border-slate-300 hover:shadow-sm transition-all duration-200 flex items-center justify-between gap-3.5']) }} data-stat-card>
    <!-- Left Column: Title, Value & Subtext/Trend -->
    <div class="flex-1 min-w-0">
        <!-- Title / Header Label -->
        <p class="min-h-8 text-xs font-semibold uppercase tracking-wider leading-4 text-slate-500 m-0">
            {{ $title }}
        </p>

        <!-- Main Numeric Value -->
        <p class="text-2xl sm:text-3xl font-extrabold {{ $highlight ? 'text-primary' : 'text-slate-950' }} tracking-tight m-0 mt-1 mb-1.5 font-display tabular-nums truncate">
            {{ $value }}
        </p>

        <!-- Bottom: Trend, Progress Bar, Status Dot, or Custom Slot -->
        @if (isset($slot) && trim($slot))
            <div class="mt-1">
                {{ $slot }}
            </div>
        @elseif ($progress !== null)
            <div class="space-y-1.5 mt-1.5">
                @if ($progressLabel)
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span class="font-medium text-slate-700 truncate mr-1">{{ $progressLabel }}</span>
                        <span class="font-bold text-slate-800 shrink-0">{{ $progress }}%</span>
                    </div>
                @endif
                <progress class="block w-full h-1.5 accent-primary rounded-full" max="100" value="{{ min(100, max(0, $progress)) }}" aria-label="{{ $progressLabel ?? $title }}">{{ $progress }}%</progress>
            </div>
        @elseif ($trend)
            <div class="flex items-center gap-1.5 text-xs font-medium m-0 {{ $trendClasses }}">
                @if ($statusDot)
                    <span class="w-1.5 h-1.5 rounded-full bg-current inline-block shrink-0"></span>
                @elseif ($trendIcon)
                    <x-ui.icon :name="$trendIcon" :size="14" class="shrink-0" />
                @endif
                <span class="truncate">{{ $trend }}</span>
            </div>
        @endif
    </div>

    <!-- Right Column: Larger Rounded Icon Badge -->
    @if ($icon)
        <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-xl {{ $compact ? 'hidden sm:flex' : 'flex' }} items-center justify-center shrink-0 {{ $iconWrapperClasses }}" data-stat-icon>
            <x-ui.icon :name="$icon" :size="24" />
        </div>
    @endif
</div>
