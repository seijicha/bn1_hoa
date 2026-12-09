@extends('emails.layout')

@php
    $isCancelledOrRejected = in_array($event, ['cancelled', 'rejected'], true);
    $isApproved = $event === 'approved';
    $isAdminNotice = $event === 'admin_new_booking';

    $pageTitle = match (true) {
        (bool) $receipt => "Official Receipt {$receipt->or_number} — BN1 HOA",
        $isAdminNotice => "New Facility Booking ({$reservation?->reference_code}) — BN1 HOA",
        $isApproved => "Facility Reservation Approved ({$reservation?->reference_code}) — BN1 HOA",
        $event === 'cancelled' => "Facility Reservation Cancelled ({$reservation?->reference_code}) — BN1 HOA",
        $event === 'rejected' => "Facility Reservation Declined ({$reservation?->reference_code}) — BN1 HOA",
        default => 'Facility Reservation Receipt — BN1 HOA',
    };

    $headerTitle = match (true) {
        (bool) $receipt => 'Official Payment Receipt',
        $isAdminNotice => 'New Facility Booking Request',
        $isApproved => 'Facility Reservation Approved',
        $event === 'cancelled' => 'Facility Reservation Cancelled',
        $event === 'rejected' => 'Facility Reservation Declined',
        default => 'Facility Reservation Receipt',
    };
@endphp

@section('title', $pageTitle)

@section('preheader')
    @if ($receipt)
        Official Receipt {{ $receipt->or_number }} for {{ $receipt->formatted_amount }} — Barangay Bagong Nayon 1 HOA.
    @elseif ($reservation && $isAdminNotice)
        New booking request {{ $reservation->reference_code }} from {{ $reservation->booked_by_name }} for {{ $reservation->facility?->name }}.
    @elseif ($reservation && $isApproved)
        Your reservation {{ $reservation->reference_code }} for {{ $reservation->facility?->name }} has been approved.
    @elseif ($reservation && $isCancelledOrRejected)
        Your reservation {{ $reservation->reference_code }} for {{ $reservation->facility?->name }} has been {{ $event }}.
    @elseif ($reservation)
        Facility booking receipt {{ $reservation->reference_code }} for {{ $reservation->facility?->name }}.
    @endif
@endsection

@section('accent_color', $isCancelledOrRejected ? '#dc2626' : '#f59e0b')

@section('header_bg', $isCancelledOrRejected ? '#991b1b' : '#0f764a')

@section('header_title', $headerTitle)

@section('header_subtitle')
    @if ($receipt)
        OR No. {{ $receipt->or_number }} &middot; {{ $receipt->payment_date?->format('F d, Y') }}
    @elseif ($reservation)
        Reference {{ $reservation->reference_code }} &middot; {{ $reservation->facility?->name }}
    @endif
@endsection

