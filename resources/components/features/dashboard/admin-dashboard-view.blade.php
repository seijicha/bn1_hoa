<div class="space-y-5" data-admin-dashboard>
    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight m-0">
                Dashboard
            </h1>
            <p class="text-xs text-slate-500 m-0 mt-0.5">
                Bagong Nayon 1 &bull; {{ now('Asia/Manila')->format('l, M j, Y') }}
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <x-ui.button variant="primary" size="sm" icon="receipt">
                Record Payment
            </x-ui.button>
            <x-ui.button variant="subtle" size="sm" icon="megaphone">
                Post Advisory
            </x-ui.button>
        </div>
    </div>

    <!-- 1. KPI Metric Summary Cards (Prop-Fed via Component) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        <!-- Today's Cash Collections -->
        <x-ui.stat-card
            title="Today's Collections"
            value="₱18,500.00"
            icon="banknote"
            variant="emerald"
            trend="12 receipts"
            trendIcon="arrow-up-right"
            trendVariant="success"
        />

        <!-- Monthly Dues Target -->
        <x-ui.stat-card
            title="Monthly Dues"
            value="82.4%"
            icon="pie-chart"
            variant="primary"
            :progress="82.4"
            progressLabel="₱164,800 / ₱200,000"
        />

        <!-- Active Amenity Reservations -->
        <x-ui.stat-card
            title="Reservations"
            value="6 Active"
            icon="calendar"
            variant="amber"
            trend="2 pending"
            trendVariant="warning"
        />

        <!-- Expected Visitors Today -->
        <x-ui.stat-card
            title="Gate Passes"
            value="14 Expected"
            icon="car"
            variant="blue"
            trend="4 pending"
            trendVariant="neutral"
        />
    </div>

    <!-- 2. Main Two-Column Work Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Left 2-Columns: Dues Cashiering, Amenities & Gate Passes -->
        <div class="lg:col-span-2 space-y-5">
            
            <!-- In-Person Dues & Recent Cashier Receipts -->
            <x-ui.card
                title="Recent Payments"
                subtitle="Official receipts issued at cashier"
                bodyClass="p-0 overflow-x-auto"
            >
                <x-slot:headerAction>
                    <x-ui.button variant="subtle" size="sm" icon="file-text">
                        View All
                    </x-ui.button>
                </x-slot:headerAction>

                <x-ui.table :headers="['OR #', 'Resident', 'Address', 'Period', 'Amount', 'Status', 'Action']">
                    <tr>
                        <td class="px-3.5 py-2.5 font-mono font-bold text-slate-900 text-xs">OR-2026-0842</td>
                        <td class="px-3.5 py-2.5 font-medium text-slate-900 text-xs">
                            Juan Dela Cruz
                            <span class="block text-xs text-slate-500 font-normal">Homeowner</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-600 text-xs">Blk 12 Lot 4, Narra St.</td>
                        <td class="px-3.5 py-2.5 text-slate-700 font-medium text-xs">October 2026</td>
                        <td class="px-3.5 py-2.5 font-bold text-slate-900 text-xs">₱500.00</td>
                        <td class="px-3.5 py-2.5 text-xs font-semibold text-emerald-700">Paid</td>
                        <td class="px-3.5 py-2.5 text-center">
                            <x-ui.tooltip text="Print OR">
                                <x-ui.button variant="subtle" size="sm" icon="printer" aria-label="Print OR" />
                            </x-ui.tooltip>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 font-mono font-bold text-slate-900 text-xs">OR-2026-0841</td>
                        <td class="px-3.5 py-2.5 font-medium text-slate-900 text-xs">
                            Maria Santos
                            <span class="block text-xs text-slate-500 font-normal">Tenant</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-600 text-xs">Blk 4 Lot 19, Molave St.</td>
                        <td class="px-3.5 py-2.5 text-slate-700 font-medium text-xs">Sep - Oct 2026</td>
                        <td class="px-3.5 py-2.5 font-bold text-slate-900 text-xs">₱1,000.00</td>
                        <td class="px-3.5 py-2.5 text-xs font-semibold text-emerald-700">Paid</td>
                        <td class="px-3.5 py-2.5 text-center">
                            <x-ui.tooltip text="Print OR">
                                <x-ui.button variant="subtle" size="sm" icon="printer" aria-label="Print OR" />
                            </x-ui.tooltip>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 font-mono font-bold text-slate-900 text-xs">OR-2026-0840</td>
                        <td class="px-3.5 py-2.5 font-medium text-slate-900 text-xs">
                            Eduardo Ramos
                            <span class="block text-xs text-slate-500 font-normal">Homeowner</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-600 text-xs">Blk 8 Lot 2, Ipil-Ipil St.</td>
                        <td class="px-3.5 py-2.5 text-slate-700 font-medium text-xs">Annual Dues 2026</td>
                        <td class="px-3.5 py-2.5 font-bold text-slate-900 text-xs">₱6,000.00</td>
                        <td class="px-3.5 py-2.5 text-xs font-semibold text-emerald-700">Paid</td>
                        <td class="px-3.5 py-2.5 text-center">
                            <x-ui.tooltip text="Print OR">
                                <x-ui.button variant="subtle" size="sm" icon="printer" aria-label="Print OR" />
                            </x-ui.tooltip>
                        </td>
                    </tr>
                </x-ui.table>
            </x-ui.card>

            <!-- Facility & Amenity Reservations -->
            <x-ui.card
                title="Facility Reservations"
                subtitle="Court and hall booking schedule"
                bodyClass="p-0 overflow-x-auto"
            >
                <x-slot:headerAction>
                    <x-ui.button variant="subtle" size="sm" icon="calendar-days">
                        Calendar
                    </x-ui.button>
                </x-slot:headerAction>

                <x-ui.table :headers="['Facility', 'Reserved By', 'Schedule', 'Payment', 'Action']">
                    <tr>
                        <td class="px-3.5 py-2.5 font-medium text-slate-900 text-xs">
                            Multi-Purpose Hall
                            <span class="block text-xs text-slate-500 font-normal">Birthday</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-700 text-xs font-medium">
                            Elena Gomez
                            <span class="block text-xs text-slate-500 font-normal">Blk 3 Lot 11</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-600 text-xs">Saturday, Oct 10 &bull; 2:00 PM - 7:00 PM</td>
                        <td class="px-3.5 py-2.5 text-xs text-amber-800 font-medium">
                            Deposit: ₱2,500.00 (Pending)
                        </td>
                        <td class="px-3.5 py-2.5 text-center">
                            <x-ui.tooltip text="Confirm Payment">
                                <x-ui.button variant="primary" size="sm" icon="check" aria-label="Confirm Payment" />
                            </x-ui.tooltip>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 font-medium text-slate-900 text-xs">
                            Covered Court
                            <span class="block text-xs text-slate-500 font-normal">Youth League</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-700 text-xs font-medium">
                            Mark Bautista
                            <span class="block text-xs text-slate-500 font-normal">Blk 7 Lot 8</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-600 text-xs">Today &bull; 6:00 PM - 8:00 PM</td>
                        <td class="px-3.5 py-2.5 text-xs text-emerald-700 font-medium">Free</td>
                        <td class="px-3.5 py-2.5 text-center">
                            <x-ui.tooltip text="View Booking">
                                <x-ui.button variant="subtle" size="sm" icon="eye" aria-label="View Details" />
                            </x-ui.tooltip>
                        </td>
                    </tr>
                </x-ui.table>
            </x-ui.card>

            <!-- Visitor & Guest Gate Pass Clearance Queue -->
            <x-ui.card
                title="Gate Passes"
                subtitle="Visitor and entry queue"
                bodyClass="p-0 overflow-x-auto"
            >
                <x-ui.table :headers="['Visitor', 'Destination', 'Time', 'Status / Action']">
                    <tr>
                        <td class="px-3.5 py-2.5 font-medium text-slate-900 text-xs">
                            Reynaldo Mendoza
                            <span class="block text-xs text-slate-500 font-normal">Visitor</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-700 text-xs">
                            Dela Cruz Family
                            <span class="block text-xs text-slate-500 font-normal">Blk 12 Lot 4</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-600 text-xs">Today, 3:30 PM</td>
                        <td class="px-3.5 py-2.5 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <x-ui.tooltip text="Approve Entry">
                                    <x-ui.button variant="primary" size="sm" icon="check" aria-label="Approve Pass" />
                                </x-ui.tooltip>
                                <x-ui.tooltip text="Deny Entry">
                                    <x-ui.button variant="subtle" size="sm" icon="x" aria-label="Deny Pass" />
                                </x-ui.tooltip>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 font-medium text-slate-900 text-xs">
                            Lalamove Delivery
                            <span class="block text-xs text-slate-500 font-normal">Plate: NDX 5421</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-700 text-xs">
                            Roberto Santos
                            <span class="block text-xs text-slate-500 font-normal">Blk 2 Lot 15</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-slate-600 text-xs">Today, 4:00 PM</td>
                        <td class="px-3.5 py-2.5 text-center text-xs font-semibold text-emerald-700">
                            Pre-Approved
                        </td>
                    </tr>
                </x-ui.table>
            </x-ui.card>
        </div>

        <!-- Right 1-Column: Account Verification, Active Advisories & Quick Maintenance -->
        <div class="space-y-5">
            <!-- Pending Resident Account Approvals -->
            <x-ui.card
                title="Verifications"
                subtitle="Pending resident registrations"
                bodyClass="p-0 overflow-x-auto"
            >
                <x-ui.table :headers="['Applicant', 'Action']">
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-slate-900 block">Antonio Villanueva</span>
                            <span class="text-slate-500 block">Blk 9 Lot 14 &bull; Homeowner</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-center">
                            <x-ui.tooltip text="Verify">
                                <x-ui.button variant="primary" size="sm" icon="user-check" aria-label="Verify Account" />
                            </x-ui.tooltip>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-slate-900 block">Christine Alcantara</span>
                            <span class="text-slate-500 block">Blk 1 Lot 6 &bull; Tenant</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-center">
                            <x-ui.tooltip text="Review Lease">
                                <x-ui.button variant="subtle" size="sm" icon="file-search" aria-label="Review Lease" />
                            </x-ui.tooltip>
                        </td>
                    </tr>
                </x-ui.table>
            </x-ui.card>

            <!-- Active Public Advisories -->
            <x-ui.card
                title="Advisories"
                subtitle="Active public announcements"
                bodyClass="p-0 overflow-x-auto"
            >
                <x-ui.table :headers="['Title', 'Date']">
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-slate-900 block">Scheduled Water Interruption</span>
                            <span class="text-slate-500 block">Phase 2 Maintenance</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-xs text-slate-500 font-mono whitespace-nowrap">Oct 5</td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-slate-900 block">Annual General Assembly</span>
                            <span class="text-slate-500 block">Multi-Purpose Hall</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-xs text-slate-500 font-mono whitespace-nowrap">Oct 1</td>
                    </tr>
                </x-ui.table>
            </x-ui.card>

            <!-- Maintenance & Blotter Quick Summary -->
            <x-ui.card
                title="Service Tickets"
                subtitle="Maintenance requests and issues"
                bodyClass="p-0 overflow-x-auto"
            >
                <x-ui.table :headers="['Issue', 'Status']">
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs text-slate-800 font-medium">Streetlight (Narra St.)</td>
                        <td class="px-3.5 py-2.5 text-xs text-amber-700 font-semibold">Open</td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs text-slate-800 font-medium">Garbage Collection</td>
                        <td class="px-3.5 py-2.5 text-xs text-emerald-700 font-semibold">Resolved</td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs text-slate-800 font-medium">Drainage (Phase 1)</td>
                        <td class="px-3.5 py-2.5 text-xs text-blue-700 font-semibold">Scheduled</td>
                    </tr>
                </x-ui.table>
            </x-ui.card>
        </div>
    </div>

    <!-- 3. Recent Administrative Activity & Audit Log (Restricted to Admins Only) -->
    @if(auth()->user()?->role === \App\Models\User::ROLE_ADMIN)
        <div class="pt-2" data-admin-audit-section>
            <x-ui.card
                title="Audit Trail"
                subtitle="Recent system administrative logs"
                bodyClass="p-0 overflow-x-auto"
            >
                <x-ui.table :headers="['Timestamp', 'Actor', 'Activity', 'Module', 'IP Address', 'Status']">
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs text-slate-500 whitespace-nowrap">{{ now('Asia/Manila')->format('M d, Y &bull; h:i A') }}</td>
                        <td class="px-3.5 py-2.5 text-xs font-semibold text-slate-900">
                            {{ auth()->user()?->name ?? 'Administrator' }}
                            <span class="block text-xs font-normal text-slate-500">Admin</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-xs text-slate-800">
                            Recorded dues payment <strong class="font-semibold text-slate-900">₱500.00</strong> (OR-2026-0842)
                        </td>
                        <td class="px-3.5 py-2.5 text-xs font-mono text-slate-600">Finance</td>
                        <td class="px-3.5 py-2.5 text-xs font-mono text-slate-500">192.168.1.45</td>
                        <td class="px-3.5 py-2.5 text-xs font-semibold text-emerald-700">Success</td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 text-xs text-slate-500 whitespace-nowrap">{{ now('Asia/Manila')->subMinutes(34)->format('M d, Y &bull; h:i A') }}</td>
                        <td class="px-3.5 py-2.5 text-xs font-semibold text-slate-900">
                            Maria Santos
                            <span class="block text-xs font-normal text-slate-500">HOA Staff</span>
                        </td>
                        <td class="px-3.5 py-2.5 text-xs text-slate-800">
                            Verified resident <strong class="font-semibold text-slate-900">Elena Gomez</strong> (Blk 3 Lot 11)
                        </td>
                        <td class="px-3.5 py-2.5 text-xs font-mono text-slate-600">Residents</td>
                        <td class="px-3.5 py-2.5 text-xs font-mono text-slate-500">192.168.1.12</td>
                        <td class="px-3.5 py-2.5 text-xs font-semibold text-emerald-700">Verified</td>
                    </tr>
                </x-ui.table>
            </x-ui.card>
        </div>
    @endif
</div>
