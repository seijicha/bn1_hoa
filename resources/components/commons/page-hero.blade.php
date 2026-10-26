@props([
    'tag' => null,
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'bg-primary-hover text-white py-12 sm:py-16 lg:py-20']) }} data-page-hero>
    <div class="mx-auto flex max-w-7xl flex-col items-start gap-4 px-4 sm:px-6 lg:px-8">
        @if ($title)
            <h1 class="m-0 max-w-4xl font-serif text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight tracking-tight text-white text-balance">{!! $title !!}</h1>
        @endif
        @if ($tag)
            <p class="m-0 text-xs font-semibold text-white/90">{{ $tag }}</p>
        @endif
        @if ($subtitle)
            <p class="m-0 max-w-2xl text-base sm:text-lg leading-relaxed text-white/90">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
