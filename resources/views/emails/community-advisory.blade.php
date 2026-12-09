@extends('emails.layout')

@section('title', ($advisory->is_urgent ? '[URGENT] ' : '') . $advisory->title . ' — BN1 HOA')

@section('preheader')
    {{ $advisory->summary ?: 'Official community advisory from Barangay Bagong Nayon 1 HOA.' }}
@endsection

@section('accent_color', $advisory->is_urgent ? '#dc2626' : '#f59e0b')

@section('header_bg', $advisory->is_urgent ? '#991b1b' : '#0f764a')

@section('header_title', $advisory->is_urgent ? 'Urgent Community Advisory' : 'Community Advisory')

@section('header_subtitle')
    {{ $advisory->category_label }} &middot; {{ $advisory->reference_code }}@if ($advisory->formatted_date) &middot; {{ $advisory->formatted_date }}@endif
@endsection

@section('content')
    @php
        $cleanContent = trim(html_entity_decode(strip_tags(str_replace(
            ['</p>', '</div>', '</li>', '<br>', '<br/>', '<br />'],
            ["\n\n", "\n", "\n", "\n", "\n", "\n"],
            (string) ($advisory->content ?? '')
        )), ENT_QUOTES, 'UTF-8'));
        $cleanContent = preg_replace("/\n{3,}/", "\n\n", $cleanContent) ?? $cleanContent;
    @endphp

    <!-- Category / Urgency Pill (Above Greeting) -->
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 0 18px; border-collapse: collapse;">
        <tr>
            <td>
                <span style="display: inline-block; background-color: {{ $advisory->is_urgent ? '#fee2e2' : '#ecfdf5' }}; color: {{ $advisory->is_urgent ? '#b91c1c' : '#047857' }}; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 5px 12px; border-radius: 999px;">
                    {{ $advisory->is_urgent ? 'Urgent Notice · ' . $advisory->category_label : $advisory->category_label }}
                </span>
            </td>
        </tr>
    </table>

    <p style="margin: 0 0 22px; font-size: 15px; color: #334155;">
        Mabuhay, <strong style="color: #0f172a;">{{ $recipientName }}</strong>,
    </p>

    <!-- Subject -->
    <div style="margin: 0 0 18px;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 6px;">
            Subject
        </div>
        <h2 style="margin: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 20px; line-height: 1.35; font-weight: 700; letter-spacing: -0.02em; color: #0f172a;">
            {{ $advisory->title }}
        </h2>
    </div>

    <!-- Content -->
    <div style="margin: 0 0 22px;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 8px;">
            Content
        </div>

        @if ($advisory->summary)
            <p style="margin: 0 0 {{ $cleanContent !== '' && $cleanContent !== trim((string) $advisory->summary) ? '14px' : '0' }}; font-size: 15px; line-height: 1.6; font-weight: 600; color: #1e293b;">
                {{ $advisory->summary }}
            </p>
        @endif

        @if ($cleanContent !== '' && $cleanContent !== trim((string) $advisory->summary))
            <div style="margin: 0; font-size: 14px; line-height: 1.7; color: #334155;">
                {!! nl2br(e($cleanContent)) !!}
            </div>
        @endif
    </div>

    @if ($advisory->affected_areas || $advisory->schedule_details)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: {{ $advisory->is_urgent ? '#fef2f2' : '#f8fafc' }}; border-left: 4px solid {{ $advisory->is_urgent ? '#dc2626' : '#f59e0b' }}; border-radius: 6px; margin: 0 0 22px; border-collapse: separate;">
            <tr>
                <td style="padding: 16px 18px; font-size: 13px; line-height: 1.6; color: #334155;">
                    @if ($advisory->affected_areas)
                        <div style="margin-bottom: {{ $advisory->schedule_details ? '8px' : '0' }};">
                            <strong style="color: #0f172a;">Affected Areas:</strong> {{ $advisory->affected_areas }}
                        </div>
                    @endif
                    @if ($advisory->schedule_details)
                        <div>
                            <strong style="color: #0f172a;">Schedule:</strong> {{ $advisory->schedule_details }}
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    @endif

    <!-- Primary CTA -->
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 24px 0 20px;">
        <tr>
            <td align="center" style="border-radius: 8px; background-color: {{ $advisory->is_urgent ? '#b91c1c' : '#0f764a' }};">
                <a href="{{ route('public.advisories') }}" style="display: inline-block; padding: 12px 24px; font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px;">
                    Read Full Advisory
                </a>
            </td>
        </tr>
    </table>

    <p style="margin: 0; font-size: 12px; color: #64748b;">
        Issued by <strong style="color: #475569;">{{ $advisory->issuing_office ?? 'BN1 HOA Administration' }}</strong>.
    </p>
@endsection
