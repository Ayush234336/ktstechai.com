<?php

namespace App\Services;

use App\Models\CampusProposal;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\StudentRegistration;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

class PhpMailerService
{
    /**
     * Send notification email for a popup modal enquiry submission.
     */
    public function sendEnquiryNotification(Enquiry $enquiry): bool
    {
        $rows = [
            'Submission Type' => 'Popup Enquiry Form',
            'Enquiry ID' => '#'.$enquiry->id,
            'Full Name' => $enquiry->full_name,
            'Phone Number' => $enquiry->mobile,
            'Email Address' => $enquiry->email ?: 'Not provided',
            'Highest Qualification' => $enquiry->qualification ?: 'Not specified',
            'Training Program' => $enquiry->course,
            'Message' => $enquiry->message ?: 'No message provided',
            'Submitted At' => $enquiry->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'IP Address' => $enquiry->ip_address ?? '-',
        ];

        return $this->sendSubmissionEmail(
            subject: 'New Website Enquiry - '.$enquiry->course,
            heading: 'New Training & Career Enquiry',
            intro: 'A visitor has submitted an enquiry from the KtsTechAi website popup form:',
            rows: $rows,
            replyToEmail: $enquiry->email,
            replyToName: $enquiry->full_name,
            context: ['type' => 'enquiry', 'record_id' => $enquiry->id],
        );
    }

    /**
     * Send notification email for a Contact Us page submission.
     */
    public function sendContactNotification(ContactMessage $contact): bool
    {
        $rows = [
            'Submission Type' => 'Contact Us Page',
            'Contact ID' => '#'.$contact->id,
            'Full Name' => $contact->full_name,
            'Mobile Number' => $contact->mobile,
            'Email Address' => $contact->email ?: 'Not provided',
            'Program / Course' => $contact->course,
            'Message' => $contact->message ?: 'No message provided',
            'Submitted At' => $contact->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'IP Address' => $contact->ip_address ?? '-',
        ];

        return $this->sendSubmissionEmail(
            subject: 'New Contact Message - '.$contact->course,
            heading: 'New Contact Us Message',
            intro: 'A visitor has submitted the Contact Us form on KtsTechAi:',
            rows: $rows,
            replyToEmail: $contact->email,
            replyToName: $contact->full_name,
            context: ['type' => 'contact', 'record_id' => $contact->id],
        );
    }

    /**
     * Send notification email for a Career Transformation Student Registration.
     */
    public function sendRegistrationNotification(StudentRegistration $registration): bool
    {
        $currentAddr = trim(implode(', ', array_filter([
            $registration->current_street_address,
            $registration->current_city,
            $registration->current_state,
            $registration->current_country,
            $registration->current_pin_code ? 'PIN: '.$registration->current_pin_code : null,
        ])));
        $permanentAddr = trim(implode(', ', array_filter([
            $registration->permanent_street_address,
            $registration->permanent_city,
            $registration->permanent_state,
            $registration->permanent_country,
            $registration->permanent_pin_code ? 'PIN: '.$registration->permanent_pin_code : null,
        ])));

        $rows = [
            'Submission Type' => 'Career Transformation - Student Registration',
            'Registration ID' => '#'.$registration->id,
            'Program / Course' => $registration->course,
            'Full Name' => $registration->full_name,
            'Date of Birth' => $registration->date_of_birth?->format('d M Y') ?? 'Not provided',
            'Primary Mobile' => $registration->mobile,
            'WhatsApp Number' => $registration->whatsapp_number ?: 'Not provided',
            'Secondary Mobile' => $registration->secondary_mobile ?: 'Not provided',
            'Primary Email' => $registration->email,
            'Secondary Email' => $registration->secondary_email ?: 'Not provided',
            'Graduation Qualification' => $registration->graduation_qualification ?: ($registration->qualification ?: 'Not specified'),
            'Graduation Passout Year' => $registration->graduation_passout_year ?: ($registration->passing_year ?: 'Not specified'),
            'Masters Qualification' => $registration->masters_qualification ?: 'Not applicable',
            'Masters Passout Year' => $registration->masters_passout_year ?: 'Not specified',
            'Father Name' => $registration->father_name ?: 'Not provided',
            'Guardian Name' => $registration->guardian_name ?: 'Not applicable',
            'Guardian Contact' => $registration->guardian_mobile ?: 'Not provided',
            'Guardian Relationship' => $registration->guardian_relationship ?: 'Not specified',
            'Current Address' => $currentAddr ?: ($registration->address ?: 'Not provided'),
            'Permanent Address' => $permanentAddr ?: 'Not provided',
            'Heard About Us' => trim(($registration->heard_about ?: '-').($registration->heard_other ? ' ('.$registration->heard_other.')' : '')),
            'Reference (Email / Old Candidate)' => $registration->reference_contact ?: 'Not provided',
            'Student Photo Uploaded' => $registration->photo_path ? 'Yes (stored privately)' : 'No',
            'Submitted At' => $registration->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'IP Address' => $registration->ip_address ?? '-',
        ];

        return $this->sendSubmissionEmail(
            subject: 'New Student Registration - '.$registration->course,
            heading: 'Career Transformation Program Registration',
            intro: 'A student has submitted the Career Transformation Registration form:',
            rows: $rows,
            replyToEmail: $registration->email,
            replyToName: $registration->full_name,
            context: ['type' => 'student_registration', 'record_id' => $registration->id],
        );
    }

