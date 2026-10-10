@props([
    'title' => null,
    'subtitle' => null,
    'hover' => false,
    'glass' => false,
    'headerAction' => null,
    'bodyClass' => 'p-4',
    'overflow' => null,
])

@php
    $hoverClass = $hover ? 'hover:-translate-y-1 hover:shadow-lg hover:border-slate-400' : '';
    $glassClass = $glass ? 'bg-white/85 backdrop-blur-md border-white/30' : 'bg-white border-slate-200';
    $overflowClass = $overflow ? "overflow-{$overflow}" : '';
@endphp

<div {{ $attributes->merge(['class' => "w-full min-w-0 max-w-full border rounded-xl shadow-xs flex flex-col transition duration-150 {$glassClass} {$hoverClass} {$overflowClass}"]) }} data-card>
    @if ($title || isset($header))
        <div class="px-4 py-3 border-b border-slate-100 bg-white flex items-center justify-between gap-3 shrink-0" data-card-header>
            @if (isset($header))
                {{ $header }}
            @else
                <div>
                    <h3 class="text-sm font-bold text-slate-900 m-0">{{ $title }}</h3>
                    @if ($subtitle)
                        <div class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</div>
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
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50 flex items-center justify-between shrink-0" data-card-footer>
            {{ $footer }}
        </div>
    @endif
</div>
