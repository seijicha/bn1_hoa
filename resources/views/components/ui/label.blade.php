@props([
    'for' => null,
    'required' => false,
])

<label {{ $for ? 'for="' . $for . '"' : '' }} {{ $attributes->merge(['class' => 'form-label' . ($required ? ' required' : '')]) }}>
    {{ $slot }}
</label>
