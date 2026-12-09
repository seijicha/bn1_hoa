<div data-public-advisory-directory>
    <x-ui.card bodyClass="p-4 sm:p-5 flex flex-col gap-4" class="mb-8">
        <x-ui.input wire:model.live.debounce.300ms="search" id="advisorySearch" name="q" label="Search community advisories"
            placeholder="Search advisories by keyword, topic, or affected area" icon="search" wrapperClass="m-0" />
        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter by category">
            @foreach ($categories as $value => $label)
                <x-ui.button wire:key="category-{{ $value }}" wire:click="$set('category', '{{ $value }}')" :variant="$category === $value ? 'primary' : 'outline'" size="sm"
                    :aria-pressed="$category === $value ? 'true' : 'false'" class="rounded-full">{{ $label }}</x-ui.button>
            @endforeach
        </div>
        <p id="advisoryCountBadge" class="m-0 text-xs text-slate-600 tabular-nums" role="status" aria-live="polite">{{ $advisories->count() }} {{ $advisories->count() === 1 ? 'advisory' : 'advisories' }}</p>
    </x-ui.card>
    <p wire:loading.delay wire:target="search,category" role="status" class="text-sm text-slate-600">Updating advisories…</p>
    <div class="space-y-5" id="advisoriesList" wire:loading.class="opacity-60" wire:target="search,category">
        @forelse ($advisories as $advisory)
            <x-commons.advisory-card wire:key="advisory-{{ $advisory->id }}" wire:click="showAdvisory({{ $advisory->id }})"
                :title="$advisory->title" :ref="$advisory->reference_code" :category="$advisory->category_label" :categoryType="$advisory->category_type"
                :isPinned="$advisory->is_pinned" :isUrgent="$advisory->is_urgent" :date="$advisory->formatted_date" :office="$advisory->issuing_office"
                :affected="$advisory->affected_areas" :schedule="$advisory->schedule_details" :summary="$advisory->summary" :advisoryId="$advisory->id" />
        @empty
            <x-commons.notice-box icon="search" title="No advisories match your search">Try another keyword or choose All to see other community notices.</x-commons.notice-box>
        @endforelse
    </div>
    <x-public.advisories.view-advisory-modal :advisory="$selectedAdvisory" :content="$selectedContent" />
</div>
