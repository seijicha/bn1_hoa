@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

<label class="form-check">
    <input
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        {{ $checked ? 'checked' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'form-check-input']) }}
    />
    @if ($label || $slot->isNotEmpty())
        <span>{{ $label ?? $slot }}</span>
    @endif
</label>
