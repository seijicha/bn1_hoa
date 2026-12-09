<div>
    <div class="flex flex-col gap-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="m-0 font-serif text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    Facility Reservations
                </h1>
                <p class="m-0 mt-1 text-sm text-slate-600">
                    Request community venues with live member fee estimates and track HOA approval status.
                </p>
            </div>
            <div>
                <x-ui.button
                    type="button"
                    icon="calendar-plus"
                    wire:click="openCreateModal"
                    :disabled="$ongoingReservation !== null"
                >
                    Request Reservation
                </x-ui.button>
            </div>
        </div>

        @if ($ongoingReservation)
            <x-commons.notice-box icon="info" variant="info" title="Active reservation in progress" class="m-0">
                You currently have an ongoing <strong>{{ strtolower($ongoingReservation->status_label) }}</strong> reservation
                (<strong>{{ $ongoingReservation->reference_code }}</strong> &mdash; {{ $ongoingReservation->facility?->name }} on {{ $ongoingReservation->reservation_date?->format('M j, Y') }}).
                You can submit a new reservation request once this booking is completed or cancelled.
            </x-commons.notice-box>
        @endif

        <!-- KPI Metrics -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-ui.stat-card title="Total Requests" :value="(string) $metrics['total']" icon="calendar" variant="brand" trend="All bookings" />
            <x-ui.stat-card title="Upcoming" :value="(string) $metrics['upcoming']" icon="clock" variant="info" trend="Scheduled ahead" />
            <x-ui.stat-card title="Pending Review" :value="(string) $metrics['pending']" icon="hourglass" variant="warning" trend="Awaiting HOA approval" />
            <x-ui.stat-card title="Approved" :value="(string) $metrics['approved']" icon="check-circle" variant="success" trend="Confirmed bookings" />
        </div>

        <!-- Filter Toolbar -->
        <x-ui.card bodyClass="p-4 sm:p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <x-ui.input
                    id="portal-res-search"
                    name="search"
                    label="Search reservations"
                    placeholder="Reference code or event title..."
                    wire:model.live.debounce.300ms="search"
                    wrapperClass="m-0"
                />
                <x-ui.select
                    id="portal-res-facility"
                    name="facilityId"
                    label="Facility"
                    wire:model.live="facilityId"
                    wrapperClass="m-0"
                    :options="array_merge([['value' => 'all', 'label' => 'All facilities']], $facilities->map(fn ($f) => ['value' => (string) $f->id, 'label' => $f->name])->all())"
                />
                <x-ui.select
                    id="portal-res-status"
                    name="status"
                    label="Status"
                    wire:model.live="status"
                    wrapperClass="m-0"
                    :options="[
                        ['value' => 'all', 'label' => 'All statuses'],
                        ['value' => 'pending', 'label' => 'Pending'],
                        ['value' => 'approved', 'label' => 'Approved'],
                        ['value' => 'completed', 'label' => 'Completed'],
                        ['value' => 'cancelled', 'label' => 'Cancelled'],
                        ['value' => 'rejected', 'label' => 'Rejected'],
                    ]"
                />
                <div class="flex items-center justify-end">
                    <x-ui.button type="button" variant="outline" size="sm" icon="rotate-ccw" wire:click="clearFilters">
                        Reset Filters
                    </x-ui.button>
                </div>
            </div>
        </x-ui.card>

        <!-- Reservations Table + Shared Pagination Footer -->
        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-3.5">
                <h2 class="m-0 text-sm font-bold text-slate-900">My Reservation Requests</h2>
                <span class="text-xs text-slate-500">{{ $reservations->total() }} {{ \Illuminate\Support\Str::plural('booking', $reservations->total()) }}</span>
            </div>

            <x-ui.table>
                <x-slot:head>
                    <tr>
                        <th class="py-3 pl-5 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Reference</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Facility &amp; Event</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Schedule</th>
                        <th class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Estimated Fee</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="py-3 pl-3 pr-5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </x-slot:head>

                @forelse ($reservations as $reservation)
                    <tr wire:key="portal-reservation-{{ $reservation->id }}" class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 pl-5 pr-3 whitespace-nowrap font-mono text-xs font-bold text-slate-900">
                            {{ $reservation->reference_code }}
                        </td>
                        <td class="px-3 py-3.5 text-sm">
                            <div class="font-semibold text-slate-900">{{ $reservation->event_title }}</div>
                            <div class="text-xs text-slate-500">{{ $reservation->facility?->name ?? 'Facility' }}</div>
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap text-sm text-slate-600">
                            <div>{{ $reservation->reservation_date?->format('M d, Y') }}</div>
                            <div class="text-xs text-slate-500">{{ $reservation->formatted_time_range }}</div>
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap text-right font-mono text-sm font-semibold text-slate-900">
                            ₱{{ number_format((float) $reservation->total_amount, 2) }}
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap">
                            <div class="flex flex-col gap-1 items-start">
                                <x-ui.badge :variant="$reservation->status_badge_variant">{{ ucfirst($reservation->status) }}</x-ui.badge>
                                <span class="text-xs text-slate-500">{{ ucfirst($reservation->payment_status) }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 pl-3 pr-5 whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-2">
                                <x-ui.button type="button" variant="outline" size="sm" icon="eye"
                                    wire:click="viewReservation({{ $reservation->id }})">
                                    Details
                                </x-ui.button>
                                @if ($reservation->status === \App\Models\FacilityReservation::STATUS_PENDING)
                                    <x-ui.button type="button" variant="danger" size="sm" icon="x-circle"
                                        wire:click="openCancelModal({{ $reservation->id }})">
                                        Cancel
                                    </x-ui.button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                            No facility reservations found. Click <strong>Request Reservation</strong> to submit your first booking.
                        </td>
                    </tr>
                @endforelse
            </x-ui.table>

            {{ $reservations->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <!-- Create Reservation Request Modal -->
    <x-ui.modal id="create-portal-reservation-modal" title="Request Facility Reservation" size="lg" wire:ignore.self>
        <form wire:submit="submitReservation" id="portalCreateReservationForm" class="flex flex-col gap-5">
            <x-ui.select
                id="booking-facility"
                name="bookingFacilityId"
                label="Community Facility"
                required
                wire:model.live="bookingFacilityId"
                wrapperClass="m-0"
                :options="$reservableFacilities->map(fn ($f) => ['value' => (string) $f->id, 'label' => $f->name.' (Member: ₱'.number_format((float) $f->member_rate, 0).')'])->all()"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <x-ui.input
                    id="booking-event-title"
                    name="eventTitle"
                    label="Event / Activity Title"
                    placeholder="e.g. Family Birthday Gathering"
                    required
                    wire:model="eventTitle"
                    wrapperClass="m-0"
                />
                <x-ui.select
                    id="booking-purpose"
                    name="purpose"
                    label="Purpose"
                    required
                    wire:model="purpose"
                    wrapperClass="m-0"
                    :options="[
                        ['value' => 'private_event', 'label' => 'Private Event / Celebration'],
                        ['value' => 'sports', 'label' => 'Sports / Recreation'],
                        ['value' => 'assembly', 'label' => 'Meeting / Assembly'],
                        ['value' => 'community_program', 'label' => 'Community Program'],
                        ['value' => 'other', 'label' => 'Other'],
                    ]"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
                <x-ui.date
                    id="booking-date"
                    name="reservationDate"
                    label="Preferred Date"
                    required
                    :min="now('Asia/Manila')->toDateString()"
                    wire:model.live="reservationDate"
                />
                <x-ui.input
                    id="booking-start"
                    name="startTime"
                    type="time"
                    label="Start Time"
                    required
                    wire:model.live="startTime"
                    wrapperClass="m-0"
                />
                <x-ui.input
                    id="booking-end"
                    name="endTime"
                    type="time"
                    label="End Time"
                    required
                    wire:model.live="endTime"
                    wrapperClass="m-0"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <x-ui.input
                    id="booking-attendees"
                    name="attendeesCount"
                    type="number"
                    min="1"
                    max="1000"
                    label="Estimated Attendees"
                    placeholder="e.g. 50"
                    wire:model="attendeesCount"
                    wrapperClass="m-0"
                />
                <div class="pt-4">
                    <x-ui.checkbox
                        id="booking-lighting"
                        name="withLighting"
                        label="Include evening / court lighting fee"
                        wire:model.live="withLighting"
                    />
                </div>
            </div>

            <x-ui.textarea
                id="booking-notes"
                name="notes"
                label="Additional Notes"
                rows="3"
                placeholder="Any setup notes or special requests for the HOA office..."
                wire:model="notes"
                wrapperClass="m-0"
            />

            @if ($feePreview)
                <x-commons.notice-box variant="primary" title="Estimated Member Fee Breakdown" class="m-0">
                    <div class="grid grid-cols-2 gap-y-1 text-xs sm:text-sm mt-1">
                        <span>Duration:</span>
                        <span class="text-right font-medium">{{ $feePreview['duration_hours'] }} hr(s)</span>
                        <span>Base Member Fee:</span>
                        <span class="text-right font-mono">₱{{ number_format($feePreview['base_fee'], 2) }}</span>
                        <span>Lighting Fee:</span>
                        <span class="text-right font-mono">₱{{ number_format($feePreview['lighting_fee'], 2) }}</span>
                        <span>Refundable Deposit:</span>
                        <span class="text-right font-mono">₱{{ number_format($feePreview['security_deposit'], 2) }}</span>
                        <span class="font-bold pt-1 border-t border-primary/20">Estimated Total:</span>
                        <span class="text-right font-mono font-bold pt-1 border-t border-primary/20">₱{{ number_format($feePreview['total_amount'], 2) }}</span>
                    </div>
                </x-commons.notice-box>
            @endif
        </form>

        <x-slot:footer>
            <div class="flex w-full items-center justify-end gap-2.5">
                <x-ui.button type="button" variant="subtle" data-modal-close>Cancel</x-ui.button>
                <x-ui.button type="submit" form="portalCreateReservationForm" icon="send">
                    Submit Request
                </x-ui.button>
            </div>
        </x-slot:footer>
    </x-ui.modal>

    <!-- View Reservation Details Modal -->
    <x-ui.modal id="view-portal-reservation-modal" title="Reservation Details" size="md" wire:ignore.self>
        @if ($selectedReservation)
            <div class="flex flex-col gap-4 text-sm">
                <div class="flex items-center justify-between gap-2 border-b border-slate-200 pb-3">
                    <div>
                        <div class="font-mono text-xs text-slate-500">{{ $selectedReservation->reference_code }}</div>
                        <h3 class="m-0 text-base font-bold text-slate-900">{{ $selectedReservation->event_title }}</h3>
                    </div>
                    <x-ui.badge :variant="$selectedReservation->status_badge_variant">
                        {{ ucfirst($selectedReservation->status) }}
                    </x-ui.badge>
                </div>

                <dl class="m-0 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                    <div>
                        <dt class="text-slate-500">Facility</dt>
                        <dd class="m-0 font-semibold text-slate-900">{{ $selectedReservation->facility?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Schedule</dt>
                        <dd class="m-0 font-semibold text-slate-900">{{ $selectedReservation->reservation_date?->format('M d, Y') }} ({{ $selectedReservation->formatted_time_range }})</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Estimated Total</dt>
                        <dd class="m-0 font-mono font-bold text-primary">₱{{ number_format((float) $selectedReservation->total_amount, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Payment Status</dt>
                        <dd class="m-0 font-semibold text-slate-900">{{ ucfirst($selectedReservation->payment_status) }}</dd>
                    </div>
                </dl>

                @if ($selectedReservation->rejection_reason)
                    <x-commons.notice-box variant="danger" title="HOA Review Note" class="m-0">
                        {{ $selectedReservation->rejection_reason }}
                    </x-commons.notice-box>
                @endif

                @if ($selectedReservation->notes)
                    <div class="rounded-lg bg-slate-50 border border-slate-200 p-3 text-xs text-slate-700">
                        <strong class="block text-slate-900 mb-1">Notes</strong>
                        {{ $selectedReservation->notes }}
                    </div>
                @endif
            </div>
        @else
            <p class="m-0 text-sm text-slate-600">Select a reservation to inspect its details.</p>
        @endif

        <x-slot:footer>
            <div class="flex w-full justify-end">
                <x-ui.button type="button" variant="subtle" data-modal-close>Close</x-ui.button>
            </div>
        </x-slot:footer>
    </x-ui.modal>

    <!-- Cancel Pending Reservation Modal -->
    <x-ui.modal id="cancel-portal-reservation-modal" title="Cancel Pending Reservation" size="sm" wire:ignore.self>
        @if ($cancellingReservation)
            <form wire:submit="confirmCancel" id="portalCancelReservationForm" class="flex flex-col gap-4">
                <p class="m-0 text-sm text-slate-600">
                    Cancel your pending request <strong>{{ $cancellingReservation->reference_code }}</strong> for
                    <strong>{{ $cancellingReservation->facility?->name }}</strong>?
                </p>
                <x-ui.textarea
                    id="cancel-reason"
                    name="cancelReason"
                    label="Reason for cancellation (optional)"
                    rows="3"
                    wire:model="cancelReason"
                    wrapperClass="m-0"
                />
            </form>
        @endif

        <x-slot:footer>
            <div class="flex w-full items-center justify-end gap-2.5">
                <x-ui.button type="button" variant="subtle" data-modal-close>Keep Request</x-ui.button>
                <x-ui.button type="submit" form="portalCancelReservationForm" variant="danger" icon="x-circle">
                    Confirm Cancellation
                </x-ui.button>
            </div>
        </x-slot:footer>
    </x-ui.modal>
</div>
