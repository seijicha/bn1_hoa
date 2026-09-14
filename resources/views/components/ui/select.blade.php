@props([
    'label' => null,
    'name' => null,
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
])

<div class="form-group">
    @if ($label)
        <label for="{{ $attributes->get('id', $name) }}" class="form-label {{ $required ? 'required' : '' }}">
            {{ $label }}
        </label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $attributes->get('id', $name) }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'form-select' . ($error || ($name && $errors->has($name)) ? ' is-invalid' : '')]) }}
    >
        {{ $slot }}
    </select>

    @if ($error || ($name && $errors->has($name)))
        <span class="form-feedback invalid-feedback">
            {{ $error ?? $errors->first($name) }}
        </span>
    @elseif ($helper)
        <span class="form-text">{{ $helper }}</span>
    @endif
</div>
