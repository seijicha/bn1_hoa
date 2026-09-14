<div class="card p-4 mb-6">
    <div class="d-flex items-center justify-between flex-wrap gap-4">
        <!-- Search Input -->
        <div class="flex-1" style="min-width: 260px;">
            <div class="search-input-wrapper position-relative">
                <input type="text" id="advisorySearch" class="form-control" placeholder="Search notices by keyword, topic, or venue...">
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div class="category-filters d-flex flex-wrap gap-2" id="advisoryCategoryFilters">
            <button type="button" class="btn btn-sm btn-filter active" data-category="all">All Advisories</button>
            <button type="button" class="btn btn-sm btn-filter" data-category="general">General Assembly</button>
            <button type="button" class="btn btn-sm btn-filter" data-category="maintenance">Maintenance</button>
            <button type="button" class="btn btn-sm btn-filter" data-category="security">Security</button>
            <button type="button" class="btn btn-sm btn-filter" data-category="events">Events</button>
            <button type="button" class="btn btn-sm btn-filter" data-category="emergency">Emergency / Health</button>
        </div>
    </div>
</div>
