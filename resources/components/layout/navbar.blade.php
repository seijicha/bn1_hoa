<header class="sticky top-0 z-20 flex min-h-16 shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8" data-portal-topbar>
    <div class="flex min-w-0 items-center gap-3">
        <x-ui.button variant="outline" icon="menu" class="lg:hidden" data-toggle="sidebar" aria-label="Open navigation"
            aria-controls="portal-sidebar" x-bind:aria-expanded="sidebarOpen" x-on:click="openSidebar($event)" />
        <span class="truncate text-sm font-semibold text-slate-900">@yield('page_title', 'Resident portal')</span>
    </div>
    @auth
        <x-commons.account-menu logoutRoute="logout" />
    @else
        <x-ui.button :href="route('login')" variant="primary" size="sm" icon="user">Resident Login</x-ui.button>
    @endauth
</header>
