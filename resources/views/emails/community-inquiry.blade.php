@extends('emails.layout')

@section('title', $isConfirmation ? "Inquiry Received ({$inquiry->reference_code}) — BN1 HOA" : "New Community Inquiry ({$inquiry->reference_code}) — BN1 HOA")

@section('preheader')
    @if ($isConfirmation)
        We received your inquiry ({{ $inquiry->reference_code }}) regarding {{ $inquiry->topic }}.
    @else
        New online inquiry ({{ $inquiry->reference_code }}) from {{ $inquiry->name }} regarding {{ $inquiry->topic }}.
    @endif
@endsection

@section('header_title', $isConfirmation ? 'Inquiry Received' : 'New Online Community Inquiry')

@section('header_subtitle')
    {{ $inquiry->topic }} &middot; {{ $inquiry->reference_code }}
@endsection

@section('content')
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 0 18px; border-collapse: collapse;">
        <tr>
            <td>
                <span style="display: inline-block; background-color: #ecfdf5; color: #047857; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 5px 12px; border-radius: 999px;">
                    {{ $inquiry->topic }}
                </span>
            </td>
        </tr>
    </table>

    @if ($isConfirmation)
        <p style="margin: 0 0 18px; font-size: 15px; color: #334155;">
            Mabuhay, <strong style="color: #0f172a;">{{ $inquiry->name }}</strong>,
        </p>
        <p style="margin: 0 0 22px; font-size: 14px; line-height: 1.65; color: #334155;">
            Thank you for reaching out to the Barangay Bagong Nayon 1 Homeowners Association. Your inquiry has been logged with reference code <strong style="color: #0f764a;">{{ $inquiry->reference_code }}</strong>. Our office responds within two working days.
        </p>
    @else
        <p style="margin: 0 0 18px; font-size: 15px; color: #334155;">
            A new online inquiry has been submitted through the BN1 HOA Contact Us page. You may reply directly to this email to respond to <strong style="color: #0f172a;">{{ $inquiry->name }}</strong>.
        </p>
    @endif

    <!-- Sender & Reference Details -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; border-collapse: collapse; margin: 0 0 22px; font-size: 13px;">
        <tr>
            <td style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Reference Code</td>
            <td align="right" style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #0f764a;">{{ $inquiry->reference_code }}</td>
        </tr>
        <tr>
            <td style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Full Name</td>
            <td align="right" style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #0f172a;">{{ $inquiry->name }}</td>
        </tr>
        <tr>
            <td style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Email Address</td>
            <td align="right" style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $inquiry->email }}</td>
        </tr>
        @if ($inquiry->phone)
            <tr>
                <td style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Contact Number</td>
                <td align="right" style="padding: 9px 0; border-bottom: 1px solid #e2e8f0; color: #0f172a;">{{ $inquiry->phone }}</td>
            </tr>
        @endif
        <tr>
            <td style="padding: 9px 0; color: #64748b;">Submitted</td>
            <td align="right" style="padding: 9px 0; color: #0f172a;">{{ $inquiry->created_at?->timezone('Asia/Manila')->format('F d, Y · g:i A') }}</td>
        </tr>
    </table>

    <!-- Message Content -->
    <div style="margin: 0 0 22px;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 8px;">
            Message
        </div>
        <div style="margin: 0; font-size: 14px; line-height: 1.7; color: #334155;">
            {!! nl2br(e($inquiry->message)) !!}
        </div>
    </div>

    @if ($isConfirmation)
        <p style="margin: 0; font-size: 12px; color: #64748b;">
            For urgent matters, please call the HOA office hotline at <a href="tel:0281234567" style="color: #0f764a; text-decoration: none;">(02) 8123 4567</a> or <a href="tel:09178452210" style="color: #0f764a; text-decoration: none;">0917 845 2210</a>.
        </p>
    @endif
@endsection
