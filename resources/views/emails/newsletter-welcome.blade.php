<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome — Dhauladhar Heights Resort</title>
</head>
<body style="margin:0;padding:0;background:#f4f6fa;font-family:'Segoe UI',Arial,sans-serif;color:#1d285c;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 8px 30px rgba(11,22,44,0.08);">
                    <tr>
                        <td style="background:#0b162c;padding:30px;text-align:center;border-bottom:3px solid #cf9a2c;">
                            <h1 style="margin:0;color:#ffffff;font-size:21px;letter-spacing:1.5px;text-transform:uppercase;">Dhauladhar Heights Resort</h1>
                            <p style="margin:6px 0 0;color:#cf9a2c;font-size:12px;letter-spacing:2px;text-transform:uppercase;">Himalayan Luxury & Serenity</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;text-align:center;">
                            <h2 style="margin:0 0 12px;color:#0b162c;">Welcome to Our Community!</h2>
                            <p style="margin:0 0 22px;font-size:15px;line-height:1.7;color:#475569;">
                                Thank you for subscribing with <strong>{{ $email }}</strong>. You'll be the first to receive seasonal Dharamshala getaway offers, destination wedding guides, and luxury stay packages.
                            </p>
                            <a href="{{ url('/rooms') }}" style="display:inline-block;background:#cf9a2c;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:6px;font-weight:600;font-size:14px;">Explore Rooms & Suites</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fafc;padding:18px;text-align:center;font-size:12px;color:#64748b;">
                            {{ config('resort.address') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
