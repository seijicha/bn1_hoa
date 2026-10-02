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

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-xl p-5 sm:p-7 shadow-sm transition duration-150 hover:border-slate-300 hover:shadow-md advisory-card-item']) }}
    data-category="{{ $categoryType }}"
    @if($advisoryId) data-advisory-id="{{ $advisoryId }}" @endif
    data-advisory-item
>
    <!-- Top Metadata Row -->
    <div class="flex items-center justify-between mb-3.5 flex-wrap gap-2">
        <div class="flex items-center gap-2 flex-wrap">
            @if($isPinned)
                <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                    <x-ui.icon name="pin" :size="12" /> Pinned
                </span>
            @endif

            @if($categoryType === 'emergency')
                <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 border border-red-200 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $category }}</span>
            @elseif(in_array($categoryType, ['security', 'maintenance', 'events', 'event']))
                <span class="inline-flex items-center gap-1.5 bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $category }}</span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $category }}</span>
            @endif

            @if($isUrgent)
                <span class="inline-flex items-center bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-full tracking-wide">Urgent</span>
            @endif
        </div>
        <span class="text-xs text-slate-500 font-mono">Ref. {{ $ref }}</span>
    </div>

    <!-- Title & Summary -->
    <h3 class="font-serif text-xl font-bold text-slate-900 leading-snug mb-2.5">{{ $title }}</h3>
    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4">
        {{ $summary ?: $slot }}
    </p>

    <!-- Context / Details Info -->
    <div class="flex flex-wrap items-center gap-y-2 gap-x-6 text-xs sm:text-sm text-slate-500 mb-5">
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
        <x-ui.button type="button" class="view-advisory-btn"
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
</div>
