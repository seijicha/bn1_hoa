<header class="sticky top-0 z-20 flex min-h-16 shrink-0 items-center justify-between gap-3 border-b border-primary-hover bg-primary px-4 text-white sm:px-6 lg:px-8" data-admin-topbar>
    <div class="flex min-w-0 items-center gap-3">
        <x-ui.button variant="ghost" icon="menu" class="lg:hidden border border-white/20 bg-white/10 text-white hover:bg-white/20 hover:text-white active:bg-white/25 focus-visible:outline-white" data-toggle="sidebar" aria-label="Open navigation"
            aria-controls="admin-sidebar" x-bind:aria-expanded="sidebarOpen" x-on:click="openSidebar($event)" />
        <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 text-sm">
            <span class="hidden shrink-0 text-emerald-100/85 sm:inline">Admin Console</span>
            <x-ui.icon name="chevron-right" :size="14" class="hidden text-emerald-200/70 sm:inline" />
            <span class="truncate font-semibold text-white" aria-current="page">@yield('page_title', 'Dashboard')</span>
        </nav>
    </div>
    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
        <time x-data="layoutClock" x-bind:datetime="iso" class="hidden items-center gap-2 text-xs text-emerald-50 xl:flex" data-live-clock="Asia/Manila">
            <x-ui.icon name="calendar" :size="15" class="text-emerald-200" />
            <span x-text="date" data-clock-date>{{ now('Asia/Manila')->format('M j, Y') }}</span>
            <span class="text-emerald-200/60" aria-hidden="true">/</span>
            <span x-text="time" class="tabular-nums" data-clock-time>{{ now('Asia/Manila')->format('h:i:s A') }}</span>
            <span class="font-medium text-emerald-100">PHT</span>
        </time>
        <livewire:admin.notification-bell />
        <x-commons.account-menu logoutRoute="admin.logout" :onDark="true" />
    </div>
</header>
