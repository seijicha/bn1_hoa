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
    $hasError = $error || ($name && $errors->has($name));
    $selectId = $attributes->get('id', $name);
    $triggerClasses = $size === 'sm' ? 'px-2.5 py-1.5 text-xs' : 'px-3 py-2 text-sm';
    $menuClasses = $placement === 'top' ? 'bottom-full mb-1.5 origin-bottom' : 'top-full mt-1.5 origin-top';
    $stateClasses = $hasError
        ? 'border-red-500 focus:border-red-500 focus:ring-red-200 active:border-red-500'
        : 'border-slate-300 hover:border-slate-400 focus:border-primary focus:ring-primary active:border-primary';

    // Parse options from slot or prop
    $parsedOptions = [];
    $slotHtml = (string) $slot;
    $selectedValue = old($name, $value);

    if (!empty($options)) {
        foreach ($options as $opt) {
            $optVal = is_array($opt) ? ($opt['value'] ?? '') : $opt;
            $optLabel = is_array($opt) ? ($opt['label'] ?? $optVal) : $opt;
            $isSelected = $selectedValue !== null ? ((string) $optVal === (string) $selectedValue) : (!empty($opt['selected']));
            $parsedOptions[] = [
                'value' => (string) $optVal,
                'label' => (string) $optLabel,
                'selected' => $isSelected,
            ];
        }
    } elseif (trim($slotHtml)) {
        preg_match_all('/<option\s+value=["\']([^"\']*)["\']([^>]*)>(.*?)<\/option>/is', $slotHtml, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $optVal = $match[1];
            $optAttrs = $match[2];
            $optLabel = trim(strip_tags($match[3]));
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
            ];
        }
    }

    $selectedOption = collect($parsedOptions)->firstWhere('selected', true) ?? ($parsedOptions[0] ?? null);
    $currentLabel = $selectedOption['label'] ?? ($placeholder ?? 'Select option...');
@endphp

<div class="{{ $wrapperClass }} overflow-visible" data-custom-select-wrapper>
    @if ($label)
        <label for="{{ $selectId }}-trigger" class="block text-sm font-semibold text-slate-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative overflow-visible" data-custom-select>
        <!-- Native Select (Accessible & Synchronized for Form Submissions) -->
        <select
            name="{{ $name }}"
            id="{{ $selectId }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            class="sr-only"
            tabindex="-1"
            aria-hidden="true"
            data-custom-select-native
            @if ($hasError) data-invalid="true" @endif
        >
            @foreach($parsedOptions as $opt)
                <option value="{{ $opt['value'] }}" {{ $opt['selected'] ? 'selected' : '' }}>
                    {{ $opt['label'] }}
                </option>
            @endforeach
        </select>

        <!-- Custom Select Trigger Button with Animated Arrow -->
        <button
            type="button"
            id="{{ $selectId }}-trigger"
            class="w-full flex items-center justify-between {{ $triggerClasses }} leading-normal text-slate-800 bg-white border rounded-lg shadow-xs hover:border-slate-400 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed text-left group {{ $stateClasses }}"
            data-custom-select-trigger
            aria-haspopup="listbox"
            aria-expanded="false"
            aria-controls="{{ $selectId }}-options"
            @if ($attributes->has('aria-label')) aria-label="{{ $attributes->get('aria-label') }}" @endif
            {{ $disabled ? 'disabled' : '' }}
        >
            <span class="truncate font-medium text-slate-700" data-custom-select-label>
                {{ $currentLabel }}
            </span>
            <span class="pointer-events-none text-slate-400 group-hover:text-slate-600 transition-transform duration-200 shrink-0 ml-2" data-custom-select-chevron>
                <x-ui.icon name="chevron-down" :size="16" />
            </span>
        </button>

        <!-- Custom Styled Options Dropdown Menu (Floating Above Parent Boundaries) -->
        <div
            id="{{ $selectId }}-options"
            class="absolute z-50 left-0 {{ $menuClasses }} w-full min-w-full bg-white border border-slate-200 rounded-xl shadow-xl p-1 max-h-60 overflow-y-auto overflow-x-hidden space-y-0.5 hidden transition-all duration-150"
            role="listbox"
            data-custom-select-menu
        >
            @foreach($parsedOptions as $opt)
                <div
                    class="flex items-center justify-between px-3 py-2 rounded-lg text-xs sm:text-sm font-medium cursor-pointer transition duration-150 select-none whitespace-nowrap {{ $opt['selected'] ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                    role="option"
                    tabindex="-1"
                    aria-selected="{{ $opt['selected'] ? 'true' : 'false' }}"
                    data-custom-select-option
                    data-value="{{ $opt['value'] }}"
                    data-label="{{ $opt['label'] }}"
                >
                    <span>{{ $opt['label'] }}</span>
                    @if($opt['selected'])
                        <x-ui.icon name="check" :size="14" class="text-primary shrink-0 ml-2" data-option-check />
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if ($hasError)
        <span class="block text-xs mt-1.5 text-red-600 font-medium" data-select-error>
            {{ $error ?? $errors->first($name) }}
        </span>
    @elseif ($helper)
        <span class="block text-xs mt-1.5 text-slate-500" data-select-helper>
            {{ $helper }}
        </span>
    @endif
</div>
