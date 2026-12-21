<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:24px;background-color:#F1F5F9;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;margin:0 auto;background-color:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #CBD5E1;">
        <tr>
            <td style="background-color:#031A3E;padding:20px 26px;border-bottom:4px solid #FACC15;">
                <div style="font-size:22px;font-weight:800;letter-spacing:-0.02em;color:#FFFFFF;">
                    Kts<span style="color:#75E92E;">TechAi</span>
                </div>
                <div style="margin-top:6px;font-size:15px;font-weight:700;color:#FDE047;">
                    {{ $heading }}
                </div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 26px;">
                <p style="margin:0 0 16px;font-size:14px;color:#334155;">
                    {{ $intro }}
                </p>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                    @foreach ($rows as $label => $value)
                        <tr>
                            <td style="padding:10px 12px;width:36%;font-size:13px;font-weight:700;color:#031A3E;background-color:#F8FAFC;border:1px solid #E2E8F0;vertical-align:top;">
                                {{ $label }}
                            </td>
                            <td style="padding:10px 12px;font-size:13px;color:#1E293B;background-color:#FFFFFF;border:1px solid #E2E8F0;vertical-align:top;">
                                {{ $value }}
                            </td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding:14px 26px;background-color:#F8FAFC;border-top:1px solid #E2E8F0;font-size:12px;color:#64748B;">
                Sent automatically from KtsTechAi Website Security Mailer.
            </td>
        </tr>
    </table>
</body>
</html>