    /**
     * Send notification email for a Six Month Live Projects Campus Proposal request.
     */
    public function sendCampusProposalNotification(CampusProposal $proposal): bool
    {
        $rows = [
            'Submission Type' => 'Six Month Live Projects Proposal',
            'Proposal ID' => '#'.$proposal->id,
            'Full Name' => $proposal->full_name,
            'Email Address' => $proposal->email,
            'Mobile Number' => $proposal->mobile,
            'College / University' => $proposal->college,
            'Current Status' => $proposal->current_status,
            'Program of Interest' => $proposal->program,
            'Students Interested' => $proposal->student_count ?: 'Not specified',
            'Submitted At' => $proposal->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'IP Address' => $proposal->ip_address ?? '-',
        ];

        return $this->sendSubmissionEmail(
            subject: 'New Campus Live Projects Proposal - '.$proposal->college,
            heading: 'Six Month Live Projects Registration',
            intro: 'A visitor has registered for the Six Month Live Projects program:',
            rows: $rows,
            replyToEmail: $proposal->email,
            replyToName: $proposal->full_name,
            context: ['type' => 'campus_proposal', 'record_id' => $proposal->id],
        );
    }

    /**
     * Build a security-hardened PHPMailer instance for the given submission payload.
     *
     * @param  array<string, string>  $rows
     *
     * @throws PHPMailerException
     */
    public function buildMailer(
        string $subject,
        string $heading,
        string $intro,
        array $rows,
        ?string $replyToEmail = null,
        ?string $replyToName = null,
    ): PHPMailer {
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = (string) config('mail.phpmailer.host', 'smtp.gmail.com');
        $mail->Port = (int) config('mail.phpmailer.port', 587);
        $mail->Timeout = max(3, (int) config('mail.phpmailer.timeout', 10));
        $mail->SMTPAuth = true;
        $mail->Username = (string) config('mail.phpmailer.username', '');
        $mail->Password = (string) config('mail.phpmailer.password', '');

        $encryption = strtolower(trim((string) config('mail.phpmailer.encryption', 'tls')));
        if ($encryption === 'ssl' || $encryption === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($encryption === 'tls' || $encryption === 'starttls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $mail->SMTPSecure = '';
            $mail->SMTPAutoTLS = false;
        }

        // Strict TLS peer verification
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ],
        ];

