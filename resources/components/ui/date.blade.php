@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'min' => null,
    'max' => null,
    'mode' => 'date', // date, datetime
    'size' => 'md', // sm, md
    'wrapperClass' => 'm-0',
    'icon' => 'calendar',
    'form' => null,
    'error' => null,
    'helper' => null,
])

@php
    $modelName = array_values($attributes->whereStartsWith('wire:model')->getAttributes())[0] ?? null;
    $fieldName = $name ?? $modelName;
    $inputId = $id ?? $fieldName ?? 'date-'.Illuminate\Support\Str::uuid();
    $hasError = $error || ($fieldName && $errors->has($fieldName));
    $messageId = $inputId.($hasError ? '-error' : '-helper');
    $describedBy = trim(($attributes->get('aria-describedby') ?? '').' '.(($hasError || $helper) ? $messageId : ''));
    $stateClasses = $hasError
        ? 'border-red-500 bg-red-50/20 focus:border-red-500 focus:ring-red-500/20'
        : 'border-slate-300 bg-white hover:border-slate-400 focus:border-primary focus:ring-primary/20';
    $triggerSizeClasses = $size === 'sm' ? 'min-h-8 px-2.5 py-1.5 text-xs' : 'min-h-10 px-3.5 py-2 text-sm';
    $iconSize = $size === 'sm' ? 14 : 15;
    $resolvedValue = $modelName ? $value : old($name, $value);
    $resolvedPlaceholder = $placeholder ?? ($mode === 'datetime' ? 'Select date & time' : 'Select date');
@endphp

<div
    x-data="uiDatePicker({
        mode: @js($mode),
        min: @js($min ?? ''),
        max: @js($max ?? ''),
        required: @js((bool) $required)
    })"
    x-on:click.outside="close()"
    x-on:keydown.escape.stop="if (open) close(true)"
    x-on:ui-overlays-close.window="close()"
    x-on:ui-date-open.window="if ($event.detail.id !== $refs.native.id) close()"
    class="{{ $wrapperClass }}"
    data-date-wrapper
