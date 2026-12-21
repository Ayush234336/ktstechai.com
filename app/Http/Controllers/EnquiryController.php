<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request, CaptchaService $captchaService, PhpMailerService $mailer): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        if (! $captchaService->verify($request->session(), (string) $validated['captcha'])) {
            $errorMsg = 'Invalid or expired captcha code. Please enter the newly generated code.';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $errorMsg,
                    'errors' => ['captcha' => [$errorMsg]],
                    'refresh_captcha' => true,
                ], 422);
            }

            return back()
                ->withErrors(['captcha' => $errorMsg])
                ->withInput($request->except('captcha'));
        }

        $enquiry = new Enquiry([
            'full_name' => $validated['full_name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'] ?? null,
            'qualification' => $validated['qualification'] ?? null,
            'course' => $validated['course'],
            'message' => $validated['message'] ?? null,
            'source' => $validated['source'],
        ]);

        // Set operational metadata explicitly outside mass-assignment
        $enquiry->status = 'new';
        $enquiry->ip_address = $request->ip();
        $enquiry->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $enquiry->save();

        $mailer->sendEnquiryNotification($enquiry);

        Log::info('KtsTechAi enquiry submitted', [
            'enquiry_id' => $enquiry->id,
            'source' => $enquiry->source,
            'course' => $enquiry->course,
        ]);

        $successMessage = 'Thank you, '.$enquiry->full_name.'! Your enquiry has been submitted successfully. Our team will contact you shortly.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
                'refresh_captcha' => true,
            ], 201);
        }

        return back()->with('enquiry_success', $successMessage);
    }
}
