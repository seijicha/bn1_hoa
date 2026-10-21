@props([
    'advisories' => collect(),
])

<div>
    <!-- Page Header Banner -->
    <x-commons.page-hero
        tag="ADVISORIES"
        title="Official community<br>announcements and notices"
        subtitle="All advisories issued by the Board, committees, and the security office are posted here. Emergency and urgent notices appear first."
    />

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
        <!-- Search & Category Filters -->
        <x-commons.search-filter
            searchId="advisorySearch"
            searchName="search"
            placeholder="Search advisories by keyword, topic, or affected area"
            :countBadge="count($advisories) . ' ' . (count($advisories) === 1 ? 'advisory' : 'advisories')"
            countId="advisoryCountBadge"
            filterGroupId="advisoryCategoryFilters"
            :categories="[
                ['label' => 'All', 'category' => 'all', 'active' => true],
                ['label' => 'Emergency', 'category' => 'emergency'],
                ['label' => 'Security', 'category' => 'security'],
                ['label' => 'Maintenance', 'category' => 'maintenance'],
                ['label' => 'Community Event', 'category' => 'events'],
                ['label' => 'General Announcement', 'category' => 'general'],
            ]"
        />

        <!-- Advisories List -->
        <div class="flex flex-col gap-5 mb-14" id="advisoriesList">
            @forelse($advisories as $advisory)
                <x-commons.advisory-card
                    :title="$advisory->title"
                    :ref="$advisory->reference_code"
                    :category="$advisory->category_label"
                    :categoryType="$advisory->category_type"
                    :isPinned="$advisory->is_pinned"
                    :isUrgent="$advisory->is_urgent"
                    :date="$advisory->formatted_date"
                    :office="$advisory->issuing_office"
                    :affected="$advisory->affected_areas"
                    :schedule="$advisory->schedule_details"
                    :summary="$advisory->summary"
                    :content="$advisory->content"
                    :advisoryId="$advisory->id"
                />
            @empty
                <div class="text-center py-16 px-4 bg-white border border-slate-200 rounded-2xl">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <x-ui.icon name="bell-off" :size="24" />
                    </div>
                    <h4 class="font-serif text-lg font-bold text-slate-800 mb-1">No community advisories posted</h4>
                    <p class="text-sm text-slate-500 max-w-sm mx-auto">There are currently no active advisories or announcements to display.</p>
                </div>
            @endforelse
        </div>

        <!-- No Results Found State (Client Filter) -->
        <div id="noAdvisoriesFound" class="hidden text-center py-16 px-4 bg-white border border-slate-200 rounded-2xl">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <x-ui.icon name="search" :size="24" />
            </div>
            <h4 class="font-serif text-lg font-bold text-slate-800 mb-1">No advisories match your search</h4>
            <p class="text-sm text-slate-500 max-w-sm mx-auto">Try adjusting your keywords or switching to "All" categories to see other notices.</p>
        </div>

        <!-- Full Announcement Modal Component -->
        <x-public.advisories.view-advisory-modal />
    </div>
</div>
