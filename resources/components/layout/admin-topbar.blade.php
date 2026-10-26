<header class="sticky top-0 z-20 flex min-h-16 shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8" data-admin-topbar>
    <div class="flex min-w-0 items-center gap-3">
        <x-ui.button variant="outline" icon="menu" class="lg:hidden" data-toggle="sidebar" aria-label="Open navigation"
            aria-controls="admin-sidebar" x-bind:aria-expanded="sidebarOpen" x-on:click="openSidebar($event)" />
        <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 text-sm">
            <span class="hidden shrink-0 text-slate-500 sm:inline">Admin Console</span>
            <x-ui.icon name="chevron-right" :size="14" class="hidden text-slate-400 sm:inline" />
            <span class="truncate font-semibold text-slate-900" aria-current="page">@yield('page_title', 'Dashboard')</span>
        </nav>
    </div>
    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
        <time x-data="layoutClock" x-bind:datetime="iso" class="hidden items-center gap-2 text-xs text-slate-600 xl:flex" data-live-clock="Asia/Manila">
            <x-ui.icon name="calendar" :size="15" />
            <span x-text="date" data-clock-date>{{ now('Asia/Manila')->format('M j, Y') }}</span>
            <span class="text-slate-300" aria-hidden="true">/</span>
            <span x-text="time" class="tabular-nums" data-clock-time>{{ now('Asia/Manila')->format('h:i:s A') }}</span>
            <span class="font-medium text-slate-500">PHT</span>
        </time>
        <x-ui.button variant="outline" icon="bell" disabled aria-label="Notifications unavailable" title="Notifications are not available yet" />
        <x-commons.account-menu logoutRoute="admin.logout" />
    </div>
</header>
