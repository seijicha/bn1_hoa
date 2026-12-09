@props([
    'title' => null,
    'subtitle' => null,
    'hover' => false,
    'glass' => false,
    'headerAction' => null,
    'bodyClass' => 'p-4',
    'overflow' => null,
    'variant' => 'default',
    'unframed' => false,
])

@php
    $hoverClass = $hover ? 'hover:shadow-md hover:border-slate-300' : '';
    $surfaceClasses = match ($variant) {
        'brand' => 'bg-primary border-primary text-white shadow-xs',
        'brand-50', 'primary-50' => 'bg-primary/50 border-white/20 text-white backdrop-blur-sm shadow-xs',
        'elevated' => 'bg-white border-white shadow-xl shadow-slate-950/20 ring-1 ring-slate-900/5',
        'primary' => 'bg-primary-light border-primary/20 text-primary-hover shadow-xs',
        'subtle' => 'bg-slate-50 border-slate-200 text-slate-700 shadow-xs',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-900 shadow-xs',
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-900 shadow-xs',
        'danger' => 'bg-red-50 border-red-200 text-red-900 shadow-xs',
        'info' => 'bg-blue-50 border-blue-200 text-blue-900 shadow-xs',
        default => 'bg-white border-slate-200 shadow-xs',
    };
    $glassClass = $glass ? 'bg-white/85 backdrop-blur-md border-white/30 shadow-xs' : $surfaceClasses;
    $frameClasses = $unframed ? '' : "border rounded-xl transition-all duration-200 {$glassClass} {$hoverClass}";
    $overflowClass = match ($overflow) {
        'hidden' => 'overflow-hidden',
        'auto' => 'overflow-auto',
        'scroll' => 'overflow-scroll',
        'visible' => 'overflow-visible',
        'clip' => 'overflow-clip',
        default => '',
    };
@endphp

<div {{ $attributes->merge(['class' => "w-full min-w-0 max-w-full flex flex-col {$frameClasses} {$overflowClass}"]) }} data-card>
    @if ($title || isset($header))
        <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200/90 rounded-t-xl bg-white flex items-center justify-between gap-3 shrink-0" data-card-header>
            @if (isset($header))
                {{ $header }}
            @else
                <div>
                    <h3 class="text-sm font-bold text-slate-900 tracking-tight m-0">{{ $title }}</h3>
                    @if ($subtitle)
                        <div class="text-xs leading-relaxed text-slate-600 mt-0.5">{{ $subtitle }}</div>
                    @endif
                </div>
            @endif
            @if (isset($headerAction))
                <div>{{ $headerAction }}</div>
            @endif
        </div>
    @endif

    <div class="flex-1 min-w-0 max-w-full {{ $bodyClass }}" data-card-body>
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-4 sm:px-5 py-3 border-t border-slate-200/90 rounded-b-xl bg-slate-50/70 flex items-center justify-between shrink-0" data-card-footer>
            {{ $footer }}
        </div>
    @endif
</div>
