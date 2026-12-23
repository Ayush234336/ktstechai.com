<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request, CaptchaService $captchaService, PhpMailerService $mailer): RedirectResponse
    {
        $validated = $request->validated();

        if (! $captchaService->verify($request->session(), (string) $validated['captcha'])) {
            return back()
                ->withErrors(['captcha' => 'Invalid or expired captcha code. Please enter the newly generated code.'])
                ->withInput($request->except('captcha'));
        }

        $contact = new ContactMessage([
            'full_name' => $validated['full_name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'] ?? null,
            'enquiry_type' => $validated['enquiry_type'],
            'course' => $validated['course'],
            'preferred_contact_mode' => $validated['preferred_contact_mode'] ?? null,
            'message' => $validated['message'] ?? null,
        ]);

        // Set operational metadata explicitly outside mass-assignment
        $contact->status = 'new';
        $contact->ip_address = $request->ip();
        $contact->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $contact->save();

        $mailer->sendContactNotification($contact);

        Log::info('KtsTechAi contact message submitted', [
            'contact_id' => $contact->id,
            'enquiry_type' => $contact->enquiry_type,
            'course' => $contact->course,
        ]);

        return back()->with(
            'contact_success',
            'Thank you, '.$contact->full_name.'! Your message has been received and our team will contact you shortly.'
        );
    }
}
