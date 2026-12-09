@extends('emails.layout')

@section('title', "Re: [{$inquiry->reference_code}] {$inquiry->topic} — BN1 HOA")

@section('preheader')
    Response from Barangay Bagong Nayon 1 HOA regarding your inquiry ({{ $inquiry->reference_code }}).
@endsection

@section('header_title', 'Response to Your Inquiry')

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

    <p style="margin: 0 0 18px; font-size: 15px; color: #334155;">
        Mabuhay, <strong style="color: #0f172a;">{{ $inquiry->name }}</strong>,
    </p>

    <div style="margin: 0 0 24px;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 8px;">
            Response from BN1 HOA Office
        </div>
        <div style="margin: 0; font-size: 14px; line-height: 1.7; color: #1e293b;">{!! nl2br(e(trim($replyMessage))) !!}</div>
    </div>

    <div style="margin: 0 0 22px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 6px;">
            Your Original Inquiry ({{ $inquiry->reference_code }})
        </div>
        <div style="margin: 0; font-size: 13px; line-height: 1.65; color: #64748b;">{!! nl2br(e(trim($inquiry->message))) !!}</div>
    </div>

    <p style="margin: 0; font-size: 12px; color: #64748b;">
        Answered by <strong style="color: #475569;">{{ $responderName }}</strong>. If you need further assistance, please call <a href="tel:0281234567" style="color: #0f764a; text-decoration: none;">(02) 8123 4567</a> or reply to <a href="mailto:bagongnayon1hoa@gmail.com" style="color: #0f764a; text-decoration: none;">bagongnayon1hoa@gmail.com</a>.
    </p>
@endsection
