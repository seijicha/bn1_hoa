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
        'brand' => 'bg-primary border-primary text-white',
        'primary' => 'bg-primary-light border-primary/20 text-primary-hover',
        'subtle' => 'bg-slate-50 border-slate-200 text-slate-700',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-900',
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
        'danger' => 'bg-red-50 border-red-200 text-red-900',
        'info' => 'bg-blue-50 border-blue-200 text-blue-900',
        default => 'bg-white border-slate-200',
    };
    $glassClass = $glass ? 'bg-white/85 backdrop-blur-md border-white/30' : $surfaceClasses;
    $frameClasses = $unframed ? '' : "border rounded-xl shadow-xs transition-shadow duration-150 motion-reduce:transition-none {$glassClass} {$hoverClass}";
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
        <div class="px-4 py-3 border-b border-slate-200 rounded-t-xl bg-white flex items-center justify-between gap-3 shrink-0" data-card-header>
            @if (isset($header))
                {{ $header }}
            @else
                <div>
                    <h3 class="text-sm font-bold text-slate-900 m-0">{{ $title }}</h3>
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
        <div class="px-4 py-3 border-t border-slate-200 rounded-b-xl bg-slate-50 flex items-center justify-between shrink-0" data-card-footer>
            {{ $footer }}
        </div>
    @endif
</div>
