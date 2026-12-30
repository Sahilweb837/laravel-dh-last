<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Inquiry — Dhauladhar Heights Resort</title>
</head>
<body style="margin:0;padding:0;background:#f4f6fa;font-family:'Segoe UI',Arial,sans-serif;color:#1d285c;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 8px 30px rgba(11,22,44,0.08);">
                    <tr>
                        <td style="background:#0b162c;padding:28px 32px;text-align:center;border-bottom:3px solid #cf9a2c;">
                            <h1 style="margin:0;color:#ffffff;font-size:20px;letter-spacing:1.5px;text-transform:uppercase;">Dhauladhar Heights Resort</h1>
                            <p style="margin:6px 0 0;color:#cf9a2c;font-size:12px;letter-spacing:2px;text-transform:uppercase;">New {{ strtoupper($inquiry->type) }} Inquiry</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 20px;font-size:15px;color:#334155;">You have received a new inquiry from your website. Here are the details:</p>
                            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;font-size:14px;">
                                <tr style="background:#f8fafc;">
                                    <td width="35%" style="font-weight:600;border-bottom:1px solid #e2e8f0;">Guest Name</td>
                                    <td style="border-bottom:1px solid #e2e8f0;">{{ $inquiry->name }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:600;border-bottom:1px solid #e2e8f0;">Email</td>
                                    <td style="border-bottom:1px solid #e2e8f0;"><a href="mailto:{{ $inquiry->email }}" style="color:#1d285c;">{{ $inquiry->email }}</a></td>
                                </tr>
                                <tr style="background:#f8fafc;">
                                    <td style="font-weight:600;border-bottom:1px solid #e2e8f0;">Phone</td>
                                    <td style="border-bottom:1px solid #e2e8f0;">{{ $inquiry->phone ?: 'N/A' }}</td>
                                </tr>
                                @if($inquiry->subject)
                                <tr>
                                    <td style="font-weight:600;border-bottom:1px solid #e2e8f0;">Subject</td>
                                    <td style="border-bottom:1px solid #e2e8f0;">{{ $inquiry->subject }}</td>
                                </tr>
                                @endif
                                @if($inquiry->room_type)
                                <tr style="background:#f8fafc;">
                                    <td style="font-weight:600;border-bottom:1px solid #e2e8f0;">Room Type</td>
                                    <td style="border-bottom:1px solid #e2e8f0;">{{ $inquiry->room_type }}</td>
                                </tr>
                                @endif
                                @if($inquiry->check_in)
                                <tr>
                                    <td style="font-weight:600;border-bottom:1px solid #e2e8f0;">Stay Dates</td>
                                    <td style="border-bottom:1px solid #e2e8f0;">{{ $inquiry->check_in->format('d M Y') }} → {{ $inquiry->check_out?->format('d M Y') ?? 'N/A' }}</td>
                                </tr>
                                @endif
                                @if($inquiry->event_date)
                                <tr style="background:#f8fafc;">
                                    <td style="font-weight:600;border-bottom:1px solid #e2e8f0;">Event Date</td>
                                    <td style="border-bottom:1px solid #e2e8f0;">{{ $inquiry->event_date->format('d M Y') }}</td>
                                </tr>
                                @endif
                                @if($inquiry->guests)
                                <tr>
                                    <td style="font-weight:600;border-bottom:1px solid #e2e8f0;">Guests</td>
                                    <td style="border-bottom:1px solid #e2e8f0;">{{ $inquiry->guests }}</td>
                                </tr>
                                @endif
                                <tr style="background:#f8fafc;">
                                    <td style="font-weight:600;vertical-align:top;">Message</td>
                                    <td style="white-space:pre-line;">{{ $inquiry->message }}</td>
                                </tr>
                            </table>
                            <div style="margin-top:28px;text-align:center;">
                                <a href="{{ url('/admin/inquiries') }}" style="display:inline-block;background:#cf9a2c;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:6px;font-weight:600;font-size:14px;">View in Admin Panel</a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fafc;padding:18px 32px;text-align:center;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;">
                            Submitted on {{ $inquiry->created_at?->format('d M Y, h:i A') }} · IP: {{ $inquiry->ip_address ?: 'unknown' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
