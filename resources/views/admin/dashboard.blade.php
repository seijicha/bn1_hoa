@extends('layouts.admin')

@section('title', 'Dashboard — Bagong Nayon 1 HOA Admin')

@section('content')
<div class="space-y-8 py-2" data-admin-dashboard>
    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 m-0">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ $admin->name }}</h1>
            <p class="text-sm text-slate-500 mt-1 m-0">Here's what's happening in your community today.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-400">
                <x-ui.icon name="calendar" :size="14" class="inline -mt-0.5" />
                {{ now()->format('l, F j, Y') }}
            </span>
        </div>
    </div>

    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Total Households -->
        <x-admin.dashboard-card
            title="Total Households"
            :value="$metrics['total_households']['formatted']"
            :description="$metrics['total_households']['subtext']"
            icon="building"
            iconColor="primary"
        />

        <!-- Active Residents -->
        <x-admin.dashboard-card
            title="Active Residents"
            :value="$metrics['active_residents']['formatted']"
            :description="$metrics['active_residents']['subtext']"
            icon="users"
            iconColor="blue"
        />

        <!-- Monthly Dues Collected -->
        <x-admin.dashboard-card
            title="Dues Collected"
            :value="$metrics['dues_collected']['formatted_collected']"
            icon="receipt"
            iconColor="primary"
            :highlight="true"
        >
            <x-slot:extra>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <div class="flex-1 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-primary h-1.5 rounded-full" style="width: {{ $metrics['dues_collected']['percentage'] }}%"></div>
                    </div>
                    <span class="font-medium shrink-0">{{ $metrics['dues_collected']['percentage'] }}%</span>
                </div>
                <p class="text-xs text-slate-400 mt-1 m-0">Target: {{ $metrics['dues_collected']['formatted_target'] }}</p>
            </x-slot:extra>
        </x-admin.dashboard-card>

        <!-- Today's Visitor Entries -->
        <x-admin.dashboard-card
            title="Today's Visitors"
            :value="$metrics['today_visitors']['formatted']"
            :description="$metrics['today_visitors']['subtext']"
            icon="user-check"
            iconColor="blue"
        />

        <!-- Pending Facility Bookings -->
        <x-admin.dashboard-card
            title="Pending Bookings"
            :value="$metrics['pending_bookings']['formatted']"
            :description="$metrics['pending_bookings']['subtext']"
            icon="calendar"
            iconColor="amber"
        />

        <!-- Unread Inquiries -->
        <x-admin.dashboard-card
            title="Unread Messages"
            :value="$metrics['unread_inquiries']['formatted']"
            :description="$metrics['unread_inquiries']['subtext']"
            icon="mail"
            iconColor="purple"
        />
    </div>

    <!-- Live Feeds Section -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-slate-900 m-0">Recent Activity</h2>
            <button
                type="button"
                class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 text-xs font-medium flex items-center gap-1.5 cursor-pointer transition duration-150"
                data-refresh-feeds
            >
                <x-ui.icon name="refresh-cw" :size="13" class="text-primary" data-refresh-icon />
                <span data-refresh-label>Refresh</span>
            </button>
        </div>

        <!-- Success Notification (Hidden by Default) -->
        <div id="feedbackAlert" class="hidden mb-4">
            <x-ui.alert type="success" :dismissible="false">
                <span id="feedbackText">Data refreshed successfully.</span>
            </x-ui.alert>
        </div>

        <!-- 3-Column Live Feeds Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Recent Gate Entries -->
            <x-admin.feed-panel
                title="Gate Entries"
                icon="log-in"
                iconColor="blue"
                :count="count($gateEntries)"
            >
                @forelse ($gateEntries as $entry)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-slate-200 transition duration-150">
                        <div class="flex items-start justify-between gap-2 mb-1.5">
                            <div>
                                <p class="font-semibold text-sm text-slate-800 m-0">{{ $entry['visitor_name'] }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 m-0">
                                    {{ $entry['cluster_lot'] }} · Host: {{ $entry['host_resident'] }}
                                </p>
                            </div>
                            <x-ui.badge :variant="$entry['status'] === 'checked_in' ? 'approved' : ($entry['status'] === 'in_transit' ? 'pending' : 'outline')">
                                {{ $entry['status_label'] }}
                            </x-ui.badge>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-400 pt-1.5 border-t border-slate-100">
                            <div class="flex items-center gap-2">
                                <x-ui.badge variant="outline">{{ $entry['pass_type'] }}</x-ui.badge>
                                @if ($entry['plate_number'] !== 'N/A')
                                    <span class="font-mono text-slate-500">{{ $entry['plate_number'] }}</span>
                                @endif
                            </div>
                            <span>{{ $entry['timestamp'] }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-sm text-slate-400">No gate entries today.</div>
                @endforelse

                <x-slot:footer>
                    <div class="flex items-center justify-between">
                        <span>{{ $entry['gate'] ?? 'Gate 1 & Gate 2' }}</span>
                    </div>
                </x-slot:footer>
            </x-admin.feed-panel>

            <!-- Payment Submissions -->
            <x-admin.feed-panel
                title="Payment Submissions"
                icon="credit-card"
                iconColor="primary"
                :count="count($paymentSubmissions)"
            >
                @forelse ($paymentSubmissions as $payment)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-slate-200 transition duration-150">
                        <div class="flex items-start justify-between gap-2 mb-1.5">
                            <div>
                                <p class="font-semibold text-sm text-slate-800 m-0">{{ $payment['resident_name'] }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 m-0">{{ $payment['cluster_lot'] }} · {{ $payment['payment_type'] }}</p>
                            </div>
                            <span class="text-sm font-bold text-primary shrink-0">{{ $payment['formatted_amount'] }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-1.5 border-t border-slate-100">
                            <div class="flex items-center gap-1.5 text-slate-400">
                                <span>{{ $payment['method'] }}</span>
                                <span class="text-slate-300">·</span>
                                <span class="font-mono">{{ $payment['reference_number'] }}</span>
                            </div>
                            <x-ui.badge :variant="$payment['status'] === 'verified' ? 'approved' : 'pending'">
                                {{ $payment['status'] === 'verified' ? 'Verified' : 'Pending' }}
                            </x-ui.badge>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-sm text-slate-400">No pending payments.</div>
                @endforelse
            </x-admin.feed-panel>

            <!-- Pending Approvals -->
            <x-admin.feed-panel
                title="Pending Approvals"
                icon="clipboard-check"
                iconColor="amber"
                :count="count($pendingApprovals)"
            >
                @forelse ($pendingApprovals as $approval)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-slate-200 transition duration-150 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-semibold text-sm text-slate-800 m-0">{{ $approval['title'] }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 m-0">{{ $approval['applicant_name'] }} · {{ $approval['cluster_lot'] }}</p>
                            </div>
                            <x-ui.badge :variant="$approval['priority'] === 'high' ? 'pending' : 'outline'">
                                {{ $approval['type_label'] }}
                            </x-ui.badge>
                        </div>

                        <div class="bg-white rounded-lg p-2 border border-slate-100 text-xs text-slate-600 space-y-1">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Schedule:</span>
                                <span class="font-medium text-slate-700">{{ $approval['schedule'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Fee:</span>
                                <span class="font-medium text-primary">{{ $approval['fee_amount'] }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs text-slate-400">{{ $approval['time_ago'] }}</span>
                            <button
                                type="button"
                                class="px-3 py-1 rounded-lg bg-primary hover:bg-primary-hover text-white text-xs font-medium flex items-center gap-1 cursor-pointer transition duration-150"
                                data-action="open-approval-modal"
                                data-approval-id="{{ $approval['id'] }}"
                                data-applicant="{{ $approval['applicant_name'] }}"
                                data-lot="{{ $approval['cluster_lot'] }}"
                                data-title="{{ $approval['title'] }}"
                                data-type="{{ $approval['type_label'] }}"
                                data-schedule="{{ $approval['schedule'] }}"
                                data-fee="{{ $approval['fee_amount'] }}"
                                data-purpose="{{ $approval['purpose'] }}"
                            >
                                <x-ui.icon name="check" :size="12" />
                                <span>Review</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-sm text-slate-400">All caught up! No pending items.</div>
                @endforelse
            </x-admin.feed-panel>
        </div>
    </div>

    <!-- Unread Messages Section -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-slate-900 m-0">Unread Messages</h2>
            <x-ui.badge variant="secondary">{{ count($unreadInquiries) }} new</x-ui.badge>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($unreadInquiries as $inquiry)
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 hover:shadow-md transition duration-150 flex flex-col justify-between space-y-3">
                    <div class="space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <x-ui.badge variant="outline">{{ $inquiry['category'] }}</x-ui.badge>
                            <span class="text-xs text-slate-400 shrink-0">{{ $inquiry['time_ago'] }}</span>
                        </div>
                        <h4 class="font-bold text-sm text-slate-800 m-0 leading-snug">{{ $inquiry['subject'] }}</h4>
                        <p class="text-xs text-slate-500 leading-relaxed m-0 line-clamp-2">{{ $inquiry['preview'] }}</p>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-600 font-medium">{{ $inquiry['sender_name'] }}</span>
                        <button
                            type="button"
                            class="text-primary hover:text-primary-hover font-semibold cursor-pointer flex items-center gap-1 transition duration-150"
                            data-action="view-inquiry"
                            data-sender="{{ $inquiry['sender_name'] }}"
                            data-email="{{ $inquiry['sender_email'] }}"
                            data-subject="{{ $inquiry['subject'] }}"
                            data-message="{{ $inquiry['preview'] }}"
                        >
                            <span>Reply</span>
                            <x-ui.icon name="arrow-right" :size="12" />
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- =========================================================================
         MODALS
         ========================================================================= -->

    <!-- Payment Verification Modal -->
    <x-ui.modal id="paymentVerificationModal" title="Verify Payment" size="md">
        <x-slot:title>
            <div class="flex items-center gap-2">
                <x-ui.icon name="credit-card" :size="18" class="text-primary" />
                <span>Verify Payment</span>
            </div>
        </x-slot:title>

        <div class="space-y-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-2.5 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Resident:</span>
                    <span class="font-semibold text-slate-800" id="modalResidentName">—</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Payment for:</span>
                    <span class="font-medium text-slate-700" id="modalPaymentType">—</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Amount:</span>
                    <span class="text-lg font-bold text-primary" id="modalPaymentAmount">—</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Reference:</span>
                    <span class="font-mono text-slate-600" id="modalPaymentRef">—</span>
                </div>
            </div>

            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-ui.icon name="file-check" :size="20" />
                </div>
                <div class="flex-1 min-w-0 text-sm">
                    <p class="font-medium text-slate-700 truncate m-0" id="modalReceiptFilename">—</p>
                    <p class="text-xs text-slate-400 m-0">Uploaded receipt</p>
                </div>
            </div>
        </div>

        <x-slot:footer>
            <button type="button" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium cursor-pointer transition duration-150" data-modal-close>
                Cancel
            </button>
            <button type="button" class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-hover text-white text-sm font-medium flex items-center gap-1.5 cursor-pointer transition duration-150" data-confirm-payment>
                <x-ui.icon name="check-circle" :size="14" />
                <span>Confirm & Verify</span>
            </button>
        </x-slot:footer>
    </x-ui.modal>

    <!-- Approval Decision Modal -->
    <x-ui.modal id="approvalDecisionModal" title="Review Request" size="md">
        <x-slot:title>
            <div class="flex items-center gap-2">
                <x-ui.icon name="clipboard-check" :size="18" class="text-amber-600" />
                <span>Review Request</span>
            </div>
        </x-slot:title>

        <div class="space-y-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Request:</span>
                    <span class="font-semibold text-slate-800" id="modalApprovalTitle">—</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Submitted by:</span>
                    <span class="font-medium text-slate-700" id="modalApprovalApplicant">—</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Schedule:</span>
                    <span class="font-medium text-primary" id="modalApprovalSchedule">—</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Fee:</span>
                    <span class="font-bold text-slate-800" id="modalApprovalFee">—</span>
                </div>
            </div>

            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100 flex items-start gap-3">
                <input type="checkbox" id="sendSmsNotification" checked class="mt-0.5 rounded border-slate-300 text-primary focus:ring-primary cursor-pointer">
                <label for="sendSmsNotification" class="text-sm text-slate-700 cursor-pointer select-none">
                    <span class="font-medium block">Send SMS notification</span>
                    <span class="text-xs text-slate-500">Notify the resident by text message about this decision.</span>
                </label>
            </div>
        </div>

        <x-slot:footer>
            <button type="button" class="px-4 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 text-sm font-medium cursor-pointer transition duration-150" data-reject-approval>
                Decline
            </button>
            <button type="button" class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-hover text-white text-sm font-medium flex items-center gap-1.5 cursor-pointer transition duration-150" data-confirm-approval>
                <x-ui.icon name="check-circle" :size="14" />
                <span>Approve</span>
            </button>
        </x-slot:footer>
    </x-ui.modal>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery === 'undefined') {
        return;
    }

    const $ = jQuery;

    // Refresh Button
    $('[data-refresh-feeds]').on('click', function() {
        const $btn = $(this);
        const $icon = $btn.find('[data-refresh-icon]');
        const $label = $btn.find('[data-refresh-label]');

        $icon.addClass('animate-spin');
        $label.text('Refreshing...');
        $btn.prop('disabled', true);

        setTimeout(function() {
            $icon.removeClass('animate-spin');
            $label.text('Refresh');
            $btn.prop('disabled', false);

            $('#feedbackText').text('Dashboard refreshed successfully.');
            $('#feedbackAlert').removeClass('hidden').hide().fadeIn(200);

            setTimeout(function() {
                $('#feedbackAlert').fadeOut(200, function() {
                    $(this).addClass('hidden');
                });
            }, 3000);
        }, 600);
    });

    // Payment Verification Modal
    $('[data-action="verify-payment"]').on('click', function() {
        const $btn = $(this);
        $('#modalResidentName').text($btn.attr('data-resident') + ' (' + $btn.attr('data-lot') + ')');
        $('#modalPaymentType').text($btn.attr('data-type'));
        $('#modalPaymentAmount').text($btn.attr('data-amount'));
        $('#modalPaymentRef').text($btn.attr('data-method') + ' · ' + $btn.attr('data-ref'));
        $('#modalReceiptFilename').text($btn.attr('data-receipt'));

        $('#paymentVerificationModal').removeClass('hidden').addClass('flex');
    });

    // Approval Decision Modal
    $('[data-action="open-approval-modal"]').on('click', function() {
        const $btn = $(this);
        $('#modalApprovalTitle').text($btn.attr('data-title'));
        $('#modalApprovalApplicant').text($btn.attr('data-applicant') + ' (' + $btn.attr('data-lot') + ')');
        $('#modalApprovalSchedule').text($btn.attr('data-schedule'));
        $('#modalApprovalFee').text($btn.attr('data-fee'));

        $('#approvalDecisionModal').removeClass('hidden').addClass('flex');
    });

    // Modal Close Handlers
    $('[data-modal-close]').on('click', function() {
        $('[data-modal]').removeClass('flex').addClass('hidden');
    });

    $('[data-modal]').on('click', function(e) {
        if ($(e.target).is('[data-modal]')) {
            $(this).removeClass('flex').addClass('hidden');
        }
    });

    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            $('[data-modal]').removeClass('flex').addClass('hidden');
        }
    });

    // Confirm Payment
    $('[data-confirm-payment]').on('click', function() {
        $('#paymentVerificationModal').removeClass('flex').addClass('hidden');
        $('#feedbackText').text('Payment verified successfully.');
        $('#feedbackAlert').removeClass('hidden').hide().fadeIn(200);
        setTimeout(function() { $('#feedbackAlert').fadeOut(200, function() { $(this).addClass('hidden'); }); }, 3000);
    });

    // Confirm Approval
    $('[data-confirm-approval]').on('click', function() {
        $('#approvalDecisionModal').removeClass('flex').addClass('hidden');
        const hasSms = $('#sendSmsNotification').is(':checked');
        const msg = hasSms ? 'Request approved. SMS notification sent.' : 'Request approved.';
        $('#feedbackText').text(msg);
        $('#feedbackAlert').removeClass('hidden').hide().fadeIn(200);
        setTimeout(function() { $('#feedbackAlert').fadeOut(200, function() { $(this).addClass('hidden'); }); }, 3000);
    });

    // Reject Approval
    $('[data-reject-approval]').on('click', function() {
        $('#approvalDecisionModal').removeClass('flex').addClass('hidden');
        $('#feedbackText').text('Request has been declined.');
        $('#feedbackAlert').removeClass('hidden').hide().fadeIn(200);
        setTimeout(function() { $('#feedbackAlert').fadeOut(200, function() { $(this).addClass('hidden'); }); }, 3000);
    });
});
</script>
@endpush
