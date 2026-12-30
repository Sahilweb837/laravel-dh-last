<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You — Dhauladhar Heights Resort</title>
</head>
<body style="margin:0;padding:0;background:#f4f6fa;font-family:'Segoe UI',Arial,sans-serif;color:#1d285c;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 8px 30px rgba(11,22,44,0.08);">
                    <tr>
                        <td style="background:#0b162c;padding:32px;text-align:center;border-bottom:3px solid #cf9a2c;">
                            <h1 style="margin:0;color:#ffffff;font-size:22px;letter-spacing:1.5px;text-transform:uppercase;">Dhauladhar Heights Resort</h1>
                            <p style="margin:8px 0 0;color:#cf9a2c;font-size:12px;letter-spacing:2px;text-transform:uppercase;">Dharamshala · Himachal Pradesh</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:34px 32px;">
                            <h2 style="margin:0 0 12px;font-size:20px;color:#0b162c;">Dear {{ $inquiry->name }},</h2>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#475569;">
                                Thank you for reaching out to <strong>Dhauladhar Heights Resort</strong>. We have received your {{ $inquiry->type }} inquiry and our dedicated hospitality team will get back to you shortly with personalized assistance.
                            </p>
                            <div style="background:#f8fafc;border-left:4px solid #cf9a2c;padding:16px 20px;border-radius:4px;margin:24px 0;font-size:14px;color:#334155;">
                                <strong>Your Message:</strong><br>
                                <span style="white-space:pre-line;">{{ $inquiry->message }}</span>
                            </div>
                            <p style="margin:0 0 8px;font-size:14px;color:#475569;">For immediate reservations or wedding inquiries, feel free to call us directly:</p>
                            <p style="margin:0 0 24px;font-size:16px;font-weight:700;color:#0b162c;">
                                {{ config('resort.phone_primary') }} &nbsp;|&nbsp; {{ config('resort.phone_secondary') }}
                            </p>
                            <div style="text-align:center;">
                                <a href="{{ config('resort.booking_url') }}" style="display:inline-block;background:#cf9a2c;color:#ffffff;text-decoration:none;padding:13px 30px;border-radius:6px;font-weight:600;font-size:14px;">Book Your Stay Online</a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#0b162c;padding:22px 32px;text-align:center;font-size:12px;color:#cbd5e1;">
                            {{ config('resort.address') }}<br>
                            © {{ date('Y') }} Dhauladhar Heights Resort. All Rights Reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
