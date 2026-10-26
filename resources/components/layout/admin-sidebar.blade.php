@php
    $user = auth()->user();

    $financeItems = array_values(array_filter([
        $user?->hasPermissionTo('finance.cashier') ? ['label' => 'Counter Cashier', 'href' => '#', 'disabled' => true] : null,
        $user?->hasPermissionTo('finance.receipts') ? ['label' => 'Official Receipts (OR)', 'href' => '#', 'disabled' => true] : null,
        $user?->hasPermissionTo('finance.ledger') ? ['label' => 'Dues & Arrears Ledger', 'href' => '#', 'disabled' => true] : null,
        $user?->hasPermissionTo('finance.reports') ? ['label' => 'Collection Reports', 'href' => '#', 'disabled' => true] : null,
    ]));

    $residentItems = array_values(array_filter([
        $user?->hasPermissionTo('residents.directory') ? ['label' => 'Homeowners & Tenants', 'href' => route('admin.residents.index'), 'active' => request()->routeIs('admin.residents.*')] : null,
        $user?->hasPermissionTo('residents.verifications') ? ['label' => 'Account Verifications', 'href' => route('admin.verifications.index'), 'active' => request()->routeIs('admin.verifications.*')] : null,
    ]));

    $facilityItems = array_values(array_filter([
        $user?->hasPermissionTo('facilities.calendar') ? ['label' => 'Reservation Calendar', 'href' => '#', 'disabled' => true] : null,
        $user?->hasPermissionTo('facilities.court') ? ['label' => 'Covered Court', 'href' => '#', 'disabled' => true] : null,
        $user?->hasPermissionTo('facilities.hall_park') ? ['label' => 'Multi-Purpose Hall & Park', 'href' => '#', 'disabled' => true] : null,
    ]));


    $governanceItems = array_values(array_filter([
        $user?->hasPermissionTo('governance.advisories') ? ['label' => 'Public Advisories', 'href' => route('admin.advisories.index'), 'active' => request()->routeIs('admin.advisories.*')] : null,
    ]));

    $adminItems = array_values(array_filter([
        $user?->hasPermissionTo('administration.users') ? ['label' => 'User Management', 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')] : null,
        $user?->hasPermissionTo('administration.roles') ? ['label' => 'Roles & Permissions Matrix', 'href' => route('admin.roles.index'), 'active' => request()->routeIs('admin.roles.*')] : null,
        $user?->hasPermissionTo('administration.audit') ? ['label' => 'System Audit Trail', 'href' => route('admin.audit.index'), 'active' => request()->routeIs('admin.audit.*')] : null,
    ]));
    $isFinanceActive = collect($financeItems)->contains(fn($item) => !empty($item['active']));
    $isResidentActive = collect($residentItems)->contains(fn($item) => !empty($item['active']));
    $isFacilityActive = collect($facilityItems)->contains(fn($item) => !empty($item['active']));
    $isGovernanceActive = collect($governanceItems)->contains(fn($item) => !empty($item['active']));
    $isAdminActive = request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') || request()->routeIs('admin.audit.*') || collect($adminItems)->contains(fn($item) => !empty($item['active']));

@endphp

<div x-cloak x-show="sidebarOpen && !desktop" x-on:click="closeSidebar()" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" data-sidebar-overlay aria-hidden="true"></div>

<aside x-cloak x-ref="sidebar" x-bind:class="desktop || sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    x-bind:inert="!desktop && !sidebarOpen" x-bind:aria-hidden="!desktop && !sidebarOpen"
    x-trap.noscroll.noreturn="sidebarOpen && !desktop" id="admin-sidebar" aria-label="Administration navigation"
    class="fixed inset-y-0 left-0 z-50 flex h-dvh w-72 max-w-full shrink-0 flex-col border-r border-slate-200 bg-white text-slate-800 transition-transform duration-200 motion-reduce:transition-none lg:sticky lg:top-0 lg:z-30" data-sidebar>
    <!-- Brand Header -->
    <div class="min-h-16 flex items-center px-4 border-b border-slate-100 bg-slate-50/50 gap-3 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 no-underline group min-w-0" title="Barangay Bagong Nayon 1 Homeowners Association">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo" class="h-10 w-auto object-contain shrink-0 transition duration-150">
            <div class="flex flex-col min-w-0">
                <span class="font-serif font-bold text-sm text-primary leading-tight tracking-tight group-hover:text-primary-hover transition duration-150 truncate">
                    Bagong Nayon 1
                </span>
                <span class="font-sans text-xs text-slate-500 font-medium leading-tight mt-0.5 truncate">
                    Homeowners Association
                </span>
            </div>
        </a>
        <x-ui.button variant="outline" size="sm" icon="x" class="ml-auto lg:hidden" aria-label="Close navigation" data-sidebar-close x-on:click="closeSidebar()" />
    </div>

    <!-- Navigation Scrollable Area -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5" aria-label="Admin modules">
        <!-- Dashboard -->
        <x-ui.nav-link
            href="{{ route('admin.dashboard') }}"
            icon="layout-dashboard"
            label="Dashboard"
            :active="request()->routeIs('admin.dashboard')"
        />

        <!-- Finance (RBAC Controlled) -->
        @if(count($financeItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Finance"
                icon="banknote"
                :active="$isFinanceActive"
                :defaultOpen="true"
                :items="$financeItems"
            />
        @endif

        <!-- Residents (RBAC Controlled) -->
        @if(count($residentItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Residents"
                icon="users"
                :active="$isResidentActive"
                :defaultOpen="true"
                :items="$residentItems"
            />
        @endif

        <!-- Facilities (RBAC Controlled) -->
        @if(count($facilityItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Facilities"
                icon="building-2"
                :active="$isFacilityActive"
                :defaultOpen="false"
                :items="$facilityItems"
            />
        @endif



        <!-- Governance (RBAC Controlled) -->
        @if(count($governanceItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Governance"
                icon="megaphone"
                :active="$isGovernanceActive"
                :defaultOpen="false"
                :items="$governanceItems"
            />
        @endif

        <!-- Administration (RBAC Controlled) -->
        @if(count($adminItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Administration"
                icon="settings"
                :active="$isAdminActive"
                :defaultOpen="true"
                :items="$adminItems"
            />
        @endif
    </nav>
</aside>
