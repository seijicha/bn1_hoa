<div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 hidden" data-sidebar-overlay></div>

<aside class="w-64 bg-white text-slate-800 flex flex-col shrink-0 h-screen sticky top-0 left-0 z-50 transition-transform duration-200 fixed lg:sticky -translate-x-full lg:translate-x-0 border-r border-slate-200 shadow-sm" data-sidebar>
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

        <!-- Finance -->
        <x-ui.dropdown
            variant="nav"
            title="Finance"
            icon="banknote"
            :defaultOpen="true"
            :items="[
                ['label' => 'Counter Cashier', 'href' => '#'],
                ['label' => 'Official Receipts (OR)', 'href' => '#'],
                ['label' => 'Dues & Arrears Ledger', 'href' => '#'],
                ['label' => 'Collection Reports', 'href' => '#'],
            ]"
        />

        <!-- Residents -->
        <x-ui.dropdown
            variant="nav"
            title="Residents"
            icon="users"
            :defaultOpen="true"
            :items="[
                ['label' => 'Homeowners & Tenants', 'href' => '#'],
                ['label' => 'Account Verifications', 'href' => '#'],
                ['label' => 'Households & Blocks', 'href' => '#'],
            ]"
        />

        <!-- Facilities -->
        <x-ui.dropdown
            variant="nav"
            title="Facilities"
            icon="building-2"
            :defaultOpen="false"
            :items="[
                ['label' => 'Reservation Calendar', 'href' => '#'],
                ['label' => 'Covered Court', 'href' => '#'],
                ['label' => 'Multi-Purpose Hall & Park', 'href' => '#'],
            ]"
        />

        <!-- Security -->
        <x-ui.dropdown
            variant="nav"
            title="Security"
            icon="shield"
            :defaultOpen="false"
            :items="[
                ['label' => 'Visitor Gate Passes', 'href' => '#'],
                ['label' => 'Incident Blotter & Complaints', 'href' => '#'],
            ]"
        />

        <!-- Maintenance -->
        <x-ui.dropdown
            variant="nav"
            title="Maintenance"
            icon="wrench"
            :defaultOpen="false"
            :items="[
                ['label' => 'Service Tickets', 'href' => '#'],
                ['label' => 'HOA Asset Inventory', 'href' => '#'],
            ]"
        />

        <!-- Governance -->
        <x-ui.dropdown
            variant="nav"
            title="Governance"
            icon="megaphone"
            :defaultOpen="false"
            :items="[
                ['label' => 'Public Advisories', 'href' => '#'],
                ['label' => 'Board Resolutions', 'href' => '#'],
            ]"
        />

        <!-- Administration -->
        <x-ui.dropdown
            variant="nav"
            title="Administration"
            icon="settings"
            :active="request()->routeIs('admin.users.*')"
            :defaultOpen="request()->routeIs('admin.users.*')"
            :items="[
                ['label' => 'User Management', 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')],
                ['label' => 'Roles & Permissions Matrix', 'href' => '#'],
                ['label' => 'System Audit Trail', 'href' => '#'],
            ]"
        />
    </div>
</aside>