@section('content')
    @if ($receipt)
        <p style="margin: 0 0 16px;">Mabuhay, <strong style="color: #0f172a;">{{ $receipt->payor_name }}</strong>,</p>
        <p style="margin: 0 0 24px;">
            Thank you for your payment to the Barangay Bagong Nayon 1 Homeowners Association. Below is your official digital receipt for your records.
        </p>

        <!-- Highlight Summary Box -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; margin-bottom: 24px; border-collapse: separate;">
            <tr>
                <td style="padding: 20px 22px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse;">
                        <tr>
                            <td style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #047857;">
                                Amount Paid
                            </td>
                            <td align="right">
                                <span style="display: inline-block; background-color: #0f764a; color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; padding: 3px 10px; border-radius: 999px;">
                                    Paid
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 30px; font-weight: 700; letter-spacing: -0.02em; font-variant-numeric: tabular-nums; color: #065f46; padding-top: 6px; line-height: 1.2;">
                                {{ $receipt->formatted_amount }}
                            </td>
                        </tr>
                        @if ($amountInWords)
                            <tr>
                                <td colspan="2" style="font-size: 12px; color: #047857; padding-top: 6px; font-style: italic;">
                                    {{ $amountInWords }}
                                </td>
                            </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>

        <!-- Receipt Details Ledger -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 13px;">
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">OR Number</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #0f172a;">{{ $receipt->or_number }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Payment Category</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #0f172a;">{{ $receipt->category_label }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Payment Date</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $receipt->payment_date?->format('F d, Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Payment Method</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $receipt->payment_method_label }}</td>
            </tr>
            @if ($receipt->issuedBy)
                <tr>
                    <td style="padding: 10px 0; color: #64748b;">Issued By</td>
                    <td align="right" style="padding: 10px 0; color: #0f172a;">{{ $receipt->issuedBy->name }}</td>
                </tr>
            @endif
        </table>

        @if ($receipt->facilityReservation)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8fafc; border-left: 4px solid #f59e0b; border-radius: 6px; margin-bottom: 24px; border-collapse: separate;">
                <tr>
                    <td style="padding: 14px 16px; font-size: 13px; color: #334155;">
                        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #b45309; margin-bottom: 4px;">
                            Linked Facility Booking
                        </div>
                        <strong style="color: #0f172a;">{{ $receipt->facilityReservation->event_title }}</strong>
                        ({{ $receipt->facilityReservation->facility?->name }}) &mdash;
                        <span style="font-weight: 600; color: #0f764a;">{{ $receipt->facilityReservation->reference_code }}</span>
                    </td>
                </tr>
            </table>
        @endif
    @elseif ($reservation)
        @if ($isAdminNotice)
            <p style="margin: 0 0 16px;">Hello <strong style="color: #0f172a;">BN1 HOA Admin</strong>,</p>
            <p style="margin: 0 0 24px;">
                A new facility reservation request has been submitted by <strong style="color: #0f172a;">{{ $reservation->booked_by_name }}</strong>. Please review the schedule details below to approve or manage the booking.
            </p>
        @elseif ($isApproved)
            <p style="margin: 0 0 16px;">Mabuhay, <strong style="color: #0f172a;">{{ $reservation->booked_by_name }}</strong>,</p>
            <p style="margin: 0 0 24px;">
                Good news &mdash; your facility reservation request has been <strong style="color: #0f764a;">approved</strong> by the BN1 HOA administration office. Here are your confirmed booking details:
            </p>
        @elseif ($isCancelledOrRejected)
            <p style="margin: 0 0 16px;">Mabuhay, <strong style="color: #0f172a;">{{ $reservation->booked_by_name }}</strong>,</p>
            <p style="margin: 0 0 24px;">
                We are writing to inform you that your facility reservation request (<strong>{{ $reservation->reference_code }}</strong>) has been <strong style="color: #b91c1c;">{{ $event }}</strong> by the BN1 HOA administration office.
            </p>
        @else
            <p style="margin: 0 0 16px;">Mabuhay, <strong style="color: #0f172a;">{{ $reservation->booked_by_name }}</strong>,</p>
            <p style="margin: 0 0 24px;">
                Your facility reservation request has been received by the BN1 HOA administration office. Here is your booking summary:
            </p>
        @endif

        <!-- Highlight Summary Box -->
        @php
            $boxBg = $isCancelledOrRejected ? '#fef2f2' : '#ecfdf5';
            $boxBorder = $isCancelledOrRejected ? '#fecaca' : '#a7f3d0';
            $labelColor = $isCancelledOrRejected ? '#b91c1c' : '#047857';
            $amountColor = $isCancelledOrRejected ? '#991b1b' : '#065f46';
            $badgeBg = match (true) {
                $isApproved => '#0f764a',
                $isCancelledOrRejected => '#b91c1c',
                default => '#fef3c7',
            };
            $badgeText = ($isApproved || $isCancelledOrRejected) ? '#ffffff' : '#92400e';
        @endphp
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: {{ $boxBg }}; border: 1px solid {{ $boxBorder }}; border-radius: 10px; margin-bottom: 24px; border-collapse: separate;">
            <tr>
                <td style="padding: 20px 22px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse;">
                        <tr>
                            <td style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: {{ $labelColor }};">
                                Estimated Total
                            </td>
                            <td align="right">
                                <span style="display: inline-block; background-color: {{ $badgeBg }}; color: {{ $badgeText }}; font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; padding: 3px 10px; border-radius: 999px;">
                                    {{ ucfirst($reservation->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 30px; font-weight: 700; letter-spacing: -0.02em; font-variant-numeric: tabular-nums; color: {{ $amountColor }}; padding-top: 6px; line-height: 1.2;">
                                &#8369;{{ number_format((float) $reservation->total_amount, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="font-size: 12px; color: {{ $labelColor }}; padding-top: 6px;">
                                Reference Code: <strong>{{ $reservation->reference_code }}</strong>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Booking Details Ledger -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 13px;">
            @if ($isAdminNotice)
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Booked By</td>
                    <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #0f172a;">{{ $reservation->booked_by_name }}</td>
                </tr>
                @if ($reservation->resident?->email)
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Resident Email</td>
                        <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $reservation->resident->email }}</td>
                    </tr>
                @endif
                @if ($reservation->booked_by_phone)
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Contact Number</td>
                        <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $reservation->booked_by_phone }}</td>
                    </tr>
                @endif
            @endif
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Facility</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #0f172a;">{{ $reservation->facility?->name }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Event Title</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #0f172a;">{{ $reservation->event_title }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Reservation Date</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $reservation->reservation_date?->format('F d, Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Time Slot</td>
                <td align="right" style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $reservation->formatted_time_range }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; color: #64748b;">Status</td>
                <td align="right" style="padding: 10px 0; font-weight: 600; color: #0f172a;">{{ ucfirst($reservation->status) }}</td>
            </tr>
        </table>

        @if ($isCancelledOrRejected && $reservation->rejection_reason)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #fef2f2; border-left: 4px solid #dc2626; border-radius: 6px; margin-bottom: 24px; border-collapse: separate;">
                <tr>
                    <td style="padding: 14px 16px; font-size: 13px; color: #7f1d1d; line-height: 1.55;">
                        <strong>Reason from HOA Office:</strong> {{ $reservation->rejection_reason }}
                    </td>
                </tr>
            </table>
        @elseif ($isApproved)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 6px; margin-bottom: 24px; border-collapse: separate;">
                <tr>
                    <td style="padding: 14px 16px; font-size: 13px; color: #78350f; line-height: 1.55;">
                        <strong>Payment Reminder:</strong> Please settle your reservation fee and refundable deposit at the BN1HOA Office at least 48 hours before your event to finalize your Official Receipt.
                    </td>
                </tr>
            </table>
        @elseif (! $isAdminNotice && ! $isCancelledOrRejected)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 6px; margin-bottom: 24px; border-collapse: separate;">
                <tr>
                    <td style="padding: 14px 16px; font-size: 13px; color: #78350f; line-height: 1.55;">
                        <strong>Next Step:</strong> Please settle your reservation fee and refundable deposit at the BN1HOA Office once your schedule is approved.
                    </td>
                </tr>
            </table>
        @endif
    @endif

    <!-- Primary CTA -->
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 24px 0 16px;">
        <tr>
            <td align="center" style="border-radius: 8px; background-color: {{ $isCancelledOrRejected ? '#b91c1c' : '#0f764a' }};">
                <a href="{{ $isAdminNotice ? route('admin.reservations.index') : route('portal.reservations.index') }}" style="display: inline-block; padding: 12px 24px; font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px;">
                    {{ $isAdminNotice ? 'Review in Admin Calendar' : 'Open Resident Portal' }}
                </a>
            </td>
        </tr>
    </table>

    <p style="margin: 0; font-size: 12px; color: #64748b;">
        @if ($isAdminNotice)
            You can reply directly to this email to reach the resident, or manage this booking in the BN1 HOA Admin Calendar.
        @else
            You can view, download, or print your receipts and facility reservations anytime in your BN1 HOA Resident Portal.
        @endif
    </p>
@endsection
