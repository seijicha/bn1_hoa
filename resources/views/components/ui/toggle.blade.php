@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

<label class="form-toggle">
    <input
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        {{ $checked ? 'checked' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'form-toggle-input']) }}
    />
    <span class="form-toggle-slider"></span>
    @if ($label || $slot->isNotEmpty())
        <span class="form-toggle-label">{{ $label ?? $slot }}</span>
    @endif
</label>
