@props([
    'title' => null,
    'variant' => 'subtle',
    'icon' => null,
])

<x-ui.card :variant="$variant" bodyClass="p-4 sm:p-5" {{ $attributes->merge(['class' => 'my-4 shadow-none']) }} data-notice-box>
    <div class="flex items-start gap-3 text-sm leading-relaxed">
        @if ($icon)
            <x-ui.icon :name="$icon" :size="20" class="mt-0.5 shrink-0" />
        @endif
        <div class="min-w-0 flex-1">
            @if ($title)
                <p class="m-0 mb-1 font-semibold">{{ $title }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</x-ui.card>
