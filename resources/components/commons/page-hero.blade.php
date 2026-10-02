@props([
    'tag' => null,
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'bg-gradient-to-r from-emerald-900 via-primary to-emerald-950 text-white py-20 md:py-28 lg:py-32 relative']) }} data-page-hero>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if ($tag)
            <div class="text-xs font-bold tracking-widest uppercase text-accent mb-6">{{ $tag }}</div>
        @endif
        @if ($title)
            <h1
                class="font-serif text-3xl sm:text-4xl md:text-5xl lg:text-5xl font-extrabold leading-snug sm:leading-tight text-white mb-6 max-w-3xl tracking-tight">
                {!! $title !!}
            </h1>
        @endif
        @if ($subtitle)
            <p class="text-base md:text-lg leading-relaxed text-slate-200/90 max-w-2xl m-0 font-normal">
                {{ $subtitle }}
            </p>
        @endif
        {{ $slot }}
    </div>
</div>