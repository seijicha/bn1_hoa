@php
    $user = auth()->user();

    $financeItems = array_values(array_filter([
        $user?->hasPermissionTo('finance.cashier') ? ['label' => 'Counter Cashier', 'href' => '#'] : null,
        $user?->hasPermissionTo('finance.receipts') ? ['label' => 'Official Receipts (OR)', 'href' => '#'] : null,
        $user?->hasPermissionTo('finance.ledger') ? ['label' => 'Dues & Arrears Ledger', 'href' => '#'] : null,
        $user?->hasPermissionTo('finance.reports') ? ['label' => 'Collection Reports', 'href' => '#'] : null,
    ]));

    $residentItems = array_values(array_filter([
        $user?->hasPermissionTo('residents.directory') ? ['label' => 'Homeowners & Tenants', 'href' => route('admin.residents.index'), 'active' => request()->routeIs('admin.residents.*')] : null,
        $user?->hasPermissionTo('residents.verifications') ? ['label' => 'Account Verifications', 'href' => '#'] : null,
        $user?->hasPermissionTo('residents.households') ? ['label' => 'Households & Blocks', 'href' => '#'] : null,
    ]));

    $facilityItems = array_values(array_filter([
        $user?->hasPermissionTo('facilities.calendar') ? ['label' => 'Reservation Calendar', 'href' => '#'] : null,
        $user?->hasPermissionTo('facilities.court') ? ['label' => 'Covered Court', 'href' => '#'] : null,
        $user?->hasPermissionTo('facilities.hall_park') ? ['label' => 'Multi-Purpose Hall & Park', 'href' => '#'] : null,
    ]));

    $securityItems = array_values(array_filter([
        $user?->hasPermissionTo('security.gate_passes') ? ['label' => 'Visitor Gate Passes', 'href' => '#'] : null,
        $user?->hasPermissionTo('security.blotter') ? ['label' => 'Incident Blotter & Complaints', 'href' => '#'] : null,
    ]));

    $maintenanceItems = array_values(array_filter([
        $user?->hasPermissionTo('maintenance.tickets') ? ['label' => 'Service Tickets', 'href' => '#'] : null,
        $user?->hasPermissionTo('maintenance.assets') ? ['label' => 'HOA Asset Inventory', 'href' => '#'] : null,
    ]));

    $governanceItems = array_values(array_filter([
        $user?->hasPermissionTo('governance.advisories') ? ['label' => 'Public Advisories', 'href' => '#'] : null,
        $user?->hasPermissionTo('governance.resolutions') ? ['label' => 'Board Resolutions', 'href' => '#'] : null,
    ]));

    $adminItems = array_values(array_filter([
        $user?->hasPermissionTo('administration.users') ? ['label' => 'User Management', 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')] : null,
        $user?->hasPermissionTo('administration.roles') ? ['label' => 'Roles & Permissions Matrix', 'href' => route('admin.roles.index'), 'active' => request()->routeIs('admin.roles.*')] : null,
        $user?->hasPermissionTo('administration.audit') ? ['label' => 'System Audit Trail', 'href' => route('admin.audit.index'), 'active' => request()->routeIs('admin.audit.*')] : null,
    ]));
    $isFinanceActive = collect($financeItems)->contains(fn($item) => !empty($item['active']));
    $isResidentActive = collect($residentItems)->contains(fn($item) => !empty($item['active']));
    $isFacilityActive = collect($facilityItems)->contains(fn($item) => !empty($item['active']));
    $isSecurityActive = collect($securityItems)->contains(fn($item) => !empty($item['active']));
    $isMaintenanceActive = collect($maintenanceItems)->contains(fn($item) => !empty($item['active']));
    $isGovernanceActive = collect($governanceItems)->contains(fn($item) => !empty($item['active']));
    $isAdminActive = request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') || request()->routeIs('admin.audit.*') || collect($adminItems)->contains(fn($item) => !empty($item['active']));

    $sidebarCookieRaw = request()->cookie('bn1_hoa_sidebar_state');
    $sidebarCookie = $sidebarCookieRaw ? (json_decode($sidebarCookieRaw, true) ?: []) : [];

    $isNavOpen = function(string $key, bool $isActive, bool $default = false) use ($sidebarCookie): bool {
        if ($isActive) {
            return true;
        }
        if (array_key_exists($key, $sidebarCookie)) {
            return (bool) $sidebarCookie[$key];
        }
        return $default;
    };
@endphp

<div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden" data-sidebar-overlay></div>

<aside class="fixed inset-y-0 left-0 z-50 flex flex-col w-64 h-screen bg-white text-slate-800 border-r border-slate-200 shadow-sm transition-transform duration-200 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:z-30 shrink-0" data-sidebar>
    <!-- Brand Header -->
    <div class="h-16 flex items-center px-4 border-b border-slate-100 bg-slate-50/50 gap-3 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 no-underline group min-w-0" title="Barangay Bagong Nayon 1 Homeowners Association">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo" class="h-10 w-auto object-contain shrink-0 group-hover:scale-105 transition duration-150">
            <div class="flex flex-col min-w-0">
                <span class="font-serif font-bold text-sm text-primary leading-tight tracking-tight group-hover:text-primary-hover transition duration-150 truncate">
                    Bagong Nayon 1
                </span>
                <span class="font-sans text-xs text-slate-500 font-medium leading-tight mt-0.5 truncate">
                    Homeowners Association
                </span>
            </div>
        </a>
    </div>

    <!-- Navigation Scrollable Area -->
    <div class="flex-1 px-3.5 py-4 overflow-y-auto space-y-1.5">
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
                :defaultOpen="$isNavOpen('finance', $isFinanceActive, true)"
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
                :defaultOpen="$isNavOpen('residents', $isResidentActive, true)"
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
                :defaultOpen="$isNavOpen('facilities', $isFacilityActive, false)"
                :items="$facilityItems"
            />
        @endif

        <!-- Security (RBAC Controlled) -->
        @if(count($securityItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Security"
                icon="shield"
                :active="$isSecurityActive"
                :defaultOpen="$isNavOpen('security', $isSecurityActive, false)"
                :items="$securityItems"
            />
        @endif

        <!-- Maintenance (RBAC Controlled) -->
        @if(count($maintenanceItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Maintenance"
                icon="wrench"
                :active="$isMaintenanceActive"
                :defaultOpen="$isNavOpen('maintenance', $isMaintenanceActive, false)"
                :items="$maintenanceItems"
            />
        @endif

        <!-- Governance (RBAC Controlled) -->
        @if(count($governanceItems) > 0)
            <x-ui.dropdown
                variant="nav"
                title="Governance"
                icon="megaphone"
                :active="$isGovernanceActive"
                :defaultOpen="$isNavOpen('governance', $isGovernanceActive, false)"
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
                :defaultOpen="$isNavOpen('administration', $isAdminActive, true)"
                :items="$adminItems"
            />
        @endif
    </div>
</aside>
