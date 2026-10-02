@props([
    'for' => null,
    'required' => false,
])

<label {{ $for ? 'for="' . $for . '"' : '' }} {{ $attributes->merge(['class' => 'block text-sm font-semibold text-slate-700 mb-2']) }} data-label>
    {{ $slot }}
    @if ($required)
        <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
    @endif
</label>
