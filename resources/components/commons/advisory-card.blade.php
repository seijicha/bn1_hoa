@props([
    'title',
    'ref' => 'adv-2026-000',
    'category' => 'Announcement',
    'categoryType' => 'general',
    'isPinned' => false,
    'isUrgent' => false,
    'date' => '',
    'office' => 'HOA Administration Office',
    'affected' => null,
    'schedule' => null,
    'summary' => '',
    'content' => '',
    'advisoryId' => null,
])

<x-ui.card :hover="true" bodyClass="p-5 sm:p-6" {{ $attributes->except(['wire:click', 'wire:target', 'wire:loading.attr'])->merge(['class' => 'advisory-card-item', 'data-advisory-id' => $advisoryId]) }}
    data-category="{{ $categoryType }}"
    data-advisory-item
>
    <!-- Top Metadata Row -->
    <div class="flex items-center justify-between mb-3.5 flex-wrap gap-2">
        <div class="flex items-center gap-2 flex-wrap">
            @if ($isPinned)
                <x-ui.badge variant="warning" icon="pin">Pinned</x-ui.badge>
            @endif
            <x-ui.badge :variant="$categoryType === 'emergency' ? 'danger' : (in_array($categoryType, ['security', 'maintenance', 'events', 'event']) ? 'primary' : 'neutral')">{{ $category }}</x-ui.badge>
            @if ($isUrgent)
                <x-ui.badge variant="danger" icon="alert-circle">Urgent</x-ui.badge>
            @endif
        </div>
        <span class="text-xs text-slate-600 tabular-nums">Ref. {{ $ref }}</span>
    </div>

    <!-- Title & Summary -->
    <h3 class="font-sans text-xl sm:text-2xl font-bold tracking-tight text-slate-900 leading-snug mb-2.5 mt-0 text-balance">{{ $title }}</h3>
    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4">
        {{ $summary ?: $slot }}
    </p>

    <!-- Context / Details Info -->
    <div class="flex flex-wrap items-center gap-y-2 gap-x-6 text-xs sm:text-sm text-slate-600 mb-5">
        @if($date)
            <span class="inline-flex items-center gap-1.5">
                <x-ui.icon name="calendar" :size="14" /> Posted {{ $date }}
            </span>
        @endif
        @if($office)
            <span class="inline-flex items-center gap-1.5">
                <x-ui.icon name="book-open" :size="14" /> {{ $office }}
            </span>
        @endif
        @if($affected)
            <span class="inline-flex items-center gap-1.5">
                <x-ui.icon name="map-pin" :size="14" /> {{ $affected }}
            </span>
        @endif
    </div>

    <!-- Action Button -->
    <div>
        <x-ui.button type="button" class="view-advisory-btn" {{ $attributes->only(['wire:click', 'wire:target', 'wire:loading.attr']) }}
            data-action="view-advisory"
            data-ref="{{ $ref }}"
            data-category="{{ $category }}"
            data-category-type="{{ $categoryType }}"
            data-title="{{ $title }}"
            data-date="{{ $date }}"
            data-office="{{ $office }}"
            data-schedule="{{ $schedule ?? 'N/A' }}"
            data-affected="{{ $affected ?? 'General Community' }}"
            data-content="{{ $content }}"
        >
            Read full advisory
        </x-ui.button>
    </div>
</x-ui.card>
