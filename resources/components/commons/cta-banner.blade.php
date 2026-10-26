@props([
    'title' => null,
    'description' => null,
    'buttonText' => null,
    'buttonHref' => '#',
    'buttonIcon' => 'arrow-right',
    'variant' => 'primary',
])

<x-ui.card :variant="$variant === 'subtle' ? 'subtle' : 'brand'" bodyClass="p-6 sm:p-8 lg:p-10" {{ $attributes->merge(['class' => 'my-10 sm:my-12 shadow-none']) }} data-cta-banner>
    <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center md:gap-8">
        <div class="min-w-0 flex-1">
            @if ($title)
                <h3 class="m-0 mb-3 font-serif text-2xl sm:text-3xl font-normal leading-tight text-balance">{!! $title !!}</h3>
            @endif
            @if ($description)
                <p class="m-0 max-w-xl text-sm sm:text-base leading-relaxed {{ $variant === 'subtle' ? 'text-slate-600' : 'text-white/90' }}">{{ $description }}</p>
            @endif
            {{ $slot }}
        </div>
        @if ($buttonText)
            <x-ui.button :href="$buttonHref" :icon="$buttonIcon" iconPosition="right" :variant="$variant === 'subtle' ? 'primary' : 'white'" size="lg" class="w-full md:w-auto" data-cta-action>{{ $buttonText }}</x-ui.button>
        @endif
    </div>
</x-ui.card>
