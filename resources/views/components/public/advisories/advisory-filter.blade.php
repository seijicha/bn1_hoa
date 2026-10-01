<div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 mb-10 sm:mb-12 shadow-sm">
    <!-- Search Bar Row -->
    <div class="w-full mb-5">
        <x-ui.input
            name="search"
            id="advisorySearch"
            type="text"
            icon="search"
            placeholder="Search advisories by keyword, topic, or affected area"
            suffixText="8 advisories"
            suffixId="advisoryCountBadge"
            wrapperClass="m-0"
        />
    </div>

    <!-- Category Filter Pills -->
    <div class="flex flex-wrap gap-2.5 items-center" id="advisoryCategoryFilters">
        <x-ui.filter-pill label="All" category="all" :active="true" />
        <x-ui.filter-pill label="Emergency" category="emergency" />
        <x-ui.filter-pill label="Security" category="security" />
        <x-ui.filter-pill label="Maintenance" category="maintenance" />
        <x-ui.filter-pill label="Community Event" category="events" />
        <x-ui.filter-pill label="General Announcement" category="general" />
    </div>
</div>
