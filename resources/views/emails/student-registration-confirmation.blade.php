<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
</head>
<body style="margin: 0; padding: 24px 16px; background-color: #f8fafc; font-family: Arial, Helvetica, sans-serif; color: #1f2937;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width: 680px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
        <tr>
            <td style="padding: 28px 30px; font-size: 14px; line-height: 1.65; color: #1f2937;">
                <p style="margin: 0 0 14px;">Dear {{ $studentName }},</p>

                <p style="margin: 0 0 14px;">Congratulations! Your registration has been successfully submitted.</p>

                <p style="margin: 0 0 14px;">
                    Thank you for choosing KtsTechAi as your career development partner. We are delighted to have you register for our Career Transformation Program.
                </p>

                <p style="margin: 0 0 12px;">Here are your registration details:</p>

                <p style="margin: 0 0 6px;"><strong>Registration ID:</strong> {{ $registrationCode }}</p>
                <p style="margin: 0 0 6px;"><strong>Program Selected:</strong> {{ $selectedProgram }}</p>
                <p style="margin: 0 0 6px;"><strong>Preferred Training Mode:</strong> {{ $preferredTrainingMode }}</p>
                <p style="margin: 0 0 16px;"><strong>Registration Date:</strong> {{ $submissionDate }}</p>

                <p style="margin: 0 0 10px;"><strong>What's Next?</strong></p>
                <ol style="margin: 0 0 16px; padding-left: 20px; color: #1f2937;">
                    <li style="margin-bottom: 4px;">Our team will review your registration details.</li>
                    <li style="margin-bottom: 4px;">Our team may contact you regarding the selected program and further formalities.</li>
                    <li>You will receive relevant program updates and guidance.</li>
                </ol>

                <p style="margin: 0 0 14px;">
                    <strong>Important:</strong> Please keep your Registration ID safe for all future communication with KtsTechAi.
                </p>

                <p style="margin: 0 0 16px;">
                    We appreciate your interest in KtsTechAi and look forward to supporting your learning journey and career aspirations.
                </p>

                <p style="margin: 0 0 12px;">Warm Regards,</p>

                <p style="margin: 0 0 14px;">
                    <strong>Team KtsTechAi</strong><br>
                    Career Transformation Program
                </p>

                <p style="margin: 0 0 4px;">
                    &#127760; <a href="https://www.ktstechai.com" style="color: #0d6efd; text-decoration: underline;">https://www.ktstechai.com</a>
                </p>
                <p style="margin: 0 0 4px;">
                    &#128231; <a href="mailto:info@ktstechai.com" style="color: #0d6efd; text-decoration: underline;">info@ktstechai.com</a>
                </p>
                <p style="margin: 0 0 16px;">
                    &#128222; <a href="tel:+917048993705" style="color: #1f2937; text-decoration: none;">+91 7048993705</a>
                </p>

                <p style="margin: 0; font-size: 13px; color: #374151;">
                    Building Skills. Empowering Careers. Creating Opportunities.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
