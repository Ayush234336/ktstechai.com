<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $subject }}</title>
</head>
<body style="margin:0;padding:24px;background-color:#F1F5F9;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;margin:0 auto;background-color:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #CBD5E1;">
        <tr>
            <td style="background-color:#044C54;padding:20px 26px;border-bottom:4px solid #22D3EE;">
                <div style="font-size:22px;font-weight:800;letter-spacing:-0.02em;color:#FFFFFF;">
                    <span style="color:#38BDF8;">Kts</span><span style="color:#4ADE80;">TechAi</span>
                </div>
                <div style="margin-top:6px;font-size:14px;font-weight:700;color:#E0F2FE;">
                    Career Transformation Program &ndash; New Student Registration
                </div>
            </td>
        </tr>
        <tr>
            <td style="padding:26px;font-size:14px;line-height:1.7;color:#1E293B;">
                <p style="margin:0 0 14px;">Dear KtsTechAi Team,</p>

                <p style="margin:0 0 14px;">
                    A new student registration has been successfully submitted through the Career Transformation Program.
                </p>

                <p style="margin:0 0 14px;">
                    Please find the attached PDF containing the student&rsquo;s complete registration details for your review and records.
                </p>

                <p style="margin:0 0 20px;">
                    Please review the attached registration document and proceed with the necessary follow-up.
                </p>

                <p style="margin:0 0 22px;">
                    Best Regards,<br>
                    <strong>KtsTechAi</strong><br>
                    Career Transformation Program<br>
                    <a href="mailto:info@ktstechai.com" style="color:#085D66;text-decoration:none;">info@ktstechai.com</a>
                </p>

                @if (! empty($viewUrl) || ! empty($downloadUrl))
                    <table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:8px;">
                        <tr>
                            @if (! empty($viewUrl))
                                <td style="padding-right:12px;">
                                    <a href="{{ $viewUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:11px 22px;background-color:#085D66;color:#FFFFFF;font-size:13px;font-weight:700;text-decoration:none;border-radius:999px;">
                                        View
                                    </a>
                                </td>
                            @endif
                            @if (! empty($downloadUrl))
                                <td>
                                    <a href="{{ $downloadUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:11px 22px;background-color:#0D9488;color:#FFFFFF;font-size:13px;font-weight:700;text-decoration:none;border-radius:999px;">
                                        Download
                                    </a>
                                </td>
                            @endif
                        </tr>
                    </table>
                @endif
            </td>
        </tr>
        <tr>
            <td style="padding:14px 26px;background-color:#F8FAFC;border-top:1px solid #E2E8F0;font-size:12px;color:#64748B;">
                Please check the attached registration PDF file ({{ $pdfFilename }}) or use the View / Download buttons above.
            </td>
        </tr>
    </table>
</body>
</html>
