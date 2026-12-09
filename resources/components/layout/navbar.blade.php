<header class="sticky top-0 z-20 flex min-h-16 shrink-0 items-center justify-between gap-3 border-b border-primary-hover bg-primary px-4 text-white sm:px-6 lg:px-8" data-portal-topbar>
    <div class="flex min-w-0 items-center gap-3">
        <x-ui.button variant="ghost" icon="menu" class="lg:hidden border border-white/20 bg-white/10 text-white hover:bg-white/20 hover:text-white active:bg-white/25 focus-visible:outline-white" data-toggle="sidebar" aria-label="Open navigation"
            aria-controls="portal-sidebar" x-bind:aria-expanded="sidebarOpen" x-on:click="openSidebar($event)" />
        <span class="truncate text-sm font-semibold text-white">@yield('page_title', 'Resident portal')</span>
    </div>
    @auth
        <x-commons.account-menu logoutRoute="logout" :onDark="true" />
    @else
        <x-ui.button :href="route('login')" variant="accent" class="text-white" size="sm" icon="user">Resident Login</x-ui.button>
    @endauth
</header>
