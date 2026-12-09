<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>@yield('title', 'Barangay Bagong Nayon 1 HOA')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; -webkit-font-smoothing: antialiased;">
    @hasSection('preheader')
        <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all; font-size: 1px; line-height: 1px; color: #f1f5f9;">
            @yield('preheader')
        </div>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f1f5f9; width: 100%; border-collapse: collapse;">
        <tr>
            <td align="center" style="padding: 32px 16px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; border-collapse: separate;">
                    <!-- Top Brand Accent Strip -->
                    <tr>
                        <td style="height: 5px; line-height: 5px; font-size: 0; background-color: @yield('accent_color', '#f59e0b');">&nbsp;</td>
                    </tr>

                    <!-- Editorial Header -->
                    <tr>
                        <td style="background-color: @yield('header_bg', '#0f764a'); padding: 28px 32px; color: #ffffff;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse;">
                                <tr>
                                    <td style="font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #d1fae5; padding-bottom: 8px;">
                                        Barangay Bagong Nayon 1 HOA
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 24px; line-height: 1.25; font-weight: 700; letter-spacing: -0.02em; color: #ffffff; padding: 0;">
                                        @yield('header_title')
                                    </td>
                                </tr>
                                @hasSection('header_subtitle')
                                    <tr>
                                        <td style="font-size: 13px; line-height: 1.5; color: #ecfdf5; padding-top: 6px;">
                                            @yield('header_subtitle')
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    <!-- Main Body Content -->
                    <tr>
                        <td style="padding: 32px; font-size: 14px; line-height: 1.65; color: #334155;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- Branded Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse;">
                                <tr>
                                    <td style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 700; letter-spacing: -0.01em; color: #0f172a; padding-bottom: 6px;">
                                        Barangay Bagong Nayon 1 Homeowners Association
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px; line-height: 1.6; color: #64748b; padding-bottom: 10px;">
                                        BN1HOA Office, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal<br>
                                        Mon&ndash;Fri: 8:00 AM &ndash; 5:00 PM &middot; Sat: 8:00 AM &ndash; 12:00 NN<br>
                                        Tel: <a href="tel:0281234567" style="color: #0f764a; text-decoration: none;">(02) 8123 4567</a> &middot;
                                        Email: <a href="mailto:bagongnayon1hoa@gmail.com" style="color: #0f764a; text-decoration: none;">bagongnayon1hoa@gmail.com</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 11px; line-height: 1.5; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 12px;">
                                        This is an official notification from the BN1 HOA Service Portal. Please do not reply directly to this automated email.
                                        &copy; {{ date('Y') }} Barangay Bagong Nayon 1 HOA.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
