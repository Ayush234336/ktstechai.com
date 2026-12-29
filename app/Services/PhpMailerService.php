<?php

namespace App\Services;

use App\Models\CampusProposal;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\ProjectConsultation;
use App\Models\StudentRegistration;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

class PhpMailerService
{
    public function __construct(
        private readonly RegistrationPdfService $registrationPdfService,
    ) {}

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
            'Enquiry Type' => $contact->enquiry_type ?: 'Not specified',
            'Program / Service' => $contact->course,
            'Preferred Contact Mode' => $contact->preferred_contact_mode ?: 'Not specified',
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
     * Send notification email with attached PDF and View/Download links for Career Transformation registration.
     */
    public function sendRegistrationNotification(
        StudentRegistration $registration,
        ?string $viewUrl = null,
        ?string $downloadUrl = null,
    ): bool {
        $context = ['type' => 'student_registration', 'record_id' => $registration->id];
        if (! $this->isSmtpConfigured()) {
            Log::info('PHPMailer notification skipped (SMTP credentials not yet enabled)', $context);

            return false;
        }

        try {
            $mailer = $this->buildRegistrationMailer($registration, $viewUrl, $downloadUrl);
            $mailer->send();

            Log::info('PHPMailer registration notification sent successfully', $context);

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

    /**
     * Build the Career Transformation registration PHPMailer instance with custom subject, body, buttons & PDF attachment.
     *
     * @throws PHPMailerException
     */
    public function buildRegistrationMailer(
        StudentRegistration $registration,
        ?string $viewUrl = null,
        ?string $downloadUrl = null,
    ): PHPMailer {
        $recordData = $this->registrationPdfService->buildRecordData($registration);
        $safeProgram = $this->stripHeaderBreaks($registration->course);
        $safeStudent = $this->stripHeaderBreaks($recordData['student_name']);
        $subject = "New Registration | {$safeStudent} | {$safeProgram}";

        $mail = $this->createConfiguredMailer($subject, $registration->email, $recordData['student_name']);
        $pdfFilename = $this->registrationPdfService->buildFilename($registration);
        $pdfBytes = $this->registrationPdfService->renderPdf($registration);

        $mail->Body = view('emails.registration-notification', [
            'subject' => $subject,
            'viewUrl' => $viewUrl,
            'downloadUrl' => $downloadUrl,
            'pdfFilename' => $pdfFilename,
        ])->render();

        $altLines = [
            'Dear KtsTechAi Team,',
            '',
            'A new student registration has been successfully submitted through the Career Transformation Program.',
            '',
            "Please find the attached PDF containing the student's complete registration details for your review and records.",
            '',
            'Please review the attached registration document and proceed with the necessary follow-up.',
            '',
            'Best Regards,',
            'KtsTechAi',
            'Career Transformation Program',
            'info@ktstechai.com',
        ];
        if ($viewUrl !== null && $viewUrl !== '') {
            $altLines[] = '';
            $altLines[] = 'View Registration: '.$viewUrl;
        }
        if ($downloadUrl !== null && $downloadUrl !== '') {
            $altLines[] = 'Download PDF: '.$downloadUrl;
        }

        $mail->AltBody = implode("\n", $altLines);
        $mail->addStringAttachment($pdfBytes, $pdfFilename, PHPMailer::ENCODING_BASE64, 'application/pdf');

        return $mail;
    }

    /**
     * Send confirmation email directly to the student after Career Transformation registration.
     */
    public function sendStudentRegistrationConfirmation(StudentRegistration $registration): bool
    {
        $context = ['type' => 'student_registration_confirmation', 'record_id' => $registration->id];
        if (! $this->isSmtpConfigured()) {
            Log::info('PHPMailer student confirmation skipped (SMTP credentials not yet enabled)', $context);

            return false;
        }

        try {
            $mailer = $this->buildStudentRegistrationMailer($registration);
            $mailer->send();

            Log::info('PHPMailer student confirmation email sent successfully', $context);

            return true;
        } catch (PHPMailerException $e) {
            Log::warning('PHPMailer student confirmation delivery failed', array_merge($context, [
                'error' => $e->getMessage(),
            ]));

            return false;
        } catch (\Throwable $e) {
            Log::warning('PHPMailer student confirmation unexpected failure', array_merge($context, [
                'exception' => $e::class,
            ]));

            return false;
        }
    }

    /**
     * Build the student-facing Career Transformation confirmation PHPMailer instance.
     *
     * @throws PHPMailerException
     */
    public function buildStudentRegistrationMailer(StudentRegistration $registration): PHPMailer
    {
        $recordData = $this->registrationPdfService->buildRecordData($registration);
        $firstLast = trim(((string) ($registration->first_name ?? '')).' '.((string) ($registration->last_name ?? '')));
        $studentName = $firstLast !== '' ? $firstLast : $recordData['student_name'];

        $subject = 'Registration Confirmed | Welcome to KtsTechAi Career Transformation Program';
        $replyAddress = (string) config('mail.from.address', 'info@ktstechai.com');

        $mail = $this->createConfiguredMailer(
            subject: $subject,
            replyToEmail: $replyAddress,
            replyToName: 'KtsTechAi',
            recipientEmail: $registration->email,
            recipientName: $studentName,
        );

        $registrationCode = (string) $recordData['reference_code'];
        $selectedProgram = (string) $recordData['selected_program'];
        $preferredTrainingMode = (string) $recordData['preferred_training_mode'];
        $submissionDate = (string) $recordData['submission_date'];

        $mail->Body = view('emails.student-registration-confirmation', [
            'subject' => $subject,
            'studentName' => $studentName,
            'registrationCode' => $registrationCode,
            'selectedProgram' => $selectedProgram,
            'preferredTrainingMode' => $preferredTrainingMode,
            'submissionDate' => $submissionDate,
        ])->render();

        $mail->AltBody = implode("\n", [
            "Dear {$studentName},",
            '',
            'Congratulations! Your registration has been successfully submitted.',
            '',
            'Thank you for choosing KtsTechAi as your career development partner. We are delighted to have you register for our Career Transformation Program.',
            '',
            'Here are your registration details:',
            '',
            "Registration ID: {$registrationCode}",
            "Program Selected: {$selectedProgram}",
            "Preferred Training Mode: {$preferredTrainingMode}",
            "Registration Date: {$submissionDate}",
            '',
            "What's Next?",
            '',
            '1. Our team will review your registration details.',
            '2. Our team may contact you regarding the selected program and further formalities.',
            '3. You will receive relevant program updates and guidance.',
            '',
            'Important: Please keep your Registration ID safe for all future communication with KtsTechAi.',
            '',
            'We appreciate your interest in KtsTechAi and look forward to supporting your learning journey and career aspirations.',
            '',
            'Warm Regards,',
            '',
            'Team KtsTechAi',
            'Career Transformation Program',
            '',
            'https://www.ktstechai.com',
            'info@ktstechai.com',
            '+91 7048993705',
            '',
            'Building Skills. Empowering Careers. Creating Opportunities.',
        ]);

        return $mail;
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
     * Send notification email for a Project Consultation modal request.
     */
    public function sendConsultationNotification(ProjectConsultation $consultation): bool
    {
        $rows = [
            'Submission Type' => 'Project Consultation Request',
            'Consultation ID' => '#'.$consultation->id,
            'Full Name' => $consultation->full_name,
            'Email Address' => $consultation->email,
            'Phone Number' => $consultation->mobile,
            'Organization / Company' => $consultation->organization,
            'Project Type / Area of Interest' => $consultation->project_type,
            'Estimated Timeline' => $consultation->estimated_timeline ?: 'Not specified',
            'Budget Range' => $consultation->budget_range ?: 'Not specified',
            'Project Details / Requirements' => $consultation->project_details,
            'Submitted At' => $consultation->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'IP Address' => $consultation->ip_address ?? '-',
        ];

        return $this->sendSubmissionEmail(
            subject: 'New Project Consultation | '.$consultation->project_type.' | '.$consultation->full_name,
            heading: 'New Project Consultation Request',
            intro: 'A visitor has requested a project consultation from the Services page:',
            rows: $rows,
            replyToEmail: $consultation->email,
            replyToName: $consultation->full_name,
            context: ['type' => 'project_consultation', 'record_id' => $consultation->id],
        );
    }

    /**
     * Build a security-hardened PHPMailer instance for standard key-value submission emails.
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
        $mail = $this->createConfiguredMailer($subject, $replyToEmail, $replyToName);

        $mail->Body = view('emails.submission', [
            'heading' => $heading,
            'intro' => $intro,
            'rows' => $rows,
        ])->render();
        $mail->AltBody = $this->buildPlainTextBody($heading, $intro, $rows);

        return $mail;
    }

    /**
     * Initialize a configured PHPMailer SMTP client with strict TLS & header-injection protection.
     *
     * @throws PHPMailerException
     */
    protected function createConfiguredMailer(
        string $subject,
        ?string $replyToEmail = null,
        ?string $replyToName = null,
        ?string $recipientEmail = null,
        ?string $recipientName = null,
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
        if ($recipientEmail !== null) {
            $safeRecipient = $this->sanitizeEmail($recipientEmail);
            if ($safeRecipient === null) {
                throw new PHPMailerException('Invalid recipient email address.');
            }
            $toAddress = $safeRecipient;
            $toName = $this->stripHeaderBreaks((string) ($recipientName ?? 'Student'));
        } else {
            $toAddress = $this->sanitizeEmail((string) config('mail.to.address', $fromAddress)) ?? $fromAddress;
            $toName = $this->stripHeaderBreaks((string) config('mail.to.name', 'KtsTechAi'));
        }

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
