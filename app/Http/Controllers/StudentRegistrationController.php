<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRegistrationRequest;
use App\Models\StudentRegistration;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use App\Services\RegistrationPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class StudentRegistrationController extends Controller
{
    public function create(): View
    {
        return view('pages.career-registration');
    }

    public function store(
        StoreStudentRegistrationRequest $request,
        CaptchaService $captchaService,
        PhpMailerService $mailer,
    ): RedirectResponse {
        $validated = $request->validated();

        if (! $captchaService->verify($request->session(), (string) $validated['captcha'])) {
            return back()
                ->withErrors(['captcha' => 'Invalid or expired captcha code. Please enter the newly generated code.'])
                ->withInput($request->except('captcha'));
        }

        $normalizedMobile = (string) $validated['mobile'];
        $normalizedEmail = mb_strtolower(trim((string) $validated['email']));

        $mobileExists = StudentRegistration::query()
            ->where('mobile', $normalizedMobile)
            ->exists();

        $emailExists = StudentRegistration::query()
            ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
            ->exists();

        if ($mobileExists || $emailExists) {
            $duplicateMessage = 'This user already exists.';
            $duplicateErrors = ['duplicate' => $duplicateMessage];

            if ($mobileExists) {
                $duplicateErrors['mobile'] = $duplicateMessage;
            }
            if ($emailExists) {
                $duplicateErrors['email'] = $duplicateMessage;
            }

            return back()
                ->withErrors($duplicateErrors)
                ->withInput($request->except('captcha'));
        }

        $heardList = $validated['heard_about'] ?? [];
        $heardText = $heardList !== [] ? implode(', ', $heardList) : null;
        $computedFullName = trim($validated['first_name'].' '.$validated['last_name']);

        $registration = new StudentRegistration([
            'course' => $validated['course'],
            'preferred_training_mode' => $validated['preferred_training_mode'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'full_name' => $computedFullName,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'mobile' => $normalizedMobile,
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'email' => $normalizedEmail,
            'qualification' => $validated['qualification'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'college' => $validated['college'] ?? null,
            'passing_year' => $validated['passing_year'] ?? null,
            'current_status' => $validated['current_status'],
            'guardian_name' => $validated['guardian_name'] ?? null,
            'guardian_relationship' => $validated['guardian_relationship'] ?? null,
            'guardian_mobile' => $validated['guardian_mobile'] ?? null,
            'current_street_address' => $validated['current_street_address'],
            'current_city' => $validated['current_city'],
            'current_state' => $validated['current_state'],
            'current_country' => $validated['current_country'],
            'current_pin_code' => $validated['current_pin_code'],
            'permanent_street_address' => $validated['permanent_street_address'],
            'permanent_city' => $validated['permanent_city'],
            'permanent_state' => $validated['permanent_state'],
            'permanent_country' => $validated['permanent_country'],
            'permanent_pin_code' => $validated['permanent_pin_code'],
            'city' => $validated['current_city'],
            'state' => $validated['current_state'],
            'pin_code' => $validated['current_pin_code'],
            'address' => $validated['current_street_address'],
            'heard_about' => $heardText,
            'heard_other' => $validated['heard_other'] ?? null,
            'reference_name' => $validated['reference_name'] ?? null,
            'reference_mobile' => $validated['reference_mobile'] ?? null,
            'declaration_accepted' => true,
        ]);

        $registration->status = 'new';
        $registration->ip_address = $request->ip();
        $registration->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $registration->save();

        $viewUrl = URL::signedRoute('career.registration.view', ['registration' => $registration->id]);
        $downloadUrl = URL::signedRoute('career.registration.pdf', ['registration' => $registration->id]);

        $mailer->sendRegistrationNotification($registration, $viewUrl, $downloadUrl);
        $mailer->sendStudentRegistrationConfirmation($registration);

        Log::info('KtsTechAi student registration submitted', [
            'registration_id' => $registration->id,
            'course' => $registration->course,
        ]);

        return back()->with(
            'registration_success',
            'Congratulations, '.$registration->full_name.'! Your Career Transformation registration has been submitted successfully. Your registration details have been sent to your email address.'
        );
    }

    /**
     * Render the formatted 1-page-style Student Registration Record HTML view (signed route protected).
     */
    public function show(
        StudentRegistration $registration,
        RegistrationPdfService $pdfService,
    ): View {
        $record = $pdfService->buildRecordData($registration);
        $downloadUrl = URL::signedRoute('career.registration.pdf', ['registration' => $registration->id]);

        return view('pages.registration-record', [
            'registration' => $registration,
            'record' => $record,
            'downloadUrl' => $downloadUrl,
        ]);
    }

    /**
     * Stream the student registration record as an A4 PDF download (signed route protected).
     */
    public function downloadPdf(
        StudentRegistration $registration,
        RegistrationPdfService $pdfService,
    ): Response {
        $pdfBytes = $pdfService->renderPdf($registration);
        $filename = $pdfService->buildFilename($registration);

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Content-Length' => (string) strlen($pdfBytes),
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
