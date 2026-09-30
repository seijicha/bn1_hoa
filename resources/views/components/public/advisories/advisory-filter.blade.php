<div class="bg-white border border-slate-200 rounded-xl p-5 mb-8 shadow-sm">
    <!-- Search Bar Row -->
    <div class="w-full">
        <div class="flex items-center bg-white border border-slate-200 rounded-lg px-4 py-2.5 gap-3 transition focus-within:border-primary focus-within:ring-2 focus-within:ring-primary">
            <x-ui.icon name="search" :size="18" class="text-slate-400 shrink-0" />
            <input type="text" id="advisorySearch" class="border-none bg-transparent outline-none w-full text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-0" placeholder="Search advisories by keyword, topic, or affected area">
            <span class="text-sm text-slate-500 whitespace-nowrap shrink-0 font-medium" id="advisoryCountBadge">8 advisories</span>
        </div>
    </div>

    <!-- Category Filter Pills -->
    <div class="flex flex-wrap gap-2.5 mt-4 items-center" id="advisoryCategoryFilters">
        <x-ui.filter-pill label="All" category="all" :active="true" />
        <x-ui.filter-pill label="Emergency" category="emergency" />
        <x-ui.filter-pill label="Security" category="security" />
        <x-ui.filter-pill label="Maintenance" category="maintenance" />
        <x-ui.filter-pill label="Community Event" category="events" />
        <x-ui.filter-pill label="General Announcement" category="general" />
    </div>
</div>
