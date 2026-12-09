@extends('emails.layout')

@section('title', 'Account Verified — Barangay Bagong Nayon 1 HOA')

@section('preheader')
    Your Barangay Bagong Nayon 1 HOA residency verification has been approved. Sign in to your Resident Portal.
@endsection

@section('header_title', 'Residency Verification Approved')

@section('header_subtitle', 'Your BN1 HOA Resident Portal account is now active.')

@section('content')
    <p style="margin: 0 0 16px;">Mabuhay, <strong style="color: #0f172a;">{{ $resident->name }}</strong>!</p>

    <!-- Approval Banner -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; margin: 0 0 22px; border-collapse: separate;">
        <tr>
            <td style="padding: 18px 20px;">
                <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #047857; margin-bottom: 4px;">
                    &#10003; Account Verified &middot; Active
                </div>
                <div style="font-size: 14px; line-height: 1.55; color: #065f46;">
                    Great news &mdash; your Barangay Bagong Nayon 1 HOA residency verification has been <strong>approved</strong>. You now have full access to the Resident Portal.
                </div>
            </td>
        </tr>
    </table>

    <!-- What You Can Do Checklist -->
    <p style="margin: 0 0 10px; font-size: 12px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #059669;">
        What You Can Do in Your Portal
    </p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 13px; color: #334155;">
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                <strong style="color: #0f764a;">&#8226;</strong>&nbsp; Reserve community facilities (Covered Court &amp; Multipurpose Hall) online
            </td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                <strong style="color: #0f764a;">&#8226;</strong>&nbsp; View and print your Official Receipts and payment records anytime
            </td>
        </tr>
        <tr>
            <td style="padding: 8px 0;">
                <strong style="color: #0f764a;">&#8226;</strong>&nbsp; Receive community advisories and manage your household profile
            </td>
        </tr>
    </table>

    <!-- Primary CTA -->
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 24px 0;">
        <tr>
            <td align="center" style="border-radius: 8px; background-color: #0f764a;">
                <a href="{{ $loginUrl }}" style="display: inline-block; padding: 12px 26px; font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px;">
                    Sign In to Resident Portal
                </a>
            </td>
        </tr>
    </table>

    <!-- Registered Address Box -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; border-collapse: separate;">
        <tr>
            <td style="padding: 12px 16px; font-size: 12px; color: #475569;">
                <strong style="color: #0f172a;">Registered Address:</strong> {{ $resident->formattedAddress() }}
            </td>
        </tr>
    </table>
@endsection
