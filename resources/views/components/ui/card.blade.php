@props([
    'title' => null,
    'subtitle' => null,
    'hover' => false,
    'glass' => false,
    'headerAction' => null,
])

<div {{ $attributes->merge(['class' => 'card' . ($hover ? ' card-hover' : '') . ($glass ? ' card-glass' : '')]) }}>
    @if ($title || isset($header))
        <div class="card-header">
            @if (isset($header))
                {{ $header }}
            @else
                <div>
                    <h3 class="card-title">{{ $title }}</h3>
                    @if ($subtitle)
                        <div class="card-subtitle">{{ $subtitle }}</div>
                    @endif
                </div>
            @endif
            @if (isset($headerAction))
                <div>{{ $headerAction }}</div>
            @endif
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>
