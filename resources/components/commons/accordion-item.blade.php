@props([
    'question' => '',
    'open' => false,
    'id' => null,
])

<div {{ $attributes->merge(['class' => 'border-b border-slate-200 last:border-b-0']) }} data-accordion-item @if($id) id="{{ $id }}" @endif>
    <button type="button" class="w-full flex items-center gap-3 py-4 bg-transparent border-0 text-left cursor-pointer font-sans select-none" data-accordion-trigger aria-expanded="{{ $open ? 'true' : 'false' }}">
        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-primary-light text-primary font-bold text-base leading-none shrink-0 transition duration-150" data-accordion-icon>{{ $open ? '−' : '+' }}</span>
        <span class="text-sm md:text-base font-semibold text-slate-800">{{ $question }}</span>
    </button>
    <div class="pb-4 pl-9 text-sm leading-relaxed text-slate-600 {{ $open ? '' : 'hidden' }}" data-accordion-content>
        {{ $slot }}
    </div>
</div>
