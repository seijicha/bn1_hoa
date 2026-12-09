@props([
    'label' => null,
    'name' => null,
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
    'wrapperClass' => 'mb-4',
    'options' => [],
    'size' => 'md',
    'placement' => 'bottom',
])

@php
    $modelName = array_values($attributes->whereStartsWith('wire:model')->getAttributes())[0] ?? null;
    $fieldName = $name ?? $modelName;
    $hasError = $error || ($fieldName && $errors->has($fieldName));
    $selectId = $attributes->get('id', $fieldName ?? 'select-'.Illuminate\Support\Str::uuid());
    $messageId = $selectId.($hasError ? '-error' : '-helper');
    $describedBy = trim(($attributes->get('aria-describedby') ?? '').' '.(($hasError || $helper) ? $messageId : ''));
    $triggerClasses = $size === 'sm' ? 'min-h-8 px-2.5 py-1.5 text-xs' : 'min-h-10 px-3.5 py-2.5 text-sm';
    $stateClasses = $hasError
        ? 'border-red-500 bg-red-50/20 focus:border-red-500 focus:ring-red-500/20'
        : 'border-slate-300 bg-white hover:border-slate-400 focus:border-primary focus:ring-primary/20';

    // Parse options from slot or prop
    $parsedOptions = [];
    $slotHtml = (string) $slot;
    $selectedValue = $modelName || !$name ? $value : old($name, $value);

    if (!empty($options)) {
        foreach ($options as $opt) {
            $optVal = is_array($opt) ? ($opt['value'] ?? '') : $opt;
            $optLabel = is_array($opt) ? ($opt['label'] ?? $optVal) : $opt;
            $isSelected = $selectedValue !== null ? ((string) $optVal === (string) $selectedValue) : (is_array($opt) && !empty($opt['selected']));
            $parsedOptions[] = [
                'value' => (string) $optVal,
                'label' => (string) $optLabel,
                'selected' => $isSelected,
                'disabled' => is_array($opt) && !empty($opt['disabled']),
            ];
        }
    } elseif (trim($slotHtml)) {
        preg_match_all('/<option\s+value=["\']([^"\']*)["\']([^>]*)>(.*?)<\/option>/is', $slotHtml, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $optVal = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $optAttrs = $match[2];
            $optLabel = html_entity_decode(trim(strip_tags($match[3])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $isSelected = false;

            if ($selectedValue !== null) {
                $isSelected = ((string) $optVal === (string) $selectedValue);
            } else {
                $isSelected = str_contains($optAttrs, 'selected');
            }

            $parsedOptions[] = [
                'value' => (string) $optVal,
                'label' => (string) $optLabel,
                'selected' => $isSelected,
                'disabled' => preg_match('/\bdisabled\b/i', $optAttrs) === 1,
            ];
        }
    }

    $selectedOption = collect($parsedOptions)->firstWhere('selected', true) ?? ($parsedOptions[0] ?? null);
    $currentLabel = $selectedOption['label'] ?? ($placeholder ?? 'Select option...');
@endphp

<div x-data="uiSelect" x-on:keydown="navigate($event)" x-on:resize.window="sync()" x-on:click.outside="close()" x-on:ui-overlays-close.window="close()" x-on:ui-select-open.window="if ($event.detail.id !== $refs.native.id) close()" class="{{ $wrapperClass }} overflow-visible" data-custom-select-wrapper>
    @if ($label)
        <label for="{{ $selectId }}-trigger" class="block text-sm font-semibold text-slate-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative overflow-visible" x-bind:class="{ 'z-50': open }" data-custom-select>
        <!-- Native Select (Accessible & Synchronized for Form Submissions) -->
        <select
            name="{{ $name }}"
            id="{{ $selectId }}"
            x-ref="native"
            x-on:change="sync()"
            {{ $attributes->except(['id', 'class', 'aria-label', 'aria-labelledby', 'aria-describedby']) }}
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            class="sr-only"
            tabindex="-1"
            aria-hidden="true"
            data-custom-select-native
            @if ($hasError) data-invalid="true" aria-invalid="true" @endif
        >
            @foreach($parsedOptions as $opt)
                <option value="{{ $opt['value'] }}"{{ $opt['selected'] ? ' selected' : '' }}{{ $opt['disabled'] ? ' disabled' : '' }}>
                    {{ $opt['label'] }}
                </option>
            @endforeach
        </select>

        <!-- Custom Select Trigger Button with Animated Arrow -->
        <button
            type="button"
            id="{{ $selectId }}-trigger"
            x-ref="trigger"
            x-on:click="toggle()"
            class="w-full flex items-center justify-between {{ $triggerClasses }} leading-normal text-slate-800 bg-white border rounded-lg shadow-xs focus:outline-none focus:ring-2 transition-colors duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-100 text-left group motion-reduce:transition-none {{ $stateClasses }}"
            data-custom-select-trigger
            data-placeholder="{{ $placeholder ?? 'Select option...' }}"
            aria-haspopup="listbox"
            aria-expanded="false"
            x-bind:aria-expanded="open"
            x-bind:disabled="disabled"
            aria-controls="{{ $selectId }}-options"
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($attributes->has('aria-label')) aria-label="{{ $attributes->get('aria-label') }}" @endif
            @if ($attributes->has('aria-labelledby')) aria-labelledby="{{ $attributes->get('aria-labelledby') }}" @endif
            {{ $disabled ? 'disabled' : '' }}
        >
            <span x-text="label" class="truncate font-medium text-slate-700" data-custom-select-label>
                {{ $currentLabel }}
            </span>
            <span x-bind:class="{ 'rotate-180': open }" class="pointer-events-none text-slate-400 group-hover:text-slate-600 transition-transform duration-200 shrink-0 ml-2" data-custom-select-chevron>
                <x-ui.icon name="chevron-down" :size="16" />
            </span>
        </button>

        <!-- Custom Styled Options Dropdown Menu (Floating Above Parent Boundaries) -->
        <div
            id="{{ $selectId }}-options"
            x-ref="menu" x-show="open" x-cloak
            popover="manual" x-effect="syncOverlay($el, open)"
            x-anchor.{{ $placement === 'top' ? 'top-start' : 'bottom-start' }}.fixed.offset.6="$refs.trigger"
            x-bind:style="{ width: menuWidth + 'px' }"
            class="fixed z-50 m-0 bg-white/95 backdrop-blur-xs border border-slate-200/90 rounded-xl shadow-xl p-1.5 max-h-60 overflow-y-auto overflow-x-hidden space-y-0.5"
            role="listbox"
            aria-labelledby="{{ $selectId }}-trigger"
            data-custom-select-menu
        >
            @foreach($parsedOptions as $opt)
                <div
                    x-on:click="choose(@js($opt['value']))"
                    x-bind:class="value === @js($opt['value']) ? 'bg-primary-light text-primary font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900'"
                    class="flex items-center justify-between gap-2 py-2 {{ $size === 'sm' ? 'px-2.5 text-xs whitespace-nowrap' : 'px-3 text-sm' }} rounded-lg font-medium cursor-pointer transition-colors duration-150 select-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary aria-disabled:opacity-50 aria-disabled:cursor-not-allowed"
                    role="option"
                    tabindex="-1"
                    aria-selected="{{ $opt['selected'] ? 'true' : 'false' }}"
                    x-bind:aria-selected="value === @js($opt['value'])"
                    @if ($opt['disabled']) aria-disabled="true" @endif
                    data-custom-select-option
                    data-value="{{ $opt['value'] }}"
                    data-label="{{ $opt['label'] }}"
                >
                    <span>{{ $opt['label'] }}</span>
                    <span class="shrink-0" x-show="value === @js($opt['value'])" x-cloak><x-ui.icon name="check" :size="14" class="text-primary" data-option-check /></span>
                </div>
            @endforeach
        </div>
    </div>

    @if ($hasError)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-red-700 font-medium" data-select-error>
            {{ $error ?? $errors->first($fieldName) }}
        </span>
    @elseif ($helper)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-slate-600" data-select-helper>
            {{ $helper }}
        </span>
    @endif
</div>
