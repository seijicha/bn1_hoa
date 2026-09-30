@props([
    'label' => '',
    'value' => null,
    'active' => false,
    'count' => null,
    'category' => null,
])

@php
    $stateClasses = $active
        ? 'bg-primary text-white border border-primary'
        : 'bg-white text-slate-600 border border-slate-300 hover:border-primary hover:text-primary hover:bg-slate-50';
@endphp

<button
    type="button"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 px-4 py-2 rounded-full font-sans text-xs font-semibold cursor-pointer whitespace-nowrap transition duration-150 ' . $stateClasses]) }}
    data-filter-pill
    data-active="{{ $active ? 'true' : 'false' }}"
    aria-pressed="{{ $active ? 'true' : 'false' }}"
    @if($category) data-category="{{ $category }}" @endif
    @if($value) data-value="{{ $value }}" @endif
>
    <span>{{ $label ?: $slot }}</span>
    @if ($count !== null)
        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full text-xs font-bold bg-black/15 text-inherit leading-none" data-pill-count>{{ $count }}</span>
    @endif
</button>
