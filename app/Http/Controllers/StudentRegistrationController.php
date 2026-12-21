<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRegistrationRequest;
use App\Models\StudentRegistration;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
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
            'email' => $validated['email'],
            'qualification' => $validated['qualification'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'college' => $validated['college'] ?? null,
            'passing_year' => $validated['passing_year'] ?? null,
            'current_status' => $validated['current_status'],
            'guardian_name' => $validated['guardian_name'] ?? null,
            'guardian_mobile' => $validated['guardian_mobile'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'pin_code' => $validated['pin_code'] ?? null,
            'address' => $validated['address'] ?? null,
            'heard_about' => $heardText,
            'heard_other' => $validated['heard_other'] ?? null,
            'declaration_accepted' => true,
        ]);

        $registration->status = 'new';
        $registration->ip_address = $request->ip();
        $registration->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $registration->save();

        $mailer->sendRegistrationNotification($registration);

        Log::info('KtsTechAi student registration submitted', [
            'registration_id' => $registration->id,
            'course' => $registration->course,
        ]);

        return back()->with(
            'registration_success',
            'Congratulations, '.$registration->full_name.'! Your Career Transformation registration (#'.$registration->id.') has been submitted successfully.'
        );
    }
}
