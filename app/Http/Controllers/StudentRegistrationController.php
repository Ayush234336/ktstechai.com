<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRegistrationRequest;
use App\Models\StudentRegistration;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use App\Services\RegistrationPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
                ->withInput($request->except(['captcha', 'photo']));
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            /** @var UploadedFile $photo */
            $photo = $request->file('photo');
            $imageInfo = @getimagesize($photo->getRealPath());
            if ($imageInfo === false || ! in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
                return back()
                    ->withErrors(['photo' => 'Uploaded file is not a valid JPG or PNG image.'])
                    ->withInput($request->except(['captcha', 'photo']));
            }

            $ext = $imageInfo[2] === IMAGETYPE_PNG ? 'png' : 'jpg';
            $safeName = Str::uuid()->toString().'.'.$ext;
            $photoPath = $photo->storeAs('student-photos', $safeName, 'local');
        }

        $heardList = $validated['heard_about'] ?? [];
        $heardText = $heardList !== [] ? implode(', ', $heardList) : null;

        $registration = new StudentRegistration([
            'course' => $validated['course'],
            'photo_path' => $photoPath,
            'full_name' => $validated['full_name'],
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'mobile' => $validated['mobile'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'secondary_mobile' => $validated['secondary_mobile'] ?? null,
            'email' => $validated['email'],
            'secondary_email' => $validated['secondary_email'] ?? null,
            'graduation_qualification' => $validated['graduation_qualification'],
            'graduation_passout_year' => $validated['graduation_passout_year'],
            'masters_qualification' => $validated['masters_qualification'] ?? null,
            'masters_passout_year' => $validated['masters_passout_year'] ?? null,
            'qualification' => $validated['graduation_qualification'],
            'passing_year' => $validated['graduation_passout_year'],
            'father_name' => $validated['father_name'],
            'guardian_name' => $validated['guardian_name'] ?? null,
            'guardian_mobile' => $validated['guardian_mobile'],
            'guardian_relationship' => $validated['guardian_relationship'] ?? null,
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
            'reference_contact' => $validated['reference_contact'] ?? null,
            'declaration_accepted' => true,
        ]);

        $registration->status = 'new';
        $registration->ip_address = $request->ip();
        $registration->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $registration->save();

        $viewUrl = URL::signedRoute('career.registration.view', ['registration' => $registration->id]);
        $downloadUrl = URL::signedRoute('career.registration.pdf', ['registration' => $registration->id]);

        $mailer->sendRegistrationNotification($registration, $viewUrl, $downloadUrl);

        Log::info('KtsTechAi student registration submitted', [
            'registration_id' => $registration->id,
            'course' => $registration->course,
        ]);

        return back()->with(
            'registration_success',
            'Congratulations, '.$registration->full_name.'! Your Career Transformation registration has been submitted successfully.'
        );
    }

    /**
     * Render the formatted student registration record page (signed route protected).
     */
    public function show(
        StudentRegistration $registration,
        RegistrationPdfService $pdfService,
    ): View {
        $record = $pdfService->buildRecordData($registration);
        $downloadUrl = URL::signedRoute('career.registration.pdf', ['registration' => $registration->id]);
        $photoUrl = $record['has_photo']
            ? URL::signedRoute('career.registration.photo', ['registration' => $registration->id])
            : null;

        return view('pages.registration-record', [
            'registration' => $registration,
            'record' => $record,
            'downloadUrl' => $downloadUrl,
            'photoUrl' => $photoUrl,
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

    /**
     * Stream the student's uploaded private photo safely for signed View pages.
     */
    public function photo(StudentRegistration $registration): BinaryFileResponse
    {
        if (
            $registration->photo_path === null
            || $registration->photo_path === ''
            || ! Storage::disk('local')->exists($registration->photo_path)
        ) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($registration->photo_path), [
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