>
    @if ($label)
        <label for="{{ $inputId }}-trigger" class="block text-sm font-semibold text-slate-700 mb-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <!-- Synchronized Hidden Input for Native Forms, Livewire & Alpine -->
        <input
            type="text"
            id="{{ $inputId }}"
            name="{{ $name }}"
            x-ref="native"
            value="{{ $resolvedValue }}"
            @if ($min) min="{{ $min }}" @endif
            @if ($max) max="{{ $max }}" @endif
            @if ($required) required @endif
            @if ($disabled) disabled @endif
            @if ($form) form="{{ $form }}" @endif
            tabindex="-1"
            aria-hidden="true"
            class="sr-only"
            data-date-input
            {{ $attributes->except(['id', 'class', 'aria-describedby', 'min', 'max']) }}
        />

        <!-- Custom Calendar Trigger Button -->
        <button
            type="button"
            id="{{ $inputId }}-trigger"
            x-ref="trigger"
            x-on:click="toggle()"
            x-bind:aria-expanded="open"
            x-bind:disabled="disabled"
            @if ($disabled) disabled @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) data-invalid="true" aria-invalid="true" @endif
            class="w-full {{ $triggerSizeClasses }} flex items-center justify-between gap-2 font-sans bg-white border {{ $stateClasses }} focus:ring-2 rounded-lg shadow-xs transition-colors duration-150 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-100/80 text-left cursor-pointer motion-reduce:transition-none"
        >
            <span class="flex items-center gap-2 min-w-0">
                @if ($icon)
                    <x-ui.icon :name="$icon" :size="$iconSize" class="text-primary shrink-0" />
                @endif
                <span
                    class="truncate"
                    x-bind:class="displayValue ? 'font-medium text-slate-800' : 'text-slate-400'"
                    x-text="displayValue || @js($resolvedPlaceholder)"
                >
                    {{ $resolvedPlaceholder }}
                </span>
            </span>
            <x-ui.icon name="chevron-down" :size="15" class="text-slate-400 shrink-0 transition-transform duration-150" x-bind:class="{ 'rotate-180': open }" />
        </button>

        <!-- Floating Calendar Popover -->
        <div
            x-ref="popover"
            x-show="open"
            x-cloak
            popover="manual"
            x-effect="syncOverlay($el, open)"
            x-anchor.bottom-start.fixed.offset.6="$refs.trigger"
            class="fixed z-50 m-0 w-72 sm:w-80 rounded-xl border border-slate-200 bg-white p-3.5 shadow-xl"
            role="dialog"
            aria-label="Choose date"
        >
            <!-- Month & Clickable Year Header -->
            <div class="flex items-center justify-between gap-1 mb-3">
                <button
                    type="button"
                    x-on:click="stepPrev()"
                    aria-label="Previous"
                    class="size-8 shrink-0 inline-flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer transition-colors"
                >
                    <x-ui.icon name="chevron-left" :size="15" />
                </button>

                <div class="flex items-center justify-center gap-1 min-w-0">
                    <template x-if="viewMode !== 'years'">
                        <div class="flex items-center gap-1">
                            <button
                                type="button"
                                x-on:click="toggleMonths()"
                                x-bind:class="viewMode === 'months' ? 'bg-primary-light text-primary' : 'text-slate-900 hover:bg-slate-100'"
                                class="rounded-lg px-2 py-1 text-sm font-bold cursor-pointer transition-colors"
                                x-text="monthLabel"
                                title="Choose month"
                            ></button>
                            <button
                                type="button"
                                x-on:click="toggleYears()"
                                class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-sm font-bold text-slate-900 hover:bg-slate-100 cursor-pointer transition-colors"
                                title="Choose year"
                            >
                                <span x-text="viewYear"></span>
                                <x-ui.icon name="chevron-down" :size="13" class="text-slate-400" />
                            </button>
                        </div>
                    </template>
                    <template x-if="viewMode === 'years'">
                        <button
                            type="button"
                            x-on:click="toggleYears()"
                            class="rounded-lg bg-primary-light px-2.5 py-1 text-sm font-bold text-primary cursor-pointer transition-colors"
                            x-text="yearRangeLabel"
                        ></button>
                    </template>
                </div>

                <button
                    type="button"
                    x-on:click="stepNext()"
                    aria-label="Next"
                    class="size-8 shrink-0 inline-flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer transition-colors"
                >
                    <x-ui.icon name="chevron-right" :size="15" />
                </button>
            </div>

            <!-- Days View -->
            <div x-show="viewMode === 'days'">
                <!-- Weekday Labels -->
                <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-slate-400 mb-1.5">
                    <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                </div>

                <!-- Calendar Day Grid -->
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="(cell, idx) in calendarCells" :key="cell ? cell.iso : `empty-${idx}`">
                        <div>
                            <template x-if="!cell">
                                <span class="block h-8"></span>
                            </template>
                            <template x-if="cell">
                                <button
                                    type="button"
                                    x-on:click="selectDay(cell)"
                                    x-bind:disabled="cell.disabled"
                                    x-bind:class="{
                                        'bg-primary text-white shadow-xs cursor-pointer': cell.isSelected && !cell.disabled,
                                        'bg-slate-100 text-slate-300 line-through cursor-not-allowed': cell.disabled,
                                        'text-slate-800 hover:bg-primary-light hover:text-primary cursor-pointer': !cell.isSelected && !cell.disabled,
                                        'ring-1 ring-primary/40': cell.isToday && !cell.isSelected && !cell.disabled
                                    }"
                                    class="h-8 w-full rounded-lg text-xs font-semibold flex items-center justify-center transition-colors"
                                    x-text="cell.day"
                                ></button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Months Picker Grid -->
            <div x-show="viewMode === 'months'" class="grid grid-cols-3 gap-1.5 py-1">
                <template x-for="m in monthOptions" :key="m.index">
                    <button
                        type="button"
                        x-on:click="selectMonth(m.index)"
                        x-bind:disabled="m.disabled"
                        x-bind:class="{
                            'bg-primary text-white shadow-xs cursor-pointer': m.isSelected && !m.disabled,
                            'bg-slate-100 text-slate-300 cursor-not-allowed': m.disabled,
                            'text-slate-800 hover:bg-primary-light hover:text-primary cursor-pointer': !m.isSelected && !m.disabled
                        }"
                        class="h-9 rounded-lg text-xs font-semibold transition-colors"
                        x-text="m.label"
                    ></button>
                </template>
            </div>

            <!-- Years Picker Grid -->
            <div x-show="viewMode === 'years'" class="grid grid-cols-3 gap-1.5 py-1">
                <template x-for="y in yearOptions" :key="y.year">
                    <button
                        type="button"
                        x-on:click="selectYear(y.year)"
                        x-bind:disabled="y.disabled"
                        x-bind:class="{
                            'bg-primary text-white shadow-xs cursor-pointer': y.isSelected && !y.disabled,
                            'bg-slate-100 text-slate-300 cursor-not-allowed': y.disabled,
                            'text-slate-800 hover:bg-primary-light hover:text-primary cursor-pointer': !y.isSelected && !y.disabled
                        }"
                        class="h-9 rounded-lg text-xs font-semibold tabular-nums transition-colors"
                        x-text="y.year"
                    ></button>
                </template>
            </div>

            @if ($mode === 'datetime')
                <!-- Time Selector for DateTime Mode -->
                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-600">Time</span>
                    <div class="flex items-center gap-1.5">
                        <select
                            aria-label="Hour"
                            x-bind:value="timeHour12"
                            x-on:change="setHour($event.target.value)"
                            class="h-8 rounded-lg border border-slate-200 bg-white px-2 text-xs font-semibold text-slate-800 focus:border-primary focus:outline-none"
                        >
                            @for ($h = 1; $h <= 12; $h++)
                                <option value="{{ $h }}">{{ str_pad((string) $h, 2, '0', STR_PAD_LEFT) }}</option>
                            @endfor
                        </select>
                        <span class="text-xs font-bold text-slate-400">:</span>
                        <select
                            aria-label="Minute"
                            x-bind:value="timeMinute"
                            x-on:change="setMinute($event.target.value)"
                            class="h-8 rounded-lg border border-slate-200 bg-white px-2 text-xs font-semibold text-slate-800 focus:border-primary focus:outline-none"
                        >
                            @for ($m = 0; $m < 60; $m++)
                                <option value="{{ $m }}">{{ str_pad((string) $m, 2, '0', STR_PAD_LEFT) }}</option>
                            @endfor
                        </select>
                        <div class="inline-flex rounded-lg border border-slate-200 overflow-hidden">
                            <button
                                type="button"
                                x-on:click="setPeriod('AM')"
                                x-bind:class="timePeriod === 'AM' ? 'bg-primary text-white' : 'bg-white text-slate-600 hover:bg-slate-50'"
                                class="h-8 px-2 text-[11px] font-bold cursor-pointer transition-colors"
                            >AM</button>
                            <button
                                type="button"
                                x-on:click="setPeriod('PM')"
                                x-bind:class="timePeriod === 'PM' ? 'bg-primary text-white' : 'bg-white text-slate-600 hover:bg-slate-50'"
                                class="h-8 px-2 text-[11px] font-bold cursor-pointer transition-colors"
                            >PM</button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Footer Actions -->
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        x-on:click="selectToday()"
                        class="font-semibold text-primary hover:text-primary-hover cursor-pointer"
                    >Today</button>
                    @if (! $required)
                        <button
                            type="button"
                            x-show="value"
                            x-on:click="clear()"
                            class="font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                        >Clear</button>
                    @endif
                </div>
                @if ($mode === 'datetime')
                    <button
                        type="button"
                        x-on:click="close(true)"
                        class="rounded-md bg-primary px-2.5 py-1 text-xs font-semibold text-white hover:bg-primary-hover cursor-pointer"
                    >Done</button>
                @endif
            </div>
        </div>
    </div>

    @if ($hasError)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-red-700 font-medium" data-date-error>{{ $error ?? $errors->first($fieldName) }}</span>
    @elseif ($helper)
        <span id="{{ $messageId }}" class="block text-xs mt-1.5 text-slate-600" data-date-helper>{{ $helper }}</span>
    @endif
</div>