        $fromAddress = $this->sanitizeEmail((string) config('mail.from.address', 'info@ktstechai.com')) ?? 'info@ktstechai.com';
        $fromName = $this->stripHeaderBreaks((string) config('mail.from.name', 'KtsTechAi'));
        $toAddress = $this->sanitizeEmail((string) config('mail.to.address', $fromAddress)) ?? $fromAddress;
        $toName = $this->stripHeaderBreaks((string) config('mail.to.name', 'KtsTechAi'));

        // Always send From our authenticated domain address (prevents spoofing / SPF failures)
        $mail->setFrom($fromAddress, $fromName);
        $mail->addAddress($toAddress, $toName);

        // Safely attach visitor email only as Reply-To after strict header-injection & RFC checks
        $safeReplyTo = $this->sanitizeEmail($replyToEmail);
        if ($safeReplyTo !== null) {
            $safeReplyName = $this->stripHeaderBreaks((string) ($replyToName ?? 'Website Visitor'));
            $mail->addReplyTo($safeReplyTo, $safeReplyName);
        }

        $mail->isHTML(true);
        $mail->Subject = $this->stripHeaderBreaks($subject);
        $mail->Body = view('emails.submission', [
            'heading' => $heading,
            'intro' => $intro,
            'rows' => $rows,
        ])->render();
        $mail->AltBody = $this->buildPlainTextBody($heading, $intro, $rows);

        return $mail;
    }

    /**
     * Dispatch email via PHPMailer without ever crashing the user form response or leaking secrets.
     *
     * @param  array<string, string>  $rows
     * @param  array<string, int|string>  $context
     */
    protected function sendSubmissionEmail(
        string $subject,
        string $heading,
        string $intro,
        array $rows,
        ?string $replyToEmail = null,
        ?string $replyToName = null,
        array $context = [],
    ): bool {
        if (! $this->isSmtpConfigured()) {
            Log::info('PHPMailer notification skipped (SMTP credentials not yet enabled)', $context);

            return false;
        }

        try {
            $mailer = $this->buildMailer($subject, $heading, $intro, $rows, $replyToEmail, $replyToName);
            $mailer->send();

            Log::info('PHPMailer notification sent successfully', $context);

            return true;
        } catch (PHPMailerException $e) {
            Log::warning('PHPMailer delivery failed', array_merge($context, [
                'error' => $e->getMessage(),
            ]));

            return false;
        } catch (\Throwable $e) {
            Log::warning('PHPMailer unexpected failure', array_merge($context, [
                'exception' => $e::class,
            ]));

            return false;
        }
    }

    protected function isSmtpConfigured(): bool
    {
        if (! (bool) config('mail.phpmailer.enabled', false)) {
            return false;
        }

        $host = trim((string) config('mail.phpmailer.host', ''));
        $username = trim((string) config('mail.phpmailer.username', ''));
        $password = trim((string) config('mail.phpmailer.password', ''));
        $to = $this->sanitizeEmail((string) config('mail.to.address', ''));

        return $host !== '' && $username !== '' && $password !== '' && $to !== null;
    }

    /**
     * Prevent email header injection by removing CR/LF/NUL characters.
     */
    private function stripHeaderBreaks(string $value): string
    {
        return trim((string) preg_replace('/[\r\n\0]+/', ' ', $value));
    }

    private function sanitizeEmail(?string $email): ?string
    {
        if ($email === null) {
            return null;
        }

        $clean = trim($email);
        if ($clean === '' || preg_match('/[\r\n\0]/', $clean) === 1) {
            return null;
        }

        if (filter_var($clean, FILTER_VALIDATE_EMAIL) === false || ! PHPMailer::validateAddress($clean)) {
            return null;
        }

        return $clean;
    }

    /**
     * @param  array<string, string>  $rows
     */
    private function buildPlainTextBody(string $heading, string $intro, array $rows): string
    {
        $lines = [$heading, str_repeat('=', strlen($heading)), '', $intro, ''];
        foreach ($rows as $label => $value) {
            $lines[] = "{$label}: {$value}";
        }

        return implode("\n", $lines);
    }
}
