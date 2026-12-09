<div>
    <div class="flex flex-col gap-6">
        <!-- Welcome Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="m-0 font-serif text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    Welcome back, {{ $resident->name }}
                </h1>
                <p class="m-0 mt-1 text-sm text-slate-600">
                    {{ $resident->formattedAddress() }} &middot; {{ $resident->residencyTypeLabel() }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <x-ui.button :href="route('portal.reservations.index')" icon="calendar-plus" size="sm">
                    Book a Facility
                </x-ui.button>
                <x-ui.button :href="route('portal.receipts.index')" variant="outline" icon="receipt" size="sm">
                    View Receipts
                </x-ui.button>
            </div>
        </div>

        <!-- KPI Summary Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-ui.stat-card
                title="Upcoming Reservations"
                :value="(string) $metrics['upcoming_reservations']"
                icon="calendar-check"
                variant="brand"
                :trend="$metrics['pending_reservations'] > 0 ? $metrics['pending_reservations'].' pending review' : 'All caught up'"
            />
            <x-ui.stat-card
                title="Issued Official Receipts"
                :value="(string) $metrics['issued_receipts_count']"
                icon="receipt"
                variant="info"
                trend="Verified HOA receipts"
            />
            <x-ui.stat-card
                title="Total Recorded Payments"
                :value="$metrics['formatted_total_paid']"
                icon="banknote"
                variant="success"
                trend="Issued OR total"
            />
            <x-ui.stat-card
                title="Residency Status"
                :value="$metrics['verification_label']"
                icon="shield-check"
                :variant="$metrics['verification_status'] === 'approved' ? 'success' : ($metrics['verification_status'] === 'rejected' ? 'danger' : 'warning')"
                :trend="$resident->residencyTypeLabel()"
            />
        </div>

        <!-- Main 2-Column Content -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left: Upcoming Reservations + Recent Receipts -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <x-ui.card title="Upcoming Facility Reservations" subtitle="Your active and pending community venue bookings" bodyClass="p-0">
                    <x-slot:headerAction>
                        <x-ui.button :href="route('portal.reservations.index')" variant="subtle" size="sm" icon="arrow-right" icon-position="right">
                            Manage
                        </x-ui.button>
                    </x-slot:headerAction>

                    @if ($upcomingReservations->isEmpty())
                        <div class="p-6 text-center">
                            <p class="m-0 text-sm text-slate-600">You have no upcoming facility reservations yet.</p>
                            <div class="mt-4">
                                <x-ui.button :href="route('portal.reservations.index')" size="sm" icon="calendar-plus">
                                    Request a Reservation
                                </x-ui.button>
                            </div>
                        </div>
                    @else
                        <div class="divide-y divide-slate-200/80">
                            @foreach ($upcomingReservations as $reservation)
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-semibold text-sm text-slate-900">{{ $reservation->event_title }}</span>
                                            <x-ui.badge :variant="$reservation->status_badge_variant">{{ ucfirst($reservation->status) }}</x-ui.badge>
                                        </div>
                                        <p class="m-0 mt-1 text-xs text-slate-600">
                                            {{ $reservation->facility?->name ?? 'Community Facility' }} &middot;
                                            {{ $reservation->reservation_date?->format('M d, Y') }} &middot;
                                            {{ $reservation->formatted_time_range }}
                                        </p>
                                    </div>
                                    <div class="text-left sm:text-right shrink-0">
                                        <div class="font-mono text-xs font-semibold text-slate-700">{{ $reservation->reference_code }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">₱{{ number_format((float) $reservation->total_amount, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-ui.card>

                <x-ui.card title="Recent Official Receipts" subtitle="Latest issued HOA receipts under your account" bodyClass="p-0">
                    <x-slot:headerAction>
                        <x-ui.button :href="route('portal.receipts.index')" variant="subtle" size="sm" icon="arrow-right" icon-position="right">
                            View All
                        </x-ui.button>
                    </x-slot:headerAction>

                    @if ($recentReceipts->isEmpty())
                        <div class="p-6 text-center">
                            <p class="m-0 text-sm text-slate-600">No official receipts have been recorded for your account yet.</p>
                        </div>
                    @else
                        <div class="divide-y divide-slate-200/80">
                            @foreach ($recentReceipts as $receipt)
                                <div class="flex items-center justify-between gap-3 px-5 py-4">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono text-sm font-bold text-slate-900">{{ $receipt->or_number }}</span>
                                            <x-ui.badge :variant="$receipt->status === 'issued' ? 'success' : 'danger'">
                                                {{ ucfirst($receipt->status) }}
                                            </x-ui.badge>
                                        </div>
                                        <p class="m-0 mt-1 text-xs text-slate-600">
                                            {{ $receipt->category_label }} &middot; {{ $receipt->payment_date?->format('M d, Y') }}
                                        </p>
                                    </div>
                                    <span class="font-mono text-sm font-bold text-primary shrink-0">
                                        {{ $receipt->formatted_amount }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-ui.card>

                <x-ui.card title="Recent HOA Replies" subtitle="Responses from the HOA office to your submitted inquiries" bodyClass="p-0">
                    <x-slot:headerAction>
                        <x-ui.button :href="route('portal.inquiries.index')" variant="subtle" size="sm" icon="arrow-right" icon-position="right">
                            View All
                        </x-ui.button>
                    </x-slot:headerAction>

                    @if ($repliedInquiries->isEmpty())
                        <div class="p-6 text-center">
                            <p class="m-0 text-sm text-slate-600">No replied inquiries yet. Questions you submit via the Contact page will show HOA replies here.</p>
                        </div>
                    @else
                        <div class="divide-y divide-slate-200/80">
                            @foreach ($repliedInquiries as $inquiry)
                                <a href="{{ route('portal.inquiries.index') }}" class="block px-5 py-4 no-underline transition-colors hover:bg-slate-50/80">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono text-xs font-bold text-slate-900">{{ $inquiry->reference_code }}</span>
                                            <x-ui.badge variant="neutral" size="sm">{{ $inquiry->topic }}</x-ui.badge>
                                        </div>
                                        <span class="text-xs font-medium text-emerald-700">
                                            Replied {{ $inquiry->replied_at?->timezone('Asia/Manila')->format('M d, Y') }}
                                        </span>
                                    </div>
                                    <p class="m-0 mt-1.5 text-xs text-slate-700 line-clamp-2 leading-relaxed">
                                        {{ $inquiry->admin_reply }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </x-ui.card>
            </div>

            <!-- Right: Account Card + Latest Community Advisories -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <x-ui.card title="Account & Verification" subtitle="Residency details on file with BN1 HOA" bodyClass="p-5 flex flex-col gap-4">
                    <x-slot:headerAction>
                        <x-ui.button :href="route('portal.profile.index')" variant="outline" size="sm" icon="user-check">
                            Edit Profile
                        </x-ui.button>
                    </x-slot:headerAction>

                    <dl class="m-0 grid grid-cols-1 gap-3 text-sm">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Address</dt>
                            <dd class="m-0 font-medium text-slate-900 text-right">{{ $resident->house_no }} {{ $resident->street_name }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Mobile Number</dt>
                            <dd class="m-0 font-medium text-slate-900">{{ $resident->mobile_number ?: 'Not set' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Emergency Contact</dt>
                            <dd class="m-0 font-medium text-slate-900 text-right">{{ $resident->emergency_contact_name ?: 'Not set' }}</dd>
                        </div>
                    </dl>
                </x-ui.card>

                <x-ui.card title="Latest Community Advisories" subtitle="Official updates from the HOA office" bodyClass="p-0">
                    <x-slot:headerAction>
                        <x-ui.button :href="route('public.advisories')" variant="subtle" size="sm" icon="external-link">
                            All Notices
                        </x-ui.button>
                    </x-slot:headerAction>

                    @if ($latestAdvisories->isEmpty())
                        <div class="p-6 text-center">
                            <p class="m-0 text-sm text-slate-600">No published advisories right now.</p>
                        </div>
                    @else
                        <div class="divide-y divide-slate-200/80">
                            @foreach ($latestAdvisories as $advisory)
                                <div class="px-5 py-4">
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <x-ui.badge :variant="$advisory->category === 'emergency' ? 'danger' : 'primary'">
                                            {{ $advisory->category_label }}
                                        </x-ui.badge>
                                        <span class="text-xs text-slate-500">{{ $advisory->formatted_date }}</span>
                                    </div>
                                    <h3 class="m-0 text-sm font-semibold text-slate-900 leading-snug">{{ $advisory->title }}</h3>
                                    <p class="m-0 mt-1 text-xs text-slate-600 line-clamp-2">{{ $advisory->summary }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-ui.card>
            </div>
        </div>
    </div>
</div>
