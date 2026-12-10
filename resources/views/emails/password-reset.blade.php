@extends('emails.layout')

@section('title', 'Reset Password — Barangay Bagong Nayon 1 HOA')

@section('preheader')
    We received a request to reset your Barangay Bagong Nayon 1 HOA account password. This link expires in {{ $expireMinutes }} minutes.
@endsection

@section('header_title', 'Password Reset Request')

@section('header_subtitle', 'Reset your BN1 HOA Service Portal password securely.')

@section('content')
    <p style="margin: 0 0 16px;">Mabuhay, <strong style="color: #0f172a;">{{ $recipientName }}</strong>!</p>

    <p style="margin: 0 0 20px;">
        We received a request to reset the password for your Barangay Bagong Nayon 1 HOA account. Click the button below to choose a new password.
    </p>

    <!-- Primary CTA -->
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 24px 0;">
        <tr>
            <td align="center" style="border-radius: 8px; background-color: #0f764a;">
                <a href="{{ $resetUrl }}" style="display: inline-block; padding: 12px 26px; font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px;">
                    Reset Password
                </a>
            </td>
        </tr>
    </table>

    <!-- Security Notice Banner -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; margin: 0 0 22px; border-collapse: separate;">
        <tr>
            <td style="padding: 16px 20px;">
                <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #b45309; margin-bottom: 4px;">
                    Link Expiry &amp; Security
                </div>
                <div style="font-size: 13px; line-height: 1.55; color: #78350f;">
                    This password reset link will expire in <strong>{{ $expireMinutes }} minutes</strong>. If you did not request a password reset, you can safely ignore this email &mdash; no changes have been made to your account.
                </div>
            </td>
        </tr>
    </table>

    <!-- Fallback URL Box -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; border-collapse: separate;">
        <tr>
            <td style="padding: 14px 16px; font-size: 12px; line-height: 1.55; color: #475569; word-break: break-all;">
                <strong style="color: #0f172a; display: block; margin-bottom: 4px;">Having trouble clicking the button?</strong>
                Copy and paste this URL into your web browser:<br>
                <a href="{{ $resetUrl }}" style="color: #0f764a; text-decoration: underline;">{{ $resetUrl }}</a>
            </td>
        </tr>
    </table>
@endsection
