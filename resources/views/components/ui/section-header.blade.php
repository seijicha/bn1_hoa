@props([
    'tag' => null,
    'title' => null,
    'subtitle' => null,
    'align' => 'center',
    'serif' => true,
])

@php
    $alignmentClass = $align === 'center' ? 'text-center flex flex-col items-center justify-center' : 'text-left';
    $titleClass = $serif
        ? 'font-serif text-3xl md:text-4xl font-bold text-slate-900 leading-tight m-0 mb-2'
        : 'text-2xl md:text-3xl font-bold text-slate-900 leading-tight m-0 mb-2';
    $subtitleClass = 'text-sm md:text-base text-slate-600 leading-relaxed m-0 text-center';
@endphp

<div {{ $attributes->merge(['class' => "mb-10 {$alignmentClass}"]) }} data-section-header>
    @if ($tag)
        <div
            class="inline-block text-xs font-bold tracking-wider uppercase text-primary bg-primary-light px-3 py-1 rounded-full mb-2">
            {{ $tag }}
        </div>
    @endif
    @if ($title)
        <h2 class="{{ $titleClass }} {{ $align === 'center' ? 'text-center' : '' }}">{!! $title !!}</h2>
    @endif
    @if ($subtitle)
        <p class="{{ $subtitleClass }} {{ $align === 'center' ? 'max-w-2xl mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif
    {{ $slot }}
</div>