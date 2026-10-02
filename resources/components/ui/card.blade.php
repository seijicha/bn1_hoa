@props([
    'title' => null,
    'subtitle' => null,
    'hover' => false,
    'glass' => false,
    'headerAction' => null,
])

@php
    $hoverClass = $hover ? 'hover:-translate-y-1 hover:shadow-lg hover:border-slate-400' : '';
    $glassClass = $glass ? 'bg-white/85 backdrop-blur-md border-white/30' : 'bg-white border-slate-200';
@endphp

<div {{ $attributes->merge(['class' => "border rounded-2xl shadow-sm flex flex-col overflow-hidden transition duration-150 {$glassClass} {$hoverClass}"]) }} data-card>
    @if ($title || isset($header))
        <div class="px-6 py-4 border-b border-slate-200 bg-white flex items-center justify-between gap-3" data-card-header>
            @if (isset($header))
                {{ $header }}
            @else
                <div>
                    <h3 class="text-lg font-bold text-primary m-0">{{ $title }}</h3>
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

    <div class="p-6 flex-1" data-card-body>
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between" data-card-footer>
            {{ $footer }}
        </div>
    @endif
</div>
